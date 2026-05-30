<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Rake extends Model
{
    protected $fillable = [
        'rake_number', 
        'wagon_count', 
        'maintenance_status', 
        'current_location_id', 
        'is_available',
        'total_trips',
        'last_maintained_at',
        'failure_probability'
    ];

    protected $casts = [
        'last_maintained_at' => 'datetime',
        'is_available' => 'boolean',
    ];

    public function currentStation(): BelongsTo
    {
        return $this->belongsTo(Station::class, 'current_location_id');
    }

    public function schedules(): HasMany
    {
        return $this->hasMany(Schedule::class);
    }

    /**
     * Predictive Maintenance Logic:
     * Calculates probability of failure based on trips since last maintenance.
     */
    public function updateFailureProbability()
    {
        $tripsSinceMaintenance = $this->total_trips; // Simplified logic
        $prob = min(100, $tripsSinceMaintenance * 5); // 5% risk per trip
        $this->failure_probability = $prob;
        
        if ($prob > 80) {
            $this->maintenance_status = 'critical';
            $this->is_available = false;
        } elseif ($prob > 50) {
            $this->maintenance_status = 'warning';
        } else {
            $this->maintenance_status = 'good';
        }
        
        $this->save();
        return $prob;
    }
}
