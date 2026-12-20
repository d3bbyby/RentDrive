@extends('layouts.admin')

@section('title', 'Pengaturan Website — NusaDrive Admin')
@section('page_title', 'Pengaturan Website')

@section('content')
<div class="max-w-3xl bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
    <form action="{{ route('admin.settings.update') }}" method="POST" class="space-y-4">
        @csrf
        @method('PUT')
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Nama Brand</label>
                <input type="text" name="brand_name" value="{{ old('brand_name', $pengaturan['brand_name'] ?? 'NusaDrive') }}" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Tagline</label>
                <input type="text" name="tagline" value="{{ old('tagline', $pengaturan['tagline'] ?? 'Rental Mobil Modern') }}" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm">
            </div>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">No. Telepon / WhatsApp</label>
                <input type="text" name="phone" value="{{ old('phone', $pengaturan['phone'] ?? '0812-3456-7890') }}" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Email</label>
                <input type="email" name="email" value="{{ old('email', $pengaturan['email'] ?? 'halo@nusadrive.id') }}" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm">
            </div>
        </div>
        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1.5">Alamat Kantor</label>
            <input type="text" name="address" value="{{ old('address', $pengaturan['address'] ?? 'Jl. Soekarno Hatta No. 88, Malang') }}" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm">
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Tarif Sopir / Hari (Rp)</label>
                <input type="number" name="driver_rate" min="0" value="{{ old('driver_rate', $pengaturan['driver_rate'] ?? 150000) }}" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Info Rekening</label>
                <input type="text" name="bank_info" value="{{ old('bank_info', $pengaturan['bank_info'] ?? 'BCA 1234-5678-90 a/n PT NusaDrive Sejahtera') }}" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm">
            </div>
        </div>
        <button type="submit" class="px-6 py-3 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-sm font-bold transition">Simpan Pengaturan</button>
    </form>
</div>
@endsection