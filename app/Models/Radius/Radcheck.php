<?php

namespace App\Models\Radius;

use Illuminate\Database\Eloquent\Model;

class Radcheck extends Model
{
    protected $connection = 'radius';

    protected $table = 'radcheck';

    protected $primaryKey = 'id';

    public $timestamps = false;

    protected $fillable = [
        'account_id',
        'nas_id',
        'username',
        'attribute',
        'op',
        'value',
    ];

    protected $casts = [
        'account_id' => 'integer',
        'nas_id' => 'integer',
    ];
}