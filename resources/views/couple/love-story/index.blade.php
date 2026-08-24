@extends('couple.layouts.dashboard')
@section('title', 'Kisah Cinta & Timeline')

@section('dashboard-content')

<div class="space-y-6" x-data="{
    addModalOpen: false,
    editModalOpen: false,
    currentStory: {
        id: null,
        title: '',
        date_label: '',
        story: '',
        photo_url: null,
        update_url: ''
    },
    openEdit(story, updateUrl) {
        this.currentStory = {
            id: story.id,
            title: story.title,
            date_label: story.date_label || '',
            story: story.story,
            photo_url: story.photo_url,
            update_url: updateUrl
        };
        this.editModalOpen = true;
    }
}">

    {{-- Page Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2.5">
                <h1 class="text-2xl sm:text-3xl font-light text-stone-900" style="font-family: 'Cormorant Garamond', serif; font-weight: 600;">
                    Kisah Cinta &amp; Timeline
                </h1>
                @if($limit === null)
                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-extrabold uppercase tracking-wider bg-amber-100 text-amber-900 border border-amber-300">
                        Unlimited VIP
                    </span>
                @else
                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-stone-100 text-stone-700 border border-stone-200">
                        {{ $stories->count() }} / {{ $limit }} Babak
                    </span>
                @endif
            </div>
            <p class="text-xs sm:text-sm text-stone-500 mt-0.5">
                Rangkai momen-momen manis perjalanan cinta Anda dari awal bertemu hingga menuju pelaminan.
            </p>
        </div>

        <div>
            @if($canAdd)
                <button type="button"
                        @click="addModalOpen = true"
                        class="w-full sm:w-auto px-5 py-2.5 bg-stone-900 hover:bg-stone-800 text-white rounded-xl text-xs font-bold uppercase tracking-wider flex items-center justify-center gap-2 transition-all shadow-xs cursor-pointer">
                    <span>+ Tambah Babak Cerita</span>
                </button>
            @else
                <button type="button"
                        onclick="window.dispatchEvent(new CustomEvent('open-upsell-modal', { detail: { featureName: 'Kisah Cinta & Timeline', requiredTier: 'Silver / Gold' } }))"
                        class="w-full sm:w-auto px-5 py-2.5 bg-gradient-to-r from-amber-400 to-yellow-500 hover:from-amber-500 text-stone-950 rounded-xl text-xs font-bold uppercase tracking-wider flex items-center justify-center gap-2 transition-all shadow-md cursor-pointer">
                    <span>👑 Upgrade untuk Tambah Cerita</span>
                </button>
            @endif
        </div>
    </div>

    {{-- Story Format Mode Selector --}}
    <div class="bg-white border border-stone-200/90 rounded-2xl sm:rounded-3xl p-4 sm:p-5 shadow-2xs space-y-3">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <span class="text-[10px] font-extrabold uppercase tracking-wider text-amber-700 block">Format Tampilan Cerita di Undangan:</span>
                <p class="text-xs text-stone-600 mt-0.5">
                    Pilih bagaimana kisah cinta Anda ingin ditampilkan kepada para tamu undangan.
                </p>
            </div>
            
            <form method="POST" action="{{ route('couple.love-story.switch-mode', $couple) }}" class="flex items-center gap-2 shrink-0">
                @csrf
                <div class="inline-flex p-1 bg-stone-100 rounded-xl border border-stone-200 text-xs font-semibold">
                    <button type="submit" name="story_mode" value="timeline"
                            class="px-3.5 py-1.5 rounded-lg transition-all flex items-center gap-1.5 cursor-pointer {{ $couple->isTimelineStory() ? 'bg-white text-stone-900 shadow-xs font-bold' : 'text-stone-500 hover:text-stone-800' }}">
                        <span>✨</span>
                        <span>Linimasa Interaktif</span>
                    </button>
                    <button type="submit" name="story_mode" value="narrative"
                            class="px-3.5 py-1.5 rounded-lg transition-all flex items-center gap-1.5 cursor-pointer {{ $couple->isNarrativeStory() ? 'bg-white text-stone-900 shadow-xs font-bold' : 'text-stone-500 hover:text-stone-800' }}">
                        <span>📝</span>
                        <span>Narasi 1 Paragraf</span>
                    </button>
                </div>
            </form>
        </div>

        <div class="pt-2 border-t border-stone-100 flex items-center gap-2 text-[11px]">
            @if($couple->isTimelineStory())
                <span class="inline-block w-2 h-2 rounded-full bg-emerald-500 shrink-0"></span>
                <span class="text-stone-600">
                    Format aktif: <strong>Linimasa Interaktif (Timeline Babak)</strong> — Undangan menampilkan perjalanan cinta berbabak dengan foto &amp; tanggal.
                </span>
            @else
                <span class="inline-block w-2 h-2 rounded-full bg-blue-500 shrink-0"></span>
                <span class="text-stone-600">
                    Format aktif: <strong>Narasi 1 Paragraf (Cerita Singkat)</strong> — Undangan menampilkan cerita deskriptif dalam satu teks mengalir.
                </span>
            @endif
        </div>
    </div>

    {{-- MODE 1: NARRATIVE SINGLE PARAGRAPH --}}
    @if($couple->isNarrativeStory())
    <div class="bg-white border border-stone-200/90 rounded-2xl sm:rounded-3xl p-5 sm:p-7 shadow-2xs space-y-4">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 pb-4 border-b border-stone-100">
            <div>
                <h2 class="text-base sm:text-lg font-bold text-stone-900">Tuliskan Kisah Cinta (Narasi Paragraf)</h2>
                <p class="text-xs text-stone-500 mt-0.5">
                    Tuliskan kisah awal perjumpaan, momen berkesan, hingga keputusan untuk melangkah ke pelaminan.
                </p>
            </div>
            <span class="text-xs font-semibold px-3 py-1 rounded-full bg-blue-50 text-blue-800 border border-blue-200 self-start sm:self-auto">
                📝 Format Narasi Singkat
            </span>
        </div>

        <form method="POST" action="{{ route('couple.love-story.narrative.update', $couple) }}" class="space-y-4"
              x-data="{ count: {{ strlen($couple->story ?? '') }} }">
            @csrf
            @method('PUT')

            <div>
                <textarea name="story" rows="8"
                          x-on:input="count = $event.target.value.length"
                          placeholder="Contoh: Pertemuan pertama kami berawal di tahun 2020 saat menghadiri sebuah seminar... Seiring berjalannya waktu, kami menyadari bahwa kami saling melengkapi dan memutuskan untuk mengikat janji suci..."
                          class="w-full text-xs sm:text-sm text-stone-800 bg-stone-50/70 border border-stone-200 rounded-2xl p-4 sm:p-5 focus:bg-white focus:border-stone-900 focus:outline-none transition-colors leading-relaxed">{{ old('story', $couple->story) }}</textarea>

                <div class="flex items-center justify-between text-[11px] text-stone-400 mt-1.5 px-1">
                    <span>💡 Pastikan bagian 'Cerita Cinta' diaktifkan pada menu <strong>Pengaturan Undangan</strong>.</span>
                    <span><span x-text="count"></span> / 5000 karakter</span>
                </div>
                @error('story')
                    <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex flex-col sm:flex-row items-center justify-between gap-3 pt-2">
                <p class="text-[11px] text-stone-500">
                    Ingin menampilkan babak cerita dengan foto &amp; tanggal? 
                    <button type="submit" name="switch_to_timeline" value="1"
                            formaction="{{ route('couple.love-story.switch-mode', $couple) }}"
                            formmethod="POST"
                            class="text-amber-700 hover:text-amber-900 font-bold underline cursor-pointer">
                        Ganti ke Linimasa Babak &rarr;
                    </button>
                </p>

                <button type="submit"
                        class="w-full sm:w-auto px-6 py-2.5 bg-stone-900 hover:bg-stone-800 text-white rounded-xl text-xs font-bold uppercase tracking-wider transition-colors shadow-xs cursor-pointer">
                    Simpan Cerita Singkat
                </button>
            </div>
        </form>
    </div>
    @endif

    {{-- MODE 2: INTERACTIVE TIMELINE CHAPTERS --}}
    @if($couple->isTimelineStory())
    <div>
        {{-- Quota Warning Banner if reached --}}
        @if(!$canAdd)
        <div class="p-4 mb-5 rounded-2xl bg-amber-50 border border-amber-200/80 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3 text-xs text-amber-900">
            <div class="flex items-center gap-2.5">
                <span class="text-lg">✨</span>
                <div>
                    <strong>Batas Kuota Cerita Tercapai ({{ $limit }} / {{ $limit }} Cerita).</strong>
                    <p class="text-amber-800 text-[11px] mt-0.5">Tingkatkan ke paket Silver atau Gold VIP untuk menambahkan lebih banyak babak cerita perjalanan cinta Anda.</p>
                </div>
            </div>
            <a href="{{ route('couple.upgrade.show', $couple) }}"
               class="px-4 py-2 bg-amber-500 hover:bg-amber-600 text-white font-bold rounded-xl text-xs uppercase tracking-wider shrink-0 transition-colors shadow-2xs">
                Upgrade Paket &rarr;
            </a>
        </div>
        @endif

        {{-- Love Story Milestones List / Timeline --}}
        @if($stories->isEmpty())
            <div class="bg-white border border-stone-200/80 rounded-3xl p-10 sm:p-14 text-center max-w-xl mx-auto space-y-4 shadow-2xs">
                <div class="w-16 h-16 rounded-full bg-rose-50 border border-rose-100 flex items-center justify-center text-3xl mx-auto">
                    💖
                </div>
                <div>
                    <h3 class="text-base sm:text-lg font-bold text-stone-800">Belum Ada Babak Cerita Cinta</h3>
                    <p class="text-xs text-stone-500 max-w-sm mx-auto mt-1 leading-relaxed">
                        Bagikan kisah manis Anda kepada para tamu undangan, mulai dari pertemuan pertama, momen jadian, lamaran, hingga persiapan hari bahagia.
                    </p>
                </div>
                <div class="pt-2">
                    <button type="button"
                            @click="addModalOpen = true"
                            class="px-6 py-3 bg-stone-900 hover:bg-stone-800 text-white rounded-xl text-xs font-bold uppercase tracking-wider shadow-sm transition-all cursor-pointer">
                        + Tambah Cerita Pertama
                    </button>
                </div>
            </div>
        @else
            <div class="space-y-4">
                @foreach($stories as $index => $story)
                    <div class="bg-white border border-stone-200/80 rounded-2xl sm:rounded-3xl p-5 sm:p-6 shadow-2xs flex flex-col md:flex-row gap-5 items-start transition-all hover:border-stone-300">
                        
                        {{-- Photo Thumbnail (if available) --}}
                        @if($story->photo_url)
                            <div class="w-full md:w-36 h-36 shrink-0 rounded-2xl overflow-hidden bg-stone-100 border border-stone-200/60 relative">
                                <img src="{{ $story->photo_url }}"
                                     alt="{{ $story->title }}"
                                     class="w-full h-full object-cover">
                            </div>
                        @else
                            <div class="hidden md:flex w-24 h-24 shrink-0 rounded-2xl bg-stone-50 border border-stone-200/60 items-center justify-center text-2xl text-stone-400">
                                📖
                            </div>
                        @endif

                        {{-- Story Content --}}
                        <div class="flex-1 min-w-0 space-y-1.5">
                            <div class="flex flex-wrap items-center gap-2">
                                @if($story->date_label)
                                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-amber-100 text-amber-900 border border-amber-300">
                                        {{ $story->date_label }}
                                    </span>
                                @endif
                                <span class="text-[11px] text-stone-400 font-mono">Babak #{{ $index + 1 }}</span>
                            </div>

                            <h3 class="text-base sm:text-lg font-bold text-stone-900 leading-snug">
                                {{ $story->title }}
                            </h3>

                            <p class="text-xs text-stone-600 leading-relaxed whitespace-pre-line pt-1">
                                {{ $story->story }}
                            </p>
                        </div>

                        {{-- Action Buttons --}}
                        <div class="flex items-center gap-2 shrink-0 self-end md:self-start pt-2 md:pt-0">
                            <button type="button"
                                    @click="openEdit({{ $story->toJson() }}, '{{ route('couple.love-story.update', [$couple, $story]) }}')"
                                    class="px-3 py-1.5 bg-stone-100 hover:bg-stone-200 text-stone-700 rounded-xl text-xs font-semibold transition-colors cursor-pointer flex items-center gap-1">
                                <span>✏️</span> Edit
                            </button>

                            <form method="POST" action="{{ route('couple.love-story.destroy', [$couple, $story]) }}" onsubmit="return confirm('Apakah Anda yakin ingin menghapus babak cerita ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        class="px-3 py-1.5 bg-rose-50 hover:bg-rose-100 text-rose-700 rounded-xl text-xs font-semibold transition-colors cursor-pointer">
                                    🗑️ Hapus
                                </button>
                            </form>
                        </div>

                    </div>
                @endforeach
            </div>
        @endif
    @endif

    {{-- MODAL 1: Tambah Babak Cerita --}}
    <div x-show="addModalOpen"
         x-cloak
         @keydown.escape.window="addModalOpen = false"
         class="fixed inset-0 z-50 overflow-y-auto flex items-center justify-center p-4 bg-stone-950/80 backdrop-blur-sm"
         style="display: none;">
        
        <div x-show="addModalOpen"
             x-transition:enter="ease-out duration-300"
             x-transition:enter-start="opacity-0 scale-95"
             x-transition:enter-end="opacity-100 scale-100"
             x-transition:leave="ease-in duration-200"
             x-transition:leave-start="opacity-100 scale-100"
             x-transition:leave-end="opacity-0 scale-95"
             @click.stop
             class="bg-white rounded-3xl border border-stone-200 shadow-2xl w-full max-w-lg overflow-hidden text-left p-6 sm:p-7 space-y-4 max-h-[90vh] overflow-y-auto">
            
            <div class="flex items-center justify-between">
                <h3 class="text-base sm:text-lg font-bold text-stone-900 flex items-center gap-2">
                    <span>📖</span> Tambah Babak Cerita Cinta
                </h3>
                <button @click="addModalOpen = false" type="button" class="text-stone-400 hover:text-stone-700 p-1">✕</button>
            </div>

            <form method="POST" action="{{ route('couple.love-story.store', $couple) }}" enctype="multipart/form-data" class="space-y-4 text-xs">
                @csrf

                <div>
                    <label class="block font-semibold text-stone-700 mb-1">
                        Judul Babak Momen *
                    </label>
                    <input type="text"
                           name="title"
                           required
                           placeholder="Contoh: Pertama Kali Bertemu / Lamaran Romantis di Pantai"
                           class="w-full text-xs sm:text-sm bg-stone-50 border border-stone-200 rounded-xl px-3.5 py-2.5 focus:bg-white focus:outline-none focus:border-stone-900 transition-colors">
                </div>

                <div>
                    <label class="block font-semibold text-stone-700 mb-1">
                        Waktu / Tahun Momen (Opsional)
                    </label>
                    <input type="text"
                           name="date_label"
                           placeholder="Contoh: 2019 / Oktober 2022 / 14 Februari 2024"
                           class="w-full text-xs sm:text-sm bg-stone-50 border border-stone-200 rounded-xl px-3.5 py-2.5 focus:bg-white focus:outline-none focus:border-stone-900 transition-colors">
                </div>

                <div>
                    <label class="block font-semibold text-stone-700 mb-1">
                        Cerita &amp; Narasi Kenangan *
                    </label>
                    <textarea name="story"
                              rows="4"
                              required
                              placeholder="Ceritakan bagaimana momen manis tersebut terjadi..."
                              class="w-full text-xs sm:text-sm bg-stone-50 border border-stone-200 rounded-xl px-3.5 py-2.5 focus:bg-white focus:outline-none focus:border-stone-900 transition-colors"></textarea>
                </div>

                <div>
                    <label class="block font-semibold text-stone-700 mb-1">
                        Foto Dokumentasi Momen (Opsional)
                    </label>
                    <input type="file"
                           name="photo"
                           accept="image/*"
                           class="w-full text-xs bg-stone-50 border border-stone-200 rounded-xl px-3 py-2 text-stone-600 focus:outline-none">
                    <p class="text-[10px] text-stone-400 mt-1">Format: JPG, PNG, WEBP. Maksimal 5MB.</p>
                </div>

                <div class="pt-2 flex items-center justify-end gap-2">
                    <button type="button" @click="addModalOpen = false" class="px-4 py-2.5 bg-stone-100 hover:bg-stone-200 text-stone-700 rounded-xl font-semibold transition-colors cursor-pointer">
                        Batal
                    </button>
                    <button type="submit" class="px-5 py-2.5 bg-stone-900 hover:bg-stone-800 text-white rounded-xl font-bold uppercase tracking-wider transition-colors cursor-pointer shadow-2xs">
                        Simpan Cerita
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- MODAL 2: Edit Babak Cerita --}}
    <div x-show="editModalOpen"
         x-cloak
         @keydown.escape.window="editModalOpen = false"
         class="fixed inset-0 z-50 overflow-y-auto flex items-center justify-center p-4 bg-stone-950/80 backdrop-blur-sm"
         style="display: none;">
        
        <div x-show="editModalOpen"
             x-transition:enter="ease-out duration-300"
             x-transition:enter-start="opacity-0 scale-95"
             x-transition:enter-end="opacity-100 scale-100"
             x-transition:leave="ease-in duration-200"
             x-transition:leave-start="opacity-100 scale-100"
             x-transition:leave-end="opacity-0 scale-95"
             @click.stop
             class="bg-white rounded-3xl border border-stone-200 shadow-2xl w-full max-w-lg overflow-hidden text-left p-6 sm:p-7 space-y-4 max-h-[90vh] overflow-y-auto">
            
            <div class="flex items-center justify-between">
                <h3 class="text-base sm:text-lg font-bold text-stone-900 flex items-center gap-2">
                    <span>✏️</span> Edit Babak Cerita Cinta
                </h3>
                <button @click="editModalOpen = false" type="button" class="text-stone-400 hover:text-stone-700 p-1">✕</button>
            </div>

            <form method="POST" :action="currentStory.update_url" enctype="multipart/form-data" class="space-y-4 text-xs">
                @csrf
                @method('PUT')

                <div>
                    <label class="block font-semibold text-stone-700 mb-1">
                        Judul Babak Momen *
                    </label>
                    <input type="text"
                           name="title"
                           x-model="currentStory.title"
                           required
                           class="w-full text-xs sm:text-sm bg-stone-50 border border-stone-200 rounded-xl px-3.5 py-2.5 focus:bg-white focus:outline-none focus:border-stone-900 transition-colors">
                </div>

                <div>
                    <label class="block font-semibold text-stone-700 mb-1">
                        Waktu / Tahun Momen (Opsional)
                    </label>
                    <input type="text"
                           name="date_label"
                           x-model="currentStory.date_label"
                           placeholder="Contoh: 2019 / Oktober 2022"
                           class="w-full text-xs sm:text-sm bg-stone-50 border border-stone-200 rounded-xl px-3.5 py-2.5 focus:bg-white focus:outline-none focus:border-stone-900 transition-colors">
                </div>

                <div>
                    <label class="block font-semibold text-stone-700 mb-1">
                        Cerita &amp; Narasi Kenangan *
                    </label>
                    <textarea name="story"
                              rows="4"
                              x-model="currentStory.story"
                              required
                              class="w-full text-xs sm:text-sm bg-stone-50 border border-stone-200 rounded-xl px-3.5 py-2.5 focus:bg-white focus:outline-none focus:border-stone-900 transition-colors"></textarea>
                </div>

                <div>
                    <label class="block font-semibold text-stone-700 mb-1">
                        Ganti Foto Momen (Opsional)
                    </label>
                    
                    <template x-if="currentStory.photo_url">
                        <div class="mb-2 flex items-center gap-3 p-2 bg-stone-50 rounded-xl border border-stone-200">
                            <img :src="currentStory.photo_url" class="w-12 h-12 rounded-lg object-cover">
                            <label class="flex items-center gap-1.5 text-rose-600 hover:text-rose-700 text-xs font-semibold cursor-pointer">
                                <input type="checkbox" name="remove_photo" value="1" class="rounded text-rose-600">
                                <span>Hapus Foto Ini</span>
                            </label>
                        </div>
                    </template>

                    <input type="file"
                           name="photo"
                           accept="image/*"
                           class="w-full text-xs bg-stone-50 border border-stone-200 rounded-xl px-3 py-2 text-stone-600 focus:outline-none">
                </div>

                <div class="pt-2 flex items-center justify-end gap-2">
                    <button type="button" @click="editModalOpen = false" class="px-4 py-2.5 bg-stone-100 hover:bg-stone-200 text-stone-700 rounded-xl font-semibold transition-colors cursor-pointer">
                        Batal
                    </button>
                    <button type="submit" class="px-5 py-2.5 bg-stone-900 hover:bg-stone-800 text-white rounded-xl font-bold uppercase tracking-wider transition-colors cursor-pointer shadow-2xs">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>

</div>

@endsection
