<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ServicePackage extends Model
{
    protected $fillable = [

        'package_code',
        'account_id',

        'name',

        'description',

        'price',

        'tax',

        'group_name',

        'mikrotik_profile',

        'upload_rate',

        'download_rate',

        'burst_limit_upload',

        'burst_limit_download',

        'burst_threshold_upload',

        'burst_threshold_download',

        'burst_time_upload',

        'burst_time_download',

        'min_rate_upload',

        'min_rate_download',

        'priority',

        'status'
    ];

    public function customerServices()
    {
        return $this->hasMany(
            CustomerService::class
        );
    }

    public function account()
    {
    return $this->belongsTo(
        Account::class
    );
    }

    public function services()
    {
    return $this->hasMany(
        CustomerService::class,
        'service_package_id'
    );
    }
}