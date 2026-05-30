<?php

namespace App\Http\Controllers;

use App\Models\Station;
use Illuminate\Http\Request;

class StationController extends Controller
{
    public function index()
    {
        $stations = Station::paginate(10);
        return view('stations.index', compact('stations'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'location' => 'required|string|max:255',
            'capacity' => 'required|integer|min:0',
            'status' => 'required|in:operational,maintenance,closed',
        ]);

        Station::create($request->all());

        return redirect()->back()->with('success', 'Station created successfully.');
    }

    public function update(Request $request, Station $station)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'location' => 'required|string|max:255',
            'capacity' => 'required|integer|min:0',
            'status' => 'required|in:operational,maintenance,closed',
        ]);

        $station->update($request->all());

        return redirect()->back()->with('success', 'Station updated successfully.');
    }

    public function destroy(Station $station)
    {
        $station->delete();
        return redirect()->back()->with('success', 'Station deleted successfully.');
    }
}
