<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Panel — NusaDrive')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body class="min-h-screen flex bg-slate-100 font-sans">
    <aside class="w-64 bg-slate-900 text-slate-300 hidden md:flex flex-col shrink-0">
        <div class="h-16 px-5 flex items-center border-b border-slate-800">
            <span class="text-white font-extrabold text-lg flex items-center gap-2"><i data-lucide="shield" class="w-5 h-5 text-blue-400"></i> AdminPanel</span>
        </div>
        <nav class="p-3 space-y-1 flex-1">
            <a href="{{ route('admin.overview') }}" class="flex items-center gap-2.5 px-3 py-2.5 rounded-xl text-sm font-semibold {{ request()->routeIs('admin.overview') ? 'bg-blue-600 text-white' : 'hover:bg-slate-800' }}"><i data-lucide="bar-chart-3" class="w-4 h-4"></i> Dashboard Utama</a>
            <a href="{{ route('admin.cars.index') }}" class="flex items-center gap-2.5 px-3 py-2.5 rounded-xl text-sm font-semibold {{ request()->routeIs('admin.cars.*') ? 'bg-blue-600 text-white' : 'hover:bg-slate-800' }}"><i data-lucide="car" class="w-4 h-4"></i> Data Mobil</a>
            <a href="{{ route('admin.bookings.index') }}" class="flex items-center gap-2.5 px-3 py-2.5 rounded-xl text-sm font-semibold {{ request()->routeIs('admin.bookings.*') ? 'bg-blue-600 text-white' : 'hover:bg-slate-800' }}"><i data-lucide="calendar-check" class="w-4 h-4"></i> Penyewaan</a>
            <a href="{{ route('admin.payments.index') }}" class="flex items-center gap-2.5 px-3 py-2.5 rounded-xl text-sm font-semibold {{ request()->routeIs('admin.payments.*') ? 'bg-blue-600 text-white' : 'hover:bg-slate-800' }}"><i data-lucide="credit-card" class="w-4 h-4"></i> Pembayaran</a>
            <a href="{{ route('admin.reports') }}" class="flex items-center gap-2.5 px-3 py-2.5 rounded-xl text-sm font-semibold {{ request()->routeIs('admin.reports') ? 'bg-blue-600 text-white' : 'hover:bg-slate-800' }}"><i data-lucide="file-spreadsheet" class="w-4 h-4"></i> Laporan</a>
            <a href="{{ route('admin.settings') }}" class="flex items-center gap-2.5 px-3 py-2.5 rounded-xl text-sm font-semibold {{ request()->routeIs('admin.settings') ? 'bg-blue-600 text-white' : 'hover:bg-slate-800' }}"><i data-lucide="settings" class="w-4 h-4"></i> Pengaturan</a>
        </nav>
        <div class="p-3 border-t border-slate-800">
            <a href="{{ route('home') }}" class="w-full py-2.5 rounded-xl bg-white/10 hover:bg-white/20 text-white text-xs font-semibold flex items-center justify-center gap-2">
                <i data-lucide="arrow-left" class="w-4 h-4"></i> Ke Halaman Pelanggan
            </a>
        </div>
    </aside>

    <div class="flex-1 flex flex-col min-w-0">
        <header class="h-16 bg-white border-b border-slate-200 px-6 flex items-center justify-between">
            <h1 class="font-extrabold text-slate-900 text-lg">@yield('header', 'Dashboard Admin NusaDrive')</h1>
        </header>
        <main class="p-6 flex-1 overflow-y-auto">
            @yield('content')
        </main>
    </div>

    <script>lucide.createIcons();</script>
    @stack('scripts')
</body>
</html>