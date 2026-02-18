<?php

namespace Modules\Basicdata\Http\Controllers;

use App\SocialMediaLink;
use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\Basicdata\Http\Requests\socialMediaLinksRequest;

class SocialMediaLinksController extends Controller
{

    private $social;

    private $platforms = [
        1 => 'Facebook',
        2 => 'Instagram',
        3 => 'Youtube',
        4 => 'Twitter',
        5 => 'Linkedin',
        6 => 'Telegram',
    ];

    public function __construct(SocialMediaLink $socialMediaLink)
    {
        $this->social = $socialMediaLink;
    }

    /**
     * Display a listing of the resource.
     * @return Renderable
     */
    public function index()
    {
        return view('basicdata::socialMedia.index', [
            'data' => $this->social->get(),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     * @return Renderable
     */
    public function create()
    {
        $platforms = collect($this->platforms)->keys()->diff($this->social->getAvailablePlatforms());

        $platforms = collect($this->platforms)->filter(function ($value, $key) use ($platforms) {

            return in_array($key, $platforms->toArray());

        });

        return view('basicdata::socialMedia.create', [
            'platforms' => $platforms,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Renderable
     */
    public function store(socialMediaLinksRequest $request)
    {
        $this->social->create($request->validated());

        return redirect()->route('social.index')->with('success', 'Link Was Added');
    }

    /**
     * Show the form for editing the specified resource.
     * @param int $id
     * @return Renderable
     */
    public function edit($id)
    {
        $platforms = collect($this->platforms)->toArray();

        return view('basicdata::socialMedia.edit', [
            'platforms' => $platforms,
            'link' => $this->social->findOrFail($id),
        ]);
    }

    public function update(socialMediaLinksRequest $request, $id)
    {
        $this->social->find($id)->update($request->validated());

        return redirect()->route('social.index')->with('success', 'Link Was Updated');
    }

    /**
     * Remove the specified resource from storage.
     * @param int $id
     * @return Renderable
     */
    public function destroy($id)
    {
        $this->social->find($id)->delete();

        return redirect()->route('social.index')->with('error', 'Link Was Deleted');
    }
}
