@include('layout.header')

<div class="max-w-screen-xl mx-auto px-4">


    <div class="p-4 border border-default border-dashed rounded-base mt-20">


        <div class="flex items-center mb-6">
            <button type="button"
                class="flex items-center text-white bg-brand box-border border border-transparent hover:bg-brand-strong focus:ring-4 focus:ring-brand-medium shadow-xs font-medium leading-5 rounded-full text-sm px-4 py-2.5 focus:outline-none"
                onclick="window.location.href='{{ route('area.public') }}'">
                <svg class="w-6 h-6 text-gray-80" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24"
                    height="24" fill="none" viewBox="0 0 24 24">
                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="m15 19-7-7 7-7" />
                </svg>
                <h2 class="text-xl font-semibold text-white ms-3">Kembali</h2>
            </button>

        </div>

        <section class="bg-neutral-primary">
            <div class="py-8 px-4 mx-auto max-w-screen-2xl text-center lg:py-16">
                <h1 class="mb-6 text-xl font-bold tracking-tighter text-heading md:text-3xl lg:text-4xl">
                    {{ $location_device->location_name }}</h1>

            </div>


        </section>

        <div class="flex w-full flex-col lg:flex-row mb-4">

            <div
                class="w-full bg-neutral-primary-soft border border-default rounded-base shadow-xs p-4 md:p-6 mb-4 lg:mb-0 mr-0 lg:mr-4 flex items-center justify-between transition-all duration-300 hover:shadow-md hover:border-brand/40">
                <div class="flex items-center space-x-4">
                    @if(is_null($rank))
                        <div class="p-3 bg-neutral-secondary-soft text-body rounded-full flex items-center justify-center">
                            <span class="material-symbols-outlined text-3xl">info</span>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-body uppercase tracking-wider">Peringkat Pemilahan</p>
                            <h3 class="text-lg font-bold text-heading mt-1">
                                Belum dapat melakukan penghitungan.
                            </h3>
                            <p class="mt-3 text-sm font-medium text-body bg-neutral-secondary-soft/50 border-l-4 border-default pl-3 py-1.5 rounded-r-md">
                                {{ $encouragement }}
                            </p>
                        </div>
                    @else
                        <div class="p-3 bg-brand/10 text-brand rounded-full flex items-center justify-center">
                            <span class="material-symbols-outlined text-3xl font-semibold">leaderboard</span>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-body uppercase tracking-wider">Peringkat Pemilahan</p>
                            <h3 class="text-2xl font-bold text-heading mt-1">
                                Peringkat #{{ $rank }} <span class="text-sm font-normal text-body">dari {{ $totalAreas }} wilayah</span>
                            </h3>
                            <p class="text-xs text-body mt-2">
                                Berdasarkan minimalisasi sampah residu bulan <strong>{{ $lastMonthName }}</strong> ({{ number_format($lastMonthWeight, 1) }} kg residu).
                            </p>
                            <p class="mt-3 text-sm font-semibold text-brand bg-brand/5 border-l-4 border-brand pl-3 py-1.5 rounded-r-md">
                                {{ $encouragement }}
                            </p>
                        </div>
                    @endif
                </div>
            </div>


            <div class="w-full bg-neutral-primary-soft border border-default rounded-base shadow-xs p-4 md:p-6 flex items-center justify-between transition-all duration-300 hover:shadow-md hover:border-brand/40">
                <div class="flex items-center space-x-4">
                    @if(is_null($reductionPercentage))
                        <div class="p-3 bg-neutral-secondary-soft text-body rounded-full flex items-center justify-center">
                            <span class="material-symbols-outlined text-3xl">trending_flat</span>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-body uppercase tracking-wider">Reduksi Sampah Residu</p>
                            <h3 class="text-2xl font-bold text-heading mt-1">-</h3>
                            <p class="text-xs text-body mt-2">Data residu pembanding bulan {{ $twoMonthsAgoName }} tidak tersedia</p>
                        </div>
                    @else
                        @if($reductionPercentage >= 0)
                            <div class="p-3 bg-emerald-500/10 text-emerald-500 rounded-full flex items-center justify-center">
                                <span class="material-symbols-outlined text-3xl font-semibold">trending_down</span>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-body uppercase tracking-wider">Reduksi Sampah Residu</p>
                                <h3 class="text-2xl font-bold text-emerald-500 mt-1">
                                    Berkurang {{ number_format($reductionPercentage, 1) }}%
                                </h3>
                                <p class="text-xs text-body mt-2">
                                    Sampah residu berkurang dibanding {{ $twoMonthsAgoName }} ({{ number_format($twoMonthsAgoWeight, 1) }} kg ke {{ number_format($lastMonthWeight, 1) }} kg)
                                </p>
                            </div>
                        @else
                            <div class="p-3 bg-rose-500/10 text-rose-500 rounded-full flex items-center justify-center">
                                <span class="material-symbols-outlined text-3xl font-semibold">trending_up</span>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-body uppercase tracking-wider">Reduksi Sampah Residu</p>
                                <h3 class="text-2xl font-bold text-rose-500 mt-1">
                                    Meningkat {{ number_format(abs($reductionPercentage), 1) }}%
                                </h3>
                                <p class="text-xs text-body mt-2">
                                    Sampah residu meningkat dibanding {{ $twoMonthsAgoName }} ({{ number_format($twoMonthsAgoWeight, 1) }} kg ke {{ number_format($lastMonthWeight, 1) }} kg)
                                </p>
                            </div>
                        @endif
                    @endif
                </div>
            </div>

        </div>
        
        <div class="flex w-full flex-col lg:flex-row">

            <div
                class="w-full bg-neutral-primary-soft border border-default rounded-base shadow-xs p-4 md:p-6 mb-4 mr-4">
                <div class="flex flex-wrap justify-between items-start gap-2">
                    <div>
                        <h5 id="selected-total" class="text-2xl font-semibold text-heading">
                            {{ number_format(array_sum($areaChartData['year']['series']['residu'] ?? [])) }} kg
                        </h5>
                        <p id="selected-range-title" class="text-body">Sampah Residu Terkumpul 1 Tahun Terakhir</p>
                    </div>
                    <span id="area-focus-badge" class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-semibold bg-amber-50 text-amber-700 border border-amber-200">
                        Fokus Pemilahan: Residu
                    </span>
                </div>
                <div id="area-chart"></div>
                <div class="grid grid-cols-1 items-center border-light border-t justify-between">
                    <div class="flex flex-wrap items-center justify-between gap-3 pt-4 md:pt-6">
                        <div class="relative">
                            <button id="rangeDropdownButton" data-range-dropdown="rangeDropdown"
                                class="text-sm font-medium text-body hover:text-heading text-center inline-flex items-center"
                                type="button">
                                <span id="selected-range-label">1 Tahun</span>
                                <svg class="w-4 h-4 ms-1.5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                                    width="24" height="24" fill="none" viewBox="0 0 24 24">
                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                        stroke-width="2" d="m19 9-7 7-7-7" />
                                </svg>
                            </button>
                            <div id="rangeDropdown"
                                class="z-10 hidden absolute left-0 top-full mt-2 bg-neutral-primary-medium border border-default-medium rounded-base shadow-lg w-40">
                                <ul class="p-2 text-sm text-body font-medium" aria-labelledby="rangeDropdownButton">
                                    <li><button type="button" data-range="year"
                                            class="inline-flex items-center w-full p-2 hover:bg-neutral-tertiary-medium hover:text-heading rounded">1
                                            Tahun</button></li>
                                    <li><button type="button" data-range="month"
                                            class="inline-flex items-center w-full p-2 hover:bg-neutral-tertiary-medium hover:text-heading rounded">1
                                            Bulan</button></li>
                                    <li><button type="button" data-range="week"
                                            class="inline-flex items-center w-full p-2 hover:bg-neutral-tertiary-medium hover:text-heading rounded">1
                                            Minggu</button></li>
                                </ul>
                            </div>
                        </div>
                        <div class="relative">
                            <button id="dropdownDefaultButton" data-dropdown-toggle="lastDaysdropdown"
                                data-dropdown-placement="bottom"
                                class="text-sm font-medium text-body hover:text-heading text-center inline-flex items-center"
                                type="button">
                                <span id="selected-type-label">Residu</span>
                                <svg class="w-4 h-4 ms-1.5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                                    width="24" height="24" fill="none" viewBox="0 0 24 24">
                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                        stroke-width="2" d="m19 9-7 7-7-7" />
                                </svg>
                            </button>
                            <div id="lastDaysdropdown"
                                class="z-10 hidden absolute right-0 top-full mt-2 bg-neutral-primary-medium border border-default-medium rounded-base shadow-lg w-44">
                                <ul class="p-2 text-sm text-body font-medium" aria-labelledby="dropdownDefaultButton">
                                    <li>
                                        <button type="button" data-waste-type="residu"
                                            class="inline-flex items-center w-full p-2 hover:bg-neutral-tertiary-medium hover:text-heading rounded">Residu</button>
                                    </li>
                                    <li>
                                        <button type="button" data-waste-type="all"
                                            class="inline-flex items-center w-full p-2 hover:bg-neutral-tertiary-medium hover:text-heading rounded">Seluruh
                                            Jenis</button>
                                    </li>
                                    <li>
                                        <button type="button" data-waste-type="plastik"
                                            class="inline-flex items-center w-full p-2 hover:bg-neutral-tertiary-medium hover:text-heading rounded">Plastik</button>
                                    </li>
                                    <li>
                                        <button type="button" data-waste-type="kertas"
                                            class="inline-flex items-center w-full p-2 hover:bg-neutral-tertiary-medium hover:text-heading rounded">Kertas</button>
                                    </li>
                                    <li>
                                        <button type="button" data-waste-type="logam"
                                            class="inline-flex items-center w-full p-2 hover:bg-neutral-tertiary-medium hover:text-heading rounded">Logam</button>
                                    </li>
                                    <li>
                                        <button type="button" data-waste-type="kaca"
                                            class="inline-flex items-center w-full p-2 hover:bg-neutral-tertiary-medium hover:text-heading rounded">Kaca</button>
                                    </li>
                                    <li>
                                        <button type="button" data-waste-type="botolPlastik"
                                            class="inline-flex items-center w-full p-2 hover:bg-neutral-tertiary-medium hover:text-heading rounded">Botol
                                            Plastik</button>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>


            <div class="w-full bg-neutral-primary-soft border border-default rounded-base shadow-xs p-4 md:p-6 mb-4">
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

        </div>

        <div class="w-full bg-neutral-primary-soft border border-default rounded-base shadow-xs p-4 md:p-6 mb-4">
            <div class="flex justify-between items-start mb-4">
                <div>
                    <h5 class="text-2xl font-semibold text-heading">
                        Overview
                    </h5>
                    <p class="text-body">Tempat Sampah</p>
                </div>
            </div>
            <div class="relative overflow-x-auto bg-neutral-primary-soft shadow-xs rounded-base border border-default">
                <table class="w-full text-sm text-left rtl:text-right text-body">
                    <thead class="bg-neutral-secondary-soft border-b border-default">
                        <tr>
                            <th scope="col" class="px-6 py-3 font-medium">
                                Nama Tempat Sampah
                            </th>
                            <th scope="col" class="px-6 py-3 font-medium">
                                Plastik
                            </th>
                            <th scope="col" class="px-6 py-3 font-medium">
                                Logam
                            </th>
                            <th scope="col" class="px-6 py-3 font-medium">
                                Kertas
                            </th>
                            <th scope="col" class="px-6 py-3 font-medium">
                                Botol Plastik
                            </th>
                            <th scope="col" class="px-6 py-3 font-medium">
                                Kaca
                            </th>
                            <th scope="col" class="px-6 py-3 font-medium">
                                Residu
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($location_device->IotMonitors as $iotMonitor)
                            <tr class="odd:bg-neutral-primary even:bg-neutral-secondary-soft border-b border-default">
                                <th scope="row" class="px-6 py-4 font-medium text-heading whitespace-nowrap">
                                    <h1 class="mb-2">{{ $iotMonitor->device_name }}</h1>
                                    <span
                                        class="inline-flex items-center bg-success-soft border border-success-subtle text-fg-success-strong text-xs font-medium px-1.5 py-0.5 rounded-sm mb-2">
                                        <span class="w-2 h-2 me-1 bg-success rounded-full"></span>
                                        {{ $iotMonitor->updated_at->diffForHumans() }}
                                    </span>
                                </th>

                                <td
                                    class="px-6 py-4
                        {{ $iotMonitor->fill_level_plastik !== null && $iotMonitor->fill_level_plastik >= 80 ? 'text-warning' : '' }}
                        ">
                                    {{ $iotMonitor->fill_level_plastik !== null ? $iotMonitor->fill_level_plastik . '%' : 'N/A' }}
                                </td>
                                <td
                                    class="px-6 py-4
                        {{ $iotMonitor->fill_level_kertas !== null && $iotMonitor->fill_level_kertas >= 80 ? 'text-warning' : '' }}
                        ">
                                    {{ $iotMonitor->fill_level_kertas !== null ? $iotMonitor->fill_level_kertas . '%' : 'N/A' }}
                                </td>
                                <td
                                    class="px-6 py-4
                        {{ $iotMonitor->fill_level_logam !== null && $iotMonitor->fill_level_logam >= 80 ? 'text-warning' : '' }}
                        ">
                                    {{ $iotMonitor->fill_level_logam !== null ? $iotMonitor->fill_level_logam . '%' : 'N/A' }}
                                </td>
                                <td
                                    class="px-6 py-4
                        {{ $iotMonitor->fill_level_botolPlastik !== null && $iotMonitor->fill_level_botolPlastik >= 80 ? 'text-warning' : '' }}
                        ">
                                    {{ $iotMonitor->fill_level_botolPlastik !== null ? $iotMonitor->fill_level_botolPlastik . '%' : 'N/A' }}
                                </td>
                                <td
                                    class="px-6 py-4
                        {{ $iotMonitor->fill_level_kaca !== null && $iotMonitor->fill_level_kaca >= 80 ? 'text-warning' : '' }}
                        ">
                                    {{ $iotMonitor->fill_level_kaca !== null ? $iotMonitor->fill_level_kaca . '%' : 'N/A' }}
                                </td>
                                <td
                                    class="px-6 py-4
                        {{ $iotMonitor->fill_level_residu !== null && $iotMonitor->fill_level_residu >= 80 ? 'text-warning' : '' }}
                        ">
                                    {{ $iotMonitor->fill_level_residu !== null ? $iotMonitor->fill_level_residu . '%' : 'N/A' }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@include('layout.footer')

<script>
    const getBrandColor = () => {
        const computedStyle = getComputedStyle(document.documentElement);
        return computedStyle.getPropertyValue('--color-primary').trim() || '#1447E6';
    };

    const getBrandSecondaryColor = () => {
        const computedStyle = getComputedStyle(document.documentElement);
        return computedStyle.getPropertyValue('--color-secondary').trim() || '#1447E6';
    };

    const getBrandTertiaryColor = () => {
        const computedStyle = getComputedStyle(document.documentElement);
        return computedStyle.getPropertyValue('--color-tertiary').trim() || '#1447E6';
    };

    const getBrand4Color = () => {
        const computedStyle = getComputedStyle(document.documentElement);
        return computedStyle.getPropertyValue('--color-brand-strong').trim() || '#1447E6';
    };

    const getBrand5Color = () => {
        const computedStyle = getComputedStyle(document.documentElement);
        return computedStyle.getPropertyValue('--color-brand-medium').trim() || '#1447E6';
    };

    const getBrand6Color = () => {
        const computedStyle = getComputedStyle(document.documentElement);
        return computedStyle.getPropertyValue('--color-brand').trim() || '#1447E6';
    };

    const brandColor = getBrandColor();
    const brandSecondaryColor = getBrandSecondaryColor();
    const brandTertiaryColor = getBrandTertiaryColor();
    const fourthColor = getBrand4Color();
    const fifthColor = getBrand5Color();
    const sixthColor = getBrand6Color();

    const chartData = @json($areaChartData ?? ['labels' => [], 'series' => []]);
    const wasteTypeLabels = @json($wasteTypeLabels ?? ['all' => 'Seluruh Jenis']);
    const dropdownButton = document.getElementById('dropdownDefaultButton');
    const dropdownMenu = document.getElementById('lastDaysdropdown');
    const rangeDropdownButton = document.getElementById('rangeDropdownButton');
    const rangeDropdownMenu = document.getElementById('rangeDropdown');
    const selectedTypeLabel = document.getElementById('selected-type-label');
    const selectedRangeLabel = document.getElementById('selected-range-label');
    const selectedTotal = document.getElementById('selected-total');

    let areaChart = null;
    let selectedType = 'residu';
    let selectedRange = 'year';

    const getAreaChartOptions = (typeKey = 'residu', rangeKey = 'year') => {
        const rangeData = chartData[rangeKey] || {
            labels: [],
            series: {}
        };
        const labels = Array.isArray(rangeData.labels) ? rangeData.labels : [];
        const values = rangeData.series && rangeData.series[typeKey] ? rangeData.series[typeKey] : [];

        return {
            chart: {
                height: '250px',
                maxWidth: '100%',
                type: 'area',
                fontFamily: 'Inter, sans-serif',
                dropShadow: {
                    enabled: false
                },
                toolbar: {
                    show: false
                },
                zoom: {
                    enabled: false
                },
            },
            tooltip: {
                enabled: true,
                x: {
                    show: false
                },
            },
            fill: {
                type: 'gradient',
                gradient: {
                    opacityFrom: 0.55,
                    opacityTo: 0,
                    shade: brandColor,
                    gradientToColors: [brandColor],
                },
            },
            dataLabels: {
                enabled: false
            },
            stroke: {
                width: 6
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
                name: wasteTypeLabels[typeKey] || 'Sampah Terkumpul',
                data: values,
                color: brandColor,
            }],
            xaxis: {
                categories: labels,
                labels: {
                    show: false
                },
                axisBorder: {
                    show: false
                },
                axisTicks: {
                    show: false
                },
            },
            yaxis: {
                show: false,
                labels: {
                    formatter: function(value) {
                        return new Intl.NumberFormat('id-ID').format(value) + ' kg';
                    },
                },
            },
        };
    };

    const updateAreaChart = (typeKey = selectedType, rangeKey = selectedRange) => {
        const rangeData = chartData[rangeKey] || {
            labels: [],
            series: {}
        };
        const values = rangeData.series && rangeData.series[typeKey] ? rangeData.series[typeKey] : [];
        const totalValue = values.reduce((sum, value) => sum + Number(value || 0), 0);
        const rangeTitleElement = document.getElementById('selected-range-title');
        const areaFocusBadge = document.getElementById('area-focus-badge');
        const selectedLabel = wasteTypeLabels[typeKey] || 'Residu';

        if (selectedTotal) {
            selectedTotal.textContent = `${new Intl.NumberFormat('id-ID').format(totalValue)} kg`;
        }

        if (selectedTypeLabel) {
            selectedTypeLabel.textContent = selectedLabel;
        }

        if (selectedRangeLabel) {
            selectedRangeLabel.textContent = rangeKey === 'year' ? '1 Tahun' : (rangeKey === 'month' ? '1 Bulan' :
                '1 Minggu');
        }

        if (rangeTitleElement) {
            const typePrefix = typeKey === 'residu' ? 'Sampah Residu Terkumpul' : (typeKey === 'all' ?
                'Seluruh Sampah Terkumpul' : `Sampah ${selectedLabel} Terkumpul`);
            const rangeSuffix = rangeKey === 'year' ? '1 Tahun Terakhir' : (rangeKey === 'month' ?
                '1 Bulan Terakhir' : '1 Minggu Terakhir');
            rangeTitleElement.textContent = `${typePrefix} ${rangeSuffix}`;
        }

        if (areaFocusBadge) {
            areaFocusBadge.classList.toggle('hidden', typeKey !== 'residu');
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

    const closeTypeDropdown = () => {
        if (dropdownMenu) {
            dropdownMenu.classList.add('hidden');
        }
    };

    const closeRangeDropdown = () => {
        if (rangeDropdownMenu) {
            rangeDropdownMenu.classList.add('hidden');
        }
    };

    dropdownButton?.addEventListener('click', (event) => {
        event.preventDefault();
        if (dropdownMenu?.classList.contains('hidden')) {
            dropdownMenu.classList.remove('hidden');
            closeRangeDropdown();
        } else {
            closeTypeDropdown();
        }
    });

    rangeDropdownButton?.addEventListener('click', (event) => {
        event.preventDefault();
        if (rangeDropdownMenu?.classList.contains('hidden')) {
            rangeDropdownMenu.classList.remove('hidden');
            closeTypeDropdown();
        } else {
            closeRangeDropdown();
        }
    });

    document.querySelectorAll('[data-waste-type]').forEach((item) => {
        item.addEventListener('click', (event) => {
            event.preventDefault();
            selectedType = item.getAttribute('data-waste-type') || 'all';
            updateAreaChart(selectedType, selectedRange);
            closeTypeDropdown();
        });
    });

    document.querySelectorAll('[data-range]').forEach((item) => {
        item.addEventListener('click', (event) => {
            event.preventDefault();
            selectedRange = item.getAttribute('data-range') || 'year';
            updateAreaChart(selectedType, selectedRange);
            closeRangeDropdown();
        });
    });

    document.addEventListener('click', (event) => {
        const target = event.target;
        if (dropdownButton && dropdownMenu && !dropdownButton.contains(target) && !dropdownMenu.contains(
                target)) {
            closeTypeDropdown();
        }

        if (rangeDropdownButton && rangeDropdownMenu && !rangeDropdownButton.contains(target) && !
            rangeDropdownMenu.contains(target)) {
            closeRangeDropdown();
        }
    });

    updateAreaChart('residu', 'year');

    const getChartOptions_composition = () => {
        return {
            series: [{{ $currentMonth_Comp->plastik ?? 0 }}, {{ $currentMonth_Comp->kertas ?? 0 }},
                {{ $currentMonth_Comp->logam ?? 0 }}, {{ $currentMonth_Comp->kaca ?? 0 }},
                {{ $currentMonth_Comp->botolPlastik ?? 0 }}, {{ $currentMonth_Comp->residu ?? 0 }}
            ],
            colors: [brandColor, brandSecondaryColor, brandTertiaryColor, fourthColor, fifthColor, '#f59e0b'],
            chart: {
                height: 320,
                width: '100%',
                type: 'donut',
            },
            stroke: {
                colors: ['transparent'],
                lineCap: '',
            },
            plotOptions: {
                pie: {
                    donut: {
                        labels: {
                            show: true,
                            name: {
                                show: true,
                                fontFamily: 'Inter, sans-serif',
                                offsetY: 20,
                            },
                            total: {
                                showAlways: true,
                                show: true,
                                label: 'Sampah Terkumpul',
                                formatter: function(w) {
                                    const sum = w.globals.seriesTotals.reduce((a, b) => a + b, 0);
                                    return Intl.NumberFormat('id-ID').format(sum) + ' kg';
                                },
                            },
                            value: {
                                show: true,
                                offsetY: -20,
                                formatter: function(value) {
                                    return new Intl.NumberFormat('id-ID').format(value) + ' kg';
                                },
                            },
                        },
                        size: '80%',
                    },
                },
            },
            grid: {
                padding: {
                    top: -2
                },
            },
            labels: ['Plastik', 'Kertas', 'Logam', 'Kaca', 'Botol Plastik', 'Residu'],
            dataLabels: {
                enabled: false
            },
            legend: {
                position: 'bottom',
                fontFamily: 'Inter, sans-serif',
            },
            yaxis: {
                labels: {
                    formatter: function(value) {
                        return new Intl.NumberFormat('id-ID').format(value) + ' kg';
                    },
                },
            },
        };
    };

    if (document.getElementById('donut-chart') && typeof ApexCharts !== 'undefined') {
        const donutChart = new ApexCharts(document.getElementById('donut-chart'), getChartOptions_composition());
        donutChart.render();
    }
</script>
