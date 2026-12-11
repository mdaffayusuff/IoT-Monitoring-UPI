@include('layout.Admin.header')

<div class="p-4 border border-default border-dashed rounded-base">
    <div>
        <h1 class="mb-4 text-xl font-bold tracking-tight text-heading md:text-2xl lg:text-3xl">Daerah</h1>
    </div>

    <form action="{{ route('area.area') }}" method="GET" class="p-4 flex items-center justify-between space-x-4">
        <label for="area-search" class="sr-only">Search</label>
        <div class="relative">
            <div class="absolute inset-y-0 start-0 flex items-center ps-3 pointer-events-none">
                <svg class="w-4 h-4 text-body" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24"
                    height="24" fill="none" viewBox="0 0 24 24">
                    <path stroke="currentColor" stroke-linecap="round" stroke-width="2"
                        d="m21 21-3.5-3.5M17 10a7 7 0 1 1-14 0 7 7 0 0 1 14 0Z" />
                </svg>
            </div>
            <input type="text" id="area-search" name="search" value="{{ request('search') }}"
                class="block w-full max-w-96 ps-9 pe-3 py-2 bg-neutral-secondary-medium border border-default-medium text-heading text-sm rounded-base focus:ring-brand focus:border-brand shadow-xs placeholder:text-body"
                placeholder="Cari nama lokasi">
        </div>
    </form>

    <div class="relative overflow-x-auto bg-neutral-primary-soft shadow-xs rounded-base border border-default">
        <table class="w-full text-sm text-left rtl:text-right text-body">
            <thead class="bg-neutral-secondary-soft border-b border-default">
                <tr>
                    <th scope="col" class="px-6 py-3 font-medium">
                        Nama
                    </th>
                    <th scope="col" class="px-6 py-3 font-medium">
                        Kapasitas Total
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

                @foreach ($allLoc as $loc)
                    <tr class="odd:bg-neutral-primary even:bg-neutral-secondary-soft border-b border-default">
                        <th scope="row" class="px-6 py-4 font-medium text-heading whitespace-nowrap">
                            <h1 class="mb-2">{{ $loc->location_name }}</h1>
                            <a href="{{ route('area.detail', $loc->id) }}">
                                <span
                                    class="inline-flex items-center bg-success-soft border border-success-subtle text-fg-success-strong text-xs font-medium px-1.5 py-0.5 rounded-sm">
                                    Detail
                                </span>
                            </a>
                        </th>
                        <td class="px-6 py-4">
                            <?php
                            $allCap = [$loc->iotMonitors->avg('fill_level_plastik'), $loc->iotMonitors->avg('fill_level_logam'), $loc->iotMonitors->avg('fill_level_kertas'), $loc->iotMonitors->avg('fill_level_botolPlastik'), $loc->iotMonitors->avg('fill_level_kaca'), $loc->iotMonitors->avg('fill_level_residu')];

                            $filtered = array_filter($allCap, fn($val) => !is_null($val));
                            $average = count($filtered) > 0 ? array_sum($filtered) / count($filtered) : null;
                            ?>

                            {{ $average != 'N/A' ? number_format($average) . '%' : 'N/A' }}
                        </td>
                        <td
                            class="px-6 py-4
                    {{ $loc->iotMonitors->avg('fill_level_plastik') != null && $loc->iotMonitors->avg('fill_level_plastik') >= 80 ? 'text-warning' : '' }}">
                            {{ $loc->iotMonitors->avg('fill_level_plastik') != null ? number_format($loc->iotMonitors->avg('fill_level_plastik')) . '%' : 'N/A' }}
                        </td>
                        <td
                            class="px-6 py-4
                    {{ $loc->iotMonitors->avg('fill_level_logam') != null && $loc->iotMonitors->avg('fill_level_logam') >= 80 ? 'text-warning' : '' }}">
                            {{ $loc->iotMonitors->avg('fill_level_logam') != null ? number_format($loc->iotMonitors->avg('fill_level_logam')) . '%' : 'N/A' }}
                        </td>
                        <td
                            class="px-6 py-4
                    {{ $loc->iotMonitors->avg('fill_level_kertas') != null && $loc->iotMonitors->avg('fill_level_kertas') >= 80 ? 'text-warning' : '' }}">
                            {{ $loc->iotMonitors->avg('fill_level_kertas') != null ? number_format($loc->iotMonitors->avg('fill_level_kertas')) . '%' : 'N/A' }}
                        </td>
                        <td
                            class="px-6 py-4
                    {{ $loc->iotMonitors->avg('fill_level_botolPlastik') != null && $loc->iotMonitors->avg('fill_level_botolPlastik') >= 80 ? 'text-warning' : '' }}">
                            {{ $loc->iotMonitors->avg('fill_level_botolPlastik') != null ? number_format($loc->iotMonitors->avg('fill_level_botolPlastik')) . '%' : 'N/A' }}
                        </td>
                        <td
                            class="px-6 py-4
                    {{ $loc->iotMonitors->avg('fill_level_kaca') != null && $loc->iotMonitors->avg('fill_level_kaca') >= 80 ? 'text-warning' : '' }}">
                            {{ $loc->iotMonitors->avg('fill_level_kaca') != null ? number_format($loc->iotMonitors->avg('fill_level_kaca')) . '%' : 'N/A' }}
                        </td>
                        <td
                            class="px-6 py-4
                    {{ $loc->iotMonitors->avg('fill_level_residu') != null && $loc->iotMonitors->avg('fill_level_residu') >= 80 ? 'text-warning' : '' }}">
                            {{ $loc->iotMonitors->avg('fill_level_residu') != null ? number_format($loc->iotMonitors->avg('fill_level_residu')) . '%' : 'N/A' }}
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>


@include('layout.Admin.footer')
