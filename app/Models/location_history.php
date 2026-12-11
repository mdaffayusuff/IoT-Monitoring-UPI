<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class location_history extends Model
{
    protected $fillable = [
        'location_id',
        'weight_plastik',
        'weight_logam',
        'weight_kertas',
        'weight_botolPlastik',
        'weight_kaca',
        'weight_residu',
        'response_time',
    ];

    public function location()
    {
        return $this->belongsTo(Location::class);
    }
}
