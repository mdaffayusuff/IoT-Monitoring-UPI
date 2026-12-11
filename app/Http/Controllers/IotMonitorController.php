<?php

namespace App\Http\Controllers;

use App\Models\IotMonitor;
use App\Models\binType;
use Illuminate\Http\Request;

class IotMonitorController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    public function capacityConvertion(int $raw_height, int $binHeight)
    {
        if ($binHeight > 0) {
            $inverted_height = $binHeight - $raw_height;
            $capacityPercentage = ($inverted_height / $binHeight) * 100;
            return round($capacityPercentage, 0);
        } else {
            return 0; // Avoid division by zero
        }
    }

    public function capacity(array $iotMonitor, IotMonitor $iotMonitorModel)
    {
        $binType = binType::where('id', $iotMonitorModel->trashbin_type)->first();
        $binHeight = $binType->height_dimension;

        foreach ($iotMonitor as $key => $value) {
            if (str_starts_with($key, 'raw_')) {
                $capacity = $this->capacityConvertion($value, $binHeight);
                $fillLevelKey = str_replace('raw_', 'fill_level_', $key);
                $iotMonitor[$fillLevelKey] = $capacity;
            }
        }
        return $iotMonitor;
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request) {}

    public function storeStreamData(Request $request)
    {
        // Logic to handle incoming IoT data stream
        $data = $request->all();
        $deviceId = $data['device_id'] ?? null;

        if (!$deviceId) {
            return response()->json(['message' => 'Device ID is required'], 400);
        }

        $fillLevels = [
            'fill_level_plastik',
            'fill_level_logam',
            'fill_level_kertas',
            'fill_level_botolPlastik',
            'fill_level_kaca',
            'fill_level_residu',
        ];

        $iotMonitor = IotMonitor::where('device_id', $deviceId)->first();

        if ($iotMonitor) {
            if ($iotMonitor->trashbin_type !== null) {
                $data = $this->capacity($data, $iotMonitor);
            }

            // Check if any of the new fill levels are >= 80
            $hasHighFillLevel = false;
            foreach ($fillLevels as $field) {
                if (isset($data[$field]) && $data[$field] >= 80) {
                    $hasHighFillLevel = true;
                    break;
                }
            }

            if ($hasHighFillLevel) {
                if ($iotMonitor->status === 'normal' || empty($iotMonitor->status)) {
                    $data['status'] = 'Perlu Diambil';
                    $data['time_reported'] = now();
                }
            }

            $iotMonitor->update($data);
        } else {
            // New record creation
            $hasHighFillLevel = false;
            foreach ($fillLevels as $field) {
                if (isset($data[$field]) && $data[$field] >= 80) {
                    $hasHighFillLevel = true;
                    break;
                }
            }

            $data['status'] = $hasHighFillLevel ? 'Perlu Diambil' : 'normal';
            if ($hasHighFillLevel) {
                $data['time_reported'] = now();
            }
            $iotMonitor = IotMonitor::create($data);
        }

        return response()->json(['message' => 'Data stored successfully', 'data' => $iotMonitor], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(IotMonitor $iotMonitor)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(IotMonitor $iotMonitor)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, IotMonitor $iotMonitor)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(IotMonitor $iotMonitor)
    {
        //
    }
}
