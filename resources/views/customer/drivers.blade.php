@extends('layouts.app')
@section('title', 'Data Supir — NusaDrive')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="mb-10">
        <h2 class="text-3xl font-extrabold text-slate-900">Data Supir Profesional</h2>
        <p class="text-slate-500 mt-1">Pengemudi berpengalaman, ramah, dan siap menemani perjalanan Anda.</p>
    </div>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        @foreach($drivers as $d)
            <div class="modern-card bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
                <div class="h-56 bg-slate-100 overflow-hidden relative">
                    <img src="{{ $d->photo }}" alt="{{ $d->name }}" class="w-full h-full object-cover">
                    <span class="absolute top-3 right-3 px-2.5 py-1 rounded-full text-xs font-bold {{ $d->status === 'Tersedia' ? 'bg-emerald-500 text-white' : 'bg-amber-500 text-white' }}">
                        {{ $d->status }}
                    </span>
                </div>
                <div class="p-5">
                    <h3 class="text-lg font-bold text-slate-900">{{ $d->name }}</h3>
                    <p class="text-xs font-semibold text-brand-600 mt-0.5">{{ $d->speciality }}</p>
                    <div class="mt-4 pt-3 border-t border-slate-100 text-xs text-slate-600 space-y-1">
                        <p><strong>Pengalaman:</strong> {{ $d->experience }}</p>
                        <p><strong>Bahasa:</strong> {{ $d->languages }}</p>
                        <p><strong>Rating:</strong> ★ {{ $d->rating }} / 5.0</p>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection