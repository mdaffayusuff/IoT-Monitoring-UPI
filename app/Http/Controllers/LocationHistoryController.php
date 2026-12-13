<?php

namespace App\Http\Controllers;

use App\Models\location_history;
use App\Models\location;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class LocationHistoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $collection_history = location_history::all();
        $isSqlite = \Illuminate\Support\Facades\DB::connection()->getDriverName() === 'sqlite';
        $yearGroup = $isSqlite ? "strftime('%Y-%m-01', created_at)" : 'DATE_FORMAT(created_at, "%Y-%m-01")';

        $areaChartData = $this->buildAreaChartData();
        $collection_LastYear = location_history::selectRaw("$yearGroup as created_at, SUM(weight_plastik) as plastik, SUM(weight_logam) as logam, SUM(weight_kertas) as kertas, SUM(weight_botolPlastik) as botolPlastik, SUM(weight_kaca) as kaca, SUM(weight_residu) as residu, SUM(weight_plastik + weight_logam + weight_kertas + weight_botolPlastik + weight_kaca + weight_residu) as total_weight")
            ->groupByRaw($yearGroup)
            ->orderByRaw('created_at desc')
            ->limit(12)
            ->get();

        $formated_date = $areaChartData['year']['labels'];

        $currentMonth_Comp = location_history::selectRaw('SUM(weight_plastik) as plastik, SUM(weight_logam) as logam, SUM(weight_kertas) as kertas, SUM(weight_botolPlastik) as botolPlastik, SUM(weight_kaca) as kaca, SUM(weight_residu) as residu')
            ->whereMonth('created_at', Carbon::now()->month)
            ->whereYear('created_at', Carbon::now()->year)
            ->first();

        $monthlySeries = $areaChartData['year']['series'];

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
        $top3Locations = location::monthlyResiduRankings($lastMonth)->take(3);
        $monthNames = [
            1 => 'Januari',
            2 => 'Februari',
            3 => 'Maret',
            4 => 'April',
            5 => 'Mei',
            6 => 'Juni',
            7 => 'Juli',
            8 => 'Agustus',
            9 => 'September',
            10 => 'Oktober',
            11 => 'November',
            12 => 'Desember'
        ];
        $lastMonthName = $monthNames[$lastMonth->month];

        $twoMonthsAgo = Carbon::now()->subMonths(2);
        $twoMonthsAgoName = $monthNames[$twoMonthsAgo->month];

        $lastMonthTotals = location_history::whereYear('created_at', $lastMonth->year)
            ->whereMonth('created_at', $lastMonth->month)
            ->selectRaw('SUM(weight_plastik) as plastik, SUM(weight_logam) as logam, SUM(weight_kertas) as kertas, SUM(weight_botolPlastik) as botolPlastik, SUM(weight_kaca) as kaca, SUM(weight_residu) as residu')
            ->first();

        $twoMonthsAgoTotals = location_history::whereYear('created_at', $twoMonthsAgo->year)
            ->whereMonth('created_at', $twoMonthsAgo->month)
            ->selectRaw('SUM(weight_plastik) as plastik, SUM(weight_logam) as logam, SUM(weight_kertas) as kertas, SUM(weight_botolPlastik) as botolPlastik, SUM(weight_kaca) as kaca, SUM(weight_residu) as residu')
            ->first();

        $wasteTypes = ['plastik', 'logam', 'kertas', 'botolPlastik', 'kaca', 'residu'];
        $comparisonData = [];

        $lastMonthAll = 0.0;
        $twoMonthsAgoAll = 0.0;

        foreach ($wasteTypes as $type) {
            $lastVol = (float)($lastMonthTotals?->{$type} ?? 0);
            $twoVol = (float)($twoMonthsAgoTotals?->{$type} ?? 0);

            $lastMonthAll += $lastVol;
            $twoMonthsAgoAll += $twoVol;

            $pctChange = 0.0;
            if ($twoVol > 0) {
                $pctChange = (($lastVol - $twoVol) / $twoVol) * 100;
            } elseif ($lastVol > 0) {
                $pctChange = 100.0;
            }

            $comparisonData[$type] = [
                'last_month' => $lastVol,
                'two_months_ago' => $twoVol,
                'percentage' => $pctChange,
            ];
        }

        $pctChangeAll = 0.0;
        if ($twoMonthsAgoAll > 0) {
            $pctChangeAll = (($lastMonthAll - $twoMonthsAgoAll) / $twoMonthsAgoAll) * 100;
        } elseif ($lastMonthAll > 0) {
            $pctChangeAll = 100.0;
        }

        $comparisonData['all'] = [
            'last_month' => $lastMonthAll,
            'two_months_ago' => $twoMonthsAgoAll,
            'percentage' => $pctChangeAll,
        ];

        return view('publicHome', compact(
            'collection_history',
            'collection_LastYear',
            'formated_date',
            'currentMonth_Comp',
            'monthlySeries',
            'wasteTypeLabels',
            'areaChartData',
            'top3Locations',
            'lastMonthName',
            'twoMonthsAgoName',
            'comparisonData'
        ));
    }

    public function admin()
    {
        $collection_history = location_history::all();
        $isSqlite = \Illuminate\Support\Facades\DB::connection()->getDriverName() === 'sqlite';
        $yearGroup = $isSqlite ? "strftime('%Y-%m-01', created_at)" : 'DATE_FORMAT(created_at, "%Y-%m-01")';

        $areaChartData = $this->buildAreaChartData();
        $collection_LastYear = location_history::selectRaw("$yearGroup as created_at, SUM(weight_plastik) as plastik, SUM(weight_logam) as logam, SUM(weight_kertas) as kertas, SUM(weight_botolPlastik) as botolPlastik, SUM(weight_kaca) as kaca, SUM(weight_residu) as residu, SUM(weight_plastik + weight_logam + weight_kertas + weight_botolPlastik + weight_kaca + weight_residu) as total_weight")
            ->groupByRaw($yearGroup)
            ->orderByRaw('created_at desc')
            ->limit(12)
            ->get();

        $formated_date = $areaChartData['year']['labels'];

        $currentMonth_Comp = location_history::selectRaw('SUM(weight_plastik) as plastik, SUM(weight_logam) as logam, SUM(weight_kertas) as kertas, SUM(weight_botolPlastik) as botolPlastik, SUM(weight_kaca) as kaca, SUM(weight_residu) as residu')
            ->whereMonth('created_at', Carbon::now()->month)
            ->whereYear('created_at', Carbon::now()->year)
            ->first();

        $allLoc = location::with('iotMonitors')->get();

        $monthlySeries = $areaChartData['year']['series'];

        $wasteTypeLabels = [
            'all' => 'Seluruh Jenis',
            'plastik' => 'Plastik',
            'kertas' => 'Kertas',
            'logam' => 'Logam',
            'kaca' => 'Kaca',
            'botolPlastik' => 'Botol Plastik',
            'residu' => 'Residu',
        ];

        $attentionCount = \App\Models\IotMonitor::whereIn('status', ['Perlu Diambil', 'Sudah Ditugaskan'])->count();

        $lastMonth = Carbon::now()->subMonth();
        $twoMonthsAgo = Carbon::now()->subMonths(2);

        $lastMonthWeight = location_history::whereYear('created_at', $lastMonth->year)
            ->whereMonth('created_at', $lastMonth->month)
            ->selectRaw('SUM(weight_plastik + weight_logam + weight_kertas + weight_botolPlastik + weight_kaca + weight_residu) as total')
            ->value('total') ?? 0;

        $twoMonthsAgoWeight = location_history::whereYear('created_at', $twoMonthsAgo->year)
            ->whereMonth('created_at', $twoMonthsAgo->month)
            ->selectRaw('SUM(weight_plastik + weight_logam + weight_kertas + weight_botolPlastik + weight_kaca + weight_residu) as total')
            ->value('total') ?? 0;

        $trendDirection = 'neutral';
        $trendVal = 0;

        if ($twoMonthsAgoWeight > 0) {
            $percentChange = (($lastMonthWeight - $twoMonthsAgoWeight) / $twoMonthsAgoWeight) * 100;
            $trendVal = abs($percentChange);
            if ($percentChange > 0) {
                $trendDirection = 'up';
            } elseif ($percentChange < 0) {
                $trendDirection = 'down';
            }
        } else {
            if ($lastMonthWeight > 0) {
                $trendVal = 100;
                $trendDirection = 'up';
            }
        }

        $trendText = number_format($trendVal, 0) . '%';

        $avgResponseTime = round(location_history::whereNotNull('response_time')
            ->where('response_time', '>', 0)
            ->whereMonth('created_at', Carbon::now()->month)
            ->whereYear('created_at', Carbon::now()->year)
            ->avg('response_time') ?? 0, 0);

        return view('adminHome', compact('collection_history', 'collection_LastYear', 'formated_date', 'currentMonth_Comp', 'allLoc', 'monthlySeries', 'wasteTypeLabels', 'areaChartData', 'attentionCount', 'trendText', 'trendDirection', 'avgResponseTime'));
    }

    private function buildAreaChartData(): array
    {
        $now = Carbon::now();
        $baseQuery = location_history::query();

        $isSqlite = \Illuminate\Support\Facades\DB::connection()->getDriverName() === 'sqlite';
        $yearGroup = $isSqlite ? "strftime('%Y-%m-01', created_at)" : 'DATE_FORMAT(created_at, "%Y-%m-01")';
        $dayGroup = $isSqlite ? "strftime('%Y-%m-%d', created_at)" : 'DATE_FORMAT(created_at, "%Y-%m-%d")';

        $ranges = [
            'year' => [
                'start' => $now->copy()->subYear()->startOfMonth(),
                'groupBy' => $yearGroup,
                'labelFormat' => 'M Y',
                'period' => 'month',
            ],
            'month' => [
                'start' => $now->copy()->subMonth()->startOfDay(),
                'groupBy' => $dayGroup,
                'labelFormat' => 'd M',
                'period' => 'day',
            ],
            'week' => [
                'start' => $now->copy()->subWeek()->startOfDay(),
                'groupBy' => $dayGroup,
                'labelFormat' => 'd M',
                'period' => 'day',
            ],
        ];

        $chartData = [];

        foreach ($ranges as $rangeKey => $range) {
            $collection = (clone $baseQuery)
                ->selectRaw("{$range['groupBy']} as period, SUM(weight_plastik) as plastik, SUM(weight_logam) as logam, SUM(weight_kertas) as kertas, SUM(weight_botolPlastik) as botolPlastik, SUM(weight_kaca) as kaca, SUM(weight_residu) as residu, SUM(weight_plastik + weight_logam + weight_kertas + weight_botolPlastik + weight_kaca + weight_residu) as total_weight")
                ->where('created_at', '>=', $range['start'])
                ->groupByRaw($range['groupBy'])
                ->orderByRaw('period asc')
                ->get();

            $rows = $collection->mapWithKeys(function ($item) {
                return [(string) $item->period => $item];
            });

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

            $cursor = $range['start']->copy();
            while ($cursor->lte($now)) {
                $row = $rows->get($cursor->format($rangeKey === 'year' ? 'Y-m-01' : 'Y-m-d'));
                $labels[] = $cursor->format($range['labelFormat']);
                $series['all'][] = (float) ($row->total_weight ?? 0);
                $series['plastik'][] = (float) ($row->plastik ?? 0);
                $series['kertas'][] = (float) ($row->kertas ?? 0);
                $series['logam'][] = (float) ($row->logam ?? 0);
                $series['kaca'][] = (float) ($row->kaca ?? 0);
                $series['botolPlastik'][] = (float) ($row->botolPlastik ?? 0);
                $series['residu'][] = (float) ($row->residu ?? 0);

                $cursor = $range['period'] === 'month' ? $cursor->addMonth() : $cursor->addDay();
            }

            $chartData[$rangeKey] = [
                'labels' => $labels,
                'series' => $series,
            ];
        }

        return $chartData;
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
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(location_history $location_history)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(location_history $location_history)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, location_history $location_history)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(location_history $location_history)
    {
        //
    }
}
