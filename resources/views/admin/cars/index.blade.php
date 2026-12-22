@extends('layouts.admin')
@section('title', 'Manajemen Armada — RentDrive')
@section('page_title', 'Manajemen Armada')

@push('styles')
<style>
    .armada-banner {
        background: linear-gradient(120deg, #e0f2fe 0%, #f0f9ff 52%, #e0f7fa 100%);
    }

    .armada-accent {
        background: linear-gradient(90deg, #0284c7 0%, #0ea5e9 55%, #14b8a6 100%);
    }

    .armada-card {
        transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease;
    }

    .armada-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 12px 24px -12px rgba(2, 132, 199, 0.18);
        border-color: #7dd3fc;
    }
</style>
@endpush

@section('content')
<div class="max-w-7xl mx-auto space-y-6">
    <!-- HEADER HALAMAN -->
    <div class="armada-banner rounded-3xl border border-sky-200 shadow-2xs overflow-hidden">
        <div class="h-1.5 w-full armada-accent"></div>
        <div class="px-6 py-5 sm:px-7 flex flex-col md:flex-row md:items-end justify-between gap-4">
            <div>
                <p class="text-[11px] font-extrabold uppercase tracking-[.18em] text-sky-700">Inventaris kendaraan</p>
                <h2 class="text-2xl font-black text-slate-900 mt-1">Kelola armada RentDrive</h2>
                <p class="text-xs sm:text-sm text-slate-600 mt-1">Data di sini otomatis dipakai katalog, beranda, dan form booking.</p>
            </div>
            <div class="flex flex-wrap gap-2 text-xs font-semibold shrink-0">
                <span class="rounded-xl bg-white border border-sky-200 px-3.5 py-2 text-slate-700 shadow-2xs">
                    Total <b class="text-slate-900">{{ $mobil->count() }}</b> unit
                </span>
                <span class="rounded-xl bg-white border border-teal-200 px-3.5 py-2 text-teal-700 shadow-2xs">
                    Tersedia <b>{{ $mobil->where('status','Tersedia')->count() }}</b>
                </span>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 xl:grid-cols-12 gap-6 items-start">
        <!-- FORM TAMBAH ARMADA (RINGKAS) -->
        <section class="xl:col-span-4 bg-white rounded-2xl border border-sky-100 shadow-2xs overflow-hidden">
            <div class="px-5 py-4 bg-gradient-to-r from-sky-600 via-blue-600 to-teal-600 text-white">
                <h3 class="font-extrabold text-sm sm:text-base">Tambah armada baru</h3>
                <p class="text-xs text-sky-100 mt-0.5">Isi data inti, lalu buka detail tambahan jika perlu.</p>
            </div>

            <form action="{{ route('admin.cars.store') }}" method="POST" enctype="multipart/form-data" class="p-5 space-y-3">
                @csrf

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Nama mobil</label>
                        <input name="nama_mobil" value="{{ old('nama_mobil') }}" required placeholder="Avanza Veloz"
                               class="w-full rounded-xl border border-slate-200 bg-slate-50/60 px-3 py-2 text-sm text-slate-800 placeholder:text-slate-400 focus:bg-white focus:border-sky-500 focus:ring-2 focus:ring-sky-500/20 outline-none transition">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Merek</label>
                        <input name="merek" value="{{ old('merek') }}" required placeholder="Toyota"
                               class="w-full rounded-xl border border-slate-200 bg-slate-50/60 px-3 py-2 text-sm text-slate-800 placeholder:text-slate-400 focus:bg-white focus:border-sky-500 focus:ring-2 focus:ring-sky-500/20 outline-none transition">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Kategori</label>
                        <select name="kategori_id"
                                class="w-full rounded-xl border border-slate-200 bg-slate-50/60 px-3 py-2 text-sm text-slate-800 focus:bg-white focus:border-sky-500 focus:ring-2 focus:ring-sky-500/20 outline-none transition">
                            <option value="">Pilih kategori</option>
                            @foreach($kategori as $cat)
                                <option value="{{ $cat->id }}">{{ $cat->nama_kategori }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Plat nomor</label>
                        <input name="plat_nomor" value="{{ old('plat_nomor') }}" required placeholder="N 1234 AB"
                               class="w-full rounded-xl border border-slate-200 bg-slate-50/60 px-3 py-2 text-sm text-slate-800 placeholder:text-slate-400 focus:bg-white focus:border-sky-500 focus:ring-2 focus:ring-sky-500/20 outline-none transition">
                    </div>
                </div>

                <div class="grid grid-cols-3 gap-2.5">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Tahun</label>
                        <input type="number" name="tahun" value="{{ old('tahun', date('Y')) }}" min="2000" max="2030" required
                               class="w-full rounded-xl border border-slate-200 bg-slate-50/60 px-2.5 py-2 text-sm text-slate-800 focus:bg-white focus:border-sky-500 focus:ring-2 focus:ring-sky-500/20 outline-none transition">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Kursi</label>
                        <input type="number" name="kapasitas_penumpang" value="5" min="1" max="20" required
                               class="w-full rounded-xl border border-slate-200 bg-slate-50/60 px-2.5 py-2 text-sm text-slate-800 focus:bg-white focus:border-sky-500 focus:ring-2 focus:ring-sky-500/20 outline-none transition">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Warna</label>
                        <input name="warna" placeholder="Hitam"
                               class="w-full rounded-xl border border-slate-200 bg-slate-50/60 px-2.5 py-2 text-sm text-slate-800 placeholder:text-slate-400 focus:bg-white focus:border-sky-500 focus:ring-2 focus:ring-sky-500/20 outline-none transition">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Transmisi</label>
                        <select name="transmisi"
                                class="w-full rounded-xl border border-slate-200 bg-slate-50/60 px-3 py-2 text-sm text-slate-800 focus:bg-white focus:border-sky-500 focus:ring-2 focus:ring-sky-500/20 outline-none transition">
                            <option>Otomatis</option>
                            <option>Manual</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Bahan bakar</label>
                        <select name="bahan_bakar"
                                class="w-full rounded-xl border border-slate-200 bg-slate-50/60 px-3 py-2 text-sm text-slate-800 focus:bg-white focus:border-sky-500 focus:ring-2 focus:ring-sky-500/20 outline-none transition">
                            <option>Bensin</option>
                            <option>Diesel</option>
                            <option>Hybrid</option>
                            <option>Listrik</option>
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Harga / hari (Rp)</label>
                        <input type="number" name="harga_per_hari" value="{{ old('harga_per_hari') }}" min="0" required placeholder="350000"
                               class="w-full rounded-xl border border-slate-200 bg-slate-50/60 px-3 py-2 text-sm text-slate-800 placeholder:text-slate-400 focus:bg-white focus:border-sky-500 focus:ring-2 focus:ring-sky-500/20 outline-none transition">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Status armada</label>
                        <select name="status"
                                class="w-full rounded-xl border border-slate-200 bg-slate-50/60 px-3 py-2 text-sm text-slate-800 focus:bg-white focus:border-sky-500 focus:ring-2 focus:ring-sky-500/20 outline-none transition">
                            <option>Tersedia</option>
                            <option>Perawatan</option>
                            <option>Disewa</option>
                        </select>
                    </div>
                </div>

                <details class="rounded-xl border border-sky-100 bg-sky-50/40 px-3.5 py-2.5">
                    <summary class="cursor-pointer text-xs font-bold text-sky-800 select-none">
                        Detail tambahan, foto &amp; status populer
                    </summary>
                    <div class="mt-3 space-y-3 pt-2 border-t border-sky-100">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Fasilitas (pisahkan koma)</label>
                            <input name="fasilitas" placeholder="AC, Bluetooth, Airbag"
                                   class="w-full rounded-xl border border-slate-200 bg-white px-3 py-1.5 text-sm text-slate-800 placeholder:text-slate-400">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Deskripsi</label>
                            <textarea name="deskripsi" rows="2" placeholder="Keterangan singkat kendaraan"
                                      class="w-full rounded-xl border border-slate-200 bg-white px-3 py-1.5 text-sm text-slate-800 placeholder:text-slate-400"></textarea>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Foto kendaraan</label>
                            <input type="file" name="foto_utama" accept="image/jpeg,image/png,image/webp"
                                   class="w-full text-xs text-slate-600 file:mr-2.5 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-sky-100 file:text-sky-800 hover:file:bg-sky-200">
                            <p class="text-[11px] text-slate-500 mt-1">Maksimal 2 MB. Disimpan ke storage/app/public/mobil.</p>
                        </div>
                        <label class="flex items-center gap-2 text-xs font-semibold text-slate-700">
                            <input type="checkbox" name="is_popular" value="1" class="rounded border-slate-300 text-sky-600 focus:ring-sky-500">
                            <span>Tampilkan sebagai armada populer</span>
                        </label>
                    </div>
                </details>

                <button class="w-full rounded-xl bg-gradient-to-r from-sky-600 via-blue-600 to-teal-600 hover:opacity-95 text-white font-bold text-sm py-3 shadow-sm shadow-sky-600/20 transition">
                    Simpan armada
                </button>
            </form>
        </section>

        <!-- DAFTAR KENDARAAN -->
        <section class="xl:col-span-8 bg-white rounded-2xl border border-sky-100 shadow-2xs overflow-hidden">
            <div class="px-5 py-4 bg-gradient-to-r from-sky-50 via-white to-teal-50/60 border-b border-sky-100 flex items-center justify-between gap-3">
                <div>
                    <h3 class="font-extrabold text-slate-900">Daftar kendaraan</h3>
                    <p class="text-xs text-slate-500 mt-0.5">Edit detail, foto, tarif, atau status setiap unit.</p>
                </div>
                <span class="px-3 py-1 rounded-full bg-white border border-sky-200 text-xs font-bold text-sky-700 shrink-0">
                    {{ $mobil->count() }} data
                </span>
            </div>

            <div class="p-4 sm:p-5 space-y-4">
                @forelse($mobil as $car)
                    <article class="armada-card rounded-2xl border border-slate-200/90 bg-white p-4 sm:p-5">
                        <div class="flex flex-col sm:flex-row gap-4 sm:gap-5 items-start">
                            <img src="{{ $car->foto_utama ? asset('storage/'.$car->foto_utama) : asset('images/cars/car-placeholder.svg') }}"
                                 alt="{{ $car->nama_mobil }}"
                                 class="w-full sm:w-40 h-28 object-cover rounded-xl bg-slate-100 border border-slate-200/70 shrink-0">

                            <div class="flex-1 min-w-0 w-full">
                                <div class="flex flex-wrap items-center gap-2">
                                    <h4 class="font-extrabold text-base text-slate-900">{{ $car->merek }} {{ $car->nama_mobil }}</h4>
                                    <span class="text-[11px] px-2.5 py-0.5 rounded-full font-bold {{ $car->status === 'Tersedia' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : ($car->status === 'Disewa' ? 'bg-amber-50 text-amber-700 border border-amber-200' : 'bg-slate-100 text-slate-700 border border-slate-200') }}">
                                        {{ $car->status }}
                                    </span>
                                    @if($car->is_popular)
                                        <span class="text-[11px] px-2.5 py-0.5 rounded-full bg-sky-50 text-sky-700 border border-sky-200 font-bold">
                                            Populer
                                        </span>
                                    @endif
                                </div>

                                <p class="text-xs text-slate-500 mt-1.5 leading-relaxed break-words">
                                    {{ optional($car->kategori)->nama_kategori ?? 'Tanpa kategori' }} &middot; {{ $car->tahun }} &middot; {{ $car->kapasitas_penumpang }} kursi &middot; {{ $car->transmisi }} &middot; <span class="font-semibold text-slate-700">{{ $car->plat_nomor }}</span>
                                </p>

                                <div class="mt-3 flex flex-wrap items-center justify-between gap-3 pt-2.5 border-t border-slate-100">
                                    <p class="text-base font-black bg-gradient-to-r from-sky-700 to-teal-600 bg-clip-text text-transparent whitespace-nowrap">
                                        Rp {{ number_format($car->harga_per_hari,0,',','.') }}
                                        <span class="text-xs font-medium text-slate-400">/ hari</span>
                                    </p>

                                    <div class="flex flex-wrap items-center gap-2">
                                        <button type="button"
                                                onclick="document.getElementById('edit-car-{{ $car->id }}').classList.toggle('hidden')"
                                                class="px-3 py-1.5 rounded-lg bg-sky-50 hover:bg-sky-100 text-sky-700 border border-sky-200 text-xs font-bold transition">
                                            Edit data
                                        </button>

                                        <form action="{{ route('admin.cars.popular',$car) }}" method="POST">
                                            @csrf @method('PATCH')
                                            <button class="px-3 py-1.5 rounded-lg bg-slate-50 hover:bg-teal-50 text-slate-700 hover:text-teal-700 border border-slate-200 hover:border-teal-200 text-xs font-bold transition">
                                                {{ $car->is_popular ? 'Hapus dari populer' : 'Jadikan populer' }}
                                            </button>
                                        </form>

                                        <form action="{{ route('admin.cars.destroy',$car) }}" method="POST" onsubmit="return confirm('Hapus {{ addslashes($car->nama_mobil) }}?')">
                                            @csrf @method('DELETE')
                                            <button class="px-3 py-1.5 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-600 border border-rose-200 text-xs font-bold transition">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <form id="edit-car-{{ $car->id }}" action="{{ route('admin.cars.update',$car) }}" method="POST" enctype="multipart/form-data"
                              class="hidden mt-4 rounded-xl bg-sky-50/50 border border-sky-200/80 p-4 grid grid-cols-1 sm:grid-cols-2 gap-3">
                            @csrf @method('PUT')
                            <div>
                                <label class="block text-[11px] font-bold text-slate-700 mb-1">Nama mobil</label>
                                <input name="nama_mobil" value="{{ $car->nama_mobil }}" required class="w-full rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-sm">
                            </div>
                            <div>
                                <label class="block text-[11px] font-bold text-slate-700 mb-1">Merek</label>
                                <input name="merek" value="{{ $car->merek }}" required class="w-full rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-sm">
                            </div>
                            <div>
                                <label class="block text-[11px] font-bold text-slate-700 mb-1">Kategori</label>
                                <select name="kategori_id" class="w-full rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-sm">
                                    @foreach($kategori as $cat)
                                        <option value="{{ $cat->id }}" @selected($car->kategori_id == $cat->id)>{{ $cat->nama_kategori }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label class="block text-[11px] font-bold text-slate-700 mb-1">Plat nomor</label>
                                <input name="plat_nomor" value="{{ $car->plat_nomor }}" required class="w-full rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-sm">
                            </div>
                            <div>
                                <label class="block text-[11px] font-bold text-slate-700 mb-1">Tahun</label>
                                <input type="number" name="tahun" value="{{ $car->tahun }}" required class="w-full rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-sm">
                            </div>
                            <div>
                                <label class="block text-[11px] font-bold text-slate-700 mb-1">Kapasitas</label>
                                <input type="number" name="kapasitas_penumpang" value="{{ $car->kapasitas_penumpang }}" required class="w-full rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-sm">
                            </div>
                            <div>
                                <label class="block text-[11px] font-bold text-slate-700 mb-1">Transmisi</label>
                                <select name="transmisi" class="w-full rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-sm">
                                    <option @selected($car->transmisi==='Otomatis')>Otomatis</option>
                                    <option @selected($car->transmisi==='Manual')>Manual</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-[11px] font-bold text-slate-700 mb-1">Bahan bakar</label>
                                <input name="bahan_bakar" value="{{ $car->bahan_bakar }}" class="w-full rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-sm">
                            </div>
                            <div>
                                <label class="block text-[11px] font-bold text-slate-700 mb-1">Harga / hari</label>
                                <input type="number" name="harga_per_hari" value="{{ $car->harga_per_hari }}" required class="w-full rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-sm">
                            </div>
                            <div>
                                <label class="block text-[11px] font-bold text-slate-700 mb-1">Status</label>
                                <select name="status" class="w-full rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-sm">
                                    <option @selected($car->status==='Tersedia')>Tersedia</option>
                                    <option @selected($car->status==='Disewa')>Disewa</option>
                                    <option @selected($car->status==='Perawatan')>Perawatan</option>
                                </select>
                            </div>
                            <div class="sm:col-span-2">
                                <label class="block text-[11px] font-bold text-slate-700 mb-1">Ganti foto (opsional)</label>
                                <input type="file" name="foto_utama" accept="image/*" class="w-full text-xs text-slate-600">
                            </div>
                            <div class="sm:col-span-2 flex justify-end">
                                <button class="px-4 py-2 rounded-lg bg-gradient-to-r from-sky-600 to-teal-600 text-white text-xs font-bold shadow-2xs">
                                    Simpan perubahan
                                </button>
                            </div>
                        </form>
                    </article>
                @empty
                    <div class="p-12 text-center">
                        <div class="mx-auto w-12 h-12 rounded-2xl bg-sky-50 border border-sky-100 grid place-items-center text-sky-600">
                            <i data-lucide="car-front" class="w-6 h-6"></i>
                        </div>
                        <p class="font-bold text-slate-700 mt-3">Belum ada armada</p>
                        <p class="text-xs text-slate-400 mt-1">Tambahkan mobil pertama melalui formulir di sebelah kiri.</p>
                    </div>
                @endforelse
            </div>
        </section>
    </div>
</div>
@endsection