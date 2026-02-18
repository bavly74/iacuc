<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Spatie\Activitylog\Traits\LogsActivity;

class Slider extends Model
{
    use LogsActivity;

    protected $table = 'sliders';

    protected static $logUnguarded = true;

    protected $guarded = [];

    public function getSliders()
    {
        // for dynamic table

        return DB::select(
            "SELECT sliders.id , IF(title_en IS NULL , 'N/A' , title_en) AS 'Title (English)',
            IF(title_ar IS NULL , 'N/A' , title_ar) AS 'Title (Arabic)',
            IF(users.name IS NULL , 'User Deleted' , users.name) AS 'Created By'
            From sliders
            LEFT JOIN (
                SELECT id , name
                FROM users
            ) users ON users.id = sliders.created_by
           ");
    }

    public function getHomeSliders()
    {
        return $this->get();
    }
}
