<?php

namespace Modules\Basicdata\Http\Controllers;

use App\Admission;
use App\helpers\checkPermission;
use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\URL;

class AdmissionController extends Controller
{

    protected $admission;

    public function __construct(Admission $admission)
    {
        $this->admission = $admission;
    }

    /**
     * Display a listing of the resource.
     * @return Renderable
     */
    public function index()
    {
        checkPermission::checkUserPermission('tabs_view');

        $actions = [];

        if (Gate::allows('tabs_edit')) {
            $actions[] = (object) [
                "tag" => 'a',
                "btn" => "btn-info mr-2",
                "url" => URL::to('/dashboard/admission-tabs/edit'),
                "text" => "Edit",
                "icon" => "fa-edit",
            ];

        }

        if (Gate::allows('tabs_delete')) {
            $actions[] = (object) [
                "tag" => 'form',
                "btn" => "btn-danger",
                "url" => URL::to('/dashboard/admission-tabs/delete'),
                "text" => "delete",
                "icon" => "fa-trash",
                "alert" => str_replace('_', '', 'Are You Sure You Want To Remove This Record ?'),
            ];
        }

        return view('basicdata::admission.index', [
            'data' => $this->admission->list(),
            'actions' => $actions,
            'options' => [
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
            ],
        ]);
    }

    /**
     * Show the form for creating a new resource.
     * @return Renderable
     */
    public function create()
    {
        checkPermission::checkUserPermission('tabs_add');

        return view('basicdata::admission.create');
    }

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Renderable
     */
    public function store(Request $request)
    {
        checkPermission::checkUserPermission('tabs_add');

        $data = $request->validate([
            'name' => 'required|unique:admissions',
            'body' => 'required',
        ]);

        if ($this->admission->getTabsCount() === 6) {
            return redirect()->back()->with('error', 'Max Number Of Tabs Is 6');
        }

        $data['created_by'] = Auth::user()->id;

        $this->admission->create($data);

        return redirect()->route('admission.index')->with('success', 'Admission Tab Was Created');
    }

    /**
     * Show the form for editing the specified resource.
     * @param int $id
     * @return Renderable
     */
    public function edit($id)
    {
        checkPermission::checkUserPermission('tabs_edit');

        return view('basicdata::admission.edit', [
            'row' => $this->admission->findOrFail($id),
        ]);
    }

    /**
     * Update the specified resource in storage.
     * @param Request $request
     * @param int $id
     * @return Renderable
     */
    public function update(Request $request, $id)
    {
        checkPermission::checkUserPermission('tabs_edit');

        $data = $request->validate([
            'name' => 'required|unique:admissions,id,' . $id,
            'body' => 'required',
        ]);

        $this->admission->findOrFail($id)->update($data);

        return redirect()->route('admission.index')->with('success', 'Admission Tab Updated');
    }

    /**
     * Remove the specified resource from storage.
     * @param int $id
     * @return Renderable
     */
    public function destroy($id)
    {
        checkPermission::checkUserPermission('tabs_delete');

        $this->admission->findOrFail($id)->delete();

        return redirect()->route('admission.index')->with('error', 'Admission Tab Deleted');
    }
}
