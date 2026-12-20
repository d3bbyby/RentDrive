
@extends('layouts.app')
@section('title', 'Booking — RentDrive')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="mb-8">
        <h2 class="text-3xl font-extrabold text-slate-900">Form Penyewaan</h2>
        <p class="text-slate-500 mt-1">Lengkapi detail penyewaan mobil Anda.</p>
    </div>

    @if ($errors->any())
        <div class="mb-5 rounded-xl bg-red-50 border border-red-200 p-4 text-sm text-red-700">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form action="{{ route('booking.store') }}" method="POST"
        class="bg-white p-6 rounded-2xl border border-slate-200/80 shadow-sm space-y-5">
        @csrf

        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1.5">Pilih Mobil</label>
            <select name="car_id" required
                class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm bg-white">
                <option value="">-- Pilih Mobil --</option>
                @foreach($cars as $car)
                    <option value="{{ $car->id }}" {{ old('car_id', request('car_id')) == $car->id ? 'selected' : '' }}>
                        {{ $car->merek }} {{ $car->nama_mobil }}
                        — Rp {{ number_format($car->harga_per_hari, 0, ',', '.') }}/hari
                    </option>
                @endforeach
            </select>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Tanggal Mulai</label>
                <input name="start_date" type="date" min="{{ date('Y-m-d') }}"
                    value="{{ old('start_date') }}" required
                    class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm">
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Tanggal Kembali</label>
                <input name="end_date" type="date" min="{{ date('Y-m-d') }}"
                    value="{{ old('end_date') }}" required
                    class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm">
            </div>
        </div>

        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1.5">Lokasi Pengambilan</label>
            <input name="lokasi_pengambilan" type="text"
                value="{{ old('lokasi_pengambilan') }}"
                placeholder="Masukkan alamat pengambilan mobil"
                required maxlength="200"
                class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm">
        </div>

        <button type="submit"
            class="w-full py-3.5 rounded-xl bg-brand-600 hover:bg-brand-700 text-white font-bold text-sm transition">
            Konfirmasi & Kirim Booking
        </button>
    </form>
</div>
@endsection
