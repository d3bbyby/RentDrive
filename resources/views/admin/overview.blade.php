@extends('layouts.admin')

@section('title', 'Dashboard — RentDrive Admin')
@section('page_title', 'Dashboard RentDrive')

@push('styles')
<style>
    @keyframes rdSoftRise {
        from {
            opacity: 0;
            transform: translateY(8px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .rd-rise {
        animation: rdSoftRise 0.4s ease both;
    }

    .rd-metric {
        transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease;
    }

    .rd-metric:hover {
        transform: translateY(-2px);
        box-shadow: 0 12px 24px -12px rgba(138, 70, 20, 0.22);
        border-color: #e2983f;
    }

    .rd-sky-banner {
        background: linear-gradient(120deg, #f8ecd8 0%, #fdf9f2 48%, #f1e6d6 100%);
    }

    .rd-accent-bar {
        background: linear-gradient(90deg, #8a4614 0%, #c97722 55%, #e2983f 100%);
    }

    @media (prefers-reduced-motion: reduce) {
        .rd-rise,
        .rd-metric {
            animation: none !important;
            transition: none !important;
            transform: none !important;
            opacity: 1 !important;
        }
    }
</style>
@endpush

@section('content')
<div class="space-y-6">

    <!-- BANNER BIRU MUDA + PUTIH + GRADASI BIRU-TEAL -->
    <div class="rd-rise rd-sky-banner rounded-3xl border border-accent-200 shadow-sm overflow-hidden">
        <div class="h-1.5 w-full rd-accent-bar"></div>
        <div class="px-6 py-6 sm:px-8 sm:py-7 flex flex-col lg:flex-row lg:items-center justify-between gap-5">
            <div class="space-y-1.5">
                <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white text-accent-800 border border-accent-200 text-[11px] font-extrabold uppercase tracking-wider shadow-2xs">
                    <i data-lucide="sparkles" class="w-3.5 h-3.5 text-accent-600"></i>
                    <span>RentDrive Admin</span>
                </span>
                <h1 class="text-2xl sm:text-3xl font-black tracking-tight text-ink-900">
                    Ringkasan Operasional
                </h1>
                <p class="text-xs sm:text-sm text-ink-600 max-w-xl">
                    Pantau jumlah armada, ketersediaan supir, booking menunggu, serta pendapatan tercatat dengan tampilan yang bersih.
                </p>
            </div>

            <div class="bg-white rounded-2xl border border-accent-200/90 px-5 py-4 shadow-2xs shrink-0">
                <p class="text-[11px] font-extrabold uppercase tracking-wider text-accent-700">Pendapatan Tercatat</p>
                <p class="text-2xl sm:text-3xl font-black bg-gradient-to-r from-accent-700 via-accent-600 to-accent-600 bg-clip-text text-transparent mt-1">
                    Rp {{ number_format($stats['pendapatan'] ?? 0, 0, ',', '.') }}
                </p>
            </div>
        </div>
    </div>

    <!-- KARTU STATISTIK -->
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-4 sm:gap-5">
        <div class="rd-rise rd-metric bg-white rounded-2xl border border-accent-100 p-5 shadow-2xs flex items-center justify-between gap-4" style="animation-delay: 0.04s;">
            <div>
                <p class="text-[11px] font-bold uppercase tracking-wider text-ink-500">Total Mobil</p>
                <p class="text-3xl font-black text-ink-900 mt-1" data-count>{{ $stats['total_mobil'] ?? 0 }}</p>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-accent-100 to-accent-100 text-accent-700 flex items-center justify-center shrink-0">
                <i data-lucide="car-front" class="w-5 h-5"></i>
            </div>
        </div>

        <div class="rd-rise rd-metric bg-white rounded-2xl border border-accent-100 p-5 shadow-2xs flex items-center justify-between gap-4" style="animation-delay: 0.08s;">
            <div>
                <p class="text-[11px] font-bold uppercase tracking-wider text-ink-500">Sopir Tersedia</p>
                <p class="text-3xl font-black text-accent-600 mt-1" data-count>{{ $stats['sopir_tersedia'] ?? 0 }}</p>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-accent-50 to-accent-100 text-accent-600 flex items-center justify-center shrink-0">
                <i data-lucide="user-check" class="w-5 h-5"></i>
            </div>
        </div>

        <div class="rd-rise rd-metric bg-white rounded-2xl border border-accent-100 p-5 shadow-2xs flex items-center justify-between gap-4" style="animation-delay: 0.12s;">
            <div>
                <p class="text-[11px] font-bold uppercase tracking-wider text-ink-500">Mobil Disewa</p>
                <p class="text-3xl font-black text-amber-600 mt-1" data-count>{{ $stats['mobil_disewa'] ?? 0 }}</p>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-amber-50 to-orange-100 text-amber-600 flex items-center justify-center shrink-0">
                <i data-lucide="key-round" class="w-5 h-5"></i>
            </div>
        </div>

        <div class="rd-rise rd-metric bg-white rounded-2xl border border-accent-100 p-5 shadow-2xs flex items-center justify-between gap-4" style="animation-delay: 0.16s;">
            <div>
                <p class="text-[11px] font-bold uppercase tracking-wider text-ink-500">Booking Menunggu</p>
                <p class="text-3xl font-black text-accent-600 mt-1" data-count>{{ $stats['booking_menunggu'] ?? 0 }}</p>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-accent-50 to-accent-100 text-accent-600 flex items-center justify-center shrink-0">
                <i data-lucide="clock-3" class="w-5 h-5"></i>
            </div>
        </div>

        <div class="rd-rise rd-metric bg-white rounded-2xl border border-accent-100 p-5 shadow-2xs flex items-center justify-between gap-4" style="animation-delay: 0.2s;">
            <div>
                <p class="text-[11px] font-bold uppercase tracking-wider text-ink-500">Total Pelanggan</p>
                <p class="text-3xl font-black text-ink-900 mt-1" data-count>{{ $stats['total_pelanggan'] ?? 0 }}</p>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-accent-50 to-accent-100 text-accent-700 flex items-center justify-center shrink-0">
                <i data-lucide="users" class="w-5 h-5"></i>
            </div>
        </div>

        <div class="rd-rise rd-metric bg-white rounded-2xl border border-accent-100 p-5 shadow-2xs flex items-center justify-between gap-4" style="animation-delay: 0.24s;">
            <div>
                <p class="text-[11px] font-bold uppercase tracking-wider text-ink-500">Pesan Belum Dibaca</p>
                <p class="text-3xl font-black text-rose-600 mt-1" data-count>{{ $stats['pesan_belum_dibaca'] ?? 0 }}</p>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-rose-50 to-accent-50 text-rose-600 flex items-center justify-center shrink-0">
                <i data-lucide="mail" class="w-5 h-5"></i>
            </div>
        </div>
    </div>

    <!-- BOOKING TERBARU -->
    <div class="rd-rise bg-white rounded-3xl border border-accent-100 shadow-2xs overflow-hidden" style="animation-delay: 0.28s;">
        <div class="px-6 py-4 bg-gradient-to-r from-accent-50 via-white to-accent-50/60 border-b border-accent-100 flex items-center justify-between">
            <div class="flex items-center gap-2.5">
                <span class="w-8 h-8 rounded-xl bg-accent-100 text-accent-700 flex items-center justify-center">
                    <i data-lucide="calendar-clock" class="w-4 h-4"></i>
                </span>
                <h2 class="text-sm sm:text-base font-extrabold text-ink-900">Booking Terbaru</h2>
            </div>
            <span class="px-3 py-1 rounded-full bg-white border border-accent-200 text-[11px] font-bold text-accent-700">
                Terbaru
            </span>
        </div>

        <div class="p-6">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead>
                        <tr class="border-b border-ink-200 text-[11px] font-bold uppercase tracking-wider text-ink-400">
                            <th class="py-3 pr-4">Kode</th>
                            <th class="py-3 pr-4">Pelanggan</th>
                            <th class="py-3 pr-4">Mobil</th>
                            <th class="py-3 pr-4">Total</th>
                            <th class="py-3">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-ink-100">
                        @forelse($recentBookings ?? [] as $item)
                            <tr class="hover:bg-accent-50/60 transition-colors">
                                <td class="py-3.5 pr-4 font-mono font-bold text-accent-700">{{ $item->kode_booking ?? '-' }}</td>
                                <td class="py-3.5 pr-4 font-semibold text-ink-800">{{ $item->user->name ?? 'Pelanggan' }}</td>
                                <td class="py-3.5 pr-4 text-ink-600">{{ $item->mobil->nama_mobil ?? 'Armada' }}</td>
                                <td class="py-3.5 pr-4 font-bold text-ink-900">Rp {{ number_format($item->total_biaya ?? 0, 0, ',', '.') }}</td>
                                <td class="py-3.5">
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-gradient-to-r from-accent-50 to-accent-50 text-accent-800 border border-accent-200">
                                        <span class="w-1.5 h-1.5 rounded-full bg-accent-500"></span>
                                        {{ $item->status_booking ?? '-' }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-8 text-center text-ink-400">Belum ada data booking.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>
@endsection