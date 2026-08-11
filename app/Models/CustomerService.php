<?php

namespace App\Models;

use App\Models\Customer;
use App\Models\Radius\Radacct;
use Illuminate\Database\Eloquent\Model;

class CustomerService extends Model
{
    protected $fillable = [
        'account_id',
        'customer_id',
        'service_package_id',
        'service_type',
        'service_name',
        'username',
        'password',
        'package_name',
        'price',
        'router_name',
        'nas_ip',
        'nas_id',
        'ip_address',
        'mac_address',
        'billing_type',
        'billing_mode',
        'activation_date',
        'expired_date',
        'next_invoice_date',
        'status',
        'nas_mode',
        'vat_percent',
        'discount_amount',
        'billing_period',
        'referral_id',
        'generate_invoice',
        'invoice_status',
    ];

    protected $casts = [
        'activation_date' => 'date',
        'expired_date' => 'date',
        'next_invoice_date' => 'date',
    ];

    public function package()
    {
        return $this->belongsTo(
            ServicePackage::class,
            'service_package_id'
        );
    }

    public function nas()
    {
        return $this->belongsTo(
            \App\Models\Nas::class,
            'nas_id',
            'id'
        );
    }

    public function customer()
    {
        return $this->belongsTo(
            Customer::class
        );
    }

    public function session()
    {
        return $this->hasOne(
            Radacct::class,
            'username',
            'username'
        )
            ->whereNull(
                'acctstoptime'
            )
            ->latestOfMany(
                'acctstarttime'
            );
    }

    public function account()
    {
        return $this->belongsTo(
            Account::class
        );
    }
}