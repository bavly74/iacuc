<?php

namespace App;

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;

class centerAndUnit extends Model
{
    use LogsActivity;

    protected static $logUnguarded = true;
    
    protected $guarded = [];

    function list() {
        return DB::select(
            "SELECT center_and_units.id , IF(title_en IS NULL , 'N/A' , title_en) AS 'English Title',
            IF(title_ar IS NULL , 'N/A' , title_ar) AS 'Arabic Title',
            IF(users.name IS NULL , 'User Deleted' , users.name) AS 'Created By'
            FROM center_and_units
            LEFT JOIN (
                SELECT users.id , name
                FROM users
            ) users ON users.id = center_and_units.created_by
            "
        );
    }
}
