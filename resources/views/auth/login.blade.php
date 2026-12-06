@extends('layouts.app')

@section('title', 'Login Admin')

@section('content')
<div class="min-h-[calc(100vh-4rem)] flex items-center justify-center px-4 py-10">
    <div class="w-full max-w-md">
        <div class="bg-white rounded-2xl border border-cardline shadow-sm p-8">
            <div class="text-center mb-6">
                <span class="inline-flex items-center justify-center w-12 h-12 rounded-2xl bg-berry text-white font-extrabold text-2xl mb-3">W</span>
                <h1 class="text-2xl font-extrabold text-slate-900">Login Admin</h1>
                <p class="text-sm text-slate-500 mt-1">Masuk untuk mengelola data warkop & fasilitas.</p>
            </div>

            <div class="mb-5 rounded-xl border border-aqua/30 bg-aqua-soft px-4 py-3 text-xs text-aqua-dark">
                <p class="font-bold mb-1">Akun Demo:</p>
                <p>Email: <span class="font-mono font-semibold">admin@warkopspot.com</span> | Password: <span class="font-mono font-semibold">password</span></p>
            </div>

            <form method="POST" action="{{ route('login.submit') }}" class="space-y-4">
                @csrf

                <div>
                    <label for="email" class="block text-sm font-semibold text-slate-700 mb-1">Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus
                           class="w-full rounded-xl border border-cardline bg-surface px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-berry/40 focus:border-berry">
                    @error('email')
                        <p class="mt-1 text-xs text-berry-dark font-medium">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password" class="block text-sm font-semibold text-slate-700 mb-1">Password</label>
                    <input type="password" id="password" name="password" required
                           class="w-full rounded-xl border border-cardline bg-surface px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-berry/40 focus:border-berry">
                    @error('password')
                        <p class="mt-1 text-xs text-berry-dark font-medium">{{ $message }}</p>
                    @enderror
                </div>

                <label class="flex items-center gap-2 text-sm text-slate-600">
                    <input type="checkbox" name="remember" class="rounded border-cardline text-berry focus:ring-berry/40">
                    Ingat saya
                </label>

                <button type="submit" class="w-full rounded-xl bg-berry text-white font-bold py-2.5 text-sm hover:bg-berry-dark transition">
                    Masuk
                </button>
            </form>

            <p class="mt-5 text-center text-sm text-slate-500">
                Belum punya akun? <a href="{{ route('register') }}" class="font-semibold text-berry hover:text-berry-dark">Daftar di sini</a>
            </p>
        </div>
    </div>
</div>
@endsection
