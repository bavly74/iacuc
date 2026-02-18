<?php

namespace Modules\Basicdata\Http\Controllers;

use App\ContactUs;
use App\helpers\checkPermission;
use Illuminate\Contracts\Support\Renderable;
use Illuminate\Routing\Controller;

class ContactUsController extends Controller
{
    private $contactus;

    public function __construct(ContactUs $contactus)
    {
        $this->contactus = $contactus;
    }

    /**
     * Display a listing of the resource.
     * @return Renderable
     */
    public function index()
    {
        checkPermission::checkUserPermission('message_view');

        return view('basicdata::contactus.index', [
            'data' => $this->contactus->latest()->get(),
        ]);
    }

    /**
     * Remove the specified resource from storage.
     * @param int $id
     * @return Renderable
     */
    public function destroy($id)
    {
        checkPermission::checkUserPermission('message_delete');

        $this->contactus->findOrFail($id)->delete();

        return redirect()->route('contact-us.index')->with('error', 'Message Deleted');
    }
}
