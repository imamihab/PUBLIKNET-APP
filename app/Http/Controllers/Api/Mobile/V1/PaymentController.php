<?php

namespace App\Http\Controllers\Api\Mobile\V1;

use App\Http\Controllers\Controller;
use App\Models\CustomerPaymentTransaction;
use App\Models\Invoice;
use App\Models\TenantPaymentGateway;
use App\Services\Payments\Tenant\TenantPaymentGatewayFactory;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;
use RuntimeException;
use Throwable;

class PaymentController extends Controller
{
    /**
     * Menampilkan payment channel tenant
     * berdasarkan customer yang sedang login.
     */
    public function channels(
        Request $request
    ): JsonResponse {
        $customer = $request->user();

        if (! $customer) {
            return response()->json([
                'success' => false,
                'message' =>
                    'Customer tidak terautentikasi.',
            ], 401);
        }

        /*
        |--------------------------------------------------------------------------
        | TENANT CONTEXT
        |--------------------------------------------------------------------------
        |
        | account_id tidak pernah diterima dari mobile.
        | Tenant selalu berasal dari authenticated customer.
        |
        */

        if (! $customer->account_id) {
            return response()->json([
                'success' => false,
                'message' =>
                    'Tenant customer tidak valid.',
            ], 422);
        }

        $gateway = TenantPaymentGateway::query()
            ->forAccount(
                (int) $customer->account_id
            )
            ->active()
            ->default()
            ->first();

        if (! $gateway) {
            return response()->json([
                'success' => false,

                'message' =>
                    'Payment gateway tenant belum tersedia.',

                'data' => [
                    'channels' => [],
                ],
            ], 404);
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
                )
                ->map(
                    function (array $channel): array {
                        return [
                            'code' =>
                                $channel['code']
                                ?? null,

                            'name' =>
                                $channel['name']
                                ?? null,

                            'type' =>
                                $channel['type']
                                ?? null,

                            'group' =>
                                $channel['group']
                                ?? null,

                            'icon_url' =>
                                $channel['icon_url']
                                ?? null,

                            'fee_merchant' =>
                                $channel[
                                    'fee_merchant'
                                ]
                                ?? [
                                    'flat' => 0,
                                    'percent' => 0,
                                ],

                            'fee_customer' =>
                                $channel[
                                    'fee_customer'
                                ]
                                ?? [
                                    'flat' => 0,
                                    'percent' => 0,
                                ],

                            'total_fee' =>
                                $channel[
                                    'total_fee'
                                ]
                                ?? [
                                    'flat' => 0,
                                    'percent' => 0,
                                ],

                            'minimum_fee' =>
                                $channel[
                                    'minimum_fee'
                                ]
                                ?? 0,

                            'maximum_fee' =>
                                $channel[
                                    'maximum_fee'
                                ]
                                ?? 0,

                            'active' =>
                                true,
                        ];
                    }
                )
                ->values()
                ->all();

            return response()->json([
                'success' => true,

                'data' => [
                    'gateway' => [
                        'provider' =>
                            $gateway->provider,

                        'environment' =>
                            $gateway->environment,
                    ],

                    'channels' =>
                        $channels,
                ],
            ]);
        } catch (Throwable $exception) {
            report($exception);

            return response()->json([
                'success' => false,

                'message' =>
                    'Metode pembayaran tidak dapat dimuat: '
                    . $exception->getMessage(),
            ], 502);
        }
    }

    /**
     * Membuat transaksi pembayaran invoice.
     */
    public function store(
        Request $request
    ): JsonResponse {
        $customer = $request->user();

        if (! $customer) {
            return response()->json([
                'success' => false,

                'message' =>
                    'Customer tidak terautentikasi.',
            ], 401);
        }

        $validated = $request->validate([
            'invoice_id' => [
                'required',
                'integer',
            ],

            'payment_method' => [
                'required',
                'string',
                'max:100',
            ],
        ]);

        /*
        |--------------------------------------------------------------------------
        | INVOICE OWNERSHIP
        |--------------------------------------------------------------------------
        */

        $invoice = Invoice::query()
            ->with([
                'customer',
                'service',
                'service.package',
            ])
            ->where(
                'id',
                $validated['invoice_id']
            )
            ->where(
                'customer_id',
                $customer->id
            )
            ->first();

        if (! $invoice) {
            return response()->json([
                'success' => false,
                'message' =>
                    'Invoice tidak ditemukan.',
            ], 404);
        }

        /*
        |--------------------------------------------------------------------------
        | TENANT SECURITY
        |--------------------------------------------------------------------------
        */

        if (
            (int) $invoice->account_id
            !==
            (int) $customer->account_id
        ) {
            return response()->json([
                'success' => false,
                'message' =>
                    'Invoice tidak ditemukan.',
            ], 404);
        }

        try {
            $this->ensureInvoicePayable(
                $invoice
            );

            /*
            |--------------------------------------------------------------------------
            | PAYMENT GATEWAY TENANT
            |--------------------------------------------------------------------------
            */

            $gateway =
                TenantPaymentGateway::query()
                    ->forAccount(
                        (int) $customer->account_id
                    )
                    ->active()
                    ->default()
                    ->first();

            if (! $gateway) {
                throw new RuntimeException(
                    'Payment gateway tenant belum tersedia.'
                );
            }

            $provider =
                TenantPaymentGatewayFactory::make(
                    $gateway
                );

            /*
            |--------------------------------------------------------------------------
            | PAYMENT CHANNEL VALIDATION
            |--------------------------------------------------------------------------
            */

            $channels = collect(
                $provider->getPaymentChannels()
            )
                ->filter(
                    fn (array $channel): bool =>
                        ($channel['active'] ?? false)
                        === true
                );

            $selectedChannel =
                $channels->firstWhere(
                    'code',
                    $validated[
                        'payment_method'
                    ]
                );

            if (! $selectedChannel) {
                throw new RuntimeException(
                    'Metode pembayaran tidak tersedia '
                    . 'atau sedang tidak aktif.'
                );
            }

            /*
            |--------------------------------------------------------------------------
            | EXPIRE OLD PENDING TRANSACTIONS
            |--------------------------------------------------------------------------
            */

            $this->expireStalePendingTransactions(
                $invoice
            );

            /*
            |--------------------------------------------------------------------------
            | REUSE ACTIVE TRANSACTION
            |--------------------------------------------------------------------------
            */

            $activeTransaction =
                $this->activePendingTransaction(
                    $invoice,
                    $validated[
                        'payment_method'
                    ]
                );

            if (
                $activeTransaction
                &&
                $activeTransaction->checkout_url
            ) {
                return response()->json([
                    'success' => true,

                    'message' =>
                        'Transaksi pembayaran masih aktif.',

                    'data' => [
                        'reused' => true,

                        'payment' =>
                            $this->paymentResponse(
                                $activeTransaction
                            ),
                    ],
                ]);
            }

            /*
            |--------------------------------------------------------------------------
            | CUSTOMER DATA
            |--------------------------------------------------------------------------
            */

            $customerName = trim(
                (string) (
                    $customer->full_name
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
                    ?? ''
                )
            );

            if (! $customerPhone) {
                throw new RuntimeException(
                    'Nomor telepon customer belum tersedia.'
                );
            }

            if (
                str_starts_with(
                    $customerPhone,
                    '0'
                )
            ) {
                $customerPhone =
                    '62'
                    . substr(
                        $customerPhone,
                        1
                    );
            }

            /*
            |--------------------------------------------------------------------------
            | EMAIL
            |--------------------------------------------------------------------------
            */

            $customerEmail = trim(
                (string) (
                    $customer->email
                    ?? ''
                )
            );

            if (
                $customerEmail === ''
                ||
                ! filter_var(
                    $customerEmail,
                    FILTER_VALIDATE_EMAIL
                )
            ) {
                $customerEmail =
                    'billing@publiknet.my.id';
            }

            /*
            |--------------------------------------------------------------------------
            | AMOUNT
            |--------------------------------------------------------------------------
            */

            $amount = (int) round(
                (float) $invoice->amount
            );

            if ($amount <= 0) {
                throw new RuntimeException(
                    'Nominal invoice tidak valid.'
                );
            }

            /*
            |--------------------------------------------------------------------------
            | EXPIRED TIME
            |--------------------------------------------------------------------------
            */

            $expiredMinutes = max(
                5,
                (int) (
                    $gateway->config[
                        'payment_expired_minutes'
                    ]
                    ?? 60
                )
            );

            $expiredAt =
                now()->addMinutes(
                    $expiredMinutes
                );

            /*
            |--------------------------------------------------------------------------
            | MERCHANT REFERENCE
            |--------------------------------------------------------------------------
            */

            $merchantReference =
                $this->generateMerchantReference(
                    $invoice
                );

            /*
            |--------------------------------------------------------------------------
            | PUBLIC APP URL
            |--------------------------------------------------------------------------
            |
            | Jangan menggunakan host request seperti:
            |
            | http://127.0.0.1:8000
            |
            | URL yang dikirim ke payment provider wajib memakai
            | public APP_URL.
            |
            */

            $appUrl = rtrim(
                (string) config(
                    'app.url',
                    'https://my.publiknet.com'
                ),
                '/'
            );

            /*
            |--------------------------------------------------------------------------
            | RETURN URL
            |--------------------------------------------------------------------------
            */

            $returnUrl =
                $gateway->return_url
                ?: $appUrl
                    . '/pay-success/'
                    . rawurlencode(
                        $invoice->invoice_number
                    );

            /*
            |--------------------------------------------------------------------------
            | PACKAGE NAME
            |--------------------------------------------------------------------------
            */

            $packageName =
                $invoice->service?->package?->name
                ?? $invoice->service?->package_name
                ?? 'Layanan Pelanggan';

            /*
            |--------------------------------------------------------------------------
            | REQUEST PAYLOAD TO PROVIDER
            |--------------------------------------------------------------------------
            */

            $requestPayload = [
                'method' =>
                    $validated[
                        'payment_method'
                    ],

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
                            $appUrl
                            . '/pay/'
                            . rawurlencode(
                                $invoice->invoice_number
                            ),

                        'image_url' =>
                            $appUrl
                            . '/logo.png',
                    ],
                ],

                'return_url' =>
                    $returnUrl,

                'expired_time' =>
                    $expiredAt->timestamp,
            ];

            /*
            |--------------------------------------------------------------------------
            | CREATE LOCAL TRANSACTION
            |--------------------------------------------------------------------------
            */

            $transaction =
                CustomerPaymentTransaction::query()
                    ->create([
                        'account_id' =>
                            $invoice->account_id,

                        'invoice_id' =>
                            $invoice->id,

                        'customer_id' =>
                            $customer->id,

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
                            $selectedChannel[
                                'name'
                            ]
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
                            'Transaksi sedang dibuat '
                            . 'ke provider.',
                    ]);

            /*
            |--------------------------------------------------------------------------
            | CREATE TRANSACTION TO PROVIDER
            |--------------------------------------------------------------------------
            */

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

                if (! $checkoutUrl) {
                    throw new RuntimeException(
                        'Provider tidak mengembalikan '
                        . 'checkout URL.'
                    );
                }

                /*
                |--------------------------------------------------------------------------
                | EXPIRED TIME FROM PROVIDER
                |--------------------------------------------------------------------------
                */

                $providerExpiredAt =
                    $this->resolveExpiredAt(
                        $providerResponse[
                            'expired_time'
                        ]
                        ?? null,
                        $expiredAt
                    );

                /*
                |--------------------------------------------------------------------------
                | LEGACY FEE STORAGE
                |--------------------------------------------------------------------------
                */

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

                /*
                |--------------------------------------------------------------------------
                | LEGACY TOTAL STORAGE
                |--------------------------------------------------------------------------
                |
                | amount_received = nilai bersih merchant.
                |
                | Dipertahankan sementara untuk compatibility database/web.
                |
                */

                $legacyTotalAmount =
                    (float) (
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

                /*
                |--------------------------------------------------------------------------
                | UPDATE LOCAL TRANSACTION
                |--------------------------------------------------------------------------
                */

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
                        $legacyTotalAmount,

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
                        'Transaksi berhasil dibuat '
                        . 'ke provider.',
                ]);

                $transaction->refresh();

                return response()->json([
                    'success' => true,

                    'message' =>
                        'Transaksi pembayaran berhasil dibuat.',

                    'data' => [
                        'reused' => false,

                        'payment' =>
                            $this->paymentResponse(
                                $transaction
                            ),
                    ],
                ], 201);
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

            return response()->json([
                'success' => false,

                'message' =>
                    $exception->getMessage(),
            ], 422);
        }
    }

    /**
     * Menampilkan detail/status transaksi pembayaran.
     */
    public function show(
        Request $request,
        CustomerPaymentTransaction $payment
    ): JsonResponse {
        $customer = $request->user();

        if (! $customer) {
            return response()->json([
                'success' => false,

                'message' =>
                    'Customer tidak terautentikasi.',
            ], 401);
        }

        /*
        |--------------------------------------------------------------------------
        | PAYMENT OWNERSHIP
        |--------------------------------------------------------------------------
        */

        if (
            (int) $payment->customer_id
            !==
            (int) $customer->id
            ||
            (int) $payment->account_id
            !==
            (int) $customer->account_id
        ) {
            return response()->json([
                'success' => false,

                'message' =>
                    'Transaksi pembayaran tidak ditemukan.',
            ], 404);
        }

        /*
        |--------------------------------------------------------------------------
        | EXPIRE LOCAL PENDING
        |--------------------------------------------------------------------------
        */

        if (
            $payment->status === 'PENDING'
            &&
            $payment->expired_at
            &&
            $payment->expired_at->isPast()
        ) {
            $payment->update([
                'status' =>
                    'EXPIRED',

                'last_message' =>
                    'Transaksi otomatis ditandai '
                    . 'kedaluwarsa karena melewati '
                    . 'expired_at.',
            ]);

            $payment->refresh();
        }

        return response()->json([
            'success' => true,

            'data' => [
                'payment' =>
                    $this->paymentResponse(
                        $payment
                    ),
            ],
        ]);
    }

    /**
     * Memastikan invoice masih dapat dibayar.
     */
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

        if (
            (float) $invoice->amount
            <= 0
        ) {
            throw new RuntimeException(
                'Nominal invoice tidak valid.'
            );
        }
    }

    /**
     * Generate merchant reference unik.
     */
    private function generateMerchantReference(
        Invoice $invoice
    ): string {
        do {
            $reference = strtoupper(
                substr(
                    'CPAY-'
                    . $invoice->invoice_number
                    . '-'
                    . now()->format(
                        'YmdHis'
                    )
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

    /**
     * Menandai transaksi pending yang sudah expired.
     */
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
                    'Transaksi otomatis ditandai '
                    . 'kedaluwarsa karena melewati '
                    . 'expired_at.',
            ]);
    }

    /**
     * Mendapatkan transaksi pending aktif
     * untuk invoice + payment method yang sama.
     */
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

    /**
     * Resolve expired_at provider.
     */
    private function resolveExpiredAt(
        mixed $providerExpiredTime,
        Carbon $fallback
    ): Carbon {
        if (
            is_numeric(
                $providerExpiredTime
            )
            &&
            (int) $providerExpiredTime
            > 0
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

    /**
     * Response transaksi untuk Mobile App.
     *
     * Jangan gunakan total_amount legacy sebagai
     * nominal yang harus dibayar customer.
     */
    private function paymentResponse(
        CustomerPaymentTransaction $payment
    ): array {
        $providerResponse =
            is_array(
                $payment->response_payload
            )
                ? $payment->response_payload
                : [];

        $amount =
            (float) $payment->amount;

        /*
        |--------------------------------------------------------------------------
        | CUSTOMER FEE
        |--------------------------------------------------------------------------
        */

        $customerFee =
            $this->normalizeProviderMoney(
                $providerResponse[
                    'fee_customer'
                ]
                ?? 0
            );

        /*
        |--------------------------------------------------------------------------
        | MERCHANT FEE
        |--------------------------------------------------------------------------
        */

        $merchantFee =
            $this->normalizeProviderMoney(
                $providerResponse[
                    'fee_merchant'
                ]
                ?? 0
            );

        /*
        |--------------------------------------------------------------------------
        | TOTAL PROVIDER FEE
        |--------------------------------------------------------------------------
        */

        $providerTotalFee =
            $this->normalizeProviderMoney(
                $providerResponse[
                    'total_fee'
                ]
                ?? $payment->fee_amount
                ?? 0
            );

        /*
        |--------------------------------------------------------------------------
        | CUSTOMER PAYABLE
        |--------------------------------------------------------------------------
        */

        $customerPayable =
            $amount
            + $customerFee;

        /*
        |--------------------------------------------------------------------------
        | MERCHANT NET
        |--------------------------------------------------------------------------
        */

        $merchantNet = null;

        if (
            array_key_exists(
                'amount_received',
                $providerResponse
            )
        ) {
            $merchantNet =
                $this->normalizeProviderMoney(
                    $providerResponse[
                        'amount_received'
                    ]
                );
        }

        return [
            'id' =>
                $payment->id,

            'invoice_id' =>
                $payment->invoice_id,

            'provider' =>
                $payment->provider,

            'environment' =>
                $payment->environment,

            'merchant_reference' =>
                $payment->merchant_reference,

            'provider_reference' =>
                $payment->provider_reference,

            'payment_method' =>
                $payment->payment_method,

            'payment_method_name' =>
                $payment->payment_method_name,

            'status' =>
                $payment->status,

            /*
            |--------------------------------------------------------------------------
            | CUSTOMER PAYMENT VALUES
            |--------------------------------------------------------------------------
            */

            'amount' =>
                $amount,

            'customer_fee' =>
                $customerFee,

            'customer_payable' =>
                $customerPayable,

            /*
            |--------------------------------------------------------------------------
            | MERCHANT / PROVIDER VALUES
            |--------------------------------------------------------------------------
            */

            'merchant_fee' =>
                $merchantFee,

            'provider_total_fee' =>
                $providerTotalFee,

            'merchant_net' =>
                $merchantNet,

            /*
            |--------------------------------------------------------------------------
            | LEGACY VALUES
            |--------------------------------------------------------------------------
            */

            'legacy' => [
                'fee_amount' =>
                    (float)
                    $payment->fee_amount,

                'total_amount' =>
                    (float)
                    $payment->total_amount,
            ],

            /*
            |--------------------------------------------------------------------------
            | PAYMENT INSTRUCTION
            |--------------------------------------------------------------------------
            */

            'checkout_url' =>
                $payment->checkout_url,

            'pay_code' =>
                $payment->pay_code,

            'qr_string' =>
                $payment->qr_string,

            'qr_url' =>
                $payment->qr_url,

            /*
            |--------------------------------------------------------------------------
            | TIME
            |--------------------------------------------------------------------------
            */

            'expired_at' =>
                $payment->expired_at
                    ?->toISOString(),

            'paid_at' =>
                $payment->paid_at
                    ?->toISOString(),

            'last_message' =>
                $payment->last_message,
        ];
    }

    /**
     * Normalisasi value uang dari response provider.
     */
    private function normalizeProviderMoney(
        mixed $value
    ): float {
        if (
            is_int($value)
            ||
            is_float($value)
            ||
            (
                is_string($value)
                &&
                is_numeric($value)
            )
        ) {
            return (float) $value;
        }

        if (is_array($value)) {
            return (float) (
                $value['flat']
                ?? 0
            );
        }

        return 0.0;
    }
}