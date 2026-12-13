<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use App\AnimalCareApplication;
class AnimalCareApplicationMethodology extends Model
{
    protected $guarded = [];

    protected $casts = [
        'species_procedure' => 'array',
    ];

    public function animalCareApplication()
    {
        return $this->belongsTo(AnimalCareApplication::class, 'application_id');
    }
}
