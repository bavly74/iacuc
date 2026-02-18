<?php

namespace App\Http\Middleware;

use App\langs;
use Closure;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Str;

class locale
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
        $currentLocale = app()->getLocale();

        $langs = langs::query()->get()->pluck('lang');
        Config::set('supported.langs', $langs);
        if ($langs->contains($currentLocale)) {
            return $next($request);
        } else {
            $domain = $request->root();
            $uri = $request->getRequestUri();
            if ($currentLocale == 'en') {
                if ($request->getBasePath() == "") {
                    return redirect()->to("{$domain}/ar{$uri}");
                } else {
                    $uri = Str::of($uri)->replace(env('APP_FOLDER'), '');
                    return redirect()->to("{$domain}/ar{$uri}");
                }
            } else {
                $path = Str::of($uri)->replaceFirst('/ar', '');
                $finalPath = $path == "" ? "/" : $path;
                return redirect()->to("{$domain}{$finalPath}");
            }
        }

    }
}
