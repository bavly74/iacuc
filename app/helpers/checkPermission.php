<?php

namespace App\helpers;

use Illuminate\Support\Facades\Gate;

class checkPermission
{
    /**
     * @param string $permission
     *
     * Check If The User Has The Given Permission
     */
    public static function checkUserPermission(string $permission)
    {
        if (!Gate::allows($permission)) {
            abort(401);
        }
    }
}
