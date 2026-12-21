@extends('layouts.app')
@section('title', 'Katalog & Rute — RentDrive')

@section('content')
<!-- HEADER HALAMAN BIRU-PUTIH -->
<section class="bg-white border-b border-blue-100 py-10 sm:py-12">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <p class="text-xs font-bold uppercase tracking-wider text-blue-600 mb-1">Armada & Tarif Rute</p>
        <h1 class="text-2xl sm:text-4xl font-extrabold text-slate-900">Katalog Mobil & Estimasi Rute</h1>
        <p class="text-sm sm:text-base text-slate-600 mt-2 max-w-2xl">
            Pilih golongan mobil, cari armada favoritmu, dan sesuaikan rute perjalanan untuk melihat estimasi tarif secara transparan.
        </p>

        <!-- PANEL FILTER & PILIHAN RUTE -->
        <div class="mt-7 p-4 sm:p-5 rounded-3xl bg-blue-50/70 border border-blue-100 grid grid-cols-1 lg:grid-cols-12 gap-4 items-end">
            <!-- Cari Mobil -->
            <div class="lg:col-span-4">
                <label for="catalog-search" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                    Cari Mobil / Merek
                </label>
                <div class="relative">
                    <input id="catalog-search" type="text" placeholder="Contoh: Brio, Zenix, Civic..."
                           class="w-full px-4 py-2.5 rounded-xl bg-white border border-blue-100 text-sm text-slate-900 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
            </div>

            <!-- Pilihan Rute / Durasi -->
            <div class="lg:col-span-4">
                <label for="catalog-route" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                    Pilih Rute Perjalanan
                </label>
                <select id="catalog-route"
                        class="w-full px-4 py-2.5 rounded-xl bg-white border border-blue-100 text-sm font-semibold text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="1" data-label="Harian / Dalam Kota (1x Tarif Dasar)" selected>
                        Harian / Dalam Kota (Malang & Batu)
                    </option>
                    <option value="1.25" data-label="Wisata Bromo / Sekitar Malang (+25%)">
                        Wisata Bromo / Sekitar Malang
                    </option>
                    <option value="1.4" data-label="Antar Jemput Bandara Juanda / Surabaya (+40%)">
                        Antar Jemput Bandara Juanda / Surabaya
                    </option>
                </select>
            </div>

            <!-- Filter Golongan -->
            <div class="lg:col-span-4">
                <span class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                    Golongan Mobil
                </span>
                <div class="flex flex-wrap gap-1.5">
                    @foreach(['Semua', 'City Car', 'MPV', 'Sedan', 'SUV'] as $cat)
                        <button type="button" data-cat="{{ $cat }}"
                                class="catalog-cat-btn px-3 py-2 rounded-xl text-xs font-bold border transition {{ $cat === 'Semua' ? 'bg-blue-600 text-white border-blue-600 shadow-sm' : 'bg-white text-slate-600 border-blue-100 hover:border-blue-300 hover:text-blue-600' }}">
                            {{ $cat }}
                        </button>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Info Rute Aktif -->
        <div class="mt-4 flex flex-wrap items-center justify-between gap-2 text-xs text-slate-600">
            <p>
                Rute aktif: <strong id="active-route-label" class="text-blue-700">Harian / Dalam Kota (1x Tarif Dasar)</strong>
            </p>
            <p id="catalog-count" class="font-semibold text-slate-500">
                Menampilkan {{ count($cars) }} armada
            </p>
        </div>
    </div>
</section>

<!-- GRID ARMADA -->
<section class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div id="catalog-grid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($cars as $car)
            <div class="catalog-car-item"
                 data-category="{{ $car->category }}"
                 data-name="{{ strtolower($car->brand . ' ' . $car->name . ' ' . $car->category) }}"
                 data-base-price="{{ $car->price }}">
                @include('partials.car-card', ['car' => $car])
            </div>
        @endforeach
    </div>

    <!-- Pesan Jika Tidak Ada Hasil -->
    <div id="catalog-empty" class="hidden text-center py-14 px-4 rounded-3xl bg-white border border-blue-100 mt-4">
        <p class="text-base font-extrabold text-slate-900">Armada tidak ditemukan</p>
        <p class="text-xs text-slate-500 mt-1">Coba pilih golongan lain atau hapus kata kunci pencarian.</p>
        <button type="button" id="reset-catalog-btn"
                class="mt-4 px-5 py-2 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold transition">
            Reset Filter
        </button>
    </div>
</section>
@endsection

@push('scripts')
<script>
    const searchInput = document.getElementById('catalog-search');
    const routeSelect = document.getElementById('catalog-route');
    const activeRouteLabel = document.getElementById('active-route-label');
    const catButtons = document.querySelectorAll('.catalog-cat-btn');
    const carItems = document.querySelectorAll('.catalog-car-item');
    const countText = document.getElementById('catalog-count');
    const emptyBox = document.getElementById('catalog-empty');
    const resetBtn = document.getElementById('reset-catalog-btn');

    let selectedCategory = 'Semua';

    function formatRupiah(num) {
        return 'Rp ' + Math.round(num).toLocaleString('id-ID');
    }

    function updateCatalog() {
        const keyword = (searchInput.value || '').trim().toLowerCase();
        const multiplier = parseFloat(routeSelect.value || '1');
        const selectedOption = routeSelect.options[routeSelect.selectedIndex];
        activeRouteLabel.textContent = selectedOption.dataset.label || selectedOption.text;

        let visibleCount = 0;

        carItems.forEach(item => {
            const cat = item.dataset.category;
            const name = item.dataset.name;
            const basePrice = parseFloat(item.dataset.basePrice || '0');

            const matchCat = selectedCategory === 'Semua' || cat === selectedCategory;
            const matchSearch = !keyword || name.includes(keyword);
            const show = matchCat && matchSearch;

            item.classList.toggle('hidden', !show);

            if (show) {
                visibleCount++;
                const estimated = basePrice * multiplier;
                item.querySelectorAll('*').forEach(el => {
                    if (el.children.length === 0 && el.textContent.includes('Rp ')) {
                        const suffix = el.textContent.includes('/hr') ? '/hr' : '';
                        el.textContent = formatRupiah(estimated) + suffix;
                    }
                });
            }
        });

        countText.textContent = `Menampilkan ${visibleCount} armada`;
        emptyBox.classList.toggle('hidden', visibleCount > 0);
    }

    catButtons.forEach(btn => {
        btn.addEventListener('click', () => {
            selectedCategory = btn.dataset.cat;
            catButtons.forEach(b => {
                const active = b.dataset.cat === selectedCategory;
                b.className = `catalog-cat-btn px-3 py-2 rounded-xl text-xs font-bold border transition ${
                    active
                        ? 'bg-blue-600 text-white border-blue-600 shadow-sm'
                        : 'bg-white text-slate-600 border-blue-100 hover:border-blue-300 hover:text-blue-600'
                }`;
            });
            updateCatalog();
        });
    });

    searchInput.addEventListener('input', updateCatalog);
    routeSelect.addEventListener('change', updateCatalog);

    resetBtn?.addEventListener('click', () => {
        searchInput.value = '';
        routeSelect.selectedIndex = 0;
        selectedCategory = 'Semua';
        catButtons.forEach(b => {
            b.className = `catalog-cat-btn px-3 py-2 rounded-xl text-xs font-bold border transition ${
                b.dataset.cat === 'Semua'
                    ? 'bg-blue-600 text-white border-blue-600 shadow-sm'
                    : 'bg-white text-slate-600 border-blue-100 hover:border-blue-300 hover:text-blue-600'
            }`;
        });
        updateCatalog();
    });

    updateCatalog();
</script>
@endpush