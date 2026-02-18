<?php

namespace App;

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;

class service extends Model
{
    use LogsActivity;

    protected static $logUnguarded = true;
    
    protected $guarded = [];

    function list($type) {
        return DB::select(
            "SELECT services.id , IF(title_en IS NULL , 'N/A' , title_en) AS 'English Title',
            IF(title_ar IS NULL , 'N/A' , title_ar) AS 'Arabic Title',
            IF(users.name IS NULL , 'User Deleted' , users.name) AS 'Created By'
            FROM services
            LEFT JOIN (
                SELECT users.id , name
                FROM users
            ) users ON users.id = services.created_by
            WHERE type = :type
            "
            , ['type' => $type]);
    }

    public function getHomeService($type)
    {
        return $this->where('type', $type)->take(4)->get();
    }

    public function getServices($type)
    {
        return $this->where('type', $type)
            ->orderBy('created_at', 'DESC')
            ->paginate(15);
    }
}
