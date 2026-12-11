@include('layout.header')

<div class="max-w-screen-xl mx-auto px-4">
    <div class="p-4 border border-default border-dashed rounded-base mt-20">



        <section class="bg-neutral-primary">
            <div class="py-8 px-4 mx-auto max-w-screen-2xl text-center lg:py-16">
                <h1 class="mb-10 text-4xl font-bold tracking-tighter text-heading md:text-5xl lg:text-6xl">Selamat Datang
                    di
                    Monitoring Sampah UPI</h1>
                <p class="mb-8 text-base font-normal text-body md:text-xl">Gambaran kondisi sampah di kampus. <br><span
                        class="font-bold underline decoration-4 decoration-brand">Pantau</span> tingkat pengisian tempat
                    sampah di lingkungan Universitas Pendidikan Indonesia
                    dengan sistem monitoring kami yang <span
                        class="font-bold underline decoration-4 decoration-brand">real-time</span>.</p>
            </div>


        </section>
        
        <div class="w-full bg-neutral-primary-soft border border-default rounded-base shadow-xs p-4 md:p-6 mb-6">
            <div class="flex flex-wrap justify-between items-start gap-2">
                <div>
                    <h5 id="selected-total" class="text-2xl font-semibold text-heading">
                        {{ number_format(array_sum($areaChartData['year']['series']['residu'])) }} kg
                    </h5>
                    <p class="text-body"><span id="selected-type-subtitle">Sampah Residu Terkumpul</span> <span id="selected-range-title">1 Tahun Terakhir</span></p>
                </div>
                <span id="area-focus-badge" class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-semibold bg-amber-50 text-amber-700 border border-amber-200">
                    Fokus Pemilahan: Residu
                </span>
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
                            <svg class="w-4 h-4 ms-1.5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                                width="24" height="24" fill="none" viewBox="0 0 24 24">
                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                    stroke-width="2" d="m19 9-7 7-7-7" />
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
                            <span id="selected-type-label">Residu</span>
                            <svg class="w-4 h-4 ms-1.5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                                width="24" height="24" fill="none" viewBox="0 0 24 24">
                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                    stroke-width="2" d="m19 9-7 7-7-7" />
                            </svg>
                        </button>
                        <div id="lastDaysdropdown"
                            class="z-10 hidden bg-neutral-primary-medium border border-default-medium rounded-base shadow-lg w-44">
                            <ul class="p-2 text-sm text-body font-medium" aria-labelledby="dropdownDefaultButton">
                                <li>
                                    <a href="#" data-waste-type="residu"
                                        class="inline-flex items-center w-full p-2 hover:bg-neutral-tertiary-medium hover:text-heading rounded">Residu</a>
                                </li>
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
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- New Row: Trend and Leaderboard -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
            <!-- Div 1: Trend of Waste Generation with Filter -->
            <div class="w-full bg-neutral-primary-soft border border-default rounded-base shadow-xs p-4 md:p-6 flex flex-col justify-between">
                <div>
                    <div class="flex justify-between items-center mb-4">
                        <div>
                            <h5 class="text-2xl font-semibold text-heading">Tren Timbulan Sampah</h5>
                            <p id="trend-subtitle" class="text-body text-xs mt-1">Fokus pengurangan sampah residu sebagai indikator pemilahan yang baik</p>
                        </div>
                        
                        <!-- Waste Type Dropdown for Trend -->
                        <div>
                            <button id="trendDropdownButton" data-dropdown-toggle="trendDropdown"
                                data-dropdown-placement="bottom"
                                class="text-sm font-medium text-body hover:text-heading text-center inline-flex items-center"
                                type="button">
                                <span id="trend-selected-type-label">Residu</span>
                                <svg class="w-4 h-4 ms-1.5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                                    width="24" height="24" fill="none" viewBox="0 0 24 24">
                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                        stroke-width="2" d="m19 9-7 7-7-7" />
                                </svg>
                            </button>
                            <div id="trendDropdown"
                                class="z-10 hidden bg-neutral-primary-medium border border-default-medium rounded-base shadow-lg w-44">
                                <ul class="p-2 text-sm text-body font-medium" aria-labelledby="trendDropdownButton">
                                    <li>
                                        <a href="#" data-trend-waste-type="residu"
                                            class="inline-flex items-center w-full p-2 hover:bg-neutral-tertiary-medium hover:text-heading rounded">Residu</a>
                                    </li>
                                    <li>
                                        <a href="#" data-trend-waste-type="all"
                                            class="inline-flex items-center w-full p-2 hover:bg-neutral-tertiary-medium hover:text-heading rounded">Seluruh Jenis</a>
                                    </li>
                                    <li>
                                        <a href="#" data-trend-waste-type="plastik"
                                            class="inline-flex items-center w-full p-2 hover:bg-neutral-tertiary-medium hover:text-heading rounded">Plastik</a>
                                    </li>
                                    <li>
                                        <a href="#" data-trend-waste-type="kertas"
                                            class="inline-flex items-center w-full p-2 hover:bg-neutral-tertiary-medium hover:text-heading rounded">Kertas</a>
                                    </li>
                                    <li>
                                        <a href="#" data-trend-waste-type="logam"
                                            class="inline-flex items-center w-full p-2 hover:bg-neutral-tertiary-medium hover:text-heading rounded">Logam</a>
                                    </li>
                                    <li>
                                        <a href="#" data-trend-waste-type="kaca"
                                            class="inline-flex items-center w-full p-2 hover:bg-neutral-tertiary-medium hover:text-heading rounded">Kaca</a>
                                    </li>
                                    <li>
                                        <a href="#" data-trend-waste-type="botolPlastik"
                                            class="inline-flex items-center w-full p-2 hover:bg-neutral-tertiary-medium hover:text-heading rounded">Botol Plastik</a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <!-- Trend Comparison Metric -->
                    <div class="py-8 flex flex-col items-center justify-center text-center">
                        <div id="trend-metric-badge" class="inline-flex items-center gap-1.5 px-5 py-3 rounded-full font-bold text-3xl transition-all duration-300">
                            <span id="trend-metric-icon" class="material-symbols-outlined text-4xl"></span>
                            <span id="trend-metric-value"></span>
                        </div>
                        <h4 id="trend-metric-status" class="text-base font-semibold text-heading mt-3 transition-all duration-300"></h4>
                        <p id="trend-metric-desc" class="text-xs text-body mt-1.5 transition-all duration-300"></p>
                    </div>
                </div>

                <!-- Word of Encouragement -->
                <div class="mt-4 p-4 rounded-base bg-emerald-50/10 border border-emerald-500/20 flex items-start gap-3">
                    <span class="material-symbols-outlined text-brand text-2xl flex-shrink-0">eco</span>
                    <div>
                        <p class="text-xs font-semibold text-brand">Pesan Motivasi</p>
                        <p id="encouragement-text" class="text-sm text-body transition-opacity duration-300">
                            Mari kita tekan jumlah sampah residu! Kurangi pemakaian bahan non-organik sekali pakai agar pemilahan lebih efektif. 📉
                        </p>
                    </div>
                </div>
            </div>

            <!-- Div 2: Leaderboard of Top 3 Areas -->
            <div class="w-full bg-neutral-primary-soft border border-default rounded-base shadow-xs p-4 md:p-6 flex flex-col justify-between">
                <div>
                    <div class="flex justify-between items-center mb-4">
                        <div>
                            <h5 class="text-2xl font-semibold text-heading">Papan Peringkat Wilayah</h5>
                            <p class="text-body text-xs mt-1">3 Wilayah dengan Pemilahan Terbaik (Residu Terkecil) Bulan {{ $lastMonthName }}</p>
                        </div>
                        <span class="material-symbols-outlined text-brand text-3xl">leaderboard</span>
                    </div>

                    @if($top3Locations->isEmpty())
                        <div class="flex flex-col items-center justify-center py-8 text-center text-body">
                            <span class="material-symbols-outlined text-4xl text-neutral-400 mb-2">info</span>
                            <p>Belum ada data peringkat wilayah untuk bulan {{ $lastMonthName }}.</p>
                        </div>
                    @else
                        <div class="space-y-4">
                            @foreach($top3Locations as $index => $loc)
                                <a href="{{ route('area.publicDetail', $loc['id']) }}" class="flex items-center justify-between p-3 rounded-base bg-neutral-primary border border-default hover:border-brand hover:shadow-sm transition-all duration-200">
                                    <div class="flex items-center gap-3">
                                        <div class="flex items-center justify-center w-10 h-10 rounded-full font-bold
                                            @if($index == 0) bg-amber-100 text-amber-700 border border-amber-300
                                            @elseif($index == 1) bg-slate-100 text-slate-700 border border-slate-300
                                            @else bg-orange-100 text-orange-700 border border-orange-300
                                            @endif">
                                            @if($index == 0)
                                                🥇
                                            @elseif($index == 1)
                                                🥈
                                            @else
                                                🥉
                                            @endif
                                        </div>
                                        <div>
                                            <p class="font-semibold text-heading text-sm md:text-base">{{ $loc['location_name'] }}</p>
                                            <p class="text-xs text-body">Peringkat {{ $index + 1 }}</p>
                                        </div>
                                    </div>
                                    <div class="text-right">
                                        <span class="text-sm font-bold text-brand">{{ number_format($loc['weight'], 1) }} kg</span>
                                        <p class="text-[10px] text-body">Sampah Residu</p>
                                    </div>
                                </a>
                            @endforeach
                        </div>
                    @endif
                </div>
                <div class="mt-4 pt-2 border-t border-default text-center">
                    <a href="{{ route('area.public') }}" class="text-xs text-brand hover:underline font-medium inline-flex items-center gap-1">
                        Lihat Seluruh Peringkat
                        <span class="material-symbols-outlined text-xs">arrow_forward</span>
                    </a>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 mb-4">

            <div>
                <div class="flex justify-between items-center p-4 mb-4 h-full">
                    <h1
                        class="mb-4 mr-8 text-md font-semibold tracking-wide leading-relaxed text-heading md:text-xl lg:text-3xl">
                        Komposisi Sampah
                    </h1>

                    <div>
                        <p class="text-body mb-4">
                            Dengan melihat komposisi sampah, kita bisa mengetahui jenis sampah apa yang paling banyak
                            diproduksi di lingkungan kampus.
                        </p>
                        <p class="text-body">
                            Juga melihat jumlah sampah residu yang terkumpul, kita bisa mengetahui berapa banyak sampah
                            yang
                            berhasil terpilah dan mana yang tidak. <strong
                                class="underline decoration-3 decoration-brand">Semakin sedikit</strong>
                            komposisi sampah
                            <strong class="underline decoration-3 decoration-brand">residu</strong>, maka <strong
                                class="underline decoration-3 decoration-tertiary">semakin
                                baik</strong> karena sampah-sampah yang dapat terdaur ulang <strong
                                class="underline decoration-3 decoration-tertiary">sudah terpilah dengan
                                baik.</strong>
                        </p>
                    </div>
                </div>
            </div>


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
        </div>
    </div>
    @include('layout.footer')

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
        let selectedType = 'residu';

        const getAreaChartOptions = (typeKey = 'residu', rangeKey = selectedRange) => {
            const labels = chartData[rangeKey]?.labels || [];
            const values = chartData[rangeKey]?.series?.[typeKey] || [];
            const totalValue = values.reduce((sum, value) => sum + Number(value || 0), 0);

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
                noData: {
                    text: "Tidak ada data"
                },
            };
        };

        let areaChart = null;

        const updateAreaChart = (typeKey = selectedType, rangeKey = selectedRange) => {
            const values = chartData[rangeKey]?.series?.[typeKey] || [];
            const totalValue = values.reduce((sum, value) => sum + Number(value || 0), 0);
            const selectedLabel = wasteTypeLabels[typeKey] || "Seluruh Jenis";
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

            const totalElement = document.getElementById("selected-total");
            const labelElement = document.getElementById("selected-type-label");
            const typeSubtitleElement = document.getElementById("selected-type-subtitle");
            const areaFocusBadge = document.getElementById("area-focus-badge");
            const rangeLabelElement = document.getElementById("selected-range-label");
            const rangeTitleElement = document.getElementById("selected-range-title");

            if (totalElement) {
                totalElement.textContent = `${new Intl.NumberFormat().format(totalValue)} kg`;
            }

            if (labelElement) {
                labelElement.textContent = selectedLabel;
            }

            if (typeSubtitleElement) {
                typeSubtitleElement.textContent = typeKey === 'residu'
                    ? 'Sampah Residu Terkumpul'
                    : (typeKey === 'all' ? 'Seluruh Sampah Terkumpul' : `Sampah ${selectedLabel} Terkumpul`);
            }

            if (areaFocusBadge) {
                areaFocusBadge.classList.toggle('hidden', typeKey !== 'residu');
            }

            if (rangeLabelElement) {
                rangeLabelElement.textContent = selectedRangeLabel;
            }

            if (rangeTitleElement) {
                rangeTitleElement.textContent = selectedRangeTitle;
            }

            if (!document.getElementById("area-chart") || typeof ApexCharts === 'undefined') {
                return;
            }

            if (areaChart) {
                areaChart.updateOptions(getAreaChartOptions(typeKey, rangeKey), false, true);
                return;
            }

            areaChart = new ApexCharts(document.getElementById("area-chart"), getAreaChartOptions(typeKey, rangeKey));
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

        updateAreaChart('residu', 'year');


        const encouragementMessages = {
            all: "Setiap langkah kecil dalam mengelola sampah membantu menjaga kebersihan dan kelestarian kampus UPI tercinta! 🌱",
            plastik: "Kurangi plastik sekali pakai! Memilah sampah plastik membantu memfasilitasi daur ulang dan menyelamatkan bumi. ♻️",
            kertas: "Gunakan kertas secara bijak di kampus! Pemilahan kertas membantu menyelamatkan jutaan pohon di luar sana. 🌲",
            logam: "Sampah logam sangat bernilai jika didaur ulang. Terima kasih telah memisahkan logam dengan benar! ⚙️",
            kaca: "Kaca dapat didaur ulang tanpa batas waktu. Pemilahan yang aman menjaga lingkungan tetap bersih dan bebas bahaya! 💎",
            botolPlastik: "Botol plastik bekas bisa menjadi barang baru yang berguna! Terus pilah botol plastikmu ya. 🥤",
            residu: "Mari kita tekan jumlah sampah residu! Kurangi pemakaian bahan non-organik sekali pakai agar pemilahan lebih efektif. 📉"
        };

        const comparisonData = @json($comparisonData);
        const twoMonthsAgoName = @json($twoMonthsAgoName);
        const lastMonthName = @json($lastMonthName);
        let selectedTrendType = 'residu';

        const updateTrendComparison = (typeKey = selectedTrendType) => {
            const selectedLabel = wasteTypeLabels[typeKey] || "Residu";
            const labelElement = document.getElementById("trend-selected-type-label");
            const trendSubtitleElement = document.getElementById("trend-subtitle");
            const encouragementElement = document.getElementById("encouragement-text");

            if (labelElement) {
                labelElement.textContent = selectedLabel;
            }

            if (trendSubtitleElement) {
                trendSubtitleElement.textContent = typeKey === 'residu'
                    ? 'Fokus pengurangan sampah residu sebagai indikator pemilahan yang baik'
                    : 'Grafik timbulan sampah berdasarkan jenis';
            }

            if (encouragementElement) {
                // Micro-animation: fade out, swap text, fade in
                encouragementElement.classList.remove('opacity-100');
                encouragementElement.classList.add('opacity-0');
                setTimeout(() => {
                    encouragementElement.textContent = encouragementMessages[typeKey] || encouragementMessages['all'];
                    encouragementElement.classList.remove('opacity-0');
                    encouragementElement.classList.add('opacity-100');
                }, 150);
            }

            // Get data for this type
            const data = comparisonData[typeKey] || { last_month: 0, two_months_ago: 0, percentage: 0 };
            const percentage = parseFloat(data.percentage);
            const lastVol = parseFloat(data.last_month);
            const twoVol = parseFloat(data.two_months_ago);

            const badgeEl = document.getElementById("trend-metric-badge");
            const iconEl = document.getElementById("trend-metric-icon");
            const valueEl = document.getElementById("trend-metric-value");
            const statusEl = document.getElementById("trend-metric-status");
            const descEl = document.getElementById("trend-metric-desc");

            // Animation effect on metric update
            const animEls = [badgeEl, statusEl, descEl];
            animEls.forEach(el => {
                if (el) {
                    el.style.opacity = 0;
                    el.style.transform = 'scale(0.95)';
                }
            });

            setTimeout(() => {
                const isResidu = typeKey === 'residu';
                if (percentage < 0) {
                    // Decrease (Good, Green!)
                    badgeEl.className = "inline-flex items-center gap-1.5 px-5 py-3 rounded-full font-bold text-3xl transition-all duration-300 bg-emerald-50 text-emerald-700 border border-emerald-200";
                    iconEl.textContent = "arrow_downward";
                    valueEl.textContent = `${Math.abs(percentage).toFixed(1)}%`;
                    statusEl.textContent = isResidu ? "Penurunan Sampah Residu" : "Penurunan Timbulan Sampah";
                    statusEl.className = "text-base font-semibold text-emerald-600 mt-3 transition-all duration-300";
                } else if (percentage > 0) {
                    // Increase (Needs attention, Red!)
                    badgeEl.className = "inline-flex items-center gap-1.5 px-5 py-3 rounded-full font-bold text-3xl transition-all duration-300 bg-rose-50 text-rose-700 border border-rose-200";
                    iconEl.textContent = "arrow_upward";
                    valueEl.textContent = `+${percentage.toFixed(1)}%`;
                    statusEl.textContent = isResidu ? "Peningkatan Sampah Residu" : "Peningkatan Timbulan Sampah";
                    statusEl.className = "text-base font-semibold text-rose-600 mt-3 transition-all duration-300";
                } else {
                    // No change
                    badgeEl.className = "inline-flex items-center gap-1.5 px-5 py-3 rounded-full font-bold text-3xl transition-all duration-300 bg-neutral-100 text-neutral-600 border border-neutral-200";
                    iconEl.textContent = "trending_flat";
                    valueEl.textContent = "0.0%";
                    statusEl.textContent = "Tidak Ada Perubahan";
                    statusEl.className = "text-base font-semibold text-heading mt-3 transition-all duration-300";
                }

                const formatter = new Intl.NumberFormat();
                descEl.innerHTML = `Dari <strong class="font-semibold text-heading">${formatter.format(twoVol.toFixed(1))} kg</strong> (Bulan ${twoMonthsAgoName}) ke <strong class="font-semibold text-heading">${formatter.format(lastVol.toFixed(1))} kg</strong> (Bulan ${lastMonthName})`;

                animEls.forEach(el => {
                    if (el) {
                        el.style.opacity = 1;
                        el.style.transform = 'scale(1)';
                    }
                });
            }, 150);
        };

        document.querySelectorAll('[data-trend-waste-type]').forEach((item) => {
            item.addEventListener('click', (event) => {
                event.preventDefault();
                selectedTrendType = item.getAttribute('data-trend-waste-type') || 'all';
                updateTrendComparison(selectedTrendType);
            });
        });

        // Initialize transition inline styles
        const badgeEl = document.getElementById("trend-metric-badge");
        const statusEl = document.getElementById("trend-metric-status");
        const descEl = document.getElementById("trend-metric-desc");
        [badgeEl, statusEl, descEl].forEach(el => {
            if (el) {
                el.style.transition = 'all 0.2s ease-in-out';
            }
        });

        updateTrendComparison('residu');


        const getChartOptions = () => {
            return {
                series: [{{ $currentMonth_Comp->plastik }}, {{ $currentMonth_Comp->kertas }},
                    {{ $currentMonth_Comp->logam }}, {{ $currentMonth_Comp->kaca }},
                    {{ $currentMonth_Comp->botolPlastik }}, {{ $currentMonth_Comp->residu }}
                ],
                colors: [brandColor, brandSecondaryColor, brandTertiaryColor, brand4Color, brand5Color, '#f59e0b'],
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
