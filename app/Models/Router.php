<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Router extends Model
{
    protected $table = 'routers';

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
}