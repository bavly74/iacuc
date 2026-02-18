<?php

namespace Modules\Basicdata\Http\Controllers;

use App\centerAndUnit;
use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Str;
use Modules\Basicdata\Http\Requests\centerUnitRequest;
use Modules\Basicdata\Http\Requests\centerUnitRequestUpdate;

class CenterAndUnitsController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Renderable
     */
    public function index()
    {
        $actions = [];
        if (Auth::user()->userHasPermissions(['root', 'centers_edit'])) {
            $actions[] = (object) [
                "tag" => 'a',
                "btn" => "btn-info mr-2",
                "url" => URL::to('/dashboard/centers-units/edit'),
                "text" => "Edit",
                "icon" => "fa-edit",
            ];
        }

        if (Auth::user()->userHasPermissions(['root', 'centers_delete'])) {
            $actions[] = (object) [
                "tag" => 'form',
                "btn" => "btn-danger",
                "url" => URL::to('/dashboard/centers-units/delete'),
                "text" => "Delete",
                "icon" => "fa-trash",
                "alert" => str_replace('_', '', 'Are You Sure You Want To Remove This Record ?'),
            ];
        }
        return view('basicdata::centers&units.index', [
            'data' => (new centerAndUnit())->list(),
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
     * @return Renderable
     */
    public function create()
    {
        return view('basicdata::centers&units.create');
    }

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Renderable
     */
    public function store(centerUnitRequest $request, centerAndUnit $centerAndUnit)
    {

        $file = $request->file('image');

        $extension = $file->getClientOriginalExtension();

        $newFileName = Str::random() . ".{$extension}";

        $currentYear = date('Y');

        $currentMonth = date('M');

        //finally move the file to the server
        $file->storeAs("public/uploads/{$currentYear}/{$currentMonth}/centers", $newFileName);

        $centerAndUnit->create([
            'title_en' => $request->title_en,
            'title_ar' => $request->title_ar,
            'link_en' => $request->link_en,
            'link_ar' => $request->link_ar,
            'image' => "/uploads/{$currentYear}/{$currentMonth}/centers/{$newFileName}",
            'created_by' => Auth::user()->id,
        ]);

        return redirect()->route('center&units.index')->with('success', 'Record Created');
    }

    /**
     * Show the form for editing the specified resource.
     * @param int $id
     * @return Renderable
     */
    public function edit($id)
    {
        return view('basicdata::centers&units.edit', [
            'center' => centerAndUnit::findOrFail($id),
        ]);
    }

    /**
     * Update the specified resource in storage.
     * @param Request $request
     * @param int $id
     * @return Renderable
     */
    public function update(centerUnitRequestUpdate $request, $id)
    {
        $data = $request->validated();

        $centers = centerAndUnit::find($id);

        if ($request->has('image')) {

            $file = $request->file('image');

            $extension = $file->getClientOriginalExtension();

            $newFileName = Str::random() . ".{$extension}";

            $currentYear = date('Y');

            $currentMonth = date('M');

            Storage::delete('/public' . $centers->image);

            //finally move the file to the server
            $file->storeAs("public/uploads/{$currentYear}/{$currentMonth}/centers", $newFileName);

            $data['image'] = "/uploads/{$currentYear}/{$currentMonth}/centers/{$newFileName}";

        }

        $centers->update($data);

        return redirect()->route('center&units.index')->with('success', 'Record Updated');
    }

    /**
     * Remove the specified resource from storage.
     * @param int $id
     * @return Renderable
     */
    public function destroy($id)
    {
        $centers = centerAndUnit::findOrFail($id);

        $image_path = $centers->image;

        //clear database
        $centers->delete();

        Storage::delete('/public' . $image_path);

        return redirect()->route('center&units.index')->with('success', 'Record Deleted');
    }
}
