<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TenantSubscription extends Model
{
    protected $fillable = [
        'account_id',
        'subscription_plan_id',
        'status',
        'started_at',
        'expires_at',
        'trial_ends_at',
        'cancelled_at',
        'auto_renew',
        'price',
        'max_customers',
        'max_users',
        'notes',
    ];

    protected $casts = [
        'started_at' => 'datetime',
        'expires_at' => 'datetime',
        'trial_ends_at' => 'datetime',
        'cancelled_at' => 'datetime',
        'auto_renew' => 'boolean',
        'price' => 'decimal:2',
    ];

    public function account()
    {
        return $this->belongsTo(
            Account::class
        );
    }

    public function plan()
    {
        return $this->belongsTo(
            SubscriptionPlan::class,
            'subscription_plan_id'
        );
    }

    public function invoices()
    {
        return $this->hasMany(
            SubscriptionInvoice::class
        );
    }

    public function isExpired(): bool
    {
        return $this->expires_at
            && $this->expires_at->isPast();
    }

    public function isActive(): bool
    {
        return in_array(
            $this->status,
            [
                'TRIAL',
                'ACTIVE',
            ],
            true
        )
        && !$this->isExpired();
    }
}