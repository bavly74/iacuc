<?php

namespace Modules\Basicdata\Http\Controllers;

use App\Upload;
use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class UploadsController extends Controller
{

    /**
     * @var \App\Upload
     */
    protected $uploads;

    public function __construct(Upload $uploads)
    {
        $this->uploads = $uploads;
    }

    /**
     * Display a listing of the resource.
     * @return Renderable
     */
    public function index()
    {
        return view('basicdata::uploads.index', [
            'data' => $this->uploads->list(),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     * @return Renderable
     */
    public function create()
    {
        return view('basicdata::uploads.create');
    }

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Renderable
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|unique:uploads',
            'file' => 'required|file|max:5000',
        ]);

        $file = $request->file('file');

        $extension = $file->getClientOriginalExtension();

        $fileName = Str::random() . ".{$extension}";

        $currentYear = date('Y');

        $file->storeAs("public/uploads/mediacenter/{$currentYear}", $fileName);

        $this->uploads->create([
            'title' => $request->title,
            'file' => "/uploads/mediacenter/{$currentYear}/{$fileName}",
            'created_by' => Auth::user()->id,
        ]);

        return redirect()->route('uploads.index')->with('success', 'Upload Created');

    }

    /**
     * Remove the specified resource from storage.
     * @param int $id
     * @return Renderable
     */
    public function destroy($id)
    {
        $record = $this->uploads->find($id);

        Storage::delete('/public' . $record->file);

        $record->delete();

        return redirect()->route('uploads.index')->with('error', 'Upload Deleted');
    }
}
