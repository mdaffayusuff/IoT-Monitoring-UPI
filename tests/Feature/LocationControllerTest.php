<?php

use App\Models\IotMonitor;
use App\Models\location;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('filters trash bins by device id, device name, or location', function () {
    $location = location::create([
        'location_name' => 'Ruang Tengah',
    ]);

    IotMonitor::create([
        'device_id' => 'BIN-001',
        'device_name' => 'Bin Alpha',
        'location_id' => $location->id,
    ]);

    IotMonitor::create([
        'device_id' => 'BIN-002',
        'device_name' => 'Bin Beta',
        'location_id' => $location->id,
    ]);

    $response = $this->get('/trashbin?search=alpha');

    $response->assertOk()
        ->assertViewHas('allBin', function ($bins) {
            return $bins->count() === 1 && $bins->first()->device_id === 'BIN-001';
        });

    $response = $this->get('/trashbin?search=Ruang');

    $response->assertOk()
        ->assertViewHas('allBin', function ($bins) {
            return $bins->count() === 2;
        });
});

it('shows public detail page with correct ranking and residual waste reduction percentage', function () {
    $lastMonth = Illuminate\Support\Carbon::now()->subMonth();
    $twoMonthsAgo = Illuminate\Support\Carbon::now()->subMonths(2);

    // Create 3 locations
    $loc1 = location::create(['location_name' => 'Lokasi Terbersih']);
    $loc2 = location::create(['location_name' => 'Lokasi Sedang']);
    $loc3 = location::create(['location_name' => 'Lokasi Terkotor']);

    // History for last month (ranking is by weight_residu, recyclable weight_plastik does not penalize)
    // Loc 1: 10kg residu (+ 200kg sorted plastik)
    $loc1->locationHistories()->forceCreate([
        'location_id' => $loc1->id,
        'weight_plastik' => 200,
        'weight_residu' => 10,
        'created_at' => $lastMonth,
    ]);

    // Loc 2: 50kg residu (+ 100kg sorted plastik)
    $loc2->locationHistories()->forceCreate([
        'location_id' => $loc2->id,
        'weight_plastik' => 100,
        'weight_residu' => 50,
        'created_at' => $lastMonth,
    ]);

    // Loc 3: 100kg residu
    $loc3->locationHistories()->forceCreate([
        'location_id' => $loc3->id,
        'weight_residu' => 100,
        'created_at' => $lastMonth,
    ]);

    // For reduction percentage, Loc 2 had 100kg residu 2 months ago and 50kg residu last month -> 50% residu reduction
    $loc2->locationHistories()->forceCreate([
        'location_id' => $loc2->id,
        'weight_plastik' => 20,
        'weight_residu' => 100,
        'created_at' => $twoMonthsAgo,
    ]);

    // Let's call the public detail route for Loc 2
    $response = $this->get(route('area.publicDetail', $loc2->id));

    $response->assertOk();

    // Check view variables
    $response->assertViewHas('rank', 2); // 10kg (rank 1), 50kg (rank 2), 100kg (rank 3)
    $response->assertViewHas('totalAreas', 3);
    $response->assertViewHas('reductionPercentage', 50.0);
    $response->assertViewHas('lastMonthWeight', 50.0);
    $response->assertViewHas('twoMonthsAgoWeight', 100.0);
    $response->assertSee('Reduksi Sampah Residu');
    $response->assertSee('Peringkat Pemilahan');
});

it('excludes location from ranking if it has no history of waste generation last month', function () {
    $lastMonth = Illuminate\Support\Carbon::now()->subMonth();

    // Create 2 locations
    $loc1 = location::create(['location_name' => 'Lokasi Terbersih']);
    $loc2 = location::create(['location_name' => 'Lokasi Tanpa Riwayat']);

    // Only loc1 has history last month
    $loc1->locationHistories()->forceCreate([
        'location_id' => $loc1->id,
        'weight_residu' => 10,
        'created_at' => $lastMonth,
    ]);

    // Let's call the public detail route for Loc 2
    $response = $this->get(route('area.publicDetail', $loc2->id));

    $response->assertOk();

    // Check view variables
    $response->assertViewHas('rank', null);
    $response->assertViewHas('totalAreas', 1); // Only loc1 has history last month
    $response->assertViewHas('lastMonthWeight', null);
    $response->assertSee('Belum dapat melakukan penghitungan.');
    $response->assertSee('Mari pilah sampah dengan baik dan minimalkan sampah residu!');
});

