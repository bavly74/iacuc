<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
 */

Route::get('/dashboard', 'BasicdataController@index')->name('dashboard')->middleware('auth');

Route::group(['prefix' => 'dashboard', 'middleware' => ['auth', 'permission']], function () {

    Route::prefix('slider')->group(function () {
        // slider CRUD
        Route::group(['has' => ['root', 'slider_add']], function () {
            Route::get('/create', 'SliderController@create')->name('slider.create');
            Route::post('/store', 'SliderController@store')->name('slider.store');
        });
        Route::group(['has' => ['root', 'slider_view']], function () {
            Route::get('/index', 'SliderController@index')->name('slider.index');
        });
        Route::group(['has' => ['root', 'slider_edit']], function () {
            Route::get('/edit/{id}', 'SliderController@edit')->where('id', '[0-9]+')->name('slider.edit');
            Route::post('/update/{id}', 'SliderController@update')->where('id', '[0-9]+')->name('slider.update');
        });
        Route::group(['has' => ['root', 'slider_delete']], function () {
            Route::post('/delete/{id}', 'SliderController@destroy')->where('id', '[0-9]+')->name('slider.delete');
        });
    });

    Route::prefix('news')->group(function () {
        //News
        Route::group(['has' => ['root', 'news_add']], function () {
            Route::get('/create', 'NewsController@create')->name('news.create');
            Route::post('/store', 'NewsController@store')->name('news.store');
        });
        Route::group(['has' => ['root', 'news_view']], function () {
            Route::get('/index', 'NewsController@index')->name('news.index');
        });
        Route::group(['has' => ['root', 'news_edit']], function () {
            Route::get('/edit/{id}', 'NewsController@edit')->where('id', '[0-9]+')->name('news.edit');
            Route::post('/update/{id}', 'NewsController@update')->where('id', '[0-9]+')->name('news.update');
        });
        Route::group(['has' => ['root', 'news_delete']], function () {
            Route::post('/delete/{id}', 'NewsController@destroy')->where('id', '[0-9]+')->name('news.delete');
        });
    });

    Route::prefix('events')->group(function () {
        //Event CRUD
        Route::group(['has' => ['root', 'events_add']], function () {
            Route::get('/create', 'EventController@create')->name('events.create');
            Route::post('/store', 'EventController@store')->name('events.store');
        });
        Route::group(['has' => ['root', 'events_view']], function () {
            Route::get('/index', 'EventController@index')->name('events.index');
        });
        Route::group(['has' => ['root', 'events_edit']], function () {
            Route::get('/edit/{id}', 'EventController@edit')->where('id', '[0-9]+')->name('events.edit');
            Route::post('/update/{id}', 'EventController@update')->where('id', '[0-9]+')->name('events.update');
        });
        Route::group(['has' => ['root', 'events_delete']], function () {
            Route::post('/delete/{id}', 'EventController@destroy')->where('id', '[0-9]+')->name('events.delete');
        });
    });

    // about-us

    Route::prefix('about-us')->group(function () {
        Route::group(['has' => ['root', 'about_view', 'view_about_std', 'view_about_pstd', 'view_about_ce'], 'middleware' => ['shared']], function () {
            Route::get('/show/{type}', 'AboutUsController@show')->name('about-us.show');
            Route::post('/update/{type}', 'AboutUsController@update')->name('about-us.update');
        });
    });

    //announcements CRUD

    Route::prefix('announcements')->group(function () {
        Route::group(['has' => ['root', 'announcements_add']], function () {
            Route::get('/create', 'AnnouncementsController@create')->name('announcements.create');
            Route::post('/store', 'AnnouncementsController@store')->name('announcements.store');
        });
        Route::group(['has' => ['root', 'announcements_view']], function () {
            Route::get('/index', 'AnnouncementsController@index')->name('announcements.index');
        });
        Route::group(['has' => ['root', 'announcements_edit']], function () {
            Route::get('/edit/{id}', 'AnnouncementsController@edit')->where('id', '[0-9]+')->name('announcements.edit');
            Route::post('/update/{id}', 'AnnouncementsController@update')->where('id', '[0-9]+')->name('announcements.update');
        });
        Route::group(['has' => ['root', 'announcements_delete']], function () {
            Route::post('/delete/{id}', 'AnnouncementsController@destroy')->where('id', '[0-9]+')->name('announcements.delete');
        });
    });

    Route::prefix('gallery')->group(function () {
        Route::group(['has' => ['root', 'gallery_view']], function () {
            Route::get('/create', 'GalleryController@create')->name('gallery.create');
            Route::post('/store', 'GalleryController@store')->name('gallery.store');
            Route::get('/getImages', 'GalleryController@getImages')->name('gallery.getImages');
        });
    });

    Route::prefix('uploads')->group(function () {
        Route::group(['has' => ['root', 'uploads_view']], function () {
            Route::get('/create', 'UploadsController@create')->name('uploads.create');
            Route::post('/store', 'UploadsController@store')->name('uploads.store');
        });
        Route::group(['has' => ['root', 'uploads_add']], function () {
            Route::get('/index', 'UploadsController@index')->name('uploads.index');
        });
        Route::group(['has' => ['root', 'uploads_delete']], function () {
            Route::post('/delete/{id}', 'UploadsController@destroy')->where('id', '[0-9]+')->name('uploads.delete');
        });
    });

    Route::prefix('menu')->group(function () {
        Route::group(['has' => ['root', 'menu_add', 'add_menu_std', 'add_menu_pstd', 'add_menu_ce'], 'middleware' => ['shared']], function () {
            Route::get('/create/{type}', 'MenuController@create')->name('menu.create');
            Route::post('/store/{type}', 'MenuController@store')->name('menu.store');
        });
        Route::group(['has' => ['root', 'menu_view', 'view_menu_std', 'view_menu_pstd', 'view_menu_ce'], 'middleware' => ['shared']], function () {
            Route::get('/index/{type}', 'MenuController@index')->name('menu.index');
            Route::get('/getSubMenuElements/{id}/{type}', 'MenuController@getSubMenuElements')->name('subMenu');
        });
        Route::group(['has' => ['root', 'menu_edit', 'edit_menu_ce', 'edit_menu_std', 'edit_menu_pstd'], 'middleware' => ['shared']], function () {
            Route::get('/edit/{id}/{type}', 'MenuController@edit')->where('id', '[0-9]+')->name('menu.edit');
            Route::post('/update/{id}/{type}', 'MenuController@update')->where('id', '[0-9]+')->name('menu.update');
            Route::get('/sorting/{type}/{parent}/{sub}', 'MenuController@sorting')->name('menu.sorting');
            Route::post('/sortingSave/', 'MenuController@sortingSave')->name('sorting.save');
        });
        Route::group(['has' => ['root', 'menu_delete', 'delete_menu_ce', 'delete_menu_std', 'delete_menu_pstd'], 'middleware' => ['shared']], function () {
            Route::post('/delete/{id}/{type}', 'MenuController@destroy')->where('id', '[0-9]+')->name('menu.delete');
        });
        
    });

    Route::prefix('pages')->group(function () {

        Route::group(['has' => ['root', 'page_add', 'add_page_ce', 'add_page_std', 'add_page_pstd'], 'middleware' => ['shared']], function () {
            Route::get('/create/{type}', 'PageController@create')->name('pages.create');
            Route::post('/store/{type}', 'PageController@store')->name('pages.store');
            Route::get('/sideMenu/create/{type}', 'PageController@sideMenuPage')->name('sidmenuPage');
            Route::get('/sideMenu/tab/create/{id}/{type}', 'PageController@sideMenuPageTab')->name('sidmenuPageTab.create');
            Route::post('/sideMenu/tab/store/{id}/{type}', 'PageController@sideMenuPageTabStore')->name('sidmenuPageTab.store');
            Route::post('/sideMenu/store/{type}', 'PageController@sideMenuPageStore')->name('sidmenuPage.store');
        });

        Route::group(['has' => ['root', 'page_view', 'view_page_ce', 'view_page_std', 'view_page_pstd'], 'middleware' => ['shared']], function () {
            Route::get('/index/{type}', 'PageController@index')->name('pages.index');
            Route::get('/sideMenu/show/{id}/{type}', 'PageController@sideMenuPageView')->name('sidmenuPage.view');
        });
        Route::group(['has' => ['root', 'page_edit', 'edit_page_ce', 'edit_page_std', 'edit_page_pstd'], 'middleware' => ['shared']], function () {
            Route::get('/edit/{id}/{type}', 'PageController@edit')->name('pages.edit');
            Route::post('/update/{id}/{type}', 'PageController@update')->name('pages.update');
            Route::get('/sideMenu/edit/{id}/{type}', 'PageController@sideMenuPageEdit')->name('sidmenuPage.edit');
            Route::post('/sideMenu/update/{id}/{type}', 'PageController@sideMenuPageUpdate')->name('sidmenuPage.update');
        });
        Route::group(['has' => ['root', 'page_delete', 'delete_page_ce', 'delete_page_std', 'delete_page_pstd'], 'middleware' => ['shared']], function () {
            Route::post('/delete/{id}/{type}', 'PageController@destroy')->name('pages.delete');
            Route::post('/sideMenu/delete/{id}/{type}', 'PageController@sideMenuPageDelete')->name('sidmenuPageTab.delete');
        });
    });

    Route::prefix('users')->group(function () {
        Route::group(['has' => ['root', 'users_add']], function () {
            Route::get('/create', 'UserController@create')->name('users.create');
            Route::post('/store', 'UserController@store')->name('users.store');
        });
        Route::group(['has' => ['root', 'users_view']], function () {
            Route::get('/index', 'UserController@index')->name('users.index');
        });
        Route::group(['has' => ['root', 'users_edit']], function () {
            Route::get('/edit/{id}', 'UserController@edit')->name('users.edit');
            Route::post('/update/{id}', 'UserController@update')->name('users.update');
            Route::get('/permission/{id}', 'UserController@permissions');
            Route::post('/permission/store/{id}', 'UserController@storePermissions')->name('permissions.store');
        });
        Route::group(['has' => ['root', 'users_delete']], function () {
            Route::post('/delete/{id}', 'UserController@destroy')->name('users.delete');
        });
    });

    Route::prefix('centers-units')->group(function () {
        Route::group(['has' => ['root', 'centers_add']], function () {
            Route::get('/create', 'CenterAndUnitsController@create')->name('center&units.create');
            Route::post('/store', 'CenterAndUnitsController@store')->name('center&units.store');
        });
        Route::group(['has' => ['root', 'centers_view']], function () {
            Route::get('/index', 'CenterAndUnitsController@index')->name('center&units.index');
        });
        Route::group(['has' => ['root', 'centers_edit']], function () {
            Route::get('/edit/{id}', 'CenterAndUnitsController@edit')->name('center&units.edit');
            Route::post('/update/{id}', 'CenterAndUnitsController@update')->name('center&units.update');
        });
        Route::group(['has' => ['root', 'centers_delete']], function () {
            Route::post('/delete/{id}', 'CenterAndUnitsController@destroy')->name('center&units.delete');
        });
    });

    Route::prefix('services')->group(function () {
        Route::group(['has' => ['root', 'services_add', 'add_service_ce', 'add_service_pstd', 'add_service_std'], 'middleware' => ['shared']], function () {
            Route::get('/create/{type}', 'ServiceController@create')->name('services.create');
            Route::post('/store/{type}', 'ServiceController@store')->name('services.store');
        });
        Route::group(['has' => ['root', 'services_view', 'view_service_ce', 'view_service_pstd', 'view_service_std'], 'middleware' => ['shared']], function () {
            Route::get('/index/{type}', 'ServiceController@index')->name('services.index');
        });
        Route::group(['has' => ['root', 'services_edit', 'edit_service_ce', 'edit_service_std', 'edit_service_pstd'], 'middleware' => ['shared']], function () {
            Route::get('/edit/{id}/{type}', 'ServiceController@edit')->name('services.edit');
            Route::post('/update/{id}/{type}', 'ServiceController@update')->name('services.update');
        });
        Route::group(['has' => ['root', 'services_delete', 'delete_service_ce', 'delete_service_std', 'delete_service_pstd'], 'middleware' => ['shared']], function () {
            Route::post('/delete/{id}/{type}', 'ServiceController@destroy')->name('services.delete');
        });
    });

    Route::prefix('language-settings')->group(function () {
        Route::group(['has' => ['root']], function () {
            Route::post('/store', 'SettingsController@store')->name('settings.store');
            Route::get('/index', 'SettingsController@index')->name('settings.index');
        });
    });

    Route::prefix('website-settings')->group(function () {
        Route::group(['has' => ['root']], function () {
            Route::post('/update/{id}', 'SettingsController@update')->name('website.update');
            Route::get('/edit/1', 'SettingsController@edit')->name('website.index');
        });
    });

    Route::prefix('statistics')->group(function () {
        Route::group(['has' => ['root', 'stats_add']], function () {
            Route::post('/store', 'StatsController@store')->name('stats.store');
            Route::get('/index', 'StatsController@index')->name('stats.index');
        });
    });

    Route::prefix('leaders')->group(function () {
        Route::group(['has' => ['root', 'leaders_view', 'view_leaders_std', 'view_leaders_ce', 'view_leaders_pstd'], 'middleware' => ['shared']], function () {
            Route::get('/index/{type}', 'TestmonialController@index')->name('testmonial.index');
            Route::post('/store/{type}', 'TestmonialController@store')->name('testmonial.store');
        });
    });

    Route::prefix('footer')->group(function () {
        //footer CRUD
        Route::group(['has' => ['root', 'footer_add']], function () {
            Route::get('/create', 'FooterController@create')->name('footer.create');
            Route::post('/store', 'FooterController@store')->name('footer.store');
        });
        Route::group(['has' => ['root', 'footer_view']], function () {
            Route::get('/index', 'FooterController@index')->name('footer.index');
        });
        Route::group(['has' => ['root', 'footer_edit']], function () {
            Route::get('/edit/{id}', 'FooterController@edit')->where('id', '[0-9]+')->name('footer.edit');
            Route::post('/update/{id}', 'FooterController@update')->where('id', '[0-9]+')->name('footer.update');
        });
        Route::group(['has' => ['root', 'footer_delete']], function () {
            Route::post('/delete/{id}', 'FooterController@destroy')->where('id', '[0-9]+')->name('footer.delete');
        });
    });

    Route::prefix('social-media')->group(function () {
        //footer CRUD
        Route::group(['has' => ['root', 'social_add']], function () {
            Route::get('/create', 'SocialMediaLinksController@create')->name('social.create');
            Route::post('/store', 'SocialMediaLinksController@store')->name('social.store');
        });
        Route::group(['has' => ['root', 'social_view']], function () {
            Route::get('/index', 'SocialMediaLinksController@index')->name('social.index');
        });
        Route::group(['has' => ['root', 'social_edit']], function () {
            Route::get('/edit/{id}', 'SocialMediaLinksController@edit')->where('id', '[0-9]+')->name('social.edit');
            Route::post('/update/{id}', 'SocialMediaLinksController@update')->where('id', '[0-9]+')->name('social.update');
        });
        Route::group(['has' => ['root', 'social_delete']], function () {
            Route::post('/delete/{id}', 'SocialMediaLinksController@destroy')->where('id', '[0-9]+')->name('social.delete');
        });
    });

    Route::prefix('blocks')->group(function () {
        //footer CRUD
        Route::group(['has' => ['root', 'blocks_view']], function () {
            Route::get('/index', 'BlocksController@index')->name('blocks.index');
            Route::get('/edit/{id}', 'BlocksController@edit')->where('id', '[0-9]+')->name('blocks.edit');
            Route::post('/update/{id}', 'BlocksController@update')->where('id', '[0-9]+')->name('blocks.update');
        });
    });

    Route::prefix('animal-care')->group(function () {
        Route::group(['has' => ['root', 'animal_care_view']], function () {
            Route::get('/index', 'AnimalCareController@index')->name('animal-care.index');
            Route::get('/show/{id}', 'AnimalCareController@show')->where('id', '[0-9]+')->name('animal-care.show');
            Route::post('/status/{id}', 'AnimalCareController@updateStatus')->where('id', '[0-9]+')->name('animal-care.updateStatus');
        });
    });
});
