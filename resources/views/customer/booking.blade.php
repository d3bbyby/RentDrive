@extends('layouts.app')
@section('title', 'Booking — RentDrive')

@section('content')
<!-- HEADER FORM PENYEWAAN (BIRU - PUTIH DINAMIS) -->
<section class="page-hero py-10 sm:py-14">
    <!-- Aksen Cahaya Halus -->

    <div class="relative max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col lg:flex-row lg:items-end justify-between gap-6">
        <div class="max-w-2xl">
            <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 text-accent-200 text-[11px] font-extrabold uppercase tracking-wider mb-3">
                <i data-lucide="calendar-check" class="w-3.5 h-3.5"></i>
                Pemesanan Armada
            </span>

            <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold tracking-tight text-white">
                Form <span class="text-accent-300">Penyewaan</span>
            </h1>

            <p class="text-sm sm:text-base text-ink-200 mt-2.5 leading-relaxed">
                Lengkapi jadwal, pilihan mobil, dan lokasi pengambilan Anda. Estimasi tarif akan langsung terhitung otomatis.
            </p>

            <!-- Chip Singkat Biar Lebih Hidup -->
            <div class="mt-4 flex flex-wrap items-center gap-2">
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white/10 border border-white/15 text-[11px] font-semibold text-ink-100 shadow-xs">
                    <i data-lucide="zap" class="w-3.5 h-3.5 text-accent-300"></i> Proses Cepat
                </span>
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white/10 border border-white/15 text-[11px] font-semibold text-ink-100 shadow-xs">
                    <i data-lucide="badge-check" class="w-3.5 h-3.5 text-accent-300"></i> Tarif Transparan
                </span>
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white/10 border border-white/15 text-[11px] font-semibold text-ink-100 shadow-xs">
                    <i data-lucide="clock" class="w-3.5 h-3.5 text-accent-300"></i> Layanan 24 Jam
                </span>
            </div>
        </div>

        <a href="{{ route('catalog') }}"
           class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-2xl bg-white/10 hover:bg-white/20 text-white border border-white/30 text-xs sm:text-sm font-bold shadow-sm transition shrink-0 w-fit">
            <i data-lucide="arrow-left" class="w-4 h-4"></i>
            <span>Kembali ke Katalog</span>
        </a>
    </div>
</section>

