<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class VpnConnection extends Model
{
    protected $fillable = [
        'account_id',
        'nas_id',
        'vpn_server_id',
        'connection_name',
        'username',
        'password',
        'vpn_type',
        'server_address',
        'local_ip',
        'remote_ip',
        'profile_name',
        'provisioning_status',
        'connection_status',
        'chr_reference',
        'provision_error',
        'last_connected_at',
        'last_checked_at',
    ];

    protected function casts(): array
    {
        return [
            'password' => 'encrypted',
            'last_connected_at' => 'datetime',
            'last_checked_at' => 'datetime',
        ];
    }

    public function account(): BelongsTo
    {
        return $this->belongsTo(
            Account::class
        );
    }

    public function nas(): BelongsTo
    {
        return $this->belongsTo(
            Nas::class
        );
    }

    public function vpnServer(): BelongsTo
    {
        return $this->belongsTo(
            VpnServer::class
        );
    }

    public function ipAddress(): HasOne
    {
        return $this->hasOne(
            VpnIpAddress::class
        );
    }
}