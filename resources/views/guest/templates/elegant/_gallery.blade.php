<section class="py-20 px-6" style="background-color: var(--c-secondary);"
         x-data="{
             lightboxOpen: false,
             currentIndex: 0,
             photos: [
                 @foreach($photos as $photo)
                 { url: '{{ $photo->url }}', caption: '{{ addslashes($photo->caption ?? '') }}' },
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
    <div class="max-w-4xl mx-auto text-center">
        <p class="font-sans text-xs tracking-[0.3em] uppercase mb-4 opacity-60" style="color: var(--c-accent);">Galeri Foto</p>
        <div class="h-px w-12 mx-auto mb-12" style="background-color: var(--c-primary);"></div>

        <div class="columns-2 md:columns-3 gap-3 space-y-3">
            @foreach($photos as $index => $photo)
            <div @click="openLightbox({{ $index }})"
                 class="break-inside-avoid overflow-hidden rounded-sm shadow-sm group cursor-pointer">
                <img src="{{ $photo->url }}"
                     alt="{{ $photo->caption ?: 'Foto pernikahan' }}"
                     loading="lazy"
                     class="w-full h-auto object-cover transition-transform duration-500 group-hover:scale-105">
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
         @click.self="closeLightbox()"
         class="fixed inset-0 z-50 flex items-center justify-center bg-black/90 p-4"
         style="display: none;">

        <button type="button"
                @click="closeLightbox()"
                class="absolute top-4 right-4 text-white/80 hover:text-white p-2.5 rounded-full bg-white/10 hover:bg-white/20 transition-colors z-50 cursor-pointer">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
            </svg>
        </button>

        <button type="button"
                @click.stop="prev()"
                x-show="photos.length > 1"
                class="absolute left-4 top-1/2 -translate-y-1/2 text-white/80 hover:text-white p-3 rounded-full bg-white/10 hover:bg-white/20 transition-colors z-50 cursor-pointer">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
            </svg>
        </button>

        <div class="relative max-w-4xl max-h-[85vh] flex flex-col items-center">
            <template x-if="photos.length > 0">
                <img :src="photos[currentIndex].url"
                     :alt="photos[currentIndex].caption || 'Foto Galeri'"
                     class="max-w-full max-h-[75vh] object-contain rounded-md shadow-2xl">
            </template>
        </div>

        <button type="button"
                @click.stop="next()"
                x-show="photos.length > 1"
                class="absolute right-4 top-1/2 -translate-y-1/2 text-white/80 hover:text-white p-3 rounded-full bg-white/10 hover:bg-white/20 transition-colors z-50 cursor-pointer">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
            </svg>
        </button>
    </div>
</section>
