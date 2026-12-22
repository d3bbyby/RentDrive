<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard — RentDrive Admin')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    @stack('styles')
</head>
<body class="bg-slate-50 text-slate-800 antialiased">
    @php
        $navItems = [
            [
                'label' => 'Dashboard Utama',
                'icon' => 'bar-chart-2',
                'active' => request()->routeIs('admin.dashboard'),
                'href' => route('admin.dashboard'),
            ],
            [
                'label' => 'Data Mobil',
                'icon' => 'car-front',
                'active' => request()->routeIs('admin.cars*'),
                'href' => route('admin.cars'),
            ],
            [
                'label' => 'Data Supir',
                'icon' => 'user',
                'active' => request()->routeIs('admin.drivers*'),
                'href' => route('admin.drivers'),
            ],
            [
                'label' => 'Pelanggan',
                'icon' => 'users',
                'active' => request()->routeIs('admin.customers*'),
                'href' => route('admin.customers'),
            ],
            [
                'label' => 'Penyewaan',
                'icon' => 'calendar-days',
                'active' => request()->routeIs('admin.bookings*', 'admin.booking.*'),
                'href' => route('admin.bookings'),
            ],
            [
                'label' => 'Pembayaran',
                'icon' => 'credit-card',
                'active' => request()->routeIs('admin.payments*', 'admin.payment.*'),
                'href' => route('admin.payments'),
            ],
            [
                'label' => 'Laporan',
                'icon' => 'file-text',
                'active' => request()->routeIs('admin.reports*'),
                'href' => route('admin.reports'),
            ],
            [
                'label' => 'Pengaturan',
                'icon' => 'settings',
                'active' => request()->routeIs('admin.settings*'),
                'href' => route('admin.settings'),
            ],
        ];
    @endphp

    <div class="min-h-screen flex flex-col lg:flex-row">
        <!-- SIDEBAR -->
        <aside class="w-full lg:w-64 bg-gradient-to-b from-sky-50 via-white to-teal-50/70 text-slate-700 border-b lg:border-b-0 lg:border-r border-sky-200/80 flex flex-col justify-between shrink-0">
            <div>
                <!-- Brand Header -->
                <div class="h-16 px-6 flex items-center gap-2.5 border-b border-sky-200/70 bg-white/80">
                    <div class="w-8 h-8 rounded-xl bg-gradient-to-br from-sky-500 to-teal-500 flex items-center justify-center text-white shadow-2xs">
                        <i data-lucide="shield" class="w-4 h-4"></i>
                    </div>
                    <span class="text-slate-900 font-extrabold tracking-tight text-base">
                        RentDrive <span class="bg-gradient-to-r from-sky-600 to-teal-600 bg-clip-text text-transparent">Admin</span>
                    </span>
                </div>

                <!-- Menu Navigasi -->
                <nav class="p-4 space-y-1.5 text-sm font-semibold">
                    @foreach($navItems as $item)
                        <a href="{{ $item['href'] }}"
                           class="flex items-center gap-3 px-4 py-2.5 rounded-xl transition
                                  {{ $item['active']
                                      ? 'bg-gradient-to-r from-sky-600 via-blue-600 to-teal-600 text-white shadow-sm shadow-sky-600/20'
                                      : 'text-slate-700 hover:bg-sky-100/70 hover:text-sky-900' }}">
                            <i data-lucide="{{ $item['icon'] }}" class="w-4 h-4 {{ $item['active'] ? 'text-white' : 'text-sky-600' }}"></i>
                            <span>{{ $item['label'] }}</span>
                        </a>
                    @endforeach
                </nav>
            </div>

            <!-- Tombol Navigasi Bawah & Logout -->
            <div class="p-4 border-t border-sky-200/70 bg-white/70 space-y-1.5">
                <a href="{{ route('home') }}"
                   class="w-full inline-flex items-center justify-center gap-2 px-3.5 py-2 rounded-xl bg-white hover:bg-sky-50 text-sky-800 border border-sky-200 text-xs font-bold transition shadow-2xs">
                    <i data-lucide="arrow-left" class="w-4 h-4 text-sky-600"></i>
                    <span>Halaman Pelanggan</span>
                </a>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                            class="w-full inline-flex items-center justify-center gap-2 px-3.5 py-2 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 text-xs font-bold transition shadow-2xs cursor-pointer">
                        <i data-lucide="log-out" class="w-4 h-4 text-rose-600"></i>
                        <span>Logout</span>
                    </button>
                </form>
            </div>
        </aside>

        <!-- KONTEN UTAMA -->
        <div class="flex-1 min-w-0 flex flex-col">
            <header class="h-16 bg-white border-b border-sky-100 px-6 flex items-center justify-between">
                <h2 class="text-base sm:text-lg font-extrabold text-slate-900">
                    @yield('page_title', 'Dashboard RentDrive')
                </h2>
            </header>

            <main class="flex-1 p-4 sm:p-6 lg:p-8">
                @yield('content')
            </main>
        </div>
    </div>

    <script>
        if (window.lucide) {
            lucide.createIcons();
        }
    </script>
    @stack('scripts')
</body>
</html>