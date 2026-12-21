@extends('layouts.app')
@section('title', 'Data Supir — RentDrive')

@section('content')
<!-- HEADER HALAMAN SUPIR (BIRU - PUTIH) -->
<section class="bg-white border-b border-blue-100 py-10 sm:py-12">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col lg:flex-row lg:items-end justify-between gap-6">
        <div>
            <p class="text-xs font-bold uppercase tracking-wider text-blue-600 mb-1">Tim Pengemudi Terpercaya</p>
            <h1 class="text-2xl sm:text-4xl font-extrabold text-slate-900">Data Supir Profesional</h1>
            <p class="text-sm sm:text-base text-slate-600 mt-2 max-w-2xl">
                Pengemudi berpengalaman, ramah, dan menguasai rute perjalanan wisata, dinas, maupun antar-jemput bandara.
            </p>
        </div>

        <!-- Filter Status & Pencarian -->
        <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2.5">
            <input id="driver-search" type="text" placeholder="Cari nama atau keahlian..."
                   class="px-3.5 py-2 rounded-xl bg-blue-50/60 border border-blue-100 text-xs sm:text-sm text-slate-900 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-500">

            <div class="flex flex-wrap gap-1.5">
                @foreach(['Semua', 'Tersedia', 'Bertugas'] as $st)
                    <button type="button" data-driver-status="{{ $st }}"
                            class="driver-filter-btn px-3.5 py-2 rounded-xl text-xs font-bold border transition {{ $st === 'Semua' ? 'bg-blue-600 text-white border-blue-600 shadow-sm' : 'bg-white text-slate-600 border-blue-100 hover:border-blue-300 hover:text-blue-600' }}">
                        {{ $st }}
                    </button>
                @endforeach
            </div>
        </div>
    </div>
</section>

<!-- GRID KARTU SUPIR -->
<section class="bg-blue-50/40 py-12 sm:py-16">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <div id="drivers-grid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($drivers as $d)
                @php $isAvailable = ($d->status ?? '') === 'Tersedia'; @endphp
                <div class="driver-card-item modern-card group bg-white rounded-3xl border border-blue-100/90 shadow-sm overflow-hidden flex flex-col"
                     data-status="{{ $d->status ?? 'Tersedia' }}"
                     data-search="{{ strtolower(($d->name ?? '') . ' ' . ($d->speciality ?? '') . ' ' . ($d->languages ?? '')) }}">

                    <!-- Foto Supir: Wajah Kelihatan Jelas & Utuh -->
                    <div class="relative aspect-[4/3] sm:h-72 w-full overflow-hidden bg-slate-100 border-b border-blue-100/70">
                        <img src="{{ $d->photo }}"
                             alt="{{ $d->name }}"
                             class="w-full h-full object-cover object-[50%_20%] group-hover:scale-105 transition duration-500">

                        <div class="absolute top-3 right-3">
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-bold backdrop-blur-md border {{ $isAvailable ? 'bg-emerald-50/95 text-emerald-700 border-emerald-200' : 'bg-amber-50/95 text-amber-700 border-amber-200' }}">
                                <span class="w-1.5 h-1.5 rounded-full {{ $isAvailable ? 'bg-emerald-500' : 'bg-amber-500' }}"></span>
                                {{ $d->status }}
                            </span>
                        </div>
                    </div>

                    <!-- Informasi Supir -->
                    <div class="p-5 flex-1 flex flex-col">
                        <div class="flex items-start justify-between gap-2">
                            <div>
                                <h2 class="text-lg font-extrabold text-slate-900 leading-snug">{{ $d->name }}</h2>
                                <p class="text-xs font-bold text-blue-600 mt-0.5">{{ $d->speciality }}</p>
                            </div>
                            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-blue-50 text-blue-700 text-xs font-extrabold shrink-0">
                                ★ {{ $d->rating ?? '4.9' }}
                            </span>
                        </div>

                        <div class="mt-4 pt-3.5 border-t border-slate-100 space-y-2 text-xs text-slate-600">
                            <div class="flex items-center justify-between gap-2">
                                <span class="text-slate-400 font-medium">Pengalaman</span>
                                <span class="font-bold text-slate-800">{{ $d->experience }}</span>
                            </div>
                            @if(!empty($d->languages))
                                <div class="flex items-center justify-between gap-2">
                                    <span class="text-slate-400 font-medium">Bahasa</span>
                                    <span class="font-bold text-slate-800 text-right">{{ $d->languages }}</span>
                                </div>
                            @endif
                        </div>

                        <div class="mt-auto pt-4">
                            <a href="{{ route('booking.create', ['driver' => $d->name]) }}"
                               class="w-full inline-flex items-center justify-center gap-1.5 py-2.5 px-4 rounded-xl text-xs font-bold transition {{ $isAvailable ? 'bg-blue-600 hover:bg-blue-700 text-white shadow-sm shadow-blue-600/20' : 'bg-blue-50 hover:bg-blue-100 text-blue-700' }}">
                                <span>{{ $isAvailable ? 'Pilih Supir Ini' : 'Cek Jadwal Booking' }}</span>
                                <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div id="drivers-empty" class="hidden text-center py-12 px-4 rounded-3xl bg-white border border-blue-100 mt-4">
            <p class="text-base font-extrabold text-slate-900">Supir tidak ditemukan</p>
            <p class="text-xs text-slate-500 mt-1">Coba ubah filter status atau kata kunci pencarian.</p>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
    const driverSearch = document.getElementById('driver-search');
    const driverFilterBtns = document.querySelectorAll('.driver-filter-btn');
    const driverCards = document.querySelectorAll('.driver-card-item');
    const driversEmpty = document.getElementById('drivers-empty');

    let activeDriverStatus = 'Semua';

    function filterDrivers() {
        const q = (driverSearch?.value || '').trim().toLowerCase();
        let shown = 0;

        driverCards.forEach(card => {
            const st = card.dataset.status;
            const hay = card.dataset.search || '';
            const matchSt = activeDriverStatus === 'Semua' || st === activeDriverStatus;
            const matchQ = !q || hay.includes(q);
            const visible = matchSt && matchQ;

            card.classList.toggle('hidden', !visible);
            if (visible) shown++;
        });

        driversEmpty?.classList.toggle('hidden', shown > 0);
    }

    driverFilterBtns.forEach(btn => {
        btn.addEventListener('click', () => {
            activeDriverStatus = btn.dataset.driverStatus;
            driverFilterBtns.forEach(b => {
                const active = b.dataset.driverStatus === activeDriverStatus;
                b.className = `driver-filter-btn px-3.5 py-2 rounded-xl text-xs font-bold border transition ${
                    active
                        ? 'bg-blue-600 text-white border-blue-600 shadow-sm'
                        : 'bg-white text-slate-600 border-blue-100 hover:border-blue-300 hover:text-blue-600'
                }`;
            });
            filterDrivers();
        });
    });

    driverSearch?.addEventListener('input', filterDrivers);
</script>
@endpush