<?php

namespace App\Http\Controllers;

use App\Models\CompanySetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CompanySettingController extends Controller
{
    /**
     * Menampilkan company setting milik tenant login.
     */
    public function index()
    {
        $loginUser = auth()->user();

        /*
        |--------------------------------------------------------------------------
        | SUPER ADMIN
        |--------------------------------------------------------------------------
        |
        | SUPER_ADMIN belum memiliki tenant aktif.
        | Nanti setelah tenant switcher dibuat, SUPER_ADMIN dapat memilih
        | tenant yang ingin dikelola.
        |
        */

        if ($loginUser->role === 'SUPER_ADMIN') {
            abort(
                403,
                'Select a tenant before managing company settings'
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
        | AMBIL SETTING TENANT
        |--------------------------------------------------------------------------
        |
        | firstOrNew tidak langsung melakukan INSERT.
        | Ini aman jika beberapa kolom database bersifat NOT NULL.
        |
        */

        $setting = CompanySetting::firstOrNew([
            'account_id' => $loginUser->account_id,
        ]);

        return view(
            'billing.company.company-setting',
            compact('setting')
        );
    }

    /**
     * Menyimpan company setting milik tenant login.
     */
    public function store(Request $request)
    {
        $loginUser = auth()->user();

        if ($loginUser->role === 'SUPER_ADMIN') {
            abort(
                403,
                'Select a tenant before managing company settings'
            );
        }

        if (is_null($loginUser->account_id)) {
            abort(
                403,
                'User is not connected to an account'
            );
        }

        $validated = $request->validate([
            'company_name' => [
                'required',
                'string',
                'max:255',
            ],

            'company_address' => [
                'nullable',
                'string',
            ],

            'company_phone' => [
                'nullable',
                'string',
                'max:50',
            ],

            'company_email' => [
                'nullable',
                'email',
                'max:255',
            ],

            'company_website' => [
                'nullable',
                'string',
                'max:255',
            ],

            'payment_info' => [
                'nullable',
                'string',
            ],

            'invoice_footer' => [
                'nullable',
                'string',
            ],

            'company_logo' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:5120',
            ],
        ]);

        /*
        |--------------------------------------------------------------------------
        | AMBIL RECORD KHUSUS TENANT
        |--------------------------------------------------------------------------
        */

        $setting = CompanySetting::firstOrNew([
            'account_id' => $loginUser->account_id,
        ]);

        $logo = $setting->company_logo;

        /*
        |--------------------------------------------------------------------------
        | UPLOAD LOGO
        |--------------------------------------------------------------------------
        |
        | Logo disimpan ke folder tenant masing-masing:
        |
        | company/1/...
        | company/2/...
        |
        */

        if ($request->hasFile('company_logo')) {
            /*
             * Hapus logo lama milik tenant jika ada.
             */
            if (
                $logo
                && Storage::disk('public')->exists($logo)
            ) {
                Storage::disk('public')->delete($logo);
            }

            $logo = $request
                ->file('company_logo')
                ->store(
                    'company/' . $loginUser->account_id,
                    'public'
                );
        }

        /*
        |--------------------------------------------------------------------------
        | SIMPAN SETTING TENANT
        |--------------------------------------------------------------------------
        */

        $setting->fill([
            'account_id' =>
                $loginUser->account_id,

            'company_name' =>
                $validated['company_name'],

            'company_address' =>
                $validated['company_address'] ?? null,

            'company_phone' =>
                $validated['company_phone'] ?? null,

            'company_email' =>
                $validated['company_email'] ?? null,

            'company_website' =>
                $validated['company_website'] ?? null,

            'payment_info' =>
                $validated['payment_info'] ?? null,

            'invoice_footer' =>
                $validated['invoice_footer'] ?? null,

            'company_logo' =>
                $logo,
        ]);

        $setting->save();

        return back()->with(
            'success',
            'Company setting updated'
        );
    }
}