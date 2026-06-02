<?php

namespace App\Http\Controllers;

use App\Models\CustomerService;
use App\Services\SuspendService;
use App\Models\ServicePackage;
use Illuminate\Support\Facades\DB;
use App\Models\Customer;


class DashboardController extends Controller
{
    public function index()
    {

        $services =
            CustomerService::with([
              'customer',
              'session'
             ])
            ->latest()
            ->limit(20)
            ->get();

        /*
        |--------------------------------------------------------------------------
        | Statistic
        |--------------------------------------------------------------------------
        */

        $totalUsers =
            CustomerService::count();

        $activeUsers =
            CustomerService::where(
                'status',
                'ACTIVE'
            )->count();

        $suspendedUsers =
            CustomerService::where(
                'status',
                'INACTIVE'
            )->count();
        $packages =
           ServicePackage::where(
            'status',
            'ACTIVE'
           )->get();

       $nas =
          DB::connection('radius')
           ->table('nas')
           ->get();
        return view(
            'dashboard.index',
            compact(
              'services',
              'totalUsers',
              'activeUsers',
              'suspendedUsers',
              'packages',
              'nas'
            )
        );

    }

    public function show($id)
  {

    $service =
        \App\Models\CustomerService::with(
            'customer'
        )->findOrFail($id);

    return view(
        'customers.show',
        compact('service')
    );

  }


public function suspend($id)
{
    $service =
        CustomerService::with('nas')
    ->findOrFail($id);

    // update status customer
    $service->update([

        'status' =>
            'INACTIVE'

    ]);

    // update radius profile
    DB::connection('radius')

        ->table('radreply')

        ->where(
            'username',
            $service->username
        )

        ->where(
            'attribute',
            'Mikrotik-Group'
        )

        ->update([

            'value' =>
                'SUSPEND'

        ]);

    // disconnect active PPP session
    // disconnect active PPP session
// disconnect active PPP session
        // disconnect active PPP session
try {

    $command =

    "echo \"User-Name = {$service->username}\" "

    . "| /usr/bin/radclient -x "

    . "{$service->nas_ip}:3799 "

    . "disconnect "

    . "{$service->nas->radius_secret} 2>&1";

    \Log::info($command);

    $output = shell_exec($command);

    \Log::info($output);

} catch (\Exception $e) {

    \Log::error(

        'Disconnect Error: '
        . $e->getMessage()

    );

}

    // existing suspend service
    SuspendService::suspend(
        $service
    );

    return back()->with(

        'success',

        'Customer suspended successfully'

    );
}

public function unsuspend($id)
{
    $service =
        CustomerService::with('nas')
    ->findOrFail($id);

    // update status customer
    // update member status
$service->update([

    'status' =>
        'ACTIVE'

]);

    // restore radius profile
    DB::connection('radius')

        ->table('radreply')

        ->where(
            'username',
            $service->username
        )

        ->where(
            'attribute',
            'Mikrotik-Group'
        )

        ->update([

            'value' =>
                $service->package_name

        ]);

        // reconnect PPP with active profile
            try {

                $command =

                    "echo \"User-Name = {$service->username}\" "

                    . "| /usr/bin/radclient -x "

                    . "{$service->nas_ip}:3799 "

                    . "disconnect "

                    . "{$service->nas->radius_secret} 2>&1";

                exec($command);

            } catch (\Exception $e) {

                \Log::error(

                    'Reconnect Error: '
                    . $e->getMessage()

                );
            }

    // existing unsuspend service
    SuspendService::unsuspend(
        $service
    );

    return back()->with(

        'success',

        'Customer activated successfully'

    );
}

  public function destroy($id)
{
    $selectedService = CustomerService::findOrFail($id);

    $customer = Customer::findOrFail(
        $selectedService->customer_id
    );

    $services = CustomerService::where(
        'customer_id',
        $customer->id
    )->get();

    foreach ($services as $service) {

        DB::connection('radius')
            ->table('radcheck')
            ->where('username', $service->username)
            ->delete();

        DB::connection('radius')
            ->table('radreply')
            ->where('username', $service->username)
            ->delete();

        $service->delete();
    }

    $customer->delete();

    return redirect('/dashboard')
        ->with(
            'success',
            'Customer deleted successfully'
        );
 }

 public function users()
{

    $services =
        CustomerService::with([
            'customer',
            'session'
        ])
        ->latest()
        ->limit(20)
        ->get();

    $totalUsers =
        CustomerService::count();

    $activeUsers =
        CustomerService::where(
            'status',
            'ACTIVE'
        )->count();

    $suspendedUsers =
        CustomerService::where(
            'status',
            'INACTIVE'
        )->count();

    $packages =
        ServicePackage::where(
            'status',
            'ACTIVE'
        )->get();

    $nas =
        DB::connection('radius')
        ->table('nas')
        ->get();

    return view(

        'users.index',

        compact(
            'services',
            'totalUsers',
            'activeUsers',
            'suspendedUsers',
            'packages',
            'nas'
        )

    );

}
}