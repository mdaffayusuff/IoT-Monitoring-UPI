@include('layout.Admin.header')

<div class="p-4 border border-default border-dashed rounded-base">

    <div>
        <h1 class="mb-4 text-xl font-bold tracking-tight text-heading md:text-2xl lg:text-3xl">Pengaturan</h1>
    </div>

    @if (session('success'))
        <div class="mb-4 p-4 text-sm text-fg-success-strong bg-success-soft border border-success-subtle rounded-base flex items-center justify-between">
            <span>{{ session('success') }}</span>
        </div>
    @endif

    <div class='p-10'>
        <div class='mb-10'>
            <div class='flex justify-between mb-4'>
                <div>
                    <h1 class="font-semibold text-xl">
                        Massa Jenis Sampah per Kategori
                    </h1>
                    <p class="text-body font-light">
                        Lihat massa jenis saat ini untuk setiap kategori sampah, masukkan berat aktual dari pengangkutan
                        terakhir untuk mengkalibrasi baseline.
                    </p>
                </div>
            </div>

            <div class="relative overflow-x-auto bg-neutral-primary-soft shadow-xs rounded-base border border-default">
                <table class="w-full text-sm text-left rtl:text-right text-body">
                    <thead
                        class="text-sm text-body bg-neutral-secondary-medium border-b border-t border-default-medium">
                        <tr>
                            <th class="px-6 py-3 font-medium">Id</th>
                            <th class="px-6 py-3 font-medium">Kategori</th>
                            <th class="px-6 py-3 font-medium">Massa Jenis saat ini (kg/m3)</th>
                            <th class="px-6 py-3 font-medium">Perkiraan berat (kg)</th>
                            <th class="px-6 py-3 font-medium">Perkiraan diperbarui</th>
                            <th class="px-6 py-3 font-medium">Berat aktual (kg)</th>
                            <th class="px-6 py-3 font-medium">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($wasteCategories as $category)
                            @php $latest = $category->readings()->latest()->first(); @endphp
                            <tr
                                class="bg-neutral-primary-soft border-b border-default hover:bg-neutral-secondary-medium">
                                <th scope="row" class="px-6 py-4 font-medium text-heading whitespace-nowrap">
                                    {{ $category->id }}</th>
                                <td class="px-6 py-4">{{ $category->name }}</td>
                                <td class="px-6 py-4" id="density-{{ $category->id }}">
                                    {{ number_format($category->density_kg_m3, 2) }}</td>
                                <td class="px-6 py-4">
                                    {{ $latest ? number_format($latest->estimated_weight_kg, 2) : '' }}</td>
                                <td class="px-6 py-4">{{ $latest ? $latest->updated_at->format('Y-m-d H:i') : '' }}
                                </td>
                                <td class="px-6 py-4">
                                    <input type="number" step="0.01" min="0"
                                        id="actual-input-{{ $category->id }}"
                                        class="bg-neutral-secondary-medium border border-default-medium text-heading text-sm rounded-base block w-36 px-2 py-1"
                                        placeholder="kg">
                                </td>
                                <td class="px-6 py-4">
                                    <button type="button" id="btn-{{ $category->id }}"
                                        onclick="updateActualWeight('{{ $latest ? $latest->id : '' }}', '{{ $category->id }}')"
                                        class="inline-flex items-center text-white bg-secondary border border-default hover:bg-tertiary font-medium rounded-base text-sm px-3 py-1.5">
                                        Simpan
                                    </button>
                                    @if (!$latest)
                                        <p class="text-xs text-body mt-2">Tidak ada pembacaan terakhir; tidak dapat
                                            memperbarui tanpa `WasteReading` terkait.</p>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>    
        <div class='mb-10'>
            <div class='flex justify-between mb-4'>
                <div>
                    <h1 class="font-semibold text-xl">
                        List Lokasi
                    </h1>
                    <p class="text-body font-light">
                        Atur lokasi-lokasi yang akan dipantau oleh sistem.
                    </p>
                </div>
            </div>

            <div class="p-4 flex items-center justify-between space-x-4">
                <label for="input-group-1" class="sr-only">Search</label>
                <div class="relative">
                    <div class="absolute inset-y-0 start-0 flex items-center ps-3 pointer-events-none">
                        <svg class="w-4 h-4 text-body" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                            width="24" height="24" fill="none" viewBox="0 0 24 24">
                            <path stroke="currentColor" stroke-linecap="round" stroke-width="2"
                                d="m21 21-3.5-3.5M17 10a7 7 0 1 1-14 0 7 7 0 0 1 14 0Z" />
                        </svg>
                    </div>
                    <input type="text" id="input-group-1"
                        class="block w-full max-w-96 ps-9 pe-3 py-2 bg-neutral-secondary-medium border border-default-medium text-heading text-sm rounded-base focus:ring-brand focus:border-brand shadow-xs placeholder:text-body"
                        placeholder="Search">
                </div>
                <button data-modal-target="lokasi-modal" data-modal-toggle="lokasi-modal"
                    class="shrink-0 inline-flex items-center justify-center text-body bg-neutral-secondary-medium box-border border border-default-medium hover:bg-neutral-tertiary-medium hover:text-heading focus:ring-4 focus:ring-neutral-tertiary shadow-xs font-medium leading-5 rounded-base text-sm px-3 py-2 focus:outline-none"
                    type="button">
                    <svg class="w-6 h-6 text-gray-800" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                        width="24" height="24" fill="none" viewBox="0 0 24 24">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M5 12h14m-7 7V5" />
                    </svg>
                </button>
                <div id="lokasi-modal" tabindex="-1" aria-hidden="true"
                    class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full md:inset-0 h-[calc(100%-1rem)] max-h-full">
                    <div class="relative p-4 w-full max-w-md max-h-full">
                        <!-- Modal content -->
                        <div
                            class="relative bg-neutral-primary-soft border border-default rounded-base shadow-sm p-4 md:p-6">
                            <!-- Modal header -->
                            <div class="flex items-center justify-between border-b border-default pb-4 md:pb-5">
                                <h3 class="text-lg font-medium text-heading">
                                    Tambah Lokasi
                                </h3>
                                <button type="button"
                                    class="text-body bg-transparent hover:bg-neutral-tertiary hover:text-heading rounded-base text-sm w-9 h-9 ms-auto inline-flex justify-center items-center"
                                    data-modal-hide="lokasi-modal">
                                    <svg class="w-5 h-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                                        width="24" height="24" fill="none" viewBox="0 0 24 24">
                                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                                stroke-width="2" d="M6 18 17.94 6M18 18 6.06 6" />
                                        </svg>
                                        <span class="sr-only">Close modal</span>
                                    </button>
                            </div>
                            <!-- Modal body -->
                            <form action="{{ route('add_location') }}" method="POST">
                                @csrf
                                <div class="grid gap-4 grid-cols-2 py-4 md:py-6">
                                    <div class="col-span-2">
                                        <label for="location_name"
                                            class="block mb-2.5 text-sm font-medium text-heading">Nama Lokasi</label>
                                        <input type="text" name="location_name" id="location_name"
                                            class="bg-neutral-secondary-medium border border-default-medium text-heading text-sm rounded-base focus:ring-brand focus:border-brand block w-full px-3 py-2.5 shadow-xs placeholder:text-body"
                                            placeholder="Ketik nama lokasi" required="">
                                    </div>
                                </div>
                                <div class="flex items-center justify-end space-x-4 border-t border-default pt-4 md:pt-6">
                                    <button data-modal-hide="lokasi-modal" type="button"
                                        class="text-body bg-neutral-secondary-medium box-border border border-default-medium hover:bg-neutral-tertiary-medium hover:text-heading focus:ring-4 focus:ring-neutral-tertiary shadow-xs font-medium leading-5 rounded-base text-sm px-4 py-2.5 focus:outline-none">Cancel</button>
                                    <button type="submit"
                                        class="inline-flex items-center  text-white bg-brand hover:bg-brand-strong box-border border border-transparent focus:ring-4 focus:ring-brand-medium shadow-xs font-medium leading-5 rounded-base text-sm px-4 py-2.5 focus:outline-none">
                                        <svg class="w-4 h-4 me-1.5 -ms-0.5" aria-hidden="true"
                                            xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                            fill="none" viewBox="0 0 24 24">
                                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                                stroke-width="2" d="M5 12h14m-7 7V5" />
                                        </svg>
                                        Tambahkan lokasi
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <div class="relative overflow-x-auto bg-neutral-primary-soft shadow-xs rounded-base border border-default">

                <table class="w-full text-sm text-left rtl:text-right text-body">
                    <thead
                        class="text-sm text-body bg-neutral-secondary-medium border-b border-t border-default-medium">
                        <tr>
                            <th scope="col" class="px-6 py-3 font-medium">
                                Id
                            </th>
                            <th scope="col" class="px-6 py-3 font-medium">
                                Nama Lokasi
                            </th>
                            <th scope="col" class="px-6 py-3 font-medium">
                                Edit
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($locs as $loc)
                            <tr
                                class="bg-neutral-primary-soft border-b border-default hover:bg-neutral-secondary-medium">
                                <th scope="row" class="px-6 py-4 font-medium text-heading whitespace-nowrap">
                                    {{ $loc->id }}
                                </th>
                                <td class="px-6 py-4">
                                    {{ $loc->location_name }}
                                </td>
                                <td class="px-6 py-4">
                                    <button data-modal-target="lokasi-edit-modal-{{ $loc->id }}"
                                        data-modal-toggle="lokasi-edit-modal-{{ $loc->id }}"
                                        class="shrink-0 inline-flex items-center justify-center text-body bg-neutral-secondary-medium box-border border border-default-medium hover:bg-neutral-tertiary-medium hover:text-heading focus:ring-4 focus:ring-neutral-tertiary shadow-xs font-medium leading-5 rounded-base text-sm px-3 py-2 focus:outline-none"
                                        type="button">
                                        <svg class="w-6 h-6 text-gray-800" aria-hidden="true"
                                            xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                            fill="currentColor" viewBox="0 0 24 24">
                                            <path fill-rule="evenodd"
                                                d="M14 4.182A4.136 4.136 0 0 1 16.9 3c1.087 0 2.13.425 2.899 1.182A4.01 4.01 0 0 1 21 7.037c0 1.068-.43 2.092-1.194 2.849L18.5 11.214l-5.8-5.71 1.287-1.31.012-.012Zm-2.717 2.763L6.186 12.13l2.175 2.141 5.063-5.218-2.141-2.108Zm-6.25 6.886-1.98 5.849a.992.992 0 0 0 .245 1.026 1.03 1.03 0 0 0 1.043.242L10.282 19l-5.25-5.168Zm6.954 4.01 5.096-5.186-2.218-2.183-5.063 5.218 2.185 2.15Z"
                                                clip-rule="evenodd" />
                                        </svg>

                                    </button>
                                    <div id="lokasi-edit-modal-{{ $loc->id }}" tabindex="-1" aria-hidden="true"
                                        class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full md:inset-0 h-[calc(100%-1rem)] max-h-full">
                                        <div class="relative p-4 w-full max-w-lg max-h-full">
                                            <!-- Modal content -->
                                            <div
                                                class="relative bg-neutral-primary-soft border border-default rounded-base shadow-sm p-4 md:p-6">
                                                <!-- Modal header -->
                                                <div
                                                    class="flex items-center justify-between border-b border-default pb-4 md:pb-5">
                                                    <h3 class="text-lg font-medium text-heading">
                                                        Edit Lokasi
                                                    </h3>
                                                    <button type="button"
                                                        class="text-body bg-transparent hover:bg-neutral-tertiary hover:text-heading rounded-base text-sm w-9 h-9 ms-auto inline-flex justify-center items-center"
                                                        data-modal-hide="lokasi-edit-modal-{{ $loc->id }}">
                                                        <svg class="w-5 h-5" aria-hidden="true"
                                                            xmlns="http://www.w3.org/2000/svg" width="24"
                                                            height="24" fill="none" viewBox="0 0 24 24">
                                                            <path stroke="currentColor" stroke-linecap="round"
                                                                stroke-linejoin="round" stroke-width="2"
                                                                d="M6 18 17.94 6M18 18 6.06 6" />
                                                        </svg>
                                                        <span class="sr-only">Close modal</span>
                                                    </button>
                                                </div>
                                                <!-- Modal body -->
                                                <form action="{{ route('edit_del_location', $loc->id) }}"
                                                    method="POST">
                                                    @csrf
                                                    <div class="grid gap-4 grid-cols-2 py-4 md:py-6">
                                                        <div class="col-span-2">
                                                            <label for="location_name"
                                                                class="block mb-2.5 text-sm font-medium text-heading">Nama
                                                                Lokasi</label>
                                                            <input type="text" name="location_name"
                                                                id="location_name"
                                                                class="bg-neutral-secondary-medium border border-default-medium text-heading text-sm rounded-base focus:ring-brand focus:border-brand block w-full px-3 py-2.5 shadow-xs placeholder:text-body"
                                                                placeholder="Ketik nama lokasi" required=""
                                                                value="{{ $loc->location_name }}">
                                                        </div>
                                                    </div>
                                                    <div
                                                        class="flex items-center justify-between border-t border-default pt-4 md:pt-6">
                                                        <button type="submit" name="action" value="hapus"
                                                            onclick="return confirm('Apakah Anda yakin ingin menghapus lokasi ini?')"
                                                            class="inline-flex items-center  text-white bg-danger hover:bg-danger-strong box-border border border-transparent focus:ring-4 focus:ring-danger-medium shadow-xs font-medium leading-5 rounded-base text-sm px-4 py-2.5 focus:outline-none">
                                                            Hapus Lokasi
                                                        </button>
                                                        <div class="flex items-center space-x-4">
                                                            <button data-modal-hide="lokasi-edit-modal-{{ $loc->id }}"
                                                                type="button"
                                                                class="text-body bg-neutral-secondary-medium box-border border border-default-medium hover:bg-neutral-tertiary-medium hover:text-heading focus:ring-4 focus:ring-neutral-tertiary shadow-xs font-medium leading-5 rounded-base text-sm px-4 py-2.5 focus:outline-none">Batal</button>
                                                            <button type="submit" name="action" value="simpan"
                                                                class="inline-flex items-center  text-white bg-brand hover:bg-brand-strong box-border border border-transparent focus:ring-4 focus:ring-brand-medium shadow-xs font-medium leading-5 rounded-base text-sm px-4 py-2.5 focus:outline-none">
                                                                Simpan ubahan
                                                            </button>
                                                        </div>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

        </div>

        <div class='mb-10'>
            <div class='flex justify-between mb-4'>
                <div>
                    <h1 class="font-semibold text-xl">
                        List Tipe Tempat Sampah
                    </h1>
                    <p class="text-body font-light">
                        Atur tipe-tipe tempat sampah yang akan dipantau oleh sistem.
                    </p>
                </div>
            </div>

            <div class="p-4 flex items-center justify-between space-x-4">
                <label for="input-group-1" class="sr-only">Search</label>
                <div class="relative">
                    <div class="absolute inset-y-0 start-0 flex items-center ps-3 pointer-events-none">
                        <svg class="w-4 h-4 text-body" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                            width="24" height="24" fill="none" viewBox="0 0 24 24">
                            <path stroke="currentColor" stroke-linecap="round" stroke-width="2"
                                d="m21 21-3.5-3.5M17 10a7 7 0 1 1-14 0 7 7 0 0 1 14 0Z" />
                        </svg>
                    </div>
                    <input type="text" id="input-group-1"
                        class="block w-full max-w-96 ps-9 pe-3 py-2 bg-neutral-secondary-medium border border-default-medium text-heading text-sm rounded-base focus:ring-brand focus:border-brand shadow-xs placeholder:text-body"
                        placeholder="Search">
                </div>
                <button data-modal-target="bintype-modal" data-modal-toggle="bintype-modal"
                    class="shrink-0 inline-flex items-center justify-center text-body bg-neutral-secondary-medium box-border border border-default-medium hover:bg-neutral-tertiary-medium hover:text-heading focus:ring-4 focus:ring-neutral-tertiary shadow-xs font-medium leading-5 rounded-base text-sm px-3 py-2 focus:outline-none"
                    type="button">
                    <svg class="w-6 h-6 text-gray-800" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                        width="24" height="24" fill="none" viewBox="0 0 24 24">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M5 12h14m-7 7V5" />
                    </svg>
                </button>
                <div id="bintype-modal" tabindex="-1" aria-hidden="true"
                    class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full md:inset-0 h-[calc(100%-1rem)] max-h-full">
                    <div class="relative p-4 w-full max-w-md max-h-full">
                        <div
                            class="relative bg-neutral-primary-soft border border-default rounded-base shadow-sm p-4 md:p-6">
                            <div class="flex items-center justify-between border-b border-default pb-4 md:pb-5">
                                <h3 class="text-lg font-medium text-heading">
                                    Tambah Tipe Tempat Sampah
                                </h3>
                                <button type="button"
                                    class="text-body bg-transparent hover:bg-neutral-tertiary hover:text-heading rounded-base text-sm w-9 h-9 ms-auto inline-flex justify-center items-center"
                                    data-modal-hide="bintype-modal">
                                    <svg class="w-5 h-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                                        width="24" height="24" fill="none" viewBox="0 0 24 24">
                                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                                stroke-width="2" d="M6 18 17.94 6M18 18 6.06 6" />
                                        </svg>
                                        <span class="sr-only">Close modal</span>
                                    </button>
                            </div>
                            <form action="{{ route('add_bintype') }}" method="POST">
                                @csrf
                                <div class="grid gap-4 grid-cols-2 py-4 md:py-6">
                                    <div class="col-span-2">
                                        <label for="type_name"
                                            class="block mb-2.5 text-sm font-medium text-heading">Kode
                                            Tipe
                                            Tempat Sampah</label>
                                        <input type="text" name="type_name" id="type_name"
                                            class="bg-neutral-secondary-medium border border-default-medium text-heading text-sm rounded-base focus:ring-brand focus:border-brand block w-full px-3 py-2.5 shadow-xs placeholder:text-body"
                                            placeholder="Ketik kode jenis tempat sampah" required="">
                                    </div>
                                    <div class="col-span-2">
                                        <label for="height_dimension"
                                            class="block mb-2.5 text-sm font-medium text-heading">Tinggi
                                            Tempat Sampah (cm)</label>
                                        <input type="text" name="height_dimension" id="height_dimension"
                                            class="bg-neutral-secondary-medium border border-default-medium text-heading text-sm rounded-base focus:ring-brand focus:border-brand block w-full px-3 py-2.5 shadow-xs placeholder:text-body"
                                            placeholder="Ketik tinggi tempat sampah (cm)" required="">
                                    </div>
                                    <div class="col-span-2">
                                        <label for="volume_cap"
                                            class="block mb-2.5 text-sm font-medium text-heading">Volume
                                            Tempat Sampah (Liter)</label>
                                        <input type="text" name="volume_cap" id="volume_cap"
                                            class="bg-neutral-secondary-medium border border-default-medium text-heading text-sm rounded-base focus:ring-brand focus:border-brand block w-full px-3 py-2.5 shadow-xs placeholder:text-body"
                                            placeholder="Ketik volume tempat sampah (Liter)" required="">
                                    </div>
                                </div>
                                <div class="flex items-center justify-end space-x-4 border-t border-default pt-4 md:pt-6">
                                    <button data-modal-hide="bintype-modal" type="button"
                                        class="text-body bg-neutral-secondary-medium box-border border border-default-medium hover:bg-neutral-tertiary-medium hover:text-heading focus:ring-4 focus:ring-neutral-tertiary shadow-xs font-medium leading-5 rounded-base text-sm px-4 py-2.5 focus:outline-none">Cancel</button>
                                    <button type="submit"
                                        class="inline-flex items-center  text-white bg-brand hover:bg-brand-strong box-border border border-transparent focus:ring-4 focus:ring-brand-medium shadow-xs font-medium leading-5 rounded-base text-sm px-4 py-2.5 focus:outline-none">
                                        <svg class="w-4 h-4 me-1.5 -ms-0.5" aria-hidden="true"
                                            xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                            fill="none" viewBox="0 0 24 24">
                                            <path stroke="currentColor" stroke-linecap="round"
                                                stroke-linejoin="round" stroke-width="2" d="M5 12h14m-7 7V5" />
                                        </svg>
                                        Tambahkan tipe
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <div class="relative overflow-x-auto bg-neutral-primary-soft shadow-xs rounded-base border border-default">

                <table class="w-full text-sm text-left rtl:text-right text-body">
                    <thead
                        class="text-sm text-body bg-neutral-secondary-medium border-b border-t border-default-medium">
                        <tr>
                            <th scope="col" class="px-6 py-3 font-medium">
                                Id
                            </th>
                            <th scope="col" class="px-6 py-3 font-medium">
                                Kode
                            </th>
                            <th scope="col" class="px-6 py-3 font-medium">
                                Tinggi (cm)
                            </th>
                            <th scope="col" class="px-6 py-3 font-medium">
                                Volume (Liter)
                            </th>
                            <th scope="col" class="px-6 py-3 font-medium">
                                Aksi
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($binTypes as $bin)
                            <tr
                                class="bg-neutral-primary-soft border-b border-default hover:bg-neutral-secondary-medium">

                                <th scope="row" class="px-6 py-4 font-medium text-heading whitespace-nowrap">
                                    {{ $bin->id }}
                                </th>
                                <td class="px-6 py-4">
                                    {{ $bin->type_name }}
                                </td>
                                <td class="px-6 py-4">
                                    {{ $bin->height_dimension }} cm
                                </td>
                                <td class="px-6 py-4">
                                    {{ $bin->volume_cap }} Liter
                                </td>
                                <td class="px-6 py-4">
                                    <button data-modal-target="bintype-edit-modal-{{ $bin->id }}"
                                        data-modal-toggle="bintype-edit-modal-{{ $bin->id }}"
                                        class="shrink-0 inline-flex items-center justify-center text-body bg-neutral-secondary-medium box-border border border-default-medium hover:bg-neutral-tertiary-medium hover:text-heading focus:ring-4 focus:ring-neutral-tertiary shadow-xs font-medium leading-5 rounded-base text-sm px-3 py-2 focus:outline-none"
                                        type="button">
                                        <svg class="w-6 h-6 text-gray-800" aria-hidden="true"
                                            xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                            fill="currentColor" viewBox="0 0 24 24">
                                            <path fill-rule="evenodd"
                                                d="M14 4.182A4.136 4.136 0 0 1 16.9 3c1.087 0 2.13.425 2.899 1.182A4.01 4.01 0 0 1 21 7.037c0 1.068-.43 2.092-1.194 2.849L18.5 11.214l-5.8-5.71 1.287-1.31.012-.012Zm-2.717 2.763L6.186 12.13l2.175 2.141 5.063-5.218-2.141-2.108Zm-6.25 6.886-1.98 5.849a.992.992 0 0 0 .245 1.026 1.03 1.03 0 0 0 1.043.242L10.282 19l-5.25-5.168Zm6.954 4.01 5.096-5.186-2.218-2.183-5.063 5.218 2.185 2.15Z"
                                                clip-rule="evenodd" />
                                        </svg>
                                    </button>
                                    <div id="bintype-edit-modal-{{ $bin->id }}" tabindex="-1"
                                        aria-hidden="true"
                                        class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full md:inset-0 h-[calc(100%-1rem)] max-h-full">
                                        <div class="relative p-4 w-full max-w-lg max-h-full">
                                            <!-- Modal content -->
                                            <div
                                                class="relative bg-neutral-primary-soft border border-default rounded-base shadow-sm p-4 md:p-6">
                                                <!-- Modal header -->
                                                <div
                                                    class="flex items-center justify-between border-b border-default pb-4 md:pb-5">
                                                    <h3 class="text-lg font-medium text-heading">
                                                        Edit Tipe Tempat Sampah
                                                    </h3>
                                                    <button type="button"
                                                        class="text-body bg-transparent hover:bg-neutral-tertiary hover:text-heading rounded-base text-sm w-9 h-9 ms-auto inline-flex justify-center items-center"
                                                        data-modal-hide="bintype-edit-modal-{{ $bin->id }}">
                                                        <svg class="w-5 h-5" aria-hidden="true"
                                                            xmlns="http://www.w3.org/2000/svg" width="24"
                                                            height="24" fill="none" viewBox="0 0 24 24">
                                                            <path stroke="currentColor" stroke-linecap="round"
                                                                stroke-linejoin="round" stroke-width="2"
                                                                d="M6 18 17.94 6M18 18 6.06 6" />
                                                        </svg>
                                                        <span class="sr-only">Close modal</span>
                                                    </button>
                                                </div>
                                                <!-- Modal body -->
                                                <form action="{{ route('edit_del_bintype', $bin->id) }}"
                                                    method="POST">
                                                    @csrf
                                                    <div class="grid gap-4 grid-cols-2 py-4 md:py-6">
                                                        <div class="col-span-2">
                                                            <label for="type_name"
                                                                class="block mb-2.5 text-sm font-medium text-heading">Kode
                                                                Tipe Tempat Sampah</label>
                                                            <input type="text" name="type_name" id="type_name"
                                                                class="bg-neutral-secondary-medium border border-default-medium text-heading text-sm rounded-base focus:ring-brand focus:border-brand block w-full px-3 py-2.5 shadow-xs placeholder:text-body"
                                                                placeholder="Ketik kode tipe tempat sampah"
                                                                required="" value="{{ $bin->type_name }}">
                                                        </div>
                                                        <div class="col-span-2">
                                                            <label for="height_dimension"
                                                                class="block mb-2.5 text-sm font-medium text-heading">Tinggi (cm)</label>
                                                            <input type="text" name="height_dimension"
                                                                id="height_dimension"
                                                                class="bg-neutral-secondary-medium border border-default-medium text-heading text-sm rounded-base focus:ring-brand focus:border-brand block w-full px-3 py-2.5 shadow-xs placeholder:text-body"
                                                                placeholder="Ketik tinggi tempat sampah (cm)"
                                                                required="" value="{{ $bin->height_dimension }}">
                                                        </div>

                                                        <div class="col-span-2">
                                                            <label for="volume_cap"
                                                                class="block mb-2.5 text-sm font-medium text-heading">Volume (Liter)</label>
                                                            <input type="text" name="volume_cap" id="volume_cap"
                                                                class="bg-neutral-secondary-medium border border-default-medium text-heading text-sm rounded-base focus:ring-brand focus:border-brand block w-full px-3 py-2.5 shadow-xs placeholder:text-body"
                                                                placeholder="Ketik volume tempat sampah (Liter)"
                                                                required="" value="{{ $bin->volume_cap }}">
                                                        </div>
                                                    </div>
                                                    <div
                                                        class="flex items-center justify-between border-t border-default pt-4 md:pt-6">
                                                        <button type="submit" name="action" value="hapus"
                                                            onclick="return confirm('Apakah Anda yakin ingin menghapus tipe tempat sampah ini?')"
                                                            class="inline-flex items-center  text-white bg-danger hover:bg-danger-strong box-border border border-transparent focus:ring-4 focus:ring-danger-medium shadow-xs font-medium leading-5 rounded-base text-sm px-4 py-2.5 focus:outline-none">
                                                            Hapus Tipe
                                                        </button>
                                                        <div class="flex items-center space-x-4">
                                                            <button data-modal-hide="bintype-edit-modal-{{ $bin->id }}"
                                                                type="button"
                                                                class="text-body bg-neutral-secondary-medium box-border border border-default-medium hover:bg-neutral-tertiary-medium hover:text-heading focus:ring-4 focus:ring-neutral-tertiary shadow-xs font-medium leading-5 rounded-base text-sm px-4 py-2.5 focus:outline-none">Batal</button>
                                                            <button type="submit" name="action" value="simpan"
                                                                class="inline-flex items-center  text-white bg-brand hover:bg-brand-strong box-border border border-transparent focus:ring-4 focus:ring-brand-medium shadow-xs font-medium leading-5 rounded-base text-sm px-4 py-2.5 focus:outline-none">
                                                                Simpan ubahan
                                                            </button>
                                                        </div>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </td>

                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</div>

