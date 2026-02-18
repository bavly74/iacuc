<?php

namespace Modules\Basicdata\Http\Controllers;

use App\helpers\Modules;
use App\Page;
use App\PageSideMenu;
use File;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Modules\Basicdata\Http\Requests\pageRequest;
use Modules\Basicdata\Http\Requests\pageRequestUpdate;
use Modules\Basicdata\Http\Requests\PageSideMenuRequest;
use Modules\Basicdata\Http\Requests\PageSideMenuRequestUpdate;

class PageController extends Controller
{
    /**
     * Consrtuctor
     **/
    protected $type;
    /**
     * @var \App\Page
     */
    protected $page;

    protected $modules;

    public function __construct(Page $page, Modules $modules)
    {
        $this->page = $page;

        $this->modules = $modules;

        $this->type = (new Modules)->getTypes(\request()->type);
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Contracts\View\View
     */
    public function index(): View
    {
        $permissions = $this->modules->getPermissions(
            request()->type,
            ['page_add', 'add_page_std', 'add_page_pstd', 'add_page_ce']);

        $canEdit = $this->modules->getPermissions(request()->type,
            ['page_edit', 'edit_page_std', 'edit_page_pstd', 'edit_page_ce']
        );

        $canDelete = $this->modules->getPermissions(request()->type,
            ['page_delete', 'delete_page_std', 'delete_page_pstd', 'delete_page_ce']);

        return view('basicdata::pages.index', [
            'data' => $this->page->list($this->type),
            'permissions' => $permissions,
            'canEdit' => $canEdit,
            'canDelete' => $canDelete,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Contracts\View\View
     */
    public function create(): View
    {
        return view('basicdata::pages.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(pageRequest $request): \Illuminate\Http\RedirectResponse
    {
        $data = $request->validated();

        if ($request->has('image')) {

            $data['image'] = image_upload($request->file('image'), 'pages');

        }

        if ($request->has('tags_en')) {
            $data['tags_en'] = tags($request->tags_en);
        }
        if ($request->has('tags_ar')) {
            $data['tags_ar'] = tags($request->tags_ar);
        }

        $data['created_by'] = Auth::user()->id;

        $data['slug_en'] = Str::of($request->title_en)->slug();

        $data['slug_ar'] = slug($request->title_ar);

        $data['type'] = $this->type;

        $data['template'] = 0;

        $this->page->create($data);

        return redirect()->route('pages.index', ['type' => $request->type])->with('success', 'Page Created');

    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response|View
     */
    public function edit($id)
    {
        return view('basicdata::pages.edit', [
            'page' => $this->page->find($id),
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(pageRequestUpdate $request, $id)
    {
        $data = $request->validated();

        $page = $this->page->findOrFail($id);

        if ($request->has('image')) {

            $data['image'] = image_upload($request->file('image'), 'pages');

            if (Str::of($page->image)->substrCount('internal_bg.jpg') === 0) {

                Storage::delete('/public' . $page->image);

            }

        }

        $data['slug_en'] = Str::of($request->title_en)->slug();

        $data['slug_ar'] = slug($request->title_ar);

        if ($request->has('tags_en')) {
            $data['tags_en'] = tags($request->tags_en);
        }
        if ($request->has('tags_ar')) {
            $data['tags_ar'] = tags($request->tags_ar);
        }

        $page->update($data);

        return redirect()->back()->with('success', 'Page Updated');

    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $page = $this->page->findOrFail($id);

        if (Str::of($page->image)->substrCount('internal_bg.jpg') === 0) {
            Storage::delete('/public' . $page->image);
        }

        if ($page->template == 1) {
            PageSideMenu::where('page_id', $id)->delete();
        }

        $page->delete();

        return redirect()->back()->with('error', 'Page Deleted');

    }

    public function sideMenuPage($type)
    {
        return view('basicdata::pages.sidemenu', [
            'type' => $type,
        ]);
    }

    public function sideMenuPageStore(Request $request)
    {

        // save data related to the page table first
        $page = $this->page->create([
            'title_en' => $request->title_en,
            'title_ar' => $request->title_ar,
            'is_published' => (int) $request->published,
            'tags_en' => $request->tags_en,
            'tags_ar' => $request->tags_ar,
            'desc_seo_en' => $request->description_en,
            'desc_seo_ar' => $request->description_ar,
            'template' => 1,
            'image' => '/uploads/default/internal_bg.jpg',
            'created_by' => Auth::user()->id,
            'type' => $this->type,
            'body_en' => 'not set',
            'body_ar' => 'not set',
        ]);

        $counter = 0;
        foreach ($request->items as $key => $row) {
            $counter++;
            PageSideMenu::create([
                'item_ar' => $row['item_ar'] ?? null,
                'item_en' => $row['item_en'] ?? null,
                'content_en' => $row['content_en'] ?? null,
                'content_ar' => $row['content_ar'] ?? null,
                'order_id' => $counter,
                'page_id' => $page->id,
            ]);

        }
        return response()->json([
            'msg' => 'success',
        ]);
    }

    public function sideMenuPageView($id, $type)
    {
        return view('basicdata::pages.viewSideMenu', [
            'data' => PageSideMenu::getPageSideMenu($id),
        ]);
    }

    public function sideMenuPageEdit($id, $type)
    {
        $item = PageSideMenu::findOrfail($id);
        return view('basicdata::pages.editSideMenu', [
            'item' => $item,
            'pageSideMenu' => PageSideMenu::where('page_id', $item->page_id)->get(),
        ]);
    }

    public function sideMenuPageUpdate($id, PageSideMenuRequestUpdate $request)
    {
        $item = PageSideMenu::findOrfail($id);

        PageSideMenu::find($id)->update([
            'item_ar' => $request->item_ar ?? null,
            'item_en' => $request->item_en ?? null,
            'content_ar' => $request->content_ar ?? null,
            'content_en' => $request->content_en ?? null,
        ]);

        foreach ($request->order_id as $key => $row) {
            PageSideMenu::find($key)->update([
                'order_id' => $row,
            ]);
        }

        return redirect()->back()->with('success', 'side menu item was updated !!');
    }

    public function sideMenuPageTab($id, $type)
    {
        return view('basicdata::pages.addSideMenu', [
            'sideMenu' => PageSideMenu::where('page_id', $id)->get(),
        ]);
    }

    public function sideMenuPageTabStore(PageSideMenuRequest $request, $id, $type)
    {

        if (pageSideMenu::where('page_id', $id)->pluck('order_id')->contains($request->get('new_order'))) {
            return redirect()->back()->with(['error' => 'Order Item Has Already Been Taken',
                'content_en' => $request->content_en,
                'content_ar' => $request->content_ar]);
        }

        PageSideMenu::create([
            'item_ar' => $request->item_ar ?? null,
            'item_en' => $request->item_en ?? null,
            'content_en' => $request->content_en ?? null,
            'content_ar' => $request->content_ar ?? null,
            'order_id' => $request->new_order,
            'page_id' => $id,
        ]);

        foreach ($request->order_id as $key => $value) {
            PageSideMenu::find($key)->update([
                'order_id' => $value,
            ]);

            return redirect()->route('pages.index', ['type' => request()->type])->with('success', 'Tab Created');
        }
    }

    public function sideMenuPageDelete($id)
    {
        $item = PageSideMenu::find($id);
        $page_id = $item->page_id;

        if (PageSideMenu::getPageSideMenu($page_id)->count() == 1) {
            return redirect()->back()->with('error', 'Side Menu Must Have At Least One Tab');
        }
        if ($item) {
            $item->delete();

            $totalCount = PageSideMenu::getPageSideMenu($page_id)->count();

            if ($totalCount == 1) {
                PageSideMenu::getPageSideMenu($page_id)->first()->update([
                    'order_id' => 1,
                ]);
            }

            return redirect()->back()->with('success', 'Tab Deleted');
        } else {
            abort(404);
        }

    }

}
