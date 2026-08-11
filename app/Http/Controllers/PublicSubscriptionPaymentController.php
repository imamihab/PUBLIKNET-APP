<?php

namespace App\Http\Controllers;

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

class PublicSubscriptionPaymentController extends Controller
{
    public function __construct(
        protected PaymentGatewayFactory $gatewayFactory
    ) {
    }

    /**
     * Menampilkan halaman pembayaran publik.
     */
    public function create(
        string $paymentToken
    ): View {
        $invoice =
            $this->findInvoice(
                $paymentToken
            );

        $this->expireStalePendingTransactions(
            $invoice
        );

        $invoice->refresh();

        $invoice->load([
            'account',
            'subscription.plan',
            'latestPaymentTransaction',
        ]);

        $activeTransaction =
            $this->activePendingTransaction(
                $invoice
            );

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
                fn (array $channel): bool =>
                    ($channel['active'] ?? true)
                    && !empty($channel['code'])
            )
            ->values()
            ->all();

        return view(
            'public.subscription-payment',
            compact(
                'invoice',
                'gatewayModel',
                'channels',
                'activeTransaction'
            )
        );
    }

    /**
     * Membuat transaksi pembayaran publik.
     */
    public function store(
        Request $request,
        string $paymentToken
    ): RedirectResponse {
        $validated =
            $request->validate([
                'method' => [
                    'required',
                    'string',
                    'max:100',
                ],
            ]);

        $invoice =
            $this->findInvoice(
                $paymentToken
            );

        $lock =
            Cache::lock(
                'public-subscription-payment:'
                . $invoice->id,
                30
            );

        try {
            return $lock->block(
                10,
                function () use (
                    $invoice,
                    $validated
                ): RedirectResponse {
                    $invoice =
                        SubscriptionInvoice::query()
                            ->whereKey(
                                $invoice->id
                            )
                            ->firstOrFail();

                    $this->ensureInvoiceCanBePaid(
                        $invoice
                    );

                    $this->expireStalePendingTransactions(
                        $invoice
                    );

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
                        $validated['method']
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
            $lock->release();
        }
    }

    protected function createProviderTransaction(
        SubscriptionInvoice $invoice,
        string $method
    ): RedirectResponse {
        $invoice->load([
            'account',
            'subscription.plan',
        ]);

        $gatewayModel =
            $this->gatewayFactory->defaultModel();

        $gateway =
            $this->gatewayFactory->make(
                $gatewayModel
            );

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

        $amount =
            (int) round(
                (float) $invoice->amount
            );

        if ($amount <= 0) {
            throw new RuntimeException(
                'Nominal invoice tidak valid.'
            );
        }

        $merchantReference =
            $invoice->invoice_number
            . '-'
            . now()->format('YmdHis')
            . '-'
            . strtoupper(
                str()->random(4)
            );

        $expiredMinutes =
            max(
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
            $invoice->account;

        $customerName =
            $account?->name
            ?: 'PublikNet Customer';

        $customerEmail =
            $account?->email;

        /*
         * Sementara memakai nomor fallback apabila nomor tenant
         * belum tersedia. Nanti sebaiknya dibuat wajib pada akun.
         */
        $customerPhone =
            $account?->phone
            ?: '081234567890';

        if (!$customerEmail) {
            throw new RuntimeException(
                'Email tenant belum tersedia. Hubungi administrator.'
            );
        }

        $planName =
            $invoice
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
                        $invoice->invoice_number,

                    'name' =>
                        $planName
                        . ' - '
                        . $invoice->invoice_number,

                    'price' =>
                        $amount,

                    'quantity' =>
                        1,

                    'product_url' =>
                        route(
                            'public.subscription-payment.create',
                            $invoice->payment_token
                        ),

                    'image_url' =>
                        asset('logo.png'),
                ],
            ],

            'return_url' =>
                $gatewayModel->return_url
                ?: route(
                    'public.subscription-payment.create',
                    $invoice->payment_token
                ),

            'expired_time' =>
                $expiredAt->timestamp,
        ];

        $transaction =
            PaymentTransaction::query()
                ->create([
                    'subscription_invoice_id' =>
                        $invoice->id,

                    'payment_gateway_id' =>
                        $gatewayModel->id,

                    'account_id' =>
                        $invoice->account_id,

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

            $feeAmount =
                (float) (
                    $providerResponse['total_fee']
                    ?? $providerResponse['fee_customer']
                    ?? $providerResponse['fee_merchant']
                    ?? 0
                );

            $totalAmount =
                (float) (
                    $providerResponse['total_amount']
                    ?? (
                        $amount
                        + (
                            $providerResponse['fee_customer']
                            ?? 0
                        )
                    )
                );

            $transaction->update([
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

            SubscriptionInvoice::query()
                ->whereKey(
                    $invoice->id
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
            $transaction->update([
                'status' =>
                    'FAILED',

                'last_message' =>
                    $exception->getMessage(),
            ]);

            SubscriptionInvoice::query()
                ->whereKey(
                    $invoice->id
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

    protected function findInvoice(
        string $paymentToken
    ): SubscriptionInvoice {
        $invoice =
            SubscriptionInvoice::query()
                ->where(
                    'payment_token',
                    $paymentToken
                )
                ->firstOrFail();

        $this->ensureInvoiceCanBeViewed(
            $invoice
        );

        return $invoice;
    }

    protected function ensureInvoiceCanBeViewed(
        SubscriptionInvoice $invoice
    ): void {
        if ($invoice->status === 'CANCELLED') {
            abort(
                404,
                'Invoice sudah dibatalkan.'
            );
        }
    }

    protected function ensureInvoiceCanBePaid(
        SubscriptionInvoice $invoice
    ): void {
        if ($invoice->status === 'PAID') {
            throw new RuntimeException(
                'Invoice ini sudah dibayar.'
            );
        }

        if (
            !in_array(
                $invoice->status,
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
                . $invoice->status
                . ' tidak dapat dibayar.'
            );
        }
    }

    protected function expireStalePendingTransactions(
        SubscriptionInvoice $invoice
    ): void {
        $invoice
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
        SubscriptionInvoice $invoice
    ): ?PaymentTransaction {
        return $invoice
            ->paymentTransactions()
            ->where(
                'status',
                'PENDING'
            )
            ->whereNotNull(
                'checkout_url'
            )
            ->where(
                function ($query): void {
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