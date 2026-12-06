@extends('layouts.app')

@section('title', 'Daftar Akun')

@section('content')
<div class="min-h-[calc(100vh-8rem)] flex items-center justify-center px-4 py-10">
    <div class="w-full max-w-md">
        <div class="bg-beige rounded-2xl border border-earth-200 shadow-lg p-8">
            <div class="text-center mb-6">
                <img src="{{ asset('images/Logo WarkopSpot_ Kopi dan Peta Lokasi.png') }}" alt="WarkopSpot Logo" class="w-16 h-16 mx-auto mb-3 object-contain drop-shadow-sm">
                <h1 class="text-2xl font-display font-extrabold text-coffee-900">Daftar Akun</h1>
                <p class="text-sm text-warmgray-500 mt-1">Buat akun untuk mengelola data warkop.</p>
            </div>

            <form method="POST" action="{{ route('register.submit') }}" class="space-y-4">
                @csrf

                <div>
                    <label for="name" class="block text-sm font-semibold text-coffee-800 mb-1">Nama Lengkap</label>
                    <input type="text" id="name" name="name" value="{{ old('name') }}" required autofocus
                           class="w-full rounded-xl border border-earth-200 bg-cream px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-coffee-400/40 focus:border-coffee-500">
                    @error('name')
                        <p class="mt-1 text-xs text-warm-700 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="email" class="block text-sm font-semibold text-coffee-800 mb-1">Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" required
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

                <div>
                    <label for="password_confirmation" class="block text-sm font-semibold text-coffee-800 mb-1">Konfirmasi Password</label>
                    <input type="password" id="password_confirmation" name="password_confirmation" required
                           class="w-full rounded-xl border border-earth-200 bg-cream px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-coffee-400/40 focus:border-coffee-500">
                </div>

                <button type="submit" class="w-full rounded-xl bg-warm-500 text-white font-bold py-2.5 text-sm hover:bg-warm-600 transition shadow-sm">
                    Buat Akun
                </button>
            </form>

            <p class="mt-5 text-center text-sm text-warmgray-500">
                Sudah punya akun? <a href="{{ route('login') }}" class="font-semibold text-warm-600 hover:text-warm-700">Login di sini</a>
            </p>
        </div>
    </div>
</div>
@endsection
