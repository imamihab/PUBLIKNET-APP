<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use App\Models\PaymentTransaction;
use App\Models\SubscriptionInvoice;
use App\Services\Payments\PaymentGatewayFactory;
use Carbon\Carbon;
use Illuminate\Contracts\Cache\LockTimeoutException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\View\View;
use RuntimeException;
use Throwable;

class SubscriptionInvoicePaymentController extends Controller
{
    public function __construct(
        protected PaymentGatewayFactory $gatewayFactory
    ) {
    }

    /**
     * Menampilkan pilihan channel pembayaran untuk invoice tenant.
     */
    public function create(
    Request $request,
    SubscriptionInvoice $subscriptionInvoice
): View|RedirectResponse {
    $user = $this->tenantUser($request);

    $this->authorizeInvoice(
        $subscriptionInvoice,
        (int) $user->account_id
    );

    $subscriptionInvoice->load([
        'account',
        'subscription.plan',
        'latestPaymentTransaction',
    ]);

    /*
     * Invoice sudah dibayar: tampilkan halaman informasi,
     * bukan halaman error Laravel.
     */
    if ($subscriptionInvoice->status === 'PAID') {
        return view(
            'tenant.subscription.payment-status',
            [
                'subscriptionInvoice' =>
                    $subscriptionInvoice,

                'statusType' =>
                    'success',

                'title' =>
                    'Pembayaran Sudah Berhasil',

                'message' =>
                    'Invoice ini sudah dibayar dan subscription Anda telah aktif.',
            ]
        );
    }

    /*
     * Invoice dibatalkan atau statusnya tidak dapat dibayar.
     */
    if (
        !in_array(
            $subscriptionInvoice->status,
            [
                'UNPAID',
                'PENDING',
                'OVERDUE',
                'FAILED',
            ],
            true
        )
    ) {
        return view(
            'tenant.subscription.payment-status',
            [
                'subscriptionInvoice' =>
                    $subscriptionInvoice,

                'statusType' =>
                    'warning',

                'title' =>
                    'Invoice Tidak Dapat Dibayar',

                'message' =>
                    'Invoice dengan status '
                    . $subscriptionInvoice->status
                    . ' tidak dapat diproses untuk pembayaran.',
            ]
        );
    }

    $this->expireStalePendingTransactions(
        $subscriptionInvoice
    );

    $activeTransaction =
        $this->activePendingTransaction(
            $subscriptionInvoice
        );

    try {
        $gatewayModel =
            $this->gatewayFactory->defaultModel();

        $gateway =
            $this->gatewayFactory->make(
                $gatewayModel
            );

        $channels = collect(
            $gateway->getPaymentChannels()
        )
            ->filter(
                fn (array $channel) =>
                    ($channel['active'] ?? true)
                    && !empty($channel['code'])
            )
            ->values()
            ->all();

        return view(
            'tenant.subscription.payment',
            compact(
                'subscriptionInvoice',
                'gatewayModel',
                'channels',
                'activeTransaction'
            )
        );
    } catch (Throwable $exception) {
        report($exception);

        return view(
            'tenant.subscription.payment-status',
            [
                'subscriptionInvoice' =>
                    $subscriptionInvoice,

                'statusType' =>
                    'danger',

                'title' =>
                    'Layanan Pembayaran Bermasalah',

                'message' =>
                    'Metode pembayaran sedang tidak tersedia. Silakan coba kembali beberapa saat lagi.',
            ]
        );
    }
    }
    /**
     * Membuat transaksi pembayaran invoice ke provider.
     *
     * Cache lock mencegah dua klik bersamaan membuat dua transaksi
     * provider untuk invoice yang sama.
     */
    public function store(
        Request $request,
        SubscriptionInvoice $subscriptionInvoice
    ): RedirectResponse {
        $user = $this->tenantUser($request);

        $this->authorizeInvoice(
            $subscriptionInvoice,
            (int) $user->account_id
        );

        $validated = $request->validate([
            'method' => [
                'required',
                'string',
                'max:100',
            ],
        ]);

        $lock = Cache::lock(
            'subscription-invoice-payment:'
            . $subscriptionInvoice->id,
            30
        );

        try {
            return $lock->block(
                10,
                function () use (
                    $subscriptionInvoice,
                    $validated,
                    $user
                ): RedirectResponse {
                    /*
                     * Ambil ulang invoice setelah memperoleh lock agar
                     * status yang diperiksa merupakan status terbaru.
                     */
                    $invoice =
                        SubscriptionInvoice::query()
                            ->findOrFail(
                                $subscriptionInvoice->id
                            );

                    $this->authorizeInvoice(
                        $invoice,
                        (int) $user->account_id
                    );

                    $this->ensureInvoiceCanBePaid(
                        $invoice
                    );

                    $this->expireStalePendingTransactions(
                        $invoice
                    );

                    $invoice->load([
                        'account',
                        'subscription.plan',
                    ]);

                    /*
                     * Gunakan checkout lama jika masih PENDING dan
                     * belum kedaluwarsa.
                     */
                    $activeTransaction =
                        $this->activePendingTransaction(
                            $invoice
                        );

                    if (
                        $activeTransaction
                        && $activeTransaction->checkout_url
                    ) {
                        return redirect()->away(
                            $activeTransaction->checkout_url
                        );
                    }

                    return $this->createProviderTransaction(
                        $invoice,
                        $validated['method'],
                        $user
                    );
                }
            );
        } catch (LockTimeoutException) {
            return back()->with(
                'error',
                'Proses pembayaran sedang berjalan. Tunggu beberapa detik lalu coba kembali.'
            );
        } catch (Throwable $exception) {
            report($exception);

            return back()
                ->withInput()
                ->with(
                    'error',
                    $exception->getMessage()
                );
        } finally {
            optional($lock)->release();
        }
    }

