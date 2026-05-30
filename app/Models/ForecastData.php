<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ForecastData extends Model
{
    protected $fillable = ['station_id', 'forecast_date', 'historical_demand', 'predicted_demand'];

    public function station(): BelongsTo
    {
        return $this->belongsTo(Station::class);
    }
}
