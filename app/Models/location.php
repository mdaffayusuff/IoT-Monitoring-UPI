<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

class location extends Model
{
    protected $fillable = [
        'location_name',
    ];

    public $timestamps = false;

    public function iotMonitors()
    {
        return $this->hasMany(IotMonitor::class, 'location_id', 'id');
    }

    public function locationHistories()
    {
        return $this->hasMany(location_history::class, 'location_id', 'id');
    }

    /**
     * Rank locations for the given month by lowest total residual waste (ascending).
     * Locations without any history in that month are excluded.
     */
    public static function monthlyResiduRankings(Carbon $month): Collection
    {
        $residuByLocation = location_history::query()
            ->whereYear('created_at', $month->year)
            ->whereMonth('created_at', $month->month)
            ->selectRaw('location_id, SUM(weight_residu) as residu_weight')
            ->groupBy('location_id')
            ->pluck('residu_weight', 'location_id');

        return static::all()
            ->filter(fn ($loc) => $residuByLocation->has($loc->id))
            ->map(fn ($loc) => [
                'id' => $loc->id,
                'location_name' => $loc->location_name,
                'weight' => (float) $residuByLocation->get($loc->id),
            ])
            ->sortBy([
                ['weight', 'asc'],
                ['id', 'asc'],
            ])
            ->values();
    }
}
