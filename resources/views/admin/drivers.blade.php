@extends('layouts.admin')
@section('title', 'Data Sopir — RentDrive Admin')
@section('page_title', 'Manajemen Sopir')

@push('styles')
<style>
    .sopir-banner {
        background: linear-gradient(120deg, #e0f2fe 0%, #f0f9ff 52%, #e0f7fa 100%);
    }

    .sopir-accent {
        background: linear-gradient(90deg, #0284c7 0%, #0ea5e9 55%, #14b8a6 100%);
    }

    .sopir-card {
        transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease;
    }

    .sopir-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 12px 24px -12px rgba(2, 132, 199, 0.18);
        border-color: #7dd3fc;
    }
</style>
@endpush

@section('content')
<div class="max-w-7xl mx-auto space-y-6">
    <!-- HEADER HALAMAN -->
    <div class="sopir-banner rounded-3xl border border-sky-200 shadow-2xs overflow-hidden">
        <div class="h-1.5 w-full sopir-accent"></div>
        <div class="px-6 py-5 sm:px-7 flex flex-col md:flex-row md:items-end justify-between gap-4">
            <div>
                <p class="text-[11px] font-extrabold uppercase tracking-[.18em] text-sky-700">Tim operasional</p>
                <h2 class="text-2xl font-black text-slate-900 mt-1">Kelola data sopir</h2>
                <p class="text-xs sm:text-sm text-slate-600 mt-1">Daftar ini dipakai langsung pada pilihan layanan Dengan Sopir saat customer booking.</p>
            </div>
            <div class="flex flex-wrap gap-2 text-xs font-semibold shrink-0">
                <span class="rounded-xl bg-white border border-sky-200 px-3.5 py-2 text-slate-700 shadow-2xs">
                    Total <b class="text-slate-900">{{ $sopir->count() }}</b> sopir
                </span>
                <span class="rounded-xl bg-white border border-teal-200 px-3.5 py-2 text-teal-700 shadow-2xs">
                    Tersedia <b>{{ $sopir->where('status', 'Tersedia')->count() }}</b>
                </span>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 xl:grid-cols-12 gap-6 items-start">
        <!-- FORM TAMBAH SOPIR -->
        <section class="xl:col-span-4 bg-white rounded-2xl border border-sky-100 shadow-2xs overflow-hidden">
            <div class="px-5 py-4 bg-gradient-to-r from-sky-600 via-blue-600 to-teal-600 text-white">
                <h3 class="font-extrabold text-sm sm:text-base">Tambah sopir</h3>
                <p class="text-xs text-sky-100 mt-0.5">Data kontak, SIM, dan tarif harian.</p>
            </div>

            <form method="POST" action="{{ route('admin.drivers.store') }}" enctype="multipart/form-data" class="p-5 space-y-3.5">
                @csrf

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Nama lengkap</label>
                    <input name="nama_sopir" value="{{ old('nama_sopir') }}" required placeholder="Contoh: Budi Santoso"
                           class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2 text-sm text-slate-800 placeholder:text-slate-400 focus:border-sky-500 focus:ring-2 focus:ring-sky-500/20 outline-none transition">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Nomor telepon</label>
                        <input name="phone" value="{{ old('phone') }}" required placeholder="081234567890"
                               class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2 text-sm text-slate-800 placeholder:text-slate-400 focus:border-sky-500 focus:ring-2 focus:ring-sky-500/20 outline-none transition">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Nomor SIM</label>
                        <input name="no_sim" value="{{ old('no_sim') }}" required placeholder="SIM A / B1"
                               class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2 text-sm text-slate-800 placeholder:text-slate-400 focus:border-sky-500 focus:ring-2 focus:ring-sky-500/20 outline-none transition">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Tarif per hari (Rp)</label>
                        <input type="number" name="tarif_per_hari" min="0" value="{{ old('tarif_per_hari', 150000) }}" required
                               class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2 text-sm text-slate-800 focus:border-sky-500 focus:ring-2 focus:ring-sky-500/20 outline-none transition">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Status</label>
                        <select name="status"
                                class="w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm text-slate-800 focus:border-sky-500 focus:ring-2 focus:ring-sky-500/20 outline-none transition">
                            <option>Tersedia</option>
                            <option>Bertugas</option>
                            <option>Nonaktif</option>
                        </select>
                    </div>
                </div>

                <details class="rounded-xl border border-sky-100 bg-sky-50/40 px-3.5 py-2.5">
                    <summary class="cursor-pointer text-xs font-bold text-sky-800 select-none">
                        Alamat &amp; foto profil (opsional)
                    </summary>
                    <div class="mt-3 space-y-3 pt-2 border-t border-sky-100">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Alamat</label>
                            <textarea name="alamat" rows="2" placeholder="Alamat domisili sopir"
                                      class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2 text-sm text-slate-800 placeholder:text-slate-400 focus:border-sky-500 focus:ring-2 focus:ring-sky-500/20 outline-none transition">{{ old('alamat') }}</textarea>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Foto (opsional)</label>
                            <input type="file" name="foto" accept="image/*"
                                   class="w-full text-xs text-slate-600 file:mr-2.5 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-sky-100 file:text-sky-800 hover:file:bg-sky-200">
                        </div>
                    </div>
                </details>

                <button class="w-full rounded-xl bg-gradient-to-r from-sky-600 via-blue-600 to-teal-600 hover:opacity-95 text-white font-bold text-sm py-3 shadow-sm shadow-sky-600/20 transition">
                    Simpan sopir
                </button>
            </form>
        </section>

        <!-- DAFTAR SOPIR -->
        <section class="xl:col-span-8 bg-white rounded-2xl border border-sky-100 shadow-2xs overflow-hidden">
            <div class="px-5 py-4 bg-gradient-to-r from-sky-50 via-white to-teal-50/60 border-b border-sky-100 flex items-center justify-between gap-3">
                <div>
                    <h3 class="font-extrabold text-slate-900">Daftar sopir</h3>
                    <p class="text-xs text-slate-500 mt-0.5">Sopir yang sedang bertugas atau nonaktif tidak muncul di pilihan booking.</p>
                </div>
                <span class="px-3 py-1 rounded-full bg-white border border-sky-200 text-xs font-bold text-sky-700 shrink-0">
                    {{ $sopir->count() }} data
                </span>
            </div>

            <div class="p-4 sm:p-5 space-y-4">
                @forelse($sopir as $driver)
                    <article class="sopir-card rounded-2xl border border-slate-200/90 bg-white p-4 sm:p-5">
                        <div class="flex flex-col sm:flex-row gap-4 sm:gap-5 items-start">
                            <img src="{{ $driver->foto ? asset('storage/'.$driver->foto) : asset('images/cars/driver-placeholder.svg') }}"
                                 alt="{{ $driver->nama_sopir }}"
                                 class="w-20 h-20 rounded-xl object-cover bg-slate-100 border border-slate-200/70 shrink-0">

                            <div class="flex-1 min-w-0 w-full">
                                <div class="flex flex-wrap items-center gap-2">
                                    <h4 class="font-extrabold text-base text-slate-900">{{ $driver->nama_sopir }}</h4>
                                    <span class="text-[11px] px-2.5 py-0.5 rounded-full font-bold {{ $driver->status === 'Tersedia' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-slate-100 text-slate-700 border border-slate-200' }}">
                                        {{ $driver->status }}
                                    </span>
                                </div>

                                <p class="text-xs text-slate-500 mt-1">
                                    {{ $driver->phone }} &middot; SIM <span class="font-semibold text-slate-700">{{ $driver->no_sim }}</span>
                                </p>

                                <div class="mt-3 flex flex-wrap items-center justify-between gap-3 pt-2.5 border-t border-slate-100">
                                    <div>
                                        <p class="text-base font-black bg-gradient-to-r from-sky-700 to-teal-600 bg-clip-text text-transparent">
                                            Rp {{ number_format($driver->tarif_per_hari,0,',','.') }}
                                            <span class="text-xs font-medium text-slate-400">/ hari</span>
                                        </p>
                                        <p class="text-[11px] text-slate-400 mt-0.5">{{ $driver->penyewaan_count }} transaksi terhubung</p>
                                    </div>

                                    <div class="flex flex-wrap items-center gap-2">
                                        <button type="button"
                                                onclick="document.getElementById('edit-driver-{{ $driver->id }}').classList.toggle('hidden')"
                                                class="px-3 py-1.5 rounded-lg bg-sky-50 hover:bg-sky-100 text-sky-700 border border-sky-200 text-xs font-bold transition">
                                            Edit data
                                        </button>

                                        <form method="POST" action="{{ route('admin.drivers.destroy',$driver) }}" onsubmit="return confirm('Hapus data sopir ini?')">
                                            @csrf @method('DELETE')
                                            <button class="px-3 py-1.5 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-600 border border-rose-200 text-xs font-bold transition">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <form id="edit-driver-{{ $driver->id }}" method="POST" action="{{ route('admin.drivers.update',$driver) }}" enctype="multipart/form-data"
                              class="hidden mt-4 p-4 rounded-xl bg-sky-50/50 border border-sky-200/80 grid grid-cols-1 sm:grid-cols-2 gap-3">
                            @csrf @method('PUT')
                            <div>
                                <label class="block text-[11px] font-bold text-slate-700 mb-1">Nama lengkap</label>
                                <input name="nama_sopir" value="{{ $driver->nama_sopir }}" required class="w-full rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-sm" placeholder="Nama">
                            </div>
                            <div>
                                <label class="block text-[11px] font-bold text-slate-700 mb-1">Nomor telepon</label>
                                <input name="phone" value="{{ $driver->phone }}" required class="w-full rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-sm" placeholder="Telepon">
                            </div>
                            <div>
                                <label class="block text-[11px] font-bold text-slate-700 mb-1">Nomor SIM</label>
                                <input name="no_sim" value="{{ $driver->no_sim }}" required class="w-full rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-sm" placeholder="Nomor SIM">
                            </div>
                            <div>
                                <label class="block text-[11px] font-bold text-slate-700 mb-1">Tarif per hari</label>
                                <input type="number" name="tarif_per_hari" value="{{ $driver->tarif_per_hari }}" required class="w-full rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-sm" placeholder="Tarif per hari">
                            </div>
                            <div class="sm:col-span-2">
                                <label class="block text-[11px] font-bold text-slate-700 mb-1">Alamat</label>
                                <textarea name="alamat" rows="2" class="w-full rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-sm" placeholder="Alamat">{{ $driver->alamat }}</textarea>
                            </div>
                            <div>
                                <label class="block text-[11px] font-bold text-slate-700 mb-1">Status</label>
                                <select name="status" class="w-full rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-sm">
                                    <option @selected($driver->status==='Tersedia')>Tersedia</option>
                                    <option @selected($driver->status==='Bertugas')>Bertugas</option>
                                    <option @selected($driver->status==='Nonaktif')>Nonaktif</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-[11px] font-bold text-slate-700 mb-1">Ganti foto (opsional)</label>
                                <input type="file" name="foto" accept="image/*" class="w-full text-xs text-slate-600">
                            </div>
                            <div class="sm:col-span-2 flex justify-end">
                                <button class="px-4 py-2 rounded-lg bg-gradient-to-r from-sky-600 to-teal-600 text-white text-xs font-bold shadow-2xs">
                                    Simpan perubahan
                                </button>
                            </div>
                        </form>
                    </article>
                @empty
                    <div class="p-10 text-center text-sm text-slate-400">Belum ada data sopir. Tambahkan melalui form di sebelah kiri.</div>
                @endforelse
            </div>
        </section>
    </div>
</div>
@endsection