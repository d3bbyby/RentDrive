@extends('layouts.app')
@section('title', 'Beranda — RentDrive')

@section('content')
<!-- HERO: Konten Lebih Tengah + Showroom/Mobil Berjejer + Lingkaran Kanan -->
<section class="relative overflow-hidden bg-slate-950 text-white py-12 sm:py-16 lg:py-20">
    <img src="{{ asset('images/showroom-rentdrive.jpg') }}"
         onerror="this.src='https://images.unsplash.com/photo-1560958089-b8a1929cea89?auto=format&fit=crop&w=1600&q=80'"
         alt="Showroom dan Armada Mobil RentDrive"
         class="absolute inset-0 w-full h-full object-cover object-center opacity-40">
    <div class="absolute inset-0 bg-gradient-to-r from-slate-950 via-slate-950/85 to-blue-950/70"></div>

    <div class="relative max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-center">
            <!-- KIRI -->
            <div class="lg:col-span-7 space-y-5 text-center lg:text-left lg:pl-4">
                <span class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-blue-600/35 backdrop-blur-md border border-blue-300/50 text-xs sm:text-sm font-bold tracking-wide text-blue-100">
                    <span class="w-2.5 h-2.5 rounded-full bg-blue-300 animate-pulse"></span>
                    Malang • Jawa Timur • 24 Jam
                </span>

                <h1 class="text-3xl sm:text-5xl lg:text-6xl font-extrabold tracking-tight leading-[1.1]">
                    Sewa Mobil<br>
                    <span class="text-blue-300">Terpercaya</span><br>
                    di RentDrive
                </h1>

                <p class="text-slate-100 text-base sm:text-lg leading-relaxed max-w-xl mx-auto lg:mx-0">
                    Jelajahi perjalanan bisnis maupun wisata dengan nyaman bersama kami. Armada lengkap, tarif rute jelas, siap antar jemput 24 jam. Lepas kunci atau include supir!
                </p>

                <div class="flex flex-wrap items-center justify-center lg:justify-start gap-3 pt-2">
                    <a href="{{ route('catalog') }}"
                       class="px-6 sm:px-7 py-3.5 rounded-full bg-blue-600 hover:bg-blue-500 text-white font-bold text-sm sm:text-base shadow-lg shadow-blue-600/30 transition transform hover:-translate-y-0.5">
                        Lihat Armada
                    </a>
                    <a href="https://wa.me/6281234567890" target="_blank" rel="noopener"
                       class="px-6 sm:px-7 py-3.5 rounded-full bg-white/10 hover:bg-white/20 text-white border-2 border-blue-300/80 font-bold text-sm sm:text-base transition transform hover:-translate-y-0.5">
                        WhatsApp Kami
                    </a>
                </div>
            </div>

            <!-- KANAN: Hanya Garis Orbit & Buletan Kecil yang Muter -->
            <div class="lg:col-span-5 flex justify-center">
                <div class="relative w-64 h-64 sm:w-80 sm:h-80 md:w-92 md:h-92 flex items-center justify-center float-slow">
                    <!-- Ring Orbit Berputar (Hanya Garis + 2 Buletan Kecil) -->
                    <div class="absolute inset-0 rounded-full border border-dashed border-blue-400/50 orbit-spin pointer-events-none">
                        <span class="hidden sm:block absolute -left-1.5 top-1/2 -translate-y-1/2 w-3 h-3 rounded-full bg-blue-400 shadow-lg shadow-blue-400/60"></span>
                        <span class="hidden sm:block absolute bottom-3 right-12 w-2.5 h-2.5 rounded-full bg-white shadow-lg"></span>
                    </div>

                    <!-- Badge Diam -->
                    <div class="hidden sm:flex items-center gap-1.5 absolute -top-1 right-2 z-10 bg-white text-slate-900 px-3.5 py-1.5 rounded-full text-xs font-extrabold shadow-lg border border-blue-200">
                        <i data-lucide="sparkles" class="w-4 h-4 text-blue-600"></i> Siap Antar
                    </div>

                    <!-- Lingkaran Utama Diam -->
                    <div class="relative w-52 h-52 sm:w-68 sm:h-68 md:w-76 md:h-76 rounded-full p-2 bg-gradient-to-br from-blue-400 via-white to-blue-600 shadow-2xl shadow-blue-950/70">
                        <div class="w-full h-full rounded-full overflow-hidden bg-slate-900 relative flex items-center justify-center">
                            <img src="{{ asset('images/lingkaran-rentdrive.jpg') }}"
                                 onerror="this.src='https://images.unsplash.com/photo-1506744038136-46273834b3fb?auto=format&fit=crop&w=900&q=80'"
                                 alt="Highlight RentDrive"
                                 class="w-full h-full object-cover object-center">
                            <div class="absolute inset-x-0 bottom-0 bg-slate-950/90 py-4 px-4 text-center border-t border-white/10">
                                <p class="text-base font-extrabold tracking-tight text-white">Rent<span class="text-blue-400">Drive</span></p>
                                <p class="text-[11px] font-bold tracking-[0.18em] uppercase text-blue-200">Rental & Tours</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- BARIS INFORMASI RINGKAS -->
