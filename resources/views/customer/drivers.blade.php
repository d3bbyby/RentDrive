@extends('layouts.app')
@section('title', 'Data Supir — RentDrive')

@push('styles')
<style>
    @keyframes driverFadeUp {
        from {
            opacity: 0;
            transform: translateY(10px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .driver-card-in {
        animation: driverFadeUp 0.45s ease both;
    }

    .driver-banner {
        background: linear-gradient(120deg, #f8ecd8 0%, #fdf9f2 52%, #f1e6d6 100%);
    }

    .driver-accent {
        background: linear-gradient(90deg, #8a4614 0%, #c97722 55%, #e2983f 100%);
    }

    .driver-item-card {
        transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease;
    }

    .driver-item-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 12px 24px -12px rgba(138, 70, 20, 0.18);
        border-color: #e2983f;
    }

    @media (prefers-reduced-motion: reduce) {
        .driver-card-in,
        .driver-item-card {
            animation: none !important;
            transition: none !important;
            opacity: 1 !important;
            transform: none !important;
        }
    }
</style>
@endpush

@section('content')
@php
    $driverCollection = collect($drivers ?? ($sopir ?? []));
    $availableCount = $driverCollection->filter(function ($item) {
        $st = strtolower((string) ($item->status ?? 'Tersedia'));
        return in_array($st, ['tersedia', 'available'], true);
    })->count();
@endphp

<section class="bg-ink-50 py-8 sm:py-12">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

        <!-- HEADER HALAMAN SUPIR -->
        <div class="driver-card-in page-hero rounded-3xl shadow-xl">
            <div class="pointer-events-none -right-12 -top-12 w-52 h-52 rounded-full bg-accent-200/40 blur-2xl absolute"></div>

            <div class="relative px-6 py-5 sm:px-8 sm:py-7 flex flex-col md:flex-row md:items-center justify-between gap-5">
                <div class="space-y-2 max-w-2xl">
                    <span class="inline-flex items-center gap-1.5 px-3.5 py-1 rounded-full bg-white/10 text-accent-200 text-xs font-extrabold uppercase tracking-wider">
                        <i data-lucide="user-check" class="w-3.5 h-3.5 text-accent-300"></i>
                        Tim Pengemudi RentDrive
                    </span>

                    <h1 class="text-2xl sm:text-4xl font-extrabold tracking-tight text-white">
                        Pilihan <span class="bg-gradient-to-r from-accent-300 to-accent-500 bg-clip-text text-transparent">Supir</span> Berpengalaman
                    </h1>

                    <p class="text-xs sm:text-base text-ink-200 leading-relaxed">
                        Pilih pengemudi yang siap menemani perjalanan dalam kota Malang, wisata Batu &amp; sekitarnya, maupun rute luar kota dengan aman dan nyaman.
                    </p>
                </div>

                <div class="flex flex-col sm:flex-row md:flex-col items-start md:items-end gap-3 shrink-0">
                    <div class="flex flex-wrap gap-2 text-xs font-semibold">
                        <span class="rounded-xl bg-white border border-accent-200 px-3.5 py-2 text-ink-700 shadow-2xs">
                            Total <b class="text-ink-900">{{ $driverCollection->count() }}</b> sopir
                        </span>
                        <span class="rounded-xl bg-white border border-accent-200 px-3.5 py-2 text-accent-700 shadow-2xs">
                            Tersedia <b>{{ $availableCount }}</b>
                        </span>
                    </div>

                    <a href="{{ route('booking.create') }}"
                       class="inline-flex w-fit items-center gap-2 px-5 py-3 rounded-2xl bg-gradient-to-r from-accent-600 via-accent-600 to-accent-600 hover:opacity-95 text-white text-xs sm:text-sm font-bold shadow-sm shadow-accent-600/20 transition transform hover:-translate-y-0.5">
                        <i data-lucide="calendar-plus" class="w-4 h-4"></i>
                        <span>Booking Langsung</span>
                    </a>
                </div>
            </div>
        </div>

        <!-- GRID KARTU DATA SUPIR -->
        @if($driverCollection->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($driverCollection as $idx => $driver)
                    @php
                        $driverName = $driver->nama_sopir ?? $driver->name ?? 'Nama Supir';
                        $status = $driver->status ?? 'Tersedia';
                        $isAvailable = in_array(strtolower((string) $status), ['tersedia', 'available'], true);

                        $rawPhoto = $driver->foto ?? $driver->photo ?? $driver->photo_url ?? $driver->image ?? null;
                        if ($rawPhoto) {
                            $photo = \Illuminate\Support\Str::startsWith($rawPhoto, ['http://', 'https://', '/'])
                                ? $rawPhoto
                                : asset('storage/' . ltrim($rawPhoto, '/'));
                        } else {
                            $photo = asset('images/cars/driver-placeholder.svg');
                        }

                        $phone = $driver->phone ?? '-';
                        $noSim = $driver->no_sim ?? '-';
                        $tarif = $driver->tarif_per_hari ?? null;
                        $alamat = $driver->alamat ?? null;
                    @endphp

                    <article class="driver-card-in driver-item-card modern-card group bg-white rounded-3xl border border-accent-200/80 p-6 shadow-sm flex flex-col justify-between"
                             style="animation-delay: {{ min($idx * 70, 350) }}ms;">
                        <div>
                            <!-- Foto Wajah Bulat Fokus Bagian Atas + Status -->
                            <div class="flex flex-col items-center text-center pb-5 border-b border-ink-100">
                                <div class="relative w-24 h-24 sm:w-28 sm:h-28 rounded-full p-1 bg-gradient-to-br from-accent-500 via-accent-500 to-accent-500 shadow-sm">
                                    <div class="w-full h-full rounded-full overflow-hidden bg-accent-50 flex items-center justify-center relative">
                                        <img src="{{ $photo }}"
                                             onerror="this.classList.add('hidden'); this.nextElementSibling.classList.remove('hidden');"
                                             alt="Foto wajah {{ $driverName }}"
                                             class="w-full h-full object-cover object-top transition-transform duration-300 group-hover:scale-105">
                                        <span class="hidden text-lg font-extrabold text-accent-700 select-none">
                                            {{ strtoupper(substr($driverName, 0, 2)) }}
                                        </span>
                                    </div>
                                </div>

                                <span class="mt-3 inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold
                                    {{ $isAvailable
                                        ? 'bg-emerald-50 text-emerald-700 border border-emerald-200'
                                        : 'bg-amber-50 text-amber-700 border border-amber-200' }}">
                                    <span class="w-2 h-2 rounded-full {{ $isAvailable ? 'bg-emerald-500' : 'bg-amber-500' }}"></span>
                                    {{ $status }}
                                </span>

                                <h2 class="mt-2.5 text-lg sm:text-xl font-extrabold text-ink-900">
                                    {{ $driverName }}
                                </h2>
                            </div>

                            <!-- Data Input Form Admin -->
                            <dl class="mt-4 space-y-2.5 text-xs sm:text-sm">
                                <div class="flex items-center justify-between gap-3">
                                    <dt class="text-ink-500 font-medium">Nomor telepon</dt>
                                    <dd class="font-bold text-ink-900 text-right">{{ $phone }}</dd>
                                </div>
                                <div class="flex items-center justify-between gap-3">
                                    <dt class="text-ink-500 font-medium">Nomor SIM</dt>
                                    <dd class="font-bold text-ink-900 text-right">{{ $noSim }}</dd>
                                </div>
                                <div class="flex items-center justify-between gap-3">
                                    <dt class="text-ink-500 font-medium">Tarif per hari</dt>
                                    <dd class="font-extrabold text-accent-700 text-right">
                                        @if(!is_null($tarif) && $tarif !== '')
                                            Rp {{ number_format((float) $tarif, 0, ',', '.') }}
                                        @else
                                            -
                                        @endif
                                    </dd>
                                </div>
                                @if(!empty($alamat))
                                    <div class="pt-2 border-t border-ink-100">
                                        <dt class="text-ink-500 font-medium text-xs mb-0.5">Alamat</dt>
                                        <dd class="text-xs font-semibold text-ink-700 leading-relaxed">{{ $alamat }}</dd>
                                    </div>
                                @endif
                            </dl>
                        </div>

                        <!-- Tombol Pilih Supir -->
                        <a href="{{ route('booking.create', ['driver' => $driver->id ?? $driverName]) }}"
                           class="mt-6 w-full inline-flex items-center justify-center gap-2 py-3 px-4 rounded-2xl bg-gradient-to-r from-accent-600 via-accent-600 to-accent-600 hover:opacity-95 text-white text-xs sm:text-sm font-bold shadow-sm shadow-accent-600/20 transition transform group-hover:-translate-y-0.5">
                            <span>Pilih Supir Ini</span>
                            <i data-lucide="arrow-right" class="w-4 h-4"></i>
                        </a>
                    </article>
                @endforeach
            </div>
        @else
            <div class="bg-white rounded-3xl border border-accent-200/80 p-10 text-center space-y-3 shadow-sm">
                <div class="w-14 h-14 rounded-2xl bg-accent-50 text-accent-600 flex items-center justify-center mx-auto">
                    <i data-lucide="users" class="w-7 h-7"></i>
                </div>
                <h2 class="text-lg font-extrabold text-ink-900">Data Supir Belum Tersedia</h2>
                <p class="text-xs sm:text-sm text-ink-600 max-w-md mx-auto">
                    Silakan hubungi tim RentDrive melalui WhatsApp untuk penjadwalan pengemudi sesuai rute perjalanan Anda.
                </p>
            </div>
        @endif

    </div>
</section>
@endsection