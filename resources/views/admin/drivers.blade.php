@extends('layouts.admin')
@section('title', 'Data Sopir — RentDrive Admin')
@section('page_title', 'Manajemen Sopir')
@section('content')
<div class="max-w-7xl mx-auto space-y-6">
    <div><p class="text-xs font-bold uppercase tracking-[.18em] text-blue-600">Tim operasional</p><h2 class="text-2xl font-extrabold text-slate-900 mt-1">Kelola data sopir</h2><p class="text-sm text-slate-500 mt-1">Daftar ini dipakai langsung pada pilihan layanan Dengan Sopir saat customer booking.</p></div>
    <div class="grid grid-cols-1 xl:grid-cols-12 gap-6 items-start">
        <section class="xl:col-span-4 bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden"><div class="px-5 py-4 bg-slate-900 text-white"><h3 class="font-bold">Tambah sopir</h3><p class="text-xs text-slate-300 mt-1">Data kontak, SIM, dan tarif harian.</p></div>
            <form method="POST" action="{{ route('admin.drivers.store') }}" enctype="multipart/form-data" class="p-5 space-y-3">@csrf
                <div><label class="text-xs font-bold text-slate-600">Nama lengkap</label><input name="nama_sopir" required class="w-full rounded-xl border-slate-200 text-sm"></div>
                <div><label class="text-xs font-bold text-slate-600">Nomor telepon</label><input name="phone" required class="w-full rounded-xl border-slate-200 text-sm"></div>
                <div><label class="text-xs font-bold text-slate-600">Nomor SIM</label><input name="no_sim" required class="w-full rounded-xl border-slate-200 text-sm"></div>
                <div><label class="text-xs font-bold text-slate-600">Alamat</label><textarea name="alamat" rows="2" class="w-full rounded-xl border-slate-200 text-sm"></textarea></div>
                <div><label class="text-xs font-bold text-slate-600">Tarif per hari (Rp)</label><input type="number" name="tarif_per_hari" min="0" value="150000" required class="w-full rounded-xl border-slate-200 text-sm"></div>
                <div><label class="text-xs font-bold text-slate-600">Status</label><select name="status" class="w-full rounded-xl border-slate-200 text-sm"><option>Tersedia</option><option>Bertugas</option><option>Nonaktif</option></select></div>
                <div><label class="text-xs font-bold text-slate-600">Foto (opsional)</label><input type="file" name="foto" accept="image/*" class="w-full text-xs"></div>
                <button class="w-full rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-bold text-sm py-3">Simpan sopir</button>
            </form>
        </section>
        <section class="xl:col-span-8 bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden"><div class="px-5 py-4 border-b border-slate-100"><h3 class="font-bold">Daftar sopir</h3><p class="text-xs text-slate-500 mt-1">Sopir yang sedang bertugas atau nonaktif tidak muncul di pilihan booking.</p></div>
            <div class="divide-y divide-slate-100">
                @forelse($sopir as $driver)<article class="p-4 sm:p-5"><div class="flex flex-col sm:flex-row gap-4"><img src="{{ $driver->foto ? asset('storage/'.$driver->foto) : asset('images/cars/driver-placeholder.svg') }}" alt="{{ $driver->nama_sopir }}" class="w-20 h-20 rounded-xl object-cover bg-slate-100"><div class="flex-1 min-w-0"><div class="flex flex-wrap items-center gap-2"><h4 class="font-extrabold text-slate-900">{{ $driver->nama_sopir }}</h4><span class="text-[10px] px-2 py-1 rounded-full font-bold {{ $driver->status === 'Tersedia' ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-600' }}">{{ $driver->status }}</span></div><p class="text-xs text-slate-500 mt-1">{{ $driver->phone }} · SIM {{ $driver->no_sim }}</p><p class="text-sm font-bold text-blue-700 mt-2">Rp {{ number_format($driver->tarif_per_hari,0,',','.') }} / hari</p><p class="text-xs text-slate-400 mt-1">{{ $driver->penyewaan_count }} transaksi terhubung</p>
                    <div class="flex gap-3 mt-3"><button type="button" onclick="document.getElementById('edit-driver-{{ $driver->id }}').classList.toggle('hidden')" class="text-xs font-bold text-blue-700">Edit data</button><form method="POST" action="{{ route('admin.drivers.destroy',$driver) }}" onsubmit="return confirm('Hapus data sopir ini?')">@csrf @method('DELETE')<button class="text-xs font-bold text-rose-600">Hapus</button></form></div>
                </div></div>
                <form id="edit-driver-{{ $driver->id }}" method="POST" action="{{ route('admin.drivers.update',$driver) }}" enctype="multipart/form-data" class="hidden mt-4 p-4 rounded-xl bg-slate-50 border border-slate-200 grid grid-cols-1 sm:grid-cols-2 gap-3">@csrf @method('PUT')
                    <input name="nama_sopir" value="{{ $driver->nama_sopir }}" required class="rounded-lg border-slate-200 text-sm" placeholder="Nama"><input name="phone" value="{{ $driver->phone }}" required class="rounded-lg border-slate-200 text-sm" placeholder="Telepon"><input name="no_sim" value="{{ $driver->no_sim }}" required class="rounded-lg border-slate-200 text-sm" placeholder="Nomor SIM"><input type="number" name="tarif_per_hari" value="{{ $driver->tarif_per_hari }}" required class="rounded-lg border-slate-200 text-sm" placeholder="Tarif per hari"><textarea name="alamat" class="sm:col-span-2 rounded-lg border-slate-200 text-sm" placeholder="Alamat">{{ $driver->alamat }}</textarea><select name="status" class="rounded-lg border-slate-200 text-sm"><option @selected($driver->status==='Tersedia')>Tersedia</option><option @selected($driver->status==='Bertugas')>Bertugas</option><option @selected($driver->status==='Nonaktif')>Nonaktif</option></select><input type="file" name="foto" accept="image/*" class="text-xs"><div class="sm:col-span-2 flex justify-end"><button class="px-4 py-2 rounded-lg bg-slate-900 text-white text-xs font-bold">Simpan perubahan</button></div>
                </form></article>
                @empty<div class="p-10 text-center text-sm text-slate-400">Belum ada data sopir. Tambahkan melalui form di sebelah kiri.</div>@endforelse
            </div>
        </section>
    </div>
</div>
@endsection
