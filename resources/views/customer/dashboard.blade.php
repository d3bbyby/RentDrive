
@extends('layouts.app')

@section('title', 'Dashboard — RentDrive')

@section('content')
@php
    $bookingList = collect($bookings);
    $bookingCount = $bookingList->count();
    $totalBooking = $bookingList->sum('total');
@endphp

<div class="bg-slate-50 min-h-screen">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

        {{-- Welcome Section --}}
        <section class="relative overflow-hidden rounded-3xl bg-slate-900 text-white p-7 sm:p-10 mb-8">
            <div class="relative z-10 max-w-2xl">
                <span class="text-blue-300 text-sm font-bold tracking-wider uppercase">
                    Customer Dashboard
                </span>

                <h1 class="text-3xl sm:text-4xl font-extrabold mt-3">
                    Halo, {{ Auth::user()->name }}!
                </h1>

                <p class="text-slate-300 mt-3 leading-relaxed">
                    Selamat datang kembali di RentDrive.
                    Pantau penyewaan dan temukan kendaraan untuk perjalanan berikutnya.
                </p>

                <div class="flex flex-wrap gap-3 mt-7">
                    <a href="{{ route('booking.create') }}"
                       class="inline-flex items-center gap-2 px-5 py-3 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-sm font-bold transition">
                        <i data-lucide="calendar-plus" class="w-4 h-4"></i>
                        Booking Mobil
                    </a>

                    <a href="{{ route('catalog') }}"
                       class="inline-flex items-center gap-2 px-5 py-3 rounded-xl bg-white/10 hover:bg-white/20 text-white text-sm font-bold transition">
                        <i data-lucide="car-front" class="w-4 h-4"></i>
                        Jelajahi Armada
                    </a>
                </div>
            </div>

            <div class="absolute -right-12 -bottom-24 opacity-10">
                <i data-lucide="car-front" class="w-80 h-80"></i>
            </div>
        </section>

        {{-- Statistics --}}
        <section class="grid grid-cols-1 sm:grid-cols-2 gap-5 mb-10">
            <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-sm">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-semibold text-slate-500">
                            Total Penyewaan
                        </p>
                        <h2 class="text-3xl font-extrabold text-slate-900 mt-2">
                            {{ $bookingCount }}
                        </h2>
                        <p class="text-xs text-slate-400 mt-1">
                            Seluruh booking akun kamu
                        </p>
                    </div>

                    <div class="w-12 h-12 rounded-2xl bg-blue-50 text-blue-600 flex items-center justify-center">
                        <i data-lucide="calendar-check" class="w-6 h-6"></i>
                    </div>
                </div>
            </div>

            <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-sm">
                <div class="flex items-center justify-between gap-3">
                    <div>
                        <p class="text-sm font-semibold text-slate-500">
                            Total Nilai Penyewaan
                        </p>
                        <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 mt-2">
                            Rp {{ number_format($totalBooking, 0, ',', '.') }}
                        </h2>
                        <p class="text-xs text-slate-400 mt-1">
                            Akumulasi nilai seluruh booking
                        </p>
                    </div>

                    <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0">
                        <i data-lucide="wallet" class="w-6 h-6"></i>
                    </div>
                </div>
            </div>
        </section>

        {{-- Booking History --}}
        <section>
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-3 mb-5">
                <div>
                    <span class="text-xs font-bold uppercase tracking-wider text-blue-600">
                        Aktivitas Akun
                    </span>
                    <h2 class="text-2xl font-extrabold text-slate-900 mt-1">
                        Riwayat Penyewaan
                    </h2>
                    <p class="text-sm text-slate-500 mt-1">
                        Pantau informasi seluruh penyewaan mobil kamu.
                    </p>
                </div>

                <span class="text-sm font-semibold text-slate-500">
                    {{ $bookingCount }} Booking
                </span>
            </div>

            <div class="space-y-4">
                @forelse($bookings as $b)
                    <div class="bg-white p-5 sm:p-6 rounded-2xl border border-slate-200 shadow-sm hover:shadow-md transition">
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-5">
                            <div class="flex items-start gap-4">
                                <div class="w-12 h-12 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center shrink-0">
                                    <i data-lucide="car-front" class="w-6 h-6"></i>
                                </div>

                                <div>
                                    <div class="flex flex-wrap items-center gap-2">
                                        <span class="text-xs font-bold text-slate-400">
                                            {{ $b->id }}
                                        </span>

                                        <span class="px-2.5 py-1 rounded-full text-[11px] font-bold bg-indigo-50 text-indigo-700 border border-indigo-200">
                                            {{ $b->status }}
                                        </span>
                                    </div>

                                    <h3 class="font-extrabold text-slate-900 mt-2">
                                        {{ $b->carName }}
                                    </h3>

                                    <p class="text-xs text-slate-500 mt-1">
                                        {{ $b->start }} s/d {{ $b->end }}
                                    </p>

                                    <div class="flex flex-wrap gap-x-4 gap-y-2 mt-3 text-xs text-slate-500">
                                        <span class="flex items-center gap-1.5">
                                            <i data-lucide="calendar-days" class="w-3.5 h-3.5"></i>
                                            {{ $b->days }} hari
                                        </span>

                                        <span class="flex items-center gap-1.5">
                                            <i data-lucide="credit-card" class="w-3.5 h-3.5"></i>
                                            {{ $b->paymentMethod }}
                                        </span>
                                    </div>
                                </div>
                            </div>

                            <div class="sm:text-right sm:border-l sm:border-slate-100 sm:pl-6">
                                <p class="text-xs text-slate-400 font-semibold">
                                    Total Penyewaan
                                </p>
                                <p class="text-xl font-extrabold text-slate-900 mt-1">
                                    Rp {{ number_format($b->total, 0, ',', '.') }}
                                </p>
                                <p class="text-xs text-slate-500 mt-1">
                                    DP: Rp {{ number_format($b->dp, 0, ',', '.') }}
                                </p>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="bg-white border border-slate-200 rounded-2xl p-10 text-center">
                        <div class="w-16 h-16 mx-auto rounded-2xl bg-slate-100 text-slate-400 flex items-center justify-center">
                            <i data-lucide="calendar-x" class="w-8 h-8"></i>
                        </div>

                        <h3 class="font-bold text-slate-900 mt-5">
                            Belum Ada Penyewaan
                        </h3>

                        <p class="text-sm text-slate-500 mt-2 max-w-sm mx-auto">
                            Kamu belum memiliki riwayat booking.
                            Yuk, temukan mobil yang cocok untuk perjalananmu.
                        </p>

                        <a href="{{ route('catalog') }}"
                           class="inline-flex items-center gap-2 mt-6 px-5 py-3 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-sm font-bold transition">
                            Jelajahi Mobil
                            <i data-lucide="arrow-right" class="w-4 h-4"></i>
                        </a>
                    </div>
                @endforelse
            </div>
        </section>

        {{-- Bottom CTA --}}
        <section class="mt-10 rounded-2xl border border-blue-100 bg-blue-50 p-6 sm:p-8 flex flex-col sm:flex-row sm:items-center justify-between gap-5">
            <div>
                <h3 class="text-lg font-extrabold text-slate-900">
                    Punya rencana perjalanan berikutnya?
                </h3>
                <p class="text-sm text-slate-600 mt-1">
                    Temukan kendaraan yang sesuai dengan kebutuhanmu di RentDrive.
                </p>
            </div>

            <a href="{{ route('catalog') }}"
               class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-sm font-bold transition shrink-0">
                Lihat Katalog
                <i data-lucide="arrow-up-right" class="w-4 h-4"></i>
            </a>
        </section>

    </div>
</div>
@endsection
