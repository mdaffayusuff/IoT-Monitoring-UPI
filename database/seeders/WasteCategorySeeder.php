<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class WasteCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $now = Carbon::now();

        DB::table('waste_categories')->insert([
            [
                'name' => 'Plastik',
                'density_kg_m3' => 60.00,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => 'Kertas',
                'density_kg_m3' => 70.00,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => 'Botol Plastik',
                'density_kg_m3' => 45.00,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => 'Kaca',
                'density_kg_m3' => 200.00,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => 'Logam',
                'density_kg_m3' => 200.00,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => 'Residu',
                'density_kg_m3' => 500.00,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);
    }
}
