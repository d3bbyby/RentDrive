@extends('layouts.app')
@section('title', 'Paket Sewa — NusaDrive')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="mb-10">
        <h2 class="text-3xl font-extrabold text-slate-900">Paket Sewa Hemat</h2>
        <p class="text-slate-500 mt-1">Pilih paket sesuai kebutuhan wisata, bisnis, atau antar-jemput bandara.</p>
    </div>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        @foreach($packages as $pkg)
            <div class="rounded-2xl p-6 border {{ $pkg->highlight ? 'border-brand-500 bg-slate-900 text-white shadow-xl' : 'border-slate-200 bg-white text-slate-900 shadow-sm' }} flex flex-col">
                <span class="inline-flex w-fit px-2.5 py-1 rounded-full text-[11px] font-bold mb-3 {{ $pkg->highlight ? 'bg-brand-600 text-white' : 'bg-slate-100 text-slate-700' }}">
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
                    Pesan Paket Ini
                </a>
            </div>
        @endforeach
    </div>
</div>
@endsection