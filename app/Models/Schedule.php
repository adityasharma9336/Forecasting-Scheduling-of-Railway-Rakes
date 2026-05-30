<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Schedule extends Model
{
    protected $fillable = ['train_id', 'rake_id', 'route_id', 'departure_time', 'arrival_time', 'efficiency_score'];

    public function train(): BelongsTo
    {
        return $this->belongsTo(Train::class);
    }

    public function rake(): BelongsTo
    {
        return $this->belongsTo(Rake::class);
    }

    public function route(): BelongsTo
    {
        return $this->belongsTo(Route::class);
    }
}
