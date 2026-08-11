<?php

namespace App\Console\Commands;

use App\Models\Account;
use App\Models\BillingSetting;
use App\Models\CustomerService;
use App\Models\Invoice;
use App\Models\WhatsAppLog;
use App\Services\SuspendService;
use App\Services\WhatsAppSenderService;
use App\Services\WhatsAppTemplateService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use Throwable;

class AutoUnsuspendCommand extends Command
{
    protected $signature = 'billing:auto-unsuspend';

    protected $description =
        'Auto unsuspend paid customer per tenant';

    public function __construct(
        protected WhatsAppSenderService $whatsAppSender
    ) {
        parent::__construct();
    }

    public function handle(): int
    {
        $this->info(
            'Memulai auto unsuspend: '
            . now()->toDateTimeString()
        );

        /*
        |--------------------------------------------------------------------------
        | SERVICE SUSPEND YANG DIPROSES
        |--------------------------------------------------------------------------
        */

        $services = CustomerService::query()
            ->with([
                'customer',
                'package',
                'nas',
            ])
            ->where('member_status', 'SUSPEND')
            ->whereNotNull('account_id')
            ->orderBy('account_id')
            ->orderBy('id')
            ->get();

        if ($services->isEmpty()) {
            $this->info(
                'Tidak ada service suspend yang perlu diperiksa.'
            );

            return self::SUCCESS;
        }

        $accountIds = $services
            ->pluck('account_id')
            ->filter()
            ->unique()
            ->values();

        /*
        |--------------------------------------------------------------------------
        | DATA TENANT DAN BILLING SETTING
        |--------------------------------------------------------------------------
        */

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

        $activatedCount = 0;
        $waSentCount = 0;
        $waFailedCount = 0;
        $skippedCount = 0;

        foreach ($services as $service) {
            try {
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

                /*
                |--------------------------------------------------------------------------
                | AUTO UNSUSPEND TENANT
                |--------------------------------------------------------------------------
                */

                if (!(bool) $setting->auto_unsuspend) {
                    $skippedCount++;

                    $this->line(
                        '[AUTO UNSUSPEND OFF] '
                        . $service->username
                        . ' | Tenant: '
                        . $service->account_id
                    );

                    continue;
                }

                /*
                |--------------------------------------------------------------------------
                | CEK INVOICE UNPAID
                |--------------------------------------------------------------------------
                |
                | Jangan mengaktifkan layanan selama masih ada invoice UNPAID
                | untuk service yang sama dan tenant yang sama.
                |
                */

                $hasUnpaidInvoice = Invoice::query()
                    ->where(
                        'account_id',
                        $service->account_id
                    )
                    ->where(
                        'service_id',
                        $service->id
                    )
                    ->where(
                        'status',
                        'UNPAID'
                    )
                    ->exists();

                if ($hasUnpaidInvoice) {
                    $skippedCount++;

                    $this->line(
                        '[BLOCKED BY UNPAID] '
                        . $service->username
                        . ' | Tenant: '
                        . $service->account_id
                    );

                    continue;
                }

                /*
                |--------------------------------------------------------------------------
                | CARI INVOICE PAID TERBARU
                |--------------------------------------------------------------------------
                |
                | Invoice PAID digunakan sebagai bukti pembayaran dan sebagai
                | sumber data untuk template WhatsApp account_active.
                |
                */

                $paidInvoice = Invoice::query()
                    ->with([
                        'account',
                        'service.customer',
                        'service.package',
                        'service.nas',
                    ])
                    ->where(
                        'account_id',
                        $service->account_id
                    )
                    ->where(
                        'service_id',
                        $service->id
                    )
                    ->where(
                        'status',
                        'PAID'
                    )
                    ->orderByDesc('updated_at')
                    ->orderByDesc('id')
                    ->first();

                if (!$paidInvoice) {
                    $skippedCount++;

                    $this->line(
                        '[NO PAID INVOICE] '
                        . $service->username
                        . ' | Tenant: '
                        . $service->account_id
                    );

                    continue;
                }

                $account = $accounts->get(
                    $service->account_id
                );

                $customer = $service->customer;

                if (!$account) {
                    $skippedCount++;

                    Log::warning(
                        'Auto unsuspend dilewati karena tenant tidak ditemukan.',
                        [
                            'account_id' =>
                                $service->account_id,

                            'service_id' =>
                                $service->id,

                            'username' =>
                                $service->username,
                        ]
                    );

                    continue;
                }

                if (!$customer) {
                    $skippedCount++;

                    Log::warning(
                        'Auto unsuspend dilewati karena customer tidak ditemukan.',
                        [
                            'account_id' =>
                                $service->account_id,

                            'service_id' =>
                                $service->id,

                            'username' =>
                                $service->username,
                        ]
                    );

                    continue;
                }

                /*
                |--------------------------------------------------------------------------
                | VALIDASI MULTI-TENANT
                |--------------------------------------------------------------------------
                |
                | Account, service, customer, dan invoice wajib berada pada tenant
                | yang sama sebelum layanan maupun WhatsApp diproses.
                |
                */

                $tenantValid =
                    (int) $account->id
                        === (int) $service->account_id
                    && (int) $customer->account_id
                        === (int) $service->account_id
                    && (int) $paidInvoice->account_id
                        === (int) $service->account_id
                    && (int) $paidInvoice->service_id
                        === (int) $service->id;

                if (!$tenantValid) {
                    $skippedCount++;

                    Log::error(
                        'Auto unsuspend dibatalkan karena tenant mismatch.',
                        [
                            'service_id' =>
                                $service->id,

                            'service_account_id' =>
                                $service->account_id,

                            'account_id' =>
                                $account->id,

                            'customer_id' =>
                                $customer->id,

                            'customer_account_id' =>
                                $customer->account_id,

                            'invoice_id' =>
                                $paidInvoice->id,

                            'invoice_account_id' =>
                                $paidInvoice->account_id,

                            'invoice_service_id' =>
                                $paidInvoice->service_id,
                        ]
                    );

                    continue;
                }

                /*
                |--------------------------------------------------------------------------
                | AKTIFKAN SERVICE DAN RADIUS
                |--------------------------------------------------------------------------
                */

                $service->update([
                    'member_status' =>
                        'ACTIVE',

                    'status' =>
                        'ACTIVE',
                ]);

                SuspendService::unsuspend(
                    $service
                );

                $activatedCount++;

                Log::info(
                    'Service auto unsuspended.',
                    [
                        'account_id' =>
                            $service->account_id,

                        'service_id' =>
                            $service->id,

                        'username' =>
                            $service->username,

                        'paid_invoice_id' =>
                            $paidInvoice->id,

                        'paid_invoice_number' =>
                            $paidInvoice->invoice_number,
                    ]
                );

                /*
                |--------------------------------------------------------------------------
                | NOTIFIKASI WHATSAPP TENANT KE CUSTOMER
                |--------------------------------------------------------------------------
                */

                if (!(bool) $setting->wa_notification) {
                    $skippedCount++;

                    $this->line(
                        '[ACTIVATED, WA OFF] '
                        . $service->username
                        . ' | Tenant: '
                        . $service->account_id
                    );

                    continue;
                }

                if (blank($customer->phone)) {
                    $skippedCount++;

                    $this->line(
                        '[ACTIVATED, NO PHONE] '
                        . $service->username
                        . ' | Tenant: '
                        . $service->account_id
                    );

                    continue;
                }

                $reference =
                    $paidInvoice->invoice_number
                    . '-ACTIVE';

                /*
                 * Hanya status SENT yang dianggap selesai.
                 * Jika sebelumnya FAILED, pengiriman boleh dicoba kembali.
                 */
                $alreadySent = WhatsAppLog::query()
                    ->where(
                        'account_id',
                        $service->account_id
                    )
                    ->where(
                        'reference',
                        $reference
                    )
                    ->where(
                        'status',
                        'SENT'
                    )
                    ->exists();

                if ($alreadySent) {
                    $skippedCount++;

                    $this->line(
                        '[ALREADY SENT] '
                        . $service->username
                        . ' | '
                        . $reference
                    );

                    continue;
                }

                $message = WhatsAppTemplateService::render(
                    code:
                        'account_active',

                    invoice:
                        $paidInvoice,

                    accountId:
                        (int) $service->account_id
                );

                if (blank($message)) {
                    $skippedCount++;

                    Log::warning(
                        'Template account_active tidak tersedia atau tidak aktif.',
                        [
                            'account_id' =>
                                $service->account_id,

                            'service_id' =>
                                $service->id,

                            'invoice_id' =>
                                $paidInvoice->id,

                            'invoice_number' =>
                                $paidInvoice->invoice_number,

                            'reference' =>
                                $reference,
                        ]
                    );

                    continue;
                }

                /*
                 * Session pengirim memakai account ID tenant:
                 *
                 * Tenant 1 -> /send-message/1
                 * Tenant 2 -> /send-message/2
                 */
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

                if ($sent) {
                    $waSentCount++;
                } else {
                    $waFailedCount++;
                }

                Log::info(
                    'Auto unsuspend WhatsApp result.',
                    [
                        'account_id' =>
                            $service->account_id,

                        'service_id' =>
                            $service->id,

                        'customer_id' =>
                            $customer->id,

                        'invoice_id' =>
                            $paidInvoice->id,

                        'invoice_number' =>
                            $paidInvoice->invoice_number,

                        'reference' =>
                            $reference,

                        'status' =>
                            $sent
                                ? 'SENT'
                                : 'FAILED',
                    ]
                );

                $this->line(
                    ($sent
                        ? '[WA SENT] '
                        : '[WA FAILED] ')
                    . $service->username
                    . ' | Tenant: '
                    . $service->account_id
                    . ' | Invoice: '
                    . $paidInvoice->invoice_number
                );
            } catch (Throwable $exception) {
                $waFailedCount++;

                Log::error(
                    'Auto Unsuspend Error.',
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
                    '[ERROR] '
                    . $service->username
                    . ' | Tenant: '
                    . $service->account_id
                    . ' | '
                    . $exception->getMessage()
                );
            }
        }

        $this->newLine();

        $this->info(
            'Auto unsuspend completed'
        );

        $this->table(
            [
                'Status',
                'Jumlah',
            ],
            [
                [
                    'SERVICE ACTIVATED',
                    $activatedCount,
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