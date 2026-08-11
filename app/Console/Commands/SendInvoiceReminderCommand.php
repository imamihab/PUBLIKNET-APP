<?php

namespace App\Console\Commands;

use App\Models\Account;
use App\Models\BillingSetting;
use App\Models\Invoice;
use App\Models\WhatsAppLog;
use App\Services\WhatsAppSenderService;
use App\Services\WhatsAppTemplateService;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use Throwable;

class SendInvoiceReminderCommand extends Command
{
    protected $signature = 'billing:send-reminder';

    protected $description =
        'Send automatic invoice reminder per tenant';

    public function __construct(
        protected WhatsAppSenderService $whatsAppSender
    ) {
        parent::__construct();
    }

    public function handle(): int
    {
        $today = now()->startOfDay();

        $this->info(
            'Memulai reminder invoice tanggal: '
            . $today->toDateString()
        );

        $invoices = Invoice::query()
            ->with([
                'service.customer',
                'service.package',
                'service.nas',
            ])
            ->where('status', 'UNPAID')
            ->whereNotNull('account_id')
            ->whereNotNull('due_date')
            ->orderBy('account_id')
            ->orderBy('due_date')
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
            ->whereIn(
                'id',
                $accountIds
            )
            ->get()
            ->keyBy('id');

        $settings = BillingSetting::query()
            ->whereIn(
                'account_id',
                $accountIds
            )
            ->get()
            ->keyBy('account_id');

        $sentCount = 0;
        $failedCount = 0;
        $skippedCount = 0;

        foreach ($invoices as $invoice) {
            try {
                $account = $accounts->get(
                    $invoice->account_id
                );

                $setting = $settings->get(
                    $invoice->account_id
                );

                if (!$account) {
                    $skippedCount++;

                    Log::warning(
                        'Reminder dilewati karena tenant tidak ditemukan.',
                        [
                            'account_id' =>
                                $invoice->account_id,

                            'invoice_id' =>
                                $invoice->id,

                            'invoice_number' =>
                                $invoice->invoice_number,
                        ]
                    );

                    continue;
                }

                if (!$setting) {
                    $skippedCount++;

                    Log::warning(
                        'Reminder dilewati karena billing setting tidak ditemukan.',
                        [
                            'account_id' =>
                                $invoice->account_id,

                            'invoice_id' =>
                                $invoice->id,

                            'invoice_number' =>
                                $invoice->invoice_number,
                        ]
                    );

                    continue;
                }

                if (!(bool) $setting->wa_notification) {
                    $skippedCount++;

                    $this->line(
                        '[SKIP WA OFF] '
                        . $invoice->invoice_number
                        . ' | Tenant: '
                        . $invoice->account_id
                    );

                    continue;
                }

                $dueDate = Carbon::parse(
                    $invoice->due_date
                )->startOfDay();

                /*
                 * Dipaksa menjadi integer agar pengecekan strict
                 * H-3, H-1, dan Hari H selalu cocok.
                 */
                $daysLeft = (int) $today->diffInDays(
                    $dueDate,
                    false
                );

                $reminder = $this->resolveReminder(
                    daysLeft: $daysLeft,
                    autoSuspend:
                        (bool) $setting->auto_suspend
                );

                if (!$reminder) {
                    $skippedCount++;

                    continue;
                }

                $customer = $invoice
                    ->service
                    ?->customer;

                if (!$customer) {
                    $skippedCount++;

                    Log::warning(
                        'Reminder dilewati karena customer tidak ditemukan.',
                        [
                            'account_id' =>
                                $invoice->account_id,

                            'invoice_id' =>
                                $invoice->id,

                            'invoice_number' =>
                                $invoice->invoice_number,

                            'reminder_stage' =>
                                $reminder['stage'],
                        ]
                    );

                    continue;
                }

                if (blank($customer->phone)) {
                    $skippedCount++;

                    Log::warning(
                        'Reminder dilewati karena nomor WhatsApp customer kosong.',
                        [
                            'account_id' =>
                                $invoice->account_id,

                            'invoice_id' =>
                                $invoice->id,

                            'invoice_number' =>
                                $invoice->invoice_number,

                            'customer_id' =>
                                $customer->id,

                            'reminder_stage' =>
                                $reminder['stage'],
                        ]
                    );

                    continue;
                }

                /*
                 * Reference dibuat berbeda untuk setiap tahap.
                 *
                 * Contoh:
                 * INV-202607-0001-H3
                 * INV-202607-0001-H1
                 * INV-202607-0001-H
                 * INV-202607-0001-OVERDUE1
                 */
                $reference = $this->makeReference(
                    invoiceNumber:
                        $invoice->invoice_number,
                    referenceSuffix:
                        $reminder['reference_suffix']
                );

                Log::info(
                    'Invoice reminder candidate.',
                    [
                        'account_id' =>
                            $invoice->account_id,

                        'invoice_id' =>
                            $invoice->id,

                        'invoice_number' =>
                            $invoice->invoice_number,

                        'customer_id' =>
                            $customer->id,

                        'due_date' =>
                            $dueDate->toDateString(),

                        'today' =>
                            $today->toDateString(),

                        'days_left' =>
                            $daysLeft,

                        'reminder_stage' =>
                            $reminder['stage'],

                        'template_code' =>
                            $reminder['template_code'],

                        'reference' =>
                            $reference,
                    ]
                );

                /*
                 * Satu reference hanya boleh dikirim otomatis satu kali.
                 *
                 * Jika pengiriman pertama FAILED, scheduler tidak mencoba
                 * kembali. Retry dilakukan manual dari halaman WhatsApp Log
                 * agar pesan tidak terkirim berulang saat scheduler berjalan.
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
                        . $invoice->invoice_number
                        . ' | '
                        . $reminder['stage']
                        . ' | Tenant: '
                        . $invoice->account_id
                        . ' | Last status: '
                        . $existingLog->status
                    );

                    continue;
                }

                $message = WhatsAppTemplateService::render(
                    code:
                        $reminder['template_code'],

                    invoice:
                        $invoice,

                    accountId:
                        (int) $invoice->account_id
                );

                if (blank($message)) {
                    $skippedCount++;

                    Log::warning(
                        'Reminder template tidak tersedia atau tidak aktif.',
                        [
                            'account_id' =>
                                $invoice->account_id,

                            'invoice_id' =>
                                $invoice->id,

                            'invoice_number' =>
                                $invoice->invoice_number,

                            'template_code' =>
                                $reminder['template_code'],

                            'reminder_stage' =>
                                $reminder['stage'],

                            'reference' =>
                                $reference,
                        ]
                    );

                    continue;
                }

                $sent = $this->whatsAppSender
                    ->sendFromAccountToCustomer(
                        senderAccount:
                            $account,

                        customerName:
                            $customer->full_name
                            ?: '-',

                        customerPhone:
                            $customer->phone,

                        message:
                            $message,

                        reference:
                            $reference
                    );

                if ($sent) {
                    $sentCount++;
                } else {
                    $failedCount++;
                }

                Log::info(
                    'Invoice reminder result.',
                    [
                        'account_id' =>
                            $invoice->account_id,

                        'invoice_id' =>
                            $invoice->id,

                        'invoice_number' =>
                            $invoice->invoice_number,

                        'customer_id' =>
                            $customer->id,

                        'days_left' =>
                            $daysLeft,

                        'reminder_stage' =>
                            $reminder['stage'],

                        'reference' =>
                            $reference,

                        'status' =>
                            $sent
                                ? 'SENT'
                                : 'FAILED',
                    ]
                );

                $this->line(
                    ($sent ? '[SENT] ' : '[FAILED] ')
                    . $invoice->invoice_number
                    . ' | Stage: '
                    . $reminder['stage']
                    . ' | Tenant: '
                    . $invoice->account_id
                    . ' | daysLeft: '
                    . $daysLeft
                );
            } catch (Throwable $exception) {
                $failedCount++;

                Log::error(
                    'Reminder Scheduler Error.',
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

        $this->info(
            'Reminder scheduler completed.'
        );

        $this->table(
            [
                'Status',
                'Jumlah',
            ],
            [
                [
                    'SENT',
                    $sentCount,
                ],
                [
                    'FAILED',
                    $failedCount,
                ],
                [
                    'SKIPPED',
                    $skippedCount,
                ],
            ]
        );

        return self::SUCCESS;
    }

    /**
     * Menentukan tahap reminder berdasarkan selisih
     * tanggal jatuh tempo dengan tanggal hari ini.
     */
    private function resolveReminder(
        int $daysLeft,
        bool $autoSuspend
    ): ?array {
        return match ($daysLeft) {
            3 => [
                'stage' =>
                    'H-3',

                'template_code' =>
                    'invoice_reminder',

                'reference_suffix' =>
                    'H3',
            ],

            1 => [
                'stage' =>
                    'H-1',

                'template_code' =>
                    'invoice_reminder',

                'reference_suffix' =>
                    'H1',
            ],

            0 => [
                'stage' =>
                    'H',

                'template_code' =>
                    'invoice_reminder',

                'reference_suffix' =>
                    'H',
            ],

            -1 => $autoSuspend
                ? [
                    'stage' =>
                        'OVERDUE-1',

                    'template_code' =>
                        'invoice_overdue',

                    'reference_suffix' =>
                        'OVERDUE1',
                ]
                : null,

            -3 => $autoSuspend
                ? [
                    'stage' =>
                        'OVERDUE-3',

                    'template_code' =>
                        'invoice_overdue',

                    'reference_suffix' =>
                        'OVERDUE3',
                ]
                : null,

            -7 => $autoSuspend
                ? [
                    'stage' =>
                        'OVERDUE-7',

                    'template_code' =>
                        'invoice_overdue',

                    'reference_suffix' =>
                        'OVERDUE7',
                ]
                : null,

            default => null,
        };
    }

    /**
     * Membuat reference log unik per invoice
     * dan per tahap reminder.
     */
    private function makeReference(
        string $invoiceNumber,
        string $referenceSuffix
    ): string {
        return $invoiceNumber
            . '-'
            . $referenceSuffix;
    }
}