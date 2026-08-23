@extends('couple.layouts.dashboard')
@section('title', 'Galeri Foto')

@section('dashboard-content')

<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
    <div>
        <h1 class="text-2xl sm:text-3xl font-light text-stone-900" style="font-family: 'Cormorant Garamond', serif; font-weight: 600;">
            Galeri Foto Pre-Wedding
        </h1>
        <p class="text-xs sm:text-sm text-stone-500 mt-0.5">Unggah momen terbaik Anda. Foto akan dikompresi otomatis ke format WebP berkualitas tinggi.</p>
    </div>
</div>

{{-- Upload Zone --}}
<div class="bg-white border border-stone-200/80 rounded-2xl p-5 sm:p-8 mb-8 shadow-xs">
    <form method="POST" action="{{ route('couple.gallery.store', $couple) }}" enctype="multipart/form-data" id="gallery-upload-form">
        @csrf
        <div id="drop-zone"
             class="border-2 border-dashed border-stone-200 rounded-xl p-6 sm:p-10 text-center transition-all hover:border-stone-500 hover:bg-stone-50/50 cursor-pointer">
            <div class="w-12 h-12 rounded-full bg-stone-100 text-stone-500 flex items-center justify-center mx-auto mb-3">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
            </div>
            <p class="text-sm font-semibold text-stone-800 mb-1">Pilih atau Seret Foto ke Sini</p>
            <p class="text-xs text-stone-400">Mendukung JPEG, PNG, WebP (Maks 10MB/foto)</p>
            <input type="file" name="photos[]" id="gallery-photos-input" multiple accept="image/*"
                   class="hidden" onchange="document.getElementById('upload-btn-container').classList.remove('hidden'); document.getElementById('selected-count').textContent = this.files.length + ' foto dipilih';">
        </div>

        @error('photos.*')
        <p class="mt-2 text-xs text-red-500">{{ $message }}</p>
        @enderror

        <div id="upload-btn-container" class="hidden mt-4 pt-4 border-t border-stone-100 flex flex-col sm:flex-row items-center justify-between gap-3">
            <span id="selected-count" class="text-xs font-semibold text-stone-700"></span>
            <button type="submit" id="upload-btn"
                    class="w-full sm:w-auto px-6 py-2.5 bg-stone-900 text-white text-xs font-semibold uppercase tracking-wider rounded-xl hover:bg-stone-800 transition-colors shadow-xs">
                Unggah & Simpan Foto
            </button>
        </div>
    </form>
</div>

{{-- Photo Grid --}}
@if($photos->isNotEmpty())
<div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-3 sm:gap-4">
    @foreach($photos as $photo)
    <div class="group relative aspect-4/3 overflow-hidden rounded-xl bg-stone-100 border border-stone-200/80 shadow-xs">
        <img src="{{ $photo->url }}" alt="{{ $photo->caption ?? 'Gallery photo' }}"
             loading="lazy"
             class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-105">

        {{-- Mobile & Desktop Delete Button --}}
        <div class="absolute top-2 right-2">
            <form method="POST" action="{{ route('couple.gallery.destroy', [$couple, $photo]) }}"
                  onsubmit="return confirm('Hapus foto ini dari galeri?')">
                @csrf
                @method('DELETE')
                <button type="submit"
                        class="p-2 rounded-lg bg-black/60 backdrop-blur-md text-white hover:bg-red-600 transition-colors shadow-sm"
                        title="Hapus Foto">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                    </svg>
                </button>
            </form>
        </div>
    </div>
    @endforeach
</div>
@else
<div class="bg-white rounded-2xl border border-stone-200/80 p-8 sm:p-12 text-center text-stone-500 shadow-xs">
    <div class="w-12 h-12 rounded-full bg-stone-100 text-stone-400 flex items-center justify-center mx-auto mb-3 text-xl">
        🖼️
    </div>
    <h3 class="text-base font-semibold text-stone-800">Belum Ada Foto Pre-Wedding</h3>
    <p class="text-xs text-stone-400 max-w-sm mx-auto mt-1">
        Unggah foto Anda di area upload di atas untuk mempercantik undangan digital.
    </p>
</div>
@endif

@endsection

@push('scripts')
<script>
    const dropZone = document.getElementById('drop-zone');
    const input = document.getElementById('gallery-photos-input');
    dropZone.addEventListener('click', () => input.click());
    dropZone.addEventListener('dragover', (e) => { e.preventDefault(); dropZone.classList.add('border-stone-600', 'bg-stone-50'); });
    dropZone.addEventListener('dragleave', () => dropZone.classList.remove('border-stone-600', 'bg-stone-50'));
    dropZone.addEventListener('drop', (e) => {
        e.preventDefault();
        dropZone.classList.remove('border-stone-600', 'bg-stone-50');
        input.files = e.dataTransfer.files;
        document.getElementById('upload-btn-container').classList.remove('hidden');
        document.getElementById('selected-count').textContent = input.files.length + ' foto dipilih';
    });
</script>
@endpush
