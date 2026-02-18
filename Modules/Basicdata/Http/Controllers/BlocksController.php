<?php

namespace Modules\Basicdata\Http\Controllers;

use App\Block;
use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Basicdata\Http\Requests\blockRequest;

class BlocksController extends Controller
{
    private $blocks;

    /**
     * Display a listing of the resource.
     * @return Renderable
     */
    public function __construct(Block $blocks)
    {
        $this->blocks = $blocks;
    }

    public function index()
    {
        return view('basicdata::blocks.index', [
            'data' => $this->blocks->get(),
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     * @param int $id
     * @return Renderable
     */
    public function edit($id)
    {
        return view('basicdata::blocks.edit', [
            'row' => $this->blocks->findOrFail($id),
        ]);
    }

    /**
     * Update the specified resource in storage.
     * @param Request $request
     * @param int $id
     * @return Renderable
     */
    public function update(blockRequest $request, $id)
    {
        if ($request->has('image')) {
            $image = image_upload($request->file('image'), 'blocks');
        } else {
            $image = $this->blocks->find($id)->image;
        }

        $this->blocks->find($id)->update([
            'title_ar' => $request->title_ar,
            'title_en' => $request->title_en,
            'body_ar' => $request->body_ar,
            'body_en' => $request->body_en,
            'link_en' => $request->link_en,
            'link_ar' => $request->link_ar,
            'image' => $image,
            'published' => $request->published
        ]);

        return redirect()->route('blocks.index')->with('success', 'Block Updated');
    }

}
