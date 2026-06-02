<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\BillingSetting;
use App\Models\Invoice;
use App\Models\WhatsAppLog;
use App\Services\WhatsAppTemplateService;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class AutoSuspendCommand extends Command
{
    protected $signature =
        'billing:auto-suspend';

    protected $description =
        'Auto suspend overdue customer';

    public function handle()
    {
        $setting =
            BillingSetting::first();

            /*
            |--------------------------------------------------------------------------
            | AUTO SUSPEND DISABLED
            |--------------------------------------------------------------------------
            */

            if (
                !$setting?->auto_suspend
            ) {

                $this->info(
                    'Auto suspend disabled'
                );

                return;
            }

        // suspend disabled
        if (
            !$setting?->suspend_deadline
        ) {

            $this->info(
                'Suspend deadline not configured'
            );

            return;
        }

        $today =
            now()->startOfDay();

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

                $dueDate =
                    Carbon::parse(
                        $invoice->due_date
                    );

                $suspendDate =
                    $dueDate->copy()
                    ->addDays(
                        $setting->suspend_deadline
                    );

                // not yet suspend time
                if (
                    $today->lt(
                        $suspendDate
                    )
                ) {

                    continue;
                }

                $service =
                    $invoice->service;

                if (
                    !$service
                ) {

                    continue;
                }

                // already suspended
                if (
                    $service->member_status
                    == 'SUSPEND'
                ) {

                    continue;
                }

                // suspend member
                $service->update([

                    'member_status' => 'SUSPEND',

                    'status' => 'INACTIVE'

                ]);
                // change radius profile
                DB::table('radreply')

                    ->where(
                        'username',
                        $service->username
                    )

                    ->where(
                        'attribute',
                        'Mikrotik-Group'
                    )

                    ->update([

                       'value' =>
                          'SUSPENDED'

                    ]);

                // send WA
                $customer =
                    $service->customer;
                $alreadySent = WhatsAppLog::where(
                    'reference',
                    $invoice->invoice_number . '-SUSPEND'
                )
                ->whereDate(
                    'created_at',
                    today()
                )
                ->exists();

                if ($alreadySent) {

                    continue;
                }
                if ($customer?->phone) {

                    $message =
                        WhatsAppTemplateService::render(
                            'invoice_overdue',
                            $invoice
                        );

                    $response =
                        Http::post(
                            'http://172.4.1.3:3001/send-message',
                            [

                                'number' =>
                                    $customer->phone,

                                'message' =>
                                    $message

                            ]
                        );

                    WhatsAppLog::create([

                        'customer_name' =>
                            $customer->full_name,

                        'phone_number' =>
                            $customer->phone,

                        'message' =>
                            $message,

                        'status' =>
                            $response->successful()
                                ? 'SENT'
                                : 'FAILED',

                        'reference' =>
                            $invoice->invoice_number . '-SUSPEND'

                    ]);
                }

                $this->info(
                    'Suspended: '
                    . $customer->full_name
                );

            } catch (\Exception $e) {

                \Log::error(
                    'Auto Suspend Error: '
                    . $e->getMessage()
                );
            }
        }

        $this->info(
            'Auto suspend completed'
        );
    }
}