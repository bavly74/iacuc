<?php

namespace Modules\Basicdata\Http\Controllers;

use App\testimonial;
use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Modules\Basicdata\Http\Requests\testimonialRequest;

class TestmonialController extends Controller
{
    public $leader;

    public function __construct(testimonial $testmonial)
    {
        $this->leader = $testmonial;
    }
    /**
     * Display a listing of the resource.
     * @return Renderable
     */
    public function index()
    {
        $type = app('types')->getTypes(request()->type);

        return view('basicdata::testmonials.index', [
            'row' => $this->leader->where('type', $type)->first(),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Renderable
     */
    public function store(testimonialRequest $request)
    {

        $data = $request->validated();

        $type = app('types')->getTypes(request()->type);

        $leader = $this->leader->where('type', $type)->first();

        if (!$leader) {

            $data['image'] = image_upload($request->file('image'), 'leaders');

            $data['type'] = $type;

            $data['created_by'] = Auth::user()->id;

            $this->leader->create($data);

        } else {

            if ($request->has('image')) {

                if ($leader) {
                    Storage::delete('/public' . $leader->image);
                }

                $data['image'] = image_upload($request->file('image'), 'leaders');

            }

            $data['type'] = $type;

            $leader->update($data);

        }

        return redirect()->route('testmonial.index', ['type' => request()->type])->with('success', 'Data Was Updated');
    }

}
