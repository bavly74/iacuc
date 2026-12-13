<?php

namespace App\Providers;

use App\FooterLink;
use App\Gallery;
use App\helpers\Modules;
use App\langs;
use App\Menu;
use App\Settings;
use App\SocialMediaLink;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        $this->app->singleton('footer', function () {
            return (object) [
                'siteMap' => FooterLink::take(6)->where('category', 1)->get(),
                'importantLinks' => FooterLink::take(6)->where('category', 2)->get(),
            ];
        });

        $this->app->bind('types', function () {
            return new Modules();
        });

        $this->app->bind('social', function () {
            return SocialMediaLink::get();
        });

        $this->app->bind('settings' , function(){
            return Settings::find(1);
        });
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        Blade::if('hasLocale', function (string $lang) {
            return langs::get()->pluck('lang')->contains($lang);
        });

        Blade::if('checkfor', function (array $expression) {
            $serializedPermissions = [];
            foreach ($expression as $row) {
                $permission = Str::of($row)->replace("'", "");
                $serializedPermissions[] = $permission;
            }
            return Auth::user()->userHasPermissions($serializedPermissions);
        });

        View::composer(['includes.header'], function ($view) {
            $view->with('menu', Menu::with(['getChildrenItems', 'getSubMenuChildren'])
                    ->where('parent_id', 0)
                    ->where('type', 1)
                    ->orderBy('sort', 'ASC')->get());
        });

        View::composer(['includes.stdheader'], function ($view) {
            $view->with('menu', Menu::with(['getChildrenItems', 'getSubMenuChildren'])
                    ->where('parent_id', 0)
                    ->where('type', 2)
                    ->orderBy('sort', 'ASC')->get());
        });

        View::composer(['includes.pstdheader'], function ($view) {
            $view->with('menu', Menu::with(['getChildrenItems', 'getSubMenuChildren'])
                    ->where('parent_id', 0)
                    ->where('type', 3)
                    ->orderBy('sort', 'ASC')->get());
        });

        View::composer(['includes.ceheader'], function ($view) {
            $view->with('menu', Menu::with(['getChildrenItems', 'getSubMenuChildren'])
                    ->where('parent_id', 0)
                    ->where('type', 4)
                    ->orderBy('sort', 'ASC')->get());
        });

        View::composer(['home', 'studentsSectors.index', 'postgraduateSectors.index', 'CESectors.index'], function ($view) {
            $view->with('gallery', Gallery::get());
        });

        $forwardedHost = request()->headers->get('X-Forwarded-Host');
        $rawHost = $forwardedHost ? trim(explode(',', $forwardedHost)[0]) : request()->getHost();
        $host = preg_replace('/:\d+$/', '', (string) $rawHost);

        if (!in_array($host, ['iacuc.test', 'localhost', '127.0.0.1'], true) && $this->app->environment('production')) {
            $rootHost = in_array($host, ['asu.edu.eg', 'www.asu.edu.eg'], true) ? $host : 'www.asu.edu.eg';
            \Illuminate\Support\Facades\URL::forceScheme('https');
            \Illuminate\Support\Facades\URL::forceRootUrl('https://' . $rootHost . '/IACUC');
        }
    }
	

}
