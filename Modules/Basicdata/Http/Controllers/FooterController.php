<?php

namespace Modules\Basicdata\Http\Controllers;

use App\FooterLink;
use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Modules\Basicdata\Http\Requests\footerRequest;
use Modules\Basicdata\Http\Requests\footerRequestUpdate;

class FooterController extends Controller
{
    protected $footer;

    public function __construct(FooterLink $footer)
    {
        $this->footer = $footer;
    }

    /**
     * Display a listing of the resource.
     * @return Renderable
     */
    public function index()
    {
        return view('basicdata::footer.index', [
            'data' => $this->footer->get(),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     * @return Renderable
     */
    public function create()
    {
        return view('basicdata::footer.create');
    }

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Renderable
     */
    public function store(footerRequest $request)
    {
        if ($this->footer->where('category', $request->category)->count() < 6) {

            $this->footer->create(
                collect($request->validated())
                    ->merge(['created_by' => Auth::user()->id])
                    ->toArray()
            );

            return \redirect()->route('footer.index')->with('success', 'Link Was Created');

        } else {
            return \redirect()->back()->with('error', 'Max Links Limit In Each Category Is 6');
        }
    }

    /**
     * Show the form for editing the specified resource.
     * @param int $id
     * @return Renderable
     */
    public function edit($id)
    {
        return view('basicdata::footer.edit', [
            'row' => $this->footer->find($id),
        ]);
    }

    /**
     * Update the specified resource in storage.
     * @param Request $request
     * @param int $id
     * @return Renderable
     */
    public function update(footerRequestUpdate $request, $id)
    {
        $link = $this->footer->find($id);

        if ($link->category != $request->category) {
            if ($this->footer->where('category', $request->category)->count() < 6) {
                $link->update($request->validated());
            } else {
                return \redirect()->back()->with('error', 'Max Links Limit In Each Category Is 6');
            }
        } else {
            $link->update($request->validated());
        }

        return \redirect()->route('footer.index')->with('success', 'Link Was Updated');

    }

    /**
     * Remove the specified resource from storage.
     * @param int $id
     * @return Renderable
     */
    public function destroy($id)
    {
        $this->footer->find($id)->delete();

        return \redirect()->route('footer.index')->with('error', 'Link Was Deleted');

    }
}
