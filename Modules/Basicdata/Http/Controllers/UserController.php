<?php

namespace Modules\Basicdata\Http\Controllers;

use App\permission;
use App\User;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\URL;

class UserController extends Controller
{

    /**
    Consrtuctor
     **/

    /**
     * @var \App\User
     */
    protected $user;

    public function __construct(User $user)
    {
        $this->middleware('auth');

        $this->user = $user;
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {

        $actions = [];
        if (Auth::user()->userHasPermissions(['root', 'users_edit'])) {
            $actions[] = (object) [
                "tag" => 'a',
                "btn" => "btn-info mr-2",
                "url" => URL::to('/dashboard/users/edit'),
                "text" => "Edit",
                "icon" => "fa-edit",
            ];
            $actions[] = (object) [
                "tag" => 'a',
                "btn" => "btn-warning mr-2",
                "url" => URL::to('/dashboard/users/permission'),
                "text" => "Permissions",
            ];
        }
        if (Auth::user()->userHasPermissions(['root', 'users_delete'])) {
            $actions[] = (object) [
                "tag" => 'form',
                "btn" => "btn-danger",
                "url" => URL::to('/dashboard/users/delete'),
                "text" => "Delete",
                "icon" => "fa-trash",
                "alert" => str_replace('_', '', 'Are You Sure You Want To Remove This Record ?'),
            ];
        }

        return view('basicdata::users.index', [
            'data' => $this->user->list(),
            'actions' => $actions,
            'options' => [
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
            ],
        ]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {

        return view('basicdata::users.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {

        $request->validate([
            'name' => 'required',
            'email' => 'required|unique:users|email',
            'password' => 'required|confirmed|min:8',
        ]);

        $this->user->create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'created_by' => Auth::user()->id,
        ]);

        return redirect()->route('users.index')->with('success', 'User Created');

    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {

        return view('basicdata::users.edit', [
            'user' => $this->user->find($id),
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {

        $data = $request->validate([
            'name' => 'required',
            'email' => 'email|required|unique:users,email,' . $id,
            'password' => 'nullable|min:8|confirmed',
        ]);

        if ($request->has('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $this->user->findOrFail($id)->update($data);

        return redirect()->route('users.index')->with('success', 'User Updated');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {

        $user = $this->user->find($id);

        $user->permissions()->detach();

        $user->delete();

        return redirect()->route('users.index')->with('error', 'User Deleted');
    }

    public function permissions($id)
    {
        $user = $this->user->findOrFail($id);
        if ($user->id == 1) {
            abort(404);
        }
        return view('basicdata::users.permission', [
            'user' => $user,
        ]);
    }

    public function storePermissions(Request $request, $id)
    {
        $request->validate([
            'permissions.*' => 'required',
        ]);

        $user = $this->user->find($id);

        $user->permissions()->detach();

        collect($request->permissions)->each(function ($row) use ($user) {
            $user->permissions()->attach(permission::where('name', $row)->first());
        });

        return redirect()->back()->with('success', 'Permissions Updated');

    }

}
