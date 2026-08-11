<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class VpnIpPool extends Model
{
    protected $fillable = [
        'vpn_server_id',
        'name',
        'network_cidr',
        'local_ip',
        'allocation_start',
        'allocation_end',
        'dns_primary',
        'dns_secondary',
        'status',
        'total_addresses',
        'available_addresses',
        'assigned_addresses',
        'description',
    ];

    protected function casts(): array
    {
        return [
            'total_addresses' => 'integer',
            'available_addresses' => 'integer',
            'assigned_addresses' => 'integer',
        ];
    }

    public function vpnServer(): BelongsTo
    {
        return $this->belongsTo(
            VpnServer::class
        );
    }

    public function ipAddresses(): HasMany
    {
        return $this->hasMany(
            VpnIpAddress::class
        );
    }
}