<?php

namespace App\Models\Radius;

use Illuminate\Database\Eloquent\Model;

class Radacct extends Model
{
    protected $connection =
        'radius';

    protected $table =
        'radacct';

    protected $primaryKey =
        'radacctid';

    public $timestamps = false;
}