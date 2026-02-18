<?php

namespace Modules\Basicdata\Http\Controllers;

use App\Gallery;
use App\helpers\Modules;
use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Storage;

class GalleryController extends Controller
{

    /**
     * @var \App\Gallery
     */
    protected $gallery;

    public function __construct(Gallery $gallery)
    {
        $this->gallery = $gallery;

    }

    /**
     * Show the form for creating a new resource.
     * @return Renderable
     */
    public function create()
    {
        return view('basicdata::gallery.create', [
            'gallery' => $this->gallery->getGallery(),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return Renderable
     */
    public function store(Request $request)
    {
        $request->validate([
            'images.*' => 'required|image|max:1000',
        ]);

        // previous images

        if ($this->gallery->getGallery()->count() == 0) {

            foreach ($request->file('images') as $image) {

                // change file name
                $this->gallery->create([
                    'image' => image_upload($image, 'gallery'),
                ]);

            }

        } else {

            // get stored images id

            $storedImages = [];

            foreach ($this->gallery->getGalleryIds() as $id) {
                $storedImages[] = $id->id;
            }

            // get preloaded images

            $preloaded = $request->preloaded;

            // compare two arrays to know what has changed

            $diffArray = collect($storedImages)->diff($preloaded);

            // if there was differnece in array then delete images in preoloaded array

            if ($diffArray->count() > 0) {

                foreach ($diffArray as $row) {
                    $rowObject = $this->gallery->find($row);
                    // delete this row
                    Storage::delete('/public' . $rowObject->image);

                    $rowObject->delete();
                }
            }

            // upload new images if exists
            if ($request->has('images')) {
                foreach ($request->file('images') as $image) {
                    $this->gallery->create([
                        "image" => image_upload($image, 'gallery'),
                    ]);
                }
            }

        }

        return redirect()->back()->with('success', 'Gallery Updated');

    }

    public function getImages()
    {
        return response()->json($this->gallery->getGalleryImages());
    }
}
