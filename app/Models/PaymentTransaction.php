<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PaymentTransaction extends Model
{
    protected $fillable = [
        'subscription_invoice_id',
        'payment_gateway_id',
        'account_id',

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

    protected $casts = [
        'amount' => 'decimal:2',
        'fee_amount' => 'decimal:2',
        'total_amount' => 'decimal:2',

        'expired_at' => 'datetime',
        'paid_at' => 'datetime',
        'cancelled_at' => 'datetime',

        'request_payload' => 'array',
        'response_payload' => 'array',
        'callback_payload' => 'array',
    ];

    public function subscriptionInvoice(): BelongsTo
    {
        return $this->belongsTo(
            SubscriptionInvoice::class
        );
    }

    public function paymentGateway(): BelongsTo
    {
        return $this->belongsTo(
            PaymentGateway::class
        );
    }

    public function account(): BelongsTo
    {
        return $this->belongsTo(
            Account::class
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

    public function scopePaid(
        Builder $query
    ): Builder {
        return $query->where(
            'status',
            'PAID'
        );
    }

    public function scopeFailed(
        Builder $query
    ): Builder {
        return $query->where(
            'status',
            'FAILED'
        );
    }

    public function scopeExpired(
        Builder $query
    ): Builder {
        return $query->where(
            'status',
            'EXPIRED'
        );
    }

    public function scopeCancelled(
        Builder $query
    ): Builder {
        return $query->where(
            'status',
            'CANCELLED'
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

    public function isFinal(): bool
    {
        return in_array(
            $this->status,
            [
                'PAID',
                'FAILED',
                'EXPIRED',
                'CANCELLED',
            ],
            true
        );
    }
}