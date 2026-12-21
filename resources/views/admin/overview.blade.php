@extends('layouts.admin')

@section('title', 'Dashboard — RentDrive Admin')
@section('page_title', 'Dashboard RentDrive')

@section('content')
<div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-4 mb-6">
    <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm"><p class="text-xs text-slate-500">Total Mobil</p><p class="text-2xl font-extrabold text-slate-900 mt-1">{{ $stats['total_mobil'] ?? 0 }}</p></div>
    <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm"><p class="text-xs text-slate-500">Sopir Tersedia</p><p class="text-2xl font-extrabold text-emerald-600 mt-1">{{ $stats['sopir_tersedia'] ?? 0 }}</p></div>
    <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm"><p class="text-xs text-slate-500">Mobil Disewa</p><p class="text-2xl font-extrabold text-amber-600 mt-1">{{ $stats['mobil_disewa'] ?? 0 }}</p></div>
    <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm"><p class="text-xs text-slate-500">Booking Menunggu</p><p class="text-2xl font-extrabold text-blue-600 mt-1">{{ $stats['booking_menunggu'] ?? 0 }}</p></div>
    <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm"><p class="text-xs text-slate-500">Total Pelanggan</p><p class="text-2xl font-extrabold text-slate-900 mt-1">{{ $stats['total_pelanggan'] ?? 0 }}</p></div>
    <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm"><p class="text-xs text-slate-500">Pendapatan Tercatat</p><p class="text-2xl font-extrabold text-emerald-600 mt-1">Rp {{ number_format($stats['pendapatan'] ?? 0, 0, ',', '.') }}</p></div>
    <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm"><p class="text-xs text-slate-500">Pesan Belum Dibaca</p><p class="text-2xl font-extrabold text-amber-600 mt-1">{{ $stats['pesan_belum_dibaca'] ?? 0 }}</p></div>
</div>

<div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
    <h2 class="text-base font-extrabold text-slate-900 mb-4">Booking Terbaru</h2>
    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead>
                <tr class="border-b border-slate-200 text-xs text-slate-500">
                    <th class="py-2.5 pr-4">Kode</th>
                    <th class="py-2.5 pr-4">Pelanggan</th>
                    <th class="py-2.5 pr-4">Mobil</th>
                    <th class="py-2.5 pr-4">Total</th>
                    <th class="py-2.5">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($recentBookings ?? [] as $item)
                    <tr>
                        <td class="py-3 pr-4 font-bold text-blue-600">{{ $item->kode_booking ?? '-' }}</td>
                        <td class="py-3 pr-4">{{ $item->user->name ?? 'Pelanggan' }}</td>
                        <td class="py-3 pr-4">{{ $item->mobil->nama_mobil ?? 'Armada' }}</td>
                        <td class="py-3 pr-4 font-semibold">Rp {{ number_format($item->total_biaya ?? 0, 0, ',', '.') }}</td>
                        <td class="py-3"><span class="px-2.5 py-1 rounded-full text-xs font-bold bg-slate-100 text-slate-700">{{ $item->status_booking ?? '-' }}</span></td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="py-4 text-center text-slate-400">Belum ada data booking.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection