<?php

namespace App\Http\Controllers;

use App\Models\BillingSetting;
use Illuminate\Http\Request;

class BillingSettingController extends Controller
{
    public function index()
    {
        $setting = BillingSetting::first();

        if (!$setting) {

            $setting = BillingSetting::create([]);
        }

        return view(
            'billing.settings.index',
            compact('setting')
        );
    }

    public function store(Request $request)
    {
        $setting = BillingSetting::first();

        $setting->update([

            'due_date' =>
                $request->due_date,

            'minimum_generate_day' =>
                $request->minimum_generate_day,

            'suspend_deadline' =>
                $request->suspend_deadline,

            'reminder_invoice_day' =>
                $request->reminder_invoice_day,

            'auto_suspend' =>
                $request->has('auto_suspend'),

            'auto_unsuspend' =>
                $request->has('auto_unsuspend'),

            'wa_notification' =>
                $request->has('wa_notification'),

            

        ]);

        return back()->with(
            'success',
            'Billing setting updated'
        );
    }
}