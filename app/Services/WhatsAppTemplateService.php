<?php

namespace App\Services;

use App\Models\CompanySetting;
use App\Models\WhatsAppTemplate;
use Illuminate\Support\Facades\DB;

class WhatsAppTemplateService
{
    /**
     * Render template WhatsApp sesuai tenant.
     *
     * Prioritas penentuan account:
     * 1. $accountId yang dikirim langsung
     * 2. account_id dari invoice
     * 3. account_id dari service/customer invoice
     * 4. account_id user yang sedang login
     */
    public static function render(
        string $code,
        $invoice = null,
        ?int $accountId = null
    ): ?string {
        $accountId = self::resolveAccountId(
            $invoice,
            $accountId
        );

        /*
        |--------------------------------------------------------------------------
        | WAJIB ADA TENANT
        |--------------------------------------------------------------------------
        |
        | Jangan menggunakan WhatsAppTemplate::where('code', ...)->first()
        | tanpa account_id karena dapat mengambil template tenant lain.
        |
        */

        if (!$accountId) {
            return null;
        }

        $template = WhatsAppTemplate::query()
            ->where(
                'account_id',
                $accountId
            )
            ->where(
                'code',
                $code
            )
            ->where(
                'is_active',
                true
            )
            ->first();

        if (!$template) {
            return null;
        }

        $message = $template->message;

        if (!$invoice) {
            return $message;
        }

        $service = $invoice->service;

        $customer = $service?->customer;

        /*
        |--------------------------------------------------------------------------
        | COMPANY SETTING TENANT
        |--------------------------------------------------------------------------
        */

        $companySetting = CompanySetting::query()
            ->where(
                'account_id',
                $accountId
            )
            ->first();

        $variables = [
            '[full_name]' =>
                $customer->full_name ?? '-',

            '[uid]' =>
                $customer->customer_code ?? '-',

            '[phone]' =>
                $customer->phone ?? '-',

            '[address]' =>
                $customer->address ?? '-',

            '[pppoe_user]' =>
                $service?->username ?? '-',

            '[pppoe_pass]' =>
                $service?->password ?? '-',

            '[pppoe_profile]' =>
                optional(
                    $service?->package
                )->name ?? '-',

            '[nas_name]' =>
                optional(
                    $service?->nas
                )->name ?? '-',

            '[package_name]' =>
                $service?->package_name
                ?? optional(
                    $service?->package
                )->name
                ?? '-',

            '[paid_method]' =>
                $invoice->payment_method ?? '-',

            '[no_invoice]' =>
                $invoice->invoice_number ?? '-',

            '[invoice_date]' =>
                optional(
                    $invoice->created_at
                )->format('d M Y') ?? '-',

            '[period]' =>
                $invoice->period ?? '-',

            '[due_date]' =>
                $invoice->due_date
                    ? \Carbon\Carbon::parse(
                        $invoice->due_date
                    )->format('d M Y')
                    : '-',

            '[amount]' =>
                'Rp '
                . number_format(
                    $invoice->amount ?? 0,
                    0,
                    ',',
                    '.'
                ),

            '[discount]' =>
                'Rp '
                . number_format(
                    $invoice->discount ?? 0,
                    0,
                    ',',
                    '.'
                ),

            '[ppn]' =>
                'Rp '
                . number_format(
                    $invoice->tax_amount
                        ?? $invoice->ppn
                        ?? 0,
                    0,
                    ',',
                    '.'
                ),

            '[total]' =>
                'Rp '
                . number_format(
                    $invoice->total_amount
                        ?? $invoice->amount
                        ?? 0,
                    0,
                    ',',
                    '.'
                ),

            '[payment_gateway]' =>
                url(
                    '/pay/'
                    . $invoice->invoice_number
                ),

            '[payment_mutasi]' =>
                $companySetting?->payment_info
                    ?? '-',

            '[payment_status]' =>
                $invoice->status ?? '-',

            '[company_name]' =>
                $companySetting?->company_name
                    ?? config('app.name'),

            '[footer]' =>
                $companySetting?->invoice_footer
                    ?? 'Terima kasih',
        ];

        foreach ($variables as $key => $value) {
            $message = str_replace(
                $key,
                (string) ($value ?? '-'),
                $message
            );
        }

        return $message;
    }

    /**
     * Membuat template default untuk tenant baru.
     *
     * Account ID 1 digunakan sebagai sumber template master.
     */
    public static function createDefaultForAccount(
        int $accountId
    ): void {
        if ($accountId === 1) {
            return;
        }

        $templates = WhatsAppTemplate::query()
            ->where(
                'account_id',
                1
            )
            ->whereIn(
                'code',
                self::defaultCodes()
            )
            ->orderBy('id')
            ->get();

        foreach ($templates as $template) {
            WhatsAppTemplate::updateOrCreate(
                [
                    'account_id' =>
                        $accountId,

                    'code' =>
                        $template->code,
                ],
                [
                    'name' =>
                        $template->name,

                    'message' =>
                        $template->message,

                    'is_active' =>
                        $template->is_active,
                ]
            );
        }
    }

    /**
     * Membuat template default untuk semua tenant
     * yang sudah ada.
     */
    public static function createDefaultForAllAccounts(): void
    {
        $accountIds = DB::table('accounts')
            ->where(
                'id',
                '!=',
                1
            )
            ->pluck('id');

        foreach ($accountIds as $accountId) {
            self::createDefaultForAccount(
                (int) $accountId
            );
        }
    }

    /**
     * Daftar kode template default existing.
     */
    private static function defaultCodes(): array
    {
        return [
            'invoice_generated',
            'invoice_reminder',
            'invoice_overdue',
            'payment_paid',
            'payment_cancel',
            'account_suspend',
            'account_active',
        ];
    }

    /**
     * Menentukan account_id untuk render template.
     */
    private static function resolveAccountId(
        $invoice = null,
        ?int $accountId = null
    ): ?int {
        /*
         * Account ID dikirim langsung.
         */
        if ($accountId) {
            return $accountId;
        }

        /*
         * Account ID langsung dari invoice.
         */
        if (
            $invoice
            && !empty($invoice->account_id)
        ) {
            return (int) $invoice->account_id;
        }

        /*
         * Account ID dari service invoice.
         */
        if (
            $invoice?->service
            && !empty(
                $invoice->service->account_id
            )
        ) {
            return (int)
                $invoice->service->account_id;
        }

        /*
         * Account ID dari customer invoice.
         */
        if (
            $invoice?->service?->customer
            && !empty(
                $invoice
                    ->service
                    ->customer
                    ->account_id
            )
        ) {
            return (int)
                $invoice
                    ->service
                    ->customer
                    ->account_id;
        }

        /*
         * Account ID dari user admin login.
         */
        if (
            auth()->check()
            && !empty(
                auth()->user()->account_id
            )
        ) {
            return (int)
                auth()->user()->account_id;
        }

        return null;
    }
}