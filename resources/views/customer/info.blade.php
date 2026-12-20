@extends('layouts.app')
@section('title', 'Informasi — NusaDrive')

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-12 space-y-8">
    <div class="bg-white p-8 rounded-2xl border border-slate-200/80 shadow-sm">
        <h2 class="text-2xl font-extrabold text-slate-900 mb-3">Tentang Kami</h2>
        <p class="text-slate-600 text-sm leading-relaxed">
            NusaDrive adalah penyedia layanan rental mobil modern yang mengutamakan kenyamanan, keamanan, dan transparansi harga. Berdiri sejak 2019, kami melayani perjalanan bisnis, wisata keluarga, hingga antar-jemput bandara.
        </p>
    </div>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="bg-white p-6 rounded-2xl border border-slate-200/80 shadow-sm">
            <h3 class="font-bold text-slate-900 mb-3">Syarat & Ketentuan</h3>
            <ul class="text-sm text-slate-600 space-y-2 list-disc list-inside">
                <li>Memiliki KTP & SIM A aktif (untuk lepas kunci).</li>
                <li>Pembayaran DP minimal 30% untuk mengamankan jadwal.</li>
                <li>Pembatalan H-1 dikenakan potongan sesuai kebijakan.</li>
                <li>Keterlambatan pengembalian dikenakan denda per jam.</li>
            </ul>
        </div>
        <div class="bg-white p-6 rounded-2xl border border-slate-200/80 shadow-sm">
            <h3 class="font-bold text-slate-900 mb-3">Kontak & Lokasi</h3>
            <p class="text-sm text-slate-600 mb-2"><strong>Alamat:</strong> Jl. Soekarno Hatta No. 88, Malang</p>
            <p class="text-sm text-slate-600 mb-2"><strong>WhatsApp:</strong> 0812-3456-7890</p>
            <p class="text-sm text-slate-600"><strong>Email:</strong> halo@nusadrive.id</p>
        </div>
    </div>
</div>
@endsection