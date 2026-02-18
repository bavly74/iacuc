<?php

namespace Modules\Basicdata\Http\Controllers;

use App\helpers\Modules;
use App\service;
use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Modules\Basicdata\Http\Requests\serviceRequest;
use Modules\Basicdata\Http\Requests\serviceRequestUpdate;

class ServiceController extends Controller
{
    private $service;
    protected $modules;

    public function __construct(service $service, Modules $modules)
    {
        $this->service = $service;

        $this->modules = $modules;
    }
    /**
     * Display a listing of the resource.
     * @return Renderable
     */
    public function index()
    {
        $permissions = $this->modules->getPermissions(
            request()->type,
            ['services_add', 'add_service_std', 'add_service_pstd', 'add_service_ce']);

        $canEdit = $this->modules->getPermissions(request()->type,
            ['services_edit', 'edit_service_std', 'edit_service_pstd', 'edit_service_ce']
        );

        $canDelete = $this->modules->getPermissions(request()->type,
            ['services_delete', 'delete_service_std', 'delete_service_pstd', 'delete_service_ce']);

        return view('basicdata::services.index', [
            'data' => $this->service->list(app('types')->getTypes(request()->type)),
            'permissions' => $permissions,
            'canEdit' => $canEdit,
            'canDelete' => $canDelete,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     * @return Renderable
     */
    public function create()
    {
        return view('basicdata::services.create');
    }

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Renderable
     */
    public function store(serviceRequest $request, Modules $modules)
    {
        $this->service->create([
            'title_en' => $request->title_en,
            'title_ar' => $request->title_ar,
            'link_en' => $request->link_en,
            'link_ar' => $request->link_ar,
            'image' => image_upload($request->file('image'), 'services'),
            'created_by' => Auth::user()->id,
            'type' => $modules->getTypes($request->route()->type),
        ]);

        return redirect()->route('services.index', ['type' => request()->type])->with('success', 'Record Created');
    }

    /**
     * Show the form for editing the specified resource.
     * @param int $id
     * @return Renderable
     */
    public function edit($id)
    {
        return view('basicdata::services.edit', [
            'service' => $this->service->findOrFail($id),
        ]);
    }

    /**
     * Update the specified resource in storage.
     * @param Request $request
     * @param int $id
     * @return Renderable
     */
    public function update(serviceRequestUpdate $request, $id)
    {
        $data = $request->validated();

        $service = $this->service->find($id);

        if ($request->has('image')) {

            Storage::delete('/public' . $service->image);

            //finally move the file to the server
            $data['image'] = image_upload($request->file('image'), 'services');

        }

        $service->update($data);

        return redirect()->back()->with('success', 'Record Updated');
    }

    /**
     * Remove the specified resource from storage.
     * @param int $id
     * @return Renderable
     */
    public function destroy($id)
    {
        $service = $this->service->findOrFail($id);

        $image_path = $service->image;

        //clear database
        $service->delete();

        Storage::delete('/public' . $image_path);

        return redirect()->route('services.index', ['type' => request()->type])->with('success', 'Record Deleted');
    }
}
