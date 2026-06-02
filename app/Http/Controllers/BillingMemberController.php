<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\CustomerService;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Models\Invoice;
use App\Services\SuspendService;
use App\Models\ServicePackage;


class BillingMemberController extends Controller
{
   public function index()
 {
    $members = CustomerService::with('customer')
        ->orderByDesc('id')
        ->get();

    $radiusSessions = DB::connection('radius')
        ->table('radacct')
        ->whereNull('acctstoptime')
        ->where(
            'acctupdatetime',
            '>=',
            time() - 120
        )
        ->select(
            'username',
            'framedipaddress',
            'nasipaddress',
            'acctsessiontime',
            'acctinputoctets',
            'acctoutputoctets',
            'acctupdatetime'
        )
        ->get()
        ->keyBy('username');

    return view(
        'billing.member.index',
        compact(
            'members',
            'radiusSessions'
        )
    );
 }


    public function show($id)
{
    $service = CustomerService::with('customer')
        ->findOrFail($id);

    $session = DB::connection('radius')
        ->table('radacct')
        ->where('username', $service->username)
        ->whereNull('acctstoptime')
        ->where(
            'acctupdatetime',
            '>=',
            time() - 120
        )
        ->first();

        $currentInvoice = \App\Models\Invoice::where(
            'service_id',
            $service->id
        )

        ->where(
            'status',
            'UNPAID'
        )
        ->orderBy('due_date')
        ->first();

        $lastInvoice = \App\Models\Invoice::where(
                'service_id',
                $service->id
            )
            ->orderByDesc(
                'coverage_end'
            )
            ->first();

            $nextBillingPeriod = null;

            if($lastInvoice)
            {

                $nextBillingPeriod =
                    \Carbon\Carbon::parse(
                        $lastInvoice->coverage_end
                    )
                    ->addDay()
                    ->format('F Y');

            }

        $nextInvoice = \App\Models\Invoice::where(
            'service_id',
            $service->id
        )
        ->orderByDesc(
            'coverage_end'
        )
        ->first();

        $packages = ServicePackage::all();
    return view(
        'billing.member.show',
        compact(
            'service',
            'session',
            'currentInvoice',
            'nextInvoice',
            'nextBillingPeriod',
            'packages'
        )
    );
 }

 public function updateContact(
    Request $request,
    $id
)
 {
    $member = Customer::findOrFail($id);

    $member->update([

        'name' =>
            $request->name,

        'email' =>
            $request->email,

        'phone' =>
            $request->phone,

        'address' =>
            $request->address

    ]);

    return back()->with(
        'success',
        'Contact detail updated'
    );
 }

 

 public function history($id)
 {
    $service = CustomerService::with(
        'customer'
    )->findOrFail($id);

    $invoices = Invoice::where(
        'service_id',
        $service->id
    )
    ->orderByDesc('id')
    ->get();

    return view(

        'billing.member.history',

        compact(
            'service',
            'invoices'
        )

    );
 }

 public function suspend($id)
 {
    $service = CustomerService::findOrFail($id);

    SuspendService::suspend(
        $service
    );

    return back()->with(

        'success',

        'Customer suspended successfully'

    );
 }

 public function update(
    Request $request,
    $id
)
{
    $service =
        CustomerService::with('customer')
        ->findOrFail($id);

    /*
    |------------------------------------------
    | Save Old Username
    |------------------------------------------
    */

    $oldUsername =
        $service->username;

    /*
    |------------------------------------------
    | Update Customer
    |------------------------------------------
    */

    $service->customer->update([

        'full_name' =>
            $request->full_name,

        'phone' =>
            $request->phone,

        'address' =>
            $request->address

    ]);

    /*
    |------------------------------------------
    | Update Service
    |------------------------------------------
    */

    $service->update([

        'username' =>
            $request->username,

        'package_name' =>
            $request->package_name,

        'password' =>
            $request->password

    ]);

    /*
    |------------------------------------------
    | Rename Radius Username
    |------------------------------------------
    */

    DB::connection('radius')
        ->table('radreply')
        ->where(
            'username',
            $oldUsername
        )
        ->update([

            'username' =>
                $request->username

        ]);

    DB::connection('radius')
        ->table('radcheck')
        ->where(
            'username',
            $oldUsername
        )
        ->update([

            'username' =>
                $request->username

        ]);

    DB::connection('radius')
        ->table('radusergroup')
        ->where(
            'username',
            $oldUsername
        )
        ->update([

            'username' =>
                $request->username

        ]);

    DB::connection('radius')
        ->table('radacct')
        ->where(
            'username',
            $oldUsername
        )
        ->update([

            'username' =>
                $request->username

        ]);

    /*
    |------------------------------------------
    | Sync Radius Package
    |------------------------------------------
    */

    DB::connection('radius')
        ->table('radreply')
        ->where(
            'username',
            $request->username
        )
        ->where(
            'attribute',
            'Mikrotik-Group'
        )
        ->update([

            'value' =>
                $request->package_name

        ]);

    /*
    |------------------------------------------
    | Sync Radius Password
    |------------------------------------------
    */

    DB::connection('radius')
        ->table('radcheck')
        ->where(
            'username',
            $request->username
        )
        ->where(
            'attribute',
            'Cleartext-Password'
        )
        ->update([

            'value' =>
                $request->password

        ]);

    return back()->with(

        'success',

        'Member updated successfully'

    );
}

}