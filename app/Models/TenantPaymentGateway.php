<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TenantPaymentGateway extends Model
{
    protected $fillable = [
        'account_id',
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
            'is_default' =>
                'boolean',

            'api_key' =>
                'encrypted',

            'private_key' =>
                'encrypted',

            'callback_token' =>
                'encrypted',

            'allowed_callback_ips' =>
                'array',

            'config' =>
                'array',

            'last_tested_at' =>
                'datetime',
        ];
    }

    public function account(): BelongsTo
    {
        return $this->belongsTo(
            Account::class
        );
    }

    public function scopeForAccount(
        Builder $query,
        int $accountId
    ): Builder {
        return $query->where(
            'account_id',
            $accountId
        );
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
        return $this->status
            ===
            'ACTIVE';
    }

    public function isSandbox(): bool
    {
        return $this->environment
            ===
            'SANDBOX';
    }

    public function belongsToAccount(
        int $accountId
    ): bool {
        return (int) $this->account_id
            ===
            $accountId;
    }

    public function paymentTransactions(): HasMany
    {
    return $this->hasMany(
        CustomerPaymentTransaction::class
    );
    }
}