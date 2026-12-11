@include('layout.header')

<div id="Page Title">
    <h1 class="text-3xl font-bold m-5">Dashboard Admin</h1>
</div>
<div class="flex w-full flex-col">
    <div class="shadow m-5 stats stats-vertical md:stats-horizontal">
        <div class="stat place-items-center">
            <div class="stat-title text-error font-bold">Tempat Sampah Perlu Diambil</div>
            <div class="stat-value text-error"><i class="material-symbols-outlined mx-2">error</i>2</div>
            <div class="stat-actions">
                <button class="btn btn-md btn-error" onclick="window.location='/attention-trash'">Lihat List</button>
            </div>
        </div>

        <div class="stat place-items-center">
            <div class="stat-title">Rata-Rata Respons Pengambilan</div>
            <div class="stat-value text-warning">15</div>
            <div class="stat-desc">Menit</div>
        </div>

        <div class="stat place-items-center">
            <div class="stat-title">Pengosongan Pool Sampah dalam</div>
            <div class="stat-value">10</div>
            <div class="stat-desc">Hari</div>
        </div>
    </div>
</div>

<div class="flex stats shadow m-5">
    <div class="w-full rounded-base p-4 md:p-6">
        <div class="flex justify-between items-start">
            <div>
                <h5 class="stat-value text-accent">
                    {{ number_format($collection_yearly->where('year', now()->year)->first()->total_weight ?? 0) }} Kg
                </h5>
                <p class="stat-title">Total Sampah yang Terkumpul Tahun Ini</p>
            </div>
        </div>

        {{-- Chart --}}
        <div id="area-chart" class="primary"></div>


        <div class="grid grid-cols-1 items-center border-light border-t justify-between">
            <div class="flex justify-between items-center pt-4 md:pt-6">
                <!-- Button -->

                <div class="dropdown dropdown-hover dropdown-top">
                    <div tabindex="0" role="button" class="btn m-1">Seluruh Jenis</div>
                    <ul tabindex="1" class="dropdown-content menu bg-base-100 rounded-box z-1 w-52 p-2 shadow-sm">
                        <li><a>Seluruh Jenis</a></li>
                        <li><a>Plastik</a></li>
                        <li><a>Kertas</a></li>
                        <li><a>Logam</a></li>
                        <li><a>Kaca</a></li>
                        <li><a>Botol Platik</a></li>
                        <li><a>Residu</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="flex w-full flex-col md:flex-row">
    <div class="stats stats-vertical shadow m-5 grow justify-center">

        <div class="stat">
            <div class="max-w-sm w-full">

                <div class="flex justify-between mb-3">
                    <div class="flex justify-center items-center">
                        <h5 class="text-xl font-semibold text-heading me-1">Sampah Bulan Ini</h5>
                    </div>
                </div>

                <!-- Donut Chart -->
                <div class="py-6" id="composition-chart"></div>
            </div>

        </div>
    </div>

    <div class="divider md:divider-horizontal"></div>

    <div class="stats stats-vertical shadow m-5 grow">
        <div class="stat">
            <div class="stat-title">Overview</div>
            <div class="stat-value">Daerah</div>
        </div>

        <div class="stat">
            <ul class="list bg-base-100 rounded-box shadow-md">

                <li class="p-4 pb-2 text-xs opacity-60 tracking-wide">Berdasarkan kapasitas sampah</li>

                <li class="list-row">
                    <div class="list-col-grow">
                        <div>Gedung A</div>
                        <progress class="progress progress-error grow" value="90" max="100"></progress>
                    </div>
                    <div class="text-4xl font-thin opacity-50 tabular-nums">90%</div>
                    <button class="btn btn-square btn-ghost tooltip" data-tip="See Detail">
                        <span class="material-symbols-outlined">arrow_forward</span>
                    </button>
                </li>

                <li class="list-row">
                    <div class="list-col-grow">
                        <div>Gedung A</div>
                        <progress class="progress progress-primary grow" value="50" max="100"></progress>
                    </div>
                    <div class="text-4xl font-thin opacity-50 tabular-nums">50%</div>
                    <button class="btn btn-square btn-ghost tooltip" data-tip="See Detail">
                        <span class="material-symbols-outlined">arrow_forward</span>
                    </button>
                </li>
                <li class="list-row">
                    <div class="list-col-grow">
                        <div>Gedung A</div>
                        <progress class="progress progress-primary grow" value="37" max="100"></progress>
                    </div>
                    <div class="text-4xl font-thin opacity-50 tabular-nums">37%</div>
                    <button class="btn btn-square btn-ghost tooltip" data-tip="See Detail">
                        <span class="material-symbols-outlined">arrow_forward</span>
                    </button>
                </li>
                <li class="list-row">
                    <div class="list-col-grow">
                        <div>Gedung A</div>
                        <progress class="progress progress-primary grow" value="10" max="100"></progress>
                    </div>
                    <div class="text-4xl font-thin opacity-50 tabular-nums">10%</div>
                    <button class="btn btn-square btn-ghost tooltip" data-tip="See Detail">
                        <span class="material-symbols-outlined">arrow_forward</span>
                    </button>
                </li>
            </ul>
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

    const get4thColor = () => {
        const computedStyle = getComputedStyle(document.documentElement);
        return computedStyle.getPropertyValue('--color-base-content').trim() || "#1447E6";
    };

    const get5thColor = () => {
        const computedStyle = getComputedStyle(document.documentElement);
        return computedStyle.getPropertyValue('--color-info').trim() || "#1447E6";
    };
    const get6thColor = () => {
        const computedStyle = getComputedStyle(document.documentElement);
        return computedStyle.getPropertyValue('--color-warning').trim() || "#1447E6";
    };


    const brandColor = getBrandColor();
    const brandSecondaryColor = getBrandSecondaryColor();
    const brandTertiaryColor = getBrandTertiaryColor();
    const fourthColor = get4thColor();
    const fifthColor = get5thColor();
    const sixthColor = get6thColor();



    const options_total_sampah = {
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
            zoom: {
                enabled: false,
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
            name: "New users",
            data: [
                {{ $collection_monthly->where('year', now()->year)->where('month', 1)->first()->total_weight ?? 0 }},
                {{ $collection_monthly->where('year', now()->year)->where('month', 2)->first()->total_weight ?? 0 }},
                {{ $collection_monthly->where('year', now()->year)->where('month', 3)->first()->total_weight ?? 0 }},
                {{ $collection_monthly->where('year', now()->year)->where('month', 4)->first()->total_weight ?? 0 }},
                {{ $collection_monthly->where('year', now()->year)->where('month', 5)->first()->total_weight ?? 0 }},
                {{ $collection_monthly->where('year', now()->year)->where('month', 6)->first()->total_weight ?? 0 }},
                {{ $collection_monthly->where('year', now()->year)->where('month', 7)->first()->total_weight ?? 0 }},
                {{ $collection_monthly->where('year', now()->year)->where('month', 8)->first()->total_weight ?? 0 }},
                {{ $collection_monthly->where('year', now()->year)->where('month', 9)->first()->total_weight ?? 0 }},
                {{ $collection_monthly->where('year', now()->year)->where('month', 10)->first()->total_weight ?? 0 }},
                {{ $collection_monthly->where('year', now()->year)->where('month', 11)->first()->total_weight ?? 0 }},
                {{ $collection_monthly->where('year', now()->year)->where('month', 12)->first()->total_weight ?? 0 }},
            ],
            color: brandColor,
        }, ],
        xaxis: {
            categories: ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"],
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
        },
    }

    const getChartOptions_composition = () => {
        return {
            series: [{{ $current_month_comp->total_plastik ?? 0 }},
                {{ $current_month_comp->total_kertas ?? 0 }},
                {{ $current_month_comp->total_logam ?? 0 }},
                {{ $current_month_comp->total_kaca ?? 0 }},
                {{ $current_month_comp->total_botolPlastik ?? 0 }},
                {{ $current_month_comp->total_residu ?? 0 }}
            ],
            colors: [brandColor, brandSecondaryColor, brandTertiaryColor, fourthColor, fifthColor, sixthColor],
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
                                    const formatedSum = new Intl.NumberFormat().format(sum);
                                    return formatedSum + ' kg'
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

    const chart_area = new ApexCharts(document.getElementById("area-chart"), options_total_sampah);
    // For Line Area Chart
    if (document.getElementById("area-chart") && typeof ApexCharts !== 'undefined') {

        chart_area.render();
    }

    const chart_composition = new ApexCharts(document.getElementById("composition-chart"),
    getChartOptions_composition());

    // For Donut Chart
    if (document.getElementById("composition-chart") && typeof ApexCharts !== 'undefined') {

        chart_composition.render();

        // Get all the checkboxes by their class name
        // const checkboxes = document.querySelectorAll('#devices input[type="checkbox"]');

        // // Function to handle the checkbox change event
        // function handleCheckboxChange(event, chart) {
        //     const checkbox = event.target;
        //     if (checkbox.checked) {
        //         switch (checkbox.value) {
        //             case 'desktop':
        //                 chart.updateSeries([15.1, 22.5, 4.4, 8.4]);
        //                 break;
        //             case 'tablet':
        //                 chart.updateSeries([25.1, 26.5, 1.4, 3.4]);
        //                 break;
        //             case 'mobile':
        //                 chart.updateSeries([45.1, 27.5, 8.4, 2.4]);
        //                 break;
        //             default:
        //                 chart.updateSeries([55.1, 28.5, 1.4, 5.4]);
        //         }

        //     } else {
        //         chart.updateSeries([35.1, 23.5, 2.4, 5.4]);
        //     }
        // }

        // Attach the event listener to each checkbox
        checkboxes.forEach((checkbox) => {
            checkbox.addEventListener('change', (event) => handleCheckboxChange(event, chart));
        });
    }

    document.getElementById('theme').addEventListener('click', () => {

        const brandColor = getBrandColor();
        const brandSecondaryColor = getBrandSecondaryColor();
        const brandTertiaryColor = getBrandTertiaryColor();
        const fourthColor = get4thColor();
        const fifthColor = get5thColor();
        const sixthColor = get6thColor();


        // 4. CALL UPDATE (This is the most important part!)
        chart_area.update();
        chart_composition.update();
    });
</script>

<script>
    // Get the CSS variable --color-brand and convert it to hex for ApexCharts
</script>
