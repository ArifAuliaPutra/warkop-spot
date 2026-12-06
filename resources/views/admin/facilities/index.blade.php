@extends('layouts.app')

@section('title', 'Kelola Fasilitas')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="mb-6">
        <h1 class="text-2xl font-extrabold text-slate-900">Kelola Fasilitas</h1>
        <p class="text-sm text-slate-500">Tambah atau hapus tag fasilitas yang bisa dimiliki warkop.</p>
    </div>

    <div class="bg-white rounded-2xl border border-cardline p-6 mb-6">
        <form method="POST" action="{{ route('admin.facilities.store') }}" class="flex flex-col sm:flex-row gap-3">
            @csrf
            <div class="flex-1">
                <input type="text" name="name" value="{{ old('name') }}" required maxlength="100" placeholder="Nama fasilitas baru, cth: Mushalla"
                       class="w-full rounded-xl border border-cardline bg-surface px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-aqua/50 focus:border-aqua">
                @error('name')<p class="mt-1 text-xs text-berry-dark font-medium">{{ $message }}</p>@enderror
            </div>
            <button type="submit" class="rounded-xl bg-aqua text-white font-bold px-6 py-2.5 text-sm hover:bg-aqua-dark transition whitespace-nowrap">+ Tambah Fasilitas</button>
        </form>
    </div>

    <div class="bg-white rounded-2xl border border-cardline overflow-hidden">
        <table class="w-full text-sm">
            <thead>
                <tr class="bg-surface text-left text-xs font-bold text-slate-500 uppercase tracking-wide border-b border-cardline">
                    <th class="px-5 py-3">Nama Fasilitas</th>
                    <th class="px-5 py-3">Jumlah Warkop</th>
                    <th class="px-5 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-cardline">
                @forelse ($facilities as $facility)
                    <tr class="hover:bg-surface/60">
                        <td class="px-5 py-3 font-bold text-slate-800">{{ $facility->name }}</td>
                        <td class="px-5 py-3 font-semibold text-slate-600">{{ $facility->warkops_count }} warkop</td>
                        <td class="px-5 py-3 text-right">
                            <form method="POST" action="{{ route('admin.facilities.destroy', $facility) }}" class="inline" onsubmit="return confirm('Yakin ingin menghapus fasilitas {{ addslashes($facility->name) }}?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="rounded-lg bg-berry-soft text-berry-dark font-semibold px-3 py-1.5 text-xs hover:bg-berry hover:text-white transition">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="px-5 py-10 text-center text-slate-400">Belum ada fasilitas.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
