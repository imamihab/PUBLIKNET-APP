<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CustomerPaymentTransaction extends Model
{
    protected $fillable = [
        'account_id',
        'invoice_id',
        'customer_id',
        'tenant_payment_gateway_id',

        'provider',
        'environment',

        'merchant_reference',
        'provider_reference',

        'payment_method',
        'payment_method_name',

        'status',

        'amount',
        'fee_amount',
        'total_amount',

        'checkout_url',
        'pay_code',
        'qr_string',
        'qr_url',

        'expired_at',
        'paid_at',
        'cancelled_at',

        'request_payload',
        'response_payload',
        'callback_payload',

        'last_message',
    ];

    protected function casts(): array
    {
        return [
            'amount' =>
                'decimal:2',

            'fee_amount' =>
                'decimal:2',

            'total_amount' =>
                'decimal:2',

            'expired_at' =>
                'datetime',

            'paid_at' =>
                'datetime',

            'cancelled_at' =>
                'datetime',

            'request_payload' =>
                'array',

            'response_payload' =>
                'array',

            'callback_payload' =>
                'array',
        ];
    }

    public function account(): BelongsTo
    {
        return $this->belongsTo(
            Account::class
        );
    }

    public function invoice(): BelongsTo
    {
        return $this->belongsTo(
            Invoice::class
        );
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(
            Customer::class
        );
    }

    public function tenantPaymentGateway(): BelongsTo
    {
        return $this->belongsTo(
            TenantPaymentGateway::class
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

    public function scopePending(
        Builder $query
    ): Builder {
        return $query->where(
            'status',
            'PENDING'
        );
    }

    public function isPending(): bool
    {
        return $this->status === 'PENDING';
    }

    public function isPaid(): bool
    {
        return $this->status === 'PAID';
    }
}