<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WhatsAppTemplate extends Model
{
    protected $table =
        'whatsapp_templates';

    protected $fillable = [

        'name',
        'account_id',
        'code',
        'message',
        'is_active'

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