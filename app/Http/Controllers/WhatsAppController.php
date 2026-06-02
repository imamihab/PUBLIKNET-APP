<?php

namespace App\Http\Controllers;

use App\Models\WhatsAppLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use App\Models\Customer;
use App\Models\CustomerService;
use App\Models\Invoice;
use App\Models\WhatsAppTemplate;

class WhatsAppController extends Controller
{
    public function index()
    {

        $logs = WhatsAppLog::orderByDesc(
            'id'
        )
        ->limit(100)
        ->get();
        return view(
        'settings.whatsapp',
        compact('logs')
     );
    }

    public function broadcast(Request $request)
 {
    if ($request->target == 'ALL') {

        $customers = Customer::all();

    } elseif ($request->target == 'ACTIVE') {

        $customers = Customer::whereHas(
            'services',
            function ($q) {

                $q->where(
                    'member_status',
                    'ACTIVE'
                );
            }
        )->get();

    } elseif ($request->target == 'SUSPEND') {

        $customers = Customer::whereHas(
            'services',
            function ($q) {

                $q->where(
                    'member_status',
                    'SUSPEND'
                );
            }
        )->get();

    } else {

        $customers = Customer::whereHas(
            'invoices',
            function ($q) {

                $q->where(
                    'status',
                    'UNPAID'
                );
            }
        )->get();
    }

    foreach ($customers as $customer) {

        if (!$customer->phone) {

            continue;
        }

        try {

            $response = Http::post(
                    'http://172.4.1.3:3001/send-message',
                    [

                        'number' =>
                            $customer->phone,

                        'message' =>
                            $request->message

                    ]
                );

                if ($response->successful()) {

                    $status = 'SENT';

                } else {

                    $status = 'FAILED';
                }

            WhatsAppLog::create([

                'customer_name' =>
                    $customer->name,

                'phone_number' =>
                    $customer->phone,

                'message' =>
                    $request->message,

                'status' =>
                    $status

            ]);

        } catch (\Exception $e) {

            WhatsAppLog::create([

                'customer_name' =>
                    $customer->name,

                'phone_number' =>
                    $customer->phone,

                'message' =>
                    $request->message,

                'status' =>
                    'FAILED'

            ]);
        }
    }

    return back()->with(
        'success',
        'Broadcast sent successfully'
    );
 }

 public function templates()
 {
    $templates = WhatsAppTemplate::all();

    return view(
        'settings.whatsapp-template',
        compact('templates')
    );
 }

 public function saveTemplate(Request $request)
 {
    $template = WhatsAppTemplate::findOrFail(
        $request->template_id
    );

    $template->update([

        'message' =>
            $request->message

    ]);

    return back()->with(
        'success',
        'Template updated successfully'
    );
 }

 public function resend(Request $request)
{
    if (!$request->ids) {

    return back()->with(
        'error',
        'No message selected'
    );
}
$ids = collect($request->ids)
    ->filter(fn ($id) => is_numeric($id))
    ->toArray();
$logs = WhatsAppLog::whereIn(
    'id',
    $request->ids
)->get();

    foreach ($logs as $log) {

        try {

            $response = Http::post(
                'http://172.4.1.3:3001/send-message',
                [

                    'number' =>
                        $log->phone_number,

                    'message' =>
                        $log->message

                ]
            );

            $log->update([

                'status' =>

                    $response->successful()
                        ? 'SENT'
                        : 'FAILED'

            ]);

        } catch (\Exception $e) {

            $log->update([

                'status' => 'FAILED'

            ]);
        }
    }

    return back()->with(
        'success',
        'Message resent successfully'
    );
}

public function delete(Request $request)
 {
    if (!$request->ids) {

        return back()->with(
            'error',
            'No message selected'
        );
    }
    $ids = collect($request->ids)
    ->filter(fn ($id) => is_numeric($id))
    ->toArray();
    WhatsAppLog::whereIn(
        'id',
        $request->ids
    )->delete();

    return back()->with(
        'success',
        'Log deleted successfully'
    );
 }

    
}