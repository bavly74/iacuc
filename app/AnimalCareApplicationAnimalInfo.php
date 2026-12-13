<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use App\AnimalCareApplication;
class AnimalCareApplicationAnimalInfo extends Model
{
    protected $guarded = [];

    protected $casts = [
        'female_reproductive_status' => 'array',
    ];

    public function animalCareApplication()
    {
        return $this->belongsTo(AnimalCareApplication::class, 'application_id');
    }
}
