@extends('layouts.admin')

@section('title', 'Laporan — NusaDrive Admin')
@section('page_title', 'Laporan Penyewaan')

@section('content')
<div class="bg-white p-6 rounded-2xl border border-ink-200 shadow-sm space-y-5">
    <form method="GET" action="{{ route('admin.reports') }}" class="flex flex-wrap items-end gap-3">
        <div>
            <label class="block text-xs font-bold text-ink-700 mb-1">Dari Tanggal</label>
            <input type="date" name="from" value="{{ request('from') }}" class="px-3 py-2 rounded-xl border border-ink-200 text-sm">
        </div>
        <div>
            <label class="block text-xs font-bold text-ink-700 mb-1">Sampai Tanggal</label>
            <input type="date" name="to" value="{{ request('to') }}" class="px-3 py-2 rounded-xl border border-ink-200 text-sm">
        </div>
        <button type="submit" class="px-4 py-2 rounded-xl bg-accent-600 text-white text-xs font-bold">Filter</button>
    </form>

    <div class="p-4 rounded-2xl bg-ink-50 border border-ink-200">
        <p class="text-xs text-ink-500">Total Nilai Sewa (Terfilter)</p>
        <p class="text-xl font-extrabold text-ink-900 mt-0.5">Rp {{ number_format($totalNilai ?? 0, 0, ',', '.') }}</p>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead>
                <tr class="border-b border-ink-200 text-xs text-ink-500">
                    <th class="py-2 pr-4">Kode</th>
                    <th class="py-2 pr-4">Pelanggan</th>
                    <th class="py-2 pr-4">Tanggal</th>
                    <th class="py-2 pr-4">Total</th>
                    <th class="py-2">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-ink-100">
                @forelse($laporan ?? [] as $row)
                    <tr>
                        <td class="py-2.5 pr-4 font-bold text-accent-600">{{ $row->kode_booking }}</td>
                        <td class="py-2.5 pr-4">{{ $row->user->name ?? 'Pelanggan' }}</td>
                        <td class="py-2.5 pr-4">{{ $row->tanggal_mulai }}</td>
                        <td class="py-2.5 pr-4 font-semibold">Rp {{ number_format($row->total_biaya, 0, ',', '.') }}</td>
                        <td class="py-2.5">{{ $row->status_booking }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="py-4 text-center text-ink-400">Tidak ada laporan pada rentang ini.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection