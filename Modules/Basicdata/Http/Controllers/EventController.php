<?php

namespace Modules\Basicdata\Http\Controllers;

use App\Event;
use File;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Modules\Basicdata\Http\Requests\eventRequest;
use Modules\Basicdata\Http\Requests\eventRequestUpdate;

//to use the Query Builder.

class EventController extends Controller
{
    /**
    Consrtuctor
     **/

    /**
     * @var \App\Event
     */
    protected $event;

    public function __construct(Event $event)
    {
        $this->event = $event;
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {

        return view('basicdata::events.index', [
            'data' => $this->event->with('createdBy')->get(),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {

        return view('basicdata::events.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(eventRequest $request)
    {

        $data = $request->validated();

        $file = $request->file('image');
        $extension = $file->getClientOriginalExtension();
        $newfilename = Str::random() . ".{$extension}";
        $currentYear = date('Y');
        $currentMonth = date('M');
        $file->storeAs("public/uploads/{$currentYear}/{$currentMonth}/events", $newfilename);

        $data['image'] = "/uploads/{$currentYear}/{$currentMonth}/events/{$newfilename}";

        $data['created_by'] = Auth::user()->id;

        $data['slug_en'] = Str::of($request->title_en)->slug();

        $data['slug_ar'] = slug($request->title_ar);

        $this->event->create($data);

        return redirect()->route('events.index')->with('success', 'Event Created');
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {

        return view('basicdata::events.edit', [
            'event' => $this->event->find($id),
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(eventRequestUpdate $request, $id)
    {

        $data = $request->validated();

        $event = $this->event->find($id);

        if ($request->has('image')) {

            $file = $request->file('image');

            $extension = $file->getClientOriginalExtension();

            $newfilename = Str::random() . ".{$extension}";

            $currentYear = date('Y');

            $currentMonth = date('M');

            $file->storeAs("public/uploads/{$currentYear}/{$currentMonth}/events", $newfilename);

            $data['image'] = "/uploads/{$currentYear}/{$currentMonth}/events/{$newfilename}";

            Storage::delete('/public' . $event->image);
        }

        $data['slug_en'] = Str::of($request->title_en)->slug();

        $data['slug_ar'] = slug($request->title_ar);

        $event->update($data);

        return redirect()->route('events.index')->with('success', 'Event Updated');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {

        $event = $this->event->findOrFail($id);

        Storage::delete('/public' . $event->image);

        $event->delete();

        return redirect()->route('events.index')->with('error', 'Event Deleted');
    }

}
