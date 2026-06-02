<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WhatsAppLog extends Model
{
    protected $table =
        'whatsapp_logs';

    protected $fillable = [

        'customer_name',
        'phone_number',
        'message',
        'status',
        'reference'

    ];
}