<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;

class Page extends Model
{
    use LogsActivity;

    protected $guarded = [];

    protected static $logUnguarded = true;

    function list(int $type) {
        return $this->where('type' , $type)->get();
    }

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by', 'id');
    }

    public function getActivePage(int $id , $type)
    {
        return $this->where('is_published', 1)
        ->where('id', $id)
        ->where('type' , $type)
        ->first();
    }
}
