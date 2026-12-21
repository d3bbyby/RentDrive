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

    @include('partials.footer')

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