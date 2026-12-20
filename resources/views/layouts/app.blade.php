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
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #f8fafc; color: #0f172a; }
        .modern-card { transition: transform 0.3s ease, box-shadow 0.3s ease; }
        .modern-card:hover { transform: translateY(-4px); box-shadow: 0 20px 40px -18px rgba(15, 23, 42, 0.12); }
    </style>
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
        @yield('content')
    </main>

    <footer class="bg-slate-950 text-slate-400 py-10 mt-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row items-center justify-between gap-4">
            <div class="flex items-center gap-2 text-white font-bold">
                <i data-lucide="car-front" class="w-5 h-5 text-blue-400"></i> NusaDrive
            </div>
            <p class="text-xs">© {{ date('Y') }} NusaDrive Rental Mobil. Seluruh hak cipta dilindungi.</p>
        </div>
    </footer>

    <script>lucide.createIcons();</script>
    @stack('scripts')
</body>
</html>