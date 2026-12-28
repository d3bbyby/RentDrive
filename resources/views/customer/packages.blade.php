@extends('layouts.app')
@section('title', 'Paket Sewa — RentDrive')

@section('content')
<!-- HEADER HALAMAN PAKET (BIRU - PUTIH KREATIF & RESPONSIF) -->
<section class="page-hero py-10 sm:py-14">

    <div class="relative max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col md:flex-row md:items-end justify-between gap-5">
        <div class="max-w-2xl">
            <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 text-accent-200 text-[11px] font-extrabold uppercase tracking-wider mb-3">
                <i data-lucide="sparkles" class="w-3.5 h-3.5"></i> Pilihan Perjalanan Praktis
            </span>
            <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold tracking-tight text-white">
                Paket Sewa <span class="text-accent-300">Hemat</span>
            </h1>
            <p class="text-sm sm:text-base text-ink-200 mt-3 leading-relaxed">
                Pilih paket sesuai kebutuhan wisata, perjalanan bisnis, atau antar-jemput bandara dengan durasi jelas dan tarif transparan.
            </p>
        </div>

        <a href="{{ route('catalog') }}"
           class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-2xl bg-white/10 hover:bg-white/20 text-white border border-white/30 text-xs sm:text-sm font-bold shadow-sm transition shrink-0">
            <span>Cek Katalog & Rute</span>
            <i data-lucide="arrow-right" class="w-4 h-4"></i>
        </a>
    </div>
</section>

<!-- DAFTAR PAKET SEWA -->
<section class="bg-accent-50/50 py-12 sm:py-16">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 lg:gap-7 items-stretch">
            @foreach($packages as $pkg)
                <div class="pkg-card pkg-sheen group relative rounded-3xl p-6 sm:p-7 border transition-all duration-300 overflow-hidden flex flex-col
                    {{ $pkg->highlight
                        ? 'featured-float border-accent-600 bg-gradient-to-br from-accent-600 via-accent-600 to-accent-800 text-white shadow-xl shadow-accent-600/25 hover:shadow-2xl hover:shadow-accent-700/35 hover:-translate-y-2 md:col-span-2 lg:col-span-1'
                        : 'border-accent-100/90 bg-white text-ink-900 shadow-sm hover:shadow-xl hover:shadow-accent-900/10 hover:border-accent-300 hover:-translate-y-1.5' }}">

                    <!-- Top Badge & Icon -->
                    <div class="flex items-center justify-between gap-2 mb-4">
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-bold transition-transform duration-300 group-hover:scale-105
                            {{ $pkg->highlight ? 'bg-white/20 text-white backdrop-blur-sm' : 'bg-accent-50 text-accent-700 group-hover:bg-accent-100' }}">
                            <i data-lucide="{{ $pkg->highlight ? 'crown' : 'clock' }}" class="w-3.5 h-3.5"></i>
                            {{ $pkg->badge }} • {{ $pkg->duration }}
                        </span>

                        <span class="w-9 h-9 rounded-2xl flex items-center justify-center transition-transform duration-300 group-hover:rotate-6
                            {{ $pkg->highlight ? 'bg-white/15 text-accent-100' : 'bg-accent-50 text-accent-600' }}">
                            <i data-lucide="car-front" class="w-4 h-4"></i>
                        </span>
                    </div>

                    <h2 class="text-xl sm:text-2xl font-extrabold leading-snug">{{ $pkg->name }}</h2>

                    <div class="mt-3 pb-4 border-b {{ $pkg->highlight ? 'border-white/15' : 'border-ink-100' }}">
                        <p class="text-[11px] font-semibold uppercase tracking-wider {{ $pkg->highlight ? 'text-accent-200' : 'text-ink-400' }}">
                            Tarif Paket
                        </p>
                        <p class="text-2xl sm:text-3xl font-extrabold mt-0.5 tracking-tight transition-transform duration-300 group-hover:translate-x-0.5
                            {{ $pkg->highlight ? 'text-white' : 'text-accent-600' }}">
                            Rp {{ number_format($pkg->price, 0, ',', '.') }}
                        </p>
                    </div>

                    <ul class="mt-5 space-y-3 text-sm flex-1 {{ $pkg->highlight ? 'text-accent-50' : 'text-ink-600' }}">
                        @foreach($pkg->features as $idx => $feat)
                            <li class="flex items-start gap-2.5 transition-transform duration-300 group-hover:translate-x-1"
                                style="transition-delay: {{ $idx * 35 }}ms;">
                                <span class="mt-0.5 w-4 h-4 rounded-full flex items-center justify-center shrink-0
                                    {{ $pkg->highlight ? 'bg-white/20 text-white' : 'bg-accent-50 text-accent-600' }}">
                                    <i data-lucide="check" class="w-3 h-3"></i>
                                </span>
                                <span class="leading-snug">{{ $feat }}</span>
                            </li>
                        @endforeach
                    </ul>

                    <a href="{{ route('booking.create', ['package' => $pkg->name]) }}"
                       class="mt-7 w-full inline-flex items-center justify-center gap-2 py-3 px-4 rounded-xl font-bold text-sm transition-all duration-300 group-hover:scale-[1.02]
                       {{ $pkg->highlight
                           ? 'bg-white text-accent-700 hover:bg-accent-50 shadow-md'
                           : 'bg-accent-600 hover:bg-accent-700 text-white shadow-sm shadow-accent-600/20' }}">
                        <span>Pesan Paket Ini</span>
                        <i data-lucide="chevron-right" class="w-4 h-4"></i>
                    </a>
                </div>
            @endforeach
        </div>

        <!-- KEUNGGULAN TAMBAHAN DI BAWAH PAKET -->
        <div class="mt-10 grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div class="rounded-2xl bg-white/90 border border-accent-100 p-4 flex items-center gap-3.5 shadow-xs">
                <div class="w-10 h-10 rounded-xl bg-accent-50 text-accent-600 flex items-center justify-center shrink-0">
                    <i data-lucide="shield-check" class="w-5 h-5"></i>
                </div>
                <div>
                    <p class="text-xs font-extrabold text-ink-900">Armada Terawat</p>
                    <p class="text-[11px] text-ink-500">Pengecekan rutin & kabin bersih</p>
                </div>
            </div>

            <div class="rounded-2xl bg-white/90 border border-accent-100 p-4 flex items-center gap-3.5 shadow-xs">
                <div class="w-10 h-10 rounded-xl bg-accent-50 text-accent-600 flex items-center justify-center shrink-0">
                    <i data-lucide="user-check" class="w-5 h-5"></i>
                </div>
                <div>
                    <p class="text-xs font-extrabold text-ink-900">Supir Berpengalaman</p>
                    <p class="text-[11px] text-ink-500">Mengenal rute wisata & jalur tol</p>
                </div>
            </div>

            <div class="rounded-2xl bg-white/90 border border-accent-100 p-4 flex items-center gap-3.5 shadow-xs">
                <div class="w-10 h-10 rounded-xl bg-accent-50 text-accent-600 flex items-center justify-center shrink-0">
                    <i data-lucide="headphones" class="w-5 h-5"></i>
                </div>
                <div>
                    <p class="text-xs font-extrabold text-ink-900">Dukungan 24 Jam</p>
                    <p class="text-[11px] text-ink-500">Respons cepat selama perjalanan</p>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection