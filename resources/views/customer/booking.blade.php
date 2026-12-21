@extends('layouts.app')
@section('title', 'Booking — RentDrive')

@section('content')
<!-- HEADER FORM PENYEWAAN (BIRU - PUTIH DINAMIS) -->
<section class="relative overflow-hidden bg-gradient-to-br from-white via-blue-50/60 to-white border-b border-blue-100 py-10 sm:py-12">
    <!-- Aksen Cahaya Halus -->
    <div class="pointer-events-none absolute -top-24 -right-24 w-72 h-72 rounded-full bg-blue-100/70 blur-3xl"></div>
    <div class="pointer-events-none absolute -bottom-24 -left-24 w-64 h-64 rounded-full bg-sky-100/60 blur-3xl"></div>

    <div class="relative max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col lg:flex-row lg:items-end justify-between gap-6">
        <div class="max-w-2xl">
            <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-blue-100/80 text-blue-700 text-[11px] font-extrabold uppercase tracking-wider mb-3">
                <i data-lucide="calendar-check" class="w-3.5 h-3.5"></i>
                Pemesanan Armada
            </span>

            <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold tracking-tight text-slate-900">
                Form <span class="text-blue-600">Penyewaan</span>
            </h1>

            <p class="text-sm sm:text-base text-slate-600 mt-2.5 leading-relaxed">
                Lengkapi jadwal, pilihan mobil, dan lokasi pengambilan Anda. Estimasi tarif akan langsung terhitung otomatis.
            </p>

            <!-- Chip Singkat Biar Lebih Hidup -->
            <div class="mt-4 flex flex-wrap items-center gap-2">
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white border border-blue-100 text-[11px] font-semibold text-slate-700 shadow-xs">
                    <i data-lucide="zap" class="w-3.5 h-3.5 text-blue-600"></i> Proses Cepat
                </span>
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white border border-blue-100 text-[11px] font-semibold text-slate-700 shadow-xs">
                    <i data-lucide="badge-check" class="w-3.5 h-3.5 text-blue-600"></i> Tarif Transparan
                </span>
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white border border-blue-100 text-[11px] font-semibold text-slate-700 shadow-xs">
                    <i data-lucide="clock" class="w-3.5 h-3.5 text-blue-600"></i> Layanan 24 Jam
                </span>
            </div>
        </div>

        <a href="{{ route('catalog') }}"
           class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-2xl bg-white hover:bg-blue-50 text-blue-700 border border-blue-200 text-xs sm:text-sm font-bold shadow-sm transition shrink-0 w-fit">
            <i data-lucide="arrow-left" class="w-4 h-4"></i>
            <span>Kembali ke Katalog</span>
        </a>
    </div>
</section>

