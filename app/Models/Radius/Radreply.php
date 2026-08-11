<?php

namespace App\Models\Radius;

use Illuminate\Database\Eloquent\Model;

class Radreply extends Model
{
    protected $connection = 'radius';

    protected $table = 'radreply';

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