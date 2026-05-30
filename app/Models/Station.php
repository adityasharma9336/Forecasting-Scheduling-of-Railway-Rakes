<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Station extends Model
{
    protected $fillable = ['name', 'location', 'capacity', 'status'];

    public function routesAsOrigin(): HasMany
    {
        return $this->hasMany(Route::class, 'origin_station_id');
    }

    public function routesAsDestination(): HasMany
    {
        return $this->hasMany(Route::class, 'destination_station_id');
    }

    public function rakes(): HasMany
    {
        return $this->hasMany(Rake::class, 'current_location_id');
    }

    public function forecastData(): HasMany
    {
        return $this->hasMany(ForecastData::class);
    }
}
