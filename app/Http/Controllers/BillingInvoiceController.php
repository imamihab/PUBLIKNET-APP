<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\CustomerService;
use App\Models\BillingSetting;
use Illuminate\Http\Request;
use Carbon\Carbon;
use App\Models\Transaction;
use App\Services\WhatsAppTemplateService;
use App\Models\WhatsAppLog;
use Illuminate\Support\Facades\Http;
use App\Services\SuspendService;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\CompanySetting;


class BillingInvoiceController extends Controller
{
    public function index()
    {
        $invoices = Invoice::with(
            'customer',
            'service'
        )
        ->orderByDesc('id')
        ->get();

         $services = CustomerService::with('customer')
        ->where('member_status', 'ACTIVE')
        ->get();

        return view(
        'billing.invoice.index',
        compact(
            'invoices',
            'services'
        )
      );
    }

    

 public function manualGenerate(Request $request)
 {
    $service = CustomerService::findOrFail(
        $request->service_id
    );

    $duration =
    (int) $request->duration;

      $lastInvoice = Invoice::where(
        'service_id',
        $service->id
    )
    ->whereNotNull(
        'coverage_end'
    )
    ->orderByDesc(
        'coverage_end'
    )
    ->first();

    if ($lastInvoice && $lastInvoice->coverage_end) {

    $startDate = Carbon::parse(
        $lastInvoice->coverage_end
    )->addDay();

} else {

    /*
    |--------------------------------------------------------------------------
    | FIRST INVOICE FOLLOW ACTIVATION DATE
    |--------------------------------------------------------------------------
    */

    $startDate = Carbon::parse(
        $service->activation_date
    );
}

    $endDate = (clone $startDate)
        ->addMonths($duration)
        ->subDay();

    $dueDate = Carbon::parse(
    $service->activation_date
    )->addMonths($duration);

   if ($duration == 1) {

        $period =
            $dueDate->format('F Y');

    } else {

        $period =
            $startDate->format('d M Y')
            . ' - '
            . $endDate->format('d M Y');
    }
        
        $duration
        .
        ' Month';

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

            return back()->with(
                'error',
                'Invoice already exists'
            );

        $duration =
    (int) $request->duration;
    }

    $setting = BillingSetting::first();
        $lastInvoice = Invoice::orderByDesc('id')
            ->first();

        $lastNumber = 0;

        if ($lastInvoice) {

            $explode = explode(
                '-',
                $lastInvoice->invoice_number
            );

            $lastNumber =
                (int) end($explode);
        }

        $newNumber = str_pad(

            $lastNumber + 1,

            4,

            '0',

            STR_PAD_LEFT

        );

        $invoiceNumber =
            'INV-' .
            now()->format('Ym') .
            '-' .
            $newNumber;

    Invoice::create([

        'coverage_start' =>
            $startDate,

        'coverage_end' =>
            $endDate,

        'customer_id' =>
            $service->customer_id,

        'service_id' =>
            $service->id,

        'invoice_number' =>
            $invoiceNumber,

        'period' =>
            $period,

        'amount' =>
            $service->price * $duration,
        'due_date' =>
             $dueDate,
        'status' =>
            'UNPAID'
        
       

    ]);

