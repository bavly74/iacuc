<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Spatie\Activitylog\Traits\LogsActivity;

class Gallery extends Model
{
    use LogsActivity;

    protected static $logUnguarded = true;

    protected $guarded = [];

    protected $table = 'gallery';

    public function getGallery()
    {
        return $this->get();
    }

    public function getGalleryIds()
    {
        return $this->select('id')->get();
    }

    public function getGalleryImages()
    {
        return $this->select('id', DB::raw('image AS src'))
            ->get();
    }
}
