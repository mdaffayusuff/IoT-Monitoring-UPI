<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WasteReading extends Model
{
    protected $fillable = [
        'waste_category_id',
        'volume_liters',
        'estimated_weight_kg',
        'actual_weight_kg',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(WasteCategory::class, 'waste_category_id');
    }
}
