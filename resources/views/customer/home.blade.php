@extends('layouts.app')
@section('title', 'Beranda — NusaDrive')

@section('content')
<!-- HERO -->
<section class="relative overflow-hidden bg-slate-950 text-white">
    <img src="{{ asset('images/hero-nusadrive.jpg') }}"
         onerror="this.src='https://images.unsplash.com/photo-1503376780353-7e6692767b70?auto=format&fit=crop&w=1600&q=80'"
         alt="Armada NusaDrive"
         class="absolute inset-0 w-full h-full object-cover object-center opacity-80">
    <div class="absolute inset-0 bg-gradient-to-r from-slate-950/95 via-slate-950/60 to-slate-950/15"></div>

    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 lg:py-28">
        <div class="max-w-xl">
            <span class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white/10 backdrop-blur-md border border-white/15 text-xs font-semibold text-blue-200 mb-6">
                <span class="w-2 h-2 rounded-full bg-emerald-400"></span> Armada Terawat & Siap Jalan 24/7
            </span>
            <h1 class="text-4xl sm:text-5xl lg:text-[3.4rem] font-extrabold tracking-tight leading-[1.1] mb-5">
                Perjalanan Nyaman Dimulai dari <span class="text-blue-400">Pilihan Tepat</span>.
            </h1>
            <p class="text-slate-200 text-base sm:text-lg leading-relaxed mb-8">
                Pilih unit sesuai jenis mobil, cek harga berdasarkan rute perjalanan, atau langsung pakai paket hemat dengan supir profesional.
            </p>
            <div class="flex flex-wrap gap-3">
                <a href="{{ route('catalog') }}" class="px-6 py-3.5 rounded-xl bg-brand-600 hover:bg-brand-500 text-white font-semibold text-sm shadow-lg shadow-brand-600/30 transition flex items-center gap-2">
                    Cek Harga & Rute <i data-lucide="arrow-right" class="w-4 h-4"></i>
                </a>
                <a href="{{ route('packages') }}" class="px-6 py-3.5 rounded-xl bg-slate-900/70 hover:bg-slate-900/90 border border-white/20 text-white font-semibold text-sm transition">
                    Lihat Paket Sewa
                </a>
            </div>
        </div>
    </div>
</section>

<!-- QUICK BAR -->
<section class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 -mt-8">
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xl shadow-slate-900/5 p-6 grid grid-cols-2 lg:grid-cols-4 gap-5">
        <div>
            <p class="text-xs font-bold text-brand-600 uppercase">Armada</p>
            <p class="text-lg font-extrabold text-slate-900 mt-0.5">4 Kategori Mobil</p>
            <p class="text-xs text-slate-500">City Car, MPV, Sedan, SUV</p>
        </div>
        <div>
            <p class="text-xs font-bold text-emerald-600 uppercase">Tarif Rute</p>
            <p class="text-lg font-extrabold text-slate-900 mt-0.5">Jelas & Transparan</p>
            <p class="text-xs text-slate-500">Sesuai jarak & durasi</p>
        </div>
        <div>
            <p class="text-xs font-bold text-amber-600 uppercase">Paket Hemat</p>
            <p class="text-lg font-extrabold text-slate-900 mt-0.5">City, Wisata, Bandara</p>
            <p class="text-xs text-slate-500">All-in praktis tanpa ribet</p>
        </div>
        <div>
            <p class="text-xs font-bold text-violet-600 uppercase">Supir</p>
            <p class="text-lg font-extrabold text-slate-900 mt-0.5">Berpengalaman</p>
            <p class="text-xs text-slate-500">Ramah & hafal rute wisata</p>
        </div>
    </div>
</section>

<!-- MOBIL POPULER -->
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
    <div class="flex items-end justify-between mb-8">
        <div>
            <p class="text-xs font-bold uppercase tracking-wider text-brand-600 mb-1">Harga Sesuai Jenis Mobil</p>
            <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900">Armada Populer</h2>
        </div>
        <a href="{{ route('catalog') }}" class="text-sm font-semibold text-brand-600 hover:underline">Lihat Semua →</a>
    </div>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($popularCars as $car)
            @include('partials.car-card', ['car' => $car])
        @endforeach
    </div>
</section>

<!-- PAKET SEWA -->
<section class="bg-white border-y border-slate-200/80 py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-xl mx-auto mb-10">
            <p class="text-xs font-bold uppercase tracking-wider text-brand-600 mb-1">Lebih Praktis</p>
            <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900">Pilihan Paket Sewa</h2>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @foreach($packages as $pkg)
                <div class="rounded-2xl p-6 border {{ $pkg->highlight ? 'border-brand-500 bg-slate-900 text-white shadow-xl' : 'border-slate-200 bg-slate-50 text-slate-900' }} flex flex-col">
                    <span class="inline-flex w-fit px-2.5 py-1 rounded-full text-[11px] font-bold mb-3 {{ $pkg->highlight ? 'bg-brand-600 text-white' : 'bg-white border border-slate-200 text-slate-700' }}">
                        {{ $pkg->badge }} • {{ $pkg->duration }}
                    </span>
                    <h3 class="text-xl font-extrabold">{{ $pkg->name }}</h3>
                    <p class="text-2xl font-extrabold mt-2 {{ $pkg->highlight ? 'text-blue-400' : 'text-brand-600' }}">
                        Rp {{ number_format($pkg->price, 0, ',', '.') }}
                    </p>
                    <ul class="mt-4 space-y-2 text-sm flex-1 {{ $pkg->highlight ? 'text-slate-300' : 'text-slate-600' }}">
                        @foreach($pkg->features as $feat)
                            <li class="flex items-center gap-2"><i data-lucide="check" class="w-4 h-4 text-emerald-400 shrink-0"></i> {{ $feat }}</li>
                        @endforeach
                    </ul>
                    <a href="{{ route('booking.create') }}" class="mt-6 w-full text-center py-2.5 rounded-xl font-semibold text-sm transition {{ $pkg->highlight ? 'bg-brand-600 hover:bg-brand-500 text-white' : 'bg-slate-900 hover:bg-brand-600 text-white' }}">
                        Pilih Paket
                    </a>
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- DATA SUPIR -->
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
    <div class="flex items-end justify-between mb-8">
        <div>
            <p class="text-xs font-bold uppercase tracking-wider text-brand-600 mb-1">Tim Kami</p>
            <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900">Data Supir Profesional</h2>
        </div>
        <a href="{{ route('drivers') }}" class="text-sm font-semibold text-brand-600 hover:underline">Lihat Semua →</a>
    </div>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        @foreach($drivers as $d)
            <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm flex items-center gap-4">
                <img src="{{ $d->photo }}" alt="{{ $d->name }}" class="w-16 h-16 rounded-2xl object-cover shrink-0">
                <div>
                    <div class="flex items-center gap-2">
                        <h3 class="font-bold text-slate-900">{{ $d->name }}</h3>
                        <span class="text-[11px] font-bold px-2 py-0.5 rounded-full {{ $d->status === 'Tersedia' ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-700' }}">{{ $d->status }}</span>
                    </div>
                    <p class="text-xs text-slate-500 mt-0.5">{{ $d->speciality }}</p>
                    <p class="text-xs font-semibold text-slate-700 mt-1">★ {{ $d->rating }} • {{ $d->experience }} pengalaman</p>
                </div>
            </div>
        @endforeach
    </div>
</section>
@endsection