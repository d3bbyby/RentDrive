@extends('layouts.admin')
@section('title', 'Pelanggan — RentDrive Admin')
@section('page_title', 'Data Pelanggan')
@section('content')
<div class="max-w-7xl mx-auto space-y-6">
    <div><p class="text-xs font-bold uppercase tracking-[.18em] text-blue-600">Relasi akun & transaksi</p><h2 class="text-2xl font-extrabold text-slate-900 mt-1">Pelanggan RentDrive</h2><p class="text-sm text-slate-500 mt-1">Daftar akun customer dan pesan yang dikirim melalui halaman informasi.</p></div>
    <section class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-100"><h3 class="font-bold">Akun pelanggan</h3></div>
        <div class="overflow-x-auto"><table class="w-full text-sm text-left"><thead class="bg-slate-50 text-xs uppercase text-slate-500"><tr><th class="px-5 py-3">Nama</th><th class="px-5 py-3">Email</th><th class="px-5 py-3">Telepon</th><th class="px-5 py-3">Total booking</th><th class="px-5 py-3">Bergabung</th></tr></thead><tbody class="divide-y divide-slate-100">
        @forelse($pelanggan as $customer)<tr><td class="px-5 py-4 font-bold text-slate-800">{{ $customer->name }}</td><td class="px-5 py-4 text-slate-600">{{ $customer->email }}</td><td class="px-5 py-4 text-slate-600">{{ $customer->phone ?? '—' }}</td><td class="px-5 py-4"><span class="rounded-full bg-blue-50 text-blue-700 px-2.5 py-1 text-xs font-bold">{{ $customer->penyewaan_count }}</span></td><td class="px-5 py-4 text-slate-500">{{ optional($customer->created_at)->format('d M Y') }}</td></tr>
        @empty<tr><td colspan="5" class="px-5 py-10 text-center text-slate-400">Belum ada akun pelanggan.</td></tr>@endforelse
        </tbody></table></div>
    </section>
    <section class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-100"><h3 class="font-bold">Pesan masuk</h3><p class="text-xs text-slate-500 mt-1">Pesan kontak yang dikirim customer.</p></div>
        <div class="divide-y divide-slate-100">
            @forelse($pesanKontak as $message)<article class="p-5 flex flex-col sm:flex-row sm:items-start justify-between gap-4"><div class="min-w-0"><div class="flex items-center gap-2"><h4 class="font-bold text-slate-900">{{ $message->nama }}</h4><span class="text-[10px] px-2 py-1 rounded-full {{ $message->is_read ? 'bg-slate-100 text-slate-500' : 'bg-amber-50 text-amber-700' }}">{{ $message->is_read ? 'Sudah dibaca' : 'Belum dibaca' }}</span></div><p class="text-xs text-slate-500 mt-1">{{ $message->email }} · {{ optional($message->created_at)->format('d M Y H:i') }}</p><p class="text-xs font-bold text-blue-700 mt-3">{{ $message->subjek ?? "Pertanyaan Umum" }}</p><p class="text-sm text-slate-700 mt-1 whitespace-pre-line">{{ $message->pesan }}</p></div>@unless($message->is_read)<form method="POST" action="{{ route('admin.contact.read',$message) }}">@csrf @method('PATCH')<button class="shrink-0 rounded-lg bg-blue-600 text-white px-3 py-2 text-xs font-bold">Tandai dibaca</button></form>@endunless</article>
            @empty<div class="p-10 text-center text-sm text-slate-400">Belum ada pesan masuk.</div>@endforelse
        </div>
    </section>
</div>
@endsection
