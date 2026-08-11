<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Account extends Model
{
    protected $fillable = [
        'name',
        'account_id',
        'code',
        'status',
        'email',
        'phone',
        'address',
        'city',
        'province',
        'postal_code',
    ];

    public function users()
    {
        return $this->hasMany(
            User::class
        );
    }


    public function subscriptions()
{
    return $this->hasMany(
        TenantSubscription::class
    );
}

public function currentSubscription()
{
    return $this->hasOne(
        TenantSubscription::class
    )->latestOfMany();
}

public function subscriptionInvoices()
    {
    return $this->hasMany(
        SubscriptionInvoice::class
    );
    }

    public function vpnConnections()
    {
    return $this->hasMany(
        VpnConnection::class
    );
    }
}
