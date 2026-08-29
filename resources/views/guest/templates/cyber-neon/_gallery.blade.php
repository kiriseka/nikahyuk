{{-- ─── CYBER NEON GALLERY SECTION ────────────────────────── --}}
<section id="gallery" class="relative text-center" data-aos="fade-up" x-data="{ selectedPhoto: null }" data-builder-section="gallery" class="@if(!empty($isBuilder) && !$couple->hasSection('gallery')) builder-section-hidden @endif">
    <div class="mb-8">
        <p class="text-xs uppercase tracking-[0.3em] text-[#06b6d4] font-cyber font-bold mb-1">Visual Memori</p>
        <h2 class="font-syne text-2xl sm:text-3xl text-[#f8fafc] font-bold">
            {{ $couple->getSectionTitle('gallery', 'Galeri Foto') }}
        </h2>
        <div class="w-16 h-0.5 bg-[#ec4899]/60 mx-auto mt-2"></div>
    </div>

    <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
        @foreach($couple->galleryPhotos as $photo)
        <div class="relative group aspect-square rounded-2xl overflow-hidden border border-[#06b6d4]/40 shadow-lg cursor-pointer bg-[#090d16]"
             @click="selectedPhoto = '{{ $photo->url }}'">
            <img src="{{ $photo->url }}"
                 alt="{{ $photo->caption ?? 'Gallery Photo' }}"
                 class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110">
            <div class="absolute inset-0 bg-gradient-to-t from-[#090d16]/80 via-transparent opacity-0 group-hover:opacity-100 transition-opacity flex items-end justify-center p-3">
                <span class="text-[11px] font-cyber text-[#06b6d4] uppercase tracking-wider">Perbesar</span>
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
                    class="absolute -top-10 right-0 text-[#ec4899] hover:text-white text-2xl font-bold">
                ✕
            </button>
            <img :src="selectedPhoto" class="max-w-full max-h-[85vh] rounded-2xl border-2 border-[#06b6d4]/60 shadow-2xl object-contain">
        </div>
    </div>
</section>
