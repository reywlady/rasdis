<?php

namespace App\Http\Controllers;

use App\Models\Station;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; 

class StationController extends Controller
{
    public function index()
    {
        $stations = Station::all();
        return view('stations.index', compact('stations'));
    }

    public function create()
    {
        $primaryStations = Station::whereNotNull('stname')->get();
        return view('stations.create', compact('primaryStations'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'stname' => 'required|max:12',
            'stalias' => 'required|max:45',
            'stxx' => 'required|numeric',
            'styy' => 'required|numeric',
            'stzz' => 'required|numeric',
            'stcoddane' => 'required|max:5',
            'stcodpostal' => 'required|max:5',
        ]);

        $data = $request->all();
        $data['stidusr'] = Auth::id();

        // Buscar estación primaria si se proporcionó stname_pri
        if (!empty($request->stname_pri)) {
            $primaryStation = Station::where('stname', $request->stname_pri)->first();
            if ($primaryStation) {
                $data['stidstation_pri'] = $primaryStation->id;
            } else {
                return back()->withErrors(['stname_pri' => 'Estación primaria inválida.']);
            }
        }

        Station::create($data);

        return redirect()->route('stations.index')->with('success', 'Estación creada exitosamente.');
    }

    public function edit(Station $station)
    {
        $primaryStations = Station::whereNotNull('stname')->get();
        return view('stations.edit', compact('station', 'primaryStations'));
    }

    public function update(Request $request, Station $station)
    {
        $request->validate([
            'stname' => 'required|max:12',
            'stalias' => 'required|max:45',
            'stxx' => 'required|numeric',
            'styy' => 'required|numeric',
            'stzz' => 'required|numeric',
            'stcoddane' => 'required|max:5',
            'stcodpostal' => 'required|max:5',
        ]);

        $data = $request->all();

        if (!empty($request->stname_pri)) {
            $primaryStation = Station::where('stname', $request->stname_pri)->first();
            if ($primaryStation) {
                $data['stidstation_pri'] = $primaryStation->id;
            } else {
                return back()->withErrors(['stname_pri' => 'Estación primaria inválida.']);
            }
        }

        $station->update($data);

        return redirect()->route('stations.index')->with('success', 'Estación actualizada exitosamente.');
    }

    public function destroy(Station $station)
    {
        $station->delete();
        return redirect()->route('stations.index')->with('success', 'Estación eliminada exitosamente.');
    }
}