<section class="reveal-section bg-white border-b border-blue-100">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-6 sm:py-8">
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-6">
            <a href="{{ route('catalog') }}" class="group p-4 sm:p-5 rounded-2xl bg-blue-50/70 hover:bg-blue-100/70 border border-blue-200/80 transition transform hover:-translate-y-1 text-center">
                <p class="text-xl sm:text-2xl font-extrabold text-blue-700">4 Kelas</p>
                <p class="text-xs sm:text-sm font-semibold text-slate-700 mt-1">City Car, MPV, Sedan, SUV</p>
            </a>
            <a href="{{ route('catalog') }}" class="group p-4 sm:p-5 rounded-2xl bg-blue-50/70 hover:bg-blue-100/70 border border-blue-200/80 transition transform hover:-translate-y-1 text-center">
                <p class="text-xl sm:text-2xl font-extrabold text-blue-700">Rute Jelas</p>
                <p class="text-xs sm:text-sm font-semibold text-slate-700 mt-1">Dalam Kota, Wisata & Bandara</p>
            </a>
            <a href="{{ route('packages') }}" class="group p-4 sm:p-5 rounded-2xl bg-blue-50/70 hover:bg-blue-100/70 border border-blue-200/80 transition transform hover:-translate-y-1 text-center">
                <p class="text-xl sm:text-2xl font-extrabold text-blue-700">3 Paket</p>
                <p class="text-xs sm:text-sm font-semibold text-slate-700 mt-1">City, Keluarga & Bandara</p>
            </a>
            <a href="{{ route('drivers') }}" class="group p-4 sm:p-5 rounded-2xl bg-blue-50/70 hover:bg-blue-100/70 border border-blue-200/80 transition transform hover:-translate-y-1 text-center">
                <p class="text-xl sm:text-2xl font-extrabold text-blue-700">24 Jam</p>
                <p class="text-xs sm:text-sm font-semibold text-slate-700 mt-1">Siap Antar & Lepas Kunci</p>
            </a>
        </div>
    </div>
</section>

