<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Invoice;
use App\Models\WhatsAppLog;
use App\Services\WhatsAppTemplateService;
use Illuminate\Support\Facades\Http;
use Carbon\Carbon;
use App\Models\BillingSetting;

class SendInvoiceReminderCommand extends Command
{
    protected $signature =
        'billing:send-reminder';

    protected $description =
        'Send automatic invoice reminder';

    public function handle()
    {
        $today = now()->startOfDay();
        $setting = BillingSetting::first();

        $invoices = Invoice::with(
            'service.customer'
        )
        ->where(
            'status',
            'UNPAID'
        )
        ->get();

        foreach ($invoices as $invoice) {

            try {

                $dueDate = Carbon::parse(
                    $invoice->due_date
                )->startOfDay();

                $daysLeft =
                    $today->diffInDays(
                        $dueDate,
                        false
                    );

                $templateCode = null;

                /*
                |--------------------------------------------------------------------------
                | H-3
                |--------------------------------------------------------------------------
                */

                if ($daysLeft == 3) {

                    $templateCode =
                        'invoice_reminder';
                }

                /*
                |--------------------------------------------------------------------------
                | H-1
                |--------------------------------------------------------------------------
                */

                elseif ($daysLeft == 1) {

                    $templateCode =
                        'invoice_reminder';
                }

                /*
                |--------------------------------------------------------------------------
                | OVERDUE
                |--------------------------------------------------------------------------
                */

                elseif (

                    $setting?->auto_suspend

                    &&

                    $daysLeft < 0

                    &&

                    in_array(

                        abs($daysLeft),

                        [1,3,7]

                    )

                ) {

                    $templateCode =
                        'invoice_overdue';
                }

                if (!$templateCode) {

                    continue;
                }

                $customer =
                    $invoice->service->customer;

                if (!$customer?->phone) {

                    continue;
                }

                /*
                |--------------------------------------------------------------------------
                | PREVENT DUPLICATE DAILY REMINDER
                |--------------------------------------------------------------------------
                */

                $alreadySent = WhatsAppLog::where(
                    'reference',
                    $invoice->invoice_number
                )
                ->whereDate(
                    'created_at',
                    today()
                )
                ->where(
                    'message',
                    'LIKE',
                    '%' . $invoice->invoice_number . '%'
                )
                ->exists();

                if ($alreadySent) {

                    continue;
                }

                /*
                |--------------------------------------------------------------------------
                | RENDER TEMPLATE
                |--------------------------------------------------------------------------
                */

                $message =
                    WhatsAppTemplateService::render(
                        $templateCode,
                        $invoice
                    );

                /*
                |--------------------------------------------------------------------------
                | SEND WHATSAPP
                |--------------------------------------------------------------------------
                */

                $status = 'PENDING';

                try {

                    $response = Http::post(
                        'http://172.4.1.3:3001/send-message',
                        [

                            'number' =>
                                $customer->phone,

                            'message' =>
                                $message

                        ]
                    );

                    $status =

                        $response->successful()
                            ? 'SENT'
                            : 'FAILED';

                } catch (\Exception $e) {

                    $status = 'FAILED';

                    \Log::error(
                        'Reminder Scheduler Error: '
                        . $e->getMessage()
                    );
                }

                /*
                |--------------------------------------------------------------------------
                | ALWAYS SAVE HISTORICAL LOG
                |--------------------------------------------------------------------------
                */

                WhatsAppLog::create([

                    'customer_name' =>
                        $customer->full_name,

                    'phone_number' =>
                        $customer->phone,

                    'message' =>
                        $message,

                    'status' =>
                        $status,

                    'reference' =>
                        $invoice->invoice_number

                ]);

                $this->info(
                    'Reminder processed: '
                    . $invoice->invoice_number
                );

            } catch (\Exception $e) {

                \Log::error(
                    'Reminder Scheduler Error: '
                    . $e->getMessage()
                );
            }
        }

        $this->info(
            'Reminder scheduler completed'
        );
    }
}