<?php

namespace App\Console\Commands;

use App\Models\Account;
use App\Models\BillingSetting;
use App\Models\Invoice;
use App\Models\WhatsAppLog;
use App\Services\SuspendService;
use App\Services\WhatsAppSenderService;
use App\Services\WhatsAppTemplateService;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use Throwable;

class AutoSuspendCommand extends Command
{
    protected $signature = 'billing:auto-suspend';

    protected $description =
        'Auto suspend overdue customer per tenant';

    public function __construct(
        protected WhatsAppSenderService $whatsAppSender
    ) {
        parent::__construct();
    }

    public function handle(): int
    {
        $today = now()->startOfDay();

        $invoices = Invoice::query()
            ->with([
                'account',
                'service.customer',
                'service.package',
                'service.nas',
            ])
            ->where('status', 'UNPAID')
            ->whereNotNull('account_id')
            ->whereNotNull('due_date')
            ->orderBy('account_id')
            ->orderBy('due_date')
            ->orderBy('id')
            ->get();

        if ($invoices->isEmpty()) {
            $this->info(
                'Tidak ada invoice UNPAID yang perlu diperiksa.'
            );

            return self::SUCCESS;
        }

        $accountIds = $invoices
            ->pluck('account_id')
            ->filter()
            ->unique()
            ->values();

        $accounts = Account::query()
            ->whereIn('id', $accountIds)
            ->get()
            ->keyBy('id');

        $settings = BillingSetting::query()
            ->whereIn('account_id', $accountIds)
            ->get()
            ->keyBy('account_id');

        /*
         * Mencegah satu service diproses berkali-kali
         * karena memiliki beberapa invoice UNPAID.
         */
        $processedServiceIds = [];

        $suspendedCount = 0;
        $waSentCount = 0;
        $waFailedCount = 0;
        $skippedCount = 0;

        foreach ($invoices as $invoice) {
            try {
                $setting = $settings->get(
                    $invoice->account_id
                );

                if (!$setting) {
                    $skippedCount++;

                    $this->warn(
                        'Billing setting tidak ditemukan untuk account_id '
                        . $invoice->account_id
                        . ', invoice '
                        . $invoice->invoice_number
                    );

                    continue;
                }

                if (!(bool) $setting->auto_suspend) {
                    $skippedCount++;

                    continue;
                }

                if (
                    is_null($setting->suspend_deadline)
                    || (int) $setting->suspend_deadline < 0
                ) {
                    $skippedCount++;

                    $this->warn(
                        'Suspend deadline belum valid untuk account_id '
                        . $invoice->account_id
                    );

                    continue;
                }

                $dueDate = Carbon::parse(
                    $invoice->due_date
                )->startOfDay();

                $suspendDate = $dueDate
                    ->copy()
                    ->addDays(
                        (int) $setting->suspend_deadline
                    )
                    ->startOfDay();

                if ($today->lt($suspendDate)) {
                    $skippedCount++;

                    continue;
                }

                $service = $invoice->service;

                if (!$service) {
                    $skippedCount++;

                    Log::warning(
                        'Auto suspend dilewati karena service tidak ditemukan.',
                        [
                            'invoice_id' => $invoice->id,
                            'account_id' =>
                                $invoice->account_id,
                        ]
                    );

                    continue;
                }

                if (
                    in_array(
                        (int) $service->id,
                        $processedServiceIds,
                        true
                    )
                ) {
                    $skippedCount++;

                    continue;
                }

                $processedServiceIds[] =
                    (int) $service->id;

                /*
                 * Memastikan invoice dan service
                 * berada dalam tenant yang sama.
                 */
                if (
                    (int) $service->account_id
                    !== (int) $invoice->account_id
                ) {
                    $skippedCount++;

                    Log::warning(
                        'Invoice and service tenant mismatch.',
                        [
                            'invoice_id' => $invoice->id,
                            'invoice_account_id' =>
                                $invoice->account_id,
                            'service_id' => $service->id,
                            'service_account_id' =>
                                $service->account_id,
                        ]
                    );

                    continue;
                }

                $alreadySuspended =
                    strtoupper(
                        (string) $service->member_status
                    ) === 'SUSPEND'
                    && strtoupper(
                        (string) $service->status
                    ) === 'INACTIVE';

                /*
                 * Suspend layanan hanya jika belum suspend.
                 *
                 * Jika sudah suspend, proses WA tetap dilanjutkan
                 * agar pengiriman yang sebelumnya FAILED dapat
                 * dicoba ulang.
                 */
                if (!$alreadySuspended) {
                    $service->update([
                        'member_status' => 'SUSPEND',
                        'status' => 'INACTIVE',
                    ]);

                    SuspendService::suspend(
                        $service
                    );

                    $suspendedCount++;

                    Log::info(
                        'Service auto suspended.',
                        [
                            'account_id' =>
                                $service->account_id,
                            'service_id' =>
                                $service->id,
                            'username' =>
                                $service->username,
                            'invoice_id' =>
                                $invoice->id,
                            'invoice_number' =>
                                $invoice->invoice_number,
                            'suspend_date' =>
                                $suspendDate
                                    ->toDateString(),
                        ]
                    );
                }

                /*
                 * Layanan tetap disuspend walaupun
                 * notifikasi WA tenant dimatikan.
                 */
                if (!(bool) $setting->wa_notification) {
                    $skippedCount++;

                    $this->line(
                        '[SUSPENDED, WA OFF] '
                        . $service->username
                        . ' | Tenant: '
                        . $service->account_id
                    );

                    continue;
                }

                $customer = $service->customer;

                if (!$customer?->phone) {
                    $skippedCount++;

                    $this->line(
                        '[SUSPENDED, NO PHONE] '
                        . $service->username
                        . ' | Tenant: '
                        . $service->account_id
                    );

                    continue;
                }

                $account = $accounts->get(
                    $invoice->account_id
                );

                if (!$account) {
                    $skippedCount++;

                    Log::warning(
                        'WA suspend dilewati karena account tenant tidak ditemukan.',
                        [
                            'account_id' =>
                                $invoice->account_id,
                            'invoice_id' =>
                                $invoice->id,
                            'service_id' =>
                                $service->id,
                        ]
                    );

                    continue;
                }

                $reference =
                    $invoice->invoice_number
                    . '-SUSPEND';

                /*
                 * Notifikasi suspend otomatis hanya diproses satu kali
                 * untuk setiap reference.
                 *
                 * Status FAILED tidak dicoba ulang oleh scheduler.
                 * Retry dilakukan manual dari halaman WhatsApp Log.
                 */
                $existingLog = WhatsAppLog::query()
                    ->where(
                        'account_id',
                        $invoice->account_id
                    )
                    ->where(
                        'reference',
                        $reference
                    )
                    ->latest('id')
                    ->first();

                if ($existingLog) {
                    $skippedCount++;

                    $this->line(
                        '[ALREADY PROCESSED] '
                        . $service->username
                        . ' | '
                        . $reference
                        . ' | Last status: '
                        . $existingLog->status
                    );

                    continue;
                }

                $message =
                    WhatsAppTemplateService::render(
                        code: 'account_suspend',
                        invoice: $invoice,
                        accountId:
                            (int) $invoice->account_id
                    );

                if (blank($message)) {
                    $skippedCount++;

                    Log::warning(
                        'Template account_suspend tidak tersedia atau tidak aktif.',
                        [
                            'account_id' =>
                                $invoice->account_id,
                            'invoice_id' =>
                                $invoice->id,
                            'service_id' =>
                                $service->id,
                            'reference' =>
                                $reference,
                        ]
                    );

                    continue;
                }

                $sent = $this->whatsAppSender
                    ->sendFromAccountToCustomer(
                        senderAccount: $account,
                        customerName:
                            $customer->full_name
                            ?: '-',
                        customerPhone:
                            $customer->phone,
                        message: $message,
                        reference: $reference
                    );

                if ($sent) {
                    $waSentCount++;
                } else {
                    $waFailedCount++;
                }

                $this->line(
                    ($sent
                        ? '[SENT] '
                        : '[FAILED] ')
                    . $service->username
                    . ' | Tenant: '
                    . $service->account_id
                    . ' | Invoice: '
                    . $invoice->invoice_number
                );
            } catch (Throwable $exception) {
                $waFailedCount++;

                Log::error(
                    'Auto Suspend Error.',
                    [
                        'account_id' =>
                            $invoice->account_id,
                        'invoice_id' =>
                            $invoice->id,
                        'invoice_number' =>
                            $invoice->invoice_number,
                        'message' =>
                            $exception->getMessage(),
                        'file' =>
                            $exception->getFile(),
                        'line' =>
                            $exception->getLine(),
                    ]
                );

                $this->error(
                    '[ERROR] '
                    . $invoice->invoice_number
                    . ' | '
                    . $exception->getMessage()
                );
            }
        }

        $this->newLine();

        $this->info('Auto suspend completed');

        $this->table(
            [
                'Status',
                'Jumlah',
            ],
            [
                [
                    'SERVICE SUSPENDED',
                    $suspendedCount,
                ],
                [
                    'WA SENT',
                    $waSentCount,
                ],
                [
                    'WA FAILED',
                    $waFailedCount,
                ],
                [
                    'SKIPPED',
                    $skippedCount,
                ],
            ]
        );

        return self::SUCCESS;
    }
}