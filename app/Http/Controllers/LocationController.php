<?php

namespace App\Http\Controllers;

use App\Models\Station;

class LocationController extends Controller
{
    public function index()
    {
        $stations = Station::all();
        return view('locations.index', compact('stations'));
    }

    public function getStationsData()
    {
        $stations = Station::select('id', 'stname', 'stalias', 'stxx', 'styy', 'stzz')->get();
        return response()->json($stations);
    }
}