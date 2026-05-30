<?php

namespace App\Http\Controllers;

use App\Models\ForecastData;
use App\Models\Station;
use Illuminate\Http\Request;
use Carbon\Carbon;

class ForecastingController extends Controller
{
    public function index()
    {
        $forecasts = ForecastData::with('station')->orderBy('forecast_date', 'desc')->paginate(15);
        $stations = Station::all();
        return view('forecasting.index', compact('forecasts', 'stations'));
    }

    public function upload(Request $request)
    {
        $request->validate([
            'csv_file' => 'required|file|mimes:csv,txt',
            'station_id' => 'required|exists:stations,id',
        ]);

        $file = $request->file('csv_file');
        $data = array_map('str_getcsv', file($file->getRealPath()));
        $header = array_shift($data);

        foreach ($data as $row) {
            if (count($row) < 2) continue;
            
            ForecastData::updateOrCreate(
                ['station_id' => $request->station_id, 'forecast_date' => $row[0]],
                ['historical_demand' => $row[1]]
            );
        }

        $this->generatePredictions($request->station_id);

        return redirect()->back()->with('success', 'Data uploaded and predictions generated.');
    }

    private function generatePredictions($stationId)
    {
        $historical = ForecastData::where('station_id', $stationId)
            ->where('historical_demand', '>', 0)
            ->orderBy('forecast_date', 'asc') // Use chronological order
            ->take(14) // Take last 2 weeks
            ->get();

        if ($historical->count() < 3) return;

        // Weighted Moving Average + Trend Analysis
        $totalWeight = 0;
        $weightedSum = 0;
        $trend = 0;
        $prevDemand = null;

        foreach ($historical as $index => $data) {
            $weight = $index + 1; // More recent data has more weight
            $weightedSum += $data->historical_demand * $weight;
            $totalWeight += $weight;

            if ($prevDemand !== null) {
                $trend += ($data->historical_demand - $prevDemand);
            }
            $prevDemand = $data->historical_demand;
        }

        $basePrediction = $weightedSum / $totalWeight;
        $avgTrend = ($historical->count() > 1) ? $trend / ($historical->count() - 1) : 0;
        
        $lastDate = Carbon::parse($historical->last()->forecast_date);

        for ($i = 1; $i <= 7; $i++) {
            $futureDate = $lastDate->copy()->addDays($i);
            
            // Prediction = WMA + (Trend * Days Out) + Cyclical variance
            $prediction = $basePrediction + ($avgTrend * $i);
            
            // Add seasonal variance (simulated)
            $dayOfWeek = $futureDate->dayOfWeek; // 0 (Sun) to 6 (Sat)
            $variance = ($dayOfWeek == 0 || $dayOfWeek == 6) ? 1.2 : 0.95; // Higher demand on weekends
            
            ForecastData::updateOrCreate(
                ['station_id' => $stationId, 'forecast_date' => $futureDate->format('Y-m-d')],
                ['predicted_demand' => max(0, round($prediction * $variance + rand(-2, 5)))]
            );
        }
    }
}
