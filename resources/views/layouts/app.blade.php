<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'RentDrive — Rental Mobil Malang & Batu')</title>
    @include('partials.theme')
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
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

        @keyframes floatSlow { 0%, 100% { transform: translateY(0); } 50% { transform: translateY(-6px); } }
        .float-slow { animation: floatSlow 5s ease-in-out infinite; }
    </style>
    @stack('styles')
</head>
<body data-page="{{ Route::currentRouteName() }}" class="rd-site min-h-screen flex flex-col bg-ink-50 text-ink-900">

    @include('partials.navbar')

    <main class="flex-1">
        @if(session('success'))
            <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 mt-4">
                <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-xl text-sm font-semibold">
                    {{ session('success') }}
                </div>
            </div>
        @endif
        @if($errors->any())<div class="max-w-6xl mx-auto px-4 mt-4"><div class="rounded-xl bg-rose-50 border border-rose-200 text-rose-700 p-3 text-sm">{{ $errors->first() }}</div></div>@endif
        @yield('content')
    </main>

    <!-- Tombol WhatsApp Mengambang -->
    <a href="https://wa.me/6281234567890" target="_blank" rel="noopener"
       aria-label="Chat WhatsApp RentDrive"
       class="fixed bottom-5 right-5 z-40 p-3.5 rounded-full bg-emerald-600 hover:bg-emerald-500 text-white shadow-xl shadow-emerald-900/25 flex items-center justify-center transition hover:scale-105">
        <i data-lucide="message-circle" class="w-6 h-6"></i>
    </a>

    @unless(request()->routeIs('home', 'login', 'register'))
        @php $bg = ['catalog'=>'https://images.unsplash.com/photo-1549399542-7e3f8b79c341','packages'=>'https://images.unsplash.com/photo-1506744038136-46273834b3fb','info'=>'https://images.unsplash.com/photo-1436491865332-7a61a109cc05'][Route::currentRouteName()] ?? null; @endphp
        <div class="rd-page-bg" aria-hidden="true"><img src="{{ $bg ? $bg.'?auto=format&fit=crop&w=1600&q=80' : asset('images/bg.jpg') }}" alt=""></div>
    @endunless
    @include('partials.footer')
    @include('partials.drive')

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