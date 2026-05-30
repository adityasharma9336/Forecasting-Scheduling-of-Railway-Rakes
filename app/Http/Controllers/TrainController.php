<?php

namespace App\Http\Controllers;

use App\Models\Train;
use App\Models\Route;
use Illuminate\Http\Request;

class TrainController extends Controller
{
    public function index()
    {
        $trains = Train::with('route')->paginate(10);
        $routes = Route::with(['originStation', 'destinationStation'])->get();
        return view('trains.index', compact('trains', 'routes'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'train_number' => 'required|string|unique:trains',
            'route_id' => 'nullable|exists:routes,id',
            'driver_name' => 'nullable|string|max:255',
            'capacity' => 'required|integer|min:0',
            'status' => 'required|in:running,delayed,stopped,maintenance',
        ]);

        Train::create($request->all());

        return redirect()->back()->with('success', 'Train created successfully.');
    }

    public function update(Request $request, Train $train)
    {
        $request->validate([
            'train_number' => 'required|string|unique:trains,train_number,'.$train->id,
            'route_id' => 'nullable|exists:routes,id',
            'driver_name' => 'nullable|string|max:255',
            'capacity' => 'required|integer|min:0',
            'status' => 'required|in:running,delayed,stopped,maintenance',
        ]);

        $train->update($request->all());

        return redirect()->back()->with('success', 'Train updated successfully.');
    }

    public function destroy(Train $train)
    {
        $train->delete();
        return redirect()->back()->with('success', 'Train deleted successfully.');
    }
}
