<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'RentDrive — Rental Mobil Modern')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['"Plus Jakarta Sans"', 'sans-serif'] },
                    colors: {
                        brand: { 50: '#eff6ff', 100: '#dbeafe', 500: '#3b82f6', 600: '#2563eb', 700: '#1d4ed8', 900: '#1e3a8a' }
                    }
                }
            }
        }
    </script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #f8fafc;
            color: #0f172a;
        }

        /* Fokus keyboard jelas untuk aksesibilitas */
        a:focus-visible,
        button:focus-visible,
        input:focus-visible,
        select:focus-visible,
        textarea:focus-visible {
            outline: 3px solid #2563eb;
            outline-offset: 2px;
        }

        .modern-card {
            transition: transform 0.3s ease, box-shadow 0.3s ease, border-color 0.3s ease;
        }
        .modern-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 20px 40px -18px rgba(37, 99, 235, 0.16);
            border-color: #93c5fd;
        }

        /* Animasi muncul halus (selalu terlihat meski observer belum terpicu) */
        @keyframes revealSoft {
            from { transform: translateY(10px); }
            to { transform: translateY(0); }
        }
        .reveal-section {
            opacity: 1;
            animation: revealSoft 0.45s ease both;
        }

        /* Animasi kartu langkah 01 - 03 */
        @keyframes stepLiftIn {
            from { transform: translateY(10px) scale(0.98); }
            to { transform: translateY(0) scale(1); }
        }
        .step-card {
            opacity: 1;
            animation: stepLiftIn 0.45s ease both;
        }
        .step-card:nth-child(2) { animation-delay: 0.08s; }
        .step-card:nth-child(3) { animation-delay: 0.16s; }

        /* Efek membal lembut pada kartu Tentang Kami */
        @keyframes bounceGentle {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-8px); }
        }
        .about-bounce {
            animation: bounceGentle 2.8s ease-in-out infinite;
        }
        .about-bounce:hover,
        .about-bounce:focus-within {
            animation-play-state: paused;
        }

        /* Efek floating paket unggulan */
        @keyframes floatFeatured {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-7px); }
        }
        .featured-float {
            animation: floatFeatured 4.5s ease-in-out infinite;
        }
        .featured-float:hover {
            animation-play-state: paused;
        }

        /* Kilau halus saat hover kartu paket */
        @keyframes sheenSweep {
            0% { transform: translateX(-140%) skewX(-18deg); }
            100% { transform: translateX(260%) skewX(-18deg); }
        }
        .pkg-sheen {
            position: relative;
            overflow: hidden;
        }
        .pkg-sheen::after {
            content: "";
            position: absolute;
            inset: 0;
            width: 45%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.22), transparent);
            transform: translateX(-140%) skewX(-18deg);
            pointer-events: none;
        }
        .pkg-card.pkg-sheen:hover::after {
            animation: sheenSweep 0.85s ease forwards;
        }

        /* Orbit & float hero */
        @keyframes slowSpin {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }
        .orbit-spin { animation: slowSpin 26s linear infinite; }

        @keyframes floatSlow {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-6px); }
        }
        .float-slow { animation: floatSlow 5s ease-in-out infinite; }

        /* Hormati preferensi pengurangan gerak pengguna */
        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after {
                animation: none !important;
                transition: none !important;
                transform: none !important;
            }
        }
    </style>
