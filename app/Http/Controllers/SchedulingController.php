<?php

namespace App\Http\Controllers;

use App\Models\Schedule;
use App\Models\Train;
use App\Models\Rake;
use Illuminate\Http\Request;
use Carbon\Carbon;

class SchedulingController extends Controller
{
    public function index()
    {
        $schedules = Schedule::with(['train', 'rake', 'route'])->orderBy('departure_time', 'desc')->paginate(10);
        $trains = Train::with('route')->get();
        return view('scheduling.index', compact('schedules', 'trains'));
    }

    /**
     * Store a new schedule with AI rake allocation.
     */
    public function store(Request $request)
    {
        $request->validate([
            'train_id' => 'required|exists:trains,id',
            'departure_time' => 'required|date',
        ]);

        $train = Train::with(['route', 'route.originStation', 'route.destinationStation'])->find($request->train_id);

        if (!$train || !$train->route) {
            return redirect()->back()->with('error', 'Selected train has no assigned route.');
        }

        // AI Rake Allocation Logic
        $rake = $this->allocateRake($train);

        if (!$rake) {
            return redirect()->back()->with('error', 'No qualified rakes available (Maintenance or Availability issue).');
        }

        $efficiencyScore = $this->calculateEfficiency($rake, $train);
        $departure = Carbon::parse($request->departure_time);
        $arrival = $departure->copy()->addHours(8);

        Schedule::create([
            'train_id' => $train->id,
            'rake_id' => $rake->id,
            'route_id' => $train->route_id,
            'departure_time' => $departure,
            'arrival_time' => $arrival,
            'efficiency_score' => max(0, $efficiencyScore),
        ]);

        // Update Fleet State
        $rake->total_trips += 1;
        $rake->updateFailureProbability();
        $rake->is_available = false;
        $rake->save();

        return redirect()->back()->with('success', "Schedule created! AI Efficiency Score: " . round($efficiencyScore, 1) . "%");
    }

    /**
     * Update/Reschedule an existing schedule.
     */
    public function update(Request $request, Schedule $schedule)
    {
        $request->validate([
            'train_id' => 'required|exists:trains,id',
            'departure_time' => 'required|date',
        ]);

        $train = Train::with(['route', 'route.originStation', 'route.destinationStation'])->find($request->train_id);

        if (!$train || !$train->route) {
            return redirect()->back()->with('error', 'Selected train has no assigned route.');
        }

        // Release old rake
        $oldRake = $schedule->rake;
        if ($oldRake) {
            $oldRake->is_available = true;
            $oldRake->save();
        }

        // Reallocate rake
        $rake = $this->allocateRake($train);

        if (!$rake) {
            // Re-lock old rake if reallocation fails
            if ($oldRake) {
                $oldRake->is_available = false;
                $oldRake->save();
            }
            return redirect()->back()->with('error', 'Reschedule failed: No qualified rakes available.');
        }

        $efficiencyScore = $this->calculateEfficiency($rake, $train);
        $departure = Carbon::parse($request->departure_time);
        $arrival = $departure->copy()->addHours(8);

        $schedule->update([
            'train_id' => $train->id,
            'rake_id' => $rake->id,
            'route_id' => $train->route_id,
            'departure_time' => $departure,
            'arrival_time' => $arrival,
            'efficiency_score' => max(0, $efficiencyScore),
        ]);

        // Update Fleet State
        $rake->total_trips += 1;
        $rake->updateFailureProbability();
        $rake->is_available = false;
        $rake->save();

        return redirect()->back()->with('success', "Schedule rescheduled! New AI Score: " . round($efficiencyScore, 1) . "%");
    }

    /**
     * Delete a schedule and release its rake.
     */
    public function destroy(Schedule $schedule)
    {
        $rake = $schedule->rake;
        if ($rake) {
            $rake->is_available = true;
            $rake->save();
        }

        $schedule->delete();

        return redirect()->back()->with('success', 'Schedule deleted and rake released.');
    }

    /**
     * AI Rake Allocation: prefer good maintenance, low failure, same location.
     */
    private function allocateRake(Train $train): ?Rake
    {
        return Rake::where('is_available', true)
            ->where('maintenance_status', '!=', 'critical')
            ->orderBy('failure_probability', 'asc')
            ->orderByRaw('current_location_id = ? DESC', [$train->route->origin_station_id ?? 0])
            ->first();
    }

    /**
     * Calculate AI efficiency score for a rake-train pairing.
     */
    private function calculateEfficiency(Rake $rake, Train $train): float
    {
        $score = 100.00;

        // Penalty for deadhead movement
        if ($train->route && $rake->current_location_id != $train->route->origin_station_id) {
            $score -= 25.00;
        }

        // Penalty for maintenance risk
        if ($rake->failure_probability > 0) {
            $score -= ($rake->failure_probability / 2);
        }

        // Capacity optimization penalty
        $avgWagonCapacity = 60;
        $totalWagonCapacity = $rake->wagon_count * $avgWagonCapacity;
        if ($totalWagonCapacity < $train->capacity) {
            $score -= 20.00;
        }

        return $score;
    }
}
