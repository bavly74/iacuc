<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;

class PageSideMenu extends Model
{
    use LogsActivity;

    protected static $logUnguarded = true;
    
    protected $guarded = [];

    public static function getPageSideMenu(int $id)
    {
        return self::where('page_id', $id)->orderBy('order_id')->get();
    }

    public function getSideMenu(int $id)
    {
        return $this->where('page_id', $id)->get();
    }

    public function getSideMenuTabByOrder(int $order)
    {

        return $this->where('order_id', $order)->first();
    }
}
