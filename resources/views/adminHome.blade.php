@include('layout.Admin.header')

<div class="p-4 border border-default border-dashed rounded-base">
    <div>
        <h1 class="mb-4 text-xl font-bold tracking-tight text-heading md:text-2xl lg:text-3xl">Dashboard Admin</h1>
    </div>
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-4 mb-4">
        <a href="/attention-trash">
            @php
                $hasAttention = ($attentionCount ?? 0) > 0;
            @endphp
            <div class="flex items-center h-40 w-min-50 rounded-base {{ $hasAttention ? 'bg-warning' : 'bg-neutral-secondary-soft' }}">
                <div class="grid grid-flow-col grid-rows-3 p-4 justify-between w-full m-3">
                    <div class="col-span-2 row-span-2 content-center">
                        <h1 class="text-3xl font-semibold text-start {{ $hasAttention ? 'text-white' : 'text-heading' }}">
                            {{ $attentionCount ?? 0 }}
                        </h1>
                    </div>
                    <div class="col-span-2">
                        <h1 class="text-sm font-regular text-start {{ $hasAttention ? 'text-white' : 'text-heading' }}">
                            Tempat Sampah
                        </h1>
                    </div>
                    <div class="row-span-3 content-center ml-3">
                        <h1 class="text-lg font-semibold text-end {{ $hasAttention ? 'text-white' : 'text-heading' }}">
                            Perlu Diambil
                        </h1>
                    </div>
                </div>
            </div>
        </a>
        <div class="flex items-center h-40 w-min-50 rounded-base bg-neutral-secondary-soft">
            <div class="grid grid-flow-col grid-rows-3 p-4 justify-between w-full m-3">
                <div class="col-span-2 row-span-2 content-center">
                    <h1 class="text-3xl font-semibold text-start text-heading">
                        {{ $avgResponseTime ?? 0 }}
                    </h1>
                </div>
                <div class="col-span-2">
                    <h1 class="text-sm font-regular text-start text-heading">
                        Menit
                    </h1>
                </div>
                <div class="row-span-3 content-center ml-3">
                    <h1 class="text-lg font-semibold text-end text-heading">
                        Rata-rata Response Pengambilan <br>Bulan Ini
                    </h1>
                </div>
            </div>
        </div>
        <div class="flex items-center h-40 w-min-50 rounded-base bg-neutral-secondary-soft">
            <div class="grid grid-flow-col grid-rows-3 p-4 justify-between w-full m-3">
                <div class="col-span-2 row-span-2 content-center">
                    <div class="text-3xl font-semibold text-start">
                        @if (($trendDirection ?? '') === 'up')
                            <span class="text-warning flex items-center">
                                <svg class="w-6 h-6 me-1" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 5v14m0-14 4 4m-4-4L8 9"/>
                                </svg>
                                {{ $trendText ?? '0%' }}
                            </span>
                        @elseif (($trendDirection ?? '') === 'down')
                            <span class="text-secondary flex items-center">
                                <svg class="w-6 h-6 me-1" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 19V5m0 14-4-4m4 4 4-4"/>
                                </svg>
                                {{ $trendText ?? '0%' }}
                            </span>
                        @else
                            <span class="text-heading">
                                {{ $trendText ?? '0%' }}
                            </span>
                        @endif
                    </div>
                </div>
                <div class="col-span-2">
                    <h1 class="text-sm font-regular text-start text-heading">
                        Tren
                    </h1>
                </div>
                <div class="row-span-3 content-center ml-3">
                    <h1 class="text-lg font-semibold text-end text-heading">
                        Volume Sampah Terkumpul<br>Bulan Lalu
                    </h1>
                </div>
            </div>
        </div>
    </div>

    <div class="w-full bg-neutral-primary-soft border border-default rounded-base shadow-xs p-4 md:p-6 mb-4">
        <div class="flex justify-between items-start">
            <div>
                <h5 id="selected-total" class="text-2xl font-semibold text-heading">
                    {{ number_format(array_sum($areaChartData['year']['series']['all'])) }} kg
                </h5>
                <p class="text-body">Sampah Terkumpul <span id="selected-range-title">1 Tahun Terakhir</span></p>
            </div>
        </div>
        <div id="area-chart"></div>
        <div class="grid grid-cols-1 items-center border-light border-t justify-between">
            <div class="flex flex-wrap justify-between items-center gap-3 pt-4 md:pt-6">
                <div class="flex items-center gap-2">
                    <button id="rangeDropdownButton" data-dropdown-toggle="rangeDropdown"
                        data-dropdown-placement="bottom"
                        class="text-sm font-medium text-body hover:text-heading text-center inline-flex items-center"
                        type="button">
                        <span id="selected-range-label">1 Tahun</span>
                        <svg class="w-4 h-4 ms-1.5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24"
                            height="24" fill="none" viewBox="0 0 24 24">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="m19 9-7 7-7-7" />
                        </svg>
                    </button>
                    <div id="rangeDropdown"
                        class="z-10 hidden bg-neutral-primary-medium border border-default-medium rounded-base shadow-lg w-44">
                        <ul class="p-2 text-sm text-body font-medium" aria-labelledby="rangeDropdownButton">
                            <li>
                                <a href="#" data-range="year"
                                    class="inline-flex items-center w-full p-2 hover:bg-neutral-tertiary-medium hover:text-heading rounded">1
                                    Tahun</a>
                            </li>
                            <li>
                                <a href="#" data-range="month"
                                    class="inline-flex items-center w-full p-2 hover:bg-neutral-tertiary-medium hover:text-heading rounded">1
                                    Bulan</a>
                            </li>
                            <li>
                                <a href="#" data-range="week"
                                    class="inline-flex items-center w-full p-2 hover:bg-neutral-tertiary-medium hover:text-heading rounded">1
                                    Minggu</a>
                            </li>
                        </ul>
                    </div>
                </div>

                <div>
                    <button id="dropdownDefaultButton" data-dropdown-toggle="lastDaysdropdown"
                        data-dropdown-placement="bottom"
                        class="text-sm font-medium text-body hover:text-heading text-center inline-flex items-center"
                        type="button">
                        <span id="selected-type-label">Seluruh Jenis</span>
                        <svg class="w-4 h-4 ms-1.5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24"
                            height="24" fill="none" viewBox="0 0 24 24">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="m19 9-7 7-7-7" />
                        </svg>
                    </button>
                    <div id="lastDaysdropdown"
                        class="z-10 hidden bg-neutral-primary-medium border border-default-medium rounded-base shadow-lg w-44">
                        <ul class="p-2 text-sm text-body font-medium" aria-labelledby="dropdownDefaultButton">
                            <li>
                                <a href="#" data-waste-type="all"
                                    class="inline-flex items-center w-full p-2 hover:bg-neutral-tertiary-medium hover:text-heading rounded">Seluruh
                                    Jenis</a>
                            </li>
                            <li>
                                <a href="#" data-waste-type="plastik"
                                    class="inline-flex items-center w-full p-2 hover:bg-neutral-tertiary-medium hover:text-heading rounded">Plastik</a>
                            </li>
                            <li>
                                <a href="#" data-waste-type="kertas"
                                    class="inline-flex items-center w-full p-2 hover:bg-neutral-tertiary-medium hover:text-heading rounded">Kertas</a>
                            </li>
                            <li>
                                <a href="#" data-waste-type="logam"
                                    class="inline-flex items-center w-full p-2 hover:bg-neutral-tertiary-medium hover:text-heading rounded">Logam</a>
                            </li>
                            <li>
                                <a href="#" data-waste-type="kaca"
                                    class="inline-flex items-center w-full p-2 hover:bg-neutral-tertiary-medium hover:text-heading rounded">Kaca</a>
                            </li>
                            <li>
                                <a href="#" data-waste-type="botolPlastik"
                                    class="inline-flex items-center w-full p-2 hover:bg-neutral-tertiary-medium hover:text-heading rounded">Botol
                                    Plastik</a>
                            </li>
                            <li>
                                <a href="#" data-waste-type="residu"
                                    class="inline-flex items-center w-full p-2 hover:bg-neutral-tertiary-medium hover:text-heading rounded">Residu</a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 mb-4">
        <div class="w-full bg-neutral-primary-soft border border-default rounded-base shadow-xs p-4 md:p-6">
            <div class="flex justify-between items-start">
                <div>
                    <h5 class="text-2xl font-semibold text-heading">
                        Jenis Sampah
                    </h5>
                    <p class="text-body">Per Bulan Ini</p>
                </div>
            </div>

            <!-- Line Chart -->
            <div class="py-6" id="donut-chart"></div>

        </div>
        <div class="w-full bg-neutral-primary-soft border border-default rounded-base shadow-xs p-4 md:p-6">
            <div class="flex justify-between items-start w-full">
                <div class="flex justify-between items-start">
                    <div>
                        <h5 class="text-2xl font-semibold text-heading">
                            Kapasitas Area
                        </h5>
                        <p class="text-body">Saat ini</p>
                    </div>
                </div>
            </div>
            @php
                $sortedLoc = $allLoc->map(function($loc) {
                    $allCap = [
                        $loc->iotMonitors->avg('fill_level_plastik'),
                        $loc->iotMonitors->avg('fill_level_logam'),
                        $loc->iotMonitors->avg('fill_level_kertas'),
                        $loc->iotMonitors->avg('fill_level_botolPlastik'),
                        $loc->iotMonitors->avg('fill_level_kaca'),
                        $loc->iotMonitors->avg('fill_level_residu')
                    ];
                    $filtered = array_filter($allCap, fn($val) => !is_null($val));
                    $loc->average_capacity = count($filtered) > 0 ? array_sum($filtered) / count($filtered) : null;
                    return $loc;
                })->sortByDesc(function($loc) {
                    return $loc->average_capacity ?? -1;
                });
            @endphp
            <div class="max-h-[460px] overflow-y-auto pr-2">
                @foreach ($sortedLoc as $loc)
                    <a href="{{ route('area.detail', $loc->id) }}">
                        <div
                            class="w-full bg-neutral-primary-soft border border-default rounded-base shadow-xs p-4 md:p-6 my-4">
                            <div class="flex justify-between items-start w-full">
                                <div class="flex justify-between items-start">
                                    <h5 class="text-2xl font-semibold text-heading">
                                        {{ $loc->location_name }}
                                    </h5>
                                </div>
                                <div>
                                    <?php
                                    $average = $loc->average_capacity;
                                    ?>
                                    <h5 class="text-4xl font-thin text-heading tabular-nums">
                                        {{ $average !== null ? number_format($average, 0) . '%' : 'N/A' }}</h5>
                                </div>
                            </div>
                            <div>
                                <div class="w-full bg-neutral-secondary-soft rounded-base h-4 mt-4">
                                    <div class="rounded-base h-4
                                    {{ $average !== null && $average > 80 ? 'bg-warning' : 'bg-secondary' }}
                                    "
                                        style="width: {{ $average !== null ? $average : 0 }}%"></div>
                                </div>
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </div>

    @include('layout.Admin.footer')

    <script>
        // Get the CSS variable --color-brand and convert it to hex for ApexCharts
        const getBrandColor = () => {
            // Get the computed style of the document's root element
            const computedStyle = getComputedStyle(document.documentElement);

            // Get the value of the --color-brand CSS variable
            return computedStyle.getPropertyValue('--color-primary').trim() || "#1447E6";
        };

        const getBrandSecondaryColor = () => {
            const computedStyle = getComputedStyle(document.documentElement);
            return computedStyle.getPropertyValue('--color-secondary').trim() || "#1447E6";
        };

        const getBrandTertiaryColor = () => {
            const computedStyle = getComputedStyle(document.documentElement);
            return computedStyle.getPropertyValue('--color-tertiary').trim() || "#1447E6";
        };

        const getBrand4Color = () => {
            const computedStyle = getComputedStyle(document.documentElement);
            return computedStyle.getPropertyValue('--color-brand-strong').trim() || "#1447E6";
        };

        const getBrand5Color = () => {
            const computedStyle = getComputedStyle(document.documentElement);
            return computedStyle.getPropertyValue('--color-brand-medium').trim() || "#1447E6";
        };
        const getBrand6Color = () => {
            const computedStyle = getComputedStyle(document.documentElement);
            return computedStyle.getPropertyValue('--color-brand').trim() || "#1447E6";
        };

        const getNeutralPrimaryColor = () => {
            const computedStyle = getComputedStyle(document.documentElement);
            return computedStyle.getPropertyValue('--color-neutral-primary').trim() || "#1447E6";
        };


        const brandColor = getBrandColor();
        const brandSecondaryColor = getBrandSecondaryColor();
        const brandTertiaryColor = getBrandTertiaryColor();
        const brand4Color = getBrand4Color();
        const brand5Color = getBrand5Color();
        const brand6Color = getBrand6Color();
        const neutralPrimaryColor = getNeutralPrimaryColor();

        const chartData = @json($areaChartData);
        const wasteTypeLabels = @json($wasteTypeLabels);
        let selectedRange = 'year';
        let selectedType = 'all';

        const getAreaChartOptions = (typeKey = 'all', rangeKey = selectedRange) => {
            const labels = chartData[rangeKey]?.labels || [];
            const values = chartData[rangeKey]?.series?.[typeKey] || [];
            return {
                chart: {
                    height: "100%",
                    maxWidth: "100%",
                    type: "area",
                    fontFamily: "Inter, sans-serif",
                    dropShadow: {
                        enabled: false,
                    },
                    toolbar: {
                        show: false,
                    },
                },
                tooltip: {
                    enabled: true,
                    x: {
                        show: false,
                    },
                },
                fill: {
                    type: "gradient",
                    gradient: {
                        opacityFrom: 0.55,
                        opacityTo: 0,
                        shade: brandColor,
                        gradientToColors: [brandColor],
                    },
                },
                dataLabels: {
                    enabled: false,
                },
                stroke: {
                    width: 6,
                },
                grid: {
                    show: false,
                    strokeDashArray: 4,
                    padding: {
                        left: 2,
                        right: 2,
                        top: 0
                    },
                },
                series: [{
                    name: wasteTypeLabels[typeKey] || "Sampah terkumpul",
                    data: values,
                    color: brandColor,
                }, ],
                xaxis: {
                    categories: labels,
                    labels: {
                        show: false,
                    },
                    axisBorder: {
                        show: false,
                    },
                    axisTicks: {
                        show: false,
                    },
                },
                yaxis: {
                    show: false,
                    labels: {
                        formatter: function(value) {
                            const formatedValue = new Intl.NumberFormat().format(value);
                            return formatedValue + " kg"
                        },
                    },
                },
            }
        }

        let areaChart = null;

        const updateAreaChart = (typeKey = selectedType, rangeKey = selectedRange) => {
            const values = chartData[rangeKey]?.series?.[typeKey] || [];
            const totalValue = values.reduce((sum, value) => sum + Number(value || 0), 0);
            const selectedLabel = wasteTypeLabels[typeKey] || 'Seluruh Jenis';
            const selectedRangeLabel = {
                year: '1 Tahun',
                month: '1 Bulan',
                week: '1 Minggu'
            } [rangeKey] || '1 Tahun';
            const selectedRangeTitle = {
                year: '1 Tahun Terakhir',
                month: '1 Bulan Terakhir',
                week: '1 Minggu Terakhir'
            } [rangeKey] || '1 Tahun Terakhir';

            const totalElement = document.getElementById('selected-total');
            const labelElement = document.getElementById('selected-type-label');
            const rangeLabelElement = document.getElementById('selected-range-label');
            const rangeTitleElement = document.getElementById('selected-range-title');

            if (totalElement) {
                totalElement.textContent = `${new Intl.NumberFormat().format(totalValue)} kg`;
            }

            if (labelElement) {
                labelElement.textContent = selectedLabel;
            }

            if (rangeLabelElement) {
                rangeLabelElement.textContent = selectedRangeLabel;
            }

            if (rangeTitleElement) {
                rangeTitleElement.textContent = selectedRangeTitle;
            }

            if (!document.getElementById('area-chart') || typeof ApexCharts === 'undefined') {
                return;
            }

            if (areaChart) {
                areaChart.updateOptions(getAreaChartOptions(typeKey, rangeKey), false, true);
                return;
            }

            areaChart = new ApexCharts(document.getElementById('area-chart'), getAreaChartOptions(typeKey, rangeKey));
            areaChart.render();
        };

        document.querySelectorAll('[data-waste-type]').forEach((item) => {
            item.addEventListener('click', (event) => {
                event.preventDefault();
                selectedType = item.getAttribute('data-waste-type') || 'all';
                updateAreaChart(selectedType, selectedRange);
            });
        });

        document.querySelectorAll('[data-range]').forEach((item) => {
            item.addEventListener('click', (event) => {
                event.preventDefault();
                selectedRange = item.getAttribute('data-range') || 'year';
                updateAreaChart(selectedType, selectedRange);
            });
        });

        updateAreaChart('all', 'year');


        const getChartOptions = () => {
            return {
                series: [{{ $currentMonth_Comp->plastik }}, {{ $currentMonth_Comp->kertas }},
                    {{ $currentMonth_Comp->logam }}, {{ $currentMonth_Comp->kaca }},
                    {{ $currentMonth_Comp->botolPlastik }}, {{ $currentMonth_Comp->residu }}
                ],
                colors: [brandColor, brandSecondaryColor, brandTertiaryColor, brand4Color, brand5Color, brand6Color],
                chart: {
                    height: 320,
                    width: "100%",
                    type: "donut",
                },
                stroke: {
                    colors: ["transparent"],
                    lineCap: "",
                },
                plotOptions: {
                    pie: {
                        donut: {
                            labels: {
                                show: true,
                                name: {
                                    show: true,
                                    fontFamily: "Inter, sans-serif",
                                    offsetY: 20,
                                },
                                total: {
                                    showAlways: true,
                                    show: true,
                                    label: "Sampah Terkumpul",
                                    // fontFamily: "Inter, sans-serif",
                                    formatter: function(w) {
                                        const sum = w.globals.seriesTotals.reduce((a, b) => {
                                            return a + b
                                        }, 0)
                                        const formatedValue = new Intl.NumberFormat().format(sum);
                                        return formatedValue + " kg"
                                    },
                                },
                                value: {
                                    show: true,
                                    // fontFamily: "Inter, sans-serif",
                                    offsetY: -20,
                                    formatter: function(value) {
                                        const formatedValue = new Intl.NumberFormat().format(value);
                                        return formatedValue + " kg"
                                    },
                                },
                            },
                            size: "80%",
                        },
                    },
                },
                grid: {
                    padding: {
                        top: -2,
                    },
                },
                labels: ["Plastik", "Kertas", "Logam", "Kaca", "Botol Plastik", "Residu"],
                dataLabels: {
                    enabled: false,
                },
                legend: {
                    position: "bottom",
                    fontFamily: "Inter, sans-serif",
                },
                yaxis: {
                    labels: {
                        formatter: function(value) {
                            const formatedValue = new Intl.NumberFormat().format(value);
                            return formatedValue + " kg"
                        },
                    },
                },
                xaxis: {
                    labels: {
                        formatter: function(value) {
                            const formatedValue = new Intl.NumberFormat().format(value);
                            return formatedValue + " kg"
                        },
                    },
                    axisTicks: {
                        show: false,
                    },
                    axisBorder: {
                        show: false,
                    },
                },
            }
        }

        if (document.getElementById("donut-chart") && typeof ApexCharts !== 'undefined') {
            const chart2 = new ApexCharts(document.getElementById("donut-chart"), getChartOptions());
            chart2.render();
        }
    </script>
