<?php

namespace Modules\Basicdata\Http\Controllers;

use App\aboutUs;
use Illuminate\Contracts\Support\Renderable;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Storage;
use Modules\Basicdata\Http\Requests\aboutUsRequest;

class AboutUsController extends Controller
{
    /**
     * @var \App\aboutUs
     */
    protected $aboutUs;

    public function __construct(aboutUs $aboutUs)
    {
        $this->aboutUs = $aboutUs;
    }

    /**
     * Show the specified resource.
     * @return Renderable
     */
    public function show()
    {
        $type = app('types')->getTypes(\request()->type);

        return view('basicdata::aboutus.show', [
            'about' => $this->aboutUs->where('type', $type)->first(),
        ]);
    }

    public function update(aboutUsRequest $request)
    {
        $data = $request->validated();

        $type = app('types')->getTypes(\request()->type);

        if ($request->has('image')) {

            $about = $this->aboutUs->where('type', $type)->first();

            $data['image'] = image_upload($request->file('image'), 'about');

            Storage::delete('/public' . $about->image);
        }

        $this->aboutUs->where('type', $type)->first()->update($data);

        return redirect()->route('about-us.show', ['type' => \request()->type])->with('success', 'About Us Updated');

    }

}
