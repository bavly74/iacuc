<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class sharedPermissions
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle($request, Closure $next)
    {

        if (request()->type != 'main') {
            unset($request->route()->action['has'][1]);
            if (!Auth::user()->userHasPermissions($request->route()->action['has'])) {
                abort(401);
            } else {
                return $next($request);
            }
        } else {
            if (!Auth::user()->userHasPermissions(array_splice($request->route()->action['has'], 0, 2))) {
                abort(401);
            } else {
                return $next($request);
            }
        }
    }
}
