@extends('layouts.admin')

@section('title', 'Manajemen Pembayaran — NusaDrive Admin')
@section('page_title', 'Manajemen Pembayaran')

@section('content')
<div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm space-y-4">
    @forelse($pembayaran ?? [] as $pay)
        <div class="p-4 rounded-2xl border border-slate-200 flex flex-wrap items-center justify-between gap-4">
            <div>
                <span class="text-xs font-extrabold text-blue-600">{{ $pay->kode_pembayaran }} • {{ $pay->metode_pembayaran }}</span>
                <h3 class="font-bold text-slate-900">Rp {{ number_format($pay->jumlah_bayar, 0, ',', '.') }} ({{ $pay->jenis_pembayaran }})</h3>
                <p class="text-xs text-slate-500 mt-1">Booking: <strong>{{ $pay->penyewaan->kode_booking ?? '-' }}</strong> · {{ $pay->penyewaan->user->name ?? 'Customer' }} · {{ $pay->penyewaan->mobil->nama_mobil ?? 'Mobil' }}</p>
                <p class="text-xs text-slate-500">Status saat ini: <strong>{{ $pay->status_pembayaran }}</strong></p>
                @if($pay->bukti_transfer)
                    <a href="{{ asset('storage/' . $pay->bukti_transfer) }}" target="_blank" rel="noopener" class="inline-flex mt-2 text-xs font-bold text-blue-700 hover:underline">Lihat bukti transfer</a>
                @endif
            </div>
            <form action="{{ route('admin.payment.verify', $pay->id) }}" method="POST" class="flex items-center gap-2">
                @csrf
                @method('PATCH')
                <select name="status_pembayaran" class="px-3 py-2 rounded-xl border border-slate-200 text-xs font-bold">
                    <option value="DP Terverifikasi">DP Terverifikasi</option>
                    <option value="Lunas">Lunas</option>
                    <option value="Ditolak">Ditolak</option>
                </select>
                <button type="submit" class="px-3.5 py-2 rounded-xl bg-emerald-600 text-white text-xs font-bold">Verifikasi</button>
            </form>
        </div>
    @empty
        <p class="text-sm text-slate-500">Belum ada data pembayaran.</p>
    @endforelse
</div>
@endsection