    /**
     * Membuat transaksi lokal dan transaksi pada provider.
     */
    protected function createProviderTransaction(
        SubscriptionInvoice $subscriptionInvoice,
        string $method,
        $user
    ): RedirectResponse {
        $gatewayModel =
            $this->gatewayFactory->defaultModel();

        $gateway =
            $this->gatewayFactory->make(
                $gatewayModel
            );

        /*
         * Ambil channel langsung dari provider agar method
         * yang dikirim user tidak dapat dimanipulasi.
         */
        $channels =
            $gateway->getPaymentChannels();

        $selectedChannel =
            collect($channels)->first(
                function (
                    array $channel
                ) use ($method): bool {
                    return (
                        $channel['active'] ?? true
                    )
                    && (
                        $channel['code'] ?? null
                    ) === $method;
                }
            );

        if (!$selectedChannel) {
            throw new RuntimeException(
                'Metode pembayaran tidak tersedia atau sedang tidak aktif.'
            );
        }

        $amount = (int) round(
            (float) $subscriptionInvoice->amount
        );

        if ($amount <= 0) {
            throw new RuntimeException(
                'Nominal invoice tidak valid.'
            );
        }

        $merchantReference =
            $subscriptionInvoice->invoice_number
            . '-'
            . now()->format('YmdHis')
            . '-'
            . strtoupper(
                str()->random(4)
            );

        $expiredMinutes = max(
            1,
            (int) (
                $gatewayModel
                    ->config['payment_expired_minutes']
                ?? 1440
            )
        );

        $expiredAt =
            now()->addMinutes(
                $expiredMinutes
            );

        $account =
            $subscriptionInvoice->account;

        $customerName =
            $account?->name
            ?: $user->name
            ?: 'PublikNet Customer';

        $customerEmail =
            $account?->email
            ?: $user->email;

        $customerPhone =
            $account?->phone
            ?: '081234567890';

        if (!$customerEmail) {
            throw new RuntimeException(
                'Email tenant belum tersedia. Lengkapi email akun terlebih dahulu.'
            );
        }

        $planName =
            $subscriptionInvoice
                ->subscription
                ?->plan
                ?->name
            ?: 'PublikNet Subscription';

        $requestPayload = [
            'method' =>
                $method,

            'merchant_ref' =>
                $merchantReference,

            'amount' =>
                $amount,

            'customer_name' =>
                $customerName,

            'customer_email' =>
                $customerEmail,

            'customer_phone' =>
                $customerPhone,

            'order_items' => [
                [
                    'sku' =>
                        $subscriptionInvoice
                            ->invoice_number,

                    'name' =>
                        $planName
                        . ' - '
                        . $subscriptionInvoice
                            ->invoice_number,

                    'price' =>
                        $amount,

                    'quantity' =>
                        1,

                    'product_url' =>
                        route(
                            'tenant.subscription.billing'
                        ),

                    'image_url' =>
                        asset('logo.png'),
                ],
            ],

            'return_url' =>
                $gatewayModel->return_url
                ?: route(
                    'tenant.subscription.billing'
                ),

            'expired_time' =>
                $expiredAt->timestamp,
        ];

        /*
         * Simpan transaksi lokal sebelum request ke provider
         * sebagai audit ketika provider gagal merespons.
         */
        $paymentTransaction =
            PaymentTransaction::query()
                ->create([
                    'subscription_invoice_id' =>
                        $subscriptionInvoice->id,

                    'payment_gateway_id' =>
                        $gatewayModel->id,

                    'account_id' =>
                        $subscriptionInvoice
                            ->account_id,

                    'provider' =>
                        $gatewayModel->provider,

                    'environment' =>
                        $gatewayModel->environment,

                    'merchant_reference' =>
                        $merchantReference,

                    'payment_method' =>
                        $method,

                    'payment_method_name' =>
                        $selectedChannel['name']
                        ?? $method,

                    'status' =>
                        'PENDING',

                    'amount' =>
                        $amount,

                    'fee_amount' =>
                        0,

                    'total_amount' =>
                        $amount,

                    'expired_at' =>
                        $expiredAt,

                    'request_payload' =>
                        $requestPayload,

                    'last_message' =>
                        'Transaksi sedang dibuat ke provider.',
                ]);

        try {
            $providerResponse =
                $gateway->createTransaction(
                    $requestPayload
                );

            $checkoutUrl =
                $providerResponse['checkout_url']
                ?? null;

            if (!$checkoutUrl) {
                throw new RuntimeException(
                    'Provider tidak mengembalikan checkout URL.'
                );
            }

            $providerExpiredAt =
                $this->resolveExpiredAt(
                    $providerResponse['expired_time']
                    ?? null,
                    $expiredAt
                );

            $feeAmount = (float) (
                $providerResponse['total_fee']
                ?? $providerResponse['fee_customer']
                ?? $providerResponse['fee_merchant']
                ?? 0
            );

            $totalAmount = (float) (
                $providerResponse['total_amount']
                ?? (
                    $amount
                    + (
                        $providerResponse['fee_customer']
                        ?? 0
                    )
                )
            );

            $paymentTransaction->update([
                'provider_reference' =>
                    $providerResponse['reference']
                    ?? null,

                'payment_method_name' =>
                    $providerResponse['payment_name']
                    ?? $selectedChannel['name']
                    ?? $method,

                'fee_amount' =>
                    $feeAmount,

                'total_amount' =>
                    $totalAmount,

                'checkout_url' =>
                    $checkoutUrl,

                'pay_code' =>
                    $providerResponse['pay_code']
                    ?? null,

                'qr_string' =>
                    $providerResponse['qr_string']
                    ?? null,

                'qr_url' =>
                    $providerResponse['qr_url']
                    ?? null,

                'expired_at' =>
                    $providerExpiredAt,

                'response_payload' =>
                    $providerResponse,

                'last_message' =>
                    'Transaksi berhasil dibuat ke provider.',
            ]);

            /*
             * Jangan menimpa invoice jika callback sangat cepat
             * dan invoice sudah berubah menjadi PAID.
             */
            SubscriptionInvoice::query()
                ->whereKey(
                    $subscriptionInvoice->id
                )
                ->whereNotIn(
                    'status',
                    [
                        'PAID',
                        'CANCELLED',
                    ]
                )
                ->update([
                    'status' =>
                        'PENDING',

                    'payment_method' =>
                        $method,

                    'gateway_name' =>
                        $gatewayModel->provider,

                    'payment_reference' =>
                        $providerResponse['reference']
                        ?? $merchantReference,

                    'payment_url' =>
                        $checkoutUrl,

                    'payment_url_expires_at' =>
                        $providerExpiredAt,

                    'gateway_response' =>
                        $providerResponse,
                ]);

            return redirect()->away(
                $checkoutUrl
            );
        } catch (Throwable $exception) {
            $paymentTransaction->update([
                'status' =>
                    'FAILED',

                'last_message' =>
                    $exception->getMessage(),
            ]);

            /*
             * Invoice hanya ditandai FAILED jika belum dibayar
             * oleh callback atau dibatalkan oleh admin.
             */
            SubscriptionInvoice::query()
                ->whereKey(
                    $subscriptionInvoice->id
                )
                ->whereNotIn(
                    'status',
                    [
                        'PAID',
                        'CANCELLED',
                    ]
                )
                ->update([
                    'status' =>
                        'FAILED',
                ]);

            throw $exception;
        }
    }

    /**
     * Memastikan user adalah tenant dan memiliki account_id.
     */
    protected function tenantUser(
        Request $request
    ) {
        $user = $request->user();

        if (!$user) {
            abort(401);
        }

        if ($user->role === 'SUPER_ADMIN') {
            abort(
                403,
                'Halaman pembayaran ini khusus tenant.'
            );
        }

        if (is_null($user->account_id)) {
            abort(
                403,
                'User belum terhubung ke tenant.'
            );
        }

        return $user;
    }

    /**
     * Mencegah tenant membuka invoice milik tenant lain.
     */
    protected function authorizeInvoice(
        SubscriptionInvoice $subscriptionInvoice,
        int $accountId
    ): void {
        abort_unless(
            (int) $subscriptionInvoice->account_id
            === $accountId,
            404
        );
    }

    protected function ensureInvoiceCanBePaid(
        SubscriptionInvoice $subscriptionInvoice
    ): void {
        if ($subscriptionInvoice->status === 'PAID') {
            throw new RuntimeException(
                'Invoice ini sudah dibayar.'
            );
        }

        if (
            !in_array(
                $subscriptionInvoice->status,
                [
                    'UNPAID',
                    'PENDING',
                    'OVERDUE',
                    'FAILED',
                ],
                true
            )
        ) {
            throw new RuntimeException(
                'Invoice dengan status '
                . $subscriptionInvoice->status
                . ' tidak dapat dibayar.'
            );
        }
    }

