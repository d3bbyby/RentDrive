@extends('layouts.app')
@section('title', 'Pusat Informasi — RentDrive')

@push('styles')
<style>
    @keyframes infoFadeUp {
        from {
            opacity: 0;
            transform: translateY(10px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .info-card-in {
        animation: infoFadeUp 0.45s ease both;
    }

    .info-card-in:nth-child(2) {
        animation-delay: 0.08s;
    }

    @media (prefers-reduced-motion: reduce) {
        .info-card-in {
            animation: none !important;
            opacity: 1 !important;
            transform: none !important;
        }
    }
</style>
@endpush

@section('content')
<section class="bg-slate-50 py-8 sm:py-12">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8 sm:space-y-10">

        <!-- BANNER PUSAT INFORMASI -->
        <div class="info-card-in relative overflow-hidden rounded-3xl bg-gradient-to-br from-blue-50 via-white to-sky-100/80 border border-blue-200/80 p-6 sm:p-10 shadow-sm">
            <div class="pointer-events-none -right-14 -top-14 w-60 h-60 rounded-full bg-blue-200/40 blur-3xl absolute"></div>

            <div class="relative flex flex-col lg:flex-row lg:items-center justify-between gap-6">
                <div class="max-w-2xl space-y-2.5">
                    <span class="inline-flex items-center gap-1.5 px-3.5 py-1 rounded-full bg-blue-100 text-blue-800 text-xs font-extrabold uppercase tracking-wider">
                        <i data-lucide="info" class="w-3.5 h-3.5"></i>
                        Profil & Panduan
                    </span>

                    <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold tracking-tight text-slate-900">
                        Pusat <span class="text-blue-600">Informasi</span> RentDrive
                    </h1>

                    <p class="text-sm sm:text-base text-slate-700 leading-relaxed">
                        Kenali profil layanan kami, syarat penyewaan yang jelas, titik lokasi, serta jawaban cepat seputar perjalanan Anda di Malang dan sekitarnya.
                    </p>
                </div>

                <div class="flex flex-wrap items-center gap-3 shrink-0">
                    <a href="{{ route('booking.create') }}"
                       class="inline-flex items-center gap-2 px-5 py-3 rounded-2xl bg-blue-600 hover:bg-blue-700 text-white text-xs sm:text-sm font-bold shadow-sm shadow-blue-600/20 transition transform hover:-translate-y-0.5">
                        <span>Mulai Booking</span>
                        <i data-lucide="arrow-right" class="w-4 h-4"></i>
                    </a>

                    <a href="{{ route('catalog') }}"
                       class="inline-flex items-center gap-2 px-5 py-3 rounded-2xl bg-white hover:bg-blue-50 text-slate-800 border border-blue-200 text-xs sm:text-sm font-bold transition">
                        <i data-lucide="car" class="w-4 h-4 text-blue-600"></i>
                        <span>Lihat Armada</span>
                    </a>
                </div>
            </div>
        </div>

        <!-- PROFIL RENTDRIVE & KONTAK LOKASI -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-stretch">
            <!-- Tentang RentDrive -->
            <div class="info-card-in lg:col-span-7 bg-white rounded-3xl border border-blue-200/80 p-6 sm:p-8 shadow-sm flex flex-col justify-between">
                <div class="space-y-4">
                    <span class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full bg-blue-50 text-blue-800 text-xs font-bold border border-blue-100">
                        <i data-lucide="building-2" class="w-3.5 h-3.5 text-blue-600"></i>
                        Tentang RentDrive
                    </span>

                    <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 leading-snug">
                        Rental Mobil Modern dengan Tarif Transparan
                    </h2>

                    <p class="text-sm sm:text-base text-slate-700 leading-relaxed">
                        <strong>RentDrive</strong> adalah penyedia layanan rental mobil modern yang mengutamakan kenyamanan, keamanan, dan transparansi harga. Melayani perjalanan harian, wisata keluarga, kunjungan dinas, hingga antar-jemput bandara di Malang dan Jawa Timur dengan opsi lepas kunci maupun paket supir.
                    </p>
                </div>

                <div class="mt-6 pt-5 border-t border-slate-100 grid grid-cols-1 sm:grid-cols-3 gap-3 text-xs sm:text-sm">
                    <div class="rounded-2xl bg-blue-50/70 p-3.5 border border-blue-100">
                        <p class="font-extrabold text-blue-700">Tarif Jelas</p>
                        <p class="text-slate-700 mt-0.5">Informasi harga & rute terbuka sejak awal.</p>
                    </div>
                    <div class="rounded-2xl bg-blue-50/70 p-3.5 border border-blue-100">
                        <p class="font-extrabold text-blue-700">Armada Terawat</p>
                        <p class="text-slate-700 mt-0.5">Pengecekan rutin sebelum unit diserahkan.</p>
                    </div>
                    <div class="rounded-2xl bg-blue-50/70 p-3.5 border border-blue-100">
                        <p class="font-extrabold text-blue-700">Dukungan 24 Jam</p>
                        <p class="text-slate-700 mt-0.5">Siap bantu jadwal & kebutuhan darurat.</p>
                    </div>
                </div>
            </div>

            <!-- Kontak & Lokasi -->
            <div class="info-card-in lg:col-span-5 bg-gradient-to-br from-blue-600 to-blue-700 text-white rounded-3xl p-6 sm:p-8 shadow-md flex flex-col justify-between">
                <div class="space-y-5">
                    <span class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full bg-white/15 text-xs font-bold text-blue-50">
                        <i data-lucide="map-pin" class="w-3.5 h-3.5"></i>
                        Kontak & Lokasi
                    </span>

                    <h2 class="text-2xl font-extrabold">Hubungi Tim RentDrive</h2>

                    <div class="space-y-4 text-sm">
                        <div class="flex items-start gap-3.5">
                            <div class="w-9 h-9 rounded-xl bg-white/15 flex items-center justify-center shrink-0 mt-0.5">
                                <i data-lucide="map-pin" class="w-4 h-4 text-blue-100"></i>
                            </div>
                            <div>
                                <p class="text-[11px] font-extrabold uppercase tracking-wider text-blue-100">Alamat</p>
                                <p class="font-semibold text-white mt-0.5">Jl. Soekarno Hatta No. 88, Malang</p>
                            </div>
                        </div>

                        <div class="flex items-start gap-3.5">
                            <div class="w-9 h-9 rounded-xl bg-white/15 flex items-center justify-center shrink-0 mt-0.5">
                                <i data-lucide="phone-call" class="w-4 h-4 text-blue-100"></i>
                            </div>
                            <div>
                                <p class="text-[11px] font-extrabold uppercase tracking-wider text-blue-100">WhatsApp</p>
                                <a href="https://wa.me/6281234567890" target="_blank" rel="noopener"
                                   class="font-semibold text-white hover:underline mt-0.5 inline-block">
                                    0812-3456-7890
                                </a>
                            </div>
                        </div>

                        <div class="flex items-start gap-3.5">
                            <div class="w-9 h-9 rounded-xl bg-white/15 flex items-center justify-center shrink-0 mt-0.5">
                                <i data-lucide="mail" class="w-4 h-4 text-blue-100"></i>
                            </div>
                            <div>
                                <p class="text-[11px] font-extrabold uppercase tracking-wider text-blue-100">Email</p>
                                <a href="mailto:halo@rentdrive.id"
                                   class="font-semibold text-white hover:underline mt-0.5 inline-block">
                                    halo@rentdrive.id
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mt-6 pt-4 border-t border-white/20 flex items-center justify-between text-xs text-blue-50">
                    <span>Layanan Pelanggan</span>
                    <span class="font-bold text-white">Buka 24 Jam</span>
                </div>
            </div>
        </div>

        <!-- SYARAT & KETENTUAN UTAMA -->
        <div class="bg-white rounded-3xl border border-blue-200/80 p-6 sm:p-8 shadow-sm space-y-6">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-2 pb-4 border-b border-slate-100">
                <div>
                    <p class="text-xs font-extrabold uppercase tracking-wider text-blue-700">Aturan Penyewaan</p>
                    <h2 class="text-xl sm:text-2xl font-extrabold text-slate-900 mt-0.5">Syarat & Ketentuan Utama</h2>
                </div>
                <span class="text-xs sm:text-sm font-semibold text-slate-600">Dibuat jelas agar proses cepat</span>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-5 text-xs sm:text-sm">
                <div class="modern-card rounded-2xl bg-slate-50 border border-blue-100 p-5 space-y-2">
                    <div class="w-9 h-9 rounded-xl bg-blue-600 text-white flex items-center justify-center">
                        <i data-lucide="id-card" class="w-4 h-4"></i>
                    </div>
                    <h3 class="text-base font-extrabold text-slate-900">Dokumen Penyewa</h3>
                    <p class="text-slate-700 leading-relaxed">
                        Untuk sewa lepas kunci diperlukan identitas resmi yang masih berlaku (seperti KTP/SIM A sesuai ketentuan verifikasi) serta konfirmasi jadwal penjemputan.
                    </p>
                </div>

                <div class="modern-card rounded-2xl bg-slate-50 border border-blue-100 p-5 space-y-2">
                    <div class="w-9 h-9 rounded-xl bg-blue-600 text-white flex items-center justify-center">
                        <i data-lucide="wallet-cards" class="w-4 h-4"></i>
                    </div>
                    <h3 class="text-base font-extrabold text-slate-900">Booking & Pembayaran</h3>
                    <p class="text-slate-700 leading-relaxed">
                        Penguncian unit dilakukan setelah konfirmasi jadwal dan pembayaran uang muka (DP) sesuai paket atau durasi sewa yang dipilih.
                    </p>
                </div>

                <div class="modern-card rounded-2xl bg-slate-50 border border-blue-100 p-5 space-y-2">
                    <div class="w-9 h-9 rounded-xl bg-blue-600 text-white flex items-center justify-center">
                        <i data-lucide="clock-8" class="w-4 h-4"></i>
                    </div>
                    <h3 class="text-base font-extrabold text-slate-900">Durasi & Pengembalian</h3>
                    <p class="text-slate-700 leading-relaxed">
                        Mohon infokan lebih awal jika ada perubahan jam penjemputan, perpanjangan waktu sewa, atau pengembalian unit lebih cepat.
                    </p>
                </div>
            </div>
        </div>

        <!-- PERTANYAAN YANG SERING DITANYAKAN (FAQ) -->
        <div class="bg-blue-50/70 rounded-3xl border border-blue-200/80 p-6 sm:p-8 space-y-5">
            <div>
                <p class="text-xs font-extrabold uppercase tracking-wider text-blue-700">Bantuan Cepat</p>
                <h2 class="text-xl sm:text-2xl font-extrabold text-slate-900 mt-0.5">Pertanyaan Umum (FAQ)</h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-xs sm:text-sm">
                <div class="bg-white rounded-2xl border border-blue-100 p-5 space-y-1.5">
                    <h3 class="font-extrabold text-slate-900">Apakah bisa sewa dengan supir maupun lepas kunci?</h3>
                    <p class="text-slate-700 leading-relaxed">
                        Ya, tersedia pilihan paket dengan supir berpengalaman maupun opsi lepas kunci sesuai syarat verifikasi yang berlaku.
                    </p>
                </div>

                <div class="bg-white rounded-2xl border border-blue-100 p-5 space-y-1.5">
                    <h3 class="font-extrabold text-slate-900">Apakah melayani antar-jemput bandara dan luar kota?</h3>
                    <p class="text-slate-700 leading-relaxed">
                        Ya, kami melayani antar-jemput terjadwal, perjalanan dalam kota Malang, wisata, serta rute luar kota di Jawa Timur.
                    </p>
                </div>

                <div class="bg-white rounded-2xl border border-blue-100 p-5 space-y-1.5">
                    <h3 class="font-extrabold text-slate-900">Bagaimana cara mengecek status pesanan saya?</h3>
                    <p class="text-slate-700 leading-relaxed">
                        Anda dapat membuka menu <strong>Riwayat</strong> di bagian atas halaman atau menghubungi admin via WhatsApp untuk bantuan cepat.
                    </p>
                </div>

                <div class="bg-white rounded-2xl border border-blue-100 p-5 space-y-1.5">
                    <h3 class="font-extrabold text-slate-900">Bagaimana jika jadwal perjalanan tiba-tiba berubah?</h3>
                    <p class="text-slate-700 leading-relaxed">
                        Segera hubungi tim RentDrive melalui WhatsApp agar jadwal armada atau penjemputan dapat disesuaikan secepatnya.
                    </p>
                </div>
            </div>
        </div>

        <!-- KONTAK KAMI & TANYA CEPAT -->
        <div id="kontak-kami" class="info-card-in bg-white rounded-3xl border border-blue-200/80 p-6 sm:p-8 shadow-sm space-y-6">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-3 pb-5 border-b border-slate-100">
                <div>
                    <span class="inline-flex items-center gap-1.5 px-3.5 py-1 rounded-full bg-blue-50 text-blue-800 text-xs font-extrabold uppercase tracking-wider border border-blue-100">
                        <i data-lucide="message-square-plus" class="w-3.5 h-3.5 text-blue-600"></i>
                        Kontak Kami
                    </span>
                    <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 mt-2">
                        Ada Pertanyaan? Hubungi Tim RentDrive
                    </h2>
                    <p class="text-xs sm:text-sm text-slate-700 mt-1 max-w-2xl leading-relaxed">
                        Tanyakan ketersediaan armada, rute wisata atau bandara, syarat lepas kunci, maupun penyesuaian jadwal langsung ke tim kami.
                    </p>
                </div>

                <div class="flex flex-wrap items-center gap-2.5 shrink-0">
                    <a href="https://wa.me/6281234567890?text=Halo%20RentDrive%2C%20saya%20ingin%20bertanya%20seputar%20sewa%20mobil."
                       target="_blank" rel="noopener"
                       class="inline-flex items-center gap-2 px-4 py-2.5 rounded-2xl bg-emerald-600 hover:bg-emerald-500 text-white text-xs sm:text-sm font-bold shadow-sm transition">
                        <i data-lucide="message-circle" class="w-4 h-4"></i>
                        <span>Chat WhatsApp</span>
                    </a>

                    <a href="mailto:halo@rentdrive.id?subject=Pertanyaan%20Sewa%20Mobil%20RentDrive"
                       class="inline-flex items-center gap-2 px-4 py-2.5 rounded-2xl bg-blue-50 hover:bg-blue-100 text-blue-800 border border-blue-200 text-xs sm:text-sm font-bold transition">
                        <i data-lucide="mail" class="w-4 h-4 text-blue-600"></i>
                        <span>Kirim Email</span>
                    </a>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
                <!-- Info Kanal & Topik Cepat -->
                <div class="lg:col-span-5 space-y-4">
                    <div class="rounded-2xl bg-gradient-to-br from-blue-50 to-sky-50/70 border border-blue-200/80 p-5 space-y-3">
                        <p class="text-xs font-extrabold uppercase tracking-wider text-blue-700">Kanal Resmi</p>

                        <div class="space-y-3 text-xs sm:text-sm text-slate-700">
                            <div class="flex items-start gap-3">
                                <i data-lucide="phone-call" class="w-4 h-4 text-blue-600 shrink-0 mt-1"></i>
                                <div>
                                    <p class="font-bold text-slate-900">WhatsApp (Respon Cepat 24 Jam)</p>
                                    <a href="https://wa.me/6281234567890" target="_blank" rel="noopener" class="text-blue-700 font-semibold hover:underline">
                                        0812-3456-7890
                                    </a>
                                </div>
                            </div>

                            <div class="flex items-start gap-3">
                                <i data-lucide="mail" class="w-4 h-4 text-blue-600 shrink-0 mt-1"></i>
                                <div>
                                    <p class="font-bold text-slate-900">Email Layanan</p>
                                    <a href="mailto:halo@rentdrive.id" class="text-blue-700 font-semibold hover:underline">
                                        halo@rentdrive.id
                                    </a>
                                </div>
                            </div>

                            <div class="flex items-start gap-3">
                                <i data-lucide="map-pin" class="w-4 h-4 text-blue-600 shrink-0 mt-1"></i>
                                <div>
                                    <p class="font-bold text-slate-900">Lokasi Operasional</p>
                                    <p class="text-slate-700">Jl. Soekarno Hatta No. 88, Malang, Jawa Timur</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Pintasan Topik Pertanyaan -->
                    <div class="rounded-2xl bg-slate-50 border border-slate-200/80 p-5 space-y-2.5">
                        <p class="text-xs font-extrabold uppercase tracking-wider text-slate-700">Topik Sering Ditanyakan</p>
                        <div class="flex flex-wrap gap-2">
                            <button type="button" data-quick-topic="Ketersediaan Armada & Tarif"
                                    class="quick-topic-btn px-3 py-1.5 rounded-xl bg-white hover:bg-blue-50 text-slate-800 hover:text-blue-700 border border-slate-200 hover:border-blue-300 text-xs font-semibold transition">
                                Armada & Tarif
                            </button>
                            <button type="button" data-quick-topic="Syarat Lepas Kunci & DP"
                                    class="quick-topic-btn px-3 py-1.5 rounded-xl bg-white hover:bg-blue-50 text-slate-800 hover:text-blue-700 border border-slate-200 hover:border-blue-300 text-xs font-semibold transition">
                                Lepas Kunci & DP
                            </button>
                            <button type="button" data-quick-topic="Antar Jemput Bandara & Wisata"
                                    class="quick-topic-btn px-3 py-1.5 rounded-xl bg-white hover:bg-blue-50 text-slate-800 hover:text-blue-700 border border-slate-200 hover:border-blue-300 text-xs font-semibold transition">
                                Bandara & Wisata
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Form Tanya Cepat ke WhatsApp -->
                <div class="lg:col-span-7 rounded-2xl bg-slate-50/90 border border-blue-100 p-5 sm:p-6">
                    <h3 class="text-lg font-extrabold text-slate-900">Kirim Pertanyaan Cepat</h3>
                    <p class="text-xs sm:text-sm text-slate-600 mt-0.5">
                        Pesan akan tersimpan di dashboard admin. Setelah terkirim, Anda juga bisa meneruskannya ke WhatsApp.
                    </p>

                    @if($errors->any())
                        <div class="mt-3 rounded-xl bg-rose-50 border border-rose-200 px-4 py-3 text-xs text-rose-700">
                            @foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach
                        </div>
                    @endif
                    <form id="quick-ask-form" method="POST" action="{{ route('contact.store') }}" class="mt-4 space-y-4">
                        @csrf
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="ask-name" class="block text-xs font-bold text-slate-800 mb-1.5">
                                    Nama Anda <span class="text-rose-600">*</span>
                                </label>
                                <input id="ask-name" name="nama" type="text" value="{{ old('nama', auth()->user()->name ?? '') }}" required placeholder="Contoh: Budi Santoso"
                                       class="w-full rounded-xl bg-white border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 focus:border-blue-600">
                            </div>

                            <div>
                                <label for="ask-topic" class="block text-xs font-bold text-slate-800 mb-1.5">
                                    Topik Pertanyaan
                                </label>
                                <select id="ask-topic" name="subjek"
                                        class="w-full rounded-xl bg-white border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 focus:border-blue-600">
                                    <option value="Ketersediaan Armada & Tarif">Ketersediaan Armada & Tarif</option>
                                    <option value="Syarat Lepas Kunci & DP">Syarat Lepas Kunci & DP</option>
                                    <option value="Antar Jemput Bandara & Wisata">Antar Jemput Bandara & Wisata</option>
                                    <option value="Perubahan Jadwal / Bantuan">Perubahan Jadwal / Bantuan</option>
                                </select>
                            </div>
                        </div>

                        <div>
                            <label for="ask-email" class="block text-xs font-bold text-slate-800 mb-1.5">Email <span class="text-rose-600">*</span></label>
                            <input id="ask-email" name="email" type="email" required value="{{ old('email', auth()->user()->email ?? '') }}" placeholder="nama@email.com" class="w-full rounded-xl bg-white border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900">
                        </div>

                        <div>
                            <label for="ask-message" class="block text-xs font-bold text-slate-800 mb-1.5">
                                Pesan / Pertanyaan <span class="text-rose-600">*</span>
                            </label>
                            <textarea id="ask-message" name="pesan" rows="3" required
                                      placeholder="Tuliskan tanggal sewa, jenis mobil/paket, atau pertanyaan Anda..."
                                      class="w-full rounded-xl bg-white border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 focus:border-blue-600"></textarea>
                        </div>

                        <div id="ask-feedback" role="status" aria-live="polite"
                             class="hidden rounded-xl bg-blue-50 border border-blue-200 px-4 py-2.5 text-xs sm:text-sm font-semibold text-blue-800"></div>
                        @if(session('whatsapp_url'))
                            <a href="{{ session('whatsapp_url') }}" target="_blank" rel="noopener" class="inline-flex items-center gap-2 text-xs font-bold text-emerald-700 hover:underline">Teruskan pesan ke WhatsApp</a>
                        @endif

                        <div class="flex flex-wrap items-center justify-between gap-3 pt-1">
                            <span class="text-xs text-slate-600">Gratis konsultasi • Tanpa biaya tanya</span>
                            <button type="submit"
                                    class="inline-flex items-center gap-2 px-5 py-3 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs sm:text-sm font-bold shadow-sm shadow-blue-600/20 transition transform hover:-translate-y-0.5">
                                <i data-lucide="send" class="w-4 h-4"></i>
                                <span>Kirim ke Admin</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

    </div>
</section>
@endsection

@push('scripts')
<script>
    const topicSelect = document.getElementById('ask-topic');
    const messageInput = document.getElementById('ask-message');
    document.querySelectorAll('.quick-topic-btn').forEach(btn => {
        btn.addEventListener('click', () => {
            const topic = btn.dataset.quickTopic;
            if (topicSelect) topicSelect.value = topic;
            if (messageInput && !messageInput.value.trim()) {
                messageInput.value = `Halo RentDrive, saya ingin tanya mengenai ${topic.toLowerCase()}.`;
            }
            messageInput?.focus();
        });
    });
    @if(session('success'))
        const feedbackBox = document.getElementById('ask-feedback');
        if (feedbackBox) {
            feedbackBox.textContent = @json(session('success'));
            feedbackBox.classList.remove('hidden');
        }
    @endif
</script>
@endpush
