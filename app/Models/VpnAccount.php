<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VpnAccount extends Model
{
    protected $fillable = [

        'nas_id',

        'username',
        'password',

        'vpn_type',
        'server_address',
        'tunnel_ip',

        'status'
    ];

    public function nas()
    {
        return $this->belongsTo(Nas::class);
    }
}