<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Sanctum\HasApiTokens;

class Customer extends Authenticatable
{
    use HasApiTokens;

    protected $fillable = [
        'account_id',
        'customer_code',
        'full_name',
        'email',
        'phone',
        'address',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    public function account()
    {
        return $this->belongsTo(
            Account::class
        );
    }

    public function services()
    {
        return $this->hasMany(
            CustomerService::class
        );
    }
}