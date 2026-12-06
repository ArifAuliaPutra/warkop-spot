@extends('layouts.app')

@section('title', 'Daftar Akun')

@section('content')
<div class="min-h-[calc(100vh-4rem)] flex items-center justify-center px-4 py-10">
    <div class="w-full max-w-md">
        <div class="bg-white rounded-2xl border border-cardline shadow-sm p-8">
            <div class="text-center mb-6">
                <span class="inline-flex items-center justify-center w-12 h-12 rounded-2xl bg-aqua text-white font-extrabold text-2xl mb-3">W</span>
                <h1 class="text-2xl font-extrabold text-slate-900">Daftar Akun</h1>
                <p class="text-sm text-slate-500 mt-1">Buat akun untuk mengelola data warkop.</p>
            </div>

            <form method="POST" action="{{ route('register.submit') }}" class="space-y-4">
                @csrf

                <div>
                    <label for="name" class="block text-sm font-semibold text-slate-700 mb-1">Nama Lengkap</label>
                    <input type="text" id="name" name="name" value="{{ old('name') }}" required autofocus
                           class="w-full rounded-xl border border-cardline bg-surface px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-berry/40 focus:border-berry">
                    @error('name')
                        <p class="mt-1 text-xs text-berry-dark font-medium">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="email" class="block text-sm font-semibold text-slate-700 mb-1">Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" required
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

                <div>
                    <label for="password_confirmation" class="block text-sm font-semibold text-slate-700 mb-1">Konfirmasi Password</label>
                    <input type="password" id="password_confirmation" name="password_confirmation" required
                           class="w-full rounded-xl border border-cardline bg-surface px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-berry/40 focus:border-berry">
                </div>

                <button type="submit" class="w-full rounded-xl bg-aqua text-white font-bold py-2.5 text-sm hover:bg-aqua-dark transition">
                    Buat Akun
                </button>
            </form>

            <p class="mt-5 text-center text-sm text-slate-500">
                Sudah punya akun? <a href="{{ route('login') }}" class="font-semibold text-berry hover:text-berry-dark">Login di sini</a>
            </p>
        </div>
    </div>
</div>
@endsection