it('allows searching and sorting public areas by name and residual waste sorting ranking', function () {
    $lastMonth = Illuminate\Support\Carbon::now()->subMonth();

    $locA = location::create(['location_name' => 'Alpha Area']);
    $locB = location::create(['location_name' => 'Beta Area']);
    $locC = location::create(['location_name' => 'Gamma Area']);

    // Loc A has 80kg residu last month
    $locA->locationHistories()->forceCreate([
        'location_id' => $locA->id,
        'weight_plastik' => 10,
        'weight_residu' => 80,
        'created_at' => $lastMonth,
    ]);

    // Loc B has no history

    // Loc C has 20kg residu last month (should be Rank 1 since 20kg < 80kg even with high sorted plastik)
    $locC->locationHistories()->forceCreate([
        'location_id' => $locC->id,
        'weight_plastik' => 200,
        'weight_residu' => 20,
        'created_at' => $lastMonth,
    ]);

    // 1. Test search filter: search 'Alpha'
    $response = $this->get(route('area.public', ['search' => 'Alpha']));
    $response->assertOk();
    $response->assertViewHas('allLoc', function ($locs) {
        return $locs->count() === 1 && $locs->first()->location_name === 'Alpha Area';
    });

    // 2. Test sorting: Name Descending (Gamma, Beta, Alpha)
    $response = $this->get(route('area.public', ['sort' => 'name_desc']));
    $response->assertOk();
    $response->assertViewHas('allLoc', function ($locs) {
        return $locs->pluck('location_name')->toArray() === ['Gamma Area', 'Beta Area', 'Alpha Area'];
    });

    // 3. Test sorting: Rank Ascending (Gamma: rank 1, Alpha: rank 2, Beta: no rank -> goes to end)
    $response = $this->get(route('area.public', ['sort' => 'rank_asc']));
    $response->assertOk();
    $response->assertViewHas('allLoc', function ($locs) {
        $ordered = $locs->pluck('location_name')->toArray();
        return $ordered === ['Gamma Area', 'Alpha Area', 'Beta Area'];
    });

    // 4. Test sorting: Rank Descending (Alpha: rank 2, Gamma: rank 1, Beta: no rank -> goes to end)
    $response = $this->get(route('area.public', ['sort' => 'rank_desc']));
    $response->assertOk();
    $response->assertViewHas('allLoc', function ($locs) {
        $ordered = $locs->pluck('location_name')->toArray();
        return $ordered === ['Alpha Area', 'Gamma Area', 'Beta Area'];
    });
});

it('can update trash bin and display its type name', function () {
    $location = location::create([
        'location_name' => 'Ruang Tengah',
    ]);

    $binType = \App\Models\binType::create([
        'type_name' => 'Organik Premium',
        'volume_cap' => 100,
        'height_dimension' => 120,
    ]);

    $bin = IotMonitor::create([
        'device_id' => 'BIN-001',
        'device_name' => 'Bin Alpha',
        'location_id' => $location->id,
        'trashbin_type' => null,
    ]);

    // Send update request
    $response = $this->post(route('trashbin.update', $bin->device_id), [
        'device_name' => 'Bin Alpha Updated',
        'location_id' => $location->id,
        'trashbin_type' => $binType->id,
    ]);

    $response->assertRedirect();
    $this->assertDatabaseHas('iot_monitors', [
        'device_id' => 'BIN-001',
        'device_name' => 'Bin Alpha Updated',
        'trashbin_type' => $binType->id,
    ]);

    // Visit the trashbin page and assert the type name is visible
    $response = $this->get('/trashbin');
    $response->assertOk()
        ->assertSee('Organik Premium')
        ->assertSee('Bin Alpha Updated');
});

it('displays the trash bin type name in the area detail page', function () {
    $location = location::create([
        'location_name' => 'Ruang Tengah',
    ]);

    $binType = \App\Models\binType::create([
        'type_name' => 'Organik Premium',
        'volume_cap' => 100,
        'height_dimension' => 120,
    ]);

    $bin = IotMonitor::create([
        'device_id' => 'BIN-001',
        'device_name' => 'Bin Alpha',
        'location_id' => $location->id,
        'trashbin_type' => $binType->id,
    ]);

    $response = $this->get(route('area.detail', $location->id));
    $response->assertOk()
        ->assertSee('Organik Premium')
        ->assertSee('Bin Alpha');
});

it('displays the attention page with bin device names', function () {
    $location = location::create([
        'location_name' => 'Ruang Tengah',
    ]);

    $bin1 = IotMonitor::create([
        'device_id' => 'BIN-101',
        'device_name' => 'Bin Merah',
        'location_id' => $location->id,
        'status' => 'Perlu Diambil',
    ]);

    $bin2 = IotMonitor::create([
        'device_id' => 'BIN-102',
        'device_name' => 'Bin Kuning',
        'location_id' => $location->id,
        'status' => 'Sudah Ditugaskan',
    ]);

    $response = $this->get('/attention-trash');
    $response->assertOk()
        ->assertSee('Bin Merah')
        ->assertSee('Bin Kuning')
        ->assertSee('Perlu Diambil')
        ->assertSee('Sudah Ditugaskan');
});

it('displays the public home page with residu-focused trend and leaderboard', function () {
    $lastMonth = Illuminate\Support\Carbon::now()->subMonth();

    $locA = location::create(['location_name' => 'Alpha Area']);
    $locB = location::create(['location_name' => 'Beta Area']);
    $locC = location::create(['location_name' => 'Gamma Area']);

    // Loc A has 80kg residu last month
    $locA->locationHistories()->forceCreate([
        'location_id' => $locA->id,
        'weight_plastik' => 10,
        'weight_residu' => 80,
        'created_at' => $lastMonth,
    ]);

    // Loc C has 20kg residu last month (ranks higher despite 150kg sorted plastik)
    $locC->locationHistories()->forceCreate([
        'location_id' => $locC->id,
        'weight_plastik' => 150,
        'weight_residu' => 20,
        'created_at' => $lastMonth,
    ]);

    $response = $this->get(route('home'));

    $response->assertOk()
        ->assertViewHas('top3Locations', function ($top3) use ($locC, $locA) {
            return $top3->count() === 2
                && $top3[0]['id'] === $locC->id
                && $top3[0]['weight'] === 20.0
                && $top3[1]['id'] === $locA->id
                && $top3[1]['weight'] === 80.0;
        })
        ->assertViewHas('lastMonthName')
        ->assertViewHas('twoMonthsAgoName')
        ->assertViewHas('comparisonData')
        ->assertSee('Fokus Pemilahan: Residu')
        ->assertSee('Tren Timbulan Sampah')
        ->assertSee('Papan Peringkat Wilayah')
        ->assertSee('Sampah Residu')
        ->assertSee('Gamma Area')
        ->assertSee('Alpha Area');
});




