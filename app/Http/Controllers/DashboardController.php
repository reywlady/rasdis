<?php

namespace App\Http\Controllers;

use App\Models\Station;
use App\Models\DataRead;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        return view('dashboard.index');
    }
}