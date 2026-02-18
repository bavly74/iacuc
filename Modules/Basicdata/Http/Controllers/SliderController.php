<?php

namespace Modules\Basicdata\Http\Controllers;

use App\Slider;
use File;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Str;
use Modules\Basicdata\Http\Requests\sliderRequest;
use Modules\Basicdata\Http\Requests\sliderRequestUpdate;

//to use the Query Builder.

class SliderController extends Controller
{

    /**
     * @var \App\Slider
     */
    protected $slider;

    public function __construct(Slider $slider)
    {
        $this->slider = $slider;
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {

        $actions = [];

        if (Auth::user()->userHasPermissions(['root', 'slider_edit'])) {
            $actions[] = (object) [
                "tag" => 'a',
                "btn" => "btn-info mr-2",
                "url" => URL::to('/dashboard/slider/edit'),
                "text" => "Edit",
                "icon" => "fa-edit",
            ];
        }
        if (Auth::user()->userHasPermissions(['root', 'slider_delete'])) {
            $actions[] = (object) [
                "tag" => 'form',
                "btn" => "btn-danger",
                "url" => URL::to('/dashboard/slider/delete'),
                "text" => "Delete",
                "icon" => "fa-trash",
                "alert" => str_replace('_', '', 'Are You Sure You Want To Remove This Record ?'),
            ];
        }

        return view('basicdata::slider.slider', [
            'data' => $this->slider->getSliders(),
            'actions' => $actions,
            'options' => (object) [
                'columns' => [
                    'thead' => [
                        'align' => 'center',
                        'styles' => [
                            'text-transform' => 'capitalize',
                        ],
                    ],
                    'tbody' => [
                        'align' => 'center',
                        'styles' => [
                            'justify-content' => 'center',
                        ],
                    ],
                ],
                "image" => [
                    "column" => "image",
                    "width" => 100,
                    "height" => 100,
                    "lightbox" => true,
                ],
            ],
        ]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('basicdata::slider.addSlider');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(sliderRequest $request)
    {
        $file = $request->file('image');

        $extension = $file->getClientOriginalExtension();

        $newFileName = Str::random() . ".{$extension}";

        $currentYear = date('Y');

        $currentMonth = date('M');

        //finally move the file to the server
        $file->storeAs("public/uploads/{$currentYear}/{$currentMonth}/sliders", $newFileName);

        $image_url = "/uploads/{$currentYear}/{$currentMonth}/sliders/{$newFileName}";
        // End of file's upload

        $this->slider->create([
            'title_en' => $request->title_en,
            'title_ar' => $request->title_ar,
            'body_en' => $request->body_en,
            'body_ar' => $request->body_ar,
            'image' => $image_url,
            'created_by' => Auth::user()->id,
        ]);

        return redirect()->route('slider.index')->with('success', 'Data has been added successfully');
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $slider = Slider::findOrFail($id);
        return view('basicdata::slider.editSlider', [
            'slider' => $slider,
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(sliderRequestUpdate $request, $id)
    {
        $data = $request->validated();

        $slider = $this->slider->find($id);

        if ($request->has('image')) {

            $file = $request->file('image');

            $extension = $file->getClientOriginalExtension();

            $newFileName = Str::random() . ".{$extension}";

            $currentYear = date('Y');

            $currentMonth = date('M');

            Storage::delete('/public' . $slider->image);

            $file->storeAs("public/uploads/{$currentYear}/{$currentMonth}/sliders", $newFileName);

            $data['image'] = "/uploads/{$currentYear}/{$currentMonth}/sliders/{$newFileName}";
        }

        $slider->update($data);

        return redirect()->route('slider.index')->with('success', 'Data Was Updated');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $slider = $this->slider->findOrFail($id);

        $image_path = $slider->image;

        //clear database
        $slider->delete();

        Storage::delete('/public' . $image_path);

        return redirect()->route('slider.index')->with('success', 'Slider Deleted');
    }

}
