<?php

namespace App\Services;

use App\Models\Nas;
use App\Models\Radius\Nas as RadiusNas;

class RadiusNasService
{
    public static function create(
        array $data
    ) {

        /*
        |--------------------------------------------------------------------------
        | Create Internal NAS
        |--------------------------------------------------------------------------
        */

        $nas = Nas::create([

            'name' => $data['name'],

            'short_name' => $data['short_name'] ?? null,

            'location' => $data['location'] ?? null,

            'ip_address' => $data['ip_address'],

            'vpn_ip' => $data['vpn_ip'] ?? null,

            'radius_secret' => $data['radius_secret'],

            'snmp_community' => $data['snmp_community'] ?? null,

            'router_model' => $data['router_model'] ?? null,

            'router_os_version' => $data['router_os_version'] ?? null,

            'status' => 'OFFLINE'
        ]);

        /*
        |--------------------------------------------------------------------------
        | Insert to FreeRadius NAS
        |--------------------------------------------------------------------------
        */

        RadiusNas::create([

            'nasname' => $nas->vpn_ip
                ?? $nas->ip_address,

            'shortname' => $nas->short_name
                ?? $nas->name,

            'type' => 'mikrotik',

            'ports' => 0,

            'secret' => $nas->radius_secret,

            'server' => '',

            'community' => $nas->snmp_community,

            'description' => $nas->location
        ]);

        /*
        |--------------------------------------------------------------------------
        | Return
        |--------------------------------------------------------------------------
        */

        return $nas;
    }
}