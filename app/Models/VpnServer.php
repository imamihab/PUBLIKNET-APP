<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class VpnServer extends Model
{
    protected $fillable = [
        'name',
        'code',
        'host',
        'api_port',
        'api_ssl',
        'api_username',
        'api_password',
        'default_protocol',
        'local_address',
        'profile_name',
        'sstp_domain',
        'sstp_port',
        'l2tp_port',
        'status',
        'last_connected_at',
        'last_checked_at',
        'last_error',
    ];

    protected function casts(): array
    {
        return [
            'api_ssl' => 'boolean',
            'api_password' => 'encrypted',
            'api_port' => 'integer',
            'sstp_port' => 'integer',
            'l2tp_port' => 'integer',
            'last_connected_at' => 'datetime',
            'last_checked_at' => 'datetime',
        ];
    }

    public function connections(): HasMany
    {
        return $this->hasMany(
            VpnConnection::class
        );
    }

    public function ipAddresses(): HasMany
    {
        return $this->hasMany(
            VpnIpAddress::class
        );
    }

    public function ipPools(): HasMany
    {
    return $this->hasMany(
        VpnIpPool::class
    );
    }
}