    return back()->with(
        'success',
        'Invoice created successfully'
    );
 }

 public function pay(

    $id,

    $paymentMethod = 'MANUAL',

    $gatewayName = 'MANUAL PAYMENT'

    )
    {
    $invoice = Invoice::findOrFail($id);

    // already paid
    if ($invoice->status == 'PAID') {

        return back()->with(
            'error',
            'Invoice already paid'
        );
    }

    // create transaction
    Transaction::create([

        'invoice_id' =>
            $invoice->id,

        'customer_id' =>
            $invoice->customer_id,

        'payment_method' =>
                $paymentMethod,

        'gateway_name' =>
                $gatewayName,

        'transaction_reference' =>
            'MANUAL-' . time(),

        'amount' =>
            $invoice->amount,

        'status' =>
            'SUCCESS',

        'paid_at' =>
            now()

    ]);

    // update invoice
    $invoice->update([

        'status' =>
            'PAID',

        'paid_at' =>
            now(),

       'payment_method' =>
            $paymentMethod

    ]);

    // activate member if no unpaid invoice
    $remainingInvoice = Invoice::where(
        'customer_id',
        $invoice->customer_id
    )
    ->where(
        'status',
        'UNPAID'
    )
    ->count();

    if ($remainingInvoice == 0) {

        $services = CustomerService::where(
            'customer_id',
            $invoice->customer_id
        )->get();

        foreach ($services as $service) {

            $service->update([

                'member_status' =>
                    'ACTIVE',

                'status' =>
                    'ACTIVE'

            ]);

            SuspendService::unsuspend(
                $service
            );
        }
    }

    // send whatsapp payment notification
    try {

        $invoice->load(
            'service.customer'
        );

        $customer =
            $invoice->service->customer;

        if ($customer?->phone) {

            $message =
                WhatsAppTemplateService::render(
                    'payment_paid',
                    $invoice
                );

            $response = Http::post(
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
                    $invoice->invoice_number

            ]);
        }

    } catch (\Exception $e) {

        \Log::error(
            'Payment WA Error: '
            . $e->getMessage()
        );
    }

    return back()->with(
        'success',
        'Invoice paid successfully'
    );
}
 public function cancel($id)
 {
    $invoice = Invoice::findOrFail($id);

    Transaction::where(
        'invoice_id',
        $invoice->id
    )->delete();

    $invoice->delete();

    return back()->with(
        'success',
        'Invoice cancelled successfully'
    );
 }

 public function show($id)
{
    $invoice = Invoice::with([

        'customer',
        'service',
        'transactions'

    ])->findOrFail($id);

    $service = CustomerService::find(
        $invoice->service_id
    );

    return view(

        'billing.invoice.show',

        compact(
            'invoice',
            'service'
        )

    );
}
 


public function sendReminder($id)
{
    $invoice = Invoice::with(
        'service.customer'
    )->findOrFail($id);

    $customer =
        $invoice->service->customer;

    if (!$customer?->phone) {

        return back()->with(
            'error',
            'Customer phone not found'
        );
    }

    $message =
        WhatsAppTemplateService::render(
            'invoice_reminder',
            $invoice
        );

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
            'Manual Reminder Error: '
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

    return back()->with(
        'success',
        'Reminder processed successfully'
    );
}

 public function bulkReminder(Request $request)
{
    if (
        !$request->invoice_ids
    ) {

        return back()->with(
            'error',
            'No invoice selected'
        );
    }

    $invoices = Invoice::with(
        'service.customer'
    )->whereIn(
        'id',
        $request->invoice_ids
    )->get();

    foreach ($invoices as $invoice) {

        try {

            $customer =
                $invoice->service->customer;

            if (!$customer?->phone) {

                continue;
            }

            $message =
                WhatsAppTemplateService::render(
                    'invoice_reminder',
                    $invoice
                );

            $response = Http::post(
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
                    $invoice->invoice_number

            ]);

        } catch (\Exception $e) {

            \Log::error(
                'Bulk Reminder Error: '
                . $e->getMessage()
            );
        }
    }

    return back()->with(
        'success',
        'Bulk reminder sent successfully'
    );
 }

 public function print($id)
 {
    $invoice = Invoice::with([

        'customer',
        'service',
        'transactions'

    ])->findOrFail($id);

    $service = CustomerService::find(
        $invoice->service_id
    );

    $company =
        CompanySetting::first();

    $pdf = Pdf::loadView(

        'pdf.invoice',

        compact(

            'invoice',
            'service',
            'company'

        )

    );

    return $pdf->stream(

        $invoice->invoice_number . '.pdf'

    );
 }
}