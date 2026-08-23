{{-- ─── GALERI FOTO / PHOTO GALLERY ───────────────────────── --}}
<section id="galleries" class="relative py-20 px-6 overflow-hidden bg-[#637f94] text-white"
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

    {{-- Background Texture --}}
    <div class="absolute inset-0 opacity-15 pointer-events-none bg-cover bg-center"
         style="background-image: url('https://api.owlink.id/uploads/contenful/bg_glery_2.png');"></div>

    <div class="relative z-10 max-w-2xl mx-auto text-center">
        <p class="text-xs uppercase tracking-[0.25em] text-[#f2e8e8]/80 font-medium font-content mb-2">
            Momen Bahagia
        </p>
        <h2 class="font-title text-4xl sm:text-5xl text-[#f2e8e8] mb-10 drop-shadow-md">
            {{ $couple->getSectionTitle('gallery', 'Galeri Foto') }}
        </h2>

        {{-- Photo Grid --}}
        <div class="grid grid-cols-2 sm:grid-cols-3 gap-3 sm:gap-4 p-4 rounded-3xl bg-[#f2e8e8]/10 border border-[#f2e8e8]/25 backdrop-blur-xs">
            @foreach($couple->galleryPhotos as $index => $photo)
            <div @click="openLightbox({{ $index }})"
                 class="group relative aspect-square rounded-2xl overflow-hidden cursor-pointer shadow-md bg-stone-200 border-2 border-[#f2e8e8]/40 hover:border-white transition-all transform hover:scale-[1.02]">
                <img src="{{ $photo->url }}"
                     alt="{{ $photo->caption ?? 'Foto Pernikahan' }}"
                     loading="lazy"
                     class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110">
                <div class="absolute inset-0 bg-black/30 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v3m0 0v3m0-3h3m-3 0H7"/>
                    </svg>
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
         class="fixed inset-0 z-50 flex items-center justify-center bg-black/90 p-4 backdrop-blur-md">
        
        {{-- Close Button --}}
        <button type="button" @click="lightboxOpen = false"
                class="absolute top-4 right-4 text-white hover:text-stone-300 p-2 rounded-full bg-white/10 hover:bg-white/20 transition-colors z-50">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
            </svg>
        </button>

        {{-- Previous Button --}}
        <button type="button" @click.stop="prevPhoto()"
                class="absolute left-4 top-1/2 -translate-y-1/2 text-white hover:text-stone-300 p-3 rounded-full bg-white/10 hover:bg-white/20 transition-colors z-50">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
            </svg>
        </button>

        {{-- Current Image Display --}}
        <div class="relative max-w-3xl max-h-[80vh] flex flex-col items-center">
            <template x-if="photos.length > 0">
                <div class="text-center">
                    <img :src="photos[currentPhotoIndex].url"
                         :alt="photos[currentPhotoIndex].caption"
                         class="max-w-full max-h-[70vh] object-contain rounded-2xl shadow-2xl border-2 border-white/20">
                    <p x-show="photos[currentPhotoIndex].caption" x-text="photos[currentPhotoIndex].caption"
                       class="text-xs text-white/80 font-content mt-3 px-4 py-1.5 rounded-full bg-white/10 inline-block"></p>
                </div>
            </template>
        </div>

        {{-- Next Button --}}
        <button type="button" @click.stop="nextPhoto()"
                class="absolute right-4 top-1/2 -translate-y-1/2 text-white hover:text-stone-300 p-3 rounded-full bg-white/10 hover:bg-white/20 transition-colors z-50">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
            </svg>
        </button>
    </div>
</section>
