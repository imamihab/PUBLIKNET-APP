<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Str;

class SubscriptionInvoice extends Model
{
    protected $fillable = [
        'account_id',
        'tenant_subscription_id',
        'invoice_number',
        'payment_token',
        'period_start',
        'period_end',
        'subtotal',
        'discount',
        'tax',
        'amount',
        'due_date',
        'status',
        'paid_at',
        'payment_method',
        'gateway_name',
        'payment_reference',
        'payment_url',
        'payment_url_expires_at',
        'gateway_response',
        'notes',
    ];

    protected $casts = [
        'period_start' => 'date',
        'period_end' => 'date',
        'due_date' => 'date',

        'paid_at' => 'datetime',
        'payment_url_expires_at' => 'datetime',

        'gateway_response' => 'array',

        'subtotal' => 'decimal:2',
        'discount' => 'decimal:2',
        'tax' => 'decimal:2',
        'amount' => 'decimal:2',
    ];

    protected static function booted(): void
    {
        static::creating(
            function (
                SubscriptionInvoice $invoice
            ): void {
                if (!$invoice->payment_token) {
                    do {
                        $token =
                            Str::random(20);
                    } while (
                        SubscriptionInvoice::query()
                            ->where(
                                'payment_token',
                                $token
                            )
                            ->exists()
                    );

                    $invoice->payment_token =
                        $token;
                }
            }
        );
    }

    public function account(): BelongsTo
    {
        return $this->belongsTo(
            Account::class
        );
    }

    public function subscription(): BelongsTo
    {
        return $this->belongsTo(
            TenantSubscription::class,
            'tenant_subscription_id'
        );
    }

    public function paymentTransactions(): HasMany
    {
        return $this->hasMany(
            PaymentTransaction::class,
            'subscription_invoice_id'
        );
    }

    public function latestPaymentTransaction(): HasOne
    {
        return $this->hasOne(
            PaymentTransaction::class,
            'subscription_invoice_id'
        )->latestOfMany();
    }

    public function pendingPaymentTransactions(): HasMany
    {
        return $this->paymentTransactions()
            ->where(
                'status',
                'PENDING'
            );
    }

    public function paidPaymentTransaction(): HasOne
    {
        return $this->hasOne(
            PaymentTransaction::class,
            'subscription_invoice_id'
        )
            ->where(
                'status',
                'PAID'
            )
            ->latestOfMany();
    }

    public function isPaid(): bool
    {
        return $this->status === 'PAID';
    }

    public function isUnpaid(): bool
    {
        return $this->status === 'UNPAID';
    }

    public function canBePaid(): bool
    {
        return in_array(
            $this->status,
            [
                'UNPAID',
                'PENDING',
                'OVERDUE',
                'FAILED',
            ],
            true
        );
    }
}