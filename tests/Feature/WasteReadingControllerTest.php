<?php

use App\Models\WasteCategory;
use App\Models\WasteReading;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('records actual weight and recalibrates density using ema', function () {
    $category = WasteCategory::create([
        'name' => 'Organic',
        'density_kg_m3' => 250,
    ]);

    $reading = WasteReading::create([
        'waste_category_id' => $category->id,
        'volume_liters' => 2000,
        'estimated_weight_kg' => 300,
        'actual_weight_kg' => null,
    ]);

    $response = $this->postJson("/api/waste-readings/{$reading->id}/actual-weight", [
        'actual_weight_kg' => 350,
    ]);

    $response->assertOk()
        ->assertJsonPath('weight_variance_kg', 50)
        ->assertJsonPath('calibrated_density_kg_m3', 227.5);

    $reading->refresh();
    $category->refresh();

    expect($reading->actual_weight_kg)->toBe(350)
        ->and($category->density_kg_m3)->toBe(227.5);
});
