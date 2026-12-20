@extends('layouts.app')
@section('title', 'Katalog & Harga Rute — NusaDrive')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 space-y-8">
    <div>
        <h2 class="text-3xl font-extrabold text-slate-900">Katalog Armada & Harga Rute</h2>
        <p class="text-slate-500 mt-1">Filter berdasarkan jenis mobil dan pilih rute perjalanan untuk melihat estimasi tarif.</p>
    </div>

    <!-- Filter Jenis Mobil & Rute -->
    <form method="GET" action="{{ route('catalog') }}" class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm grid grid-cols-1 md:grid-cols-3 gap-4 items-end">
        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1.5">Pilih Jenis Mobil</label>
            <select name="category" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm bg-white">
                @foreach($categories as $cat)
                    <option value="{{ $cat }}" {{ request('category', 'Semua') === $cat ? 'selected' : '' }}>{{ $cat }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1.5">Pilih Rute Perjalanan</label>
            <select name="route_id" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm bg-white">
                @foreach($routes as $r)
                    <option value="{{ $r->id }}" {{ $selectedRoute->id === $r->id ? 'selected' : '' }}>
                        {{ $r->name }} (+Rp {{ number_format($r->extra, 0, ',', '.') }})
                    </option>
                @endforeach
            </select>
        </div>
        <button type="submit" class="w-full py-2.5 rounded-xl bg-brand-600 hover:bg-brand-700 text-white font-semibold text-sm transition">
            Tampilkan Harga
        </button>
    </form>

    <!-- Info Rute Terpilih -->
    <div class="bg-blue-50 border border-blue-200 text-blue-900 px-5 py-3.5 rounded-2xl text-sm flex flex-wrap items-center justify-between gap-2">
        <span><strong>Rute Aktif:</strong> {{ $selectedRoute->name }} ({{ $selectedRoute->distance }} • {{ $selectedRoute->duration }})</span>
        <span class="font-bold">Tambahan Rute: Rp {{ number_format($selectedRoute->extra, 0, ',', '.') }}</span>
    </div>

    <!-- Grid Mobil dengan Harga Sesuai Rute -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($cars as $car)
            @php $totalPrice = $car->price + $selectedRoute->extra; @endphp
            <div class="modern-card bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden flex flex-col">
                <div class="relative h-48 bg-slate-100">
                    <img src="{{ $car->image }}" alt="{{ $car->name }}" class="w-full h-full object-cover">
                    <span class="absolute top-3 left-3 px-2.5 py-1 rounded-full text-[11px] font-bold bg-white/95 text-slate-800">{{ $car->category }}</span>
                </div>
                <div class="p-5 flex-1 flex flex-col">
                    <p class="text-xs font-semibold text-brand-600 uppercase">{{ $car->brand }}</p>
                    <h3 class="text-lg font-bold text-slate-900">{{ $car->name }}</h3>
                    <p class="text-xs text-slate-500 mt-1">{{ $car->seats }} Kursi • {{ $car->transmission }}</p>
                    <div class="mt-auto pt-4 border-t border-slate-100 flex items-center justify-between">
                        <div>
                            <p class="text-[11px] text-slate-400">Estimasi Rute Ini</p>
                            <p class="text-base font-extrabold text-slate-900">Rp {{ number_format($totalPrice, 0, ',', '.') }}</p>
                        </div>
                        <a href="{{ route('booking.create', ['car_id' => $car->id, 'route_id' => $selectedRoute->id]) }}" class="px-4 py-2 rounded-xl bg-slate-900 hover:bg-brand-600 text-white text-xs font-semibold transition">Pesan</a>
                    </div>
                </div>
            </div>
        @empty
            <p class="text-slate-500 col-span-full">Tidak ada mobil di kategori ini.</p>
        @endforelse
    </div>
</div>
@endsection