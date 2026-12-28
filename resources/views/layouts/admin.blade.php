<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard — RentDrive Admin')</title>
    @include('partials.theme')
    <script src="https://unpkg.com/lucide@latest"></script>
    @stack('styles')
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}?v={{ filemtime(public_path('css/admin.css')) }}">
</head>
<body data-page="{{ Route::currentRouteName() }}" class="rd-admin bg-ink-50 text-ink-800 antialiased">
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
        <aside class="w-full lg:w-80 bg-ink-950 text-ink-200 border-b lg:border-b-0 lg:border-r border-white/10 flex flex-col justify-between shrink-0">
            <div>
                <!-- Brand Header -->
                <div class="h-20 px-6 flex items-center gap-2.5 border-b border-white/10">
                    <div class="w-11 h-11 rounded-xl bg-gradient-to-br from-accent-500 to-accent-500 flex items-center justify-center text-white shadow-2xs">
                        <i data-lucide="shield" class="w-4 h-4"></i>
                    </div>
                    <span class="text-white font-extrabold tracking-tight text-xl">
                        RentDrive <span class="bg-gradient-to-r from-accent-300 to-accent-500 bg-clip-text text-transparent">Admin</span>
                    </span>
                </div>

                <!-- Menu Navigasi -->
                <nav class="p-4 space-y-1.5 text-base font-semibold">
                    @foreach($navItems as $item)
                        <a href="{{ $item['href'] }}" @if($item['active']) aria-current="page" @endif
                           class="flex items-center gap-4 px-5 py-3.5 rounded-xl transition
                                  {{ $item['active']
                                      ? 'bg-gradient-to-r from-accent-600 via-accent-600 to-accent-600 text-white shadow-sm shadow-accent-600/20'
                                      : 'text-ink-300 hover:bg-white/5 hover:text-white' }}">
                            <i data-lucide="{{ $item['icon'] }}" class="w-6 h-6 {{ $item['active'] ? 'text-white' : 'text-accent-400' }}"></i>
                            <span>{{ $item['label'] }}</span>
                        </a>
                    @endforeach
                </nav>
            </div>

            <!-- Tombol Navigasi Bawah & Logout -->
            <div class="p-4 border-t border-white/10 space-y-1.5">
                <a href="{{ route('home') }}"
                   class="w-full inline-flex items-center justify-center gap-2 px-3.5 py-3 rounded-xl bg-white hover:bg-accent-50 text-accent-800 border border-accent-200 text-sm font-bold transition shadow-2xs">
                    <i data-lucide="arrow-left" class="w-4 h-4 text-accent-600"></i>
                    <span>Halaman Pelanggan</span>
                </a>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                            class="w-full inline-flex items-center justify-center gap-2 px-3.5 py-3 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 text-sm font-bold transition shadow-2xs cursor-pointer">
                        <i data-lucide="log-out" class="w-4 h-4 text-rose-600"></i>
                        <span>Logout</span>
                    </button>
                </form>
            </div>
        </aside>

        <!-- KONTEN UTAMA -->
        <div class="flex-1 min-w-0 flex flex-col">
            <header class="h-16 bg-white border-b border-accent-100 px-6 flex items-center justify-between">
                <h2 class="text-base sm:text-lg font-extrabold text-ink-900">
                    @yield('page_title', 'Dashboard RentDrive')
                </h2>
            </header>

            <main class="flex-1 p-4 sm:p-6 lg:p-8">
                @php
                    $heroes = [
                        'admin.dashboard' => ['bar-chart-2', 'Selamat datang, Admin', 'Lihat kondisi rental hari ini dalam sekali pandang.'],
                        'admin.cars' => ['car-front', 'Data Mobil', 'Tambah, ubah, dan atur ketersediaan armada.'],
                        'admin.drivers' => ['user', 'Data Supir', 'Atur tim pengemudi dan status tugasnya.'],
                        'admin.customers' => ['users', 'Pelanggan', 'Akun penyewa dan pesan yang mereka kirim.'],
                        'admin.bookings' => ['calendar-days', 'Penyewaan', 'Konfirmasi dan pantau status setiap booking.'],
                        'admin.payments' => ['credit-card', 'Pembayaran', 'Periksa bukti transfer lalu verifikasi.'],
                        'admin.reports' => ['file-text', 'Laporan', 'Saring penyewaan berdasarkan tanggal.'],
                        'admin.settings' => ['settings', 'Pengaturan', 'Identitas usaha, kontak, dan rekening.'],
                    ];
                    [$heroIcon, $heroTitle, $heroText] = $heroes[Route::currentRouteName()] ?? $heroes['admin.dashboard'];
                @endphp
                <div class="adm-hero">
                    <span class="adm-hero-icon" aria-hidden="true"><i data-lucide="{{ $heroIcon }}"></i></span>
                    <div class="adm-hero-text">
                        <h1>{{ $heroTitle }}</h1>
                        <p>{{ $heroText }}</p>
                    </div>
                    <img class="adm-car" src="{{ asset('images/hero-hrv.webp') }}" alt="" aria-hidden="true">
                    <span class="adm-road" aria-hidden="true"></span>
                </div>
                <div class="adm-content">
                    @yield('content')
                </div>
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