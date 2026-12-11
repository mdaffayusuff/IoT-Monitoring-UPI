@include('layout.Admin.header')


<div class="p-4 border border-default border-dashed rounded-base">
    <div>
        <h1 class="mb-4 text-xl font-bold tracking-tight text-heading md:text-2xl lg:text-3xl">Detail
            {{ $location_device->location_name }}</h1>
    </div>

    @if (session('success'))
        <div class="mb-4 p-4 text-sm text-fg-success-strong bg-success-soft border border-success-subtle rounded-base flex items-center justify-between">
            <span>{{ session('success') }}</span>
        </div>
    @endif

    <div class="flex w-full flex-col lg:flex-row">

        <div class="w-full bg-neutral-primary-soft border border-default rounded-base shadow-xs p-4 md:p-6 mb-4 mr-4">
            <div class="flex justify-between items-start">
                <div>
                    <h5 id="selected-total" class="text-2xl font-semibold text-heading">
                        {{ number_format(array_sum($areaChartData['series']['all'])) }} kg
                    </h5>
                    <p id="selected-range-title" class="text-body">Sampah Terkumpul 1 Tahun Terakhir</p>
                </div>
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
                            <span id="selected-type-label">Seluruh Jenis</span>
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
                            Kode Tempat Sampah
                        </th>
                        <th scope="col" class="px-6 py-3 font-medium">
                            Tipe Tempat Sampah
                        </th>
                        <th scope="col" class="px-6 py-3 font-medium">
                            Nama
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
                                <h1 class="mb-2">{{ $iotMonitor->device_id }}</h1>
                                <span
                                    class="inline-flex items-center bg-success-soft border border-success-subtle text-fg-success-strong text-xs font-medium px-1.5 py-0.5 rounded-sm mb-2">
                                    <span class="w-2 h-2 me-1 bg-success rounded-full"></span>
                                    {{ $iotMonitor->updated_at->diffForHumans() }}
                                </span>
                                <div>
                                    <button type="button"
                                        data-modal-target="edit-bin-modal-{{ $iotMonitor->device_id }}"
                                        data-modal-toggle="edit-bin-modal-{{ $iotMonitor->device_id }}"
                                        class="text-body bg-neutral-primary-soft border border-default hover:bg-neutral-secondary-medium hover:text-heading focus:ring-4 focus:ring-neutral-tertiary-soft shadow-xs font-medium leading-5 rounded-base text-sm px-4 py-2.5 focus:outline-none">
                                        <svg class="w-6 h-6 text-gray-800" aria-hidden="true"
                                            xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                            fill="currentColor" viewBox="0 0 24 24">
                                            <path fill-rule="evenodd"
                                                d="M9.586 2.586A2 2 0 0 1 11 2h2a2 2 0 0 1 2 2v.089l.473.196.063-.063a2.002 2.002 0 0 1 2.828 0l1.414 1.414a2 2 0 0 1 0 2.827l-.063.064.196.473H20a2 2 0 0 1 2 2v2a2 2 0 0 1-2 2h-.089l-.196.473.063.063a2.002 2.002 0 0 1 0 2.828l-1.414 1.414a2 2 0 0 1-2.828 0l-.063-.063-.473.196V20a2 2 0 0 1-2 2h-2a2 2 0 0 1-2-2v-.089l-.473-.196-.063.063a2.002 2.002 0 0 1-2.828 0l-1.414-1.414a2 2 0 0 1 0-2.827l.063-.064L4.089 15H4a2 2 0 0 1-2-2v-2a2 2 0 0 1 2-2h.09l.195-.473-.063-.063a2 2 0 0 1 0-2.828l1.414-1.414a2 2 0 0 1 2.827 0l.064.063L9 4.089V4a2 2 0 0 1 .586-1.414ZM8 12a4 4 0 1 1 8 0 4 4 0 0 1-8 0Z"
                                                clip-rule="evenodd" />
                                        </svg>
                                    </button>

                                    <!-- Edit Modal -->
                                    <div id="edit-bin-modal-{{ $iotMonitor->device_id }}" tabindex="-1" aria-hidden="true"
                                        class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full md:inset-0 h-[calc(100%-1rem)] max-h-full font-normal whitespace-normal text-left">
                                        <div class="relative p-4 w-full max-w-md max-h-full">
                                            <!-- Modal content -->
                                            <div class="relative bg-neutral-primary-soft border border-default rounded-base shadow-sm p-4 md:p-6">
                                                <!-- Modal header -->
                                                <div class="flex items-center justify-between border-b border-default pb-4 md:pb-5">
                                                    <h3 class="text-lg font-medium text-heading">
                                                        Edit Tempat Sampah
                                                    </h3>
                                                    <button type="button"
                                                        class="text-body bg-transparent hover:bg-neutral-tertiary hover:text-heading rounded-base text-sm w-9 h-9 ms-auto inline-flex justify-center items-center"
                                                        data-modal-hide="edit-bin-modal-{{ $iotMonitor->device_id }}">
                                                        <svg class="w-5 h-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                                                            width="24" height="24" fill="none" viewBox="0 0 24 24">
                                                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                                                stroke-width="2" d="M6 18 17.94 6M18 18 6.06 6" />
                                                        </svg>
                                                        <span class="sr-only">Close modal</span>
                                                    </button>
                                                </div>
                                                <!-- Modal body -->
                                                <form action="{{ route('trashbin.update', $iotMonitor->device_id) }}" method="POST">
                                                    @csrf
                                                    <div class="grid gap-4 grid-cols-2 py-4 md:py-6">
                                                        <div class="col-span-2">
                                                            <label for="device_name-{{ $iotMonitor->device_id }}"
                                                                class="block mb-2.5 text-sm font-medium text-heading">Nama Tempat Sampah</label>
                                                            <input type="text" name="device_name" id="device_name-{{ $iotMonitor->device_id }}"
                                                                class="bg-neutral-secondary-medium border border-default-medium text-heading text-sm rounded-base focus:ring-brand focus:border-brand block w-full px-3 py-2.5 shadow-xs placeholder:text-body"
                                                                placeholder="Ketik nama tempat sampah" required value="{{ $iotMonitor->device_name }}">
                                                        </div>
                                                        <div class="col-span-2">
                                                            <label for="location_id-{{ $iotMonitor->device_id }}"
                                                                class="block mb-2.5 text-sm font-medium text-heading">Lokasi</label>
                                                            <select name="location_id" id="location_id-{{ $iotMonitor->device_id }}"
                                                                class="bg-neutral-secondary-medium border border-default-medium text-heading text-sm rounded-base focus:ring-brand focus:border-brand block w-full px-3 py-2.5 shadow-xs" required>
                                                                @foreach ($allLocations as $loc)
                                                                    <option value="{{ $loc->id }}" {{ $iotMonitor->location_id == $loc->id ? 'selected' : '' }}>
                                                                        {{ $loc->location_name }}
                                                                    </option>
                                                                @endforeach
                                                            </select>
                                                        </div>
                                                        <div class="col-span-2">
                                                            <label for="trashbin_type-{{ $iotMonitor->device_id }}"
                                                                class="block mb-2.5 text-sm font-medium text-heading">Tipe Tempat Sampah</label>
                                                            <select name="trashbin_type" id="trashbin_type-{{ $iotMonitor->device_id }}"
                                                                class="bg-neutral-secondary-medium border border-default-medium text-heading text-sm rounded-base focus:ring-brand focus:border-brand block w-full px-3 py-2.5 shadow-xs">
                                                                <option value="">Pilih Tipe</option>
                                                                @foreach ($binTypes as $type)
                                                                    <option value="{{ $type->id }}" {{ $iotMonitor->trashbin_type == $type->id ? 'selected' : '' }}>
                                                                        {{ $type->type_name }}
                                                                    </option>
                                                                @endforeach
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="flex items-center justify-between border-t border-default pt-4 md:pt-6">
                                                        <button type="button"
                                                            data-modal-target="delete-confirm-modal-{{ $iotMonitor->device_id }}"
                                                            data-modal-toggle="delete-confirm-modal-{{ $iotMonitor->device_id }}"
                                                            data-modal-hide="edit-bin-modal-{{ $iotMonitor->device_id }}"
                                                            class="inline-flex items-center text-white bg-danger hover:bg-danger-strong box-border border border-transparent focus:ring-4 focus:ring-danger-medium shadow-xs font-medium leading-5 rounded-base text-sm px-4 py-2.5 focus:outline-none">
                                                            Hapus
                                                        </button>
                                                        <div class="flex items-center space-x-4">
                                                            <button data-modal-hide="edit-bin-modal-{{ $iotMonitor->device_id }}" type="button"
                                                                class="text-body bg-neutral-secondary-medium box-border border border-default-medium hover:bg-neutral-tertiary-medium hover:text-heading focus:ring-4 focus:ring-neutral-tertiary shadow-xs font-medium leading-5 rounded-base text-sm px-4 py-2.5 focus:outline-none">Batal</button>
                                                            <button type="submit"
                                                                class="inline-flex items-center text-white bg-brand hover:bg-brand-strong box-border border border-transparent focus:ring-4 focus:ring-brand-medium shadow-xs font-medium leading-5 rounded-base text-sm px-4 py-2.5 focus:outline-none">
                                                                Simpan
                                                            </button>
                                                        </div>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Delete Confirmation Modal -->
                                    <div id="delete-confirm-modal-{{ $iotMonitor->device_id }}" tabindex="-1" aria-hidden="true"
                                        class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full md:inset-0 h-[calc(100%-1rem)] max-h-full font-normal whitespace-normal text-left">
                                        <div class="relative p-4 w-full max-w-md max-h-full">
                                            <!-- Modal content -->
                                            <div class="relative bg-neutral-primary-soft border border-default rounded-base shadow-sm p-4 md:p-6">
                                                <!-- Modal header -->
                                                <div class="flex items-center justify-between border-b border-default pb-4 md:pb-5">
                                                    <h3 class="text-lg font-medium text-heading">
                                                        Konfirmasi Hapus
                                                    </h3>
                                                    <button type="button"
                                                        class="text-body bg-transparent hover:bg-neutral-tertiary hover:text-heading rounded-base text-sm w-9 h-9 ms-auto inline-flex justify-center items-center"
                                                        data-modal-hide="delete-confirm-modal-{{ $iotMonitor->device_id }}">
                                                        <svg class="w-5 h-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                                                            width="24" height="24" fill="none" viewBox="0 0 24 24">
                                                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                                                stroke-width="2" d="M6 18 17.94 6M18 18 6.06 6" />
                                                        </svg>
                                                        <span class="sr-only">Close modal</span>
                                                    </button>
                                                </div>
                                                <!-- Modal body -->
                                                <div class="py-4 md:py-6">
                                                    <p class="text-sm text-body">
                                                        Apakah Anda yakin ingin menghapus tempat sampah <strong>{{ $iotMonitor->device_name ?? $iotMonitor->device_id }}</strong>? Tindakan ini tidak dapat dibatalkan.
                                                    </p>
                                                </div>
                                                <!-- Modal footer -->
                                                <form action="{{ route('trashbin.delete', $iotMonitor->device_id) }}" method="POST">
                                                    @csrf
                                                    @method('DELETE')
                                                    <div class="flex items-center justify-between border-t border-default pt-4 md:pt-6">
                                                        <button type="submit"
                                                            class="inline-flex items-center text-white bg-danger hover:bg-danger-strong box-border border border-transparent focus:ring-4 focus:ring-danger-medium shadow-xs font-medium leading-5 rounded-base text-sm px-4 py-2.5 focus:outline-none">
                                                            Ya, Hapus
                                                        </button>
                                                        <button data-modal-hide="delete-confirm-modal-{{ $iotMonitor->device_id }}" type="button"
                                                            class="text-body bg-neutral-secondary-medium box-border border border-default-medium hover:bg-neutral-tertiary-medium hover:text-heading focus:ring-4 focus:ring-neutral-tertiary shadow-xs font-medium leading-5 rounded-base text-sm px-4 py-2.5 focus:outline-none">Batal</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </th>

                            <td class="px-6 py-4">
                                {{ $iotMonitor->binType->type_name ?? 'N/A' }}
                            </td>

                            <td class="px-6 py-4">
                                {{ $iotMonitor->device_name ?? 'N/A' }}
                            </td>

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

