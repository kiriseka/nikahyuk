{{-- ─── CUTE CARTOON GALLERY SECTION ────────────────────────── --}}
<section id="gallery" class="relative text-center" data-aos="fade-up" x-data="{ selectedPhoto: null }" data-builder-section="gallery" class="@if(!empty($isBuilder) && !$couple->hasSection('gallery')) builder-section-hidden @endif">
    <div class="mb-8">
        <p class="text-xs uppercase tracking-wider text-[#f472b6] font-fredoka font-bold mb-1">Galeri Foto Gemas</p>
        <h2 class="font-pacifico text-2xl sm:text-3xl text-[#1e293b]">
            {{ $couple->getSectionTitle('gallery', 'Galeri Foto') }}
        </h2>
        <div class="w-16 h-1 bg-[#f472b6]/40 rounded-full mx-auto mt-2"></div>
    </div>

    <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
        @foreach($couple->galleryPhotos as $photo)
        <div class="relative group aspect-square rounded-2xl overflow-hidden border-2 border-[#f472b6]/40 shadow-md cursor-pointer bg-[#fdf4ff]"
             @click="selectedPhoto = '{{ $photo->url }}'">
            <img src="{{ $photo->url }}"
                 alt="{{ $photo->caption ?? 'Gallery Photo' }}"
                 class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110">
            <div class="absolute inset-0 bg-gradient-to-t from-[#1e293b]/60 via-transparent opacity-0 group-hover:opacity-100 transition-opacity flex items-end justify-center p-3">
                <span class="text-[11px] font-fredoka text-white uppercase tracking-wider">Perbesar ✨</span>
            </div>
        </div>
        @endforeach
    </div>

    <div x-show="selectedPhoto"
         x-cloak
         @click.self="selectedPhoto = null"
         class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/85 backdrop-blur-md">
        <div class="relative max-w-2xl w-full max-h-[90vh] flex flex-col items-center">
            <button @click="selectedPhoto = null"
                    class="absolute -top-10 right-0 text-white hover:text-[#f472b6] text-2xl font-bold">
                ✕
            </button>
            <img :src="selectedPhoto" class="max-w-full max-h-[85vh] rounded-3xl border-3 border-white shadow-2xl object-contain">
        </div>
    </div>
</section>
