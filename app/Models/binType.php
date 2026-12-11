<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class binType extends Model
{
    protected $fillable = [
        'id',
        'type_name',
        'volume_cap',
        'height_dimension'
    ];

    public $timestamps = false;

    public function iotMonitors()
    {
        return $this->hasMany(IotMonitor::class, 'trashbin_type', 'id');
    }
}
