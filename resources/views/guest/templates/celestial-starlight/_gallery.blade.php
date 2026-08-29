{{-- ─── CELESTIAL STARLIGHT GALLERY SECTION ────────────────────────── --}}
<section id="gallery" class="relative text-center" data-aos="fade-up" x-data="{ selectedPhoto: null }" data-builder-section="gallery" class="@if(!empty($isBuilder) && !$couple->hasSection('gallery')) builder-section-hidden @endif">
    <div class="mb-8">
        <p class="text-xs uppercase tracking-[0.3em] text-[#fde047] font-celestial font-semibold mb-1">Potret Galaksi</p>
        <h2 class="font-celestial text-2xl sm:text-3xl text-[#f1f5f9]">
            {{ $couple->getSectionTitle('gallery', 'Galeri Foto') }}
        </h2>
        <div class="w-16 h-0.5 bg-[#fde047]/50 mx-auto mt-2"></div>
    </div>

    <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
        @foreach($couple->galleryPhotos as $photo)
        <div class="relative group aspect-square rounded-2xl overflow-hidden border border-[#fde047]/30 shadow-lg cursor-pointer bg-[#070913]"
             @click="selectedPhoto = '{{ $photo->url }}'">
            <img src="{{ $photo->url }}"
                 alt="{{ $photo->caption ?? 'Gallery Photo' }}"
                 class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110">
            <div class="absolute inset-0 bg-gradient-to-t from-[#070913]/80 via-transparent opacity-0 group-hover:opacity-100 transition-opacity flex items-end justify-center p-3">
                <span class="text-[11px] font-celestial text-[#fde047] uppercase tracking-wider">Perbesar</span>
            </div>
        </div>
        @endforeach
    </div>

    <div x-show="selectedPhoto"
         x-cloak
         @click.self="selectedPhoto = null"
         class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/90 backdrop-blur-md">
        <div class="relative max-w-2xl w-full max-h-[90vh] flex flex-col items-center">
            <button @click="selectedPhoto = null"
                    class="absolute -top-10 right-0 text-[#fde047] hover:text-white text-2xl font-bold">
                ✕
            </button>
            <img :src="selectedPhoto" class="max-w-full max-h-[85vh] rounded-2xl border-2 border-[#fde047]/60 shadow-2xl object-contain">
        </div>
    </div>
</section>
