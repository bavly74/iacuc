<?php

namespace Modules\Basicdata\Http\Controllers;

use App\langs;
use App\Settings;
use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Config;
use Modules\Basicdata\Http\Requests\SettingsRequest;

class SettingsController extends Controller
{
    private $settings;

    public function __construct(Settings $settings)
    {
        $this->settings = $settings;
    }
    /**
     * Display a listing of the resource.
     * @return Renderable
     */
    public function index()
    {
        return view('basicdata::settings.index', [
            'langs' => Config::get('supported.langs'),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Renderable
     */
    public function store(Request $request)
    {
        $request->validate([
            'languages' => 'required',
        ]);

        langs::query()->get()->each(function ($row) {
            $row->delete();
        });

        foreach ($request->get('languages') as $value) {
            if (!langs::where('lang', $value)->first()) {
                langs::Create([
                    'lang' => $value,
                ]);
            }
        }

        return redirect()->back()->with('success', 'Language(s) Was Set');
    }

    /**
     * Show the form for editing the specified resource.
     * @param int $id
     * @return Renderable
     */
    public function edit()
    {
        return view('basicdata::settings.app' , [
            'row' => Settings::find(1)
        ]);
    }

    /**
     * Update the specified resource in storage.
     * @param Request $request
     * @param int $id
     * @return Renderable
     */
    public function update(SettingsRequest $request, $id)
    {   
        $settings = $this->settings->findOrFail($id);

        if($request->has('image')){
            $image = image_upload($request->file('image') , 'app');
        }else {
            $image = $settings->logo;
        }

        $settings->update([
            'name_en' => $request->name_en,
            'name_ar' => $request->name_ar,
            'theme_color' => $request->theme_color,
            'phone' => $request->phone,
            'email' => $request->email,
            'logo' => $image
        ]);

        return redirect()->back()->with('success' , 'Website Settings Updated');
    }
}
