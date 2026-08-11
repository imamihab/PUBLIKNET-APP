<?php

namespace App\Console\Commands;

use App\Models\BillingSetting;
use App\Models\CustomerService;
use App\Models\Invoice;
use App\Services\WhatsAppSenderService;
use App\Services\WhatsAppTemplateService;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use Throwable;

class GenerateInvoiceCommand extends Command
{
    protected $signature = 'billing:generate';

    protected $description =
        'Auto generate billing invoice per tenant';

    public function __construct(
        protected WhatsAppSenderService $whatsAppSender
    ) {
        parent::__construct();
    }

    public function handle(): int
    {
        $today = now()->startOfDay();

        $this->info(
            'Memulai generate invoice tanggal: '
            . $today->toDateString()
        );

        $services = CustomerService::query()
            ->with([
                'customer',
                'package',
                'nas',
            ])
            ->where('member_status', 'ACTIVE')
            ->where('generate_invoice', true)
            ->whereNotNull('account_id')
            ->whereNotNull('activation_date')
            ->orderBy('account_id')
            ->orderBy('id')
            ->get();

        if ($services->isEmpty()) {
            $this->info(
                'Tidak ada service aktif yang perlu dibuatkan invoice.'
            );

            return self::SUCCESS;
        }

        $accountIds = $services
            ->pluck('account_id')
            ->filter()
            ->unique()
            ->values();

        $settings = BillingSetting::query()
            ->whereIn(
                'account_id',
                $accountIds
            )
            ->get()
            ->keyBy('account_id');

        $createdCount = 0;
        $waSentCount = 0;
        $waFailedCount = 0;
        $skippedCount = 0;

        foreach ($services as $service) {
            $setting = $settings->get(
                $service->account_id
            );

            if (!$setting) {
                $skippedCount++;

                $this->warn(
                    'Billing setting tidak ditemukan untuk account_id '
                    . $service->account_id
                    . ', service ID '
                    . $service->id
                );

                continue;
            }

            try {
                $dueDate = $this->resolveNextDueDate(
                    service: $service,
                    setting: $setting,
                    today: $today
                );

                $minimumGenerateDay = max(
                    0,
                    (int) $setting->minimum_generate_day
                );

                $generateDate = $dueDate
                    ->copy()
                    ->subDays($minimumGenerateDay)
                    ->startOfDay();

                $period = $dueDate->format(
                    'F Y'
                );

                $this->line(
                    '[Account '
                    . $service->account_id
                    . '] '
                    . $service->username
                    . ' | Generate Date: '
                    . $generateDate->format('Y-m-d')
                    . ' | Due Date: '
                    . $dueDate->format('Y-m-d')
                    . ' | Period: '
                    . $period
                );

                /*
                 * Belum masuk tanggal pembuatan invoice.
                 */
                if ($today->lt($generateDate)) {
                    $skippedCount++;

                    continue;
                }

                /*
                 * Mencegah invoice ganda untuk service
                 * dan due date yang sama.
                 */
                $existingInvoice = Invoice::query()
                    ->where(
                        'account_id',
                        $service->account_id
                    )
                    ->where(
                        'service_id',
                        $service->id
                    )
                    ->whereDate(
                        'due_date',
                        $dueDate->toDateString()
                    )
                    ->exists();

                if ($existingInvoice) {
                    $skippedCount++;

                    $this->line(
                        '[ALREADY EXISTS] '
                        . $service->username
                        . ' | Period: '
                        . $period
                    );

                    continue;
                }

                $coverageStart = $dueDate
                    ->copy()
                    ->subMonthNoOverflow()
                    ->startOfDay();

                $coverageEnd = $dueDate
                    ->copy()
                    ->subDay()
                    ->startOfDay();

                $invoiceNumber =
                    $this->generateInvoiceNumber(
                        (int) $service->account_id
                    );

                $invoice = Invoice::query()->create([
                    'account_id' =>
                        $service->account_id,

                    'customer_id' =>
                        $service->customer_id,

                    'service_id' =>
                        $service->id,

                    'invoice_number' =>
                        $invoiceNumber,

                    'period' =>
                        $period,

                    'coverage_start' =>
                        $coverageStart->toDateString(),

                    'coverage_end' =>
                        $coverageEnd->toDateString(),

                    'amount' =>
                        $service->price,

                    'due_date' =>
                        $dueDate->toDateString(),

                    'status' =>
                        'UNPAID',
                ]);

                $createdCount++;

                /*
                 * Invoice harus tetap dianggap berhasil
                 * walaupun pengiriman WhatsApp gagal.
                 */
                $waResult =
                    $this->sendInvoiceNotification(
                        invoice: $invoice,
                        setting: $setting
                    );

                if ($waResult === true) {
                    $waSentCount++;
                } elseif ($waResult === false) {
                    $waFailedCount++;
                }

                $this->info(
                    'Invoice created for: '
                    . $service->username
                    . ' | Invoice: '
                    . $invoiceNumber
                    . ' | Tenant: '
                    . $service->account_id
                    . ' | Period: '
                    . $period
                );
            } catch (Throwable $exception) {
                Log::error(
                    'Auto invoice generation error.',
                    [
                        'account_id' =>
                            $service->account_id,

                        'service_id' =>
                            $service->id,

                        'username' =>
                            $service->username,

                        'message' =>
                            $exception->getMessage(),

                        'file' =>
                            $exception->getFile(),

                        'line' =>
                            $exception->getLine(),
                    ]
                );

                $this->error(
                    'Gagal membuat invoice untuk '
                    . $service->username
                    . ': '
                    . $exception->getMessage()
                );
            }
        }

        $this->newLine();

        $this->info(
            'Invoice generation completed'
        );

        $this->table(
            [
                'Status',
                'Jumlah',
            ],
            [
                [
                    'INVOICE CREATED',
                    $createdCount,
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

    /**
     * Menentukan due date invoice berikutnya.
     */
    private function resolveNextDueDate(
        CustomerService $service,
        BillingSetting $setting,
        Carbon $today
    ): Carbon {
        $lastInvoice = Invoice::query()
            ->where(
                'account_id',
                $service->account_id
            )
            ->where(
                'service_id',
                $service->id
            )
            ->whereNotNull('due_date')
            ->orderByDesc('due_date')
            ->first();

        /*
         * Jika sudah pernah mempunyai invoice,
         * due date berikutnya adalah satu bulan
         * setelah due date invoice terakhir.
         */
        if ($lastInvoice?->due_date) {
            return Carbon::parse(
                $lastInvoice->due_date
            )
                ->startOfDay()
                ->addMonthNoOverflow();
        }

        /*
         * Billing RECYCLE mengikuti tanggal jatuh
         * tempo global tenant.
         */
        if (
            strtoupper(
                (string) $service->billing_period
            ) === 'RECYCLE'
        ) {
            $dueDay = max(
                1,
                min(
                    (int) $setting->due_date,
                    $today->daysInMonth
                )
            );

            $dueDate = $today
                ->copy()
                ->day($dueDay)
                ->startOfDay();

            /*
             * Jika due date bulan ini sudah lewat,
             * gunakan bulan berikutnya.
             */
            if ($today->gt($dueDate)) {
                $nextMonth = $today
                    ->copy()
                    ->addMonthNoOverflow()
                    ->startOfMonth();

                $dueDay = max(
                    1,
                    min(
                        (int) $setting->due_date,
                        $nextMonth->daysInMonth
                    )
                );

                $dueDate = $nextMonth
                    ->day($dueDay)
                    ->startOfDay();
            }

            return $dueDate;
        }

        /*
         * Billing FIXED menggunakan satu bulan
         * setelah tanggal aktivasi.
         */
        return Carbon::parse(
            $service->activation_date
        )
            ->startOfDay()
            ->addMonthNoOverflow();
    }

    /**
     * Membuat nomor invoice berurutan per tenant.
     */
    private function generateInvoiceNumber(
        int $accountId
    ): string {
        $prefix = 'INV';

        $lastTenantInvoice = Invoice::query()
            ->where(
                'account_id',
                $accountId
            )
            ->orderByDesc('id')
            ->first();

        $lastNumber = 0;

        if ($lastTenantInvoice?->invoice_number) {
            $parts = explode(
                '-',
                $lastTenantInvoice->invoice_number
            );

            $lastNumber = (int) end($parts);
        }

        return $prefix
            . '-'
            . now()->format('Ym')
            . '-'
            . str_pad(
                $lastNumber + 1,
                4,
                '0',
                STR_PAD_LEFT
            );
    }

    /**
     * Mengirim WhatsApp invoice melalui session tenant.
     *
     * Return:
     * true  = berhasil terkirim
     * false = pengiriman gagal
     * null  = pengiriman dilewati
     */
    private function sendInvoiceNotification(
        Invoice $invoice,
        BillingSetting $setting
    ): ?bool {
        try {
            /*
             * Mengikuti pengaturan notifikasi WA
             * masing-masing tenant.
             */
            if (!(bool) $setting->wa_notification) {
                $this->line(
                    '[WA OFF] '
                    . $invoice->invoice_number
                    . ' | Tenant: '
                    . $invoice->account_id
                );

                return null;
            }

            $invoice->load([
                'account',
                'service.customer',
                'service.package',
                'service.nas',
            ]);

            $account = $invoice->account;

            $customer =
                $invoice->service?->customer;

            if (!$account) {
                Log::warning(
                    'WA invoice tidak dikirim karena account tenant tidak ditemukan.',
                    [
                        'invoice_id' =>
                            $invoice->id,

                        'invoice_number' =>
                            $invoice->invoice_number,

                        'account_id' =>
                            $invoice->account_id,
                    ]
                );

                return null;
            }

            if (!$customer) {
                Log::warning(
                    'WA invoice tidak dikirim karena customer tidak ditemukan.',
                    [
                        'invoice_id' =>
                            $invoice->id,

                        'invoice_number' =>
                            $invoice->invoice_number,

                        'account_id' =>
                            $invoice->account_id,
                    ]
                );

                return null;
            }

            if (blank($customer->phone)) {
                Log::warning(
                    'WA invoice tidak dikirim karena nomor customer kosong.',
                    [
                        'invoice_id' =>
                            $invoice->id,

                        'invoice_number' =>
                            $invoice->invoice_number,

                        'customer_id' =>
                            $customer->id,
                    ]
                );

                return null;
            }

            $message =
                WhatsAppTemplateService::render(
                    code:
                        'invoice_generated',

                    invoice:
                        $invoice,

                    accountId:
                        (int) $invoice->account_id
                );

            if (blank($message)) {
                Log::warning(
                    'WA invoice tidak dikirim karena template invoice_generated tidak tersedia atau tidak aktif.',
                    [
                        'invoice_id' =>
                            $invoice->id,

                        'invoice_number' =>
                            $invoice->invoice_number,

                        'account_id' =>
                            $invoice->account_id,
                    ]
                );

                return null;
            }

            $reference =
                $invoice->invoice_number
                . '-GENERATED';

            $sent = $this->whatsAppSender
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
                        $message,

                    reference:
                        $reference
                );

            Log::info(
                'WA invoice generated result.',
                [
                    'invoice_id' =>
                        $invoice->id,

                    'invoice_number' =>
                        $invoice->invoice_number,

                    'account_id' =>
                        $invoice->account_id,

                    'customer_id' =>
                        $customer->id,

                    'reference' =>
                        $reference,

                    'status' =>
                        $sent
                            ? 'SENT'
                            : 'FAILED',
                ]
            );

            if (!$sent) {
                $this->warn(
                    '[WA FAILED] '
                    . $invoice->invoice_number
                    . ' | Tenant: '
                    . $invoice->account_id
                );

                return false;
            }

            $this->info(
                '[WA SENT] '
                . $invoice->invoice_number
                . ' | Tenant: '
                . $invoice->account_id
            );

            return true;
        } catch (Throwable $exception) {
            report($exception);

            Log::error(
                'WA Invoice Error.',
                [
                    'invoice_id' =>
                        $invoice->id,

                    'invoice_number' =>
                        $invoice->invoice_number,

                    'account_id' =>
                        $invoice->account_id,

                    'message' =>
                        $exception->getMessage(),

                    'file' =>
                        $exception->getFile(),

                    'line' =>
                        $exception->getLine(),
                ]
            );

            return false;
        }
    }
}