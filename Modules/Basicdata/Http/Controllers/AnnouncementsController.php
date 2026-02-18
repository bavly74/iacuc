<?php

namespace Modules\Basicdata\Http\Controllers;

use App\announcement;
use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Str;
use Modules\Basicdata\Http\Requests\announcementRequest;
use Modules\Basicdata\Http\Requests\announcementRequestUpdate;

class AnnouncementsController extends Controller
{

    /**
     * @var \App\announcement
     */
    protected $announcement;

    public function __construct(announcement $announcement)
    {
        $this->announcement = $announcement;
    }

    /**
     * Display a listing of the resource.
     * @return Renderable
     */
    public function index()
    {
        $actions = [];

        if (Auth::user()->userHasPermissions(['root', 'announcements_edit'])) {
            $actions[] = (object) [
                "tag" => 'a',
                "btn" => "btn-info mr-2",
                "url" => URL::to('/dashboard/announcements/edit'),
                "text" => "Edit",
                "icon" => "fa-edit",
            ];
        }

        if (Auth::user()->userHasPermissions(['root', 'announcements_delete'])) {
            $actions[] = (object) [
                "tag" => 'form',
                "btn" => "btn-danger",
                "url" => URL::to('/dashboard/announcements/delete'),
                "text" => "delete",
                "icon" => "fa-trash",
                "alert" => str_replace('_', '', 'Are You Sure You Want To Remove This Record ?'),
            ];
        }

        return view('basicdata::announcements.index', [
            'data' => $this->announcement->list(),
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
                    "width" => 80,
                    "height" => 80,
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
        return view('basicdata::announcements.create');
    }

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Renderable
     */
    public function store(announcementRequest $request)
    {
        $data = $request->validated();

        $file = $request->file('image');

        $extension = $file->getClientOriginalExtension();

        $newFileName = Str::random() . ".{$extension}";

        $currentYear = date('Y');

        $currentMonth = date('M');

        $file->storeAs("public/uploads/{$currentYear}/{$currentMonth}/announcements", $newFileName);

        $data['image'] = "/uploads/{$currentYear}/{$currentMonth}/announcements/{$newFileName}";

        $data['created_by'] = Auth::user()->id;

        $data['slug_en'] = Str::of($request->title_en)->slug();

        $data['slug_ar'] = slug($request->title_ar);

        $this->announcement->create($data);

        return redirect()->route('announcements.index')->with('success', 'Announcement Created');
    }

    /**
     * Show the form for editing the specified resource.
     * @param int $id
     * @return Renderable
     */
    public function edit($id)
    {
        return view('basicdata::announcements.edit', [
            'announcement' => $this->announcement->find
            ($id),
        ]);
    }

    /**
     * Update the specified resource in storage.
     * @param Request $request
     * @param int $id
     * @return Renderable
     */
    public function update(announcementRequestUpdate $request, $id)
    {
        $data = $request->validated();

        $announcement = $this->announcement->find($id);

        if ($request->has('image')) {

            $file = $request->file('image');

            $extension = $file->getClientOriginalExtension();

            $newFileName = Str::random() . ".{$extension}";

            $currentYear = date('Y');

            $currentMonth = date('M');

            $file->storeAs("public/uploads/{$currentYear}/{$currentMonth}/announcements", $newFileName);

            Storage::delete('/public' . $announcement->image);

            $data['image'] = "/uploads/{$currentYear}/{$currentMonth}/announcements/{$newFileName}";
        }

        $data['slug_en'] = Str::of($request->title_en)->slug();

        $data['slug_ar'] = slug($request->title_ar);

        $announcement->update($data);

        return redirect()->route('announcements.index')->with('success', 'Announcement Updated');
    }

    /**
     * Remove the specified resource from storage.
     * @param int $id
     * @return Renderable
     */
    public function destroy($id)
    {
        $announcement = $this->announcement->findOrFail($id);

        Storage::delete('/public' . $announcement->image);

        $announcement->delete();

        return redirect()->route('announcements.index')->with('error', 'Announcement Deleted');
    }
}
