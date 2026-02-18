<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Spatie\Activitylog\Traits\LogsActivity;

class Admission extends Model
{

    use LogsActivity;

    protected $guarded = [];

    protected static $logUnguarded = true;

    public function getTabsCount()
    {
        return $this->get()->count();
    }

    function list() {

        return DB::select(
            "SELECT admissions.id , admissions.name AS 'Tab Name' , IF(users.name IS NULL , 'User Deleted' , users.name) AS 'Created By'
             FROM admissions
             LEFT JOIN (
                SELECT id , name
                FROM users
            ) users ON users.id = created_by
            ");
    }

    public function getTabs()
    {
        return $this->get();
    }
}
