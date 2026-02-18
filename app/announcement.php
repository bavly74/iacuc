<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Spatie\Activitylog\Traits\LogsActivity;

class announcement extends Model
{
    use LogsActivity;

    protected $guarded = [];

    protected static $logUnguarded = true;

    function list() {
        return DB::select(
            "SELECT announcements.id , IF(title_en IS NULL , 'N/A' , title_en) AS 'Title (English)' ,
            IF(title_ar IS NULL , 'N/A' , title_ar) AS 'Title (Arabic)',
            IF(users.name IS NULL , 'User Deleted' , users.name) AS 'Created By'
            FROM announcements
            LEFT JOIN (
                SELECT id , name
                FROM users
            )users ON users.id = announcements.created_by
        ");
    }

    public function getHomeAnnouncements()
    {
        return $this->orderBy('created_at', 'DESC')->take(4);
    }

    public function announcements()
    {
        return $this->orderBy('created_at', 'DESC')->get();
    }

    public function getAnnouncementById(int $id)
    {

        return $this->findORFail($id);
    }
}
