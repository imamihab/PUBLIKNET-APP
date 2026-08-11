<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TicketReply extends Model
{
    protected $fillable = [

        'ticket_id',
        'account_id',
        'user_type',
        'user_id',
        'message',
        'attachment'

    ];

    protected $casts = [

        'created_at' => 'datetime',
        'updated_at' => 'datetime',

    ];

    public function ticket()
    {
        return $this->belongsTo(
            Ticket::class
        );
    }

    public function getSenderNameAttribute()
    {
        switch ($this->user_type) {

            case 'CUSTOMER':

                return optional(
                    Customer::find(
                        $this->user_id
                    )
                )->full_name;

            case 'ADMIN':

                return optional(
                    User::find(
                        $this->user_id
                    )
                )->name;

            case 'TECHNICIAN':

                return optional(
                    User::find(
                        $this->user_id
                    )
                )->name;

            default:

                return 'Unknown';

        }
    }
}