<!-- FORM & RINGKASAN PEMESANAN -->
<section class="bg-blue-50/50 py-10 sm:py-14">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        @if($errors->any())
            <div class="mb-6 rounded-2xl bg-rose-50 border border-rose-200 px-4 py-3 text-xs sm:text-sm text-rose-700">
                <p class="font-bold mb-1">Periksa kembali isian form Anda:</p>
                <ul class="list-disc list-inside space-y-0.5">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-8 items-start">
            <!-- FORM UTAMA -->
            <form method="POST" action="{{ route('booking.store') }}"
                  class="lg:col-span-8 bg-white rounded-3xl border border-blue-100 shadow-sm p-5 sm:p-8 space-y-5">
                @csrf

                @php
                    $selectedCarId = old('car_id', request('car_id'));
                    $selectedPackage = old('package', request('package'));
                    $selectedDriver = old('driver', request('driver'));
                @endphp

                <!-- Pilih Mobil -->
                <div>
                    <label for="booking-car" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                        Pilih Mobil <span class="text-rose-500">*</span>
                    </label>
                    <select id="booking-car" name="car_id" required
                            class="w-full px-4 py-3 rounded-xl bg-slate-50/70 border border-blue-100 text-sm font-semibold text-slate-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="" data-price="0">-- Pilih Mobil --</option>
                        @foreach($cars as $car)
                            <option value="{{ $car->id }}"
                                    data-price="{{ $car->price }}"
                                    data-name="{{ $car->brand }} {{ $car->name }}"
                                    {{ (string)$selectedCarId === (string)$car->id ? 'selected' : '' }}>
                                {{ $car->brand }} {{ $car->name }} ({{ $car->category }}) — Rp {{ number_format($car->price, 0, ',', '.') }}/hari
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Layanan & Paket Sewa -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="booking-service" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                            Layanan <span class="text-rose-500">*</span>
                        </label>
                        <select id="booking-service" name="service_type"
                                class="w-full px-4 py-3 rounded-xl bg-slate-50/70 border border-blue-100 text-sm font-semibold text-slate-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="Lepas Kunci" {{ old('service_type') === 'Lepas Kunci' ? 'selected' : '' }}>Lepas Kunci</option>
                            <option value="Dengan Supir" {{ old('service_type', $selectedDriver ? 'Dengan Supir' : '') === 'Dengan Supir' ? 'selected' : '' }}>Dengan Supir</option>
                        </select>
                    </div>

                    <div>
                        <label for="booking-package" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                            Paket Sewa (Opsional)
                        </label>
                        <select id="booking-package" name="package"
                                class="w-full px-4 py-3 rounded-xl bg-slate-50/70 border border-blue-100 text-sm font-semibold text-slate-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="">Harian Standar</option>
                            @if(!empty($packages))
                                @foreach($packages as $pkg)
                                    <option value="{{ $pkg->name }}" {{ $selectedPackage === $pkg->name ? 'selected' : '' }}>
                                        {{ $pkg->name }} ({{ $pkg->duration }})
                                    </option>
                                @endforeach
                            @else
                                <option value="Paket City Drive" {{ $selectedPackage === 'Paket City Drive' ? 'selected' : '' }}>Paket City Drive (12 Jam)</option>
                                <option value="Paket Wisata Keluarga" {{ $selectedPackage === 'Paket Wisata Keluarga' ? 'selected' : '' }}>Paket Wisata Keluarga (24 Jam)</option>
                                <option value="Paket Bandara Juanda" {{ $selectedPackage === 'Paket Bandara Juanda' ? 'selected' : '' }}>Paket Bandara Juanda (1x Jalan)</option>
                            @endif
                        </select>
                    </div>
                </div>

                <!-- Tanggal Mulai & Tanggal Kembali -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="start_date" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                            Tanggal Mulai <span class="text-rose-500">*</span>
                        </label>
                        <input id="start_date" type="date" name="start_date" required
                               value="{{ old('start_date', date('Y-m-d')) }}"
                               class="w-full px-4 py-3 rounded-xl bg-slate-50/70 border border-blue-100 text-sm text-slate-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>

                    <div>
                        <label for="end_date" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                            Tanggal Kembali <span class="text-rose-500">*</span>
                        </label>
                        <input id="end_date" type="date" name="end_date" required
                               value="{{ old('end_date', date('Y-m-d', strtotime('+1 day'))) }}"
                               class="w-full px-4 py-3 rounded-xl bg-slate-50/70 border border-blue-100 text-sm text-slate-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                </div>

                <!-- Waktu Pengambilan & Supir -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="pickup_time" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                            Waktu Pengambilan
                        </label>
                        <input id="pickup_time" type="time" name="pickup_time"
                               value="{{ old('pickup_time', '08:00') }}"
                               class="w-full px-4 py-3 rounded-xl bg-slate-50/70 border border-blue-100 text-sm text-slate-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>

                    <div>
                        <label for="booking-driver" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                            Pilihan Supir (Opsional)
                        </label>
                        <select id="booking-driver" name="driver"
                                class="w-full px-4 py-3 rounded-xl bg-slate-50/70 border border-blue-100 text-sm font-semibold text-slate-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="">-- Otomatis / Tanpa Supir --</option>
                            @if(!empty($drivers))
                                @foreach($drivers as $d)
                                    <option value="{{ $d->name }}" {{ $selectedDriver === $d->name ? 'selected' : '' }}>
                                        {{ $d->name }} ({{ $d->status }})
                                    </option>
                                @endforeach
                            @else
                                <option value="Hendro Wijaya" {{ $selectedDriver === 'Hendro Wijaya' ? 'selected' : '' }}>Hendro Wijaya</option>
                                <option value="Rizky Pratama" {{ $selectedDriver === 'Rizky Pratama' ? 'selected' : '' }}>Rizky Pratama</option>
                                <option value="Slamet Riyadi" {{ $selectedDriver === 'Slamet Riyadi' ? 'selected' : '' }}>Slamet Riyadi</option>
                            @endif
                        </select>
                    </div>
                </div>

                <!-- Lokasi Pengambilan -->
                <div>
                    <label for="pickup_location" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                        Lokasi Pengambilan <span class="text-rose-500">*</span>
                    </label>
                    <input id="pickup_location" type="text" name="pickup_location" required
                           value="{{ old('pickup_location') }}"
                           placeholder="Masukkan alamat pengambilan mobil (contoh: Jl. Soekarno Hatta, Malang)"
                           class="w-full px-4 py-3 rounded-xl bg-slate-50/70 border border-blue-100 text-sm text-slate-900 placeholder-slate-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <!-- Catatan Tambahan -->
                <div>
                    <label for="notes" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                        Catatan Tambahan (Opsional)
                    </label>
                    <textarea id="notes" name="notes" rows="2"
                              placeholder="Contoh: Jemput di stasiun/bandara, butuh kursi anak, dll."
                              class="w-full px-4 py-2.5 rounded-xl bg-slate-50/70 border border-blue-100 text-sm text-slate-900 placeholder-slate-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500">{{ old('notes') }}</textarea>
                </div>

                <button type="submit"
                        class="w-full py-3.5 px-6 rounded-2xl bg-blue-600 hover:bg-blue-700 text-white text-sm font-extrabold shadow-lg shadow-blue-600/20 transition">
                    Konfirmasi & Kirim Booking
                </button>
            </form>

            <!-- PANEL RINGKASAN SEWA -->
            <aside class="lg:col-span-4 bg-white rounded-3xl border border-blue-100 shadow-sm p-6 space-y-4">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold uppercase tracking-wider text-blue-600">Ringkasan Sewa</span>
                    <span class="px-2.5 py-0.5 rounded-full bg-blue-50 text-blue-700 text-[11px] font-bold">RentDrive</span>
                </div>

                <div class="space-y-2.5 text-xs border-y border-slate-100 py-4">
                    <div class="flex justify-between gap-2">
                        <span class="text-slate-400">Armada</span>
                        <strong id="summary-car" class="text-slate-900 text-right">Belum dipilih</strong>
                    </div>
                    <div class="flex justify-between gap-2">
                        <span class="text-slate-400">Layanan</span>
                        <strong id="summary-service" class="text-slate-900 text-right">Lepas Kunci</strong>
                    </div>
                    <div class="flex justify-between gap-2">
                        <span class="text-slate-400">Paket</span>
                        <strong id="summary-package" class="text-slate-900 text-right">Harian Standar</strong>
                    </div>
                    <div class="flex justify-between gap-2">
                        <span class="text-slate-400">Durasi</span>
                        <strong id="summary-days" class="text-blue-700 text-right">1 Hari</strong>
                    </div>
                </div>

                <div>
                    <p class="text-[11px] text-slate-400">Perkiraan Tarif Dasar</p>
                    <p id="summary-total" class="text-2xl font-extrabold text-blue-600 mt-0.5">Rp 0</p>
                    <p class="text-[11px] text-slate-500 mt-1">
                        Tarif akhir menyesuaikan paket, rute, atau tambahan supir jika dipilih.
                    </p>
                </div>
            </aside>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
    const carSelect = document.getElementById('booking-car');
    const serviceSelect = document.getElementById('booking-service');
    const packageSelect = document.getElementById('booking-package');
    const startInput = document.getElementById('start_date');
    const endInput = document.getElementById('end_date');

    const summaryCar = document.getElementById('summary-car');
    const summaryService = document.getElementById('summary-service');
    const summaryPackage = document.getElementById('summary-package');
    const summaryDays = document.getElementById('summary-days');
    const summaryTotal = document.getElementById('summary-total');

    function updateBookingSummary() {
        const opt = carSelect.options[carSelect.selectedIndex];
        const basePrice = parseFloat(opt?.dataset.price || '0');
        const carName = opt?.dataset.name || 'Belum dipilih';

        summaryCar.textContent = carSelect.value ? carName : 'Belum dipilih';
        summaryService.textContent = serviceSelect.value || 'Lepas Kunci';
        summaryPackage.textContent = packageSelect.value || 'Harian Standar';

        let days = 1;
        if (startInput.value && endInput.value) {
            const s = new Date(startInput.value + 'T00:00:00');
            const e = new Date(endInput.value + 'T00:00:00');
            const diff = Math.round((e - s) / (1000 * 60 * 60 * 24));
            if (!Number.isNaN(diff) && diff >= 1) {
                days = diff;
            }
        }

        summaryDays.textContent = `${days} Hari`;
        const total = basePrice * days;
        summaryTotal.textContent = 'Rp ' + Math.round(total).toLocaleString('id-ID');
    }

    [carSelect, serviceSelect, packageSelect, startInput, endInput].forEach(el => {
        el?.addEventListener('change', updateBookingSummary);
    });

    updateBookingSummary();
</script>
@endpush