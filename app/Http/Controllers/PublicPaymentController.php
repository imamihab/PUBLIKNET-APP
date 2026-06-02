<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Http\Controllers\BillingInvoiceController;

class PublicPaymentController extends Controller
{
    public function show($invoiceNumber)
    {
        $invoice = Invoice::with([

                'customer',
                'service',
                'service.package'

            ])->where(

                'invoice_number',
                $invoiceNumber

            )->firstOrFail();

        return view(

            'public.payment',

            compact('invoice')

        );
    }

    public function process($invoiceNumber)
{
    $invoice = Invoice::where(

        'invoice_number',

        $invoiceNumber

    )->firstOrFail();

    /*
    |------------------------------------------
    | Existing Billing Logic
    |------------------------------------------
    */

    $billingController =
        new BillingInvoiceController();

    $billingController->pay(

        $invoice->id,

        'SIMULATION',

        'PUBLIC PAYMENT PAGE'

    );

    /*
    |------------------------------------------
    | Redirect Success
    |------------------------------------------
    */

    return redirect()->route(

        'public.payment.success',

        $invoice->invoice_number

    );
}

 public function success($invoiceNumber)
 {
    $invoice = Invoice::with([

        'customer',
        'service'

    ])->where(

        'invoice_number',

        $invoiceNumber

    )->firstOrFail();

    return view(

        'public.payment-success',

        compact('invoice')

    );
 }

 public function showPublic($invoice)
 {
    $invoice = Invoice::with([
        'service.customer'
    ])
    ->where(
        'invoice_number',
        $invoice
    )
    ->firstOrFail();

    return view(
        'payment.public',
        compact('invoice')
    );
 }
}