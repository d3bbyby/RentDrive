@extends('layouts.admin')

@section('title', 'Manajemen Mobil — NusaDrive Admin')
@section('page_title', 'Manajemen Mobil')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
    <div class="lg:col-span-4 bg-white p-6 rounded-2xl border border-slate-200 shadow-sm h-fit">
        <h2 class="text-base font-extrabold text-slate-900 mb-4">Tambah Armada Baru</h2>
        <form action="{{ route('admin.cars.store') }}" method="POST" enctype="multipart/form-data" class="space-y-3">
            @csrf
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Nama Mobil</label>
                <input type="text" name="nama_mobil" required class="w-full px-3 py-2 rounded-xl border border-slate-200 text-sm">
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Merek</label>
                    <input type="text" name="merek" required class="w-full px-3 py-2 rounded-xl border border-slate-200 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Plat Nomor</label>
                    <input type="text" name="plat_nomor" required class="w-full px-3 py-2 rounded-xl border border-slate-200 text-sm">
                </div>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Tahun</label>
                    <input type="number" name="tahun" value="2024" required class="w-full px-3 py-2 rounded-xl border border-slate-200 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Kursi</label>
                    <input type="number" name="kapasitas_penumpang" value="5" required class="w-full px-3 py-2 rounded-xl border border-slate-200 text-sm">
                </div>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Transmisi</label>
                    <select name="transmisi" class="w-full px-3 py-2 rounded-xl border border-slate-200 text-sm">
                        <option value="Otomatis">Otomatis</option>
                        <option value="Manual">Manual</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Status</label>
                    <select name="status" class="w-full px-3 py-2 rounded-xl border border-slate-200 text-sm">
                        <option value="Tersedia">Tersedia</option>
                        <option value="Disewa">Disewa</option>
                        <option value="Perawatan">Perawatan</option>
                    </select>
                </div>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Harga / Hari (Rp)</label>
                <input type="number" name="harga_per_hari" value="350000" required class="w-full px-3 py-2 rounded-xl border border-slate-200 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Foto Mobil</label>
                <input type="file" name="foto_utama" accept="image/*" class="w-full text-xs text-slate-500">
            </div>
            <button type="submit" class="w-full py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs font-extrabold">Simpan Mobil</button>
        </form>
    </div>

    <div class="lg:col-span-8 bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
        <h2 class="text-base font-extrabold text-slate-900 mb-4">Daftar Armada</h2>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead>
                    <tr class="border-b border-slate-200 text-xs text-slate-500">
                        <th class="py-2.5 pr-4">Mobil</th>
                        <th class="py-2.5 pr-4">Plat</th>
                        <th class="py-2.5 pr-4">Tarif/Hari</th>
                        <th class="py-2.5 pr-4">Status</th>
                        <th class="py-2.5">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($mobil ?? [] as $car)
                        <tr>
                            <td class="py-3 pr-4 font-bold text-slate-900">{{ $car->nama_mobil }}</td>
                            <td class="py-3 pr-4 text-slate-600">{{ $car->plat_nomor }}</td>
                            <td class="py-3 pr-4 font-semibold">Rp {{ number_format($car->harga_per_hari, 0, ',', '.') }}</td>
                            <td class="py-3 pr-4"><span class="px-2.5 py-1 rounded-full text-xs font-bold bg-slate-100">{{ $car->status }}</span></td>
                            <td class="py-3">
                                <form action="{{ route('admin.cars.destroy', $car->id) }}" method="POST" onsubmit="return confirm('Hapus mobil ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-xs font-bold text-rose-600 hover:underline">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="py-4 text-center text-slate-400">Belum ada armada terdaftar.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection