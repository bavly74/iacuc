<?php

namespace Modules\Basicdata\Http\Controllers;

use App\statistics;
use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class StatsController extends Controller
{
    public $stat;

    public function __construct(statistics $statistics)
    {
        $this->stat = $statistics;
    }
    /**
     * Display a listing of the resource.
     * @return Renderable
     */
    public function index()
    {
        return view('basicdata::stats.index', [
            'stats' => statistics::find(1),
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
            'students_count' => 'nullable|numeric',
            'postgraduate_count' => 'nullable|numeric',
            'international_count' => 'nullable|numeric',
            'employees_count' => 'nullable|numeric',
            'centers_count' => 'nullable|numeric',
            'staff_count' => 'nullable|numeric',
        ]);

        $this->stat->find(1)->update([
            'students_count' => $request->get('students_count'),
            'postgraduate_count' => $request->get('postgraduate_count'),
            'international_count' => $request->get('international_count'),
            'employees_count' => $request->get('employees_count'),
            'centers_count' => $request->get('centers_count'),
            'staff_count' => $request->get('staff_count'),
        ]);

        return redirect()->route('stats.index')->with('success', 'Data has been added successfully');

    }

}
