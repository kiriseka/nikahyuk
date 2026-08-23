@php
    $defaultStart = old('start_time', isset($event) && $event->start_time ? $event->start_time->format('Y-m-d\TH:i') : ($couple->wedding_date ? $couple->wedding_date->format('Y-m-d\T09:00') : ''));
    $defaultEnd = old('end_time', isset($event) && $event->end_time ? $event->end_time->format('Y-m-d\TH:i') : '');
    $defaultTitle = old('title', $event->title ?? '');
    $defaultLocation = old('location', $event->location ?? ($couple->venue_name ?? ''));
    $defaultDescription = old('description', $event->description ?? '');
@endphp

@if ($errors->any())
<div class="p-4 rounded-xl bg-rose-50 border border-rose-200 text-xs text-rose-700 space-y-1 mb-4">
    <p class="font-bold flex items-center gap-1.5">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
        </svg>
        <span>Mohon periksa isian formulir:</span>
    </p>
    <ul class="list-disc list-inside space-y-0.5 text-[11px] pl-1">
        @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<div class="space-y-4">
    <div>
        <label class="block text-xs font-semibold uppercase tracking-wider text-stone-700 mb-1.5">Nama Acara *</label>
        <input type="text" name="title" id="event-title" value="{{ $defaultTitle }}" required
               placeholder="Contoh: Akad Nikah / Pemberkatan / Resepsi Pernikahan"
               class="w-full text-xs sm:text-sm bg-stone-50 border border-stone-200 rounded-xl px-3.5 py-2.5 focus:bg-white focus:outline-none focus:border-stone-900 transition-colors">
        @error('title') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
            <label class="block text-xs font-semibold uppercase tracking-wider text-stone-700 mb-1.5">Waktu Mulai *</label>
            <input type="datetime-local" name="start_time" id="event-start"
                   value="{{ $defaultStart }}" required
                   class="w-full text-xs sm:text-sm bg-stone-50 border border-stone-200 rounded-xl px-3.5 py-2.5 focus:bg-white focus:outline-none focus:border-stone-900 transition-colors">
            @error('start_time') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
        </div>
        <div>
            <label class="block text-xs font-semibold uppercase tracking-wider text-stone-700 mb-1.5">Waktu Selesai (Opsional)</label>
            <input type="datetime-local" name="end_time" id="event-end"
                   value="{{ $defaultEnd }}"
                   class="w-full text-xs sm:text-sm bg-stone-50 border border-stone-200 rounded-xl px-3.5 py-2.5 focus:bg-white focus:outline-none focus:border-stone-900 transition-colors">
            @error('end_time') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
        </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
            <label class="block text-xs font-semibold uppercase tracking-wider text-stone-700 mb-1.5">Lokasi / Nama Tempat</label>
            <input type="text" name="location" id="event-location" value="{{ $defaultLocation }}"
                   placeholder="Contoh: Gedung Sasana Kriya / Masjid Al-Ikhlas"
                   class="w-full text-xs sm:text-sm bg-stone-50 border border-stone-200 rounded-xl px-3.5 py-2.5 focus:bg-white focus:outline-none focus:border-stone-900 transition-colors">
            @error('location') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
        </div>
        <div>
            <label class="block text-xs font-semibold uppercase tracking-wider text-stone-700 mb-1.5">Link Google Maps (Opsional)</label>
            <input type="url" name="maps_url" id="event-maps-url" value="{{ old('maps_url', $event->maps_url ?? '') }}"
                   placeholder="https://maps.google.com/..."
                   class="w-full text-xs sm:text-sm bg-stone-50 border border-stone-200 rounded-xl px-3.5 py-2.5 focus:bg-white focus:outline-none focus:border-stone-900 transition-colors">
            @error('maps_url') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
        </div>
    </div>

    <div>
        <label class="block text-xs font-semibold uppercase tracking-wider text-stone-700 mb-1.5">Alamat Lengkap (Opsional)</label>
        <input type="text" name="address" id="event-address" value="{{ old('address', $event->address ?? '') }}"
               placeholder="Jl. Pintu 1 TMII, Jakarta Timur"
               class="w-full text-xs sm:text-sm bg-stone-50 border border-stone-200 rounded-xl px-3.5 py-2.5 focus:bg-white focus:outline-none focus:border-stone-900 transition-colors">
        @error('address') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
    </div>

    @php
        $selectedCategories = old('allowed_categories', isset($event) && $event->allowed_categories ? $event->allowed_categories : ['all']);
        if (!is_array($selectedCategories)) {
            $selectedCategories = ['all'];
        }
    @endphp

    <div class="p-4 bg-stone-50 rounded-xl border border-stone-200/80 space-y-2">
        <label class="block text-xs font-semibold uppercase tracking-wider text-stone-800">
            🎯 Target Tamu / Visibilitas Acara
        </label>
        <p class="text-[11px] text-stone-500 mb-2">
            Pilih kategori tamu yang dapat melihat agenda acara ini di undangan digital mereka.
        </p>

        <div class="grid grid-cols-2 sm:grid-cols-4 gap-2">
            <label class="flex items-center gap-2 p-2.5 rounded-lg border bg-white border-stone-200 cursor-pointer hover:border-stone-400 transition-colors">
                <input type="checkbox" name="allowed_categories[]" value="all"
                       {{ in_array('all', $selectedCategories, true) ? 'checked' : '' }}
                       class="rounded text-stone-900 focus:ring-stone-500">
                <span class="text-xs font-medium text-stone-800">Semua Tamu (Publik)</span>
            </label>

            <label class="flex items-center gap-2 p-2.5 rounded-lg border bg-white border-stone-200 cursor-pointer hover:border-amber-400 transition-colors">
                <input type="checkbox" name="allowed_categories[]" value="vip"
                       {{ in_array('vip', $selectedCategories, true) ? 'checked' : '' }}
                       class="rounded text-amber-600 focus:ring-amber-500">
                <span class="text-xs font-medium text-stone-800">⭐ Tamu VIP</span>
            </label>

            <label class="flex items-center gap-2 p-2.5 rounded-lg border bg-white border-stone-200 cursor-pointer hover:border-emerald-400 transition-colors">
                <input type="checkbox" name="allowed_categories[]" value="family"
                       {{ in_array('family', $selectedCategories, true) ? 'checked' : '' }}
                       class="rounded text-emerald-600 focus:ring-emerald-500">
                <span class="text-xs font-medium text-stone-800">🏡 Keluarga</span>
            </label>

            <label class="flex items-center gap-2 p-2.5 rounded-lg border bg-white border-stone-200 cursor-pointer hover:border-sky-400 transition-colors">
                <input type="checkbox" name="allowed_categories[]" value="close_friends"
                       {{ in_array('close_friends', $selectedCategories, true) ? 'checked' : '' }}
                       class="rounded text-sky-600 focus:ring-sky-500">
                <span class="text-xs font-medium text-stone-800">✨ Sahabat</span>
            </label>
        </div>
        @error('allowed_categories') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="block text-xs font-semibold uppercase tracking-wider text-stone-700 mb-1.5">Keterangan / Dresscode (Opsional)</label>
        <textarea name="description" id="event-description" rows="3"
                  placeholder="Informasi tambahan untuk tamu, misal dress code: Pakaian Formal / Batik / Adat..."
                  class="w-full text-xs sm:text-sm bg-stone-50 border border-stone-200 rounded-xl px-3.5 py-2.5 focus:bg-white focus:outline-none focus:border-stone-900 transition-colors resize-none leading-relaxed">{{ $defaultDescription }}</textarea>
        @error('description') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
    </div>
</div>
