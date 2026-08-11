<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Throwable;

class AuthController extends Controller
{
    /**
     * Menampilkan halaman login Customer Portal.
     */
    public function login(): View
    {
        return view('portal.auth.login');
    }

    /**
     * Memproses login menggunakan ID pelanggan yang ditampilkan
     * pada aplikasi admin, misalnya CUST-0036.
     */
    public function authenticate(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'customer_id' => [
                'required',
                'string',
                'max:30',
                'regex:/^(?:CUST-?)?\d+$/i',
            ],
            'password' => [
                'required',
                'string',
            ],
        ], [
            'customer_id.required' =>
                'ID pelanggan wajib diisi.',

            'customer_id.regex' =>
                'Format ID pelanggan tidak valid. Contoh: CUST-0036.',

            'password.required' =>
                'Password wajib diisi.',
        ]);

        /*
        |--------------------------------------------------------------------------
        | NORMALISASI ID PELANGGAN
        |--------------------------------------------------------------------------
        |
        | Format yang diterima:
        | - CUST-0036
        | - CUST0036
        | - 0036
        | - 36
        |
        | Seluruh format tersebut akan dicari sebagai customers.id = 36.
        |
        */

        $numericCustomerId = preg_replace(
            '/\D/',
            '',
            $validated['customer_id']
        );

        $customerId = (int) $numericCustomerId;

        if (
            $customerId > 0
            && Auth::guard('customer')->attempt([
                'id' => $customerId,
                'password' => $validated['password'],
            ])
        ) {
            $request->session()->regenerate();

            return redirect()->intended(
                '/portal/dashboard'
            );
        }

        return back()
            ->withInput([
                'customer_id' =>
                    $validated['customer_id'],
            ])
            ->with(
                'error',
                'ID pelanggan atau password salah.'
            );
    }

    /**
     * Menampilkan dashboard Customer Portal.
     */
    public function dashboard(): View
    {
        $customer = Auth::guard('customer')->user();

        $service = $customer
            ->services()
            ->latest()
            ->first();

        $unpaidInvoice = Invoice::query()
            ->where(
                'customer_id',
                $customer->id
            )
            ->where(
                'status',
                'UNPAID'
            )
            ->count();

        /*
        |--------------------------------------------------------------------------
        | PPP STATUS
        |--------------------------------------------------------------------------
        |
        | Portal tetap dapat dibuka apabila koneksi database RADIUS
        | sedang bermasalah. Dalam kondisi tersebut status dianggap offline.
        |
        */

        $pppOnline = false;

        if ($service?->username) {
            try {
                $pppOnline = DB::connection('radius')
                    ->table('radacct')
                    ->where(
                        'username',
                        $service->username
                    )
                    ->whereNull(
                        'acctstoptime'
                    )
                    ->exists();
            } catch (Throwable $exception) {
                report($exception);

                $pppOnline = false;
            }
        }

        return view(
            'portal.dashboard',
            compact(
                'customer',
                'service',
                'unpaidInvoice',
                'pppOnline'
            )
        );
    }

    /**
     * Keluar dari Customer Portal.
     */
    public function logout(Request $request): RedirectResponse
    {
        Auth::guard('customer')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/portal/login');
    }
}