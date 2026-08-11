<?php

namespace App\Services\Subscriptions;

use App\Models\SubscriptionInvoice;
use App\Models\TenantSubscription;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class SubscriptionInvoicePaymentService
{
    public function markAsPaid(
        SubscriptionInvoice $subscriptionInvoice,
        string $paymentMethod,
        ?string $gatewayName = null,
        ?string $paymentReference = null,
        ?array $gatewayResponse = null,
        ?Carbon $paidAt = null,
        ?string $note = null
    ): SubscriptionInvoice {
        $paidAt ??= now();

        return DB::transaction(
            function () use (
                $subscriptionInvoice,
                $paymentMethod,
                $gatewayName,
                $paymentReference,
                $gatewayResponse,
                $paidAt,
                $note
            ): SubscriptionInvoice {
                $invoice =
                    SubscriptionInvoice::query()
                        ->whereKey($subscriptionInvoice->id)
                        ->lockForUpdate()
                        ->firstOrFail();

                /*
                 * Idempotensi callback.
                 *
                 * Callback provider dapat dikirim berkali-kali.
                 * Invoice yang sudah PAID cukup dikembalikan.
                 */
                if ($invoice->status === 'PAID') {
                    return $invoice;
                }

                if ($invoice->status === 'CANCELLED') {
                    throw new \DomainException(
                        'Invoice yang sudah dibatalkan tidak dapat dibayar.'
                    );
                }

                $subscription =
                    TenantSubscription::query()
                        ->whereKey(
                            $invoice->tenant_subscription_id
                        )
                        ->lockForUpdate()
                        ->firstOrFail();

                $subscription->load('plan');

                $plan = $subscription->plan;

                if (!$plan) {
                    throw new \DomainException(
                        'Plan subscription tidak ditemukan.'
                    );
                }

                $durationMonths = max(
                    1,
                    (int) $plan->duration_months
                );

                $isRenewal = Str::contains(
                    (string) $invoice->notes,
                    'RENEWAL_SUBSCRIPTION'
                );

                if ($isRenewal) {
                    [
                        $periodStart,
                        $periodEnd,
                        $paymentType,
                    ] = $this->processRenewalPayment(
                        $invoice,
                        $subscription,
                        $paidAt,
                        $durationMonths
                    );
                } else {
                    [
                        $periodStart,
                        $periodEnd,
                        $paymentType,
                    ] = $this->processActivationPayment(
                        $invoice,
                        $subscription,
                        $paidAt,
                        $durationMonths
                    );
                }

                $invoice->update([
                    'status' => 'PAID',
                    'paid_at' => $paidAt,

                    'payment_method' =>
                        $paymentMethod,

                    'gateway_name' =>
                        $gatewayName,

                    'payment_reference' =>
                        $paymentReference,

                    'gateway_response' =>
                        $gatewayResponse,

                    'period_start' =>
                        $periodStart->toDateString(),

                    'period_end' =>
                        $periodEnd->toDateString(),

                    'notes' => trim(
                        ($invoice->notes ?? '')
                        . PHP_EOL
                        . 'PAYMENT_TYPE: '
                        . $paymentType
                        . PHP_EOL
                        . (
                            $note
                            ?: 'Invoice dibayar pada '
                                . $paidAt->format(
                                    'Y-m-d H:i:s'
                                )
                        )
                    ),
                ]);

                return $invoice->fresh();
            }
        );
    }

    private function processActivationPayment(
        SubscriptionInvoice $invoice,
        TenantSubscription $subscription,
        Carbon $paidAt,
        int $durationMonths
    ): array {
        if (
            $subscription->status !== 'PENDING_PAYMENT'
            ||
            !is_null($subscription->started_at)
            ||
            !is_null($subscription->expires_at)
        ) {
            throw new \DomainException(
                'Invoice aktivasi ini sudah tidak berlaku karena subscription telah pernah diaktifkan.'
            );
        }

        $periodStart = $paidAt->copy();

        $periodEnd =
            $periodStart
                ->copy()
                ->addMonths($durationMonths);

        $subscription->update([
            'status' => 'ACTIVE',

            'started_at' =>
                $periodStart,

            'expires_at' =>
                $periodEnd
                    ->copy()
                    ->endOfDay(),

            'trial_ends_at' => null,
            'cancelled_at' => null,
        ]);

        return [
            $periodStart,
            $periodEnd,
            'ACTIVATION',
        ];
    }

    private function processRenewalPayment(
        SubscriptionInvoice $invoice,
        TenantSubscription $subscription,
        Carbon $paidAt,
        int $durationMonths
    ): array {
        if (
            $subscription->status === 'PENDING_PAYMENT'
            ||
            is_null($subscription->started_at)
        ) {
            throw new \DomainException(
                'Invoice renewal tidak dapat dibayar sebelum subscription pernah diaktifkan.'
            );
        }

        if ($subscription->status === 'CANCELLED') {
            throw new \DomainException(
                'Subscription yang dibatalkan tidak dapat diperpanjang.'
            );
        }

        $wasOverdue =
            $this->isInvoiceOverdue(
                $invoice,
                $paidAt
            );

        if ($wasOverdue) {
            $periodStart =
                $paidAt->copy();

            $periodEnd =
                $periodStart
                    ->copy()
                    ->addMonths(
                        $durationMonths
                    );

            $paymentType =
                'RENEWAL_OVERDUE';
        } else {
            if (
                is_null($invoice->period_start)
                ||
                is_null($invoice->period_end)
            ) {
                throw new \DomainException(
                    'Periode invoice renewal belum lengkap.'
                );
            }

            $periodStart =
                Carbon::parse(
                    $invoice->period_start
                )->startOfDay();

            $periodEnd =
                Carbon::parse(
                    $invoice->period_end
                )->endOfDay();

            $paymentType =
                'RENEWAL_ON_TIME';
        }

        $subscription->update([
            'status' => 'ACTIVE',

            'expires_at' =>
                $periodEnd
                    ->copy()
                    ->endOfDay(),

            'cancelled_at' => null,
        ]);

        return [
            $periodStart,
            $periodEnd,
            $paymentType,
        ];
    }

    private function isInvoiceOverdue(
        SubscriptionInvoice $invoice,
        Carbon $paidAt
    ): bool {
        if ($invoice->status === 'OVERDUE') {
            return true;
        }

        if (is_null($invoice->due_date)) {
            return false;
        }

        $dueDateEnd =
            Carbon::parse(
                $invoice->due_date
            )->endOfDay();

        return $paidAt->greaterThan(
            $dueDateEnd
        );
    }
}