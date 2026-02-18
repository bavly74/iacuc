<?php

namespace Modules\Basicdata\Http\Controllers;

use App\announcement;
use App\centerAndUnit;
use App\Event;
use App\Gallery;
use App\News;
use App\Page;
use App\service;
use App\Slider;
use App\User;
use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;

class BasicdataController extends Controller
{
    /**
     * Display a listing of the resource.
     * @return Renderable
     */
    public function index()
    {
        $type = 1;
        return view('basicdata::index', [
            'sliders' => Slider::count(),
            'news' => News::count(),
            'events' => Event::count(),
            'announcements' => announcement::count(),
            'pages' => Page::where('type', $type)->count(),
            'users' => User::count(),
            'services' => service::where('type', $type)->count(),
            'centers' => centerAndUnit::count(),
            'gallery' => Gallery::count(),
        ]);
    }

    public function login()
    {
        return view('basicdata::login');
    }

    public function checkUser(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt(['email' => $request->email, 'password' => $request->password])) {

            return redirect()->route('dashboard');

        } else {
            return back()->with('error', 'Invalid Email/Password');
        }
    }

    public function logout()
    {
        Auth::logout();

        return redirect()->route('login');
    }
}
