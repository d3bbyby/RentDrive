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
            <span class="text-white font-extrabold text-lg flex items-center gap-2"><i data-lucide="shield" class="w-5 h-5 text-blue-400"></i> RentDrive Admin</span>
        </div>
        <nav class="p-3 space-y-1 flex-1">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2.5 px-3 py-2.5 rounded-xl text-sm font-semibold {{ request()->routeIs('admin.dashboard') ? 'bg-blue-600 text-white' : 'hover:bg-slate-800' }}"><i data-lucide="bar-chart-3" class="w-4 h-4"></i> Dashboard Utama</a>
            <a href="{{ route('admin.cars') }}" class="flex items-center gap-2.5 px-3 py-2.5 rounded-xl text-sm font-semibold {{ (request()->routeIs('admin.cars') || request()->routeIs('admin.cars.*')) ? 'bg-blue-600 text-white' : 'hover:bg-slate-800' }}"><i data-lucide="car" class="w-4 h-4"></i> Data Mobil</a>
            <a href="{{ route('admin.drivers') }}" class="flex items-center gap-2.5 px-3 py-2.5 rounded-xl text-sm font-semibold {{ request()->routeIs('admin.drivers*') ? 'bg-blue-600 text-white' : 'hover:bg-slate-800' }}"><i data-lucide="user-round" class="w-4 h-4"></i> Data Sopir</a>
            <a href="{{ route('admin.customers') }}" class="flex items-center gap-2.5 px-3 py-2.5 rounded-xl text-sm font-semibold {{ request()->routeIs('admin.customers') ? 'bg-blue-600 text-white' : 'hover:bg-slate-800' }}"><i data-lucide="users" class="w-4 h-4"></i> Pelanggan</a>
            <a href="{{ route('admin.bookings') }}" class="flex items-center gap-2.5 px-3 py-2.5 rounded-xl text-sm font-semibold {{ (request()->routeIs('admin.bookings') || request()->routeIs('admin.booking.*')) ? 'bg-blue-600 text-white' : 'hover:bg-slate-800' }}"><i data-lucide="calendar-check" class="w-4 h-4"></i> Penyewaan</a>
            <a href="{{ route('admin.payments') }}" class="flex items-center gap-2.5 px-3 py-2.5 rounded-xl text-sm font-semibold {{ (request()->routeIs('admin.payments') || request()->routeIs('admin.payment.*')) ? 'bg-blue-600 text-white' : 'hover:bg-slate-800' }}"><i data-lucide="credit-card" class="w-4 h-4"></i> Pembayaran</a>
            <a href="{{ route('admin.reports') }}" class="flex items-center gap-2.5 px-3 py-2.5 rounded-xl text-sm font-semibold {{ request()->routeIs('admin.reports') ? 'bg-blue-600 text-white' : 'hover:bg-slate-800' }}"><i data-lucide="file-spreadsheet" class="w-4 h-4"></i> Laporan</a>
            <a href="{{ route('admin.settings') }}" class="flex items-center gap-2.5 px-3 py-2.5 rounded-xl text-sm font-semibold {{ request()->routeIs('admin.settings') ? 'bg-blue-600 text-white' : 'hover:bg-slate-800' }}"><i data-lucide="settings" class="w-4 h-4"></i> Pengaturan</a>
        </nav>
        <div class="p-3 border-t border-slate-800">
            <div class="space-y-2">
                <a href="{{ route('home') }}" class="w-full py-2.5 rounded-xl bg-white/10 hover:bg-white/20 text-white text-xs font-semibold flex items-center justify-center gap-2"><i data-lucide="arrow-left" class="w-4 h-4"></i> Halaman Pelanggan</a>
                <form method="POST" action="{{ route('logout') }}">@csrf<button class="w-full py-2.5 rounded-xl bg-rose-500/10 hover:bg-rose-500/20 text-rose-200 text-xs font-semibold">Keluar dari Admin</button></form>
            </div>
        </div>
    </aside>

    <div class="flex-1 flex flex-col min-w-0">
        <header class="h-16 bg-white border-b border-slate-200 px-6 flex items-center justify-between">
            <h1 class="font-extrabold text-slate-900 text-lg">@yield('page_title', 'Dashboard Admin RentDrive')</h1>
        </header>
        <main class="p-4 sm:p-6 flex-1 overflow-y-auto">
            @if(session('success'))<div class="mb-5 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3 text-sm font-semibold">{{ session('success') }}</div>@endif
            @if(session('error'))<div class="mb-5 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 px-4 py-3 text-sm font-semibold">{{ session('error') }}</div>@endif
            @if($errors->any())<div class="mb-5 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 px-4 py-3 text-sm">{{ $errors->first() }}</div>@endif
            @yield('content')
        </main>
    </div>

    <script>lucide.createIcons();</script>
    @stack('scripts')
</body>
</html>