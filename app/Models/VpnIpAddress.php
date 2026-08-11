<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VpnIpAddress extends Model
{
    protected $fillable = [
        'vpn_server_id',
        'vpn_ip_pool_id',
        'ip_address',
        'status',
        'vpn_connection_id',
        'reserved_at',
        'assigned_at',
        'released_at',
    ];

    protected function casts(): array
    {
        return [
            'reserved_at' => 'datetime',
            'assigned_at' => 'datetime',
            'released_at' => 'datetime',
        ];
    }

    public function vpnServer(): BelongsTo
    {
        return $this->belongsTo(
            VpnServer::class
        );
    }

    public function vpnIpPool(): BelongsTo
    {
        return $this->belongsTo(
            VpnIpPool::class
        );
    }

    public function vpnConnection(): BelongsTo
    {
        return $this->belongsTo(
            VpnConnection::class
        );
    }
}