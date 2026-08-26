{{-- ─── GALLERY SECTION ──────────────────────────────────────── --}}
<section id="gallery" data-builder-section="gallery" class="relative py-20 px-6 overflow-hidden @if(!empty($isBuilder) && !$couple->hasSection('gallery')) builder-section-hidden @endif"
         x-data="{
             lightboxOpen: false,
             currentIndex: 0,
             photos: [
                 @foreach($couple->galleryPhotos as $p)
                 { url: '{{ $p->url }}', caption: '{{ addslashes($p->caption ?? '') }}' },
                 @endforeach
             ],
             openLightbox(index) {
                 this.currentIndex = index;
                 this.lightboxOpen = true;
             },
             closeLightbox() {
                 this.lightboxOpen = false;
             },
             next() {
                 this.currentIndex = (this.currentIndex + 1) % this.photos.length;
             },
             prev() {
                 this.currentIndex = (this.currentIndex - 1 + this.photos.length) % this.photos.length;
             }
         }">

    <div class="max-w-4xl mx-auto text-center relative z-10">
        
        {{-- Section Subtitle & Title --}}
        <div data-aos="fade-down" data-aos-duration="1000">
            <p data-builder-section="gallery" data-builder-part="subtitle" class="text-xs uppercase tracking-[0.3em] text-[#d87a88] font-semibold mb-2">
                {{ $couple->getSectionSubtitle('gallery', 'Dokumentasi') }}
            </p>
            <h2 data-builder-section="gallery" data-builder-part="title" class="font-script text-4xl sm:text-5xl text-[#223547] mb-8">
                {{ $couple->getSectionTitle('gallery', 'Galeri Foto') }}
            </h2>
        </div>

        {{-- Photos Grid --}}
        <div class="grid grid-cols-2 sm:grid-cols-3 gap-3 sm:gap-4">
            @foreach($couple->galleryPhotos as $index => $photo)
            <div data-aos="zoom-in" data-aos-delay="{{ ($index % 6) * 100 }}"
                 @click="openLightbox({{ $index }})"
                 class="group relative aspect-square rounded-2xl sm:rounded-3xl overflow-hidden bg-[#fdf2f5] border border-white/80 shadow-md cursor-pointer transform hover:scale-[1.03] transition-all duration-300">
                
                <img src="{{ $photo->url }}"
                     alt="{{ $photo->caption ?? 'Galeri Foto' }}"
                     loading="lazy"
                     class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">

                <div class="absolute inset-0 bg-gradient-to-t from-[#223547]/60 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-end p-3 text-left">
                    @if($photo->caption)
                    <p class="text-[11px] text-white font-medium truncate drop-shadow-sm">
                        {{ $photo->caption }}
                    </p>
                    @endif
                </div>

                {{-- Zoom Icon Overlay --}}
                <div class="absolute inset-0 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                    <div class="w-9 h-9 rounded-full bg-white/80 backdrop-blur-sm flex items-center justify-center text-[#223547] shadow-sm">
                        🔍
                    </div>
                </div>

            </div>
            @endforeach
        </div>

    </div>

    {{-- Lightbox Modal --}}
    <div x-show="lightboxOpen"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         @keydown.escape.window="closeLightbox()"
         @keydown.right.window="next()"
         @keydown.left.window="prev()"
         @click.self="closeLightbox()"
         class="fixed inset-0 z-[70] flex items-center justify-center bg-black/85 backdrop-blur-md p-4"
         style="display: none;">
        
        {{-- Close Button --}}
        <button type="button"
                @click="closeLightbox()"
                class="absolute top-4 right-4 z-50 text-white/90 hover:text-white p-2.5 rounded-full bg-white/10 hover:bg-white/20 backdrop-blur-sm transition-colors cursor-pointer"
                title="Tutup">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
            </svg>
        </button>

        {{-- Prev Button --}}
        <button type="button"
                @click.stop="prev()"
                x-show="photos.length > 1"
                class="absolute left-3 sm:left-6 top-1/2 -translate-y-1/2 z-50 text-white/90 hover:text-white p-3 rounded-full bg-white/10 hover:bg-white/20 backdrop-blur-sm transition-colors cursor-pointer"
                title="Foto Sebelumnya">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
            </svg>
        </button>

        {{-- Next Button --}}
        <button type="button"
                @click.stop="next()"
                x-show="photos.length > 1"
                class="absolute right-3 sm:right-6 top-1/2 -translate-y-1/2 z-50 text-white/90 hover:text-white p-3 rounded-full bg-white/10 hover:bg-white/20 backdrop-blur-sm transition-colors cursor-pointer"
                title="Foto Selanjutnya">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
            </svg>
        </button>

        {{-- Modal Image Container --}}
        <div class="relative max-w-4xl max-h-[85vh] flex flex-col items-center justify-center p-2"
             @click.stop>
            <template x-if="photos.length > 0">
                <img :src="photos[currentIndex].url"
                     :alt="photos[currentIndex].caption || 'Foto Galeri'"
                     class="max-w-full max-h-[75vh] object-contain rounded-2xl shadow-2xl border-2 border-white/20">
            </template>
            <p class="text-xs text-white/80 mt-3 font-mono" x-text="(currentIndex + 1) + ' / ' + photos.length"></p>
            <template x-if="photos[currentIndex]?.caption">
                <p class="text-xs text-stone-200 mt-1 italic text-center max-w-md" x-text="photos[currentIndex].caption"></p>
            </template>
        </div>
    </div>

</section>
