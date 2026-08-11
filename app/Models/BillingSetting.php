<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BillingSetting extends Model
{
    protected $fillable = [

        'due_date',
        'account_id',
        'minimum_generate_day',
        'suspend_deadline',
        'reminder_invoice_day',
        'auto_suspend',
        'auto_unsuspend',
        'wa_notification',
        'billing_mode'

    ];
}