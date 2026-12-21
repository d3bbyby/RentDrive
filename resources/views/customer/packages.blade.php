@extends('layouts.app')
@section('title', 'Paket Sewa — RentDrive')

@section('content')
<!-- HEADER HALAMAN PAKET (BIRU - PUTIH KREATIF & RESPONSIF) -->
<section class="relative overflow-hidden bg-gradient-to-br from-white via-blue-50/50 to-white border-b border-blue-100 py-10 sm:py-14">
    <div class="pointer-events-none absolute -top-24 -right-24 w-72 h-72 rounded-full bg-blue-100/70 blur-3xl"></div>
    <div class="pointer-events-none absolute -bottom-24 -left-24 w-64 h-64 rounded-full bg-sky-100/60 blur-3xl"></div>

    <div class="relative max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col md:flex-row md:items-end justify-between gap-5">
        <div class="max-w-2xl">
            <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-blue-100/80 text-blue-700 text-[11px] font-extrabold uppercase tracking-wider mb-3">
                <i data-lucide="sparkles" class="w-3.5 h-3.5"></i> Pilihan Perjalanan Praktis
            </span>
            <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold tracking-tight text-slate-900">
                Paket Sewa <span class="text-blue-600">Hemat</span>
            </h1>
            <p class="text-sm sm:text-base text-slate-600 mt-3 leading-relaxed">
                Pilih paket sesuai kebutuhan wisata, perjalanan bisnis, atau antar-jemput bandara dengan durasi jelas dan tarif transparan.
            </p>
        </div>

        <a href="{{ route('catalog') }}"
           class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-white hover:bg-blue-50 text-blue-700 border border-blue-200 text-xs sm:text-sm font-bold shadow-sm transition shrink-0">
            <span>Cek Katalog & Rute</span>
            <i data-lucide="arrow-right" class="w-4 h-4"></i>
        </a>
    </div>
</section>

<!-- DAFTAR PAKET SEWA -->
<section class="bg-blue-50/50 py-12 sm:py-16">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 lg:gap-7 items-stretch">
            @foreach($packages as $pkg)
                <div class="pkg-card pkg-sheen group relative rounded-3xl p-6 sm:p-7 border transition-all duration-300 overflow-hidden flex flex-col
                    {{ $pkg->highlight
                        ? 'featured-float border-blue-600 bg-gradient-to-br from-blue-600 via-blue-600 to-blue-800 text-white shadow-xl shadow-blue-600/25 hover:shadow-2xl hover:shadow-blue-700/35 hover:-translate-y-2 md:col-span-2 lg:col-span-1'
                        : 'border-blue-100/90 bg-white text-slate-900 shadow-sm hover:shadow-xl hover:shadow-blue-900/10 hover:border-blue-300 hover:-translate-y-1.5' }}">

                    <!-- Top Badge & Icon -->
                    <div class="flex items-center justify-between gap-2 mb-4">
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-bold transition-transform duration-300 group-hover:scale-105
                            {{ $pkg->highlight ? 'bg-white/20 text-white backdrop-blur-sm' : 'bg-blue-50 text-blue-700 group-hover:bg-blue-100' }}">
                            <i data-lucide="{{ $pkg->highlight ? 'crown' : 'clock' }}" class="w-3.5 h-3.5"></i>
                            {{ $pkg->badge }} • {{ $pkg->duration }}
                        </span>

                        <span class="w-9 h-9 rounded-2xl flex items-center justify-center transition-transform duration-300 group-hover:rotate-6
                            {{ $pkg->highlight ? 'bg-white/15 text-blue-100' : 'bg-blue-50 text-blue-600' }}">
                            <i data-lucide="car-front" class="w-4 h-4"></i>
                        </span>
                    </div>

                    <h2 class="text-xl sm:text-2xl font-extrabold leading-snug">{{ $pkg->name }}</h2>

                    <div class="mt-3 pb-4 border-b {{ $pkg->highlight ? 'border-white/15' : 'border-slate-100' }}">
                        <p class="text-[11px] font-semibold uppercase tracking-wider {{ $pkg->highlight ? 'text-blue-200' : 'text-slate-400' }}">
                            Tarif Paket
                        </p>
                        <p class="text-2xl sm:text-3xl font-extrabold mt-0.5 tracking-tight transition-transform duration-300 group-hover:translate-x-0.5
                            {{ $pkg->highlight ? 'text-white' : 'text-blue-600' }}">
                            Rp {{ number_format($pkg->price, 0, ',', '.') }}
                        </p>
                    </div>

                    <ul class="mt-5 space-y-3 text-sm flex-1 {{ $pkg->highlight ? 'text-blue-50' : 'text-slate-600' }}">
                        @foreach($pkg->features as $idx => $feat)
                            <li class="flex items-start gap-2.5 transition-transform duration-300 group-hover:translate-x-1"
                                style="transition-delay: {{ $idx * 35 }}ms;">
                                <span class="mt-0.5 w-4 h-4 rounded-full flex items-center justify-center shrink-0
                                    {{ $pkg->highlight ? 'bg-white/20 text-white' : 'bg-blue-50 text-blue-600' }}">
                                    <i data-lucide="check" class="w-3 h-3"></i>
                                </span>
                                <span class="leading-snug">{{ $feat }}</span>
                            </li>
                        @endforeach
                    </ul>

                    <a href="{{ route('booking.create', ['package' => $pkg->name]) }}"
                       class="mt-7 w-full inline-flex items-center justify-center gap-2 py-3 px-4 rounded-xl font-bold text-sm transition-all duration-300 group-hover:scale-[1.02]
                       {{ $pkg->highlight
                           ? 'bg-white text-blue-700 hover:bg-blue-50 shadow-md'
                           : 'bg-blue-600 hover:bg-blue-700 text-white shadow-sm shadow-blue-600/20' }}">
                        <span>Pesan Paket Ini</span>
                        <i data-lucide="chevron-right" class="w-4 h-4"></i>
                    </a>
                </div>
            @endforeach
        </div>

        <!-- KEUNGGULAN TAMBAHAN DI BAWAH PAKET -->
        <div class="mt-10 grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div class="rounded-2xl bg-white/90 border border-blue-100 p-4 flex items-center gap-3.5 shadow-xs">
                <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center shrink-0">
                    <i data-lucide="shield-check" class="w-5 h-5"></i>
                </div>
                <div>
                    <p class="text-xs font-extrabold text-slate-900">Armada Terawat</p>
                    <p class="text-[11px] text-slate-500">Pengecekan rutin & kabin bersih</p>
                </div>
            </div>

            <div class="rounded-2xl bg-white/90 border border-blue-100 p-4 flex items-center gap-3.5 shadow-xs">
                <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center shrink-0">
                    <i data-lucide="user-check" class="w-5 h-5"></i>
                </div>
                <div>
                    <p class="text-xs font-extrabold text-slate-900">Supir Berpengalaman</p>
                    <p class="text-[11px] text-slate-500">Mengenal rute wisata & jalur tol</p>
                </div>
            </div>

            <div class="rounded-2xl bg-white/90 border border-blue-100 p-4 flex items-center gap-3.5 shadow-xs">
                <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center shrink-0">
                    <i data-lucide="headphones" class="w-5 h-5"></i>
                </div>
                <div>
                    <p class="text-xs font-extrabold text-slate-900">Dukungan 24 Jam</p>
                    <p class="text-[11px] text-slate-500">Respons cepat selama perjalanan</p>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection