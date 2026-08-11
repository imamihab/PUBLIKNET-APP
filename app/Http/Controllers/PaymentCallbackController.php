<?php

namespace App\Http\Controllers;

use App\Models\PaymentGateway;
use App\Models\PaymentTransaction;
use App\Services\Payments\PaymentGatewayFactory;
use App\Services\Subscriptions\SubscriptionInvoicePaymentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Throwable;
use App\Services\WhatsAppSenderService;
use Illuminate\Support\Facades\Log;

class PaymentCallbackController extends Controller
{
    public function tripay(
    Request $request,
    PaymentGatewayFactory $gatewayFactory,
    SubscriptionInvoicePaymentService $paymentService,
    WhatsAppSenderService $whatsAppSender
    ): JsonResponse {
        $rawBody =
            $request->getContent();

        $signature =
            $request->header(
                'X-Callback-Signature'
            );

        $event =
            $request->header(
                'X-Callback-Event'
            );

        if ($event !== 'payment_status') {
            return response()->json(
                [
                    'success' => false,
                    'message' => 'Callback event tidak didukung.',
                ],
                400
            );
        }

        $gatewayModel =
            PaymentGateway::query()
                ->where(
                    'provider',
                    'TRIPAY'
                )
                ->where(
                    'status',
                    'ACTIVE'
                )
                ->where(
                    'is_default',
                    true
                )
                ->first();

        if (!$gatewayModel) {
            return response()->json(
                [
                    'success' => false,
                    'message' => 'Tripay gateway aktif tidak ditemukan.',
                ],
                404
            );
        }

        $gateway =
            $gatewayFactory->make(
                $gatewayModel
            );

        if (
            !$gateway->verifyCallback(
                $rawBody,
                $signature
            )
        ) {
            return response()->json(
                [
                    'success' => false,
                    'message' => 'Callback signature tidak valid.',
                ],
                403
            );
        }

        $payload =
            $request->json()->all();

        $merchantReference =
            $payload['merchant_ref']
            ?? null;

        $providerReference =
            $payload['reference']
            ?? null;

        $providerStatus =
            strtoupper(
                (string) (
                    $payload['status']
                    ?? ''
                )
            );

        if (
            !$merchantReference
            && !$providerReference
        ) {
            return response()->json(
                [
                    'success' => false,
                    'message' => 'Reference transaksi tidak ditemukan.',
                ],
                422
            );
        }
        $paidInvoiceId = null;
        try {
            DB::transaction(
                function () use (
                    $merchantReference,
                    $providerReference,
                    $providerStatus,
                    $payload,
                    $gatewayModel,
                    $paymentService,
                    &$paidInvoiceId
                ): void {
                    $transaction =
                        PaymentTransaction::query()
                            ->where(
                                'payment_gateway_id',
                                $gatewayModel->id
                            )
                            ->where(
                                function ($query) use (
                                    $merchantReference,
                                    $providerReference
                                ) {
                                    if ($merchantReference) {
                                        $query->orWhere(
                                            'merchant_reference',
                                            $merchantReference
                                        );
                                    }

                                    if ($providerReference) {
                                        $query->orWhere(
                                            'provider_reference',
                                            $providerReference
                                        );
                                    }
                                }
                            )
                            ->lockForUpdate()
                            ->firstOrFail();

                    /*
                     * Callback dapat dikirim berulang.
                     */
                    if (
                        $transaction->status === 'PAID'
                        && $providerStatus === 'PAID'
                    ) {
                        $transaction->update([
                            'callback_payload' =>
                                $payload,

                            'last_message' =>
                                'Callback PAID diterima kembali dan diabaikan.',
                        ]);

                        return;
                    }

                    $mappedStatus =
                        match ($providerStatus) {
                            'PAID' =>
                                'PAID',

                            'FAILED' =>
                                'FAILED',

                            'EXPIRED' =>
                                'EXPIRED',

                            'REFUND' =>
                                'REFUNDED',

                            default =>
                                'PENDING',
                        };

                    $paidAt =
                        $this->resolvePaidAt(
                            $payload
                        );

                    $transaction->update([
                        'status' =>
                            $mappedStatus,

                        'provider_reference' =>
                            $providerReference
                            ?: $transaction
                                ->provider_reference,

                        'paid_at' =>
                            $mappedStatus === 'PAID'
                                ? $paidAt
                                : $transaction->paid_at,

                        'callback_payload' =>
                            $payload,

                        'last_message' =>
                            'Callback Tripay diterima dengan status '
                            . $providerStatus
                            . '.',
                    ]);

                    if ($mappedStatus !== 'PAID') {
                        return;
                    }

                    $invoice =
                        $transaction
                            ->subscriptionInvoice()
                            ->lockForUpdate()
                            ->firstOrFail();

                    $paymentService->markAsPaid(
                        subscriptionInvoice:
                            $invoice,

                        paymentMethod:
                            $transaction
                                ->payment_method
                            ?: 'TRIPAY',

                        gatewayName:
                            'TRIPAY',

                        paymentReference:
                            $transaction
                                ->provider_reference,

                        gatewayResponse:
                            $payload,

                        paidAt:
                            $paidAt,

                        note:
                            'Dibayar melalui Tripay pada '
                            . $paidAt->format(
                                'Y-m-d H:i:s'
                            )
                    );
                    $paidInvoiceId = $invoice->id;

                    /*
                     * Percobaan pembayaran lain untuk invoice yang sama
                     * dibatalkan agar tidak tetap dianggap aktif.
                     */
                    PaymentTransaction::query()
                        ->where(
                            'subscription_invoice_id',
                            $invoice->id
                        )
                        ->whereKeyNot(
                            $transaction->id
                        )
                        ->where(
                            'status',
                            'PENDING'
                        )
                        ->update([
                            'status' =>
                                'CANCELLED',

                            'cancelled_at' =>
                                now(),

                            'last_message' =>
                                'Dibatalkan karena invoice sudah dibayar melalui transaksi lain.',
                        ]);
                }
            );
        } catch (Throwable $exception) {
            report($exception);

            return response()->json(
                [
                    'success' => false,
                    'message' => $exception->getMessage(),
                ],
                500
            );
        }
        if ($paidInvoiceId) {
    try {
        $paidInvoice =
            \App\Models\SubscriptionInvoice::query()
                ->with([
                    'account',
                    'subscription.plan',
                ])
                ->find($paidInvoiceId);

        $account =
            $paidInvoice?->account;

        if ($paidInvoice && $account) {
            $planName =
                $paidInvoice
                    ->subscription
                    ?->plan
                    ?->name
                ?? '-';

            $message =
                "✅ *PEMBAYARAN BERHASIL*\n\n"
                . "Halo *"
                . ($account->name ?? 'Pelanggan')
                . "*,\n\n"
                . "Pembayaran subscription PublikNet telah kami terima.\n\n"
                . "Nomor Invoice: *"
                . $paidInvoice->invoice_number
                . "*\n"
                . "Paket: *"
                . $planName
                . "*\n"
                . "Nominal: *Rp "
                . number_format(
                    (float) $paidInvoice->amount,
                    0,
                    ',',
                    '.'
                )
                . "*\n"
                . "Metode: *"
                . (
                    $paidInvoice->payment_method
                    ?: 'TRIPAY'
                )
                . "*\n"
                . "Status: *LUNAS*\n"
                . "Masa Aktif: *"
                . (
                    $paidInvoice->period_start
                        ?->format('d M Y')
                    ?? '-'
                )
                . " s.d. "
                . (
                    $paidInvoice->period_end
                        ?->format('d M Y')
                    ?? '-'
                )
                . "*\n\n"
                . "Terima kasih telah menggunakan PublikNet.";

            $whatsAppSender
                ->sendFromPlatformToAccount(
                    recipientAccount:
                        $account,

                    message:
                        $message
                );
        }
    } catch (Throwable $exception) {
        report($exception);

        Log::error(
            'Subscription payment WhatsApp failed.',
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
    }

    protected function resolvePaidAt(
        array $payload
    ): Carbon {
        $paidAt =
            $payload['paid_at']
            ?? null;

        if (
            is_numeric($paidAt)
            && (int) $paidAt > 0
        ) {
            return Carbon::createFromTimestamp(
                (int) $paidAt,
                'UTC'
            )->setTimezone(
                config('app.timezone', 'Asia/Jakarta')
            );
        }

        if (
            is_string($paidAt)
            && $paidAt !== ''
        ) {
            return Carbon::parse(
                $paidAt,
                'UTC'
            )->setTimezone(
                config('app.timezone', 'Asia/Jakarta')
            );
        }

        return now();
    }
}