@extends('layouts.app')

@section('title', 'Edit Warkop')

@section('content')
<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <a href="{{ route('admin.warkops.index') }}" class="inline-flex items-center gap-1 text-sm font-semibold text-warmgray-500 hover:text-coffee-600 mb-4">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5"/></svg>
        Kembali ke Kelola Warkop
    </a>

    <div class="bg-beige rounded-2xl border border-earth-200 p-6 sm:p-8">
        <h1 class="text-2xl font-display font-extrabold text-coffee-900 mb-6">Edit Warkop — {{ $warkop->name }}</h1>

        <form method="POST" action="{{ route('admin.warkops.update', $warkop) }}" class="space-y-6">
            @csrf
            @method('PUT')
            @include('admin.warkops._form', ['facilities' => $facilities, 'warkop' => $warkop])

            <div class="flex items-center gap-3 pt-2">
                <button type="submit" class="rounded-xl bg-coffee-600 text-white font-bold px-6 py-2.5 text-sm hover:bg-coffee-700 transition">Simpan Perubahan</button>
                <a href="{{ route('admin.warkops.index') }}" class="rounded-xl bg-earth-100 text-earth-700 font-semibold px-6 py-2.5 text-sm hover:bg-earth-200 transition">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
