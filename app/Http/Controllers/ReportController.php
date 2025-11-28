<?php

namespace App\Http\Controllers;

use App\Models\DataRead;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index()
    {
        return view('reports.index');
    }

    public function generate(Request $request)
    {
        $request->validate([
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
        ]);

        $measurements = DataRead::with('station')
            ->whereBetween('drdatetime', [$request->start_date, $request->end_date])
            ->get();

        return view('reports.index', compact('measurements'));
    }
}