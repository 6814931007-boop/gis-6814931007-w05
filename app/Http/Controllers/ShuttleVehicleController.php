<?php

namespace App\Http\Controllers;

use App\Models\ShuttleVehicle;
use Illuminate\Http\Request;

class ShuttleVehicleController extends Controller
{
    public function index()
    {
        $shuttle_vehicles = ShuttleVehicle::all();
        return view('shuttle_vehicle.index', compact('shuttle_vehicles'));
    }
}
