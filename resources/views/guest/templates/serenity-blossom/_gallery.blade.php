{{-- ─── GALLERY SECTION ──────────────────────────────────────── --}}
<section id="gallery" class="relative py-20 px-6 overflow-hidden"
         x-data="{
             activePhoto: null,
             openModal(url) {
                 this.activePhoto = url;
             },
             closeModal() {
                 this.activePhoto = null;
             }
         }">

    <div class="max-w-4xl mx-auto text-center relative z-10">
        
        {{-- Section Subtitle & Title --}}
        <div data-aos="fade-down" data-aos-duration="1000">
            <p class="text-xs uppercase tracking-[0.3em] text-[#d87a88] font-semibold mb-2">
                Dokumentasi
            </p>
            <h2 class="font-script text-4xl sm:text-5xl text-[#223547] mb-8">
                {{ $couple->getSectionTitle('gallery', 'Galeri Foto') }}
            </h2>
        </div>

        {{-- Photos Grid --}}
        <div class="grid grid-cols-2 sm:grid-cols-3 gap-3 sm:gap-4">
            @foreach($couple->galleryPhotos as $index => $photo)
            <div data-aos="zoom-in" data-aos-delay="{{ ($index % 6) * 100 }}"
                 @click="openModal('{{ $photo->photo_url }}')"
                 class="group relative aspect-square rounded-2xl sm:rounded-3xl overflow-hidden bg-[#fdf2f5] border border-white/80 shadow-md cursor-pointer transform hover:scale-[1.03] transition-all duration-300">
                
                <img src="{{ $photo->photo_url }}"
                     alt="{{ $photo->caption ?? 'Galeri Foto' }}"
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
                    <div class="w-9 h-9 rounded-full bg-white/80 backdrop-blur-xs flex items-center justify-center text-[#223547] shadow-sm">
                        🔍
                    </div>
                </div>

            </div>
            @endforeach
        </div>

    </div>

    {{-- Lightbox Modal --}}
    <div x-show="activePhoto"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         @click.self="closeModal()"
         class="fixed inset-0 z-50 flex items-center justify-center bg-black/80 backdrop-blur-md p-4"
         style="display: none;">
        
        <div class="relative max-w-2xl w-full max-h-[90vh] flex flex-col items-center">
            <button @click="closeModal()"
                    class="absolute -top-10 right-0 text-white hover:text-pink-300 text-sm font-semibold flex items-center gap-1 cursor-pointer">
                <span>Tutup</span>
                <span class="text-lg">✕</span>
            </button>
            
            <img :src="activePhoto" alt="Preview Foto"
                 class="max-w-full max-h-[80vh] object-contain rounded-2xl border-2 border-white/30 shadow-2xl">
        </div>
    </div>

</section>