<!-- 1. LAYANAN UTAMA (KONTRAS TINGGI + HOVER & FOCUS JELAS) -->
<section class="reveal-section max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 pt-12 sm:pt-16 pb-6">
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-2 mb-8">
        <div>
            <p class="text-xs sm:text-sm font-bold uppercase tracking-wider text-blue-700 mb-1">Solusi Perjalanan</p>
            <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900">Layanan Utama RentDrive</h2>
        </div>
        <a href="{{ route('packages') }}" class="text-sm font-bold text-blue-700 hover:underline">Lihat Semua Paket →</a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <!-- Rental Mobil -->
        <div class="group relative h-72 rounded-3xl overflow-hidden border border-blue-200 bg-slate-900 shadow-sm hover:shadow-xl transition-all duration-300">
            <img src="https://images.unsplash.com/photo-1549399542-7e3f8b79c341?auto=format&fit=crop&w=900&q=80"
                 alt="Rental Mobil RentDrive"
                 class="w-full h-full object-cover object-center opacity-75 group-hover:scale-105 group-hover:opacity-35 transition duration-500">

            <div class="group-hover:opacity-0 group-focus-within:opacity-0 transition duration-300 absolute inset-x-0 bottom-0 bg-slate-950/90 p-5 text-white border-t border-white/10">
                <p class="text-xs font-bold uppercase tracking-wider text-blue-300">Harian & Rute</p>
                <h3 class="text-lg font-extrabold mt-0.5">Rental Mobil</h3>
            </div>

            <div class="opacity-0 group-hover:opacity-100 group-focus-within:opacity-100 translate-y-2 group-hover:translate-y-0 group-focus-within:translate-y-0 transition-all duration-300 absolute inset-0 bg-slate-950/92 p-6 flex flex-col justify-end text-white">
                <p class="text-xs font-bold uppercase tracking-wider text-blue-300">Harian & Rute</p>
                <h3 class="text-xl font-extrabold mt-0.5">Rental Mobil</h3>
                <p class="text-sm text-slate-100 mt-2 leading-relaxed">
                    Pilihan City Car, MPV, Sedan, dan SUV dengan tarif rute jelas serta opsi lepas kunci atau pakai supir.
                </p>
                <a href="{{ route('catalog') }}" class="mt-4 inline-flex w-fit items-center gap-1.5 px-4 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-500 text-white text-xs sm:text-sm font-bold transition">
                    Lihat Katalog <i data-lucide="arrow-right" class="w-4 h-4"></i>
                </a>
            </div>
        </div>

        <!-- Airport Transfer -->
        <div class="group relative h-72 rounded-3xl overflow-hidden border border-blue-200 bg-slate-900 shadow-sm hover:shadow-xl transition-all duration-300">
            <img src="https://images.unsplash.com/photo-1436491865332-7a61a109cc05?auto=format&fit=crop&w=900&q=80"
                 alt="Airport Transfer RentDrive"
                 class="w-full h-full object-cover object-center opacity-75 group-hover:scale-105 group-hover:opacity-35 transition duration-500">

            <div class="group-hover:opacity-0 group-focus-within:opacity-0 transition duration-300 absolute inset-x-0 bottom-0 bg-slate-950/90 p-5 text-white border-t border-white/10">
                <p class="text-xs font-bold uppercase tracking-wider text-blue-300">Tepat Waktu</p>
                <h3 class="text-lg font-extrabold mt-0.5">Airport Transfer</h3>
            </div>

            <div class="opacity-0 group-hover:opacity-100 group-focus-within:opacity-100 translate-y-2 group-hover:translate-y-0 group-focus-within:translate-y-0 transition-all duration-300 absolute inset-0 bg-slate-950/92 p-6 flex flex-col justify-end text-white">
                <p class="text-xs font-bold uppercase tracking-wider text-blue-300">Tepat Waktu</p>
                <h3 class="text-xl font-extrabold mt-0.5">Airport Transfer</h3>
                <p class="text-sm text-slate-100 mt-2 leading-relaxed">
                    Antar jemput bandara terjadwal 24 jam dengan ruang bagasi lega dan pengemudi berpengalaman.
                </p>
                <a href="{{ route('packages') }}" class="mt-4 inline-flex w-fit items-center gap-1.5 px-4 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-500 text-white text-xs sm:text-sm font-bold transition">
                    Cek Paket <i data-lucide="arrow-right" class="w-4 h-4"></i>
                </a>
            </div>
        </div>

        <!-- Wisata & Rombongan -->
        <div class="group relative h-72 rounded-3xl overflow-hidden border border-blue-200 bg-slate-900 shadow-sm hover:shadow-xl transition-all duration-300">
            <img src="https://images.unsplash.com/photo-1506744038136-46273834b3fb?auto=format&fit=crop&w=900&q=80"
                 alt="Wisata dan Rombongan RentDrive"
                 class="w-full h-full object-cover object-center opacity-75 group-hover:scale-105 group-hover:opacity-35 transition duration-500">

            <div class="group-hover:opacity-0 group-focus-within:opacity-0 transition duration-300 absolute inset-x-0 bottom-0 bg-slate-950/90 p-5 text-white border-t border-white/10">
                <p class="text-xs font-bold uppercase tracking-wider text-blue-300">Tur & Dinas</p>
                <h3 class="text-lg font-extrabold mt-0.5">Wisata & Rombongan</h3>
            </div>

            <div class="opacity-0 group-hover:opacity-100 group-focus-within:opacity-100 translate-y-2 group-hover:translate-y-0 group-focus-within:translate-y-0 transition-all duration-300 absolute inset-0 bg-slate-950/92 p-6 flex flex-col justify-end text-white">
                <p class="text-xs font-bold uppercase tracking-wider text-blue-300">Tur & Dinas</p>
                <h3 class="text-xl font-extrabold mt-0.5">Wisata & Rombongan</h3>
                <p class="text-sm text-slate-100 mt-2 leading-relaxed">
                    Perjalanan wisata keluarga, kunjungan kerja, atau rombongan dengan rute fleksibel dan bantuan 24/7.
                </p>
                <a href="{{ route('booking.create') }}" class="mt-4 inline-flex w-fit items-center gap-1.5 px-4 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-500 text-white text-xs sm:text-sm font-bold transition">
                    Booking Sekarang <i data-lucide="arrow-right" class="w-4 h-4"></i>
                </a>
            </div>
        </div>
    </div>
