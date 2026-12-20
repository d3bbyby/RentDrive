@extends('layouts.app')
@section('title', 'Booking — NusaDrive')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="mb-8">
        <h2 class="text-3xl font-extrabold text-slate-900">Form Penyewaan & Pembayaran</h2>
        <p class="text-slate-500 mt-1">Lengkapi detail perjalanan Anda di bawah ini.</p>
    </div>
    <form action="{{ route('booking.store') }}" method="POST" class="bg-white p-6 rounded-2xl border border-slate-200/80 shadow-sm space-y-5">
        @csrf
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div class="sm:col-span-2">
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Pilih Mobil</label>
                <select name="car_id" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm bg-white">
                    @foreach($cars as $car)
                        <option value="{{ $car->id }}" {{ request('car_id') == $car->id ? 'selected' : '' }}>
                            {{ $car->brand }} {{ $car->name }} — Rp {{ number_format($car->price, 0, ',', '.') }}/hari ({{ $car->status }})
                        </option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Tanggal Mulai</label>
                <input name="start_date" type="date" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Tanggal Kembali</label>
                <input name="end_date" type="date" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Nama Lengkap</label>
                <input name="name" type="text" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">No. WhatsApp</label>
                <input name="phone" type="tel" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm">
            </div>
        </div>
        <button type="submit" class="w-full py-3.5 rounded-xl bg-brand-600 hover:bg-brand-700 text-white font-bold text-sm transition">
            Konfirmasi & Kirim Booking
        </button>
    </form>
</div>
@endsection