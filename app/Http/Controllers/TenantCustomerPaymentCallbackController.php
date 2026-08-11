<?php

namespace App\Http\Controllers;

use App\Models\CustomerPaymentTransaction;
use App\Models\CustomerService;
use App\Models\Invoice;
use App\Models\TenantPaymentGateway;
use App\Models\Transaction;
use App\Services\Payments\Tenant\Providers\TenantTripayGateway;
use App\Services\SuspendService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use RuntimeException;
use Throwable;
use App\Models\Account;
use App\Services\WhatsAppSenderService;
use App\Services\WhatsAppTemplateService;

class TenantCustomerPaymentCallbackController extends Controller
{
    public function tripay(
        Request $request,
        WhatsAppSenderService $whatsAppSender
    ): JsonResponse {
        $rawBody =
            $request->getContent();

        $signature =
            $request->header(
                'X-Callback-Signature'
            );

        $callbackEvent =
            $request->header(
                'X-Callback-Event'
            );

        $payload =
            $request->json()->all();
        $paidInvoiceId = null;

        try {
            if (
                !is_array($payload)
                ||
                empty($payload)
            ) {
                throw new RuntimeException(
                    'Payload callback tidak valid.'
                );
            }

            $merchantReference =
                (string) (
                    $payload['merchant_ref']
                    ?? ''
                );

            $providerReference =
                (string) (
                    $payload['reference']
                    ?? ''
                );

            if (
                $merchantReference === ''
                &&
                $providerReference === ''
            ) {
                throw new RuntimeException(
                    'Reference transaksi tidak ditemukan.'
                );
            }

            $transaction =
                CustomerPaymentTransaction::query()
                    ->with([
                        'invoice',
                        'tenantPaymentGateway',
                    ])
                    ->where(
                        function ($query) use (
                            $merchantReference,
                            $providerReference
                        ): void {
                            if (
                                $merchantReference !== ''
                            ) {
                                $query->where(
                                    'merchant_reference',
                                    $merchantReference
                                );
                            }

                            if (
                                $providerReference !== ''
                            ) {
                                $query->orWhere(
                                    'provider_reference',
                                    $providerReference
                                );
                            }
                        }
                    )
                    ->first();

            if (!$transaction) {
                throw new RuntimeException(
                    'Transaksi customer tidak ditemukan.'
                );
            }

            $gateway =
                $transaction->tenantPaymentGateway;

            if (
                !$gateway
                ||
                $gateway->provider !== 'TRIPAY'
            ) {
                throw new RuntimeException(
                    'Gateway Tripay transaksi tidak ditemukan.'
                );
            }

            $tripay =
                new TenantTripayGateway(
                    $gateway
                );

            if (
                !$tripay->verifyCallback(
                    $rawBody,
                    $signature
                )
            ) {
                return response()->json(
                    [
                        'success' => false,
                        'message' =>
                            'Invalid callback signature.',
                    ],
                    403
                );
            }

            if (
                $callbackEvent
                &&
                $callbackEvent !== 'payment_status'
            ) {
                return response()->json([
                    'success' => true,
                    'message' =>
                        'Callback event diabaikan.',
                ]);
            }

            $providerStatus =
                strtoupper(
                    (string) (
                        $payload['status']
                        ?? ''
                    )
                );

            DB::transaction(
                function () use (
                    $transaction,
                    $payload,
                    $providerStatus,
                    &$paidInvoiceId
                ): void {
                    $lockedTransaction =
                        CustomerPaymentTransaction::query()
                            ->whereKey(
                                $transaction->id
                            )
                            ->lockForUpdate()
                            ->firstOrFail();

                    $invoice =
                        Invoice::query()
                            ->whereKey(
                                $lockedTransaction->invoice_id
                            )
                            ->lockForUpdate()
                            ->firstOrFail();

                    $wasAlreadyPaid =
                        $lockedTransaction->status === 'PAID'
                        || $invoice->status === 'PAID';

                    $lockedTransaction->update([
                        'provider_reference' =>
                            $payload['reference']
                            ?? $lockedTransaction
                                ->provider_reference,

                        'callback_payload' =>
                            $payload,

                        'last_message' =>
                            'Callback Tripay diterima dengan status '
                            . (
                                $providerStatus
                                ?: 'UNKNOWN'
                            )
                            . '.',
                    ]);

                    match ($providerStatus) {
                        'PAID' =>
                            $this->handlePaid(
                                $lockedTransaction,
                                $invoice,
                                $payload
                            ),

                        'EXPIRED' =>
                            $this->handleExpired(
                                $lockedTransaction
                            ),

                        'FAILED' =>
                            $this->handleFailed(
                                $lockedTransaction,
                                $payload
                            ),

                        'CANCELLED' =>
                            $this->handleCancelled(
                                $lockedTransaction
                            ),

                        'REFUND' =>
                            $this->handleRefund(
                                $lockedTransaction
                            ),

                        default =>
                            $this->handlePending(
                                $lockedTransaction,
                                $providerStatus
                            ),
                    };
                        if (
                        $providerStatus === 'PAID'
                        && !$wasAlreadyPaid
                    ) {
                        $paidInvoiceId = $invoice->id;
                    }
                }
            );

            if ($paidInvoiceId) {
    try {
        $paidInvoice =
            Invoice::query()
                ->with([
                    'account',
                    'service.customer',
                    'service.package',
                    'service.nas',
                ])
                ->find($paidInvoiceId);

        $account =
            $paidInvoice?->account;

        $customer =
            $paidInvoice?->service?->customer;

        $message =
            $paidInvoice
                ? WhatsAppTemplateService::render(
                    code: 'payment_paid',
                    invoice: $paidInvoice,
                    accountId:
                        (int) $paidInvoice->account_id
                )
                : null;

        if (
            $paidInvoice
            && $account
            && $customer
            && filled($message)
        ) {
            $whatsAppSender
                ->sendFromAccountToCustomer(
                    senderAccount:
                        $account,

                    customerName:
                        $customer->full_name
                        ?? $customer->name
                        ?? 'Customer',

                    customerPhone:
                        $customer->phone,

                    message:
                        $message
                );
        }
    } catch (Throwable $exception) {
        report($exception);

        Log::error(
            'Customer payment WhatsApp failed.',
            [
                'invoice_id' =>
                    $paidInvoiceId,

                'message' =>
                    $exception->getMessage(),
            ]
        );
    }
}

            return response()->json([
                'success' => true,
            ]);
        } catch (Throwable $exception) {
            report($exception);

            Log::error(
                'Tenant customer Tripay callback failed.',
                [
                    'message' =>
                        $exception->getMessage(),

                    'payload' =>
                        $payload,

                    'callback_event' =>
                        $callbackEvent,
                ]
            );

            return response()->json(
                [
                    'success' => false,
                    'message' =>
                        $exception->getMessage(),
                ],
                500
            );
        }
    }

    private function handlePaid(
        CustomerPaymentTransaction $transaction,
        Invoice $invoice,
        array $payload
    ): void {
        $paidAt =
            $this->resolvePaidAt(
                $payload
            );

        $transaction->update([
            'status' =>
                'PAID',

            'paid_at' =>
                $paidAt,

            'last_message' =>
                'Pembayaran Tripay berhasil.',
        ]);

        if ($invoice->status !== 'PAID') {
            $invoice->update([
                'status' =>
                    'PAID',

                'paid_at' =>
                    $paidAt,

                'payment_method' =>
                    $transaction
                        ->payment_method,

                'gateway_name' =>
                    $transaction
                        ->provider,
            ]);
        }

        Transaction::query()
            ->firstOrCreate(
                [
                    'invoice_id' =>
                        $invoice->id,

                    'transaction_reference' =>
                        $transaction
                            ->provider_reference
                        ?: $transaction
                            ->merchant_reference,
                ],
                [
                    'account_id' =>
                        $invoice->account_id,

                    'customer_id' =>
                        $invoice->customer_id,

                    'payment_method' =>
                        $transaction
                            ->payment_method,

                    'gateway_name' =>
                        $transaction
                            ->provider,

                    'amount' =>
                        $invoice->amount,

                    'status' =>
                        'SUCCESS',

                    'paid_at' =>
                        $paidAt,
                ]
            );

        $remainingInvoice =
            Invoice::query()
                ->where(
                    'account_id',
                    $invoice->account_id
                )
                ->where(
                    'customer_id',
                    $invoice->customer_id
                )
                ->where(
                    'status',
                    'UNPAID'
                )
                ->count();

        if ($remainingInvoice === 0) {
            $services =
                CustomerService::query()
                    ->where(
                        'account_id',
                        $invoice->account_id
                    )
                    ->where(
                        'customer_id',
                        $invoice->customer_id
                    )
                    ->get();

            foreach ($services as $service) {
                $service->update([
                    'member_status' =>
                        'ACTIVE',

                    'status' =>
                        'ACTIVE',
                ]);

                SuspendService::unsuspend(
                    $service
                );
            }
        }
    }

    private function handleExpired(
        CustomerPaymentTransaction $transaction
    ): void {
        if ($transaction->status !== 'PAID') {
            $transaction->update([
                'status' =>
                    'EXPIRED',

                'last_message' =>
                    'Transaksi Tripay kedaluwarsa.',
            ]);
        }
    }

    private function handleFailed(
        CustomerPaymentTransaction $transaction,
        array $payload
    ): void {
        if ($transaction->status !== 'PAID') {
            $transaction->update([
                'status' =>
                    'FAILED',

                'last_message' =>
                    $payload['message']
                    ?? 'Transaksi Tripay gagal.',
            ]);
        }
    }

    private function handleCancelled(
        CustomerPaymentTransaction $transaction
    ): void {
        if ($transaction->status !== 'PAID') {
            $transaction->update([
                'status' =>
                    'CANCELLED',

                'cancelled_at' =>
                    now(),

                'last_message' =>
                    'Transaksi Tripay dibatalkan.',
            ]);
        }
    }

    private function handleRefund(
        CustomerPaymentTransaction $transaction
    ): void {
        $transaction->update([
            'status' =>
                'REFUND',

            'last_message' =>
                'Transaksi Tripay direfund.',
        ]);
    }

    private function handlePending(
        CustomerPaymentTransaction $transaction,
        string $providerStatus
    ): void {
        if ($transaction->status !== 'PAID') {
            $transaction->update([
                'status' =>
                    $providerStatus !== ''
                        ? $providerStatus
                        : 'PENDING',

                'last_message' =>
                    'Callback Tripay diterima, pembayaran belum selesai.',
            ]);
        }
    }

    private function resolvePaidAt(
        array $payload
    ): Carbon {
        $paidAt =
            $payload['paid_at']
            ?? null;

        if (
            is_numeric($paidAt)
            &&
            (int) $paidAt > 0
        ) {
            return Carbon::createFromTimestamp(
                (int) $paidAt,
                'UTC'
            )->setTimezone(
                config(
                    'app.timezone',
                    'Asia/Jakarta'
                )
            );
        }

        if (
            is_string($paidAt)
            &&
            $paidAt !== ''
        ) {
            return Carbon::parse(
                $paidAt,
                'UTC'
            )->setTimezone(
                config(
                    'app.timezone',
                    'Asia/Jakarta'
                )
            );
        }

        return now();
    }
}