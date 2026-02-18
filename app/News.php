<?php

namespace App;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;

class News extends Model
{
    use LogsActivity;

    protected $guarded = [];

    protected static $logUnguarded = true;

    // enums

    const published = 1;

    const not_published = 0;

    function list() {
        return $this->get();
    }

    public function getHomeNews()
    {
        return $this
            ->where('is_published', self::published)
            ->orderBy('created_at', 'DESC')
            ->take(4);
    }

    public function getCreatedAtAttribute($value)
    {

        return Carbon::parse($value)->locale(lang())->isoFormat('LL');
    }

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by', 'id');
    }

    public function getLatestNews()
    {
        return $this
            ->where('is_published', self::published)
            ->orderBy('created_at', 'DESC')
            ->take(3);
    }

    public function getNews()
    {
        return $this
            ->where('is_published', self::published)
            ->orderBy('created_at', 'DESC')
            ->paginate(10);
    }

    public function getNewsById(int $id)
    {
        return $this->where('id', $id)->
            where('is_published', self::published)
            ->first();
    }
}
