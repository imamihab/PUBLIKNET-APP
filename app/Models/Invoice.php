<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
    protected $fillable = [

        'customer_id',
        'service_id',
        'invoice_number',
        'period',
        'amount',
        'due_date',
        'paid_at',
        'status',
        'payment_method',
        'gateway_name',
        'coverage_start',
        'coverage_end',

    ];

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function service()
    {
        return $this->belongsTo(
            CustomerService::class,
            'service_id'
        );
    }

    public function transactions()
 {
    return $this->hasMany(
        Transaction::class
    );
 }

}