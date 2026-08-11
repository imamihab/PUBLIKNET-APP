<?php

namespace App\Models\Radius;

use Illuminate\Database\Eloquent\Model;

class Radusergroup extends Model
{
    protected $connection = 'radius';

    protected $table = 'radusergroup';

    protected $primaryKey = 'id';

    public $timestamps = false;

    protected $fillable = [
        'account_id',
        'nas_id',
        'username',
        'groupname',
        'priority',
    ];

    protected $casts = [
        'account_id' => 'integer',
        'nas_id' => 'integer',
        'priority' => 'integer',
    ];
}