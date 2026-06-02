<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class Customer extends Authenticatable
{

    protected $fillable = [

        'customer_code',
        'full_name',
        'email',
        'phone',
        'password'

    ];

    protected $hidden = [

        'password',
        'remember_token'

    ];

    public function services()
    {

        return $this->hasMany(
            \App\Models\CustomerService::class
        );

    }

}