<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Faculty ;
use App\Department ;
class AnimalCareController extends Controller
{
    public function index()
{
    $faculties = Faculty::all();

    $view = request()->routeIs('animal-care-application.v2')
        ? 'animal-care-form.index-v2'
        : 'animal-care-form.index';

    return view($view, [
        'faculties' => $faculties
    ]);
}

    public function getDepartments(Faculty $faculty) {
        dd($faculty) ;
        // $departments = Department::where('faculty_id',$faculty->id)->get() ;

        // return  response()->json( [$departments, 200]);
    }
}