    /**
     * Menandai transaksi PENDING yang sudah melewati expired_at.
     */
    protected function expireStalePendingTransactions(
        SubscriptionInvoice $subscriptionInvoice
    ): void {
        $subscriptionInvoice
            ->paymentTransactions()
            ->where(
                'status',
                'PENDING'
            )
            ->whereNotNull(
                'expired_at'
            )
            ->where(
                'expired_at',
                '<=',
                now()
            )
            ->update([
                'status' =>
                    'EXPIRED',

                'last_message' =>
                    'Transaksi otomatis ditandai kedaluwarsa karena melewati expired_at.',
            ]);
    }

    protected function activePendingTransaction(
        SubscriptionInvoice $subscriptionInvoice
    ): ?PaymentTransaction {
        return $subscriptionInvoice
            ->paymentTransactions()
            ->where(
                'status',
                'PENDING'
            )
            ->whereNotNull(
                'checkout_url'
            )
            ->where(
                function ($query) {
                    $query
                        ->whereNull('expired_at')
                        ->orWhere(
                            'expired_at',
                            '>',
                            now()
                        );
                }
            )
            ->latest('id')
            ->first();
    }

    protected function resolveExpiredAt(
    mixed $providerExpiredTime,
    Carbon $fallback
): Carbon {
    if (
        is_numeric($providerExpiredTime)
        && (int) $providerExpiredTime > 0
    ) {
        return Carbon::createFromTimestamp(
            (int) $providerExpiredTime,
            'UTC'
        )->setTimezone(
            config('app.timezone', 'Asia/Jakarta')
        );
    }

    return $fallback
        ->copy()
        ->setTimezone(
            config('app.timezone', 'Asia/Jakarta')
        );
    }
}