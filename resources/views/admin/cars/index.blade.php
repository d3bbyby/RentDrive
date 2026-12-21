@extends('layouts.admin')
@section('title', 'Manajemen Armada — RentDrive')
@section('page_title', 'Manajemen Armada')

@section('content')
<div class="max-w-7xl mx-auto space-y-6">
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-3">
        <div><p class="text-xs font-bold uppercase tracking-[.18em] text-blue-600">Inventaris kendaraan</p><h2 class="text-2xl font-extrabold text-slate-900 mt-1">Kelola armada RentDrive</h2><p class="text-sm text-slate-500 mt-1">Data di sini otomatis dipakai katalog, beranda, dan form booking customer.</p></div>
        <div class="flex gap-2 text-xs"><span class="rounded-xl bg-white border border-slate-200 px-3 py-2 text-slate-600">Total <b class="text-slate-900">{{ $mobil->count() }}</b> unit</span><span class="rounded-xl bg-emerald-50 border border-emerald-100 px-3 py-2 text-emerald-700">Tersedia <b>{{ $mobil->where('status','Tersedia')->count() }}</b></span></div>
    </div>

    <div class="grid grid-cols-1 xl:grid-cols-12 gap-6 items-start">
        <section class="xl:col-span-4 bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="px-5 py-4 bg-slate-900 text-white"><h3 class="font-bold">Tambah armada baru</h3><p class="text-xs text-slate-300 mt-1">Isi identitas, kelas, tarif, dan foto kendaraan.</p></div>
            <form action="{{ route('admin.cars.store') }}" method="POST" enctype="multipart/form-data" class="p-5 space-y-3">
                @csrf
                <div><label class="block text-xs font-bold text-slate-600 mb-1">Nama mobil</label><input name="nama_mobil" value="{{ old('nama_mobil') }}" required placeholder="Contoh: Avanza Veloz" class="w-full rounded-xl border-slate-200 text-sm focus:border-blue-500 focus:ring-blue-500"></div>
                <div class="grid grid-cols-2 gap-3"><div><label class="block text-xs font-bold text-slate-600 mb-1">Merek</label><input name="merek" value="{{ old('merek') }}" required placeholder="Toyota" class="w-full rounded-xl border-slate-200 text-sm"></div><div><label class="block text-xs font-bold text-slate-600 mb-1">Kategori</label><select name="kategori_id" class="w-full rounded-xl border-slate-200 text-sm"><option value="">Pilih kategori</option>@foreach($kategori as $cat)<option value="{{ $cat->id }}">{{ $cat->nama_kategori }}</option>@endforeach</select></div></div>
                <div class="grid grid-cols-2 gap-3"><div><label class="block text-xs font-bold text-slate-600 mb-1">Plat nomor</label><input name="plat_nomor" value="{{ old('plat_nomor') }}" required placeholder="N 1234 AB" class="w-full rounded-xl border-slate-200 text-sm"></div><div><label class="block text-xs font-bold text-slate-600 mb-1">Tahun</label><input type="number" name="tahun" value="{{ old('tahun', date('Y')) }}" min="2000" max="2030" required class="w-full rounded-xl border-slate-200 text-sm"></div></div>
                <div class="grid grid-cols-2 gap-3"><div><label class="block text-xs font-bold text-slate-600 mb-1">Kapasitas kursi</label><input type="number" name="kapasitas_penumpang" value="5" min="1" max="20" required class="w-full rounded-xl border-slate-200 text-sm"></div><div><label class="block text-xs font-bold text-slate-600 mb-1">Warna</label><input name="warna" placeholder="Hitam" class="w-full rounded-xl border-slate-200 text-sm"></div></div>
                <div class="grid grid-cols-2 gap-3"><div><label class="block text-xs font-bold text-slate-600 mb-1">Transmisi</label><select name="transmisi" class="w-full rounded-xl border-slate-200 text-sm"><option>Otomatis</option><option>Manual</option></select></div><div><label class="block text-xs font-bold text-slate-600 mb-1">Bahan bakar</label><select name="bahan_bakar" class="w-full rounded-xl border-slate-200 text-sm"><option>Bensin</option><option>Diesel</option><option>Hybrid</option><option>Listrik</option></select></div></div>
                <div><label class="block text-xs font-bold text-slate-600 mb-1">Harga per hari (Rp)</label><input type="number" name="harga_per_hari" value="{{ old('harga_per_hari') }}" min="0" required placeholder="350000" class="w-full rounded-xl border-slate-200 text-sm"></div>
                <div><label class="block text-xs font-bold text-slate-600 mb-1">Status armada</label><select name="status" class="w-full rounded-xl border-slate-200 text-sm"><option>Tersedia</option><option>Perawatan</option><option>Disewa</option></select></div>
                <div><label class="block text-xs font-bold text-slate-600 mb-1">Fasilitas (pisahkan koma)</label><input name="fasilitas" placeholder="AC, Bluetooth, Airbag" class="w-full rounded-xl border-slate-200 text-sm"></div>
                <div><label class="block text-xs font-bold text-slate-600 mb-1">Deskripsi</label><textarea name="deskripsi" rows="2" placeholder="Keterangan singkat kendaraan" class="w-full rounded-xl border-slate-200 text-sm"></textarea></div>
                <div><label class="block text-xs font-bold text-slate-600 mb-1">Foto kendaraan</label><input type="file" name="foto_utama" accept="image/jpeg,image/png,image/webp" class="w-full text-xs text-slate-500"><p class="text-[11px] text-slate-400 mt-1">Maksimal 2 MB. Foto disimpan ke storage/app/public/mobil.</p></div>
                <label class="flex items-center gap-2 text-xs font-semibold text-slate-600"><input type="checkbox" name="is_popular" value="1" class="rounded border-slate-300 text-blue-600"> Tampilkan sebagai armada populer</label>
                <button class="w-full rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-bold text-sm py-3">Simpan armada</button>
            </form>
        </section>

        <section class="xl:col-span-8 bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between"><div><h3 class="font-bold text-slate-900">Daftar kendaraan</h3><p class="text-xs text-slate-500 mt-1">Edit detail, foto, tarif, atau status setiap unit.</p></div><span class="text-xs text-slate-400">{{ $mobil->count() }} data</span></div>
            <div class="divide-y divide-slate-100">
                @forelse($mobil as $car)
                    <article class="p-4 sm:p-5">
                        <div class="flex flex-col sm:flex-row gap-4">
                            <img src="{{ $car->foto_utama ? asset('storage/'.$car->foto_utama) : asset('images/cars/car-placeholder.svg') }}" alt="{{ $car->nama_mobil }}" class="w-full sm:w-36 h-28 object-cover rounded-xl bg-slate-100">
                            <div class="flex-1 min-w-0">
                                <div class="flex flex-wrap items-center gap-2"><h4 class="font-extrabold text-slate-900">{{ $car->merek }} {{ $car->nama_mobil }}</h4><span class="text-[10px] px-2 py-1 rounded-full font-bold {{ $car->status === 'Tersedia' ? 'bg-emerald-50 text-emerald-700' : ($car->status === 'Disewa' ? 'bg-amber-50 text-amber-700' : 'bg-slate-100 text-slate-600') }}">{{ $car->status }}</span>@if($car->is_popular)<span class="text-[10px] px-2 py-1 rounded-full bg-blue-50 text-blue-700 font-bold">Populer</span>@endif</div>
                                <p class="text-xs text-slate-500 mt-1">{{ optional($car->kategori)->nama_kategori ?? 'Tanpa kategori' }} · {{ $car->tahun }} · {{ $car->kapasitas_penumpang }} kursi · {{ $car->transmisi }} · {{ $car->plat_nomor }}</p>
                                <p class="text-sm font-extrabold text-blue-700 mt-2">Rp {{ number_format($car->harga_per_hari,0,',','.') }} <span class="text-xs font-medium text-slate-400">/ hari</span></p>
                                <div class="flex flex-wrap gap-3 mt-3"><button type="button" onclick="document.getElementById('edit-car-{{ $car->id }}').classList.toggle('hidden')" class="text-xs font-bold text-blue-700 hover:underline">Edit data</button><form action="{{ route('admin.cars.popular',$car) }}" method="POST">@csrf @method('PATCH')<button class="text-xs font-bold text-slate-600 hover:text-blue-700">{{ $car->is_popular ? 'Hapus dari populer' : 'Jadikan populer' }}</button></form><form action="{{ route('admin.cars.destroy',$car) }}" method="POST" onsubmit="return confirm('Hapus {{ addslashes($car->nama_mobil) }}?')">@csrf @method('DELETE')<button class="text-xs font-bold text-rose-600">Hapus</button></form></div>
                            </div>
                        </div>
                        <form id="edit-car-{{ $car->id }}" action="{{ route('admin.cars.update',$car) }}" method="POST" enctype="multipart/form-data" class="hidden mt-4 rounded-xl bg-slate-50 border border-slate-200 p-4 grid grid-cols-1 sm:grid-cols-2 gap-3">
                            @csrf @method('PUT')
                            <div><label class="text-[11px] font-bold text-slate-600">Nama mobil</label><input name="nama_mobil" value="{{ $car->nama_mobil }}" required class="w-full rounded-lg border-slate-200 text-sm"></div>
                            <div><label class="text-[11px] font-bold text-slate-600">Merek</label><input name="merek" value="{{ $car->merek }}" required class="w-full rounded-lg border-slate-200 text-sm"></div>
                            <div><label class="text-[11px] font-bold text-slate-600">Kategori</label><select name="kategori_id" class="w-full rounded-lg border-slate-200 text-sm">@foreach($kategori as $cat)<option value="{{ $cat->id }}" @selected($car->kategori_id == $cat->id)>{{ $cat->nama_kategori }}</option>@endforeach</select></div>
                            <div><label class="text-[11px] font-bold text-slate-600">Plat nomor</label><input name="plat_nomor" value="{{ $car->plat_nomor }}" required class="w-full rounded-lg border-slate-200 text-sm"></div>
                            <div><label class="text-[11px] font-bold text-slate-600">Tahun</label><input type="number" name="tahun" value="{{ $car->tahun }}" required class="w-full rounded-lg border-slate-200 text-sm"></div>
                            <div><label class="text-[11px] font-bold text-slate-600">Kapasitas</label><input type="number" name="kapasitas_penumpang" value="{{ $car->kapasitas_penumpang }}" required class="w-full rounded-lg border-slate-200 text-sm"></div>
                            <div><label class="text-[11px] font-bold text-slate-600">Transmisi</label><select name="transmisi" class="w-full rounded-lg border-slate-200 text-sm"><option @selected($car->transmisi==='Otomatis')>Otomatis</option><option @selected($car->transmisi==='Manual')>Manual</option></select></div>
                            <div><label class="text-[11px] font-bold text-slate-600">Bahan bakar</label><input name="bahan_bakar" value="{{ $car->bahan_bakar }}" class="w-full rounded-lg border-slate-200 text-sm"></div>
                            <div><label class="text-[11px] font-bold text-slate-600">Harga / hari</label><input type="number" name="harga_per_hari" value="{{ $car->harga_per_hari }}" required class="w-full rounded-lg border-slate-200 text-sm"></div>
                            <div><label class="text-[11px] font-bold text-slate-600">Status</label><select name="status" class="w-full rounded-lg border-slate-200 text-sm"><option @selected($car->status==='Tersedia')>Tersedia</option><option @selected($car->status==='Disewa')>Disewa</option><option @selected($car->status==='Perawatan')>Perawatan</option></select></div>
                            <div class="sm:col-span-2"><label class="text-[11px] font-bold text-slate-600">Ganti foto (opsional)</label><input type="file" name="foto_utama" accept="image/*" class="w-full text-xs"></div>
                            <div class="sm:col-span-2 flex justify-end"><button class="px-4 py-2 rounded-lg bg-slate-900 text-white text-xs font-bold">Simpan perubahan</button></div>
                        </form>
                    </article>
                @empty
                    <div class="p-12 text-center"><div class="mx-auto w-12 h-12 rounded-2xl bg-slate-100 grid place-items-center text-slate-400"><i data-lucide="car-front" class="w-6 h-6"></i></div><p class="font-bold text-slate-700 mt-3">Belum ada armada</p><p class="text-xs text-slate-400 mt-1">Tambahkan mobil pertama melalui formulir di sebelah kiri.</p></div>
                @endforelse
            </div>
        </section>
    </div>
</div>
@endsection