</section>

<!-- 2. GOLONGAN / JENIS MOBIL (ARMADA POPULER + FILTER) -->
<section class="reveal-section max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-12 sm:py-16">
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-8">
        <div>
            <p class="text-xs sm:text-sm font-bold uppercase tracking-wider text-blue-700 mb-1">Golongan Mobil & Harga</p>
            <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900">Armada Populer</h2>
        </div>

        <div class="flex flex-wrap gap-2">
            @foreach(['Semua', 'City Car', 'MPV', 'Sedan', 'SUV'] as $cat)
                <button type="button" data-filter-cat="{{ $cat }}"
                        class="home-cat-btn px-4 py-2 rounded-full text-xs sm:text-sm font-bold border transition {{ $cat === 'Semua' ? 'bg-blue-600 text-white border-blue-600' : 'bg-white text-slate-800 border-slate-300 hover:border-blue-400 hover:text-blue-700' }}">
                    {{ $cat }}
                </button>
            @endforeach
        </div>
    </div>

    <div id="home-cars-grid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($popularCars as $car)
            <div class="home-car-item transition duration-300" data-category="{{ $car->category }}">
                @include('partials.car-card', ['car' => $car])
            </div>
        @endforeach
    </div>

    <div class="mt-8 text-center sm:text-right">
        <a href="{{ route('catalog') }}" class="inline-flex items-center gap-1 text-sm font-bold text-blue-700 hover:underline">
            Lihat Semua Armada & Hitung Rute →
        </a>
    </div>
</section>

