<header class="sticky top-0 z-40 bg-white/95 backdrop-blur border-b border-blue-100">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-3">
    <a href="{{ route('home') }}" class="flex items-center gap-2.5 shrink-0">
      <span class="w-9 h-9 rounded-xl bg-blue-600 text-white grid place-items-center"><i data-lucide="car-front" class="w-5 h-5"></i></span>
      <span class="text-lg font-extrabold text-slate-900">Rent<span class="text-blue-600">Drive</span></span>
    </a>
    <nav class="hidden lg:flex items-center gap-1" aria-label="Navigasi utama">
      @foreach([['home','Beranda'],['catalog','Katalog & Rute'],['packages','Paket'],['drivers','Supir'],['info','Informasi']] as [$routeName,$label])
        <a href="{{ route($routeName) }}" class="px-3 py-2 rounded-lg text-sm font-semibold {{ request()->routeIs($routeName) ? 'bg-blue-50 text-blue-700' : 'text-slate-600 hover:bg-slate-50 hover:text-blue-700' }}">{{ $label }}</a>
      @endforeach
      @auth <a href="{{ route('booking.create') }}" class="px-3 py-2 rounded-lg text-sm font-semibold {{ request()->routeIs('booking.*') ? 'bg-blue-50 text-blue-700' : 'text-slate-600 hover:bg-slate-50' }}">Booking</a> @endauth
    </nav>
    <div class="flex items-center gap-2">
      @auth
        <a href="{{ route('dashboard') }}" class="hidden sm:inline-flex px-3 py-2 rounded-xl bg-blue-50 text-blue-700 text-xs font-bold">Riwayat</a>
        @if(auth()->user()->role === 'admin') <a href="{{ route('admin.dashboard') }}" class="px-3 py-2 rounded-xl bg-slate-900 text-white text-xs font-bold">Admin</a> @endif
        <form method="POST" action="{{ route('logout') }}">@csrf<button class="px-3 py-2 rounded-xl bg-rose-50 text-rose-700 text-xs font-bold">Keluar</button></form>
      @else
        <a href="{{ route('login') }}" class="px-4 py-2 rounded-xl bg-blue-600 text-white text-xs font-bold hover:bg-blue-700">Login</a>
      @endauth
      <button id="mobile-menu-btn" class="lg:hidden p-2 rounded-xl border border-slate-200" aria-label="Buka menu"><i data-lucide="menu" class="w-5 h-5"></i></button>
    </div>
  </div>
  <div id="mobile-menu" class="hidden lg:hidden border-t border-slate-100 bg-white px-4 py-3 space-y-1">
    <a href="{{ route('home') }}" class="block p-2 text-sm">Beranda</a><a href="{{ route('catalog') }}" class="block p-2 text-sm">Katalog & Rute</a><a href="{{ route('packages') }}" class="block p-2 text-sm">Paket</a><a href="{{ route('drivers') }}" class="block p-2 text-sm">Supir</a><a href="{{ route('info') }}" class="block p-2 text-sm">Informasi</a>
    @auth <a href="{{ route('booking.create') }}" class="block p-2 text-sm">Booking</a><a href="{{ route('dashboard') }}" class="block p-2 text-sm">Riwayat</a> @endauth
  </div>
</header>
