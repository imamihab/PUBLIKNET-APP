<?php

namespace App\Http\Controllers;

use App\Models\CustomerPaymentTransaction;
use App\Models\Invoice;
use App\Models\TenantPaymentGateway;
use App\Services\Payments\Tenant\TenantPaymentGatewayFactory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;
use Illuminate\View\View;
use RuntimeException;
use Throwable;

class PublicPaymentController extends Controller
{
    public function show(
        string $invoiceNumber
    ): View {
        $invoice = Invoice::query()
            ->with([
                'customer',
                'service',
                'service.package',
                'latestPaymentTransaction',
            ])
            ->where(
                'invoice_number',
                $invoiceNumber
            )
            ->firstOrFail();

        $gateway = null;
        $channels = [];
        $gatewayError = null;

        if ($invoice->status !== 'PAID') {
            $this->expireStalePendingTransactions(
                $invoice
            );

            $invoice->load(
                'latestPaymentTransaction'
            );

            $gateway = TenantPaymentGateway::query()
                ->forAccount(
                    (int) $invoice->account_id
                )
                ->active()
                ->default()
                ->first();

            if (!$gateway) {
                $gatewayError =
                    'Tenant belum memiliki payment gateway aktif dan default.';
            } else {
                try {
                    $provider =
                        TenantPaymentGatewayFactory::make(
                            $gateway
                        );

                    $channels = collect(
                        $provider->getPaymentChannels()
                    )
                        ->filter(
                            fn (array $channel): bool =>
                                ($channel['active'] ?? false)
                                === true
                        )
                        ->values()
                        ->all();
                } catch (Throwable $exception) {
                    report($exception);

                    $gatewayError =
                        'Metode pembayaran tidak dapat dimuat: '
                        . $exception->getMessage();
                }
            }
        }

        return view(
            'public.payment',
            compact(
                'invoice',
                'gateway',
                'channels',
                'gatewayError'
            )
        );
    }

    public function process(
        Request $request,
        string $invoiceNumber
    ): RedirectResponse {
        $invoice = Invoice::query()
            ->with([
                'customer',
                'service',
                'service.package',
            ])
            ->where(
                'invoice_number',
                $invoiceNumber
            )
            ->firstOrFail();

        $this->ensureInvoicePayable(
            $invoice
        );

        $validated = $request->validate([
            'payment_method' => [
                'required',
                'string',
                'max:100',
            ],
        ]);

        $gateway = TenantPaymentGateway::query()
            ->forAccount(
                (int) $invoice->account_id
            )
            ->active()
            ->default()
            ->first();

        if (!$gateway) {
            return back()
                ->withInput()
                ->with(
                    'error',
                    'Payment gateway tenant belum tersedia.'
                );
        }

        try {
            $provider =
                TenantPaymentGatewayFactory::make(
                    $gateway
                );

            $channels = collect(
                $provider->getPaymentChannels()
            )
                ->filter(
                    fn (array $channel): bool =>
                        ($channel['active'] ?? false)
                        === true
                );

            $selectedChannel = $channels->firstWhere(
                'code',
                $validated['payment_method']
            );

            if (!$selectedChannel) {
                throw new RuntimeException(
                    'Metode pembayaran tidak tersedia atau sedang tidak aktif.'
                );
            }

            $this->expireStalePendingTransactions(
                $invoice
            );

            $activeTransaction =
                $this->activePendingTransaction(
                    $invoice,
                    $validated['payment_method']
                );

            if (
                $activeTransaction
                &&
                $activeTransaction->checkout_url
            ) {
                return redirect()->away(
                    $activeTransaction->checkout_url
                );
            }

            $customer = $invoice->customer;

            if (!$customer) {
                throw new RuntimeException(
                    'Data customer pada invoice tidak ditemukan.'
                );
            }

            $customerName = trim(
                (string) (
                    $customer->full_name
                    ?? $customer->name
                    ?? ''
                )
            );

            if ($customerName === '') {
                throw new RuntimeException(
                    'Nama customer belum tersedia.'
                );
            }

            $customerPhone = preg_replace(
                '/[^0-9]/',
                '',
                (string) (
                    $customer->phone
                    ?? $customer->phone_number
                    ?? ''
                )
            );

            if (!$customerPhone) {
                throw new RuntimeException(
                    'Nomor telepon customer belum tersedia.'
                );
            }

            if (str_starts_with(
                $customerPhone,
                '0'
            )) {
                $customerPhone =
                    '62'
                    . substr(
                        $customerPhone,
                        1
                    );
            }

            $customerEmail = trim(
                (string) (
                    $customer->email
                    ?? ''
                )
            );

            if (
                $customerEmail === ''
                ||
                !filter_var(
                    $customerEmail,
                    FILTER_VALIDATE_EMAIL
                )
            ) {
                $customerEmail =
                    'billing@publiknet.my.id';
            }

            $amount = (int) round(
                (float) $invoice->amount
            );

            $expiredMinutes = max(
                5,
                (int) (
                    $gateway->config[
                        'payment_expired_minutes'
                    ]
                    ?? 60
                )
            );

            $expiredAt = now()->addMinutes(
                $expiredMinutes
            );

            $merchantReference =
                $this->generateMerchantReference(
                    $invoice
                );

            $returnUrl =
            $gateway->return_url
            ?: route(
                'public.payment.success',
                $invoice->invoice_number
            );

            $packageName =
                $invoice->service?->package?->name
                ?? $invoice->service?->package_name
                ?? 'Layanan Pelanggan';

            $requestPayload = [
                'method' =>
                    $validated['payment_method'],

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
                            'Invoice '
                            . $invoice->invoice_number
                            . ' - '
                            . $packageName,

                        'price' =>
                            $amount,

                        'quantity' =>
                            1,

                        'product_url' =>
                            route(
                                'public.payment.show',
                                $invoice->invoice_number
                            ),

                        'image_url' =>
                            asset('logo.png'),
                    ],
                ],

                'return_url' =>
                    $returnUrl,

                'expired_time' =>
                    $expiredAt->timestamp,
            ];

            $transaction =
                CustomerPaymentTransaction::query()
                    ->create([
                        'account_id' =>
                            $invoice->account_id,

                        'invoice_id' =>
                            $invoice->id,

                        'customer_id' =>
                            $invoice->customer_id,

                        'tenant_payment_gateway_id' =>
                            $gateway->id,

                        'provider' =>
                            $gateway->provider,

                        'environment' =>
                            $gateway->environment,

                        'merchant_reference' =>
                            $merchantReference,

                        'payment_method' =>
                            $validated[
                                'payment_method'
                            ],

                        'payment_method_name' =>
                            $selectedChannel['name']
                            ?? $validated[
                                'payment_method'
                            ],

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
                    $provider->createTransaction(
                        $requestPayload
                    );

                $checkoutUrl =
                    $providerResponse[
                        'checkout_url'
                    ]
                    ?? null;

                if (!$checkoutUrl) {
                    throw new RuntimeException(
                        'Provider tidak mengembalikan checkout URL.'
                    );
                }

                $providerExpiredAt =
                    $this->resolveExpiredAt(
                        $providerResponse[
                            'expired_time'
                        ]
                        ?? null,
                        $expiredAt
                    );

                $feeAmount = (float) (
                    $providerResponse[
                        'total_fee'
                    ]
                    ?? $providerResponse[
                        'fee_customer'
                    ]
                    ?? $providerResponse[
                        'fee_merchant'
                    ]
                    ?? 0
                );

                $totalAmount = (float) (
                    $providerResponse[
                        'amount_received'
                    ]
                    ?? $providerResponse[
                        'total_amount'
                    ]
                    ?? (
                        $amount
                        + (
                            $providerResponse[
                                'fee_customer'
                            ]
                            ?? 0
                        )
                    )
                );

                $transaction->update([
                    'provider_reference' =>
                        $providerResponse[
                            'reference'
                        ]
                        ?? null,

                    'payment_method_name' =>
                        $providerResponse[
                            'payment_name'
                        ]
                        ?? $selectedChannel[
                            'name'
                        ]
                        ?? $validated[
                            'payment_method'
                        ],

                    'fee_amount' =>
                        $feeAmount,

                    'total_amount' =>
                        $totalAmount,

                    'checkout_url' =>
                        $checkoutUrl,

                    'pay_code' =>
                        $providerResponse[
                            'pay_code'
                        ]
                        ?? null,

                    'qr_string' =>
                        $providerResponse[
                            'qr_string'
                        ]
                        ?? null,

                    'qr_url' =>
                        $providerResponse[
                            'qr_url'
                        ]
                        ?? null,

                    'expired_at' =>
                        $providerExpiredAt,

                    'response_payload' =>
                        $providerResponse,

                    'last_message' =>
                        'Transaksi berhasil dibuat ke provider.',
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

                throw $exception;
            }
        } catch (Throwable $exception) {
            report($exception);

            return back()
                ->withInput()
                ->with(
                    'error',
                    $exception->getMessage()
                );
        }
    }

    public function success(
        string $invoiceNumber
    ): View {
        $invoice = Invoice::query()
            ->with([
                'customer',
                'service',
                'latestPaymentTransaction',
            ])
            ->where(
                'invoice_number',
                $invoiceNumber
            )
            ->firstOrFail();

        return view(
            'public.payment-success',
            compact('invoice')
        );
    }

    public function showPublic(
        string $invoice
    ): View {
        return $this->show(
            $invoice
        );
    }

    private function ensureInvoicePayable(
        Invoice $invoice
    ): void {
        if ($invoice->status === 'PAID') {
            throw new RuntimeException(
                'Invoice ini sudah dibayar.'
            );
        }

        if (
            in_array(
                $invoice->status,
                [
                    'CANCELLED',
                    'VOID',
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

        if ((float) $invoice->amount <= 0) {
            throw new RuntimeException(
                'Nominal invoice tidak valid.'
            );
        }
    }

    private function generateMerchantReference(
        Invoice $invoice
    ): string {
        do {
            $reference = strtoupper(
                substr(
                    'CPAY-'
                    . $invoice->invoice_number
                    . '-'
                    . now()->format('YmdHis')
                    . '-'
                    . Str::random(8),
                    0,
                    150
                )
            );
        } while (
            CustomerPaymentTransaction::query()
                ->where(
                    'merchant_reference',
                    $reference
                )
                ->exists()
        );

        return $reference;
    }

    private function expireStalePendingTransactions(
        Invoice $invoice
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

    private function activePendingTransaction(
        Invoice $invoice,
        string $paymentMethod
    ): ?CustomerPaymentTransaction {
        return $invoice
            ->paymentTransactions()
            ->where(
                'status',
                'PENDING'
            )
            ->where(
                'payment_method',
                $paymentMethod
            )
            ->whereNotNull(
                'checkout_url'
            )
            ->where(
                function ($query): void {
                    $query
                        ->whereNull(
                            'expired_at'
                        )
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

    private function resolveExpiredAt(
        mixed $providerExpiredTime,
        Carbon $fallback
    ): Carbon {
        if (
            is_numeric(
                $providerExpiredTime
            )
            &&
            (int) $providerExpiredTime > 0
        ) {
            return Carbon::createFromTimestamp(
                (int) $providerExpiredTime,
                'UTC'
            )->setTimezone(
                config(
                    'app.timezone',
                    'Asia/Jakarta'
                )
            );
        }

        return $fallback
            ->copy()
            ->setTimezone(
                config(
                    'app.timezone',
                    'Asia/Jakarta'
                )
            );
    }
}