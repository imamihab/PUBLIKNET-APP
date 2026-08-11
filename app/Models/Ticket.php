<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class Ticket extends Model
{
    protected $fillable = [

        'ticket_number',
        'account_id',
        'customer_id',
        'service_id',
        'subject',
        'description',
        'category',
        'priority',
        'status',
        'assigned_to',
        'closed_at'

    ];

    public function customer()
    {
        return $this->belongsTo(
            Customer::class
        );
    }

    public function service()
    {
        return $this->belongsTo(
            CustomerService::class,
            'service_id'
        );
    }

    public function replies()
    {
        return $this->hasMany(
            TicketReply::class
        );
    }

    public function assignedUser()
{
    return $this->belongsTo(
        User::class,
        'assigned_to'
    );
    }
}