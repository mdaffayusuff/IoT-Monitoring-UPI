<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class IotMonitor extends Model
{
    protected $primaryKey = 'device_id';
    public $incrementing = false;
    protected $keyType = 'string';

    protected static function boot()
    {
        parent::boot();
    }

    protected $fillable = [
        'device_id',
        'device_name',
        'location_id',
        'trashbin_type',
        'raw_plastik',
        'raw_logam',
        'raw_kertas',
        'raw_botolPlastik',
        'raw_kaca',
        'raw_residu',
        'fill_level_plastik',
        'fill_level_logam',
        'fill_level_kertas',
        'fill_level_botolPlastik',
        'fill_level_kaca',
        'fill_level_residu',
        'status',
        'time_reported',
        'timestamp',
    ];

    public function location()
    {
        return $this->belongsTo(location::class, 'location_id', 'id');
    }

    public function binType()
    {
        return $this->belongsTo(binType::class, 'trashbin_type', 'id');
    }
}
