<?php

namespace App\Http\Controllers;

use App\Models\location;
use App\Models\IotMonitor;
use App\Models\WasteCategory;
use App\Models\WasteReading;
use App\Models\binType;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class LocationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        
    }

    public function area(Request $request)
    {
        $search = trim($request?->query('search', '') ?? '');

        $query = location::with('iotMonitors');

        if ($search !== '') {
            $query->where('location_name', 'like', "%{$search}%");
        }

        $allLoc = $query->get();

        return view('area', compact('allLoc', 'search'));
    }


    public function public(Request $request)
    {
        $search = trim($request->query('search', ''));
        $sortBy = $request->query('sort', 'name_asc');

        $lastMonth = Carbon::now()->subMonth();
        $allLocations = location::with('iotMonitors')->get();

        $monthNames = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
        ];
        $lastMonthName = $monthNames[$lastMonth->month];

        $rankedLocations = location::monthlyResiduRankings($lastMonth);

        $ranksMap = [];
        $weightsMap = [];
        foreach ($rankedLocations as $index => $item) {
            $ranksMap[$item['id']] = $index + 1;
            $weightsMap[$item['id']] = $item['weight'];
        }

        // Attach attributes (ranked by lowest residual waste from last month)
        foreach ($allLocations as $loc) {
            $loc->last_month_rank = $ranksMap[$loc->id] ?? null;
            $loc->last_month_weight = $weightsMap[$loc->id] ?? null;
        }

        // Search filter
        if ($search !== '') {
            $allLocations = $allLocations->filter(function ($loc) use ($search) {
                return stripos($loc->location_name, $search) !== false;
            });
        }

        // Sort
        if ($sortBy === 'name_asc') {
            $allLocations = $allLocations->sortBy('location_name', SORT_NATURAL | SORT_FLAG_CASE);
        } elseif ($sortBy === 'name_desc') {
            $allLocations = $allLocations->sortByDesc('location_name', SORT_NATURAL | SORT_FLAG_CASE);
        } elseif ($sortBy === 'rank_asc') {
            $allLocations = $allLocations->sortBy(function ($loc) {
                return $loc->last_month_rank ?? 999999;
            });
        } elseif ($sortBy === 'rank_desc') {
            $allLocations = $allLocations->sort(function ($a, $b) {
                if (is_null($a->last_month_rank) && is_null($b->last_month_rank)) {
                    return 0;
                }
                if (is_null($a->last_month_rank)) {
                    return 1;
                }
                if (is_null($b->last_month_rank)) {
                    return -1;
                }
                return $b->last_month_rank <=> $a->last_month_rank;
            });
        }

        $allLoc = $allLocations->values();

        return view('publicArea', compact('allLoc', 'search', 'sortBy', 'lastMonthName'));
    }

    public function trashbin(Request $request)
    {
        $search = trim($request->query('search', ''));

        $query = location::rightJoin('iot_monitors', 'locations.id', '=', 'iot_monitors.location_id')
            ->leftJoin('bin_types', 'iot_monitors.trashbin_type', '=', 'bin_types.id')
            ->select(
                'locations.location_name as location',
                'iot_monitors.location_id as location_id',
                'iot_monitors.device_id as device_id',
                'iot_monitors.device_name as device_name',
                'iot_monitors.trashbin_type as trashbin_type',
                'bin_types.type_name as type_name',
                'iot_monitors.raw_plastik',
                'iot_monitors.raw_kertas',
                'iot_monitors.raw_logam',
                'iot_monitors.raw_botolPlastik',
                'iot_monitors.raw_kaca',
                'iot_monitors.raw_residu',
                'iot_monitors.fill_level_plastik',
                'iot_monitors.fill_level_kertas',
                'iot_monitors.fill_level_logam',
                'iot_monitors.fill_level_botolPlastik',
                'iot_monitors.fill_level_kaca',
                'iot_monitors.fill_level_residu',
                'iot_monitors.updated_at as updated_at'
            );

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('iot_monitors.device_id', 'like', "%{$search}%")
                    ->orWhere('iot_monitors.device_name', 'like', "%{$search}%")
                    ->orWhere('locations.location_name', 'like', "%{$search}%");
            });
        }

        $allBin = $query->get();
        $allLocations = location::all();
        $binTypes = binType::all();

        return view('trash', compact('allBin', 'search', 'allLocations', 'binTypes'));
    }

    public function updateTrashbin(Request $request, $device_id)
    {
        $request->validate([
            'device_name' => 'required|string|max:255',
            'location_id' => 'required|exists:locations,id',
            'trashbin_type' => 'nullable|exists:bin_types,id',
        ]);

        $bin = IotMonitor::where('device_id', $device_id)->firstOrFail();
        $bin->update([
            'device_name' => $request->device_name,
            'location_id' => $request->location_id,
            'trashbin_type' => $request->trashbin_type ?: null,
        ]);

        return redirect()->back()->with('success', 'Tempat sampah berhasil diperbarui!');
    }

    public function deleteTrashbin($device_id)
    {
        $bin = IotMonitor::where('device_id', $device_id)->firstOrFail();
        $bin->delete();

        return redirect()->back()->with('success', 'Tempat sampah berhasil dihapus!');
    }

    public function attention(Request $request)
    {
        $allBin = location::rightJoin('iot_monitors', 'locations.id', '=', 'iot_monitors.location_id')
            ->select(
                'locations.location_name as location',
                'iot_monitors.location_id as location_id',
                'iot_monitors.device_id as device_id',
                'iot_monitors.device_name as device_name',
                'iot_monitors.raw_plastik',
                'iot_monitors.raw_kertas',
                'iot_monitors.raw_logam',
                'iot_monitors.raw_botolPlastik',
                'iot_monitors.raw_kaca',
                'iot_monitors.raw_residu',
                'iot_monitors.fill_level_plastik',
                'iot_monitors.fill_level_kertas',
                'iot_monitors.fill_level_logam',
                'iot_monitors.fill_level_botolPlastik',
                'iot_monitors.fill_level_kaca',
                'iot_monitors.fill_level_residu',
                'iot_monitors.status as status',
                'iot_monitors.trashbin_type as trashbin_type'
            )
            ->whereIn('iot_monitors.status', ['Perlu Diambil', 'Sudah Ditugaskan'])
            ->get();

        return view('attention', compact('allBin'));
    }

    public function updateStatus(Request $request, $device_id)
    {
        $request->validate([
            'status' => 'required|string|in:normal,Perlu Diambil,Sudah Ditugaskan',
            'wastes' => 'nullable|array',
            'wastes.*' => 'string|in:plastik,logam,kertas,botolPlastik,kaca,residu',
        ]);

        $bin = IotMonitor::where('device_id', $device_id)->firstOrFail();

        if ($request->status === 'Perlu Diambil' && $bin->status !== 'Perlu Diambil') {
            $bin->time_reported = now();
        }

        $bin->status = $request->status;

        if ($request->status === 'normal') {
            $responseTime = null;
            if ($bin->time_reported !== null) {
                $responseTime = now()->diffInMinutes($bin->time_reported, true);
                $bin->time_reported = null;
            }

            if ($request->has('wastes') && is_array($request->input('wastes')) && count($request->input('wastes')) > 0) {
                $binType = \App\Models\binType::where('id', $bin->trashbin_type)->first();
                $binHeight = $binType ? $binType->height_dimension : 0;
                $binVolumeCap = $binType ? $binType->volume_cap : 0;

                $categoryMap = [
                    'plastik' => 'Plastik',
                    'kertas' => 'Kertas',
                    'botolPlastik' => 'Botol Plastik',
                    'kaca' => 'Kaca',
                    'logam' => 'Logam',
                    'residu' => 'Residu'
                ];

                $historyData = [
                    'location_id' => $bin->location_id,
                    'weight_plastik' => 0,
                    'weight_logam' => 0,
                    'weight_kertas' => 0,
                    'weight_botolPlastik' => 0,
                    'weight_kaca' => 0,
                    'weight_residu' => 0,
                    'response_time' => $responseTime,
                ];

                foreach ($request->input('wastes') as $waste) {
                    $raw_field = 'raw_' . $waste;
                    $fill_field = 'fill_level_' . $waste;

                    // What was the fill level before resetting?
                    $fillLevel = $bin->$fill_field ?? 0;

                    $estimatedWeight = 0;
                    $categoryName = $categoryMap[$waste] ?? ucfirst($waste);
                    $category = WasteCategory::where('name', $categoryName)->first();

                    if ($category && $binVolumeCap > 0 && $fillLevel > 0) {
                        // Let's assume bin contains 6 compartments, so volume of each compartment is total / 6
                        $compartmentVolumeLiter = $binVolumeCap / 6.0;
                        $volumeLiter = $compartmentVolumeLiter * ($fillLevel / 100.0);
                        $densityKgLiter = $category->density_kg_m3 / 1000.0;
                        $estimatedWeight = $volumeLiter * $densityKgLiter;

                        WasteReading::create([
                            'waste_category_id' => $category->id,
                            'volume_liters' => $volumeLiter,
                            'estimated_weight_kg' => $estimatedWeight,
                            'actual_weight_kg' => null,
                        ]);
                    }

                    if (isset($historyData['weight_' . $waste])) {
                        $historyData['weight_' . $waste] = $estimatedWeight;
                    }

                    $bin->$raw_field = $binHeight;
                    $bin->$fill_field = 0;
                }

                if ($bin->location_id !== null) {
                    \App\Models\location_history::create($historyData);
                }
            }
        }

        $bin->save();

        return redirect()->back()->with('success', 'Status tempat sampah berhasil diperbarui!');
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request)
    {
        $request->validate([
            'location_name' => 'required|string|max:255',
        ]);

        location::create([
            'location_name' => $request->location_name,
        ]);

        return redirect()->back()->with('success', 'Lokasi berhasil ditambahkan!');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(int $id)
    {
        $location_device = Location::findOrFail($id);
        $location_device->load('iotMonitors.binType');

        $areaChartData = $this->buildLocationAreaChartData($location_device);

        $collection_LastYear = $location_device->locationHistories()
            ->selectRaw('created_at, SUM(weight_plastik + weight_logam + weight_kertas + weight_botolPlastik + weight_kaca + weight_residu) as total_weight')
            ->groupBy('created_at')->orderBy('created_at', 'desc')->limit(12)
            ->get();

        $formated_date = $areaChartData['labels'];

        $currentMonth_Comp = $location_device->locationHistories()
            ->selectRaw('SUM(weight_plastik) as plastik, SUM(weight_logam) as logam, SUM(weight_kertas) as kertas, SUM(weight_botolPlastik) as botolPlastik, SUM(weight_kaca) as kaca, SUM(weight_residu) as residu')
            ->whereMonth('created_at', Carbon::now()->month)
            ->whereYear('created_at', Carbon::now()->year)
            ->first();

        $wasteTypeLabels = [
            'all' => 'Seluruh Jenis',
            'plastik' => 'Plastik',
            'kertas' => 'Kertas',
            'logam' => 'Logam',
            'kaca' => 'Kaca',
            'botolPlastik' => 'Botol Plastik',
            'residu' => 'Residu',
        ];

        $allLocations = location::all();
        $binTypes = binType::all();

        return view('area.detail', compact('location_device', 'collection_LastYear', 'formated_date', 'currentMonth_Comp', 'areaChartData', 'wasteTypeLabels', 'allLocations', 'binTypes'));
    }

    public function showPublic(int $id)
    {
        $location_device = Location::findOrFail($id);
        $location_device->load('iotMonitors');

        $areaChartData = $this->buildLocationAreaChartData($location_device);

        $collection_LastYear = $location_device->locationHistories()
            ->selectRaw('created_at, SUM(weight_plastik + weight_logam + weight_kertas + weight_botolPlastik + weight_kaca + weight_residu) as total_weight')
            ->groupBy('created_at')->orderBy('created_at', 'desc')->limit(12)
            ->get();

        $formated_date = $areaChartData['labels'];

        $currentMonth_Comp = $location_device->locationHistories()
            ->selectRaw('SUM(weight_plastik) as plastik, SUM(weight_logam) as logam, SUM(weight_kertas) as kertas, SUM(weight_botolPlastik) as botolPlastik, SUM(weight_kaca) as kaca, SUM(weight_residu) as residu')
            ->whereMonth('created_at', Carbon::now()->month)
            ->whereYear('created_at', Carbon::now()->year)
            ->first();

        $wasteTypeLabels = [
            'all' => 'Seluruh Jenis',
            'plastik' => 'Plastik',
            'kertas' => 'Kertas',
            'logam' => 'Logam',
            'kaca' => 'Kaca',
            'botolPlastik' => 'Botol Plastik',
            'residu' => 'Residu',
        ];

        $lastMonth = Carbon::now()->subMonth();
        $twoMonthsAgo = Carbon::now()->subMonths(2);

        $monthNames = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
        ];

        $lastMonthName = $monthNames[$lastMonth->month];
        $twoMonthsAgoName = $monthNames[$twoMonthsAgo->month];

        // 1. Calculate ranks of all locations for last month based on lowest residual waste (ascending order)
        $locationsWithWeight = Location::monthlyResiduRankings($lastMonth);

        $rank = null;
        $lastMonthWeight = null;
        foreach ($locationsWithWeight as $index => $item) {
            if ($item['id'] === $location_device->id) {
                $rank = $index + 1;
                $lastMonthWeight = $item['weight'];
                break;
            }
        }
        $totalAreas = $locationsWithWeight->count();

        // 2. Calculate residual waste reduction percentage for this location compared to two months ago
        $twoMonthsAgoWeight = (float) ($location_device->locationHistories()
            ->whereYear('created_at', $twoMonthsAgo->year)
            ->whereMonth('created_at', $twoMonthsAgo->month)
            ->sum('weight_residu') ?? 0);

        $reductionPercentage = null;
        if (!is_null($lastMonthWeight) && $twoMonthsAgoWeight > 0) {
            $reductionPercentage = (($twoMonthsAgoWeight - $lastMonthWeight) / $twoMonthsAgoWeight) * 100;
        }

        // 3. Select rank-based encouragement message focused on waste sorting & residu minimization
        $encouragement = '';
        if (is_null($rank)) {
            $encouragement = 'Belum ada riwayat sampah bulan ' . $lastMonthName . '. Mari pilah sampah dengan baik dan minimalkan sampah residu!';
        } else {
            $messages = [
                'best' => [
                    'Luar biasa! Wilayah ini menjadi contoh terbaik dalam pemilahan sampah dengan residu paling sedikit. Pertahankan!',
                    'Performa luar biasa! Wilayah ini memimpin dalam pemilahan sampah dan minimalisasi residu. Tetap pertahankan!',
                ],
                'good' => [
                    'Bagus sekali! Pemilahan sampah di wilayah ini berjalan baik sehingga sampah residu tetap rendah. Ayo tingkatkan lagi!',
                    'Kerja yang bagus! Pengurangan sampah residu di wilayah ini berjalan baik. Terus optimalkan pemilahan sampah!',
                ],
                'fair' => [
                    'Cukup baik, namun pemilahan sampah masih bisa ditingkatkan. Ayo pilah sampah daur ulang untuk menekan residu!',
                    'Mari berupaya lebih keras lagi. Memilah plastik, kertas, logam, dan kaca akan sangat mengurangi sampah residu!',
                ],
            ];

            if ($rank <= max(1, round($totalAreas * 0.2))) {
                $tier = 'best';
            } elseif ($rank <= max(2, round($totalAreas * 0.6))) {
                $tier = 'good';
            } else {
                $tier = 'fair';
            }

            $index = $location_device->id % count($messages[$tier]);
            $encouragement = $messages[$tier][$index];
        }

        return view('area.publicDetail', compact(
            'location_device',
            'collection_LastYear',
            'formated_date',
            'currentMonth_Comp',
            'areaChartData',
            'wasteTypeLabels',
            'rank',
            'totalAreas',
            'lastMonthWeight',
            'twoMonthsAgoWeight',
            'reductionPercentage',
            'lastMonthName',
            'twoMonthsAgoName',
            'encouragement'
        ));
    }

    private function buildLocationAreaChartData(Location $location): array
    {
        $now = Carbon::now()->endOfDay();
        $ranges = [
            'year' => [
                'start' => $now->copy()->subYear()->startOfMonth(),
                'step' => 'month',
                'periodFormat' => 'Y-m-01',
                'labelFormat' => 'M Y',
            ],
            'month' => [
                'start' => $now->copy()->subDays(29)->startOfDay(),
                'step' => 'day',
                'periodFormat' => 'Y-m-d',
                'labelFormat' => 'd M',
            ],
            'week' => [
                'start' => $now->copy()->subDays(6)->startOfDay(),
                'step' => 'day',
                'periodFormat' => 'Y-m-d',
                'labelFormat' => 'd M',
            ],
        ];

        $chartData = [
            'labels' => [],
            'series' => [],
        ];

        foreach ($ranges as $rangeKey => $config) {
            $driver = \DB::connection()->getDriverName();
            if ($driver === 'sqlite') {
                $periodExpression = $config['step'] === 'month'
                    ? "strftime('%Y-%m-01', created_at)"
                    : "strftime('%Y-%m-%d', created_at)";
            } else {
                $periodExpression = $config['step'] === 'month'
                    ? 'DATE_FORMAT(created_at, "%Y-%m-01")'
                    : 'DATE_FORMAT(created_at, "%Y-%m-%d")';
            }


            $collection = $location->locationHistories()
                ->selectRaw("{$periodExpression} as period, SUM(weight_plastik) as plastik, SUM(weight_logam) as logam, SUM(weight_kertas) as kertas, SUM(weight_botolPlastik) as botolPlastik, SUM(weight_kaca) as kaca, SUM(weight_residu) as residu, SUM(weight_plastik + weight_logam + weight_kertas + weight_botolPlastik + weight_kaca + weight_residu) as total_weight")
                ->where('created_at', '>=', $config['start'])
                ->groupByRaw($periodExpression)
                ->orderByRaw('period asc')
                ->get();

            $rows = $collection->mapWithKeys(fn($item) => [(string) $item->period => $item]);

            $labels = [];
            $series = [
                'all' => [],
                'plastik' => [],
                'kertas' => [],
                'logam' => [],
                'kaca' => [],
                'botolPlastik' => [],
                'residu' => [],
            ];

            $cursor = $config['start']->copy();
            while ($cursor->lte($now)) {
                $periodKey = $cursor->format($config['periodFormat']);
                $row = $rows->get($periodKey);
                $labels[] = $cursor->format($config['labelFormat']);
                $series['all'][] = (float) ($row->total_weight ?? 0);
                $series['plastik'][] = (float) ($row->plastik ?? 0);
                $series['kertas'][] = (float) ($row->kertas ?? 0);
                $series['logam'][] = (float) ($row->logam ?? 0);
                $series['kaca'][] = (float) ($row->kaca ?? 0);
                $series['botolPlastik'][] = (float) ($row->botolPlastik ?? 0);
                $series['residu'][] = (float) ($row->residu ?? 0);

                $config['step'] === 'month' ? $cursor->addMonth() : $cursor->addDay();
            }

            $chartData[$rangeKey] = [
                'labels' => $labels,
                'series' => $series,
            ];
        }

        $chartData['labels'] = $chartData['year']['labels'];
        $chartData['series'] = $chartData['year']['series'];

        return $chartData;
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Request $request, $id)
    {
        $location = location::findOrFail($id);
        if ($request->input('action') === 'simpan') {
            $request->validate([
                'location_name' => 'required|string|max:255',
            ]);
            $location->update([
                'location_name' => $request->location_name,
            ]);
            return redirect()->back()->with('success', 'Lokasi berhasil diperbarui!');
        } elseif ($request->input('action') === 'hapus') {
            $location->delete();
            return redirect()->back()->with('success', 'Lokasi berhasil dihapus!');
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, location $location)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(int $id) {}
}
