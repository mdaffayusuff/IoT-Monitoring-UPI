@include('layout.Admin.header')

<div class="p-4 border border-default border-dashed rounded-base">
    <div>
        <h1 class="mb-4 text-xl font-bold tracking-tight text-heading md:text-2xl lg:text-3xl">Tempat Sampah</h1>
    </div>

    @if (session('success'))
        <div class="mb-4 p-4 text-sm text-fg-success-strong bg-success-soft border border-success-subtle rounded-base flex items-center justify-between">
            <span>{{ session('success') }}</span>
        </div>
    @endif


    <form action="{{ route('area.trashbin') }}" method="GET" class="p-4 flex items-center justify-between space-x-4">
        <label for="trash-search" class="sr-only">Search</label>
        <div class="relative">
            <div class="absolute inset-y-0 start-0 flex items-center ps-3 pointer-events-none">
                <svg class="w-4 h-4 text-body" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24"
                    height="24" fill="none" viewBox="0 0 24 24">
                    <path stroke="currentColor" stroke-linecap="round" stroke-width="2"
                        d="m21 21-3.5-3.5M17 10a7 7 0 1 1-14 0 7 7 0 0 1 14 0Z" />
                </svg>
            </div>
            <input type="text" id="trash-search" name="search" value="{{ request('search') }}"
                class="block w-full max-w-96 ps-9 pe-3 py-2 bg-neutral-secondary-medium border border-default-medium text-heading text-sm rounded-base focus:ring-brand focus:border-brand shadow-xs placeholder:text-body"
                placeholder="Cari kode, nama, lokasi">
        </div>
    </form>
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
                    <tr class="odd:bg-neutral-primary even:bg-neutral-secondary-soft border-b border-default">
                        <th scope="row" class="px-6 py-4 font-medium text-heading whitespace-nowrap">
                            <h1 class="mb-2">{{ $bin->device_id }}</h1>
                            <span
                                class="inline-flex items-center bg-success-soft border border-success-subtle text-fg-success-strong text-xs font-medium px-1.5 py-0.5 rounded-sm mb-2">
                                <span class="w-2 h-2 me-1 bg-success rounded-full"></span>
                                {{ $bin->updated_at ? \Carbon\Carbon::parse($bin->updated_at)->diffForHumans() : 'N/A' }}
                            </span>
                            <div>
                                <button type="button"
                                    data-modal-target="edit-bin-modal-{{ $bin->device_id }}"
                                    data-modal-toggle="edit-bin-modal-{{ $bin->device_id }}"
                                    class="text-body bg-neutral-primary-soft border border-default hover:bg-neutral-secondary-medium hover:text-heading focus:ring-4 focus:ring-neutral-tertiary-soft shadow-xs font-medium leading-5 rounded-base text-sm px-4 py-2.5 focus:outline-none">
                                    <svg class="w-6 h-6 text-gray-800" aria-hidden="true"
                                        xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                        fill="currentColor" viewBox="0 0 24 24">
                                        <path fill-rule="evenodd"
                                            d="M9.586 2.586A2 2 0 0 1 11 2h2a2 2 0 0 1 2 2v.089l.473.196.063-.063a2.002 2.002 0 0 1 2.828 0l1.414 1.414a2 2 0 0 1 0 2.827l-.063.064.196.473H20a2 2 0 0 1 2 2v2a2 2 0 0 1-2 2h-.089l-.196.473.063.063a2.002 2.002 0 0 1 0 2.828l-1.414 1.414a2 2 0 0 1-2.828 0l-.063-.063-.473.196V20a2 2 0 0 1-2 2h-2a2 2 0 0 1-2-2v-.089l-.473-.196-.063.063a2.002 2.002 0 0 1-2.828 0l-1.414-1.414a2 2 0 0 1 0-2.827l.063-.064L4.089 15H4a2 2 0 0 1-2-2v-2a2 2 0 0 1 2-2h.09l.195-.473-.063-.063a2 2 0 0 1 0-2.828l1.414-1.414a2 2 0 0 1 2.827 0l.064.063L9 4.089V4a2 2 0 0 1 .586-1.414ZM8 12a4 4 0 1 1 8 0 4 4 0 0 1-8 0Z"
                                            clip-rule="evenodd" />
                                    </svg>
                                </button>

                                <div id="edit-bin-modal-{{ $bin->device_id }}" tabindex="-1" aria-hidden="true"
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
                                                    data-modal-hide="edit-bin-modal-{{ $bin->device_id }}">
                                                    <svg class="w-5 h-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                                                        width="24" height="24" fill="none" viewBox="0 0 24 24">
                                                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2" d="M6 18 17.94 6M18 18 6.06 6" />
                                                    </svg>
                                                    <span class="sr-only">Close modal</span>
                                                </button>
                                            </div>
                                            <!-- Modal body -->
                                            <form action="{{ route('trashbin.update', $bin->device_id) }}" method="POST">
                                                @csrf
                                                <div class="grid gap-4 grid-cols-2 py-4 md:py-6">
                                                    <div class="col-span-2">
                                                        <label for="device_name-{{ $bin->device_id }}"
                                                            class="block mb-2.5 text-sm font-medium text-heading">Nama Tempat Sampah</label>
                                                        <input type="text" name="device_name" id="device_name-{{ $bin->device_id }}"
                                                            class="bg-neutral-secondary-medium border border-default-medium text-heading text-sm rounded-base focus:ring-brand focus:border-brand block w-full px-3 py-2.5 shadow-xs placeholder:text-body"
                                                            placeholder="Ketik nama tempat sampah" required value="{{ $bin->device_name }}">
                                                    </div>
                                                    <div class="col-span-2">
                                                        <label for="location_id-{{ $bin->device_id }}"
                                                            class="block mb-2.5 text-sm font-medium text-heading">Lokasi</label>
                                                        <select name="location_id" id="location_id-{{ $bin->device_id }}"
                                                            class="bg-neutral-secondary-medium border border-default-medium text-heading text-sm rounded-base focus:ring-brand focus:border-brand block w-full px-3 py-2.5 shadow-xs" required>
                                                            @foreach ($allLocations as $loc)
                                                                <option value="{{ $loc->id }}" {{ $bin->location_id == $loc->id ? 'selected' : '' }}>
                                                                    {{ $loc->location_name }}
                                                                </option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                    <div class="col-span-2">
                                                        <label for="trashbin_type-{{ $bin->device_id }}"
                                                            class="block mb-2.5 text-sm font-medium text-heading">Tipe Tempat Sampah</label>
                                                        <select name="trashbin_type" id="trashbin_type-{{ $bin->device_id }}"
                                                            class="bg-neutral-secondary-medium border border-default-medium text-heading text-sm rounded-base focus:ring-brand focus:border-brand block w-full px-3 py-2.5 shadow-xs">
                                                            <option value="">Pilih Tipe</option>
                                                            @foreach ($binTypes as $type)
                                                                <option value="{{ $type->id }}" {{ $bin->trashbin_type == $type->id ? 'selected' : '' }}>
                                                                    {{ $type->type_name }}
                                                                </option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="flex items-center justify-between border-t border-default pt-4 md:pt-6">
                                                    <button type="button"
                                                        data-modal-target="delete-confirm-modal-{{ $bin->device_id }}"
                                                        data-modal-toggle="delete-confirm-modal-{{ $bin->device_id }}"
                                                        data-modal-hide="edit-bin-modal-{{ $bin->device_id }}"
                                                        class="inline-flex items-center text-white bg-danger hover:bg-danger-strong box-border border border-transparent focus:ring-4 focus:ring-danger-medium shadow-xs font-medium leading-5 rounded-base text-sm px-4 py-2.5 focus:outline-none">
                                                        Hapus
                                                    </button>
                                                    <div class="flex items-center space-x-4">
                                                        <button data-modal-hide="edit-bin-modal-{{ $bin->device_id }}" type="button"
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

                                <div id="delete-confirm-modal-{{ $bin->device_id }}" tabindex="-1" aria-hidden="true"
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
                                                    data-modal-hide="delete-confirm-modal-{{ $bin->device_id }}">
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
                                                    Apakah Anda yakin ingin menghapus tempat sampah <strong>{{ $bin->device_name ?? $bin->device_id }}</strong>? Tindakan ini tidak dapat dibatalkan.
                                                </p>
                                            </div>
                                            <!-- Modal footer -->
                                            <form action="{{ route('trashbin.delete', $bin->device_id) }}" method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <div class="flex items-center justify-between border-t border-default pt-4 md:pt-6">
                                                    <button type="submit"
                                                        class="inline-flex items-center text-white bg-danger hover:bg-danger-strong box-border border border-transparent focus:ring-4 focus:ring-danger-medium shadow-xs font-medium leading-5 rounded-base text-sm px-4 py-2.5 focus:outline-none">
                                                        Ya, Hapus
                                                    </button>
                                                    <button data-modal-hide="delete-confirm-modal-{{ $bin->device_id }}" type="button"
                                                        class="text-body bg-neutral-secondary-medium box-border border border-default-medium hover:bg-neutral-tertiary-medium hover:text-heading focus:ring-4 focus:ring-neutral-tertiary shadow-xs font-medium leading-5 rounded-base text-sm px-4 py-2.5 focus:outline-none">Batal</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </th>

                        <td class="px-6 py-4">
                            {{ $bin->type_name ?? 'N/A' }}
                        </td>

                        <td class="px-6 py-4">
                            {{ $bin->device_name ?? 'N/A' }}
                        </td>
                        <td class="px-6 py-4">
                            {{ $bin->location ?? 'N/A' }}
                        </td>

                        <td
                            class="px-6 py-4
                        {{ $bin->fill_level_plastik !== null && $bin->fill_level_plastik >= 80 ? 'text-warning' : '' }}
                        ">
                            {{ $bin->fill_level_plastik !== null ? $bin->fill_level_plastik . '%' : 'N/A' }}
                        </td>
                        <td
                            class="px-6 py-4
                        {{ $bin->fill_level_kertas !== null && $bin->fill_level_kertas >= 80 ? 'text-warning' : '' }}
                        ">
                            {{ $bin->fill_level_kertas !== null ? $bin->fill_level_kertas . '%' : 'N/A' }}
                        </td>
                        <td
                            class="px-6 py-4
                        {{ $bin->fill_level_logam !== null && $bin->fill_level_logam >= 80 ? 'text-warning' : '' }}
                        ">
                            {{ $bin->fill_level_logam !== null ? $bin->fill_level_logam . '%' : 'N/A' }}
                        </td>
                        <td
                            class="px-6 py-4
                        {{ $bin->fill_level_botolPlastik !== null && $bin->fill_level_botolPlastik >= 80 ? 'text-warning' : '' }}
                        ">
                            {{ $bin->fill_level_botolPlastik !== null ? $bin->fill_level_botolPlastik . '%' : 'N/A' }}
                        </td>
                        <td
                            class="px-6 py-4
                        {{ $bin->fill_level_kaca !== null && $bin->fill_level_kaca >= 80 ? 'text-warning' : '' }}
                        ">
                            {{ $bin->fill_level_kaca !== null ? $bin->fill_level_kaca . '%' : 'N/A' }}
                        </td>
                        <td
                            class="px-6 py-4
                        {{ $bin->fill_level_residu !== null && $bin->fill_level_residu >= 80 ? 'text-warning' : '' }}
                        ">
                            {{ $bin->fill_level_residu !== null ? $bin->fill_level_residu . '%' : 'N/A' }}
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>


@include('layout.Admin.footer')
