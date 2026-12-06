@extends('layouts.app')

@section('title', 'Kelola Fasilitas')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="mb-6">
        <h1 class="text-2xl font-display font-extrabold text-coffee-900">Kelola Fasilitas</h1>
        <p class="text-sm text-warmgray-500">Tambah atau hapus tag fasilitas yang bisa dimiliki warkop.</p>
    </div>

    <div class="bg-beige rounded-2xl border border-earth-200 p-6 mb-6 shadow-sm">
        <form method="POST" action="{{ route('admin.facilities.store') }}" class="flex flex-col sm:flex-row gap-3">
            @csrf
            <div class="flex-1">
                <input type="text" name="name" value="{{ old('name') }}" required maxlength="100" placeholder="Nama fasilitas baru, cth: Mushalla"
                       class="w-full rounded-xl border border-earth-200 bg-cream px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-coffee-400/40 focus:border-coffee-500">
                @error('name')<p class="mt-1 text-xs text-warm-700 font-medium">{{ $message }}</p>@enderror
            </div>
            <button type="submit" class="rounded-xl bg-coffee-600 text-white font-bold px-6 py-2.5 text-sm hover:bg-coffee-700 transition shadow-sm whitespace-nowrap">+ Tambah Fasilitas</button>
        </form>
    </div>

    <div class="bg-beige rounded-2xl border border-earth-200 overflow-hidden shadow-sm">
        <table class="w-full text-sm">
            <thead>
                <tr class="bg-cream text-left text-xs font-bold text-warmgray-500 uppercase tracking-wide border-b border-earth-200">
                    <th class="px-5 py-3">Nama Fasilitas</th>
                    <th class="px-5 py-3">Jumlah Warkop</th>
                    <th class="px-5 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-earth-200">
                @forelse ($facilities as $facility)
                    <tr class="hover:bg-cream/60">
                        <td class="px-5 py-3 font-bold text-coffee-800">{{ $facility->name }}</td>
                        <td class="px-5 py-3 font-semibold text-warmgray-600">{{ $facility->warkops_count }} warkop</td>
                        <td class="px-5 py-3 text-right">
                            <form method="POST" action="{{ route('admin.facilities.destroy', $facility) }}" class="inline" onsubmit="return confirm('Yakin ingin menghapus fasilitas {{ addslashes($facility->name) }}?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="rounded-lg bg-warm-100 text-warm-800 font-semibold px-3 py-1.5 text-xs hover:bg-warm-200 transition">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="px-5 py-10 text-center text-warmgray-400">Belum ada fasilitas.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
