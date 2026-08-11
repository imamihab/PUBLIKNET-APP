<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WhatsAppLog extends Model
{
    protected $table =
        'whatsapp_logs';

    protected $fillable = [

        'customer_name',
        'account_id',
        'phone_number',
        'message',
        'status',
        'reference'

    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function account()
    {
        return $this->belongsTo(
            Account::class
        );
    }
}