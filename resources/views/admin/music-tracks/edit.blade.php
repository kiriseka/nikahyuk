@extends('admin.layouts.app')

@section('title', 'Edit Lagu — ' . $musicTrack->title)
@section('page-title', 'Edit Lagu')

@section('content')
<div class="max-w-2xl mx-auto space-y-6">

    {{-- Breadcrumb / Back --}}
    <div class="flex items-center gap-2 text-xs text-stone-500">
        <a href="{{ route('admin.music-tracks.index') }}" class="hover:text-stone-900 transition-colors flex items-center gap-1">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
            </svg>
            <span>Kembali ke Pustaka Musik</span>
        </a>
    </div>

    {{-- Form Card --}}
    <div class="bg-white rounded-2xl border border-stone-200/80 shadow-xs p-6 sm:p-8">
        <div class="mb-6 pb-4 border-b border-stone-100">
            <h1 class="text-lg font-bold text-stone-900">Edit Lagu Pustaka Musik</h1>
            <p class="text-xs text-stone-500 mt-1">
                Perbarui detail informasi lagu atau ganti file audio.
            </p>
        </div>

        <form method="POST" action="{{ route('admin.music-tracks.update', $musicTrack) }}" enctype="multipart/form-data" class="space-y-5">
            @csrf
            @method('PUT')

            {{-- Title --}}
            <div>
                <label class="block text-xs font-semibold text-stone-700 mb-1">Judul Lagu *</label>
                <input type="text"
                       name="title"
                       value="{{ old('title', $musicTrack->title) }}"
                       required
                       class="w-full text-xs bg-stone-50 border border-stone-200 rounded-xl px-3.5 py-2.5 focus:bg-white focus:border-stone-900 focus:outline-none">
                @error('title')
                    <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Artist & Category --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-stone-700 mb-1">Penyanyi / Artis</label>
                    <input type="text"
                           name="artist"
                           value="{{ old('artist', $musicTrack->artist) }}"
                           class="w-full text-xs bg-stone-50 border border-stone-200 rounded-xl px-3.5 py-2.5 focus:bg-white focus:border-stone-900 focus:outline-none">
                    @error('artist')
                        <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-xs font-semibold text-stone-700 mb-1">Kategori / Genre</label>
                    <input type="text"
                           name="category"
                           value="{{ old('category', $musicTrack->category) }}"
                           list="category-suggestions"
                           class="w-full text-xs bg-stone-50 border border-stone-200 rounded-xl px-3.5 py-2.5 focus:bg-white focus:border-stone-900 focus:outline-none">
                    <datalist id="category-suggestions">
                        <option value="Tradisional Sunda">
                        <option value="Tradisional Jawa">
                        <option value="Pop Romantis">
                        <option value="Klasik Piano">
                        <option value="Islami / Nasyid">
                        <option value="Akustik Gitar">
                        <option value="Internasional">
                    </datalist>
                    @error('category')
                        <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            {{-- Current Audio Preview & File Replacement --}}
            <div class="p-4 rounded-xl bg-stone-50 border border-stone-200/80 space-y-3">
                <label class="block text-xs font-semibold text-stone-800">File Audio Lagu Saat Ini</label>
                <audio controls preload="none" class="w-full h-9">
                    <source src="{{ $musicTrack->audio_url }}" type="audio/mpeg">
                </audio>

                <div class="pt-2 border-t border-stone-200/60">
                    <label class="block text-xs font-semibold text-stone-700 mb-1">Ganti File Audio (Opsional)</label>
                    <input type="file"
                           name="music_file"
                           accept="audio/mpeg,audio/mp3,audio/wav,audio/ogg,audio/m4a,audio/aac"
                           class="block w-full text-xs text-stone-500 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-stone-900 file:text-white hover:file:bg-stone-800 cursor-pointer">
                    <p class="text-[11px] text-stone-400 mt-1">Kosongkan jika tidak ingin mengganti file. Maksimal ukuran: 10 MB.</p>
                    @error('music_file')
                        <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            {{-- Sort Order & Active --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 items-center">
                <div>
                    <label class="block text-xs font-semibold text-stone-700 mb-1">Urutan Tampil</label>
                    <input type="number"
                           name="sort_order"
                           value="{{ old('sort_order', $musicTrack->sort_order) }}"
                           min="0"
                           class="w-full text-xs bg-stone-50 border border-stone-200 rounded-xl px-3.5 py-2.5 focus:bg-white focus:border-stone-900 focus:outline-none">
                </div>

                <div class="pt-4 sm:pt-0">
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox"
                               name="is_active"
                               value="1"
                               {{ old('is_active', $musicTrack->is_active) ? 'checked' : '' }}
                               class="rounded border-stone-300 text-amber-600 focus:ring-amber-500 h-4 w-4">
                        <span class="text-xs font-semibold text-stone-800">Aktifkan untuk Pasangan</span>
                    </label>
                </div>
            </div>

            {{-- Submit Actions --}}
            <div class="pt-4 border-t border-stone-100 flex items-center justify-end gap-3">
                <a href="{{ route('admin.music-tracks.index') }}"
                   class="px-4 py-2.5 rounded-xl border border-stone-200 text-xs font-semibold text-stone-600 hover:bg-stone-50 transition-colors">
                    Batal
                </a>
                <button type="submit"
                        class="px-5 py-2.5 rounded-xl bg-amber-600 hover:bg-amber-700 text-white text-xs font-semibold shadow-sm transition-all cursor-pointer">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>

</div>
@endsection
