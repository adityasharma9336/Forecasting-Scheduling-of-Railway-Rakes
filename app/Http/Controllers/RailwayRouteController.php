<?php

namespace App\Http\Controllers;

use App\Models\Route;
use App\Models\Station;
use Illuminate\Http\Request;

class RailwayRouteController extends Controller
{
    public function index()
    {
        $routes = Route::with(['originStation', 'destinationStation'])->paginate(10);
        $stations = Station::all();
        return view('routes.index', compact('routes', 'stations'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'origin_station_id' => 'required|exists:stations,id',
            'destination_station_id' => 'required|exists:stations,id|different:origin_station_id',
            'distance' => 'required|numeric|min:0',
            'estimated_duration' => 'required|string|max:255',
        ]);

        Route::create($request->all());

        return redirect()->back()->with('success', 'Route created successfully.');
    }

    public function update(Request $request, Route $route)
    {
        $request->validate([
            'origin_station_id' => 'required|exists:stations,id',
            'destination_station_id' => 'required|exists:stations,id|different:origin_station_id',
            'distance' => 'required|numeric|min:0',
            'estimated_duration' => 'required|string|max:255',
        ]);

        $route->update($request->all());

        return redirect()->back()->with('success', 'Route updated successfully.');
    }

    public function optimize($routeId)
    {
        $route = Route::findOrFail($routeId);
        
        // Mock optimization logic
        // In a real system, this would check traffic, weather, and distance
        $congestionFactor = rand(1, 100) / 100;
        $optimizedDuration = round($route->distance * 0.8 * (1 + $congestionFactor)); // 20% speed boost + congestion
        
        return response()->json([
            'original_duration' => $route->estimated_duration,
            'optimized_duration' => $optimizedDuration . ' mins',
            'congestion_index' => $congestionFactor * 10,
            'suggestion' => $congestionFactor > 0.7 ? 'Reroute via bypass suggested' : 'Current path optimal',
        ]);
    }

    public function destroy(Route $route)
    {
        $route->delete();
        return redirect()->back()->with('success', 'Route deleted successfully.');
    }
}
