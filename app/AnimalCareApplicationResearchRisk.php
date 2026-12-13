<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use App\AnimalCareApplication;
class AnimalCareApplicationResearchRisk extends Model
{
    protected $guarded = [];

    public function animalCareApplication()
    {
        return $this->belongsTo(AnimalCareApplication::class, 'application_id');
    }

    public function chemicals()
    {
        return $this->hasMany(AnimalCareApplicationResearchRiskChemical::class, 'research_risk_id');
    }
}
