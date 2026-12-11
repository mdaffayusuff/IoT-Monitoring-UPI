<?php

namespace App\Http\Controllers;

use App\Models\WasteReading;
use Illuminate\Http\Request;
use App\Models\WasteCategory;

class WasteReadingController extends Controller
{
    public function recordActualWeight(Request $request, $id)
    {
        $data = $request->validate([
            'actual_weight_kg' => ['required', 'numeric', 'min:0'],
        ]);

        $reading = WasteReading::findOrFail($id);
        $reading->actual_weight_kg = $data['actual_weight_kg'];
        $reading->save();

        $estimatedWeight = (float) $reading->estimated_weight_kg;
        $actualWeight = (float) $reading->actual_weight_kg;
        $volume = (float) $reading->volume_liters; // Stored in Liters
        $variance = round($actualWeight - $estimatedWeight, 2);

        if ($volume <= 0) {
            return response()->json([
                'message' => 'Actual weight recorded, but density could not be calculated because volume is invalid.',
                'weight_variance_kg' => $variance,
                'calibrated_density_kg_m3' => null,
            ], 422);
        }

        $observedDensity = $actualWeight / $volume; // kg/Liter
        $category = $reading->category;

        $oldDensityKgM3 = $category && $category->density_kg_m3 !== null
            ? (float) $category->density_kg_m3
            : 0;
        $oldDensityKgLiter = $oldDensityKgM3 / 1000.0;

        $newDensityKgLiter = (0.3 * $observedDensity) + (0.7 * $oldDensityKgLiter);
        $newDensityKgM3 = $newDensityKgLiter * 1000.0;

        if ($category) {
            $category->density_kg_m3 = round($newDensityKgM3, 2);
            $category->save();
        }

        return response()->json([
            'message' => 'Actual weight recorded and density recalibrated successfully.',
            'weight_variance_kg' => $variance,
            'calibrated_density_kg_m3' => round($newDensityKgM3, 2),
        ], 200);
    }

    /**
     * Return all waste categories as JSON (useful for AJAX/client-side).
     */
    public function categories()
    {
        $categories = WasteCategory::all();
        return response()->json($categories);
    }
}
