<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use App\AnimalCareApplication ;
class AnimalCareApplicationSupervisor extends Model
{
    protected $guarded=[] ;
    public function animalCareApplication(){
        return $this->belongsTo(AnimalCareApplication::class,'application_id');
    }
}
