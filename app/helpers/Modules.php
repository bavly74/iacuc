<?php

namespace App\helpers;

use Illuminate\Support\Facades\Auth;

class Modules
{
    const MAIN = 1;
    const STD = 2;
    const PSTD = 3;
    const CE = 4;

    public function getTypes($type)
    {
        $availableKeys = ['main', 'std', 'pstd', 'ce'];

        if (collect($availableKeys)->contains($type)) {
            return [
                'main' => $this::MAIN,
                'std' => $this::STD,
                'pstd' => $this::PSTD,
                'ce' => $this::CE,
            ][$type];
        } else {
            return abort(404);
        }
    }

    public function checkPermission($type, $permissions, $permission)
    {
        if ($type != 'main') {
            if (!Auth::user()->userHasPermissions($permissions)) {
                abort(401);
            }
        } else {
            if (!Auth::user()->hasPermission($permission)) {
                abort(401);
            }
        }

    }

    public function getPermissions($type, $rules)
    {
        $permissions = ['root'];

        if ($type == 'main') {
            $permissions[] = $rules[0];
        } else if ($type == 'std') {
            $permissions[] = $rules[1];
        } else if ($type == 'pstd') {
            $permissions[] = $rules[2];
        } else if ($type == 'ce') {
            $permissions[] = $rules[3];
        }

        return $permissions;
    }
}
