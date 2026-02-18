<?php

namespace Modules\Basicdata\Http\Controllers;

use App\helpers\Modules;
use App\News;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Modules\Basicdata\Http\Requests\newsRequest;
use Modules\Basicdata\Http\Requests\newsRequestUpdate;

//to use the Query Builder.

class NewsController extends Controller
{
    /**
    Consrtuctor
     **/
    /**
     * @var \App\News
     */
    protected $news;

    public function __construct(News $news)
    {
        $this->news = $news;

    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {

        return view('basicdata::news.index', [
            'data' => $this->news->with('createdBy')
                ->get(),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('basicdata::news.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(newsRequest $request)
    {

        $data = $request->validated();

        $data['image'] = image_upload($request->file('image'), 'news');

        $data['created_by'] = Auth::user()->id;

        $data['slug_en'] = Str::of($request->title_en)->slug();

        $data['slug_ar'] = slug($request->title_ar);

        $this->news->create($data);

        return redirect()->route('news.index')->with('success', 'News Created');
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        return view('basicdata::news.edit', [
            'news' => $this->news->find($id),
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(newsRequestUpdate $request, $id)
    {

        $data = $request->validated();

        $news = $this->news->find($id);

        if ($request->has('image')) {
            Storage::delete('/public' . $news->image);

            $data['image'] = image_upload($request->file('image'), 'news');
        }

        $data['slug_en'] = Str::of($request->title_en)->slug();

        $data['slug_ar'] = slug($request->title_ar);

        $news->update($data);

        return redirect()->route('news.index')->with('success', 'News Updated');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $news = $this->news->findOrFail($id);

        Storage::delete('/public' . $news->image);

        $news->delete();

        return redirect()->back()->with('error', 'News Deleted');
    }

}
