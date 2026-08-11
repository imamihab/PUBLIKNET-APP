<?php

namespace App\Http\Controllers;

use App\Models\SubscriptionInvoice;
use App\Models\TenantSubscription;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class SubscriptionInvoiceController extends Controller
{
    public function markAsPaid(
        SubscriptionInvoice $subscriptionInvoice
    ): RedirectResponse {
        $this->ensureSuperAdmin();

        $subscriptionId =
            $subscriptionInvoice->tenant_subscription_id;

        try {
            DB::transaction(
                function () use ($subscriptionInvoice): void {
                    $invoice =
                        SubscriptionInvoice::query()
                            ->whereKey($subscriptionInvoice->id)
                            ->lockForUpdate()
                            ->firstOrFail();

                    if ($invoice->status === 'PAID') {
                        throw new \DomainException(
                            'Invoice ini sudah dibayar.'
                        );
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

                    $paidAt = now();

                    $isRenewal = Str::contains(
                        (string) $invoice->notes,
                        'RENEWAL_SUBSCRIPTION'
                    );

                    if ($isRenewal) {
                        $this->processRenewalPayment(
                            $invoice,
                            $subscription,
                            $paidAt,
                            $durationMonths
                        );
                    } else {
                        $this->processActivationPayment(
                            $invoice,
                            $subscription,
                            $paidAt,
                            $durationMonths
                        );
                    }
                }
            );
        } catch (\DomainException $exception) {
            return back()->with(
                'error',
                $exception->getMessage()
            );
        }

        return redirect()
            ->route(
                'platform.tenant-subscriptions.show',
                $subscriptionId
            )
            ->with(
                'success',
                'Invoice berhasil ditandai PAID dan subscription tenant telah diperbarui.'
            );
    }

    private function processActivationPayment(
        SubscriptionInvoice $invoice,
        TenantSubscription $subscription,
        Carbon $paidAt,
        int $durationMonths
    ): void {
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

        $periodEnd = $periodStart
            ->copy()
            ->addMonths($durationMonths);

        $subscription->update([
            'status' => 'ACTIVE',
            'started_at' => $periodStart,
            'expires_at' => $periodEnd,
            'trial_ends_at' => null,
            'cancelled_at' => null,
        ]);
        $subscription->account()->update([
        'status' => 'ACTIVE',
        ]);

    

        $this->markInvoicePaid(
            $invoice,
            $paidAt,
            $periodStart,
            $periodEnd,
            'ACTIVATION'
        );
    }

    private function processRenewalPayment(
        SubscriptionInvoice $invoice,
        TenantSubscription $subscription,
        Carbon $paidAt,
        int $durationMonths
    ): void {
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

        $periodStart =
            $subscription->expires_at
            && $subscription->expires_at->isFuture()
                ? $subscription->expires_at->copy()
                : $paidAt->copy();

        $periodEnd = $periodStart
            ->copy()
            ->addMonths($durationMonths);

        $subscription->update([
            'status' => 'ACTIVE',
            'expires_at' => $periodEnd,
            'cancelled_at' => null,
        ]);

        $this->markInvoicePaid(
            $invoice,
            $paidAt,
            $periodStart,
            $periodEnd,
            'RENEWAL'
        );
    }

    private function markInvoicePaid(
        SubscriptionInvoice $invoice,
        Carbon $paidAt,
        Carbon $periodStart,
        Carbon $periodEnd,
        string $paymentType
    ): void {
        $invoice->update([
            'status' => 'PAID',
            'paid_at' => $paidAt,
            'payment_method' => 'MANUAL',
            'gateway_name' => null,
            'period_start' => $periodStart->toDateString(),
            'period_end' => $periodEnd->toDateString(),
            'notes' => trim(
                ($invoice->notes ?? '')
                . PHP_EOL
                . 'PAYMENT_TYPE: '
                . $paymentType
                . PHP_EOL
                . 'Ditandai PAID manual oleh SUPER_ADMIN pada '
                . $paidAt->format('Y-m-d H:i:s')
            ),
        ]);
    }

    public function cancel(
        SubscriptionInvoice $subscriptionInvoice
    ): RedirectResponse {
        $this->ensureSuperAdmin();

        if ($subscriptionInvoice->status === 'PAID') {
            return back()->with(
                'error',
                'Invoice yang sudah dibayar tidak dapat dibatalkan.'
            );
        }

        if ($subscriptionInvoice->status === 'CANCELLED') {
            return back()->with(
                'error',
                'Invoice ini sudah dibatalkan.'
            );
        }

        $subscriptionInvoice->update([
            'status' => 'CANCELLED',
            'notes' => trim(
                ($subscriptionInvoice->notes ?? '')
                . PHP_EOL
                . 'Invoice dibatalkan oleh SUPER_ADMIN pada '
                . now()->format('Y-m-d H:i:s')
            ),
        ]);

        return back()->with(
            'success',
            'Invoice berhasil dibatalkan.'
        );
    }

    public function destroy(
        SubscriptionInvoice $subscriptionInvoice
    ): RedirectResponse {
        $this->ensureSuperAdmin();

        $subscriptionId =
            $subscriptionInvoice->tenant_subscription_id;

        DB::transaction(
            function () use (
                $subscriptionInvoice,
                $subscriptionId
            ): void {
                $invoice =
                    SubscriptionInvoice::query()
                        ->whereKey($subscriptionInvoice->id)
                        ->lockForUpdate()
                        ->firstOrFail();

                $wasPaid =
                    $invoice->status === 'PAID';

                $invoice->delete();

                if (!$wasPaid) {
                    return;
                }

                $subscription =
                    TenantSubscription::query()
                        ->whereKey($subscriptionId)
                        ->lockForUpdate()
                        ->firstOrFail();

                $remainingPaidInvoices =
                    SubscriptionInvoice::query()
                        ->where(
                            'tenant_subscription_id',
                            $subscriptionId
                        )
                        ->where(
                            'status',
                            'PAID'
                        )
                        ->orderBy('period_start')
                        ->get();

                if ($remainingPaidInvoices->isEmpty()) {
                    $subscription->update([
                        'status' => 'PENDING_PAYMENT',
                        'started_at' => null,
                        'expires_at' => null,
                        'trial_ends_at' => null,
                        'cancelled_at' => null,
                    ]);

                    return;
                }

                $firstPeriodStart =
                    $remainingPaidInvoices->min('period_start');

                $lastPeriodEnd =
                    $remainingPaidInvoices->max('period_end');

                $subscription->update([
                    'status' =>
                        Carbon::parse($lastPeriodEnd)->isFuture()
                            ? 'ACTIVE'
                            : 'OVERDUE',

                    'started_at' =>
                        $subscription->started_at
                        ?? Carbon::parse(
                            $firstPeriodStart
                        )->startOfDay(),

                    'expires_at' =>
                        Carbon::parse(
                            $lastPeriodEnd
                        )->endOfDay(),

                    'cancelled_at' => null,
                ]);
            }
        );

        return redirect()
            ->route(
                'platform.tenant-subscriptions.show',
                $subscriptionId
            )
            ->with(
                'success',
                'Invoice berhasil dihapus dan masa aktif subscription telah dihitung ulang.'
            );
    }

    private function ensureSuperAdmin(): void
    {
        $user = auth()->user();

        if (
            !$user
            ||
            $user->role !== 'SUPER_ADMIN'
        ) {
            abort(403);
        }
    }
}