<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use App\Department ;
class Faculty extends Model
{
    public function departments() {
        return $this->hasMany(Department::class ,'faculty_id') ;
    }
}
