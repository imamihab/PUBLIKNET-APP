<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\Invoice;

class AuthController extends Controller
{
    public function login()
    {
        return view(
            'portal.auth.login'
        );
    }

    public function authenticate(
        Request $request
    )
    {

        $credentials = [

            'customer_code' =>
                $request->customer_code,

            'password' =>
                $request->password

        ];

        if (
            Auth::guard('customer')
                ->attempt($credentials)
        ) {

            $request
                ->session()
                ->regenerate();

            return redirect(
                '/portal/dashboard'
            );
        }

        return back()->with(
            'error',
            'Invalid credential'
        );
    }

    public function dashboard()
    {

        $customer =
            auth('customer')->user();

        $service =
            $customer
                ->services()
                ->latest()
                ->first();

        $unpaidInvoice =
            Invoice::where(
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
*/

$pppOnline =
    false;

if($service?->username)
{

    $pppOnline =
        DB::connection('radius')
            ->table('radacct')
            ->where(
                'username',
                $service->username
            )
            ->whereNull(
                'acctstoptime'
            )
            ->exists();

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

    public function logout(
        Request $request
    )
    {

        Auth::guard('customer')
            ->logout();

        $request
            ->session()
            ->invalidate();

        $request
            ->session()
            ->regenerateToken();

        return redirect(
            '/portal/login'
        );

    }
}