<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CompanySetting extends Model
{
    protected $fillable = [

        'company_name',
        'account_id',

        'company_address',

        'company_phone',

        'company_email',

        'company_website',

        'company_logo',

        'payment_info',

        'invoice_footer'

    ];
}