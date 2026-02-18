<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Arr;

class permissions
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
        if (Arr::exists($request->route()->action, 'has')) {
            $hasAction = $request->route()->action['has'];
        } else {
            $hasAction = [];
        }

        if ($request->user()->userHasPermissions($hasAction)) {
            return $next($request);
        } else {
            abort(401);
        }
    }
}
