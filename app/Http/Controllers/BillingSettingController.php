<?php

namespace App\Http\Controllers;

use App\Models\BillingSetting;
use Illuminate\Http\Request;

class BillingSettingController extends Controller
{
    /**
     * Menampilkan billing setting sesuai tenant login.
     */
    public function index()
    {
        $loginUser = auth()->user();

        /*
        |--------------------------------------------------------------------------
        | SUPER ADMIN
        |--------------------------------------------------------------------------
        |
        | Untuk sementara SUPER_ADMIN belum kita beri tenant switcher.
        | Jadi halaman billing setting tidak boleh dibuka langsung oleh
        | SUPER_ADMIN agar tidak salah mengubah setting tenant.
        |
        */

        if ($loginUser->role === 'SUPER_ADMIN') {
            abort(
                403,
                'Select a tenant before managing billing settings'
            );
        }

        if (is_null($loginUser->account_id)) {
            abort(
                403,
                'User is not connected to an account'
            );
        }

        /*
        |--------------------------------------------------------------------------
        | AMBIL ATAU BUAT SETTING TENANT
        |--------------------------------------------------------------------------
        */

       $setting = BillingSetting::firstOrCreate(
            [
                'account_id' => $loginUser->account_id,
            ],
            [
                'due_date' => 10,
                'minimum_generate_day' => 5,
                'suspend_deadline' => 3,
                'reminder_invoice_day' => 3,
                'auto_suspend' => false,
                'auto_unsuspend' => false,
                'wa_notification' => false,
            ]
        );

        return view(
            'billing.settings.index',
            compact('setting')
        );
    }

    /**
     * Menyimpan billing setting sesuai tenant login.
     */
    public function store(Request $request)
    {
        $loginUser = auth()->user();

        if ($loginUser->role === 'SUPER_ADMIN') {
            abort(
                403,
                'Select a tenant before managing billing settings'
            );
        }

        if (is_null($loginUser->account_id)) {
            abort(
                403,
                'User is not connected to an account'
            );
        }

        $validated = $request->validate([
            'due_date' => [
                'required',
                'integer',
                'min:1',
                'max:31',
            ],

            'minimum_generate_day' => [
                'required',
                'integer',
                'min:0',
                'max:31',
            ],

            'suspend_deadline' => [
                'required',
                'integer',
                'min:0',
                'max:31',
            ],

            'reminder_invoice_day' => [
                'required',
                'integer',
                'min:0',
                'max:31',
            ],
        ]);

        BillingSetting::updateOrCreate(
    [
        'account_id' => $loginUser->account_id,
    ],
    [
        'due_date' =>
            $validated['due_date'],

        'minimum_generate_day' =>
            $validated['minimum_generate_day'],

        'suspend_deadline' =>
            $validated['suspend_deadline'],

        'reminder_invoice_day' =>
            $validated['reminder_invoice_day'],

        'auto_suspend' =>
            $request->boolean('auto_suspend'),

        'auto_unsuspend' =>
            $request->boolean('auto_unsuspend'),

        'wa_notification' =>
            $request->boolean('wa_notification'),
            ]
        );

        return back()->with(
            'success',
            'Billing setting updated'
        );
    }
}