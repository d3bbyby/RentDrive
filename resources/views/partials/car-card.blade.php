<div class="modern-card group relative h-full rounded-3xl overflow-hidden bg-white border border-ink-200 p-2.5">
    <!-- Foto Mobil Utama: Jelas & Bersih -->
    <div class="relative h-64 sm:h-72 overflow-hidden rounded-2xl bg-ink-100/70">
        <img src="{{ $car->image }}"
             alt="{{ $car->name }}"
             class="w-full h-full object-cover object-center group-hover:scale-105 group-hover:brightness-50 transition duration-500">

        <!-- Badge tipis di pojok atas -->
        <div class="absolute top-3 left-3 flex items-center gap-2">
            <span class="inline-flex px-2.5 py-1 rounded-full text-[11px] font-bold backdrop-blur-md border {{ $car->status === 'Tersedia' ? 'bg-emerald-50/90 text-emerald-700 border-emerald-200' : 'bg-amber-50/90 text-amber-700 border-amber-200' }}">
                {{ $car->status }}
            </span>
            <span class="bg-white/85 backdrop-blur-md px-2.5 py-1 rounded-full text-[11px] font-semibold text-ink-700 border border-white/60">
                {{ $car->category }}
            </span>
        </div>

        <!-- Overlay Info: Muncul Saat Kursor Diarahkan (Hover) -->
        <div class="pointer-events-none group-hover:pointer-events-auto opacity-0 group-hover:opacity-100 transition-all duration-300 absolute inset-0 bg-gradient-to-t from-ink-950/95 via-ink-950/80 to-accent-950/40 p-4 sm:p-5 flex flex-col justify-end text-white">
            <div class="translate-y-3 group-hover:translate-y-0 transition-transform duration-300 space-y-3">
                <div>
                    <p class="text-[10px] font-bold uppercase tracking-wider text-accent-300">{{ $car->brand }}</p>
                    <h3 class="text-lg font-extrabold leading-tight">{{ $car->name }}</h3>
                    <p class="text-[11px] text-ink-200 mt-1 line-clamp-2">
                        {{ $car->desc ?? 'Armada nyaman dan terawat untuk perjalanan harian maupun wisata.' }}
                    </p>
                    @if($car->status === 'Sedang Disewa')
                        <div class="mt-2 rounded-xl bg-amber-500/15 border border-amber-300/30 px-3 py-2 text-[11px] text-amber-100">
                            <strong class="block text-white">Sedang disewa</strong>
                            @if($car->rental_start && $car->rental_end)
                                Digunakan {{ $car->rental_days }} hari, {{ $car->rental_start }} – {{ $car->rental_end }}.
                            @else
                                Unit sedang tidak tersedia. Silakan cek tanggal lain.
                            @endif
                            @if($car->rental_location)
                                <span class="block mt-0.5">Lokasi jemput: {{ $car->rental_location }}</span>
                            @endif
                        </div>
                    @endif
                </div>

                <!-- Spesifikasi Ringkas -->
                <div class="grid grid-cols-2 gap-x-3 gap-y-1.5 text-[11px] pt-2 border-t border-white/15 text-accent-100">
                    <div><span class="text-accent-300">Kursi:</span> <strong>{{ $car->seats }} Kursi</strong></div>
                    <div><span class="text-accent-300">Transmisi:</span> <strong>{{ $car->transmission }}</strong></div>
                    <div><span class="text-accent-300">Bagasi:</span> <strong>{{ $car->luggage ?? 'Standar' }}</strong></div>
                    <div><span class="text-accent-300">BBM:</span> <strong>{{ $car->fuel ?? 'Bensin' }}</strong></div>
                    <div><span class="text-accent-300">Asuransi:</span> <strong>{{ $car->insurance ?? 'Opsional' }}</strong></div>
                    <div><span class="text-accent-300">Supir:</span> <strong>{{ $car->driver_available ?? 'Opsional' }}</strong></div>
                </div>

                <!-- Yang Didapatkan -->
                <p class="text-[11px] text-accent-200">
                    ✓ Unit bersih & wangi • ✓ Servis berkala • ✓ Bantuan 24/7
                </p>

                <!-- Harga & Tombol Pesan -->
                <div class="pt-2 border-t border-white/15 flex items-center justify-between gap-2">
                    <div>
                        <p class="text-[10px] text-accent-200">Mulai dari</p>
                        <p class="text-base font-extrabold text-white">
                            Rp {{ number_format($car->price, 0, ',', '.') }}<span class="text-[11px] font-normal text-accent-200">/hari</span>
                        </p>
                    </div>
                    @if($car->status === 'Tersedia')
                        <a href="{{ route('booking.create', ['car_id' => $car->id]) }}" class="px-4 py-2 rounded-xl bg-accent-600 hover:bg-accent-500 text-white text-xs font-bold shadow-lg shadow-accent-600/30 transition">Pesan</a>
                    @else
                        <span class="px-4 py-2 rounded-xl bg-ink-500 text-white text-xs font-bold cursor-not-allowed">Tidak tersedia</span>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Judul & Harga Minimalis di Bawah (Tetap Bersih & Transparan) -->
    <div class="pt-3 pb-1 px-2 flex items-center justify-between gap-2 bg-transparent group-hover:opacity-40 transition">
        <div class="min-w-0">
            <p class="text-[11px] font-bold uppercase tracking-wider text-accent-600 truncate">{{ $car->brand }}</p>
            <h3 class="text-base font-extrabold text-ink-900 truncate">{{ $car->name }}</h3>
            @if($car->status === 'Sedang Disewa' && $car->rental_end)
                <p class="text-[11px] text-amber-700 font-semibold mt-1">Sedang disewa sampai {{ $car->rental_end }} · {{ $car->rental_days }} hari</p>
            @endif
        </div>
        <p class="text-sm font-extrabold text-ink-900 shrink-0">
            Rp {{ number_format($car->price, 0, ',', '.') }}<span class="text-[11px] font-normal text-ink-500">/hr</span>
        </p>
    </div>
</div>