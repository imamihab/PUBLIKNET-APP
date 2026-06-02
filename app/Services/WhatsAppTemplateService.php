<?php

namespace App\Services;

use App\Models\WhatsAppTemplate;

class WhatsAppTemplateService
{
    public static function render(
        $code,
        $invoice = null
    )
    {
        $template =
            WhatsAppTemplate::where(
                'code',
                $code
            )->first();

        if (!$template) {

            return null;
        }

        $message =
            $template->message;

        if ($invoice) {

           $service =
                    $invoice->service;

                $customer =
                    $service?->customer;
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
                                $service->username ?? '-',

                            '[pppoe_pass]' =>
                                $service->password ?? '-',

                            '[pppoe_profile]' =>
                                optional(
                                    $service->package
                                )->name ?? '-',

                            '[nas_name]' =>
                                optional(
                                    $service->nas
                                )->name ?? '-',
                            
                            '[package_name]' =>

                                $service->package_name ?? '-',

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
                                'Rp ' .
                                number_format(
                                    $invoice->amount ?? 0,
                                    0,
                                    ',',
                                    '.'
                                ),

                            '[discount]' =>
                                'Rp 0',

                            '[ppn]' =>
                                'Rp 0',

                            '[total]' =>
                                'Rp ' .
                                number_format(
                                    $invoice->amount ?? 0,
                                    0,
                                    ',',
                                    '.'
                                ),

                          '[payment_gateway]' =>

                                url(
                                        '/pay/' .
                                        $invoice->invoice_number
                                    ),

                            '[payment_mutasi]' =>
                                'Transfer BCA 123456789',

                            '[payment_status]' =>
                                $invoice->status ?? '-',

                            '[company_name]' =>
                                config('app.name'),

                            '[footer]' =>
                                'Terima kasih'

                        ];

            foreach (
                $variables
                as $key => $value
            ) {

                $message =
                str_replace(
                    $key,
                    (string) ($value ?? '-'),
                    $message
                );
            }
        }

        return $message;
    }
}