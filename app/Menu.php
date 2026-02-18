<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Spatie\Activitylog\Traits\LogsActivity;

class Menu extends Model
{
    use LogsActivity;

    protected static $logUnguarded = true;

    protected $guarded = [];

    public function getParentMenuItems($type)
    {

        return $this->where('parent_id', 0)
            ->orderBy('sort', 'ASC')
            ->where('type', $type)
            ->get();
    }

    public function children()
    {
        return $this->hasMany(Menu::class, 'parent_id', 'id')->orderBy('sort', 'ASC');
    }

    function list($type) {

        return DB::select("SELECT
        menus.id,
        IF(menus.title_en IS NULL, 'N/A', menus.title_en) AS 'Title (English)',
        IF(menus.title_ar IS NULL, 'N/A', menus.title_ar) AS 'Title (Arabic)',
        sort,
        IF (parent IS NULL, 'No Parent', parent) AS 'Parent',
        IF(SubMenu IS NULL, 'No Sub Menu', SubMenu) AS 'Sub Menu',
        users.name AS 'Created By',
        menus.parent_id,
        menus.sub_menu_id,
        menus.type
    FROM
        menus
        LEFT JOIN (
            SELECT
                a.id,
                IFNULL(a.title_en, a.title_ar) AS 'Parent' , a.type
            FROM
                menus AS a
                WHERE a.type = :type
        ) a ON a.id = menus.parent_id
        LEFT JOIN (
            SELECT
                s.id,
                IFNULL(s.title_en, s.title_ar) AS 'SubMenu' , s.type
            FROM
                menus AS s
                WHERE s.type = :type2
        ) s ON s.id = menus.sub_menu_id
        INNER JOIN users ON users.id = menus.created_by
        WHERE menus.type = :type3
        ", ['type' => $type, 'type2' => $type, 'type3' => $type]);
    }

    public function isParent(int $id, $type)
    {

        return $this->where('id', $id)->where('parent_id', 0)->where('type', $type)->first();
    }

    public function getChildren(int $id, $type)
    {

        return $this->where('parent_id', $id)
            ->where('sub_menu_id', 0)
            ->where('type', $type)
            ->get();
    }

    public function getChildrenWithOutRow($id, $row, $type)
    {
        return $this->where('parent_id', $id)->where('id', '<>', $row)->where('sub_menu_id', 0)
            ->where('type', $type)
            ->get();
    }

    public function getChildrenItems()
    {

        return $this->hasMany(Menu::class, 'parent_id', 'id')->where('sub_menu_id', 0)->orderBy('sort', 'ASC');
    }

    public function getSubMenuChildren()
    {
        return $this->hasMany(Menu::class, 'sub_menu_id', 'id')->orderBy('sort', 'ASC');
    }

    public function elements($request, $type)
    {

        $query = $this->query()->where('type', $type);

        if ($request->parent_id == 0) {
            // parent element
            $query->where('parent_id', 0);
        }

        if ($request->parent_id != 0 && $request->sub_menu_id == 0) {
            // sub element
            $query->where('parent_id', $request->parent_id)
                ->where('sub_menu_id', 0);
        }

        if ($request->parent_id != 0 && $request->sub_menu_id != 0) {
            // sub menu element
            $query->where('parent_id', $request->parent_id)
                ->where('sub_menu_id', $request->sub_menu_id);
        }

        return $query->pluck('sort');
    }

    public function updateElements($request, $type, $id)
    {

        $query = $this->query()->where('type', $type);

        if ($request->parent_id == 0) {
            // parent element
            $query->where('parent_id', 0)->where('id', '<>', $id);
        }

        if ($request->parent_id != 0 && $request->sub_menu_id == 0) {
            // sub element
            $query->where('parent_id', $request->parent_id)
                ->where('id', '<>', $id)
                ->where('sub_menu_id', 0);
        }

        if ($request->parent_id != 0 && $request->sub_menu_id != 0) {
            // sub menu element
            $query->where('parent_id', $request->parent_id)
                ->where('sub_menu_id', $request->sub_menu_id)
                ->where('id', '<>', $id);
        }

        return $query->pluck('sort');
    }

    public function getElement($request, $type, $sort)
    {

        $query = $this->query()->where('type', $type);

        if ($request->parent_id == 0) {
            // parent element
            $query->where('parent_id', 0)->where('sort', $sort);
        }

        if ($request->parent_id != 0 && $request->sub_menu_id == 0) {
            // sub element
            $query->where('parent_id', $request->parent_id)->where('sort', $sort);
        }

        if ($request->parent_id != 0 && $request->sub_menu_id != 0) {
            // sub menu element
            $query->where('parent_id', $request->parent_id)
                ->where('sub_menu_id', $request->sub_menu_id)->where('sort', $sort);
        }

        return $query->first();
    }

    public static function sort($parent, $type, $sub)
    {

        $query = self::query()->where('type', $type);

        if ($parent == 0) {
            $query->where('parent_id', 0)->orderBy('sort', 'ASC');
        }

        if ($parent != 0 && $sub == 0) {
            // sub element
            $query->where('parent_id', $parent)
                ->where('sub_menu_id', 0)
                ->orderBy('sort', 'ASC');
        }

        if ($parent != 0 && $sub != 0) {
            // sub menu element
            $query->where('parent_id', $parent)
                ->where('sub_menu_id', $sub)
                ->orderBy('sort', 'ASC');
        }

        return $query->first();
    }

    public function getElements($parent, $type, $sub)
    {
        $query = $this->query()->where('type', $type);

        if ($parent == 0) {
            $query->where('parent_id', 0)->orderBy('sort', 'ASC');
        }

        if ($parent != 0 && $sub == 0) {
            // sub element
            $query->where('parent_id', $parent)
                ->where('sub_menu_id', 0)
                ->orderBy('sort', 'ASC');
        }

        if ($parent != 0 && $sub != 0) {
            // sub menu element
            $query->where('parent_id', $parent)
                ->where('sub_menu_id', $sub)
                ->orderBy('sort', 'ASC');
        }

        return $query->get();
    }

}
