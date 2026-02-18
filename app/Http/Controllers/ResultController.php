<?php

namespace App\Http\Controllers;

use App\Imports\Result;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Maatwebsite\Excel\Facades\Excel;

class ResultController extends Controller
{
    public function index()
    {
        return view('resultsSystem.index', [
            'levels' => File::files(\public_path('/excel')),
        ]);
    }

    public function result(Request $request)
    {

        $request->validate([
            'seatNo' => 'required|numeric',
            'level' => 'required',
        ]);

        $import = new Result;

        Excel::import($import, public_path("/excel/{$request->level}.xlsx"));
        $data = $import->getResults($request->seatNo);
        return view('resultsSystem.result', [
            'result' => (object) $data,
            'seatNo' => $request->seatNo,
            'level' => $request->level,
            'notFound' => $data,
        ]);
    }
}
