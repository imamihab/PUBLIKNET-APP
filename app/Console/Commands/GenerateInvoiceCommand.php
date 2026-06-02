<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\BillingSetting;
use App\Models\CustomerService;
use App\Models\Invoice;
use Carbon\Carbon;
use App\Services\WhatsAppTemplateService;
use App\Models\WhatsAppLog;
use Illuminate\Support\Facades\Http;

class GenerateInvoiceCommand extends Command
{
    protected $signature =
        'billing:generate';

    protected $description =
        'Auto generate billing invoice';

    public function handle()
    {
        $setting = BillingSetting::first();

        if (!$setting) {

            $this->error(
                'Billing setting not found'
            );

            return;
        }

       

        $services = CustomerService::where(
            'member_status',
            'ACTIVE'
        )->get();

        foreach ($services as $service) {
            $today = now()->day;

            

/*
|--------------------------------------------------------------------------
| RECYCLE BILLING
|--------------------------------------------------------------------------
*/

if ($service->billing_period == 'RECYCLE') {

    $nextDueDate =

        now()
        ->copy()
        ->addMonth()
        ->day($setting->due_date);

    $generateDate =

        $nextDueDate
        ->copy()
        ->subDays(
            (int) $setting->minimum_generate_day
        );
}

/*
|--------------------------------------------------------------------------
| FIXED BILLING
|--------------------------------------------------------------------------
*/

else {

   $activationDate =

    \Carbon\Carbon::parse(
        $service->activation_date
    );

/*
|--------------------------------------------------------------------------
| NEXT RECURRING DUE DATE
|--------------------------------------------------------------------------
*/

$nextDueDate =

    $activationDate
    ->copy()
    ->addMonth();

/*
|--------------------------------------------------------------------------
| GENERATE DATE
|--------------------------------------------------------------------------
*/

$generateDate =

    $nextDueDate
    ->copy()
    ->subDays(
        (int) $setting->minimum_generate_day
    );
}
$this->info(
    'Generate Date: '
    . $generateDate->format('Y-m-d')
);


/*
|--------------------------------------------------------------------------
| SKIP IF NOT GENERATE DAY
|--------------------------------------------------------------------------
*/

if (now()->lt($generateDate)) {

    continue;
}

            /*
|--------------------------------------------------------------------------
| RECYCLE BILLING
|--------------------------------------------------------------------------
*/

if ($service->billing_period == 'RECYCLE') {

    $generateDay =

        (int) $setting->due_date
        -
        (int) $setting->minimum_generate_day;
}

/*
|--------------------------------------------------------------------------
| FIXED BILLING
|--------------------------------------------------------------------------
*/

else {

    $activationDate =

    \Carbon\Carbon::parse(
        $service->activation_date
    );

/*
|--------------------------------------------------------------------------
| NEXT BILLING DATE
|--------------------------------------------------------------------------
*/

$billingDate =

    $activationDate
    ->copy()
    ->addMonth();

/*
|--------------------------------------------------------------------------
| DUE DATE
|--------------------------------------------------------------------------
*/

$dueDate =

    $billingDate
    ->copy();
}
$this->info(
    'Generate Date: '
    . $generateDate->format('Y-m-d')
);


/*
|--------------------------------------------------------------------------
| PERIOD
|--------------------------------------------------------------------------
*/

$period =
    $billingDate->format('F Y');

            $existingInvoice = Invoice::where(
                'service_id',
                $service->id
            )
            ->where(
                'period',
                $period
            )
            ->first();

            if ($existingInvoice) {

                continue;
            }

            $invoiceNumber =
                'INV-' .
                now()->format('Ym') .
                '-' .
                str_pad(
                    Invoice::max('id') + 1,
                    4,
                    '0',
                    STR_PAD_LEFT
                );

           $invoice = Invoice::create([

                'customer_id' =>
                    $service->customer_id,

                'service_id' =>
                    $service->id,

                'invoice_number' =>
                    $invoiceNumber,

                'period' =>
                    $period,

                'amount' =>
                    $service->price,

                'due_date' => $dueDate,

                'status' =>
                    'UNPAID'

            ]);

            try {

                $message =
                    WhatsAppTemplateService::render(
                        'invoice_generated',
                        $invoice->load(
                            'service.customer'
                        )
                    );

                $customer =
                    $invoice->service->customer;

                if ($customer?->phone) {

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
                                'WA SEND ERROR: '
                                . $e->getMessage()
                            );
                        }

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
                    }

            } catch (\Exception $e) {

                \Log::error(
                    'WA Invoice Error: '
                    . $e->getMessage()
                );
            }

            $this->info(
                'Invoice created for: '
                .
                $service->username
            );
        }

        $this->info(
            'Invoice generation completed'
        );
    }
}