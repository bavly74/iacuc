<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use App\AnimalCareApplicationResearchRisk;
class AnimalCareApplicationResearchRiskChemical extends Model
{
    protected $guarded=[] ;
    public function animalCareApplicationRisk(){
        return $this->belongsTo(AnimalCareApplicationResearchRisk::class,'research_risk_id');
    }
}
