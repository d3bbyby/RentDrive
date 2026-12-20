<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'NusaDrive — Rental Mobil Modern')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['"Plus Jakarta Sans"', 'sans-serif'] },
                    colors: { brand: { 50: '#eff6ff', 100: '#dbeafe', 500: '#3b82f6', 600: '#2563eb', 700: '#1d4ed8', 900: '#1e3a8a' } }
                }
            }
        }
    </script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <script src="https://unpkg.com/lenis@1.1.18/dist/lenis.min.js"></script>
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #f8fafc; color: #0f172a; }
        html.lenis, html.lenis body { height: auto; }
        .lenis.lenis-smooth { scroll-behavior: auto !important; }

        /* Efek kursor (spotlight & tilt halus) pada kartu */
        .modern-card {
            position: relative;
            overflow: hidden;
            transform-style: preserve-3d;
            transition: transform 0.3s cubic-bezier(.22,1,.36,1), box-shadow 0.3s cubic-bezier(.22,1,.36,1), border-color 0.3s ease;
        }
        .modern-card::before {
            content: '';
            position: absolute;
            inset: 0;
            background: radial-gradient(360px circle at var(--mouse-x, 50%) var(--mouse-y, 50%), rgba(37, 99, 235, 0.10), transparent 65%);
            opacity: 0;
            transition: opacity 0.25s ease;
            pointer-events: none;
            z-index: 2;
        }
        .modern-card:hover::before { opacity: 1; }
        .modern-card:hover {
            transform: translateY(-4px) rotateX(var(--tilt-x, 0deg)) rotateY(var(--tilt-y, 0deg));
            box-shadow: 0 20px 40px -18px rgba(15, 23, 42, 0.14);
        }

        .reveal { opacity: 0; transform: translateY(18px); transition: opacity .65s cubic-bezier(.22,1,.36,1), transform .65s cubic-bezier(.22,1,.36,1); }
        .reveal.is-visible { opacity: 1; transform: translateY(0); }

        #scroll-progress {
            transform-origin: left center;
            transform: scaleX(0);
            transition: transform 0.08s linear;
        }

        /* Animasi interaktif kursor & tombol magnetik halus */
        .btn-magnetic {
            transition: transform 0.25s cubic-bezier(.22,1,.36,1), box-shadow 0.25s cubic-bezier(.22,1,.36,1), background-color 0.2s ease;
            will-change: transform;
        }
        .btn-magnetic:hover {
            box-shadow: 0 12px 24px -10px rgba(37, 99, 235, 0.35);
        }
        .btn-magnetic:active {
            transform: scale(0.97) !important;
        }

        .click-ripple {
            position: fixed;
            width: 22px;
            height: 22px;
            margin-left: -11px;
            margin-top: -11px;
            border-radius: 9999px;
            border: 2px solid rgba(37, 99, 235, 0.45);
            pointer-events: none;
            z-index: 90;
            animation: ripplePulse 0.55s cubic-bezier(.22,1,.36,1) forwards;
        }
        @keyframes ripplePulse {
            0% { transform: scale(0.3); opacity: 0.9; }
            100% { transform: scale(2.4); opacity: 0; }
        }
    </style>
    @stack('styles')
</head>
<body class="min-h-screen flex flex-col">

    <!-- Navbar -->
    <header class="sticky top-0 z-40 bg-white/90 backdrop-blur-md border-b border-slate-200/70">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
            <a href="{{ route('home') }}" class="flex items-center gap-2.5 group">
                <div class="w-9 h-9 rounded-xl bg-slate-900 text-white flex items-center justify-center group-hover:bg-brand-600 transition">
                    <i data-lucide="car-front" class="w-5 h-5"></i>
                </div>
                <span class="text-lg font-extrabold tracking-tight text-slate-900">Nusa<span class="text-brand-600">Drive</span></span>
            </a>

            <nav class="hidden md:flex items-center gap-1">
                <a href="{{ route('home') }}" class="px-3.5 py-2 rounded-lg text-sm font-semibold {{ request()->routeIs('home') ? 'text-brand-700 bg-brand-50' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100' }}">Beranda</a>
                <a href="{{ route('catalog') }}" class="px-3.5 py-2 rounded-lg text-sm font-semibold {{ request()->routeIs('catalog') ? 'text-brand-700 bg-brand-50' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100' }}">Katalog & Rute</a>
                <a href="{{ route('packages') }}" class="px-3.5 py-2 rounded-lg text-sm font-semibold {{ request()->routeIs('packages') ? 'text-brand-700 bg-brand-50' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100' }}">Paket</a>
                <a href="{{ route('drivers') }}" class="px-3.5 py-2 rounded-lg text-sm font-semibold {{ request()->routeIs('drivers') ? 'text-brand-700 bg-brand-50' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100' }}">Supir</a>
                <a href="{{ route('booking.create') }}" class="px-3.5 py-2 rounded-lg text-sm font-semibold {{ request()->routeIs('booking.*') ? 'text-brand-700 bg-brand-50' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100' }}">Booking</a>
                <a href="{{ route('info') }}" class="px-3.5 py-2 rounded-lg text-sm font-semibold {{ request()->routeIs('info') ? 'text-brand-700 bg-brand-50' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100' }}">Informasi</a>
            </nav>

            <div class="flex items-center gap-2">
                @guest
    <a href="{{ route('login') }}"
       class="px-4 py-2 rounded-xl text-sm font-bold text-slate-700 hover:bg-slate-100 transition">
        Login
    </a>

    <a href="{{ route('register') }}"
       class="px-4 py-2 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-sm font-bold transition">
        Daftar
    </a>
