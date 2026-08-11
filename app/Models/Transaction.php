<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    protected $fillable = [

        'invoice_id',
        'account_id',
        'customer_id',
        'payment_method',
        'gateway_name',
        'transaction_reference',
        'amount',
        'status',
        'paid_at'

    ];

    public function invoice()
    {
        return $this->belongsTo(
            Invoice::class
        );
    }

    public function customer()
    {
        return $this->belongsTo(
            Customer::class
        );
    }
}