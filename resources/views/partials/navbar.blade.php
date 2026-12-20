<header id="main-navbar" class="fixed top-0 left-0 right-0 z-40 bg-obsidian-950/85 backdrop-blur-xl border-b border-amber-500/15">
    <div class="w-full px-5 sm:px-8 lg:px-14">
        <div class="flex items-center justify-between h-16">
            <a href="{{ url('/') }}" class="flex items-center gap-2.5 group">
                <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-amber-400 to-amber-600 text-obsidian-950 flex items-center justify-center shadow-md shadow-amber-500/20">
                    <i data-lucide="car-front" class="w-5 h-5"></i>
                </div>
                <div>
                    <span class="text-lg font-extrabold tracking-tight text-white">NusaDrive</span>
                    <p class="text-[11px] text-amber-300/75 -mt-0.5 hidden sm:block">Solusi Sewa Mobil Terpercaya</p>
                </div>
            </a>

            <nav class="hidden md:flex items-center gap-1">
                <a href="{{ url('/') }}" class="px-3.5 py-2 rounded-xl text-sm font-medium {{ request()->is('/') ? 'bg-amber-500/15 text-amber-300 border border-amber-500/25' : 'text-stone-300 hover:text-white hover:bg-white/5' }}">Beranda</a>
                <a href="{{ url('/katalog') }}" class="px-3.5 py-2 rounded-xl text-sm font-medium {{ request()->is('katalog*') ? 'bg-amber-500/15 text-amber-300 border border-amber-500/25' : 'text-stone-300 hover:text-white hover:bg-white/5' }}">Katalog Mobil</a>
                <a href="{{ url('/booking') }}" class="px-3.5 py-2 rounded-xl text-sm font-medium {{ request()->is('booking*') ? 'bg-amber-500/15 text-amber-300 border border-amber-500/25' : 'text-stone-300 hover:text-white hover:bg-white/5' }}">Booking</a>
                <a href="{{ url('/dashboard') }}" class="px-3.5 py-2 rounded-xl text-sm font-medium {{ request()->is('dashboard*') ? 'bg-amber-500/15 text-amber-300 border border-amber-500/25' : 'text-stone-300 hover:text-white hover:bg-white/5' }}">Dashboard Saya</a>
                <a href="{{ url('/informasi') }}" class="px-3.5 py-2 rounded-xl text-sm font-medium {{ request()->is('informasi*') ? 'bg-amber-500/15 text-amber-300 border border-amber-500/25' : 'text-stone-300 hover:text-white hover:bg-white/5' }}">Informasi</a>
            </nav>

            <div class="hidden md:flex items-center gap-2">
                <a href="{{ url('/admin') }}" class="btn-glow inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-amber-500 hover:bg-amber-400 text-obsidian-950 text-xs font-extrabold">
                    <i data-lucide="shield-check" class="w-4 h-4"></i>
                    Mode Admin
                </a>
            </div>
        </div>
    </div>
    <div class="w-full h-[2px] bg-transparent">
        <div id="scroll-progress" class="h-full w-full bg-gradient-to-r from-amber-500 via-amber-300 to-teal-400"></div>
    </div>
</header>