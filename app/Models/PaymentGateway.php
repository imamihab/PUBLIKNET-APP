<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PaymentGateway extends Model
{
    use HasFactory;

    protected $fillable = [
        'provider',
        'name',
        'environment',
        'status',
        'is_default',
        'merchant_code',
        'api_key',
        'private_key',
        'callback_token',
        'callback_url',
        'return_url',
        'allowed_callback_ips',
        'config',
        'last_tested_at',
        'last_test_message',
    ];

    protected function casts(): array
    {
        return [
            'is_default' => 'boolean',

            'api_key' => 'encrypted',
            'private_key' => 'encrypted',
            'callback_token' => 'encrypted',

            'allowed_callback_ips' => 'array',
            'config' => 'array',

            'last_tested_at' => 'datetime',
        ];
    }

    public function scopeActive(
        Builder $query
    ): Builder {
        return $query->where(
            'status',
            'ACTIVE'
        );
    }

    public function scopeDefault(
        Builder $query
    ): Builder {
        return $query->where(
            'is_default',
            true
        );
    }

    public function isActive(): bool
    {
        return $this->status === 'ACTIVE';
    }

    public function isSandbox(): bool
    {
        return $this->environment === 'SANDBOX';
    }
}