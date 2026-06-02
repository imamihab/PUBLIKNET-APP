<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Nas extends Model
{
    protected $table = 'nas';

    protected $fillable = [

        'name',
        'short_name',
        'location',

        'ip_address',
        'vpn_ip',
        'radius_secret',

        'snmp_community',
        'snmp_port',

        'router_model',
        'router_os_version',

        'status'
    ];

    public function customerServices()
    {
        return $this->hasMany(
            CustomerService::class
        );
    }

    public function vpnAccounts()
    {
     return $this->hasMany(
        VpnAccount::class
     );
    }
}