@include('layout.Admin.footer')

<script>
    async function updateActualWeight(readingId, categoryId) {
        const input = document.getElementById('actual-input-' + categoryId);
        const btn = document.getElementById('btn-' + categoryId);
        const densityEl = document.getElementById('density-' + categoryId);

        if (!readingId) {
            alert('Tidak ada pembacaan terakhir untuk kategori ini.');
            return;
        }

        const value = parseFloat(input.value);
        if (isNaN(value) || value < 0) {
            alert('Masukkan berat aktual yang valid (>= 0).');
            return;
        }

        btn.disabled = true;

        try {
            const tokenMeta = document.querySelector('meta[name="csrf-token"]');
            const csrf = tokenMeta ? tokenMeta.getAttribute('content') : '';

            const res = await fetch('/api/waste-readings/' + readingId + '/actual-weight', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrf,
                },
                body: JSON.stringify({
                    actual_weight_kg: value
                })
            });

            const data = await res.json();

            if (res.ok) {
                if (data.calibrated_density_kg_m3 !== undefined) {
                    densityEl.innerText = parseFloat(data.calibrated_density_kg_m3).toFixed(2);
                }
                alert(data.message || 'Berhasil diperbarui');
            } else {
                alert(data.message || 'Gagal memperbarui');
            }
        } catch (e) {
            console.error(e);
            alert('Terjadi kesalahan saat mengirimkan data.');
        } finally {
            btn.disabled = false;
        }
    }
</script>
