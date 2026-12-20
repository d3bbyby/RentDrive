@extends('layouts.admin')

@section('title', 'Manajemen Penyewaan — NusaDrive Admin')
@section('page_title', 'Manajemen Penyewaan')

@section('content')
<div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm space-y-4">
    @forelse($penyewaan ?? [] as $b)
        <div class="p-4 rounded-2xl border border-slate-200 flex flex-wrap items-center justify-between gap-4">
            <div>
                <span class="text-xs font-extrabold text-blue-600">{{ $b->kode_booking }}</span>
                <h3 class="font-bold text-slate-900">{{ $b->user->name ?? 'Pelanggan' }} • {{ $b->mobil->nama_mobil ?? 'Armada' }}</h3>
                <p class="text-xs text-slate-500">{{ $b->tanggal_mulai }} s/d {{ $b->tanggal_selesai }} ({{ $b->durasi_hari }} hari) • {{ $b->layanan }}</p>
            </div>
            <form action="{{ route('admin.booking.status', $b->id) }}" method="POST" class="flex items-center gap-2">
                @csrf
                @method('PATCH')
                <select name="status_booking" class="px-3 py-2 rounded-xl border border-slate-200 text-xs font-bold">
                    @foreach(['Menunggu Konfirmasi', 'Dikonfirmasi', 'Sedang Berjalan', 'Selesai', 'Ditolak', 'Dibatalkan'] as $st)
                        <option value="{{ $st }}" {{ ($b->status_booking ?? '') === $st ? 'selected' : '' }}>{{ $st }}</option>
                    @endforeach
                </select>
                <button type="submit" class="px-3.5 py-2 rounded-xl bg-slate-900 text-white text-xs font-bold">Update</button>
            </form>
        </div>
    @empty
        <p class="text-sm text-slate-500">Belum ada data penyewaan.</p>
    @endforelse
</div>
@endsection