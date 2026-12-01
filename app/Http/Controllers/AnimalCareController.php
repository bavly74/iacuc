<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Faculty ;
use App\Department ;
class AnimalCareController extends Controller
{
    public function index() {
        $faculties = Faculty::all() ;
        return view('animal-care-form.index',['faculties'=>$faculties]);
    }

    public function getDepartments(Faculty $faculty) {
        dd($faculty) ;
        // $departments = Department::where('faculty_id',$faculty->id)->get() ;

        // return  response()->json( [$departments, 200]);
    }
}
