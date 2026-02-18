<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;

class FooterLink extends Model
{
    use LogsActivity;

    protected static $logUnguarded = true;
    
    protected $guarded = [];

    public function createdBy()
    {

        return $this->belongsTo(User::class, 'created_by', 'id');
    }
}
