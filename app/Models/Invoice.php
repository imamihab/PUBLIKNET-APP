<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Invoice extends Model
{
    protected $fillable = [
        'customer_id',
        'account_id',
        'service_id',
        'invoice_number',
        'period',
        'amount',
        'due_date',
        'paid_at',
        'status',
        'payment_method',
        'gateway_name',
        'coverage_start',
        'coverage_end',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'due_date' => 'date',
            'paid_at' => 'datetime',
            'coverage_start' => 'date',
            'coverage_end' => 'date',
        ];
    }

    public function account(): BelongsTo
    {
        return $this->belongsTo(
            Account::class
        );
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(
            Customer::class
        );
    }

    public function service(): BelongsTo
    {
        return $this->belongsTo(
            CustomerService::class,
            'service_id'
        );
    }

    public function transactions(): HasMany
    {
        return $this->hasMany(
            Transaction::class
        );
    }

    public function paymentTransactions(): HasMany
    {
        return $this->hasMany(
            CustomerPaymentTransaction::class
        );
    }

    public function latestPaymentTransaction(): HasOne
    {
        return $this->hasOne(
            CustomerPaymentTransaction::class
        )->latestOfMany();
    }
}