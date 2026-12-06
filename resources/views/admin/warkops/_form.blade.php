<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    <div class="md:col-span-2">
        <label for="name" class="block text-sm font-semibold text-coffee-800 mb-1">Nama Warkop</label>
        <input type="text" id="name" name="name" value="{{ old('name', $warkop->name ?? '') }}" required maxlength="150"
               class="w-full rounded-xl border border-earth-200 bg-cream px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-coffee-400/40 focus:border-coffee-500">
        @error('name')<p class="mt-1 text-xs text-warm-700 font-medium">{{ $message }}</p>@enderror
    </div>

    <div>
        <label for="area" class="block text-sm font-semibold text-coffee-800 mb-1">Area</label>
        <input type="text" id="area" name="area" value="{{ old('area', $warkop->area ?? '') }}" required maxlength="100" placeholder="cth: Darussalam"
               class="w-full rounded-xl border border-earth-200 bg-cream px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-coffee-400/40 focus:border-coffee-500">
        @error('area')<p class="mt-1 text-xs text-warm-700 font-medium">{{ $message }}</p>@enderror
    </div>

    <div>
        <label for="outlet_estimate" class="block text-sm font-semibold text-coffee-800 mb-1">Estimasi Jumlah Colokan</label>
        <input type="number" id="outlet_estimate" name="outlet_estimate" value="{{ old('outlet_estimate', $warkop->outlet_estimate ?? 5) }}" required min="0"
               class="w-full rounded-xl border border-earth-200 bg-cream px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-coffee-400/40 focus:border-coffee-500">
        @error('outlet_estimate')<p class="mt-1 text-xs text-warm-700 font-medium">{{ $message }}</p>@enderror
    </div>

    <div class="md:col-span-2">
        <label for="address" class="block text-sm font-semibold text-coffee-800 mb-1">Alamat Lengkap</label>
        <input type="text" id="address" name="address" value="{{ old('address', $warkop->address ?? '') }}" required
               class="w-full rounded-xl border border-earth-200 bg-cream px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-coffee-400/40 focus:border-coffee-500">
        @error('address')<p class="mt-1 text-xs text-warm-700 font-medium">{{ $message }}</p>@enderror
    </div>

    <div>
        <label for="open_hours" class="block text-sm font-semibold text-coffee-800 mb-1">Jam Buka</label>
        <input type="text" id="open_hours" name="open_hours" value="{{ old('open_hours', $warkop->open_hours ?? '08:00 - 24:00') }}" required maxlength="50" placeholder="cth: 08:00 - 24:00"
               class="w-full rounded-xl border border-earth-200 bg-cream px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-coffee-400/40 focus:border-coffee-500">
        @error('open_hours')<p class="mt-1 text-xs text-warm-700 font-medium">{{ $message }}</p>@enderror
    </div>

    <div>
        <label for="current_status" class="block text-sm font-semibold text-coffee-800 mb-1">Status Keramaian Saat Ini</label>
        <select id="current_status" name="current_status" required
                class="w-full rounded-xl border border-earth-200 bg-cream px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-coffee-400/40 focus:border-coffee-500">
            @foreach (['sepi' => 'Sepi', 'sedang' => 'Sedang', 'penuh' => 'Penuh'] as $value => $label)
                <option value="{{ $value }}" {{ old('current_status', $warkop->current_status ?? 'sepi') === $value ? 'selected' : '' }}>{{ $label }}</option>
            @endforeach
        </select>
        @error('current_status')<p class="mt-1 text-xs text-warm-700 font-medium">{{ $message }}</p>@enderror
    </div>

    <div class="md:col-span-2">
        <p class="block text-sm font-semibold text-coffee-800 mb-2">Fasilitas yang Dimiliki</p>
        <div class="grid grid-cols-2 sm:grid-cols-3 gap-2">
            @php
                $selectedFacilities = old('facilities', isset($warkop) ? $warkop->facilities->pluck('id')->all() : []);
            @endphp
            @forelse ($facilities as $facility)
                <label class="flex items-center gap-2 rounded-xl border border-earth-200 bg-cream px-3 py-2.5 cursor-pointer hover:border-coffee-400/50 transition">
                    <input type="checkbox" name="facilities[]" value="{{ $facility->id }}"
                           {{ in_array($facility->id, array_map('intval', (array) $selectedFacilities)) ? 'checked' : '' }}
                           class="rounded border-earth-200 text-coffee-600 focus:ring-coffee-400/40">
                    <span class="text-sm font-medium text-coffee-700">{{ $facility->name }}</span>
                </label>
            @empty
                <p class="text-sm text-warmgray-400 col-span-3">Belum ada fasilitas. Tambahkan dulu di menu Kelola Fasilitas.</p>
            @endforelse
        </div>
        @error('facilities')<p class="mt-1 text-xs text-warm-700 font-medium">{{ $message }}</p>@enderror
        @error('facilities.*')<p class="mt-1 text-xs text-warm-700 font-medium">{{ $message }}</p>@enderror
    </div>
</div>
