<?php

namespace Modules\Basicdata\Http\Controllers;

use App\helpers\Modules;
use App\Menu;
use Illuminate\Contracts\View\Factory;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Modules\Basicdata\Http\Requests\menuRequest;
use Modules\Basicdata\Http\Requests\menuRequestUpdate;

class MenuController extends Controller
{
    /**
     * @var Menu
     *
     */
    protected $menu;

    protected $modules;

    /**
     * Consrtuctor
     * @param Menu $menu
     */
    public function __construct(Menu $menu, Modules $modules)
    {

        $this->menu = $menu;

        $this->modules = $modules;
    }

    /**
     * Display a listing of the resource.
     *
     * @return Factory|View
     */
    public function index()
    {
        $permissions = $this->modules->getPermissions(
            request()->type,
            ['menu_add', 'add_menu_std', 'add_menu_pstd', 'add_menu_ce']);

        $canEdit = $this->modules->getPermissions(request()->type,
            ['menu_edit', 'edit_menu_std', 'edit_menu_pstd', 'edit_menu_ce']
        );

        $canDelete = $this->modules->getPermissions(request()->type,
            ['menu_delete', 'delete_menu_std', 'delete_menu_pstd', 'delete_menu_ce']);

        return view('basicdata::menu.index', [
            'data' => $this->menu->list(app('types')->getTypes(request()->type)),
            'permissions' => $permissions,
            'canEdit' => $canEdit,
            'canDelete' => $canDelete,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return Factory|View
     */
    public function create(Modules $modules)
    {
        $parentMenuItems = $this->menu->getParentMenuItems($modules->getTypes(request()->type));

        return view('basicdata::menu.create', [
            'parentMenuItems' => $parentMenuItems,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(menuRequest $request, Modules $modules)
    {
        if ($this->menu->getChildren($request->parent_id, app('types')->getTypes($request->type))->count() > 7 && $request->sub_menu_id > 0) {

            return redirect()->back()->with('cannot create sub menu');

        } else {

            $requestData = collect($request->validated());

            $newData = [
                'created_by' => Auth::user()->id,
                'sub_menu_id' => $request->sub_menu_id ?? 0,
                'type' => app('types')->getTypes($request->type),
                'sort' => $this->menu->getElements($request->parent_id, app('types')->getTypes($request->type), $request->sub_menu_id)->count() + 1,
            ];

            $this->menu->create($requestData->merge($newData)->toArray());

            return redirect()->route('menu.index', ['type' => $request->type])->with('success', 'Menu Item Created');
        }

    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $menu = $this->menu->findOrFail($id);
        $type = app('types')->getTypes(request()->type);
        return view('basicdata::menu.edit', [
            'menu' => $menu,
            'parentMenuItems' => $this->menu->getParentMenuItems($type),
            'subMenuElements' => $menu->parent_id == 0 ? [] : $this->menu->getChildrenWithOutRow($menu->parent_id, $id, $type),
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(menuRequestUpdate $request, $id)
    {

        $data = $request->validated();

        if ($this->menu->getChildren($request->parent_id, app('types')->getTypes($request->type))->count() > 7 && $request->sub_menu_id > 0) {

            return redirect()->back()->with('cannot Update sub menu');

        } else {

            $data['sub_menu_id'] == $request->sub_menu_id;

            $this->menu->findOrFail($id)->update($data);

            return redirect()->route('menu.index', ['type' => $request->type])->with('success', 'Menu Item Updated !!');
        }

    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $type = app('types')->getTypes(request()->type);

        $menu = $this->menu->isParent($id, $type);

        if ($menu) {

            // get all child elements and delete them

            $menuChildren = $this->menu->where('parent_id', $menu->id)->where('type', $type)->get();

            if ($menuChildren->count() > 0) {

                foreach ($menuChildren as $child) {
                    $child->delete();
                }

            }

            $menu->delete();

        } else {
            // not parent item
            $this->menu->findOrFail($id)->delete();
        }

        return redirect()->back()->with('error', 'Menu Item Deleted');
    }

    public function getSubMenuElements($id, $type)
    {
        $sector = app('types')->getTypes($type);

        if ($id) {

            return response()->json($this->menu->getChildren($id, $sector));

        } else {
            abort(404);
        }
    }

    public function sorting(string $type, int $parent, int $sub)
    {

        return view('basicdata::menu.sorting', [
            'elements' => $this->menu->getElements($parent, app('types')->getTypes($type), $sub),
        ]);
    }

    public function sortingSave(Request $request)
    {

        $request->validate([
            'items' => 'required',
        ]);

        collect($request->items)->each(function ($item, $key) {
            $this->menu->find($item['id'])->update(['sort' => $key + 1]);
        });

        return \response()->json(['msg' => 'success']);
    }

    // public function getSubMenuElementsEdit($id, $type)
    // {
    //     $type = app('types')->getTypes(request()->type);

    //     if ($id) {

    //         return response()->json($this->menu->getChildren($id, $type));

    //     } else {
    //         abort(404);
    //     }
    // }
}
