@extends('layouts.app')
@section('title', 'Dashboard Saya — NusaDrive')

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <h2 class="text-3xl font-extrabold text-slate-900 mb-6">Riwayat Penyewaan Saya</h2>
    <div class="space-y-4">
        @forelse($bookings as $b)
            <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div>
                    <span class="text-xs font-bold text-slate-400">{{ $b->id }}</span>
                    <span class="ml-2 px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-indigo-50 text-indigo-700 border border-indigo-200">{{ $b->status }}</span>
                    <p class="font-bold text-slate-900 mt-1">{{ $b->carName }}</p>
                    <p class="text-xs text-slate-500">{{ $b->start }} s/d {{ $b->end }} ({{ $b->days }} hari) • {{ $b->paymentMethod }}</p>
                </div>
                <div class="text-left sm:text-right">
                    <p class="font-extrabold text-slate-900">Rp {{ number_format($b->total, 0, ',', '.') }}</p>
                    <p class="text-xs text-slate-500">DP: Rp {{ number_format($b->dp, 0, ',', '.') }}</p>
                </div>
            </div>
        @empty
            <p class="text-slate-500">Belum ada riwayat penyewaan.</p>
        @endforelse
    </div>
</div>
@endsection