<?php

namespace App\Console\Commands;

use App\Models\SubscriptionInvoice;
use App\Models\TenantSubscription;
use App\Services\WhatsAppSenderService;
use Illuminate\Console\Command;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use RuntimeException;
use Throwable;

class GenerateSubscriptionRenewalInvoices extends Command
{
    /**
     * Contoh:
     *
     * php artisan subscriptions:generate-renewal-invoices
     * php artisan subscriptions:generate-renewal-invoices --days-before=7
     */
    protected $signature =
        'subscriptions:generate-renewal-invoices
        {--days-before=7 : Invoice dibuat beberapa hari sebelum period_end invoice terakhir}';

    protected $description =
        'Generate invoice renewal berdasarkan period_end invoice PAID terakhir';

    public function handle(
        WhatsAppSenderService $whatsAppSender
    ): int {
        $today = now()->startOfDay();

        $daysBefore = max(
            0,
            (int) $this->option('days-before')
        );

        $created = 0;
        $skipped = 0;
        $failed = 0;
        $whatsAppSent = 0;
        $whatsAppFailed = 0;

        TenantSubscription::query()
            ->with([
                'account',
                'plan',
            ])
            ->whereIn(
                'status',
                [
                    'ACTIVE',
                    'OVERDUE',
                    'SUSPENDED',
                ]
            )
            ->orderBy('id')
            ->chunkById(
                100,
                function ($subscriptions) use (
                    $today,
                    $daysBefore,
                    $whatsAppSender,
                    &$created,
                    &$skipped,
                    &$failed,
                    &$whatsAppSent,
                    &$whatsAppFailed
                ): void {
                    foreach ($subscriptions as $subscription) {
                        try {
                            if (
                                !$subscription->account
                                || !$subscription->plan
                            ) {
                                $failed++;

                                $this->error(
                                    "Subscription ID {$subscription->id}: account atau plan tidak ditemukan."
                                );

                                continue;
                            }

                            $lastPaidInvoice =
                                SubscriptionInvoice::query()
                                    ->where(
                                        'tenant_subscription_id',
                                        $subscription->id
                                    )
                                    ->where(
                                        'status',
                                        'PAID'
                                    )
                                    ->whereNotNull(
                                        'period_end'
                                    )
                                    ->orderByDesc(
                                        'period_end'
                                    )
                                    ->orderByDesc(
                                        'id'
                                    )
                                    ->first();

                            if (!$lastPaidInvoice) {
                                $skipped++;

                                $this->warn(
                                    "Subscription ID {$subscription->id}: belum memiliki invoice PAID sebagai patokan renewal."
                                );

                                continue;
                            }

                            $lastPeriodEnd =
                                Carbon::parse(
                                    $lastPaidInvoice->period_end
                                )->startOfDay();

                            $releaseDate =
                                $lastPeriodEnd
                                    ->copy()
                                    ->subDays(
                                        $daysBefore
                                    );

                            if ($today->lt($releaseDate)) {
                                $skipped++;

                                continue;
                            }

                            $nextPeriodStart =
                                $lastPeriodEnd->copy();

                            $durationMonths =
                                max(
                                    1,
                                    (int) $subscription
                                        ->plan
                                        ->duration_months
                                );

                            $nextPeriodEnd =
                                $nextPeriodStart
                                    ->copy()
                                    ->addMonths(
                                        $durationMonths
                                    );

                            $alreadyExists =
                                $this->renewalInvoiceExists(
                                    $subscription->id,
                                    $nextPeriodStart,
                                    $nextPeriodEnd
                                );

                            if ($alreadyExists) {
                                $skipped++;

                                continue;
                            }

                            try {
                                $renewalInvoice =
                                    DB::transaction(
                                        function () use (
                                            $subscription,
                                            $lastPaidInvoice,
                                            $nextPeriodStart,
                                            $nextPeriodEnd,
                                            $lastPeriodEnd,
                                            $today
                                        ): SubscriptionInvoice {
                                            TenantSubscription::query()
                                                ->whereKey(
                                                    $subscription->id
                                                )
                                                ->lockForUpdate()
                                                ->firstOrFail();

                                            if (
                                                $this->renewalInvoiceExists(
                                                    $subscription->id,
                                                    $nextPeriodStart,
                                                    $nextPeriodEnd
                                                )
                                            ) {
                                                throw new RuntimeException(
                                                    'RENEWAL_ALREADY_EXISTS'
                                                );
                                            }

                                            $invoiceStatus =
                                                $today->gt(
                                                    $lastPeriodEnd
                                                )
                                                    ? 'OVERDUE'
                                                    : 'UNPAID';

                                            return SubscriptionInvoice::query()
                                                ->create([
                                                    'account_id' =>
                                                        $subscription->account_id,

                                                    'tenant_subscription_id' =>
                                                        $subscription->id,

                                                    'invoice_number' =>
                                                        $this->generateInvoiceNumber(
                                                            $subscription
                                                        ),

                                                    'period_start' =>
                                                        $nextPeriodStart
                                                            ->toDateString(),

                                                    'period_end' =>
                                                        $nextPeriodEnd
                                                            ->toDateString(),

                                                    'subtotal' =>
                                                        $subscription->price,

                                                    'discount' =>
                                                        0,

                                                    'tax' =>
                                                        0,

                                                    'due_date' =>
                                                        $lastPeriodEnd
                                                            ->toDateString(),

                                                    'amount' =>
                                                        $subscription->price,

                                                    'status' =>
                                                        $invoiceStatus,

                                                    'paid_at' =>
                                                        null,

                                                    'payment_method' =>
                                                        null,

                                                    'gateway_name' =>
                                                        null,

                                                    'payment_url' =>
                                                        null,

                                                    'notes' =>
                                                        'RENEWAL_SUBSCRIPTION'
                                                        . PHP_EOL
                                                        . 'Generated from paid invoice: '
                                                        . $lastPaidInvoice
                                                            ->invoice_number
                                                        . PHP_EOL
                                                        . 'Subscription ID: '
                                                        . $subscription->id,
                                                ]);
                                        }
                                    );
                            } catch (RuntimeException $exception) {
                                if (
                                    $exception->getMessage()
                                    === 'RENEWAL_ALREADY_EXISTS'
                                ) {
                                    $skipped++;

                                    continue;
                                }

                                throw $exception;
                            }

                            $created++;

                            try {
                                $paymentLink =
                                    route(
                                        'public.subscription-payment.create',
                                        $renewalInvoice->payment_token
                                    );

                                $periodStart =
                                    Carbon::parse(
                                        $renewalInvoice->period_start
                                    )->format('d M Y');

                                $periodEnd =
                                    Carbon::parse(
                                        $renewalInvoice->period_end
                                    )->format('d M Y');

                                $dueDate =
                                    Carbon::parse(
                                        $renewalInvoice->due_date
                                    )->format('d M Y');

                                $message =
                                    "Halo {$subscription->account->name},"
                                    . PHP_EOL
                                    . PHP_EOL
                                    . "Invoice perpanjangan subscription telah diterbitkan."
                                    . PHP_EOL
                                    . PHP_EOL
                                    . "Invoice: {$renewalInvoice->invoice_number}"
                                    . PHP_EOL
                                    . "Paket: {$subscription->plan->name}"
                                    . PHP_EOL
                                    . "Periode: {$periodStart} - {$periodEnd}"
                                    . PHP_EOL
                                    . "Total: Rp "
                                    . number_format(
                                        (float) $renewalInvoice->amount,
                                        0,
                                        ',',
                                        '.'
                                    )
                                    . PHP_EOL
                                    . "Jatuh tempo: {$dueDate}"
                                    . PHP_EOL
                                    . PHP_EOL
                                    . "Silakan lakukan pembayaran melalui link berikut:"
                                    . PHP_EOL
                                    . $paymentLink
                                    . PHP_EOL
                                    . PHP_EOL
                                    . "Terima kasih.";

                                $sent =
                                    $whatsAppSender
                                        ->sendFromPlatformToAccount(
                                            $subscription->account,
                                            $message
                                        );

                                if ($sent) {
                                    $whatsAppSent++;
                                } else {
                                    $whatsAppFailed++;
                                }
                            } catch (Throwable $exception) {
                                report($exception);

                                $whatsAppFailed++;

                                $this->warn(
                                    "Invoice {$renewalInvoice->invoice_number} berhasil dibuat, tetapi WhatsApp gagal diproses."
                                );
                            }
                        } catch (Throwable $exception) {
                            $failed++;

                            report($exception);

                            $this->error(
                                "Subscription ID {$subscription->id}: "
                                . $exception->getMessage()
                            );
                        }
                    }
                }
            );

        $this->newLine();

        $this->info(
            'Generate renewal invoice selesai.'
        );

        $this->table(
            [
                'Proses',
                'Jumlah',
            ],
            [
                [
                    'Invoice dibuat',
                    $created,
                ],
                [
                    'WhatsApp terkirim',
                    $whatsAppSent,
                ],
                [
                    'WhatsApp gagal',
                    $whatsAppFailed,
                ],
                [
                    'Dilewati',
                    $skipped,
                ],
                [
                    'Gagal',
                    $failed,
                ],
            ]
        );

        return self::SUCCESS;
    }

    private function renewalInvoiceExists(
        int $subscriptionId,
        Carbon $periodStart,
        Carbon $periodEnd
    ): bool {
        return SubscriptionInvoice::query()
            ->where(
                'tenant_subscription_id',
                $subscriptionId
            )
            ->whereDate(
                'period_start',
                $periodStart->toDateString()
            )
            ->whereDate(
                'period_end',
                $periodEnd->toDateString()
            )
            ->whereIn(
                'status',
                [
                    'UNPAID',
                    'PENDING',
                    'OVERDUE',
                    'FAILED',
                    'PAID',
                ]
            )
            ->exists();
    }

    private function generateInvoiceNumber(
        TenantSubscription $subscription
    ): string {
        $accountCode =
            Str::upper(
                preg_replace(
                    '/[^A-Za-z0-9]/',
                    '',
                    $subscription
                        ->account
                        ->code
                    ?? 'TENANT'
                )
            );

        if ($accountCode === '') {
            $accountCode = 'TENANT';
        }

        $period =
            now()->format('Ym');

        $prefix =
            'SUB-'
            . $accountCode
            . '-'
            . $period
            . '-';

        $lastInvoice =
            SubscriptionInvoice::query()
                ->where(
                    'invoice_number',
                    'like',
                    $prefix . '%'
                )
                ->lockForUpdate()
                ->orderByDesc(
                    'invoice_number'
                )
                ->value(
                    'invoice_number'
                );

        $nextSequence = 1;

        if ($lastInvoice) {
            $nextSequence =
                (int) Str::afterLast(
                    $lastInvoice,
                    '-'
                ) + 1;
        }

        do {
            $invoiceNumber =
                $prefix
                . str_pad(
                    (string) $nextSequence,
                    4,
                    '0',
                    STR_PAD_LEFT
                );

            $exists =
                SubscriptionInvoice::query()
                    ->where(
                        'invoice_number',
                        $invoiceNumber
                    )
                    ->exists();

            $nextSequence++;
        } while ($exists);

        return $invoiceNumber;
    }
}