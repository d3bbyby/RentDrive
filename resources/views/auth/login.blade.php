
@extends('layouts.app')

@section('title', 'Login — RentDrive')

@section('content')
<section class="min-h-[75vh] flex items-center justify-center px-4 py-16 bg-slate-50">
    <div class="w-full max-w-md bg-white rounded-3xl border border-slate-200 shadow-xl shadow-slate-200/50 p-8 sm:p-10">

        <div class="text-center mb-8">
            <div class="w-14 h-14 mx-auto rounded-2xl bg-blue-600 text-white flex items-center justify-center mb-4">
                <i data-lucide="car-front" class="w-7 h-7"></i>
            </div>
            <h1 class="text-2xl font-extrabold text-slate-900">Selamat Datang!</h1>
            <p class="text-sm text-slate-500 mt-2">Login ke akun RentDrive kamu.</p>
        </div>

        @if ($errors->any())
            <div class="mb-5 p-3 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-sm">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('login.process') }}" method="POST" class="space-y-5">
            @csrf

            <div>
                <label for="email" class="block text-sm font-semibold text-slate-700 mb-2">Email</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    value="{{ old('email') }}"
                    placeholder="Masukkan email kamu"
                    autocomplete="email"
                    required
                    class="w-full px-4 py-3 rounded-xl border border-slate-200 outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 transition"
                >
            </div>

            <div>
                <label for="password" class="block text-sm font-semibold text-slate-700 mb-2">Password</label>
                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Masukkan password"
                    autocomplete="current-password"
                    required
                    class="w-full px-4 py-3 rounded-xl border border-slate-200 outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 transition"
                >
            </div>

            <button
                type="submit"
                class="w-full py-3 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-bold transition shadow-lg shadow-blue-600/20"
            >
                Login
            </button>
        </form>

        <p class="text-center text-sm text-slate-500 mt-7">
            Belum punya akun?
            <a href="{{ route('register') }}" class="font-bold text-blue-600 hover:text-blue-700">Daftar sekarang</a>
        </p>
    </div>
</section>
@endsection
