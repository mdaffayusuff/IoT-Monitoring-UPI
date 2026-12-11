@include('layout.header')

<div class="max-w-screen-xl mx-auto px-4">
    <div class="p-4 mt-20">

        <div class="flex items-center mb-6">
            <button type="button"
                class="flex items-center text-white bg-brand box-border border border-transparent hover:bg-brand-strong focus:ring-4 focus:ring-brand-medium shadow-xs font-medium leading-5 rounded-full text-sm px-4 py-2.5 focus:outline-none"
                onclick="window.location.href='{{ route('home') }}'">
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
                <h1 class="mb-6 text-xl font-bold tracking-tighter text-heading md:text-3xl lg:text-4xl">Area Monitoring
                    Sampah</h1>
                <p class="mb-8 text-base font-normal text-body md:text-xl">Kumpulan area yang dapat dimonitor secara
                    langsung (<span class="font-bold underline decoration-4 decoration-brand">real-time</span>). Peringkat area dinilai berdasarkan <span class="font-bold underline decoration-4 decoration-brand">sampah residu terkecil</span> sebagai indikator pemilahan yang baik.</p>
            </div>


        </section>

        <!-- Search and Sort controls -->
        <form action="{{ route('area.public') }}" method="GET" class="mb-6 bg-neutral-primary-soft border border-default p-4 rounded-base shadow-xs flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div class="flex-1 min-w-0">
                <label for="search-input" class="sr-only">Cari Area</label>
                <div class="relative">
                    <div class="absolute inset-y-0 start-0 flex items-center ps-3 pointer-events-none">
                        <span class="material-symbols-outlined text-body">search</span>
                    </div>
                    <input type="text" id="search-input" name="search" value="{{ $search }}"
                        class="block w-full ps-10 p-2.5 text-sm text-heading bg-neutral-primary border border-default rounded-base focus:ring-brand focus:border-brand"
                        placeholder="Cari nama area...">
                </div>
            </div>

            <div class="flex items-center space-x-3 shrink-0">
                <label for="sort-select" class="text-sm font-medium text-body">Urutkan:</label>
                <select id="sort-select" name="sort" onchange="this.form.submit()"
                    class="bg-neutral-primary border border-default text-heading text-sm rounded-base focus:ring-brand focus:border-brand p-2.5">
                    <option value="name_asc" {{ $sortBy === 'name_asc' ? 'selected' : '' }}>Nama (A - Z)</option>
                    <option value="name_desc" {{ $sortBy === 'name_desc' ? 'selected' : '' }}>Nama (Z - A)</option>
                    <option value="rank_asc" {{ $sortBy === 'rank_asc' ? 'selected' : '' }}>Pemilahan Terbaik (Residu Terkecil)</option>
                    <option value="rank_desc" {{ $sortBy === 'rank_desc' ? 'selected' : '' }}>Pemilahan Terendah (Residu Terbesar)</option>
                </select>
                @if($search !== '' || $sortBy !== 'name_asc')
                    <a href="{{ route('area.public') }}" class="text-sm text-brand hover:underline font-medium">Reset</a>
                @endif
            </div>
        </form>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 mb-4">
            @foreach ($allLoc as $area)
                <div class="bg-neutral-primary-soft border border-default rounded-base shadow-xs p-4 md:p-6">
                    <div class="flex justify-between items-start">
                        <div>
                            <h3 class="text-lg font-semibold text-heading mb-1">{{ $area->location_name }}</h3>
                            @if(!is_null($area->last_month_rank))
                                <div class="flex flex-wrap items-center gap-1.5">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-semibold bg-brand/10 text-brand">
                                        <span class="material-symbols-outlined text-xs mr-1 font-semibold">leaderboard</span>
                                        Peringkat #{{ $area->last_month_rank }}
                                    </span>
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-amber-50 text-amber-700 border border-amber-200">
                                        Residu {{ $lastMonthName }}: {{ number_format($area->last_month_weight, 1) }} kg
                                    </span>
                                </div>
                            @else
                                <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-semibold bg-neutral-secondary-soft text-body">
                                    <span class="material-symbols-outlined text-xs mr-1">info</span>
                                    Belum Peringkat
                                </span>
                            @endif
                        </div>

                        <?php
                        $allCap = [$area->iotMonitors->avg('fill_level_plastik'), $area->iotMonitors->avg('fill_level_logam'), $area->iotMonitors->avg('fill_level_kertas'), $area->iotMonitors->avg('fill_level_botolPlastik'), $area->iotMonitors->avg('fill_level_kaca'), $area->iotMonitors->avg('fill_level_residu')];

                        $filtered = array_filter($allCap, fn($val) => !is_null($val));
                        $average = count($filtered) > 0 ? array_sum($filtered) / count($filtered) : null;
                        ?>

                        <h3 class="text-4xl font-semibold text-heading mb-2 tabular-nums">
                            {{ $average !== null ? number_format($average) . '%' : 'N/A' }}</h3>
                    </div>

                    <div class="grid grid-cols-2 my-4 rounded-base overflow-hidden">
                        <div
                            class="p-4 text-white
                    {{ $area->iotMonitors->avg('fill_level_plastik') !== null && $area->iotMonitors->avg('fill_level_plastik') > 80 ? 'bg-warning' : 'bg-primary' }}">
                            <h1 class="font-semibold">Plastik</h1>
                            <h1 class="text-2xl text-white">
                                {{ $area->iotMonitors->avg('fill_level_plastik') !== null ? number_format($area->iotMonitors->avg('fill_level_plastik')) . '%' : 'N/A' }}
                            </h1>
                        </div>
                        <div
                            class="p-4 text-white
                    {{ $area->iotMonitors->avg('fill_level_residu') !== null && $area->iotMonitors->avg('fill_level_residu') > 80 ? 'bg-warning' : 'bg-brand' }}">
                            <h1 class="font-semibold">Residu</h1>
                            <h1 class="text-2xl text-white">
                                {{ $area->iotMonitors->avg('fill_level_residu') !== null ? number_format($area->iotMonitors->avg('fill_level_residu')) . '%' : 'N/A' }}
                            </h1>
                        </div>
                        <div
                            class="p-4 text-white
                    {{ $area->iotMonitors->avg('fill_level_logam') !== null && $area->iotMonitors->avg('fill_level_logam') > 80 ? 'bg-warning' : 'bg-secondary' }}">
                            <h1 class="font-semibold">Logam</h1>
                            <h1 class="text-2xl text-white">
                                {{ $area->iotMonitors->avg('fill_level_logam') !== null ? number_format($area->iotMonitors->avg('fill_level_logam')) . '%' : 'N/A' }}
                            </h1>
                        </div>
                        <div
                            class="p-4 text-white
                    {{ $area->iotMonitors->avg('fill_level_botolPlastik') !== null && $area->iotMonitors->avg('fill_level_botolPlastik') > 80 ? 'bg-warning' : 'bg-brand-medium' }}">
                            <h1 class="font-semibold">Botol Plastik</h1>
                            <h1 class="text-2xl text-white">
                                {{ $area->iotMonitors->avg('fill_level_botolPlastik') !== null ? number_format($area->iotMonitors->avg('fill_level_botolPlastik')) . '%' : 'N/A' }}
                            </h1>
                        </div>
                        <div
                            class="p-4 text-white
                    {{ $area->iotMonitors->avg('fill_level_kertas') !== null && $area->iotMonitors->avg('fill_level_kertas') > 80 ? 'bg-warning' : 'bg-tertiary' }}">
                            <h1 class="font-semibold">Kertas</h1>
                            <h1 class="text-2xl text-white">
                                {{ $area->iotMonitors->avg('fill_level_kertas') !== null ? number_format($area->iotMonitors->avg('fill_level_kertas')) . '%' : 'N/A' }}
                            </h1>
                        </div>
                        <div
                            class="p-4 text-white
                    {{ $area->iotMonitors->avg('fill_level_kaca') !== null && $area->iotMonitors->avg('fill_level_kaca') > 80 ? 'bg-warning' : 'bg-brand-strong' }}">
                            <h1 class="font-semibold">Kaca</h1>
                            <h1 class="text-2xl text-white">
                                {{ $area->iotMonitors->avg('fill_level_kaca') !== null ? number_format($area->iotMonitors->avg('fill_level_kaca')) . '%' : 'N/A' }}
                            </h1>
                        </div>
                    </div>

                    <button type="button"
                        class="text-white bg-brand hover:bg-brand-strong box-border border border-transparent focus:ring-4 focus:ring-brand-medium shadow-xs font-medium leading-5 rounded-base text-sm px-3 py-2 focus:outline-none"
                        onclick="window.location.href='{{ route('area.publicDetail', $area->id) }}'">Lihat
                        Detail</button>
                </div>
            @endforeach
        </div>

    </div>
</div>
@include('layout.footer')