</head>
<body class="min-h-screen flex flex-col bg-slate-50 text-slate-900">

    <!-- Navbar -->
    <header class="sticky top-0 z-40 bg-white/95 backdrop-blur-md border-b border-blue-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-2">
            <a href="{{ route('home') }}" class="flex items-center gap-2.5 group shrink-0">
                <div class="w-9 h-9 rounded-xl bg-blue-600 text-white flex items-center justify-center group-hover:bg-blue-700 transition shadow-sm shadow-blue-600/20">
                    <i data-lucide="car-front" class="w-5 h-5"></i>
                </div>
                <span class="text-lg font-extrabold tracking-tight text-slate-900">Rent<span class="text-blue-600">Drive</span></span>
            </a>

            <!-- Navigasi Desktop -->
            <nav class="hidden lg:flex items-center gap-1" aria-label="Navigasi Utama">
                <a href="{{ route('home') }}" class="px-3.5 py-2 rounded-lg text-sm font-semibold {{ request()->routeIs('home') ? 'text-blue-700 bg-blue-50' : 'text-slate-700 hover:text-blue-700 hover:bg-blue-50/60' }}">Beranda</a>
                <a href="{{ route('catalog') }}" class="px-3.5 py-2 rounded-lg text-sm font-semibold {{ request()->routeIs('catalog') ? 'text-blue-700 bg-blue-50' : 'text-slate-700 hover:text-blue-700 hover:bg-blue-50/60' }}">Katalog & Rute</a>
                <a href="{{ route('packages') }}" class="px-3.5 py-2 rounded-lg text-sm font-semibold {{ request()->routeIs('packages') ? 'text-blue-700 bg-blue-50' : 'text-slate-700 hover:text-blue-700 hover:bg-blue-50/60' }}">Paket</a>
                <a href="{{ route('drivers') }}" class="px-3.5 py-2 rounded-lg text-sm font-semibold {{ request()->routeIs('drivers') ? 'text-blue-700 bg-blue-50' : 'text-slate-700 hover:text-blue-700 hover:bg-blue-50/60' }}">Supir</a>
                <a href="{{ route('booking.create') }}" class="px-3.5 py-2 rounded-lg text-sm font-semibold {{ request()->routeIs('booking.*') ? 'text-blue-700 bg-blue-50' : 'text-slate-700 hover:text-blue-700 hover:bg-blue-50/60' }}">Booking</a>
                <a href="{{ route('info') }}" class="px-3.5 py-2 rounded-lg text-sm font-semibold {{ request()->routeIs('info') ? 'text-blue-700 bg-blue-50' : 'text-slate-700 hover:text-blue-700 hover:bg-blue-50/60' }}">Informasi</a>
            </nav>

            <!-- Aksi Kanan + Tombol Menu Mobile -->
            <div class="flex items-center gap-2 shrink-0">
                <a href="{{ route('dashboard') }}" class="px-3 py-2 rounded-xl bg-blue-50 hover:bg-blue-100 text-blue-700 text-xs sm:text-sm font-semibold transition">
                    Riwayat
                </a>
                @if(Route::has('logout') && (auth()->check() || session()->has('logged_in_user')))
                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit" class="px-3 py-2 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-700 text-xs sm:text-sm font-semibold transition">
                            Logout
                        </button>
                    </form>
                @elseif(Route::has('login'))
                    <a href="{{ route('login') }}" class="px-3 py-2 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs sm:text-sm font-semibold transition">
                        Login
                    </a>
                @endif

                <button id="mobile-menu-btn" type="button" aria-label="Buka Menu" aria-expanded="false"
                        class="lg:hidden p-2 rounded-xl border border-slate-200 text-slate-700 hover:bg-slate-100 transition">
                    <i data-lucide="menu" class="w-5 h-5"></i>
                </button>
            </div>

        <!-- Menu Dropdown Mobile/Tablet -->
        <div id="mobile-menu" class="hidden lg:hidden border-t border-slate-200/80 bg-white px-4 py-3 space-y-1">
            <a href="{{ route('home') }}" class="block px-3.5 py-2 rounded-xl text-sm font-semibold {{ request()->routeIs('home') ? 'text-blue-700 bg-blue-50' : 'text-slate-700 hover:bg-slate-100' }}">Beranda</a>
            <a href="{{ route('catalog') }}" class="block px-3.5 py-2 rounded-xl text-sm font-semibold {{ request()->routeIs('catalog') ? 'text-blue-700 bg-blue-50' : 'text-slate-700 hover:bg-slate-100' }}">Katalog & Rute</a>
            <a href="{{ route('packages') }}" class="block px-3.5 py-2 rounded-xl text-sm font-semibold {{ request()->routeIs('packages') ? 'text-blue-700 bg-blue-50' : 'text-slate-700 hover:bg-slate-100' }}">Paket</a>
            <a href="{{ route('drivers') }}" class="block px-3.5 py-2 rounded-xl text-sm font-semibold {{ request()->routeIs('drivers') ? 'text-blue-700 bg-blue-50' : 'text-slate-700 hover:bg-slate-100' }}">Supir</a>
            <a href="{{ route('booking.create') }}" class="block px-3.5 py-2 rounded-xl text-sm font-semibold {{ request()->routeIs('booking.*') ? 'text-blue-700 bg-blue-50' : 'text-slate-700 hover:bg-slate-100' }}">Booking</a>
            <a href="{{ route('info') }}" class="block px-3.5 py-2 rounded-xl text-sm font-semibold {{ request()->routeIs('info') ? 'text-blue-700 bg-blue-50' : 'text-slate-700 hover:bg-slate-100' }}">Informasi</a>
        </div>
    </header>

    <main class="flex-1">
        @if(session('success'))
            <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 mt-4">
                <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-xl text-sm font-semibold">
                    {{ session('success') }}
                </div>
            </div>
        @endif
        @yield('content')
    </main>

    <!-- Tombol WhatsApp Mengambang -->
    <a href="https://wa.me/6281234567890" target="_blank" rel="noopener"
       aria-label="Chat WhatsApp RentDrive"
       class="fixed bottom-5 right-5 z-40 p-3.5 rounded-full bg-emerald-600 hover:bg-emerald-500 text-white shadow-xl shadow-emerald-900/25 flex items-center justify-center transition hover:scale-105">
        <i data-lucide="message-circle" class="w-6 h-6"></i>
    </a>

    <!-- Footer Biru - Putih -->
    <footer class="bg-white border-t border-blue-100 text-slate-600 py-10 mt-14">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row items-center justify-between gap-4">
            <div class="flex items-center gap-2 text-slate-900 font-extrabold">
                <span class="w-7 h-7 rounded-lg bg-blue-600 text-white inline-flex items-center justify-center">
                    <i data-lucide="car-front" class="w-4 h-4"></i>
                </span>
                <span>Rent<span class="text-blue-600">Drive</span></span>
            </div>
            <p class="text-xs sm:text-sm text-slate-500 text-center sm:text-right">
                © {{ date('Y') }} RentDrive Rental Mobil. Layanan 24 Jam • Malang & Jawa Timur.
            </p>
        </div>
    </footer>

    <script>
        lucide.createIcons();

        const menuBtn = document.getElementById('mobile-menu-btn');
        const mobileMenu = document.getElementById('mobile-menu');
        if (menuBtn && mobileMenu) {
            menuBtn.addEventListener('click', () => {
                const isHidden = mobileMenu.classList.toggle('hidden');
                menuBtn.setAttribute('aria-expanded', String(!isHidden));
            });
        }

        function toggleCarDetail(targetId, btn) {
            const panel = document.getElementById(targetId);
            if (!panel) return;
            const isHidden = panel.classList.toggle('hidden');
            btn.textContent = isHidden ? 'Detail' : 'Tutup';
        }
    </script>
    @stack('scripts')
</body>
</html>