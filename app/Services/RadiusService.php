<?php

namespace App\Services;

use App\Models\Radius\Radcheck;
use App\Models\Radius\Radreply;
use App\Models\Radius\Radusergroup;

class RadiusService
{
    public static function createUser(
        $username,
        $password,
        $profile
    ) {

        /*
        |--------------------------------------------------------------------------
        | radcheck
        |--------------------------------------------------------------------------
        */

        Radcheck::create([
            'username'  => $username,
            'attribute' => 'Cleartext-Password',
            'op'        => ':=',
            'value'     => $password
        ]);

        /*
        |--------------------------------------------------------------------------
        | radreply
        |--------------------------------------------------------------------------
        */

        Radreply::create([
            'username'  => $username,
            'attribute' => 'Mikrotik-Group',
            'op'        => ':=',
            'value'     => $profile
        ]);

        /*
        |--------------------------------------------------------------------------
        | radusergroup
        |--------------------------------------------------------------------------
        */

        Radusergroup::create([
            'username'  => $username,
            'groupname' => $profile,
            'priority'  => 1
        ]);
    }
}