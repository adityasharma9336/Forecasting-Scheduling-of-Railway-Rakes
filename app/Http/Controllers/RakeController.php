<?php

namespace App\Http\Controllers;

use App\Models\Rake;
use App\Models\Station;
use Illuminate\Http\Request;

class RakeController extends Controller
{
    public function index()
    {
        $rakes = Rake::with('currentStation')->paginate(10);
        $stations = Station::all();
        return view('rakes.index', compact('rakes', 'stations'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'rake_number' => 'required|string|unique:rakes',
            'wagon_count' => 'required|integer|min:1',
            'maintenance_status' => 'required|in:good,needed,under_maintenance',
            'current_location_id' => 'nullable|exists:stations,id',
            'is_available' => 'required|boolean',
        ]);

        Rake::create($request->all());

        return redirect()->back()->with('success', 'Rake created successfully.');
    }

    public function update(Request $request, Rake $rake)
    {
        $request->validate([
            'rake_number' => 'required|string|unique:rakes,rake_number,'.$rake->id,
            'wagon_count' => 'required|integer|min:1',
            'maintenance_status' => 'required|in:good,needed,under_maintenance',
            'current_location_id' => 'nullable|exists:stations,id',
            'is_available' => 'required|boolean',
        ]);

        $rake->update($request->all());

        return redirect()->back()->with('success', 'Rake updated successfully.');
    }

    public function destroy(Rake $rake)
    {
        $rake->delete();
        return redirect()->back()->with('success', 'Rake deleted successfully.');
    }
}