@include('layout.Admin.footer')

<script>
    const getBrandColor = () => {
        const computedStyle = getComputedStyle(document.documentElement);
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
    let selectedType = 'all';
    let selectedRange = 'year';

    const getAreaChartOptions = (typeKey = 'all', rangeKey = 'year') => {
        const rangeData = chartData[rangeKey] || {
            labels: [],
            series: {}
        };
        const labels = rangeData.labels || [];
        const values = (rangeData.series && rangeData.series[typeKey]) ? rangeData.series[typeKey] : [];

        return {
            chart: {
                height: '250',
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
                }
            },
            fill: {
                type: 'gradient',
                gradient: {
                    opacityFrom: 0.55,
                    opacityTo: 0,
                    shade: brandColor,
                    gradientToColors: [brandColor]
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
                }
            },
            series: [{
                name: wasteTypeLabels[typeKey] || 'Sampah Terkumpul',
                data: values,
                color: brandColor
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
                }
            },
            yaxis: {
                show: false,
                labels: {
                    formatter: function(value) {
                        return new Intl.NumberFormat().format(value) + ' kg';
                    }
                }
            },
        };
    };

    let areaChart = null;

    const updateAreaChart = (typeKey = 'all', rangeKey = 'year') => {
        const values = (chartData[rangeKey] && chartData[rangeKey].series && chartData[rangeKey].series[typeKey]) ?
            chartData[rangeKey].series[typeKey] : (chartData.series && chartData.series[typeKey] ? chartData.series[
                typeKey] : []);
        const totalValue = values.reduce((sum, value) => sum + Number(value || 0), 0);
        const selectedLabel = wasteTypeLabels[typeKey] || 'Seluruh Jenis';

        const totalElement = document.getElementById('selected-total');
        const rangeTitleElement = document.getElementById('selected-range-title');

        if (totalElement) {
            totalElement.textContent = `${new Intl.NumberFormat().format(totalValue)} kg`;
        }

        if (selectedTypeLabel) {
            selectedTypeLabel.textContent = selectedLabel;
        }

        if (selectedRangeLabel) {
            selectedRangeLabel.textContent = rangeKey === 'year' ? '1 Tahun' : (rangeKey === 'month' ? '1 Bulan' :
                '1 Minggu');
        }

        if (rangeTitleElement) {
            rangeTitleElement.textContent = rangeKey === 'year' ? 'Sampah Terkumpul 1 Tahun Terakhir' : (
                rangeKey === 'month' ?
                'Sampah Terkumpul 1 Bulan Terakhir' : 'Sampah Terkumpul 1 Minggu Terakhir');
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

    updateAreaChart('all', 'year');

    const getChartOptions_composition = () => {
        return {
            series: [{{ $currentMonth_Comp->plastik ?? 0 }}, {{ $currentMonth_Comp->kertas ?? 0 }},
                {{ $currentMonth_Comp->logam ?? 0 }}, {{ $currentMonth_Comp->kaca ?? 0 }},
                {{ $currentMonth_Comp->botolPlastik ?? 0 }}, {{ $currentMonth_Comp->residu ?? 0 }}
            ],
            colors: [brandColor, brandSecondaryColor, brandTertiaryColor, fourthColor, fifthColor, sixthColor],
            chart: {
                height: 320,
                width: '100%',
                type: 'donut',
            },
            stroke: {
                colors: ['transparent'],
                lineCap: ''
            },
            plotOptions: {
                pie: {
                    donut: {
                        labels: {
                            show: true,
                            name: {
                                show: true,
                                fontFamily: 'Inter, sans-serif',
                                offsetY: 20
                            },
                            total: {
                                showAlways: true,
                                show: true,
                                label: 'Sampah Terkumpul',
                                formatter: function(w) {
                                    const sum = w.globals.seriesTotals.reduce((a, b) => a + b, 0);
                                    return Intl.NumberFormat().format(sum) + ' kg';
                                },
                            },
                            value: {
                                show: true,
                                offsetY: -20,
                                formatter: function(value) {
                                    return new Intl.NumberFormat().format(value) + ' kg';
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
                }
            },
            labels: ['Plastik', 'Kertas', 'Logam', 'Kaca', 'Botol Plastik', 'Residu'],
            dataLabels: {
                enabled: false
            },
            legend: {
                position: 'bottom',
                fontFamily: 'Inter, sans-serif'
            },
            yaxis: {
                labels: {
                    formatter: function(value) {
                        return new Intl.NumberFormat().format(value) + ' kg';
                    },
                },
            },
            xaxis: {
                labels: {
                    formatter: function(value) {
                        return new Intl.NumberFormat().format(value) + ' kg';
                    },
                },
                axisTicks: {
                    show: false
                },
                axisBorder: {
                    show: false
                },
            },
        };
    };

    if (document.getElementById('donut-chart') && typeof ApexCharts !== 'undefined') {
        new ApexCharts(document.getElementById('donut-chart'), getChartOptions_composition()).render();
    }
</script>
