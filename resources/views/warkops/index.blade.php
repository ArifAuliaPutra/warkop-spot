@extends('layouts.app')

@section('title', 'Eksplor Warkop')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    {{-- Hero --}}
    <div class="mb-8">
        <h1 class="text-3xl sm:text-4xl font-extrabold text-slate-900 tracking-tight">Radar Colokan & Keramaian Warkop</h1>
        <p class="mt-2 text-slate-500 max-w-2xl">Temukan warkop terdekat yang sedang sepi, punya colokan banyak, dan Wi-Fi kencang — pas untuk nugas tanpa rebutan.</p>
    </div>

    {{-- Statistik Ringkas --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-8">
        <div class="bg-white rounded-2xl border border-cardline p-5 flex items-center gap-4">
            <span class="inline-flex items-center justify-center w-11 h-11 rounded-xl bg-berry-soft text-berry-dark">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 21v-7.5a.75.75 0 01.75-.75h3a.75.75 0 01.75.75V21m-4.5 0H2.36m11.14 0H18m0 0h3.64m-1.39 0V9.349m-16.5 11.65V9.35m0 0a3.001 3.001 0 003.75-.615A2.993 2.993 0 009.75 9.75c.896 0 1.7-.393 2.25-1.016a2.993 2.993 0 002.25 1.016c.896 0 1.7-.393 2.25-1.016a3.001 3.001 0 003.75.614m-16.5 0a3.004 3.004 0 01-.621-4.72L4.318 3.44A1.5 1.5 0 015.378 3h13.243a1.5 1.5 0 011.06.44l1.19 1.189a3 3 0 01-.621 4.72m-13.5 8.65h3.75a.75.75 0 00.75-.75V13.5a.75.75 0 00-.75-.75H6.75a.75.75 0 00-.75.75v3.75c0 .414.336.75.75.75z"/></svg>
            </span>
            <div>
                <p class="text-2xl font-extrabold text-slate-900">{{ $stats['total'] }}</p>
                <p class="text-xs font-semibold text-slate-500 uppercase tracking-wide">Warkop Terdaftar</p>
            </div>
        </div>
        <div class="bg-white rounded-2xl border border-cardline p-5 flex items-center gap-4">
            <span class="inline-flex items-center justify-center w-11 h-11 rounded-xl bg-aqua-soft text-aqua-dark">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9.813 15.904L9 18.75l-.813-2.846a4.5 4.5 0 00-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 003.09-3.09L9 5.25l.813 2.846a4.5 4.5 0 003.09 3.09L15.75 12l-2.846.813a4.5 4.5 0 00-3.09 3.09z"/></svg>
            </span>
            <div>
                <p class="text-2xl font-extrabold text-slate-900">{{ $stats['sepi'] }}</p>
                <p class="text-xs font-semibold text-slate-500 uppercase tracking-wide">Sedang Sepi</p>
            </div>
        </div>
        <div class="bg-white rounded-2xl border border-cardline p-5 flex items-center gap-4">
            <span class="inline-flex items-center justify-center w-11 h-11 rounded-xl bg-amber-100 text-amber-700">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </span>
            <div>
                <p class="text-2xl font-extrabold text-slate-900">{{ $stats['laporan_hari_ini'] }}</p>
                <p class="text-xs font-semibold text-slate-500 uppercase tracking-wide">Laporan Hari Ini</p>
            </div>
        </div>
    </div>

    {{-- Filter --}}
    <form method="GET" action="{{ route('warkops.index') }}" class="bg-white rounded-2xl border border-cardline p-4 mb-8">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-3">
            <div class="md:col-span-2">
                <label for="q" class="block text-xs font-bold text-slate-500 uppercase tracking-wide mb-1">Cari Warkop</label>
                <input type="text" id="q" name="q" value="{{ request('q') }}" placeholder="Nama, area, atau alamat..."
                       class="w-full rounded-xl border border-cardline bg-surface px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-berry/40 focus:border-berry">
            </div>
            <div>
                <label for="status" class="block text-xs font-bold text-slate-500 uppercase tracking-wide mb-1">Status Keramaian</label>
                <select id="status" name="status"
                        class="w-full rounded-xl border border-cardline bg-surface px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-berry/40 focus:border-berry">
                    <option value="">Semua Status</option>
                    <option value="sepi" {{ request('status') === 'sepi' ? 'selected' : '' }}>Sepi</option>
                    <option value="sedang" {{ request('status') === 'sedang' ? 'selected' : '' }}>Sedang</option>
                    <option value="penuh" {{ request('status') === 'penuh' ? 'selected' : '' }}>Penuh</option>
                </select>
            </div>
            <div>
                <label for="facility_id" class="block text-xs font-bold text-slate-500 uppercase tracking-wide mb-1">Fasilitas</label>
                <select id="facility_id" name="facility_id"
                        class="w-full rounded-xl border border-cardline bg-surface px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-berry/40 focus:border-berry">
                    <option value="">Semua Fasilitas</option>
                    @foreach ($facilities as $facility)
                        <option value="{{ $facility->id }}" {{ (string) request('facility_id') === (string) $facility->id ? 'selected' : '' }}>{{ $facility->name }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="mt-3 flex items-center gap-3">
            <button type="submit" class="rounded-xl bg-berry text-white font-bold px-5 py-2 text-sm hover:bg-berry-dark transition">Filter</button>
            @if (request()->hasAny(['q', 'status', 'facility_id']))
                <a href="{{ route('warkops.index') }}" class="text-sm font-semibold text-slate-500 hover:text-berry">Reset Filter</a>
            @endif
        </div>
    </form>

    {{-- Kartu Warkop --}}
    @if ($warkops->isEmpty())
        <div class="bg-white rounded-2xl border border-cardline p-10 text-center">
            <p class="text-slate-500 font-medium">Tidak ada warkop yang cocok dengan pencarian/filter kamu.</p>
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-5">
            @foreach ($warkops as $warkop)
                <a href="{{ route('warkops.show', $warkop) }}" class="group bg-white rounded-2xl border border-cardline p-5 hover:shadow-md hover:border-berry/30 transition flex flex-col">
                    <div class="flex items-start justify-between gap-3 mb-3">
                        <div>
                            <h3 class="font-extrabold text-slate-900 group-hover:text-berry-dark transition">{{ $warkop->name }}</h3>
                            <p class="text-xs font-semibold text-aqua-dark mt-0.5 flex items-center gap-1">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z"/></svg>
                                {{ $warkop->area }}
                            </p>
                        </div>
                        <x-status-badge :status="$warkop->current_status" />
                    </div>

                    <p class="text-sm text-slate-500 line-clamp-2 mb-3">{{ $warkop->address }}</p>

                    <div class="flex flex-wrap gap-2 mb-3">
                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-semibold bg-aqua-soft text-aqua-dark">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 13.5l10.5-11.25L12 10.5h8.25L9.75 21.75 12 13.5H3.75z"/></svg>
                            ±{{ $warkop->outlet_estimate }} Colokan
                        </span>
                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-semibold bg-slate-100 text-slate-600">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            {{ $warkop->open_hours }}
                        </span>
                    </div>

                    <div class="flex flex-wrap gap-1.5 mb-4">
                        @forelse ($warkop->facilities->take(3) as $facility)
                            <span class="px-2 py-0.5 rounded-md text-[11px] font-semibold bg-berry-soft text-berry-dark">{{ $facility->name }}</span>
                        @empty
                            <span class="text-[11px] text-slate-400">Belum ada fasilitas tercatat</span>
                        @endforelse
                        @if ($warkop->facilities->count() > 3)
                            <span class="px-2 py-0.5 rounded-md text-[11px] font-semibold bg-slate-100 text-slate-500">+{{ $warkop->facilities->count() - 3 }}</span>
                        @endif
                    </div>

                    <div class="mt-auto pt-3 border-t border-cardline flex items-center justify-between text-xs text-slate-400">
                        <span>{{ $warkop->reports->first()?->created_at?->diffForHumans() ?? 'Belum ada laporan' }}</span>
                        <span class="font-bold text-berry group-hover:translate-x-0.5 transition-transform">Detail →</span>
                    </div>
                </a>
            @endforeach
        </div>

        <div class="mt-8">
            {{ $warkops->links() }}
        </div>
    @endif
</div>
@endsection