<!-- 3. PAKET SEWA (DENGAN ANIMASI HOVER & FLOATING HALUS) -->
<section class="reveal-section bg-blue-50/70 border-y border-blue-100 py-12 sm:py-16">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-xl mx-auto mb-10">
            <p class="text-xs sm:text-sm font-bold uppercase tracking-wider text-blue-700 mb-1">Lebih Praktis</p>
            <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900">Pilihan Paket Sewa</h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 items-stretch">
            @foreach($packages as $pkg)
                <div class="pkg-card pkg-sheen group relative rounded-3xl p-6 sm:p-7 border transition-all duration-300 overflow-hidden flex flex-col
                    {{ $pkg->highlight
                        ? 'featured-float border-blue-600 bg-gradient-to-br from-blue-600 to-blue-800 text-white shadow-xl shadow-blue-600/20 hover:shadow-2xl hover:shadow-blue-700/30 hover:-translate-y-2'
                        : 'border-blue-200/80 bg-white text-slate-900 shadow-sm hover:shadow-xl hover:shadow-blue-900/10 hover:border-blue-400 hover:-translate-y-1.5' }}">

                    <span class="inline-flex w-fit px-3 py-1 rounded-full text-xs font-bold mb-3 transition-transform duration-300 group-hover:scale-105
                        {{ $pkg->highlight ? 'bg-white/20 text-white' : 'bg-blue-50 text-blue-800 group-hover:bg-blue-100' }}">
                        {{ $pkg->badge }} • {{ $pkg->duration }}
                    </span>

                    <h3 class="text-xl font-extrabold">{{ $pkg->name }}</h3>

                    <p class="text-2xl sm:text-3xl font-extrabold mt-2 tracking-tight transition-transform duration-300 group-hover:translate-x-0.5
                        {{ $pkg->highlight ? 'text-white' : 'text-blue-700' }}">
                        Rp {{ number_format($pkg->price, 0, ',', '.') }}
                    </p>

                    <ul class="mt-5 space-y-2.5 text-sm flex-1 {{ $pkg->highlight ? 'text-blue-50' : 'text-slate-700' }}">
                        @foreach($pkg->features as $idx => $feat)
                            <li class="flex items-center gap-2.5 transition-transform duration-300 group-hover:translate-x-1"
                                style="transition-delay: {{ $idx * 35 }}ms;">
                                <i data-lucide="check" class="w-4 h-4 shrink-0 {{ $pkg->highlight ? 'text-blue-200' : 'text-blue-700' }}"></i>
                                <span>{{ $feat }}</span>
                            </li>
                        @endforeach
                    </ul>

                    <a href="{{ route('booking.create', ['package' => $pkg->name]) }}"
                       class="mt-6 w-full text-center py-3 rounded-xl font-bold text-sm transition-all duration-300 group-hover:scale-[1.02]
                       {{ $pkg->highlight
                           ? 'bg-white text-blue-800 hover:bg-blue-50 shadow-md'
                           : 'bg-blue-600 hover:bg-blue-700 text-white shadow-sm shadow-blue-600/20' }}">
                        Pilih Paket
                    </a>
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- 4. TENTANG KAMI & INFORMASI RENTAL DI HALAMAN DEPAN -->
<section class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-12 sm:py-16">
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-2 mb-8">
        <div>
            <p class="text-xs sm:text-sm font-bold uppercase tracking-wider text-blue-700 mb-1">Profil & Panduan</p>
            <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900">Tentang Kami & Informasi Rental</h2>
        </div>
        <a href="{{ route('info') }}" class="text-sm font-bold text-blue-700 hover:underline">
            Detail Lengkap & FAQ →
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-stretch">
        <!-- Tentang Kami -->
        <div class="lg:col-span-5 about-bounce bg-white rounded-3xl border-2 border-blue-200/90 p-6 sm:p-7 shadow-md hover:shadow-xl hover:border-blue-400 transition-shadow flex flex-col justify-between">
            <div>
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-blue-50 text-blue-800 text-xs font-bold mb-3">
                    <i data-lucide="building-2" class="w-3.5 h-3.5"></i> Tentang RentDrive
                </span>
                <h3 class="text-xl font-extrabold text-slate-900">Nyaman, Jelas, dan Tepat Waktu</h3>
                <p class="text-sm text-slate-700 mt-2.5 leading-relaxed">
                    <strong>RentDrive</strong> membantu perjalanan harian, wisata, dinas, maupun antar-jemput bandara di Malang dan sekitarnya dengan armada terawat serta informasi tarif yang transparan sejak awal.
                </p>
            </div>

            <div class="mt-5 pt-4 border-t border-slate-100 flex items-center justify-between text-xs sm:text-sm">
                <span class="text-slate-600">Lokasi: <strong class="text-slate-900">Malang, Jatim</strong></span>
                <a href="{{ route('info') }}" class="font-bold text-blue-700 hover:underline">Selengkapnya →</a>
            </div>
        </div>

        <!-- Alur Singkat & Syarat Utama -->
        <div class="lg:col-span-7 relative overflow-hidden bg-gradient-to-br from-blue-50/90 via-white to-blue-50/60 rounded-3xl border border-blue-200/90 p-6 sm:p-7 shadow-sm flex flex-col justify-between">
            <div class="pointer-events-none -top-16 -right-16 w-48 h-48 rounded-full bg-blue-200/40 blur-2xl absolute"></div>

            <div class="relative">
                <div class="flex flex-wrap items-center justify-between gap-2 mb-3">
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-blue-600 text-white text-xs font-bold shadow-xs">
                        <i data-lucide="clipboard-check" class="w-3.5 h-3.5"></i> Informasi Rental
                    </span>
                    <span class="text-xs font-bold text-blue-700">3 Langkah Mudah</span>
                </div>

                <h3 class="text-xl sm:text-2xl font-extrabold text-slate-900">Alur Singkat & Syarat Utama</h3>

                <div class="mt-4 grid grid-cols-1 sm:grid-cols-3 gap-3.5 text-xs sm:text-sm">
                    <div class="step-card group bg-white rounded-2xl p-4 border border-blue-200/80 hover:border-blue-400 shadow-xs hover:shadow-md transition-all duration-300 hover:-translate-y-1.5">
                        <div class="flex items-center justify-between mb-2">
                            <span class="inline-flex items-center justify-center w-8 h-8 rounded-xl bg-blue-600 text-white text-xs font-extrabold shadow-xs group-hover:scale-105 transition">
                                01
                            </span>
                            <i data-lucide="car" class="w-4 h-4 text-blue-600"></i>
                        </div>
                        <p class="font-extrabold text-slate-900">Pilih Mobil / Paket</p>
                        <p class="text-slate-700 mt-1 text-xs leading-relaxed">Cek golongan mobil, rute, atau paket sesuai durasi perjalanan.</p>
                    </div>

                    <div class="step-card group bg-white rounded-2xl p-4 border border-blue-200/80 hover:border-blue-400 shadow-xs hover:shadow-md transition-all duration-300 hover:-translate-y-1.5">
                        <div class="flex items-center justify-between mb-2">
                            <span class="inline-flex items-center justify-center w-8 h-8 rounded-xl bg-blue-600 text-white text-xs font-extrabold shadow-xs group-hover:scale-105 transition">
                                02
                            </span>
                            <i data-lucide="calendar-days" class="w-4 h-4 text-blue-600"></i>
                        </div>
                        <p class="font-extrabold text-slate-900">Isi Form & Jadwal</p>
                        <p class="text-slate-700 mt-1 text-xs leading-relaxed">Tentukan tanggal, jam, dan lokasi penjemputan secara jelas.</p>
                    </div>

                    <div class="step-card group bg-white rounded-2xl p-4 border border-blue-200/80 hover:border-blue-400 shadow-xs hover:shadow-md transition-all duration-300 hover:-translate-y-1.5">
                        <div class="flex items-center justify-between mb-2">
                            <span class="inline-flex items-center justify-center w-8 h-8 rounded-xl bg-blue-600 text-white text-xs font-extrabold shadow-xs group-hover:scale-105 transition">
                                03
                            </span>
                            <i data-lucide="shield-check" class="w-4 h-4 text-blue-600"></i>
                        </div>
                        <p class="font-extrabold text-slate-900">Dokumen & DP</p>
                        <p class="text-slate-700 mt-1 text-xs leading-relaxed">KTP & SIM A aktif untuk lepas kunci, serta DP awal sesuai aturan.</p>
                    </div>
                </div>
            </div>

            <div class="relative mt-5 pt-4 border-t border-blue-200/70 flex flex-wrap items-center justify-between gap-3 text-xs sm:text-sm">
                <div class="flex items-center gap-2 text-slate-800 font-medium">
                    <span class="w-2.5 h-2.5 rounded-full bg-blue-600 animate-pulse"></span>
                    <span>Butuh bantuan cepat? Tim kami siap membantu 24 jam.</span>
                </div>
                <a href="{{ route('booking.create') }}"
                   class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-bold shadow-sm shadow-blue-600/20 transition transform hover:-translate-y-0.5">
                    <span>Booking Sekarang</span>
                    <i data-lucide="arrow-right" class="w-4 h-4"></i>
                </a>
            </div>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
    const catBtns = document.querySelectorAll('.home-cat-btn');
    const carItems = document.querySelectorAll('.home-car-item');

    catBtns.forEach(btn => {
        btn.addEventListener('click', () => {
            const selected = btn.dataset.filterCat;

            catBtns.forEach(b => {
                b.className = 'home-cat-btn px-4 py-2 rounded-full text-xs sm:text-sm font-bold border transition bg-white text-slate-800 border-slate-300 hover:border-blue-400 hover:text-blue-700';
            });
            btn.className = 'home-cat-btn px-4 py-2 rounded-full text-xs sm:text-sm font-bold border transition bg-blue-600 text-white border-blue-600';

            carItems.forEach(item => {
                const match = selected === 'Semua' || item.dataset.category === selected;
                item.classList.toggle('hidden', !match);
            });
        });
    });

    const revealSections = document.querySelectorAll('.reveal-section');
    if ('IntersectionObserver' in window) {
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.08 });

        revealSections.forEach(sec => observer.observe(sec));
    } else {
        revealSections.forEach(sec => sec.classList.add('is-visible'));
    }
</script>
@endpush