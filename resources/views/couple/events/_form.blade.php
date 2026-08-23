@php $old = fn(string $field) => old($field, isset($event) ? $event->$field : ''); @endphp

<div class="space-y-4">
    <div>
        <label class="block text-xs font-semibold uppercase tracking-wider text-stone-600 mb-2">Nama Acara *</label>
        <input type="text" name="title" id="event-title" value="{{ $old('title') }}" required placeholder="Contoh: Akad Nikah / Resepsi Pernikahan"
               class="w-full text-xs sm:text-sm bg-stone-50 border border-stone-200 rounded-xl px-3.5 py-2.5 focus:outline-none focus:border-stone-500 transition-colors">
        @error('title') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
            <label class="block text-xs font-semibold uppercase tracking-wider text-stone-600 mb-2">Waktu Mulai *</label>
            <input type="datetime-local" name="start_time" id="event-start"
                   value="{{ isset($event) ? $event->start_time->format('Y-m-d\TH:i') : $old('start_time') }}" required
                   class="w-full text-xs sm:text-sm bg-stone-50 border border-stone-200 rounded-xl px-3.5 py-2.5 focus:outline-none focus:border-stone-500 transition-colors">
            @error('start_time') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
        </div>
        <div>
            <label class="block text-xs font-semibold uppercase tracking-wider text-stone-600 mb-2">Waktu Selesai (Opsional)</label>
            <input type="datetime-local" name="end_time" id="event-end"
                   value="{{ isset($event) ? $event->end_time?->format('Y-m-d\TH:i') : $old('end_time') }}"
                   class="w-full text-xs sm:text-sm bg-stone-50 border border-stone-200 rounded-xl px-3.5 py-2.5 focus:outline-none focus:border-stone-500 transition-colors">
        </div>
    </div>

    <div>
        <label class="block text-xs font-semibold uppercase tracking-wider text-stone-600 mb-2">Lokasi / Nama Tempat</label>
        <input type="text" name="location" id="event-location" value="{{ $old('location') }}" placeholder="Contoh: Grand Ballroom Hotel Indonesia"
               class="w-full text-xs sm:text-sm bg-stone-50 border border-stone-200 rounded-xl px-3.5 py-2.5 focus:outline-none focus:border-stone-500 transition-colors">
    </div>

    <div>
        <label class="block text-xs font-semibold uppercase tracking-wider text-stone-600 mb-2">Keterangan / Dresscode</label>
        <textarea name="description" id="event-description" rows="3" placeholder="Informasi tambahan untuk tamu, misal dress code atau aturan protokol..."
                  class="w-full text-xs sm:text-sm bg-stone-50 border border-stone-200 rounded-xl px-3.5 py-2.5 focus:outline-none focus:border-stone-500 transition-colors resize-none">{{ $old('description') }}</textarea>
    </div>
</div>
