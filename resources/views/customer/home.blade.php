@extends('layouts.app')
@section('title', 'Beranda — RentDrive')

@push('styles')
<style>
    .rd-hero { --mx: 0; --my: 0; position: relative; isolation: isolate; overflow: hidden; display: flex; flex-direction: column; color: #fff;
        background:
            radial-gradient(60% 45% at 68% 58%, rgba(201,119,34,.42), transparent 70%),
            radial-gradient(40% 30% at 68% 46%, rgba(255,214,158,.16), transparent 70%),
            linear-gradient(180deg, #0d0b0a 0%, #1c1512 55%, #2b1d15 70%, #100c0a 100%); }
    .rd-hero::before { content: ""; position: absolute; z-index: -1; top: -20%; bottom: 20%; right: -10%; width: 80%; opacity: .5;
        background: repeating-linear-gradient(104deg, transparent 0 90px, rgba(241,211,166,.07) 91px 150px, transparent 151px 240px);
        -webkit-mask-image: radial-gradient(closest-side, #000, transparent); mask-image: radial-gradient(closest-side, #000, transparent);
        animation: rdBeams 14s ease-in-out infinite alternate; }
    .rd-hero-content { position: relative; z-index: 2; width: 100%; padding-top: 3rem; pointer-events: none; }
    .rd-hero-content a { pointer-events: auto; }

    .rd-stage { position: relative; width: min(100%, 640px); margin: 2.5rem auto 4.5rem; aspect-ratio: 1400 / 960; perspective: 1100px; }
    .rd-model { position: absolute; left: 0; right: 0; top: -9%; text-align: center; white-space: nowrap; font-weight: 800; line-height: 1;
        font-size: clamp(6rem, 27vw, 11rem); letter-spacing: -.04em; color: transparent; -webkit-text-stroke: 1.5px rgba(241,211,166,.28);
        transform: translate(calc(var(--mx) * -36px), calc(var(--my) * -14px)); transition: transform .5s ease-out; }
    .rd-floor { position: absolute; left: -6%; width: 112%; bottom: -27%; aspect-ratio: 1; transform: rotateX(74deg); }
    .rd-floor span { position: absolute; border-radius: 50%; }
    .rd-floor .disc { inset: 6%; background: radial-gradient(closest-side, rgba(235,181,106,.30), rgba(201,119,34,.10) 62%, transparent); border: 2px solid rgba(235,181,106,.55); box-shadow: 0 0 60px rgba(201,119,34,.45); }
    .rd-floor .ticks { inset: 0; background: repeating-conic-gradient(rgba(235,181,106,.8) 0 .6deg, transparent .6deg 6deg);
        -webkit-mask: radial-gradient(closest-side, transparent 92%, #000 93%); mask: radial-gradient(closest-side, transparent 92%, #000 93%); animation: rdSpin 40s linear infinite; }
    .rd-floor .arc { inset: 17%; background: conic-gradient(transparent 0 55%, #ebb56a 78%, transparent 79%);
        -webkit-mask: radial-gradient(closest-side, transparent 96%, #000 97%); mask: radial-gradient(closest-side, transparent 96%, #000 97%); animation: rdSpin 6s linear infinite; }

    .rd-car { position: absolute; left: 0; right: 0; bottom: 6%; aspect-ratio: 1400 / 781; animation: rdDriveIn 1.6s cubic-bezier(.16,.84,.3,1) both; }
    /* mobil melaju maju saat halaman digulir */
    .rd-car { transform: translate(calc(var(--sy, 0) * 34%), calc(var(--sy, 0) * 14%)) scale(calc(1 + var(--sy, 0) * .12)); }
    .rd-car-tilt { position: absolute; inset: 0; transform: rotateY(calc(var(--mx) * 9deg)) rotateX(calc(var(--my) * -4deg)) translateX(calc(var(--mx) * 14px)); transition: transform .5s ease-out; }
    .rd-car img, .rd-shadow, .rd-sheen { position: absolute; inset: 0; width: 100%; height: 100%; }
    .rd-car img { filter: sepia(.14) saturate(1.08) brightness(.93) drop-shadow(0 0 22px rgba(226,152,63,.28)); }
    .rd-shadow { overflow: visible; filter: blur(14px); }
    .rd-sheen { background: linear-gradient(108deg, transparent 42%, rgba(255,232,196,.55) 50%, transparent 58%) no-repeat; background-size: 260% 100%; background-position: 140% 0; mix-blend-mode: soft-light;
        -webkit-mask: url('{{ asset('images/hero-hrv.webp') }}') center / 100% 100%; mask: url('{{ asset('images/hero-hrv.webp') }}') center / 100% 100%; animation: rdSheen 6s 1.8s ease-in-out infinite; }
    .rd-lamp { position: absolute; width: 17%; aspect-ratio: 3 / 1; transform: translate(-50%, -50%); border-radius: 50%; mix-blend-mode: screen;
        background: radial-gradient(closest-side, rgba(255,250,235,.95), rgba(255,206,130,.35) 45%, transparent); opacity: .35; animation: rdLamp 6s 1.4s ease-in-out infinite; }
    .rd-streak { position: absolute; height: 2px; border-radius: 2px; background: linear-gradient(90deg, transparent, #ebb56a); opacity: 0; animation: rdStreak 2.8s linear infinite; }

    .rd-hero-bar { position: absolute; z-index: 3; left: 0; right: 0; bottom: 1.25rem; margin: 0 auto; display: flex; gap: .75rem; flex-wrap: wrap; justify-content: center; }
    .rd-hero.is-paused *, .rd-hero.is-paused::before { animation-play-state: paused !important; }

    @keyframes rdSpin { to { rotate: 360deg; } }
    @keyframes rdBeams { to { translate: -90px 0; } }
    @keyframes rdDriveIn { from { opacity: 0; translate: 45% -4%; scale: .86; } 30% { opacity: 1; } to { opacity: 1; translate: 0 0; scale: 1; } }
    @keyframes rdSheen { 0% { background-position: 140% 0; } 45%, 100% { background-position: -40% 0; } }
    @keyframes rdLamp { 0%, 6% { opacity: .1; } 9% { opacity: 1; } 12% { opacity: .2; } 16%, 40% { opacity: .9; } 70%, 100% { opacity: .35; } }
    @keyframes rdStreak { from { opacity: 0; translate: 60px 0; } 30% { opacity: .7; } to { opacity: 0; translate: -130px 0; } }

    @media (min-width: 1024px) {
        .rd-hero { min-height: clamp(640px, calc(100vh - 4rem), 780px); justify-content: center; }
        .rd-hero-content { padding-top: 0; }
        .rd-stage { position: absolute; z-index: 1; width: min(50vw, 760px); right: max(0px, calc(50% - 735px)); top: 50%; translate: 0 -50%; margin: 0; }
        .rd-hero-bar { justify-content: flex-end; padding-right: 6rem; }
    }
    @media (min-width: 1024px) and (max-width: 1279px) {
        .rd-hero-content .max-w-xl { max-width: 29rem; }
        .rd-hero-content h1 { font-size: 3.75rem; }
    }
    @media (prefers-reduced-motion: reduce) { .rd-streak { display: none; } .rd-car-tilt, .rd-model { transform: none; } }
</style>
@endpush

@section('content')
<!-- HERO: showroom sinematik -->
<section id="rd-hero" class="rd-hero">
    <div class="rd-hero-content max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-xl space-y-5 text-center lg:text-left mx-auto lg:mx-0">
            <span class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-white/10 backdrop-blur-md border border-white/20 text-xs sm:text-sm font-bold tracking-wide text-accent-100">
                <span class="w-2 h-2 rounded-full bg-accent-400 animate-pulse"></span>
                Malang • Jawa Timur • 24 Jam
            </span>

            <h1 class="text-4xl sm:text-6xl lg:text-7xl leading-[1.04] text-white">
                Sewa Mobil<br>
                <em class="text-accent-300">Terpercaya</em><br>
                di RentDrive
            </h1>

            <p class="text-ink-100 text-base sm:text-lg leading-relaxed">
                Jelajahi perjalanan bisnis maupun wisata dengan nyaman bersama kami. Armada lengkap, tarif rute jelas, siap antar jemput 24 jam. Lepas kunci atau include supir!
            </p>

            <div class="flex flex-wrap items-center justify-center lg:justify-start gap-3 pt-2">
                <a href="{{ route('catalog') }}" class="px-7 py-3.5 rounded-full bg-accent-400 hover:bg-accent-300 text-ink-950 font-extrabold text-sm sm:text-base shadow-lg shadow-black/30 transition hover:-translate-y-0.5">
                    Lihat Armada
                </a>
                <a href="https://wa.me/6281234567890" target="_blank" rel="noopener" class="px-7 py-3.5 rounded-full bg-white/10 hover:bg-white/20 backdrop-blur text-white border border-white/40 font-bold text-sm sm:text-base transition hover:-translate-y-0.5">
                    WhatsApp Kami
                </a>
            </div>
        </div>
    </div>

    <!-- Panggung showroom: Honda HR-V -->
    <div class="rd-stage">
        <div class="rd-model" aria-hidden="true">HR-V</div>
        <div class="rd-floor" aria-hidden="true"><span class="ticks"></span><span class="disc"></span><span class="arc"></span></div>
        <span class="rd-streak" style="top:38%; right:-4%; width:30%" aria-hidden="true"></span>
        <span class="rd-streak" style="top:61%; right:-8%; width:22%; animation-delay:.9s" aria-hidden="true"></span>
        <span class="rd-streak" style="top:49%; left:-4%; width:18%; animation-delay:1.7s" aria-hidden="true"></span>
        <div class="rd-car">
            <div class="rd-car-tilt">
                <svg class="rd-shadow" viewBox="0 0 1400 781" preserveAspectRatio="none" aria-hidden="true">
                    <polygon points="40,590 110,655 590,785 760,740 1230,725 1370,640 900,560 300,540" fill="#000" opacity=".78"/>
                </svg>
                <img src="{{ asset('images/hero-hrv.webp') }}" width="1400" height="781" alt="Honda HR-V, armada RentDrive">
                <span class="rd-sheen" aria-hidden="true"></span>
                <span class="rd-lamp" style="left:56.5%; top:48.5%" aria-hidden="true"></span>
                <span class="rd-lamp" style="left:94.5%; top:45.5%; width:10%" aria-hidden="true"></span>
            </div>
        </div>
    </div>

    <div class="rd-hero-bar max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <span class="inline-flex items-center gap-2 rounded-full bg-black/40 backdrop-blur border border-white/15 px-4 py-2 text-xs font-bold text-white">
            <i data-lucide="sparkles" class="w-4 h-4 text-accent-300"></i> Siap Antar • Rental &amp; Tours
        </span>
        <button type="button" id="rd-scene-toggle" hidden class="rounded-full bg-black/40 backdrop-blur border border-white/15 px-4 py-2 text-xs font-bold text-white hover:bg-black/60">Jeda animasi</button>
    </div>
</section>

<section class="rd-spin">
    <img class="rd-bg" data-parallax src="{{ asset('images/bg.jpg') }}" alt="">
    <canvas id="rd-3d" data-model="{{ asset('models/car.glb') }}" data-fallback="{{ asset('images/xpander.webp') }}" aria-label="Mobil keluarga 3D yang berputar"></canvas>
    <div class="rd-spin-stats">
            <a href="{{ route('catalog') }}" class="rd-stat">
                <p class="rd-stat-num" data-count>{{ $categoryNames->count() }} Kelas</p>
                <p class="text-sm text-ink-600 mt-1">{{ $categoryNames->implode(', ') }}</p>
            </a>
            <a href="{{ route('catalog') }}" class="rd-stat">
                <p class="rd-stat-num" data-count>{{ $totalCars }} Armada</p>
                <p class="text-sm text-ink-600 mt-1">Dalam Kota, Wisata & Bandara</p>
            </a>
            <a href="{{ route('packages') }}" class="rd-stat">
                <p class="rd-stat-num" data-count>3 Paket</p>
                <p class="text-sm text-ink-600 mt-1">City, Keluarga & Bandara</p>
            </a>
            <a href="{{ route('drivers') }}" class="rd-stat">
                <p class="rd-stat-num" data-count>24 Jam</p>
                <p class="text-sm text-ink-600 mt-1">Siap Antar & Lepas Kunci</p>
            </a>
        </div>
</section>

<!-- 1. LAYANAN UTAMA (KONTRAS TINGGI + HOVER & FOCUS JELAS) -->
<section class="rd-services max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 pt-12 sm:pt-16 pb-6">
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-2 mb-8">
        <div>
            <p class="text-xs sm:text-sm font-bold uppercase tracking-wider text-accent-700 mb-1">Solusi Perjalanan</p>
            <h2 class="text-2xl sm:text-3xl font-extrabold text-ink-900">Layanan Utama RentDrive</h2>
        </div>
        <a href="{{ route('packages') }}" class="text-sm font-bold text-accent-700 hover:underline">Lihat Semua Paket →</a>
    </div>

    <div class="rd-rows">
        <article class="rd-row">
            <div class="rd-photo"><img data-parallax src="https://images.unsplash.com/photo-1549399542-7e3f8b79c341?auto=format&fit=crop&w=900&q=80" alt="Rental Mobil RentDrive"></div>
            <div>
                <p class="text-sm font-bold text-accent-600">Harian & Rute</p>
                <h3 class="rd-title">Rental Mobil</h3>
                <p class="rd-lead">Pilihan City Car, MPV, Sedan, dan SUV dengan tarif rute jelas serta opsi lepas kunci atau pakai supir.</p>
                <a href="{{ route('catalog') }}" class="rd-btn">Lihat Katalog</a>
            </div>
        </article>
        <article class="rd-row">
            <div class="rd-photo"><img data-parallax src="https://images.unsplash.com/photo-1436491865332-7a61a109cc05?auto=format&fit=crop&w=900&q=80" alt="Airport Transfer RentDrive"></div>
            <div>
                <p class="text-sm font-bold text-accent-600">Tepat Waktu</p>
                <h3 class="rd-title">Airport Transfer</h3>
                <p class="rd-lead">Antar jemput bandara terjadwal 24 jam dengan ruang bagasi lega dan pengemudi berpengalaman.</p>
                <a href="{{ route('packages') }}" class="rd-btn">Cek Paket</a>
            </div>
        </article>
        <article class="rd-row">
            <div class="rd-photo"><img data-parallax src="https://images.unsplash.com/photo-1506744038136-46273834b3fb?auto=format&fit=crop&w=900&q=80" alt="Wisata dan Rombongan RentDrive"></div>
            <div>
                <p class="text-sm font-bold text-accent-600">Tur & Dinas</p>
                <h3 class="rd-title">Wisata & Rombongan</h3>
                <p class="rd-lead">Perjalanan wisata keluarga, kunjungan kerja, atau rombongan dengan rute fleksibel dan bantuan 24/7.</p>
                <a href="{{ route('booking.create') }}" class="rd-btn">Booking Sekarang</a>
            </div>
        </article>
    </div>
</section>

<!-- 2. GOLONGAN / JENIS MOBIL (ARMADA POPULER + FILTER) -->
<section data-bg="{{ asset('images/bg.jpg') }}" class="rd-catalog max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-12 sm:py-16">
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-8">
        <div>
            <p class="text-xs sm:text-sm font-bold uppercase tracking-wider text-accent-700 mb-1">Golongan Mobil & Harga</p>
            <h2 class="text-2xl sm:text-3xl font-extrabold text-ink-900">Armada Populer</h2>
        </div>

        <div class="flex flex-wrap gap-2">
            @foreach(['Semua', 'City Car', 'MPV', 'Sedan', 'SUV'] as $cat)
                <button type="button" data-filter-cat="{{ $cat }}"
                        class="home-cat-btn px-4 py-2 rounded-full text-xs sm:text-sm font-bold border transition {{ $cat === 'Semua' ? 'bg-accent-600 text-white border-accent-600' : 'bg-white text-ink-800 border-ink-300 hover:border-accent-400 hover:text-accent-700' }}">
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
        <a href="{{ route('catalog') }}" class="inline-flex items-center gap-1 text-sm font-bold text-accent-700 hover:underline">
            Lihat Semua Armada & Hitung Rute →
        </a>
    </div>
</section>

<!-- 3. PAKET SEWA (DENGAN ANIMASI HOVER & FLOATING HALUS) -->
<section data-bg="https://images.unsplash.com/photo-1506744038136-46273834b3fb?auto=format&fit=crop&w=1600&q=80" class="py-12 sm:py-16">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-xl mx-auto mb-10">
            <p class="text-xs sm:text-sm font-bold uppercase tracking-wider text-accent-700 mb-1">Lebih Praktis</p>
            <h2 class="text-2xl sm:text-3xl font-extrabold text-ink-900">Pilihan Paket Sewa</h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 items-stretch">
            @foreach($packages as $pkg)
                <div class="rd-pkg {{ $pkg->highlight ? 'is-top' : '' }}">

                    <span class="inline-flex w-fit px-3 py-1 rounded-full text-xs font-bold mb-3 transition-transform duration-300 group-hover:scale-105
                        text-accent-600 !px-0">
                        {{ $pkg->badge }} • {{ $pkg->duration }}
                    </span>

                    <h3 class="text-xl font-extrabold">{{ $pkg->name }}</h3>

                    <p class="text-2xl sm:text-3xl font-extrabold mt-2 tracking-tight transition-transform duration-300 group-hover:translate-x-0.5
                        text-accent-700">
                        Rp {{ number_format($pkg->price, 0, ',', '.') }}
                    </p>

                    <ul class="mt-5 space-y-2.5 text-sm flex-1 text-ink-700">
                        @foreach($pkg->features as $idx => $feat)
                            <li class="flex items-center gap-2.5 transition-transform duration-300 group-hover:translate-x-1"
                                style="transition-delay: {{ $idx * 35 }}ms;">
                                <i data-lucide="check" class="w-4 h-4 shrink-0 text-accent-700"></i>
                                <span>{{ $feat }}</span>
                            </li>
                        @endforeach
                    </ul>

                    <a href="{{ route('booking.create', ['package' => $pkg->name]) }}"
                       class="rd-btn mt-6 justify-center">
                        Pilih Paket
                    </a>
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- 4. TENTANG KAMI & INFORMASI RENTAL DI HALAMAN DEPAN -->
<section data-bg="{{ asset('images/register.jpg') }}" class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-12 sm:py-16">
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-2 mb-8">
        <div>
            <p class="text-xs sm:text-sm font-bold uppercase tracking-wider text-accent-700 mb-1">Profil & Panduan</p>
            <h2 class="text-2xl sm:text-3xl font-extrabold text-ink-900">Tentang Kami & Informasi Rental</h2>
        </div>
        <a href="{{ route('info') }}" class="text-sm font-bold text-accent-700 hover:underline">
            Detail Lengkap & FAQ →
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-stretch">
        <!-- Tentang Kami -->
        <div class="lg:col-span-12 rd-about">
            <div>
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-accent-50 text-accent-800 text-xs font-bold mb-3">
                    <i data-lucide="building-2" class="w-3.5 h-3.5"></i> Tentang RentDrive
                </span>
                <h3 class="text-xl font-extrabold text-ink-900">Nyaman, Jelas, dan Tepat Waktu</h3>
                <p class="text-sm text-ink-700 mt-2.5 leading-relaxed">
                    <strong>RentDrive</strong> membantu perjalanan harian, wisata, dinas, maupun antar-jemput bandara di Malang dan sekitarnya dengan armada terawat serta informasi tarif yang transparan sejak awal.
                </p>
            </div>

            <div class="mt-5 pt-4 border-t border-ink-100 flex items-center justify-between text-xs sm:text-sm">
                <span class="text-ink-600">Lokasi: <strong class="text-ink-900">Malang, Jatim</strong></span>
                <a href="{{ route('info') }}" class="font-bold text-accent-700 hover:underline">Selengkapnya →</a>
            </div>
        </div>

        <!-- Alur Singkat & Syarat Utama -->
        <div class="lg:col-span-12 relative">

            <div class="relative">
                <div class="flex flex-wrap items-center justify-between gap-2 mb-3">
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-accent-600 text-white text-xs font-bold shadow-xs">
                        <i data-lucide="clipboard-check" class="w-3.5 h-3.5"></i> Informasi Rental
                    </span>
                    <span class="text-xs font-bold text-accent-700">3 Langkah Mudah</span>
                </div>

                <h3 class="text-xl sm:text-2xl font-extrabold text-ink-900">Alur Singkat & Syarat Utama</h3>

                <div class="rd-story">
                    <div class="rd-story-media" aria-hidden="true">
                        <img class="is-on" src="https://images.unsplash.com/photo-1549399542-7e3f8b79c341?auto=format&fit=crop&w=900&q=80" alt="">
                        <img src="{{ asset('images/register.jpg') }}" alt="">
                        <img src="{{ asset('images/bg.jpg') }}" alt="">
                    </div>
                    <div>
                    <div class="rd-step">
                        <div class="flex items-center justify-between mb-2">
                            <span class="inline-flex items-center justify-center w-8 h-8 rounded-xl bg-accent-600 text-white text-xs font-extrabold shadow-xs group-hover:scale-105 transition">
                                01
                            </span>
                            <i data-lucide="car" class="w-4 h-4 text-accent-600"></i>
                        </div>
                        <p class="font-extrabold text-ink-900">Pilih Mobil / Paket</p>
                        <p class="text-ink-700 mt-1 text-xs leading-relaxed">Cek golongan mobil, rute, atau paket sesuai durasi perjalanan.</p>
                    </div>

                    <div class="rd-step">
                        <div class="flex items-center justify-between mb-2">
                            <span class="inline-flex items-center justify-center w-8 h-8 rounded-xl bg-accent-600 text-white text-xs font-extrabold shadow-xs group-hover:scale-105 transition">
                                02
                            </span>
                            <i data-lucide="calendar-days" class="w-4 h-4 text-accent-600"></i>
                        </div>
                        <p class="font-extrabold text-ink-900">Isi Form & Jadwal</p>
                        <p class="text-ink-700 mt-1 text-xs leading-relaxed">Tentukan tanggal, jam, dan lokasi penjemputan secara jelas.</p>
                    </div>

                    <div class="rd-step">
                        <div class="flex items-center justify-between mb-2">
                            <span class="inline-flex items-center justify-center w-8 h-8 rounded-xl bg-accent-600 text-white text-xs font-extrabold shadow-xs group-hover:scale-105 transition">
                                03
                            </span>
                            <i data-lucide="shield-check" class="w-4 h-4 text-accent-600"></i>
                        </div>
                        <p class="font-extrabold text-ink-900">Dokumen & DP</p>
                        <p class="text-ink-700 mt-1 text-xs leading-relaxed">KTP & SIM A aktif untuk lepas kunci, serta DP awal sesuai aturan.</p>
                    </div>
                </div>
                </div>
            </div>

            <div class="relative mt-5 pt-4 border-t border-accent-200/70 flex flex-wrap items-center justify-between gap-3 text-xs sm:text-sm">
                <div class="flex items-center gap-2 text-ink-800 font-medium">
                    <span class="w-2.5 h-2.5 rounded-full bg-accent-600 animate-pulse"></span>
                    <span>Butuh bantuan cepat? Tim kami siap membantu 24 jam.</span>
                </div>
                <a href="{{ route('booking.create') }}"
                   class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-xl bg-accent-600 hover:bg-accent-700 text-white font-bold shadow-sm shadow-accent-600/20 transition transform hover:-translate-y-0.5">
                    <span>Booking Sekarang</span>
                    <i data-lucide="arrow-right" class="w-4 h-4"></i>
                </a>
            </div>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script type="importmap">{"imports":{"three":"https://cdn.jsdelivr.net/npm/three@0.170.0/build/three.module.min.js","three/addons/":"https://cdn.jsdelivr.net/npm/three@0.170.0/examples/jsm/"}}</script>
<script type="module" src="{{ asset('js/car3d.js') }}?v={{ filemtime(public_path('js/car3d.js')) }}"></script>
<script src="{{ asset('js/hero.js') }}?v={{ filemtime(public_path('js/hero.js')) }}"></script>
<script>
    const catBtns = document.querySelectorAll('.home-cat-btn');
    const carItems = document.querySelectorAll('.home-car-item');

    catBtns.forEach(btn => {
        btn.addEventListener('click', () => {
            const selected = btn.dataset.filterCat;

            catBtns.forEach(b => {
                b.className = 'home-cat-btn px-4 py-2 rounded-full text-xs sm:text-sm font-bold border transition bg-white text-ink-800 border-ink-300 hover:border-accent-400 hover:text-accent-700';
            });
            btn.className = 'home-cat-btn px-4 py-2 rounded-full text-xs sm:text-sm font-bold border transition bg-accent-600 text-white border-accent-600';

            carItems.forEach(item => {
                const match = selected === 'Semua' || item.dataset.category === selected;
                item.classList.toggle('hidden', !match);
            });
        });
    });

</script>
@endpush