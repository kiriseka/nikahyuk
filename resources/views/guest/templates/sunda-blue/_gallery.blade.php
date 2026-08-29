{{-- ─── GALERI FOTO / PHOTO GALLERY ───────────────────────── --}}
<section id="galleries" data-builder-section="gallery" class="relative py-20 px-6 overflow-hidden bg-gradient-to-b from-[#466377] via-[#526f84] to-[#466377] text-white @if(!empty($isBuilder) && !$couple->hasSection('gallery')) builder-section-hidden @endif"
         x-data="{
             lightboxOpen: false,
             currentPhotoIndex: 0,
             photos: [
                 @foreach($couple->galleryPhotos as $photo)
                 { url: '{{ $photo->url }}', caption: '{{ addslashes($photo->caption ?? '') }}' },
                 @endforeach
             ],
             openLightbox(index) {
                 this.currentPhotoIndex = index;
                 this.lightboxOpen = true;
             },
             nextPhoto() {
                 this.currentPhotoIndex = (this.currentPhotoIndex + 1) % this.photos.length;
             },
             prevPhoto() {
                 this.currentPhotoIndex = (this.currentPhotoIndex - 1 + this.photos.length) % this.photos.length;
             }
         }">

    {{-- Background Texture with Parallax --}}
    <div class="absolute inset-0 opacity-15 pointer-events-none bg-cover bg-center mix-blend-overlay"
         data-parallax-depth="0.1"
         style="background-image: url('https://api.owlink.id/uploads/contenful/bg_glery_2.png');"></div>

    <div class="relative z-10 max-w-2xl mx-auto text-center">
        
        {{-- Section Subtitle & Title --}}
        <p data-builder-section="gallery" data-builder-part="subtitle" class="text-xs uppercase tracking-[0.3em] text-[#f5e6a3] font-serif-royal font-semibold mb-2"
           data-aos="fade-up">
            {{ $couple->getSectionSubtitle('gallery', 'Momen Bahagia') }}
        </p>
        <h2 data-builder-section="gallery" data-builder-part="title" class="font-title text-4xl sm:text-5xl text-[#fbf7f4] mb-10 drop-shadow-md"
            data-aos="fade-up" data-aos-delay="100">
            {{ $couple->getSectionTitle('gallery', 'Galeri Foto') }}
        </h2>

        {{-- Photo Grid with Staggered AOS & 3D Scroll Parallax --}}
        <div data-parallax-3d="card"
             class="grid grid-cols-2 sm:grid-cols-3 gap-3 sm:gap-4 p-4 sm:p-6 rounded-[32px] bg-[#22323d]/40 border-2 border-[#d4af37]/30 backdrop-blur-sm shadow-2xl">
            @foreach($couple->galleryPhotos as $index => $photo)
            <div @click="openLightbox({{ $index }})"
                 data-aos="zoom-in"
                 data-aos-delay="{{ 150 + (($index % 6) * 100) }}"
                 class="group relative aspect-square rounded-2xl overflow-hidden cursor-pointer shadow-md bg-stone-800 border-2 border-[#d4af37]/40 hover:border-[#f5e6a3] transition-all duration-500 transform hover:scale-[1.04] hover:shadow-[0_10px_25px_rgba(212,175,55,0.3)]">
                <img src="{{ $photo->url }}"
                     alt="{{ $photo->caption ?? 'Foto Pernikahan' }}"
                     loading="lazy"
                     class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
                <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/20 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-center justify-center">
                    <div class="w-10 h-10 rounded-full bg-[#d4af37] text-[#22323d] flex items-center justify-center shadow-lg transform scale-75 group-hover:scale-100 transition-transform duration-300">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v3m0 0v3m0-3h3m-3 0H7"/>
                        </svg>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>

    {{-- Interactive Lightbox Modal --}}
    <div x-show="lightboxOpen"
         x-cloak
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         @keydown.escape.window="lightboxOpen = false"
         @click.self="lightboxOpen = false"
         class="fixed inset-0 z-50 flex items-center justify-center bg-black/95 p-4 backdrop-blur-md">
        
        {{-- Close Button --}}
        <button type="button" @click="lightboxOpen = false"
                class="absolute top-5 right-5 text-white/80 hover:text-white p-2.5 rounded-full bg-white/10 hover:bg-white/20 transition-colors z-50 cursor-pointer">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
            </svg>
        </button>

        {{-- Previous Button --}}
        <button type="button" @click.stop="prevPhoto()"
                class="absolute left-4 top-1/2 -translate-y-1/2 text-white/80 hover:text-white p-3 rounded-full bg-white/10 hover:bg-white/20 transition-colors z-50 cursor-pointer">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
            </svg>
        </button>

        {{-- Current Image Display with Scale In --}}
        <div class="relative max-w-4xl max-h-[85vh] flex flex-col items-center"
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="scale-90 opacity-0"
             x-transition:enter-end="scale-100 opacity-100">
            <template x-if="photos.length > 0">
                <div class="text-center">
                    <img :src="photos[currentPhotoIndex].url"
                         :alt="photos[currentPhotoIndex].caption"
                         class="max-w-full max-h-[75vh] object-contain rounded-2xl shadow-2xl border-2 border-[#d4af37]/50">
                    <p x-show="photos[currentPhotoIndex].caption" x-text="photos[currentPhotoIndex].caption"
                       class="text-xs text-[#f5e6a3] font-content mt-3 px-5 py-1.5 rounded-full bg-[#22323d]/80 border border-[#d4af37]/30 inline-block"></p>
                </div>
            </template>
        </div>

        {{-- Next Button --}}
        <button type="button" @click.stop="nextPhoto()"
                class="absolute right-4 top-1/2 -translate-y-1/2 text-white/80 hover:text-white p-3 rounded-full bg-white/10 hover:bg-white/20 transition-colors z-50 cursor-pointer">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
            </svg>
        </button>
    </div>
</section>
