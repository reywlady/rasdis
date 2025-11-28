<?php

namespace App\Http\Controllers;

use App\Models\DataRead;
use App\Models\Station;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AlertController extends Controller
{
    public function index()
    {
        // Obtener la estación del usuario actual
        $userStation = Station::where('stidusr', Auth::id())->first();
        return view('alerts.index', compact('userStation'));
    }

    public function storeMeasurement(Request $request)
    {
        $request->validate([
            'intensity' => 'required|numeric',
        ]);

        // Obtener automáticamente la estación del usuario actual
        $userStation = Station::where('stidusr', Auth::id())->first();

        if (!$userStation) {
            return response()->json(['success' => false, 'message' => 'No se encontró estación para el usuario actual']);
        }

        DataRead::create([
            'dridstation' => $userStation->id,
            'drintensity' => $request->intensity,
            'drdistance' => 0,
            'drdatetime' => now(),
        ]);

        return response()->json(['success' => true]);
    }

    // Eliminar el método getStations ya que no es necesario
}