@extends('layouts.app')

@section('title', 'Masuk ke Akun')

@section('content')
<div class="min-h-[calc(100vh-8rem)] flex items-center justify-center px-4 py-10">
    <div class="w-full max-w-md">
        <div class="bg-beige rounded-2xl border border-earth-200 shadow-lg p-8">
            <div class="text-center mb-6">
                <img src="{{ asset('images/Logo WarkopSpot_ Kopi dan Peta Lokasi.png') }}" alt="WarkopSpot Logo" class="w-16 h-16 mx-auto mb-3 object-contain drop-shadow-sm">
                <h1 class="text-2xl font-display font-extrabold text-coffee-900">Masuk ke Akun</h1>
                <p class="text-sm text-warmgray-500 mt-1">Masuk untuk mengakses halaman kelola data warkop dan fasilitas.</p>
            </div>

            <div class="mb-5 rounded-xl border border-coffee-300/30 bg-coffee-50 px-4 py-3 text-xs text-coffee-800">
                <p class="font-bold mb-1">Akun Demo:</p>
                <p>Email: <span class="font-mono font-semibold">admin@warkopspot.com</span> | Password: <span class="font-mono font-semibold">password</span></p>
            </div>

            <form method="POST" action="{{ route('login.submit') }}" class="space-y-4">
                @csrf

                <div>
                    <label for="email" class="block text-sm font-semibold text-coffee-800 mb-1">Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus
                           class="w-full rounded-xl border border-earth-200 bg-cream px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-coffee-400/40 focus:border-coffee-500">
                    @error('email')
                        <p class="mt-1 text-xs text-warm-700 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password" class="block text-sm font-semibold text-coffee-800 mb-1">Password</label>
                    <input type="password" id="password" name="password" required
                           class="w-full rounded-xl border border-earth-200 bg-cream px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-coffee-400/40 focus:border-coffee-500">
                    @error('password')
                        <p class="mt-1 text-xs text-warm-700 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                <label class="flex items-center gap-2 text-sm text-warmgray-600">
                    <input type="checkbox" name="remember" class="rounded border-earth-200 text-coffee-600 focus:ring-coffee-400/40">
                    Ingat saya
                </label>

                <button type="submit" class="w-full rounded-xl bg-coffee-600 text-white font-bold py-2.5 text-sm hover:bg-coffee-700 transition shadow-sm">
                    Masuk
                </button>
            </form>

            <p class="mt-5 text-center text-sm text-warmgray-500">
                Belum punya akun? <a href="{{ route('register') }}" class="font-semibold text-warm-600 hover:text-warm-700">Daftar di sini</a>
            </p>
        </div>
    </div>
</div>
@endsection
