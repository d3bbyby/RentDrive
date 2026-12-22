@extends('layouts.app')
@section('title', 'Riwayat & Dashboard — RentDrive')

@push('styles')
<style>
    @keyframes dashFadeUp {
        from {
            opacity: 0;
            transform: translateY(12px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @keyframes dashGlowPulse {
        0%, 100% {
            transform: scale(1) translate(0, 0);
            opacity: 0.75;
        }
        50% {
            transform: scale(1.08) translate(-8px, 6px);
            opacity: 1;
        }
    }

    .dash-hero-in {
        animation: dashFadeUp 0.5s ease both;
    }

    .dash-card-in {
        animation: dashFadeUp 0.5s ease both;
    }

    .dash-card-in:nth-child(1) { animation-delay: 0.08s; }
    .dash-card-in:nth-child(2) { animation-delay: 0.16s; }
    .dash-card-in:nth-child(3) { animation-delay: 0.24s; }

    .dash-glow {
        animation: dashGlowPulse 6s ease-in-out infinite;
    }

    @media (prefers-reduced-motion: reduce) {
        .dash-hero-in,
        .dash-card-in,
        .dash-glow {
            animation: none !important;
            transform: none !important;
            opacity: 1 !important;
        }
    }
</style>
@endpush

@section('content')
<section class="bg-slate-50 py-8 sm:py-12">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6 sm:space-y-8">
        @if(session('success'))
            <div class="rounded-xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm font-semibold text-emerald-800">{{ session('success') }}</div>
        @endif
        @if($errors->any())
            <div class="rounded-xl bg-rose-50 border border-rose-200 px-4 py-3 text-sm text-rose-700">@foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach</div>
        @endif

        <!-- BANNER KARTU MEMBULAT (GRADASI BIRU KE CYAN LEMBUT) -->
        <div class="dash-hero-in relative overflow-hidden rounded-3xl bg-gradient-to-r from-blue-600 via-blue-600 to-cyan-500 text-white p-6 sm:p-10 shadow-md">
            <div class="dash-glow pointer-events-none -right-12 -top-12 w-56 h-56 rounded-full bg-white/15 blur-2xl absolute"></div>

            <div class="relative flex flex-col lg:flex-row lg:items-center justify-between gap-6">
                <div class="max-w-2xl space-y-2">
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white/15 text-[11px] font-extrabold uppercase tracking-wider text-blue-50">
                        <i data-lucide="layout-dashboard" class="w-3.5 h-3.5"></i>
                        Dashboard Penyewa RentDrive
                    </span>

                    <h1 class="text-2xl sm:text-4xl font-extrabold tracking-tight">
                        Halo, {{ auth()->user()->name ?? session('user_name') ?? 'Pengguna' }}!
                    </h1>

                    <p class="text-xs sm:text-base text-blue-50 leading-relaxed">
                        Pantau status penyewaan Anda, lihat ringkasan transaksi, dan atur perjalanan berikutnya dengan lebih praktis.
                    </p>
                </div>

                <div class="flex flex-wrap items-center gap-3 shrink-0">
                    <a href="{{ route('booking.create') }}"
                       class="inline-flex items-center gap-2 px-5 py-3 rounded-2xl bg-white hover:bg-blue-50 text-blue-700 text-xs sm:text-sm font-extrabold shadow-sm transition transform hover:-translate-y-0.5">
                        <i data-lucide="calendar-plus" class="w-4 h-4"></i>
                        <span>Booking Mobil</span>
                    </a>

                    <a href="{{ route('catalog') }}"
                       class="inline-flex items-center gap-2 px-5 py-3 rounded-2xl bg-blue-800/40 hover:bg-blue-800/55 text-white border border-white/25 text-xs sm:text-sm font-bold transition transform hover:-translate-y-0.5">
                        <i data-lucide="car" class="w-4 h-4"></i>
                        <span>Jelajahi Armada</span>
                    </a>
                </div>
            </div>
        </div>

        <!-- KARTU STATISTIK RINGKAS -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
            <div class="dash-card-in modern-card group bg-gradient-to-br from-white to-blue-50/70 rounded-3xl border border-blue-200/80 p-6 shadow-sm flex items-start justify-between gap-4">
                <div>
                    <p class="text-xs font-extrabold uppercase tracking-wider text-blue-700">Total Penyewaan</p>
                    <p class="text-3xl font-extrabold text-slate-900 mt-2">{{ $totalBookings ?? 0 }}</p>
                    <p class="text-xs sm:text-sm text-slate-600 mt-1">Seluruh booking pada akun Anda</p>
                </div>
                <div class="w-12 h-12 rounded-2xl bg-blue-100 text-blue-700 flex items-center justify-center shrink-0 transition-transform duration-300 group-hover:scale-110">
                    <i data-lucide="calendar-check-2" class="w-6 h-6"></i>
                </div>
            </div>

            <div class="dash-card-in modern-card group bg-gradient-to-br from-white to-cyan-50/70 rounded-3xl border border-cyan-200/80 p-6 shadow-sm flex items-start justify-between gap-4">
                <div>
                    <p class="text-xs font-extrabold uppercase tracking-wider text-cyan-700">Total Nilai Penyewaan</p>
                    <p class="text-2xl sm:text-3xl font-extrabold text-slate-900 mt-2">
                        Rp {{ number_format($totalSpent ?? 0, 0, ',', '.') }}
                    </p>
                    <p class="text-xs sm:text-sm text-slate-600 mt-1">Akumulasi nilai seluruh booking</p>
                </div>
                <div class="w-12 h-12 rounded-2xl bg-cyan-100 text-cyan-700 flex items-center justify-center shrink-0 transition-transform duration-300 group-hover:scale-110">
                    <i data-lucide="wallet" class="w-6 h-6"></i>
                </div>
            </div>

            <a href="{{ route('info') }}"
               class="dash-card-in modern-card group bg-gradient-to-br from-white to-sky-50/80 rounded-3xl border border-sky-200/80 p-6 shadow-sm flex flex-col justify-between transition">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <p class="text-xs font-extrabold uppercase tracking-wider text-sky-700">Panduan & Syarat</p>
                        <p class="text-lg font-extrabold text-slate-900 mt-1.5 group-hover:text-blue-700 transition">
                            Pusat Informasi Rental
                        </p>
                        <p class="text-xs sm:text-sm text-slate-600 mt-1 leading-relaxed">
                            Cek syarat lepas kunci, aturan DP, dan FAQ.
                        </p>
                    </div>
                    <div class="w-11 h-11 rounded-2xl bg-blue-600 text-white flex items-center justify-center shrink-0 transition-transform duration-300 group-hover:translate-x-0.5 group-hover:-translate-y-0.5">
                        <i data-lucide="arrow-up-right" class="w-5 h-5"></i>
                    </div>
                </div>
            </a>
        </div>

        <!-- DAFTAR RIWAYAT PENYEWAAN -->
        <div class="dash-card-in bg-white rounded-3xl border border-blue-200/70 p-6 sm:p-8 shadow-sm">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-5 border-b border-slate-100">
                <div>
                    <p class="text-xs font-extrabold uppercase tracking-wider text-blue-700">Aktivitas Terbaru</p>
                    <h2 class="text-xl sm:text-2xl font-extrabold text-slate-900 mt-0.5">Riwayat Penyewaan Anda</h2>
                </div>
                <a href="{{ route('packages') }}" class="text-xs sm:text-sm font-bold text-blue-700 hover:underline">
                    Lihat Paket Hemat →
                </a>
            </div>

            @if(!empty($bookings) && count($bookings) > 0)
                <div class="mt-5 overflow-x-auto">
                    <table class="w-full text-left border-collapse text-xs sm:text-sm">
                        <thead>
                            <tr class="border-b border-slate-200 text-slate-500 uppercase text-[11px] tracking-wider">
                                <th class="py-3 pr-4">Armada</th>
                                <th class="py-3 px-4">Tanggal Sewa</th>
                                <th class="py-3 px-4">Lokasi Jemput</th>
                                <th class="py-3 pl-4 text-right">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-slate-700">
                            @foreach($bookings as $b)
                                <tr class="hover:bg-blue-50/40 transition">
                                    <td class="py-3.5 pr-4 font-bold text-slate-900">{{ $b->car_name ?? 'Armada RentDrive' }}</td>
                                    <td class="py-3.5 px-4">{{ $b->start_date ?? '-' }} s/d {{ $b->end_date ?? '-' }}</td>
                                    <td class="py-3.5 px-4">{{ $b->pickup_location ?? '-' }}</td>
                                    <td class="py-3.5 pl-4 text-right">
                                        <span class="inline-flex px-3 py-1 rounded-full text-xs font-bold bg-blue-50 text-blue-700 border border-blue-200">
                                            {{ $b->status ?? 'Terjadwal' }}
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="py-10 sm:py-12 text-center max-w-md mx-auto space-y-3">
                    <div class="w-14 h-14 rounded-2xl bg-blue-50 text-blue-600 flex items-center justify-center mx-auto float-slow">
                        <i data-lucide="car-front" class="w-7 h-7"></i>
                    </div>
                    <h3 class="text-lg font-extrabold text-slate-900">Belum Ada Riwayat Penyewaan</h3>
                    <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
                        Mulai pesan kendaraan pilihan Anda untuk perjalanan harian, wisata keluarga, maupun antar-jemput bandara.
                    </p>
                    <div class="pt-2">
                        <a href="{{ route('booking.create') }}"
                           class="inline-flex items-center gap-2 px-5 py-3 rounded-2xl bg-blue-600 hover:bg-blue-700 text-white text-xs sm:text-sm font-bold shadow-sm transition transform hover:-translate-y-0.5">
                            <i data-lucide="plus-circle" class="w-4 h-4"></i>
                            <span>Buat Booking Pertama</span>
                        </a>
                    </div>
                </div>
            @endif
        </div>

        <!-- PEMBAYARAN BOOKING -->
        <div class="dash-card-in bg-white rounded-3xl border border-blue-200/70 p-6 sm:p-8 shadow-sm">
            <div class="pb-4 border-b border-slate-100">
                <p class="text-xs font-extrabold uppercase tracking-wider text-blue-700">Tagihan & Pembayaran</p>
                <h2 class="text-xl font-extrabold text-slate-900 mt-1">Pembayaran Penyewaan</h2>
                <p class="text-sm text-slate-500 mt-1">Kirim bukti transfer untuk DP 30% atau pembayaran penuh. Admin akan memverifikasi pembayaran Anda.</p>
                <div class="mt-3 rounded-xl bg-blue-50 border border-blue-100 px-4 py-3 text-xs text-blue-900">
                    <strong>Informasi rekening / QRIS:</strong>
                    <span>{{ $bankInfo ?: 'Silakan hubungi admin RentDrive untuk memperoleh detail rekening atau QRIS sebelum transfer.' }}</span>
                </div>
            </div>
            <div class="mt-5 space-y-4">
                @forelse($bookings as $booking)
                    @php
                        $sisaBayar = max(0, (float) $booking->total - (float) $booking->paid_total);
                    @endphp
                    <div class="rounded-2xl border border-slate-200 p-4 sm:p-5">
                        <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-3">
                            <div>
                                <p class="text-xs font-bold text-blue-700">{{ $booking->id }}</p>
                                <h3 class="font-extrabold text-slate-900 mt-1">{{ $booking->car_name }}</h3>
                                <p class="text-xs text-slate-500 mt-1">{{ $booking->start_date }} – {{ $booking->end_date }} · {{ $booking->duration }} hari</p>
                                <p class="text-xs text-slate-500">Total tagihan: <strong class="text-slate-800">Rp {{ number_format($booking->total, 0, ',', '.') }}</strong></p>
                                <p class="text-xs text-slate-500">Sudah terverifikasi: Rp {{ number_format($booking->paid_total, 0, ',', '.') }} · Sisa: <strong class="text-slate-800">Rp {{ number_format($sisaBayar, 0, ',', '.') }}</strong></p>
                            </div>
                            <span class="rounded-full px-3 py-1 text-xs font-bold {{ $booking->payment_status === 'Lunas' || $sisaBayar <= 0 ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-700' }}">{{ $sisaBayar <= 0 ? 'Lunas' : $booking->payment_status }}</span>
                        </div>
                        @if($sisaBayar > 0 && !in_array($booking->payment_status, ['Menunggu Verifikasi']))
                            <form method="POST" enctype="multipart/form-data" action="{{ route('booking.payment.store', $booking->booking_id) }}" class="mt-4 grid grid-cols-1 sm:grid-cols-3 gap-3 items-end">
                                @csrf
                                <div>
                                    <label class="block text-xs font-bold text-slate-600 mb-1">Jenis pembayaran</label>
                                    <select name="jenis_pembayaran" required class="w-full rounded-xl border border-slate-200 px-3 py-2.5 text-sm">
                                        @if($booking->paid_total > 0)
                                            <option value="Pelunasan">Pelunasan sisa</option>
                                        @else
                                            <option value="DP">DP 30% (Rp {{ number_format(min($sisaBayar, (float)$booking->total * .30), 0, ',', '.') }})</option>
                                            <option value="Bayar Penuh">Bayar penuh</option>
                                        @endif
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-slate-600 mb-1">Metode</label>
                                    <select name="metode_pembayaran" required class="w-full rounded-xl border border-slate-200 px-3 py-2.5 text-sm">
                                        <option value="Transfer Bank">Transfer Bank</option>
                                        <option value="QRIS">QRIS</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-slate-600 mb-1">Bukti transfer (JPG/PNG)</label>
                                    <input type="file" name="bukti_transfer" accept="image/*" required class="w-full text-xs">
                                </div>
                                <button type="submit" class="sm:col-span-3 rounded-xl bg-blue-600 hover:bg-blue-700 text-white px-4 py-3 text-sm font-bold">Kirim bukti pembayaran</button>
                            </form>
                        @elseif($booking->payment_status === 'Menunggu Verifikasi')
                            <p class="mt-3 text-xs text-amber-700">Bukti pembayaran sudah dikirim. Tunggu admin memverifikasi sebelum mengirim pembayaran berikutnya.</p>
                        @else
                            <p class="mt-3 text-xs text-emerald-700 font-bold">Pembayaran booking ini sudah lunas.</p>
                        @endif
                    </div>
                @empty
                    <p class="text-sm text-slate-500">Belum ada booking yang perlu dibayar.</p>
                @endforelse
            </div>
        </div>
    </div>

</section>
@endsection