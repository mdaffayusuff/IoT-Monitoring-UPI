<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class WasteCategory extends Model
{
    protected $fillable = [
        'name',
        'density_kg_m3',
    ];

    public function readings(): HasMany
    {
        return $this->hasMany(WasteReading::class);
    }
}
