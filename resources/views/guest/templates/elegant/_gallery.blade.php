{{-- ─── ELEGANT GALLERY SECTION ────────────────────────────────── --}}
<section id="gallery" data-builder-section="gallery" class="relative py-20 px-6 text-center @if(!empty($isBuilder) && !$couple->hasSection('gallery')) builder-section-hidden @endif" data-aos="fade-up" x-data="{ selectedPhoto: null }">
    <div class="max-w-4xl mx-auto">
        <p data-builder-section="gallery" data-builder-part="subtitle" class="text-xs uppercase tracking-[0.3em] text-[#8b6f47] font-semibold mb-2">
            {{ $couple->getSectionSubtitle('gallery', 'Momen Indah') }}
        </p>
        <h2 data-builder-section="gallery" data-builder-part="title" class="font-serif text-3xl sm:text-4xl text-[#2d2d2d] mb-3">
            {{ $couple->getSectionTitle('gallery', 'Galeri Foto') }}
        </h2>
        <div class="w-16 h-0.5 bg-[#c9a87c] mx-auto mb-6"></div>
        <p data-builder-section="gallery" data-builder-part="content" data-multiline="true" class="text-xs sm:text-sm text-[#8b6f47] max-w-md mx-auto mb-10 leading-relaxed">
            {{ $couple->getSectionContent('gallery', 'Potret kenangan manis dan momen perjalanan cinta kami:') }}
        </p>

        <div class="grid grid-cols-2 sm:grid-cols-3 gap-3 sm:gap-4">
            @foreach($couple->galleryPhotos as $photo)
            <div class="relative group aspect-square rounded-2xl overflow-hidden border border-[#c9a87c]/30 shadow-md cursor-pointer bg-[#fdfbf7]"
                 @click="selectedPhoto = '{{ $photo->url }}'">
                <img src="{{ $photo->url }}"
                     alt="{{ $photo->caption ?? 'Gallery Photo' }}"
                     class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110">
                <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-transparent opacity-0 group-hover:opacity-100 transition-opacity flex items-end justify-center p-3">
                    <span class="text-[11px] text-white uppercase tracking-wider font-semibold">Perbesar</span>
                </div>
            </div>
            @endforeach
        </div>

        <div x-show="selectedPhoto"
             x-cloak
             @click.self="selectedPhoto = null"
             class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/90 backdrop-blur-md">
            <div class="relative max-w-3xl w-full max-h-[90vh] flex flex-col items-center">
                <button @click="selectedPhoto = null"
                        class="absolute -top-10 right-0 text-white hover:text-[#c9a87c] text-2xl font-bold">
                    ✕
                </button>
                <img :src="selectedPhoto" class="max-w-full max-h-[85vh] rounded-2xl border-2 border-white/30 shadow-2xl object-contain">
            </div>
        </div>
    </div>
</section>
