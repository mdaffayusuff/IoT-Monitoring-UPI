@include('layout.Admin.header')

<div class="p-4 border border-default border-dashed rounded-base">
    <div>
        <h1 class="mb-4 text-xl font-bold tracking-tight text-heading md:text-2xl lg:text-3xl">List Pengambilan</h1>
    </div>



    @if (session('success'))
        <div class="mb-4 p-4 text-sm text-fg-success-strong bg-success-soft border border-success-subtle rounded-base flex items-center justify-between">
            <span>{{ session('success') }}</span>
        </div>
    @endif

    <div class="relative overflow-x-auto bg-neutral-primary-soft shadow-xs rounded-base border border-default">
        <table class="w-full text-sm text-left rtl:text-right text-body">
            <thead class="bg-neutral-secondary-soft border-b border-default">
                <tr>
                    <th scope="col" class="px-6 py-3 font-medium">
                        Kode
                    </th>
                    <th scope="col" class="px-6 py-3 font-medium">
                        Nama Tempat Sampah
                    </th>
                    <th scope="col" class="px-6 py-3 font-medium">
                        Lokasi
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
                @foreach ($allBin as $bin)
                    @if ($bin->status === 'Perlu Diambil')
                        <tr class="odd:bg-neutral-primary even:bg-neutral-secondary-soft border-b border-default">
                            <th scope="row" class="px-6 py-4 font-medium text-heading whitespace-nowrap">
                                <h1 class="mb-2">{{ $bin->device_id }}</h1>
                                <span
                                    class="inline-flex items-center bg-danger-soft border border-danger-subtle text-fg-danger-strong text-xs font-medium px-1.5 py-0.5 rounded-sm mb-2">
                                    <span class="w-2 h-2 me-1 bg-danger rounded-full"></span>
                                    Perlu Diambil
                                </span>
                                @if ($bin->time_reported)
                                    <span class="block text-xs text-body font-normal mb-2">
                                        Durasi: {{ \Carbon\Carbon::parse($bin->time_reported)->diffForHumans(null, true) }}
                                    </span>
                                @endif
                                <div>
                                    <div class="inline-flex rounded-base shadow-xs -space-x-px" role="group">
                                        <form action="{{ route('attention.updateStatus', $bin->device_id) }}" method="POST" class="inline">
                                            @csrf
                                            <input type="hidden" name="status" value="Sudah Ditugaskan">
                                            <button type="submit"
                                                class="text-body bg-neutral-primary-soft border border-default hover:bg-neutral-secondary-medium hover:text-heading focus:ring-3 focus:ring-neutral-tertiary-soft font-medium leading-5 rounded-s-base text-xs px-3 py-2 focus:outline-none">
                                                Tugaskan Pengambilan
                                            </button>
                                        </form>
                                        <form action="{{ route('attention.updateStatus', $bin->device_id) }}" method="POST" class="inline">
                                            @csrf
                                            <input type="hidden" name="status" value="normal">
                                            <button type="submit"
                                                class="text-body bg-neutral-primary-soft border border-default hover:bg-neutral-secondary-medium hover:text-heading focus:ring-3 focus:ring-neutral-tertiary-soft font-medium leading-5 rounded-e-base text-xs px-3 py-2 focus:outline-none">
                                                Abaikan
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </th>
                            <td class="px-6 py-4">
                                {{ $bin->device_name ?? 'N/A' }}
                            </td>
                            <td class="px-6 py-4">
                                {{ $bin->location ?? 'N/A' }}
                            </td>
                            <td class="px-6 py-4 {{ $bin->fill_level_plastik >= 80 ? 'text-warning font-semibold' : '' }}">
                                {{ $bin->fill_level_plastik !== null ? $bin->fill_level_plastik . '%' : 'N/A' }}
                            </td>
                            <td class="px-6 py-4 {{ $bin->fill_level_logam >= 80 ? 'text-warning font-semibold' : '' }}">
                                {{ $bin->fill_level_logam !== null ? $bin->fill_level_logam . '%' : 'N/A' }}
                            </td>
                            <td class="px-6 py-4 {{ $bin->fill_level_kertas >= 80 ? 'text-warning font-semibold' : '' }}">
                                {{ $bin->fill_level_kertas !== null ? $bin->fill_level_kertas . '%' : 'N/A' }}
                            </td>
                            <td class="px-6 py-4 {{ $bin->fill_level_botolPlastik >= 80 ? 'text-warning font-semibold' : '' }}">
                                {{ $bin->fill_level_botolPlastik !== null ? $bin->fill_level_botolPlastik . '%' : 'N/A' }}
                            </td>
                            <td class="px-6 py-4 {{ $bin->fill_level_kaca >= 80 ? 'text-warning font-semibold' : '' }}">
                                {{ $bin->fill_level_kaca !== null ? $bin->fill_level_kaca . '%' : 'N/A' }}
                            </td>
                            <td class="px-6 py-4 {{ $bin->fill_level_residu >= 80 ? 'text-warning font-semibold' : '' }}">
                                {{ $bin->fill_level_residu !== null ? $bin->fill_level_residu . '%' : 'N/A' }}
                            </td>
                        </tr>
                    @elseif ($bin->status === 'Sudah Ditugaskan')
                        <tr class="odd:bg-neutral-primary even:bg-neutral-secondary-soft border-b border-default">
                            <th scope="row" class="px-6 py-4 font-medium text-heading whitespace-nowrap">
                                <h1 class="mb-2">{{ $bin->device_id }}</h1>
                                <span
                                    class="inline-flex items-center bg-warning-soft border border-warning-subtle text-fg-warning-strong text-xs font-medium px-1.5 py-0.5 rounded-sm mb-2">
                                    <span class="w-2 h-2 me-1 bg-warning rounded-full"></span>
                                    Sudah Ditugaskan
                                </span>
                                @if ($bin->time_reported)
                                    <span class="block text-xs text-body font-normal mb-2">
                                        Durasi: {{ \Carbon\Carbon::parse($bin->time_reported)->diffForHumans(null, true) }}
                                    </span>
                                @endif
                                <div>
                                    <div class="inline-flex rounded-base shadow-xs -space-x-px" role="group">
                                        <button type="button" data-modal-target="select-modal-{{ $bin->device_id }}" data-modal-toggle="select-modal-{{ $bin->device_id }}"
                                            class="text-body bg-neutral-primary-soft border border-default hover:bg-neutral-secondary-medium hover:text-heading focus:ring-3 focus:ring-neutral-tertiary-soft font-medium leading-5 rounded-s-base text-xs px-3 py-2 focus:outline-none">
                                            Selesai
                                        </button>
                                        <form action="{{ route('attention.updateStatus', $bin->device_id) }}" method="POST" class="inline">
                                            @csrf
                                            <input type="hidden" name="status" value="Perlu Diambil">
                                            <button type="submit"
                                                class="text-body bg-neutral-primary-soft border border-default hover:bg-neutral-secondary-medium hover:text-heading focus:ring-3 focus:ring-neutral-tertiary-soft font-medium leading-5 rounded-e-base text-xs px-3 py-2 focus:outline-none">
                                                Batalkan
                                            </button>
                                        </form>
                                    </div>

                                    <div id="select-modal-{{ $bin->device_id }}" tabindex="-1" aria-hidden="true"
                                        class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full md:inset-0 h-[calc(100%-1rem)] max-h-full font-normal whitespace-normal text-left">
                                        <div class="relative p-4 w-full max-w-md max-h-full">
                                            <!-- Modal content -->
                                            <div
                                                class="relative bg-neutral-primary-soft border border-default rounded-base shadow-sm p-4 md:p-6">
                                                <!-- Modal header -->
                                                <div
                                                    class="flex items-center justify-between border-b border-default pb-4 md:pb-5">
                                                    <h3 class="text-lg font-medium text-heading">
                                                        Konfirmasi Selesai Pengambilan
                                                    </h3>
                                                    <button type="button"
                                                        class="text-body bg-transparent hover:bg-neutral-tertiary hover:text-heading rounded-base text-sm w-9 h-9 ms-auto inline-flex justify-center items-center"
                                                        data-modal-hide="select-modal-{{ $bin->device_id }}">
                                                        <svg class="w-5 h-5" aria-hidden="true"
                                                            xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                            fill="none" viewBox="0 0 24 24">
                                                            <path stroke="currentColor" stroke-linecap="round"
                                                                stroke-linejoin="round" stroke-width="2"
                                                                d="M6 18 17.94 6M18 18 6.06 6" />
                                                        </svg>
                                                        <span class="sr-only">Close modal</span>
                                                    </button>
                                                </div>
                                                <!-- Modal body -->
                                                <form action="{{ route('attention.updateStatus', $bin->device_id) }}" method="POST">
                                                    @csrf
                                                    <input type="hidden" name="status" value="normal">
                                                    <div class="pt-4 md:pt-6">
                                                        <p class="text-body mb-4">Pilih jenis sampah yang telah diambil:</p>
                                                        <ul class="space-y-2 mb-6">
                                                            @foreach (['plastik' => 'Plastik', 'logam' => 'Logam', 'kertas' => 'Kertas', 'botolPlastik' => 'Botol Plastik', 'kaca' => 'Kaca', 'residu' => 'Residu'] as $key => $label)
                                                                @php
                                                                    $fillField = 'fill_level_' . $key;
                                                                    $fillValue = $bin->$fillField;
                                                                @endphp
                                                                <li>
                                                                    <label class="flex items-center space-x-3 w-full p-3 text-body bg-neutral-primary-soft border border-default rounded-base cursor-pointer hover:bg-neutral-secondary-medium">
                                                                        <input type="checkbox" name="wastes[]" value="{{ $key }}"
                                                                            class="rounded text-brand focus:ring-brand w-4 h-4"
                                                                            {{ $fillValue >= 80 ? 'checked' : '' }}>
                                                                        <span class="text-sm font-medium">{{ $label }} ({{ $fillValue !== null ? $fillValue . '%' : '0%' }})</span>
                                                                    </label>
                                                                </li>
                                                            @endforeach
                                                        </ul>
                                                        <button type="submit"
                                                            class="w-full inline-flex items-center justify-center text-white bg-brand hover:bg-brand-strong box-border border border-transparent focus:ring-4 focus:ring-brand-medium shadow-xs font-medium leading-5 rounded-base text-sm px-4 py-2.5 focus:outline-none">
                                                            Konfirmasi Selesai
                                                        </button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </th>
                            <td class="px-6 py-4">
                                {{ $bin->device_name ?? 'N/A' }}
                            </td>
                            <td class="px-6 py-4">
                                {{ $bin->location ?? 'N/A' }}
                            </td>
                            <td class="px-6 py-4 {{ $bin->fill_level_plastik >= 80 ? 'text-warning font-semibold' : '' }}">
                                {{ $bin->fill_level_plastik !== null ? $bin->fill_level_plastik . '%' : 'N/A' }}
                            </td>
                            <td class="px-6 py-4 {{ $bin->fill_level_logam >= 80 ? 'text-warning font-semibold' : '' }}">
                                {{ $bin->fill_level_logam !== null ? $bin->fill_level_logam . '%' : 'N/A' }}
                            </td>
                            <td class="px-6 py-4 {{ $bin->fill_level_kertas >= 80 ? 'text-warning font-semibold' : '' }}">
                                {{ $bin->fill_level_kertas !== null ? $bin->fill_level_kertas . '%' : 'N/A' }}
                            </td>
                            <td class="px-6 py-4 {{ $bin->fill_level_botolPlastik >= 80 ? 'text-warning font-semibold' : '' }}">
                                {{ $bin->fill_level_botolPlastik !== null ? $bin->fill_level_botolPlastik . '%' : 'N/A' }}
                            </td>
                            <td class="px-6 py-4 {{ $bin->fill_level_kaca >= 80 ? 'text-warning font-semibold' : '' }}">
                                {{ $bin->fill_level_kaca !== null ? $bin->fill_level_kaca . '%' : 'N/A' }}
                            </td>
                            <td class="px-6 py-4 {{ $bin->fill_level_residu >= 80 ? 'text-warning font-semibold' : '' }}">
                                {{ $bin->fill_level_residu !== null ? $bin->fill_level_residu . '%' : 'N/A' }}
                            </td>
                        </tr>
                    @endif
                @endforeach
            </tbody>
        </table>
    </div>
</div>
 @include('layout.Admin.footer')
