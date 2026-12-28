
@extends('layouts.app')

@section('title', 'Daftar — RentDrive')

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
    <div class="rd-auth-photo"><img data-parallax src="{{ asset('images/register.jpg') }}" alt=""></div>
    <div class="rd-auth-form w-full max-w-lg">

        <div class="text-center mb-8">
            <div class="w-14 h-14 mx-auto rounded-2xl bg-accent-600 text-white flex items-center justify-center mb-4">
                <i data-lucide="user-plus" class="w-7 h-7"></i>
            </div>
            <h1 class="text-2xl font-extrabold text-ink-900">Buat Akun</h1>
            <p class="text-sm text-ink-500 mt-2">Daftar dan mulai perjalanan bersama RentDrive.</p>
        </div>

        @if ($errors->any())
            <div class="mb-5 p-3 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-sm">
                <ul class="list-disc list-inside space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('register.process') }}" method="POST" class="space-y-4">
            @csrf

            <div>
                <label for="name" class="block text-sm font-semibold text-ink-700 mb-2">Nama Lengkap</label>
                <input
                    type="text"
                    id="name"
                    name="name"
                    value="{{ old('name') }}"
                    placeholder="Masukkan nama lengkap"
                    autocomplete="name"
                    required
                    class="w-full px-4 py-3 rounded-xl border border-ink-200 outline-none focus:border-accent-500 focus:ring-4 focus:ring-accent-500/10 transition"
                >
            </div>

            <div>
                <label for="email" class="block text-sm font-semibold text-ink-700 mb-2">Email</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    value="{{ old('email') }}"
                    placeholder="contoh@email.com"
                    autocomplete="email"
                    required
                    class="w-full px-4 py-3 rounded-xl border border-ink-200 outline-none focus:border-accent-500 focus:ring-4 focus:ring-accent-500/10 transition"
                >
            </div>

            <div>
                <label for="phone" class="block text-sm font-semibold text-ink-700 mb-2">Nomor Telepon</label>
                <input
                    type="tel"
                    id="phone"
                    name="phone"
                    value="{{ old('phone') }}"
                    placeholder="08xxxxxxxxxx"
                    autocomplete="tel"
                    class="w-full px-4 py-3 rounded-xl border border-ink-200 outline-none focus:border-accent-500 focus:ring-4 focus:ring-accent-500/10 transition"
                >
            </div>

            <div>
                <label for="password" class="block text-sm font-semibold text-ink-700 mb-2">Password</label>
                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Minimal 8 karakter"
                    autocomplete="new-password"
                    required
                    class="w-full px-4 py-3 rounded-xl border border-ink-200 outline-none focus:border-accent-500 focus:ring-4 focus:ring-accent-500/10 transition"
                >
            </div>

            <div>
                <label for="password_confirmation" class="block text-sm font-semibold text-ink-700 mb-2">Konfirmasi Password</label>
                <input
                    type="password"
                    id="password_confirmation"
                    name="password_confirmation"
                    placeholder="Ulangi password"
                    autocomplete="new-password"
                    required
                    class="w-full px-4 py-3 rounded-xl border border-ink-200 outline-none focus:border-accent-500 focus:ring-4 focus:ring-accent-500/10 transition"
                >
            </div>

            <button
                type="submit"
                class="w-full py-3 rounded-xl bg-accent-600 hover:bg-accent-700 text-white font-bold transition shadow-lg shadow-accent-600/20"
            >
                Daftar Sekarang
            </button>
        </form>

        <p class="text-center text-sm text-ink-500 mt-7">
            Sudah punya akun?
            <a href="{{ route('login') }}" class="font-bold text-accent-600 hover:text-accent-700">Login di sini</a>
        </p>
    </div>
</section>
@endsection
