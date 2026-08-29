{{-- ─── EDITORIAL VOGUE GALLERY SECTION ────────────────────────── --}}
<section id="gallery" class="relative text-center" data-aos="fade-up" x-data="{ selectedPhoto: null }" data-builder-section="gallery" class="@if(!empty($isBuilder) && !$couple->hasSection('gallery')) builder-section-hidden @endif">
    <div class="mb-8">
        <p class="text-xs uppercase tracking-[0.35em] text-[#e2d9cc] font-cinzel font-semibold mb-1">Visual Anthology</p>
        <h2 class="font-editorial text-3xl sm:text-4xl text-[#f4f4f5] tracking-wide">
            {{ $couple->getSectionTitle('gallery', 'Photo Gallery & Editorial') }}
        </h2>
        <div class="w-16 h-px bg-[#e2d9cc]/40 mx-auto mt-2"></div>
    </div>

    <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
        @foreach($couple->galleryPhotos as $photo)
        <div class="relative group aspect-square overflow-hidden border border-[#e2d9cc]/40 shadow-xl cursor-pointer bg-black"
             @click="selectedPhoto = '{{ $photo->url }}'">
            <img src="{{ $photo->url }}"
                 alt="{{ $photo->caption ?? 'Gallery Photo' }}"
                 class="w-full h-full object-cover grayscale contrast-105 group-hover:grayscale-0 transition-all duration-700 group-hover:scale-105">
            <div class="absolute inset-0 bg-black/60 opacity-0 group-hover:opacity-100 transition-opacity flex items-end justify-center p-3">
                <span class="text-[10px] font-cinzel text-[#e2d9cc] uppercase tracking-[0.25em]">Expand View</span>
            </div>
        </div>
        @endforeach
    </div>

    <div x-show="selectedPhoto"
         x-cloak
         @click.self="selectedPhoto = null"
         class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/95 backdrop-blur-md">
        <div class="relative max-w-2xl w-full max-h-[90vh] flex flex-col items-center">
            <button @click="selectedPhoto = null"
                    class="absolute -top-10 right-0 text-[#e2d9cc] hover:text-white text-2xl font-bold">
                ✕
            </button>
            <img :src="selectedPhoto" class="max-w-full max-h-[85vh] border border-[#e2d9cc]/60 shadow-2xl object-contain">
        </div>
    </div>
</section>
