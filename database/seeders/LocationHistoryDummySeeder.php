<?php

namespace Database\Seeders;

use App\Models\location;
use App\Models\location_history;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class LocationHistoryDummySeeder extends Seeder
{
    /**
     * Seed dummy waste history data from August 2026 to December 2026.
     */
    public function run(): void
    {
        $locations = location::all();

        if ($locations->isEmpty()) {
            $defaultNames = ['FPMIPA', 'FPIPS', 'FPTK', 'FPBS', 'Gedung Isola'];
            foreach ($defaultNames as $name) {
                location::create(['location_name' => $name]);
            }
            $locations = location::all();
        }

        $startDate = Carbon::create(2026, 8, 1, 8, 0, 0);
        $endDate = Carbon::create(2026, 12, 10, 17, 0, 0);

        $rows = [];
        $locationCount = $locations->count();

        foreach ($locations as $locIndex => $loc) {
            // Assign distinct sorting quality per area so rankings are clearly differentiated
            $residuBaseFactor = 0.6 + (($locIndex % max(1, $locationCount)) * 0.35);

            $cursor = $startDate->copy();
            while ($cursor->lte($endDate)) {
                // Create ~3 collection records per week per location
                $monthOffset = $cursor->month - 8; // 0 for Aug .. 4 for Dec
                // Gradual improvement in sorting (residu decreases each month)
                $monthlyResiduTrend = max(0.45, 1.0 - ($monthOffset * 0.12));

                $timestamp = $cursor->copy()->setTime(rand(8, 16), rand(0, 59), 0);

                $rows[] = [
                    'location_id' => $loc->id,
                    'weight_plastik' => round(rand(15, 65) / 10, 2),
                    'weight_logam' => round(rand(5, 30) / 10, 2),
                    'weight_kertas' => round(rand(20, 80) / 10, 2),
                    'weight_botolPlastik' => round(rand(15, 60) / 10, 2),
                    'weight_kaca' => round(rand(5, 25) / 10, 2),
                    'weight_residu' => round((rand(12, 45) / 10) * $residuBaseFactor * $monthlyResiduTrend, 2),
                    'response_time' => rand(10, 45),
                    'created_at' => $timestamp->toDateTimeString(),
                    'updated_at' => $timestamp->toDateTimeString(),
                ];

                $cursor->addDays(rand(2, 3));
            }
        }

        foreach (array_chunk($rows, 200) as $chunk) {
            location_history::insert($chunk);
        }

        $this->command?->info('Berhasil menambahkan ' . count($rows) . ' data dummy sampah (Agustus - Desember 2026) untuk ' . $locationCount . ' area.');
    }
}