@else
    <a href="{{ Auth::user()->role === 'admin' ? route('admin.dashboard') : route('dashboard') }}"
       class="px-4 py-2 rounded-xl text-sm font-bold text-slate-700 hover:bg-slate-100 transition">
        Dashboard
    </a>

    <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button type="submit"
            class="px-4 py-2 rounded-xl bg-rose-50 text-rose-600 hover:bg-rose-100 text-sm font-bold transition">
            Logout
        </button>
    </form>
@endguest            </div>
        </div>
        <div class="w-full h-[2px] bg-slate-100">
            <div id="scroll-progress" class="h-full w-full bg-gradient-to-r from-brand-600 via-blue-400 to-emerald-400"></div>
        </div>
    </header>

    <main class="flex-1">
        @if(session('success'))
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4">
                <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-xl text-sm font-semibold">
                    {{ session('success') }}
                </div>
            </div>
        @endif
        @if(session('error'))
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4">
                <div class="bg-rose-50 border border-rose-200 text-rose-800 px-4 py-3 rounded-xl text-sm font-semibold">
                    {{ session('error') }}
                </div>
            </div>
        @endif
        @yield('content')
    </main>

    <!-- Footer Lengkap -->
    <footer class="bg-slate-950 text-slate-300 mt-16 border-t border-slate-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-10 pb-10 border-b border-slate-800">
                <!-- Brand -->
                <div class="lg:col-span-4 space-y-4">
                    <a href="{{ route('home') }}" class="flex items-center gap-2.5">
                        <div class="w-9 h-9 rounded-xl bg-brand-600 text-white flex items-center justify-center">
                            <i data-lucide="car-front" class="w-5 h-5"></i>
                        </div>
                        <span class="text-lg font-extrabold tracking-tight text-white">Nusa<span class="text-blue-400">Drive</span></span>
                    </a>
                    <p class="text-sm text-slate-400 leading-relaxed">
                        Layanan rental mobil modern lepas kunci maupun dengan sopir profesional. Armada terawat, harga transparan, dan siap jalan 24/7.
                    </p>
                </div>

                <!-- Navigasi -->
                <div class="lg:col-span-2 space-y-3">
                    <h3 class="text-xs font-bold uppercase tracking-wider text-white">Navigasi</h3>
                    <ul class="space-y-2 text-sm text-slate-400">
                        <li><a href="{{ route('home') }}" class="hover:text-white transition">Beranda</a></li>
                        <li><a href="{{ route('catalog') }}" class="hover:text-white transition">Katalog & Rute</a></li>
                        <li><a href="{{ route('packages') }}" class="hover:text-white transition">Paket</a></li>
                        <li><a href="{{ route('drivers') }}" class="hover:text-white transition">Supir</a></li>
                    </ul>
                </div>

                <!-- Layanan -->
                <div class="lg:col-span-3 space-y-3">
                    <h3 class="text-xs font-bold uppercase tracking-wider text-white">Layanan & Info</h3>
                    <ul class="space-y-2 text-sm text-slate-400">
                        <li><a href="{{ route('booking.create') }}" class="hover:text-white transition">Form Booking</a></li>
                        <li><a href="{{ route('info') }}" class="hover:text-white transition">Syarat & Ketentuan</a></li>
                        <li><a href="{{ route('info') }}" class="hover:text-white transition">Kebijakan Privasi</a></li>
                        <li><a href="{{ route('info') }}" class="hover:text-white transition">FAQ</a></li>
                    </ul>
                </div>

                <!-- Kontak -->
                <div class="lg:col-span-3 space-y-3">
                    <h3 class="text-xs font-bold uppercase tracking-wider text-white">Kontak</h3>
                    <ul class="space-y-2.5 text-sm text-slate-400">
                        <li class="flex items-start gap-2.5">
                            <i data-lucide="map-pin" class="w-4 h-4 text-blue-400 shrink-0 mt-0.5"></i>
                            <span>Jl. Soekarno Hatta No. 88, Malang</span>
                        </li>
                        <li class="flex items-center gap-2.5">
                            <i data-lucide="phone" class="w-4 h-4 text-blue-400 shrink-0"></i>
                            <span>0812-3456-7890</span>
                        </li>
                        <li class="flex items-center gap-2.5">
                            <i data-lucide="mail" class="w-4 h-4 text-blue-400 shrink-0"></i>
                            <span>halo@nusadrive.id</span>
                        </li>
                        <li class="flex items-center gap-2.5">
                            <i data-lucide="clock" class="w-4 h-4 text-blue-400 shrink-0"></i>
                            <span>Layanan 24 Jam</span>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="pt-6 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs text-slate-500">
                <p>© {{ date('Y') }} NusaDrive Rental Mobil. Seluruh hak cipta dilindungi.</p>
                <p>Nyaman, Aman, dan Terpercaya.</p>
            </div>
        </div>
    </footer>

    <!-- Tombol Scroll ke Atas -->
    <button id="scroll-top-btn" type="button" aria-label="Kembali ke atas" class="fixed bottom-6 right-6 z-40 w-11 h-11 rounded-2xl bg-slate-900 hover:bg-brand-600 text-white shadow-lg border border-slate-700/60 flex items-center justify-center opacity-0 translate-y-3 pointer-events-none transition-all duration-300">
        <i data-lucide="arrow-up" class="w-4 h-4"></i>
    </button>

    <script>
        let lenisInstance = null;
        if (typeof Lenis !== 'undefined') {
            lenisInstance = new Lenis({ duration: 1.15, smoothWheel: true });
            function raf(time) { lenisInstance.raf(time); requestAnimationFrame(raf); }
            requestAnimationFrame(raf);
        }
        const revealObserver = new IntersectionObserver((entries) => {
            entries.forEach((entry, idx) => {
                if (entry.isIntersecting) {
                    setTimeout(() => entry.target.classList.add('is-visible'), (idx % 4) * 60);
                    revealObserver.unobserve(entry.target);
                }
            });
        }, { threshold: 0.08 });
        document.querySelectorAll('.reveal').forEach(el => revealObserver.observe(el));

        // Reaksi spotlight & tilt halus saat kursor diarahkan ke kartu + tarikan magnetik tombol
        document.addEventListener('mousemove', (e) => {
            document.querySelectorAll('.modern-card').forEach((card) => {
                const rect = card.getBoundingClientRect();
                const x = e.clientX - rect.left;
                const y = e.clientY - rect.top;

                if (x >= -24 && x <= rect.width + 24 && y >= -24 && y <= rect.height + 24) {
                    card.style.setProperty('--mouse-x', `${x}px`);
                    card.style.setProperty('--mouse-y', `${y}px`);
                    const normX = (x / rect.width - 0.5) * 2;
                    const normY = (y / rect.height - 0.5) * 2;
                    card.style.setProperty('--tilt-y', `${(normX * 2).toFixed(2)}deg`);
                    card.style.setProperty('--tilt-x', `${(-normY * 2).toFixed(2)}deg`);
                } else {
                    card.style.setProperty('--tilt-x', '0deg');
                    card.style.setProperty('--tilt-y', '0deg');
                }
            });

            document.querySelectorAll('.btn-magnetic').forEach((btn) => {
                const rect = btn.getBoundingClientRect();
                const centerX = rect.left + rect.width / 2;
                const centerY = rect.top + rect.height / 2;
                const dx = e.clientX - centerX;
                const dy = e.clientY - centerY;
                const dist = Math.hypot(dx, dy);

                if (dist < 75) {
                    const pull = (1 - dist / 75) * 5;
                    btn.style.transform = `translate3d(${(dx / 75 * pull).toFixed(2)}px, ${(dy / 75 * pull).toFixed(2)}px, 0)`;
                } else {
                    btn.style.transform = 'translate3d(0, 0, 0)';
                }
            });
        });

        // Efek ripple halus saat klik pada area halaman
        document.addEventListener('click', (e) => {
            const ripple = document.createElement('span');
            ripple.className = 'click-ripple';
            ripple.style.left = `${e.clientX}px`;
            ripple.style.top = `${e.clientY}px`;
            document.body.appendChild(ripple);
            setTimeout(() => ripple.remove(), 580);
        });

        // Indikator progres scroll & visibilitas tombol scroll-to-top
        const scrollTopBtn = document.getElementById('scroll-top-btn');
        if (scrollTopBtn) {
            scrollTopBtn.addEventListener('click', () => {
                if (lenisInstance) lenisInstance.scrollTo(0, { duration: 1.0 });
                else window.scrollTo({ top: 0, behavior: 'smooth' });
            });
        }

        window.addEventListener('scroll', () => {
            const progress = document.getElementById('scroll-progress');
            const scrollTop = window.scrollY || document.documentElement.scrollTop;
            const docHeight = document.documentElement.scrollHeight - window.innerHeight;
            if (progress) {
                const ratio = docHeight > 0 ? Math.min(Math.max(scrollTop / docHeight, 0), 1) : 0;
                progress.style.transform = `scaleX(${ratio})`;
            }
            if (scrollTopBtn) {
                if (scrollTop > 320) {
                    scrollTopBtn.classList.remove('opacity-0', 'translate-y-3', 'pointer-events-none');
                    scrollTopBtn.classList.add('opacity-100', 'translate-y-0');
                } else {
                    scrollTopBtn.classList.add('opacity-0', 'translate-y-3', 'pointer-events-none');
                    scrollTopBtn.classList.remove('opacity-100', 'translate-y-0');
                }
            }
        }, { passive: true });

        lucide.createIcons();
    </script>
    @stack('scripts')
</body>
</html>