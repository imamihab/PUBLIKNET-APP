<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SubscriptionPlan extends Model
{
    protected $fillable = [
        'name',
        'code',
        'description',
        'price',
        'billing_cycle',
        'duration_months',
        'max_customers',
        'max_users',
        'features',
        'status',
        'is_featured',
        'is_public',
        'sort_order',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'features' => 'array',
        'is_featured' => 'boolean',
        'is_public' => 'boolean',
    ];

    /**
     * Plan aktif yang boleh ditampilkan dan dipilih publik.
     */
    public function scopePubliclyAvailable(
        Builder $query
    ): Builder {
        return $query
            ->where('status', 'ACTIVE')
            ->where('is_public', true)
            ->orderBy('sort_order')
            ->orderBy('price');
    }

    public function subscriptions(): HasMany
    {
        return $this->hasMany(
            TenantSubscription::class
        );
    }
}