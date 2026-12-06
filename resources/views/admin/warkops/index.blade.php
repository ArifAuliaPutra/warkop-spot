@extends('layouts.app')

@section('title', 'Kelola Warkop')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="flex flex-wrap items-center justify-between gap-3 mb-6">
        <div>
            <h1 class="text-2xl font-extrabold text-slate-900">Kelola Warkop</h1>
            <p class="text-sm text-slate-500">Daftar seluruh warkop terdaftar di WarkopSpot.</p>
        </div>
        <a href="{{ route('admin.warkops.create') }}" class="rounded-xl bg-berry text-white font-bold px-5 py-2.5 text-sm hover:bg-berry-dark transition">+ Tambah Warkop</a>
    </div>

    <div class="bg-white rounded-2xl border border-cardline overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="bg-surface text-left text-xs font-bold text-slate-500 uppercase tracking-wide border-b border-cardline">
                        <th class="px-5 py-3">Warkop</th>
                        <th class="px-5 py-3">Area</th>
                        <th class="px-5 py-3">Status</th>
                        <th class="px-5 py-3">Colokan</th>
                        <th class="px-5 py-3">Fasilitas</th>
                        <th class="px-5 py-3">Laporan</th>
                        <th class="px-5 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-cardline">
                    @forelse ($warkops as $warkop)
                        <tr class="hover:bg-surface/60">
                            <td class="px-5 py-3">
                                <p class="font-bold text-slate-800">{{ $warkop->name }}</p>
                                <p class="text-xs text-slate-400">{{ $warkop->address }}</p>
                            </td>
                            <td class="px-5 py-3 font-medium text-slate-600">{{ $warkop->area }}</td>
                            <td class="px-5 py-3"><x-status-badge :status="$warkop->current_status" /></td>
                            <td class="px-5 py-3 font-semibold text-slate-600">±{{ $warkop->outlet_estimate }}</td>
                            <td class="px-5 py-3">
                                <div class="flex flex-wrap gap-1">
                                    @forelse ($warkop->facilities->take(3) as $facility)
                                        <span class="px-2 py-0.5 rounded-md text-[11px] font-semibold bg-aqua-soft text-aqua-dark">{{ $facility->name }}</span>
                                    @empty
                                        <span class="text-xs text-slate-400">—</span>
                                    @endforelse
                                    @if ($warkop->facilities->count() > 3)
                                        <span class="px-2 py-0.5 rounded-md text-[11px] font-semibold bg-slate-100 text-slate-500">+{{ $warkop->facilities->count() - 3 }}</span>
                                    @endif
                                </div>
                            </td>
                            <td class="px-5 py-3 font-semibold text-slate-600">{{ $warkop->reports->count() }}</td>
                            <td class="px-5 py-3">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('admin.warkops.edit', $warkop) }}" class="rounded-lg bg-aqua-soft text-aqua-dark font-semibold px-3 py-1.5 text-xs hover:bg-aqua hover:text-white transition">Edit</a>
                                    <form method="POST" action="{{ route('admin.warkops.destroy', $warkop) }}" onsubmit="return confirm('Yakin ingin menghapus {{ addslashes($warkop->name) }}? Tindakan ini tidak dapat dibatalkan.');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="rounded-lg bg-berry-soft text-berry-dark font-semibold px-3 py-1.5 text-xs hover:bg-berry hover:text-white transition">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-5 py-10 text-center text-slate-400">Belum ada warkop. Klik "Tambah Warkop" untuk memulai.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
