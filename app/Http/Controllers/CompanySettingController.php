<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CompanySetting;

class CompanySettingController extends Controller
{
    public function index()
    {
        $setting =
            CompanySetting::first();

        if (!$setting) {

            $setting =
                CompanySetting::create([]);
        }

        return view(

            'billing.company.company-setting',

            compact('setting')

        );
    }

    public function store(Request $request)
    {
        $setting =
            CompanySetting::first();

        /*
        |--------------------------------------------------------------------------
        | UPLOAD LOGO
        |--------------------------------------------------------------------------
        */

        if (
            $request->hasFile(
                'company_logo'
            )
        ) {

            $logo = $request
                ->file('company_logo')
                ->store(
                    'company',
                    'public'
                );

        } else {

            $logo =
                $setting->company_logo;
        }

        $setting->update([

            'company_name' =>
                $request->company_name,

            'company_address' =>
                $request->company_address,

            'company_phone' =>
                $request->company_phone,

            'company_email' =>
                $request->company_email,

            'company_website' =>
                $request->company_website,

            'payment_info' =>
                $request->payment_info,

            'invoice_footer' =>
                $request->invoice_footer,

            'company_logo' =>
                $logo

        ]);

        return back()->with(

            'success',

            'Company setting updated'

        );
    }
}