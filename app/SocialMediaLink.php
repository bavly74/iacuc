<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;

class SocialMediaLink extends Model
{
    use LogsActivity;

    protected static $logUnguarded = true;
    
    protected $guarded = [];

    public function getAvailablePlatforms()
    {
        return $this->pluck('social_platform')->toArray();
    }
}
