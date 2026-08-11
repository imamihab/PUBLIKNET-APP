<?php

namespace App\Console\Commands;

use App\Models\SubscriptionInvoice;
use App\Models\TenantSubscription;
use Illuminate\Console\Command;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class UpdateTenantSubscriptionStatuses extends Command
{
    /**
     * Jalankan manual:
     *
     * php artisan subscriptions:update-statuses
     *
     * Ubah grace period:
     *
     * php artisan subscriptions:update-statuses --grace-days=5
     */
    protected $signature = 'subscriptions:update-statuses
                            {--grace-days=3 : Jumlah hari grace period setelah subscription berakhir}';

    protected $description =
        'Update status invoice dan subscription tenant secara otomatis';

    public function handle(): int
    {
        $now = now();

        $graceDays = max(
            0,
            (int) $this->option('grace-days')
        );

        $invoiceOverdueCount =
            $this->updateOverdueInvoices($now);

        $subscriptionOverdueCount =
            $this->updateOverdueSubscriptions($now);

        $subscriptionSuspendedCount =
            $this->suspendExpiredGracePeriods(
                $now,
                $graceDays
            );

        $this->newLine();

        $this->info(
            'Subscription status update selesai.'
        );

        $this->table(
            [
                'Proses',
                'Jumlah',
            ],
            [
                [
                    'Invoice menjadi OVERDUE',
                    $invoiceOverdueCount,
                ],
                [
                    'Subscription menjadi OVERDUE',
                    $subscriptionOverdueCount,
                ],
                [
                    'Subscription menjadi SUSPENDED',
                    $subscriptionSuspendedCount,
                ],
            ]
        );

        return self::SUCCESS;
    }

    /**
     * Invoice belum dibayar yang melewati due date
     * diubah menjadi OVERDUE.
     */
    private function updateOverdueInvoices(
        Carbon $now
    ): int {
        return SubscriptionInvoice::query()
            ->whereIn(
                'status',
                [
                    'UNPAID',
                    'PENDING',
                    'FAILED',
                ]
            )
            ->whereNotNull('due_date')
            ->whereDate(
                'due_date',
                '<',
                $now->toDateString()
            )
            ->update([
                'status' => 'OVERDUE',
                'updated_at' => $now,
            ]);
    }

    /**
     * Subscription ACTIVE/TRIAL yang masa aktifnya
     * sudah lewat diubah menjadi OVERDUE.
     */
    private function updateOverdueSubscriptions(
        Carbon $now
    ): int {
        return TenantSubscription::query()
            ->whereIn(
                'status',
                [
                    'ACTIVE',
                    'TRIAL',
                ]
            )
            ->whereNotNull('expires_at')
            ->where(
                'expires_at',
                '<=',
                $now
            )
            ->update([
                'status' => 'OVERDUE',
                'updated_at' => $now,
            ]);
    }

    /**
     * Subscription OVERDUE yang grace period-nya
     * telah habis diubah menjadi SUSPENDED.
     */
    private function suspendExpiredGracePeriods(
        Carbon $now,
        int $graceDays
    ): int {
        $suspendedCount = 0;

        TenantSubscription::query()
            ->where(
                'status',
                'OVERDUE'
            )
            ->whereNotNull('expires_at')
            ->orderBy('id')
            ->chunkById(
                100,
                function (
                    $subscriptions
                ) use (
                    $now,
                    $graceDays,
                    &$suspendedCount
                ): void {
                    foreach (
                        $subscriptions
                        as
                        $subscription
                    ) {
                        $expiresAt =
                            Carbon::parse(
                                $subscription->expires_at
                            );

                        $graceEndsAt =
                            $expiresAt
                                ->copy()
                                ->addDays(
                                    $graceDays
                                );

                        if (
                            $graceEndsAt->isAfter($now)
                        ) {
                            continue;
                        }

                        DB::transaction(
                            function () use (
                                $subscription,
                                $now,
                                &$suspendedCount
                            ): void {
                                $updated =
                                    TenantSubscription::query()
                                        ->whereKey(
                                            $subscription->id
                                        )
                                        ->where(
                                            'status',
                                            'OVERDUE'
                                        )
                                        ->update([
                                            'status' =>
                                                'SUSPENDED',

                                            'updated_at' =>
                                                $now,
                                        ]);

                                if ($updated > 0) {
                                    $suspendedCount++;
                                }
                            }
                        );
                    }
                }
            );

        return $suspendedCount;
    }
}