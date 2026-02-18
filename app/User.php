<?php

namespace App;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\DB;
use Spatie\Activitylog\Traits\LogsActivity;

class User extends Authenticatable
{
    use Notifiable, LogsActivity;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $guarded = [];

    protected static $logUnguarded = true;

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
        'password', 'remember_token', 'email_verified_at', 'role', 'created_at', 'updated_at',
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    function list() {
        return DB::select("
            SELECT users.id , users.name , email,
            IF(u.name IS NULL , 'User Deleted' , u.name) AS 'Created By'
            FROM users
            LEFT JOIN (
                SELECT id , name
                FROM users u
            ) u ON u.id = users.created_by
            WHERE role = 1
        ");
    }

    public function permissions()
    {
        return $this->belongsToMany(permission::class, 'users_permissions', 'user_id', 'permission_id');
    }

    public function getUserPermissions()
    {

        return $this->permissions()->get()->pluck('name');
    }

    public function userHasPermissions(array $array)
    {
        $trueStatus = 0;
        $falseStatus = 0;
        foreach ($array as $row) {
            if ($this->permissions()->where('name', $row)->first()) {
                $trueStatus += 1;
            } else {
                $falseStatus += 1;
            }

        }

        if ($trueStatus > 0) {
            return true;
        } else {
            return false;
        }
    }

    public function hasPermission(string $permission)
    {
        if ($this->permissions()->where('name', $permission)->first()) {
            return true;
        }

        return false;
    }
}
