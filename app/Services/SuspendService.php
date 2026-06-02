<?php

namespace App\Services;

use App\Models\CustomerService;

use Illuminate\Support\Facades\DB;

class SuspendService
{
    public static function suspend(
        CustomerService $service
    ) {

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

                'value' => 'SUSPENDED'

            ]);

        $service->update([

            'status' => 'INACTIVE'

        ]);

        return true;

    }

    public static function unsuspend(
        CustomerService $service
    ) {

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

        $service->update([

            'status' => 'ACTIVE'

        ]);

        return true;

    }
}