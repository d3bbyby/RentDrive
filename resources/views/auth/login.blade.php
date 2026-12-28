
@extends('layouts.app')

@section('title', 'Login — RentDrive')

@section('content')
<style>
    /* Perapihan frame foto halaman autentikasi */
    .rd-auth .rd-auth-photo {
        position: relative;
        width: 100%;
        height: clamp(420px, 72vh, 720px);
        min-height: 0;
        overflow: hidden;
        border-radius: 28px;
        isolation: isolate;
        background: #e8e0d5;
    }

    .rd-auth .rd-auth-photo img {
        display: block;
        width: 100%;
        height: 100%;
        min-height: 0;
        object-fit: cover;
        object-position: center;
        border-radius: inherit;
    }

    @media (max-width: 767px) {
        .rd-auth .rd-auth-photo {
            height: clamp(220px, 34vh, 320px);
            border-radius: 20px;
        }
    }
</style>
<section class="rd-auth">
    <div class="rd-auth-photo"><img data-parallax src="{{ asset('images/bg.jpg') }}" alt=""></div>
    <div class="rd-auth-form w-full max-w-md">

        <div class="text-center mb-8">
            <div class="w-14 h-14 mx-auto rounded-2xl bg-accent-600 text-white flex items-center justify-center mb-4">
                <i data-lucide="car-front" class="w-7 h-7"></i>
            </div>
            <h1 class="text-2xl font-extrabold text-ink-900">Selamat Datang!</h1>
            <p class="text-sm text-ink-500 mt-2">Login ke akun RentDrive kamu.</p>
        </div>

        @if ($errors->any())
            <div class="mb-5 p-3 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-sm">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('login.process') }}" method="POST" class="space-y-5">
            @csrf

            <div>
                <label for="email" class="block text-sm font-semibold text-ink-700 mb-2">Email</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    value="{{ old('email') }}"
                    placeholder="Masukkan email kamu"
                    autocomplete="email"
                    required
                    class="w-full px-4 py-3 rounded-xl border border-ink-200 outline-none focus:border-accent-500 focus:ring-4 focus:ring-accent-500/10 transition"
                >
            </div>

            <div>
                <label for="password" class="block text-sm font-semibold text-ink-700 mb-2">Password</label>
                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Masukkan password"
                    autocomplete="current-password"
                    required
                    class="w-full px-4 py-3 rounded-xl border border-ink-200 outline-none focus:border-accent-500 focus:ring-4 focus:ring-accent-500/10 transition"
                >
            </div>

            <button
                type="submit"
                class="w-full py-3 rounded-xl bg-accent-600 hover:bg-accent-700 text-white font-bold transition shadow-lg shadow-accent-600/20"
            >
                Login
            </button>
        </form>

        <p class="text-center text-sm text-ink-500 mt-7">
            Belum punya akun?
            <a href="{{ route('register') }}" class="font-bold text-accent-600 hover:text-accent-700">Daftar sekarang</a>
        </p>
    </div>
</section>
@endsection
