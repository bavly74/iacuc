<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;

class Block extends Model
{
    protected $guarded = [];

    use LogsActivity;

    protected static $logUnguarded = true;
}
