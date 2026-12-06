@extends('layouts.app')

@section('title', $warkop->name)

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <a href="{{ route('warkops.index') }}" class="inline-flex items-center gap-1 text-sm font-semibold text-warmgray-500 hover:text-coffee-600 mb-4">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5"/></svg>
        Kembali ke Eksplor
    </a>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- Kolom Kiri: Profil --}}
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-beige rounded-2xl border border-earth-200 p-6 shadow-sm">
                <div class="flex flex-wrap items-start justify-between gap-4 mb-4">
                    <div>
                        <h1 class="text-2xl font-display font-extrabold text-coffee-900">{{ $warkop->name }}</h1>
                        <p class="text-sm font-semibold text-coffee-600 mt-1 flex items-center gap-1">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z"/></svg>
                            {{ $warkop->area }} — {{ $warkop->address }}
                        </p>
                    </div>
                    <x-status-badge :status="$warkop->current_status" class="text-sm px-3 py-1.5" />
                </div>

                <div class="grid grid-cols-2 sm:grid-cols-3 gap-3 mb-5">
                    <div class="rounded-xl bg-coffee-100 px-4 py-3">
                        <p class="text-xs font-bold text-coffee-800 uppercase tracking-wide">Estimasi Colokan</p>
                        <p class="text-xl font-display font-extrabold text-coffee-900">±{{ $warkop->outlet_estimate }}</p>
                    </div>
                    <div class="rounded-xl bg-warm-100 px-4 py-3">
                        <p class="text-xs font-bold text-warm-800 uppercase tracking-wide">Jam Buka</p>
                        <p class="text-xl font-display font-extrabold text-coffee-900">{{ $warkop->open_hours }}</p>
                    </div>
                    <div class="rounded-xl bg-earth-100 px-4 py-3 col-span-2 sm:col-span-1">
                        <p class="text-xs font-bold text-earth-800 uppercase tracking-wide">Update Terakhir</p>
                        <p class="text-sm font-bold text-earth-700">{{ $warkop->reports->first()?->created_at?->diffForHumans() ?? 'Belum ada laporan' }}</p>
                    </div>
                </div>

                <div>
                    <p class="text-xs font-bold text-warmgray-500 uppercase tracking-wide mb-2">Fasilitas</p>
                    <div class="flex flex-wrap gap-2">
                        @forelse ($warkop->facilities as $facility)
                            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-semibold bg-sage-100 text-sage-800 border border-sage-300">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                {{ $facility->name }}
                            </span>
                        @empty
                            <span class="text-sm text-warmgray-400">Belum ada fasilitas tercatat untuk warkop ini.</span>
                        @endforelse
                    </div>
                </div>
            </div>

            {{-- Timeline Laporan --}}
            <div class="bg-beige rounded-2xl border border-earth-200 p-6 shadow-sm">
                <h2 class="text-lg font-display font-extrabold text-coffee-900 mb-4">Riwayat Laporan Pengunjung</h2>
                @if ($warkop->reports->isEmpty())
                    <p class="text-sm text-warmgray-400">Belum ada laporan. Jadilah yang pertama melapor!</p>
                @else
                    <ol class="relative border-l-2 border-earth-200 ml-2 space-y-5">
                        @foreach ($warkop->reports as $report)
                            <li class="ml-5">
                                <span class="absolute -left-[7px] mt-1.5 w-3 h-3 rounded-full border-2 border-white {{ $report->status === 'penuh' ? 'bg-warm-500' : ($report->status === 'sedang' ? 'bg-coffee-500' : 'bg-sage-500') }}"></span>
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="font-bold text-sm text-coffee-800">{{ $report->reporter_name }}</span>
                                    <x-status-badge :status="$report->status" />
                                    <span class="text-xs text-warmgray-400">{{ $report->created_at->diffForHumans() }}</span>
                                </div>
                                @if ($report->note)
                                    <p class="mt-1 text-sm text-warmgray-600 bg-cream border border-earth-200 rounded-lg px-3 py-2">{{ $report->note }}</p>
                                @endif
                            </li>
                        @endforeach
                    </ol>
                @endif
            </div>
        </div>

        {{-- Kolom Kanan: Form Lapor Kondisi --}}
        <div>
            <div class="bg-beige rounded-2xl border border-earth-200 p-6 shadow-sm sticky top-24">
                <h2 class="text-lg font-display font-extrabold text-coffee-900 mb-1">Lapor Kondisi Sekarang</h2>
                <p class="text-xs text-warmgray-500 mb-4">Bantu mahasiswa lain tahu kondisi warkop terkini.</p>

                <form method="POST" action="{{ route('warkops.reports.store', $warkop) }}" class="space-y-4">
                    @csrf

                    <div>
                        <label for="reporter_name" class="block text-sm font-semibold text-coffee-800 mb-1">Nama Panggilan</label>
                        <input type="text" id="reporter_name" name="reporter_name" value="{{ old('reporter_name') }}" required maxlength="100" placeholder="cth: Budi Nugas"
                               class="w-full rounded-xl border border-earth-200 bg-cream px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-coffee-400/40 focus:border-coffee-500">
                        @error('reporter_name')
                            <p class="mt-1 text-xs text-warm-700 font-medium">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-coffee-800 mb-2">Status Keramaian</label>
                        <div class="grid grid-cols-3 gap-2">
                            @foreach (['sepi' => 'Sepi', 'sedang' => 'Sedang', 'penuh' => 'Penuh'] as $value => $label)
                                <label class="cursor-pointer">
                                    <input type="radio" name="status" value="{{ $value }}" class="peer sr-only" {{ old('status') === $value ? 'checked' : '' }} required>
                                    <span class="block text-center rounded-xl border border-earth-200 px-2 py-2.5 text-sm font-bold text-warmgray-600 peer-checked:bg-coffee-600 peer-checked:text-white peer-checked:border-coffee-600 transition">
                                        {{ $label }}
                                    </span>
                                </label>
                            @endforeach
                        </div>
                        @error('status')
                            <p class="mt-1 text-xs text-warm-700 font-medium">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="note" class="block text-sm font-semibold text-coffee-800 mb-1">Catatan Situasi <span class="text-warmgray-400 font-normal">(opsional)</span></label>
                        <textarea id="note" name="note" rows="3" maxlength="255" placeholder="Meja kosong, Wi-Fi kencang, colokan banyak..."
                                  class="w-full rounded-xl border border-earth-200 bg-cream px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-coffee-400/40 focus:border-coffee-500">{{ old('note') }}</textarea>
                        @error('note')
                            <p class="mt-1 text-xs text-warm-700 font-medium">{{ $message }}</p>
                        @enderror
                    </div>

                    <button type="submit" class="w-full rounded-xl bg-coffee-600 text-white font-bold py-2.5 text-sm hover:bg-coffee-700 transition">
                        Kirim Laporan
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