<!-- FORM & RINGKASAN PEMESANAN -->
<section class="bg-accent-50/50 py-10 sm:py-14">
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
                  class="lg:col-span-8 bg-white rounded-3xl border border-accent-100 shadow-sm p-5 sm:p-8 space-y-5">
                @csrf

                @php
                    $selectedCarId = old('car_id', request('car_id'));
                    $selectedPackage = old('package', request('package'));
                    $selectedDriver = old('driver', request('driver'));
                @endphp

                <!-- Pilih Mobil -->
                <div>
                    <label for="booking-car" class="block text-xs font-bold uppercase tracking-wider text-ink-700 mb-1.5">
                        Pilih Mobil <span class="text-rose-500">*</span>
                    </label>
                    <select id="booking-car" name="car_id" required
                            class="w-full px-4 py-3 rounded-xl bg-ink-50/70 border border-accent-100 text-sm font-semibold text-ink-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-accent-500">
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
                        <label for="booking-service" class="block text-xs font-bold uppercase tracking-wider text-ink-700 mb-1.5">
                            Layanan <span class="text-rose-500">*</span>
                        </label>
                        <select id="booking-service" name="service_type"
                                class="w-full px-4 py-3 rounded-xl bg-ink-50/70 border border-accent-100 text-sm font-semibold text-ink-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-accent-500">
                            <option value="Lepas Kunci" {{ old('service_type') === 'Lepas Kunci' ? 'selected' : '' }}>Lepas Kunci</option>
                            <option value="Dengan Sopir" {{ old('service_type', $selectedDriver ? 'Dengan Sopir' : '') === 'Dengan Sopir' ? 'selected' : '' }}>Dengan Sopir</option>
                        </select>
                    </div>

                    <div>
                        <label for="booking-package" class="block text-xs font-bold uppercase tracking-wider text-ink-700 mb-1.5">
                            Paket Sewa (Opsional)
                        </label>
                        <select id="booking-package" name="package"
                                class="w-full px-4 py-3 rounded-xl bg-ink-50/70 border border-accent-100 text-sm font-semibold text-ink-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-accent-500">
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
                        <label for="start_date" class="block text-xs font-bold uppercase tracking-wider text-ink-700 mb-1.5">
                            Tanggal Mulai <span class="text-rose-500">*</span>
                        </label>
                        <input id="start_date" type="date" name="start_date" required
                               value="{{ old('start_date', date('Y-m-d')) }}"
                               class="w-full px-4 py-3 rounded-xl bg-ink-50/70 border border-accent-100 text-sm text-ink-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-accent-500">
                    </div>

                    <div>
                        <label for="end_date" class="block text-xs font-bold uppercase tracking-wider text-ink-700 mb-1.5">
                            Tanggal Kembali <span class="text-rose-500">*</span>
                        </label>
                        <input id="end_date" type="date" name="end_date" required
                               value="{{ old('end_date', date('Y-m-d', strtotime('+1 day'))) }}"
                               class="w-full px-4 py-3 rounded-xl bg-ink-50/70 border border-accent-100 text-sm text-ink-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-accent-500">
                    </div>
                </div>

                <!-- Waktu Pengambilan & Supir -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="pickup_time" class="block text-xs font-bold uppercase tracking-wider text-ink-700 mb-1.5">
                            Waktu Pengambilan
                        </label>
                        <input id="pickup_time" type="time" name="pickup_time"
                               value="{{ old('pickup_time', '08:00') }}"
                               class="w-full px-4 py-3 rounded-xl bg-ink-50/70 border border-accent-100 text-sm text-ink-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-accent-500">
                    </div>

                    <div>
                        <label for="booking-driver" class="block text-xs font-bold uppercase tracking-wider text-ink-700 mb-1.5">
                            Pilihan Supir (Opsional)
                        </label>
                        <select id="booking-driver" name="driver"
                                class="w-full px-4 py-3 rounded-xl bg-ink-50/70 border border-accent-100 text-sm font-semibold text-ink-900 focus:bg-white focus:outline-none focus:ring-2 focus:ring-accent-500">
                            <option value="">-- Otomatis / Tanpa Supir --</option>
                            @if(!empty($drivers))
                                @foreach($drivers as $d)
                                    <option value="{{ $d->id }}"
                                            data-tariff="{{ (float) $d->tarif_per_hari }}"
                                            data-name="{{ $d->nama_sopir }}"
                                            {{ (string) $selectedDriver === (string) $d->id ? 'selected' : '' }}>
                                        {{ $d->nama_sopir }} — Rp {{ number_format($d->tarif_per_hari, 0, ',', '.') }}/hari
                                    </option>
                                @endforeach
                            @else
                                <option value="" disabled>Belum ada sopir tersedia</option>
                            @endif
                        </select>
                    </div>
                </div>

                <!-- Lokasi Pengambilan -->
                <div>
                    <label for="pickup_location" class="block text-xs font-bold uppercase tracking-wider text-ink-700 mb-1.5">
                        Lokasi Pengambilan <span class="text-rose-500">*</span>
                    </label>
                    <input id="pickup_location" type="text" name="pickup_location" list="rentdrive-pickup-areas" required
                           value="{{ old('pickup_location') }}"
                           placeholder="Contoh: Stasiun Malang, Kota Batu, Bandara Juanda"
                           class="w-full px-4 py-3 rounded-xl bg-ink-50/70 border border-accent-100 text-sm text-ink-900 placeholder-ink-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-accent-500">
                    <datalist id="rentdrive-pickup-areas"><option value="Malang Kota"><option value="Kota Batu"><option value="Kabupaten Malang"><option value="Bandara Juanda, Surabaya"><option value="Bromo"><option value="Tumpak Sewu"></datalist>
                </div>

                <!-- Catatan Tambahan -->
                <div>
                    <label for="notes" class="block text-xs font-bold uppercase tracking-wider text-ink-700 mb-1.5">
                        Catatan Tambahan (Opsional)
                    </label>
                    <textarea id="notes" name="notes" rows="2"
                              placeholder="Contoh: Jemput di stasiun/bandara, butuh kursi anak, dll."
                              class="w-full px-4 py-2.5 rounded-xl bg-ink-50/70 border border-accent-100 text-sm text-ink-900 placeholder-ink-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-accent-500">{{ old('notes') }}</textarea>
                </div>

                <button type="submit"
                        class="w-full py-3.5 px-6 rounded-2xl bg-accent-600 hover:bg-accent-700 text-white text-sm font-extrabold shadow-lg shadow-accent-600/20 transition">
                    Konfirmasi & Kirim Booking
                </button>
            </form>

            <!-- PANEL RINGKASAN SEWA -->
            <aside class="lg:col-span-4 bg-white rounded-3xl border border-accent-100 shadow-sm p-6 space-y-4">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold uppercase tracking-wider text-accent-600">Ringkasan Sewa</span>
                    <span class="px-2.5 py-0.5 rounded-full bg-accent-50 text-accent-700 text-[11px] font-bold">RentDrive</span>
                </div>

                <div class="space-y-2.5 text-xs border-y border-ink-100 py-4">
                    <div class="flex justify-between gap-2">
                        <span class="text-ink-400">Armada</span>
                        <strong id="summary-car" class="text-ink-900 text-right">Belum dipilih</strong>
                    </div>
                    <div class="flex justify-between gap-2">
                        <span class="text-ink-400">Layanan</span>
                        <strong id="summary-service" class="text-ink-900 text-right">Lepas Kunci</strong>
                    </div>
                    <div class="flex justify-between gap-2">
                        <span class="text-ink-400">Supir</span>
                        <strong id="summary-driver" class="text-ink-900 text-right">Tanpa Supir</strong>
                    </div>
                    <div class="flex justify-between gap-2">
                        <span class="text-ink-400">Paket</span>
                        <strong id="summary-package" class="text-ink-900 text-right">Harian Standar</strong>
                    </div>
                    <div class="flex justify-between gap-2">
                        <span class="text-ink-400">Durasi</span>
                        <strong id="summary-days" class="text-accent-700 text-right">1 Hari</strong>
                    </div>
                </div>

                <div class="space-y-2 border-t border-ink-100 pt-4">
                    <div class="flex justify-between gap-3 text-xs">
                        <span class="text-ink-500">Biaya mobil</span>
                        <strong id="summary-car-cost" class="text-ink-800">Rp 0</strong>
                    </div>
                    <div class="flex justify-between gap-3 text-xs">
                        <span class="text-ink-500">Biaya supir</span>
                        <strong id="summary-driver-cost" class="text-ink-800">Rp 0</strong>
                    </div>
                    <div class="pt-2">
                        <p class="text-[11px] text-ink-400">Estimasi total sewa</p>
                        <p id="summary-total" class="text-2xl font-extrabold text-accent-600 mt-0.5">Rp 0</p>
                        <p class="text-[11px] text-ink-500 mt-1">
                            Total dihitung otomatis berdasarkan durasi dan tarif supir yang dipilih.
                        </p>
                    </div>
                </div>
            </aside>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
    (() => {
        const carSelect = document.getElementById('booking-car');
        const serviceSelect = document.getElementById('booking-service');
        const packageSelect = document.getElementById('booking-package');
        const driverSelect = document.getElementById('booking-driver');
        const startInput = document.getElementById('start_date');
        const endInput = document.getElementById('end_date');

        const summaryCar = document.getElementById('summary-car');
        const summaryService = document.getElementById('summary-service');
        const summaryDriver = document.getElementById('summary-driver');
        const summaryPackage = document.getElementById('summary-package');
        const summaryDays = document.getElementById('summary-days');
        const summaryCarCost = document.getElementById('summary-car-cost');
        const summaryDriverCost = document.getElementById('summary-driver-cost');
        const summaryTotal = document.getElementById('summary-total');

        const rupiah = value => 'Rp ' + Math.round(value).toLocaleString('id-ID');

        function updateBookingSummary() {
            const carOption = carSelect?.options[carSelect.selectedIndex];
            const driverOption = driverSelect?.options[driverSelect.selectedIndex];

            const carRate = Number(carOption?.dataset.price || 0);
            const driverRate = Number(driverOption?.dataset.tariff || 0);
            const carName = carOption?.dataset.name || 'Belum dipilih';
            const hasDriver = serviceSelect?.value === 'Dengan Sopir' && !!driverSelect?.value;

            let days = 1;
            if (startInput?.value && endInput?.value) {
                const start = new Date(startInput.value + 'T00:00:00');
                const end = new Date(endInput.value + 'T00:00:00');
                const diff = Math.round((end - start) / 86400000);
                if (Number.isFinite(diff) && diff > 0) days = diff;
            }

            const carCost = carRate * days;
            const driverCost = hasDriver ? driverRate * days : 0;
            const total = carCost + driverCost;

            summaryCar.textContent = carSelect?.value ? carName : 'Belum dipilih';
            summaryService.textContent = serviceSelect?.value || 'Lepas Kunci';
            summaryDriver.textContent = hasDriver ? (driverOption.dataset.name || driverOption.textContent.trim()) : 'Tanpa Supir';
            summaryPackage.textContent = packageSelect?.selectedOptions[0]?.textContent.trim() || 'Harian Standar';
            summaryDays.textContent = `${days} Hari`;
            summaryCarCost.textContent = rupiah(carCost);
            summaryDriverCost.textContent = rupiah(driverCost);
            summaryTotal.textContent = rupiah(total);

            // Supir hanya wajib dipilih dan dihitung pada layanan Dengan Sopir.
            if (driverSelect) {
                driverSelect.disabled = serviceSelect?.value !== 'Dengan Sopir';
                driverSelect.classList.toggle('opacity-50', driverSelect.disabled);
            }
        }

        [carSelect, serviceSelect, packageSelect, driverSelect, startInput, endInput]
            .forEach(element => element?.addEventListener('change', updateBookingSummary));

        updateBookingSummary();
    })();
</script>
@endpush
