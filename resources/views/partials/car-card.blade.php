<div class="modern-card bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden flex flex-col">
    <div class="relative h-48 bg-slate-100 overflow-hidden group">
        <img src="{{ $car->image }}" alt="{{ $car->name }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
        <div class="absolute top-3 left-3">
            <span class="inline-flex px-2.5 py-1 rounded-full text-[11px] font-bold border {{ $car->status === 'Tersedia' ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : 'bg-amber-50 text-amber-700 border-amber-200' }}">
                {{ $car->status }}
            </span>
        </div>
        <div class="absolute top-3 right-3 bg-white/90 px-2.5 py-1 rounded-full text-xs font-semibold text-slate-700 shadow-sm">
            {{ $car->category }}
        </div>
    </div>
    <div class="p-5 flex-1 flex flex-col">
        <p class="text-xs font-semibold text-brand-600 uppercase tracking-wider">{{ $car->brand }}</p>
        <h3 class="text-lg font-bold text-slate-900 leading-tight mb-2">{{ $car->name }}</h3>
        <div class="flex items-center gap-4 text-xs text-slate-500 my-3">
            <span class="flex items-center gap-1"><i data-lucide="users" class="w-3.5 h-3.5"></i> {{ $car->seats }} Kursi</span>
            <span class="flex items-center gap-1"><i data-lucide="settings-2" class="w-3.5 h-3.5"></i> {{ $car->transmission }}</span>
        </div>
        <div class="mt-auto pt-4 border-t border-slate-100 flex items-center justify-between gap-2">
            <div>
                <p class="text-[11px] text-slate-400">Mulai dari</p>
                <p class="text-base font-extrabold text-slate-900">Rp {{ number_format($car->price, 0, ',', '.') }}<span class="text-xs font-normal text-slate-500">/hari</span></p>
            </div>
            <a href="{{ route('booking.create', ['car_id' => $car->id]) }}" class="px-4 py-2 rounded-xl bg-slate-900 hover:bg-brand-600 text-white text-xs font-semibold transition">Pesan</a>
        </div>
    </div>
</div>