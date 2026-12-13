<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class AnimalCareApplication extends Model
{
    protected $guarded = [];

    public function faculty()
    {
        return $this->belongsTo(Faculty::class, 'faculty_id');
    }

    public function department()
    {
        return $this->belongsTo(Department::class, 'department_id');
    }

    public function supervisors()
    {
        return $this->hasMany(AnimalCareApplicationSupervisor::class, 'application_id');
    }

    public function researchDetail()
    {
        return $this->hasOne(AnimalCareApplicationResearchDetail::class, 'application_id');
    }

    public function animalInfo()
    {
        return $this->hasOne(AnimalCareApplicationAnimalInfo::class, 'application_id');
    }

    public function methodology()
    {
        return $this->hasOne(AnimalCareApplicationMethodology::class, 'application_id');
    }

    public function researchRisk()
    {
        return $this->hasOne(AnimalCareApplicationResearchRisk::class, 'application_id');
    }
}
