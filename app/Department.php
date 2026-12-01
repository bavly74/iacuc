<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use App\Faculty ;

class Department extends Model
{
    public function faculty() {
        return $this->belongsTo(Faculty::class ,'faculty_id') ;
    }
}
