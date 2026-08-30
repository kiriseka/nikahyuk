{{-- ─── ROYAL EMERALD PHOTO GALLERY SECTION ────────────────────────── --}}
<section id="gallery" data-builder-section="gallery" class="re-manga-page w-full py-8 sm:py-12 flex flex-col justify-center items-center @if(!empty($isBuilder) && !$couple->hasSection('gallery')) builder-section-hidden @endif">

    <div class="w-full max-w-md mx-auto space-y-6">

        {{-- Section Header --}}
        <div class="text-center">
            <h2 class="font-garamond text-2xl sm:text-4xl text-[#f9f6f0] font-normal"
                data-builder-section="gallery" data-builder-part="title">
                {{ $couple->getSectionTitle('gallery', 'Galeri Foto') }}
            </h2>
            <p class="text-xs uppercase tracking-[0.25em] text-[#d4af37] font-garamond mt-1"
               data-builder-section="gallery" data-builder-part="subtitle">
                {{ $couple->getSectionSubtitle('gallery', 'Our Sweet Moments') }}
            </p>
            <div class="flex items-center justify-center gap-2 mt-2">
                <span class="h-px w-8 bg-[#d4af37]/60"></span>
                <span class="text-[#d4af37] text-xs">✦</span>
                <span class="h-px w-8 bg-[#d4af37]/60"></span>
            </div>
        </div>

        {{-- Gallery Grid Card --}}
        <div class="re-card rounded-[2.5rem] p-4 sm:p-6 relative">
            @if($couple->galleryPhotos && $couple->galleryPhotos->isNotEmpty())
            <div class="grid grid-cols-2 gap-3">
                @foreach($couple->galleryPhotos as $index => $photo)
                <div class="relative group cursor-pointer aspect-square rounded-2xl overflow-hidden border border-[#d4af37]/30 bg-[#021511] shadow-md"
                     @click="openLightbox('{{ $photo->photo_url }}')">
                    <img src="{{ $photo->photo_url }}"
                         alt="Foto Galeri {{ $index + 1 }}"
                         class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110"
                         loading="lazy">
                    <div class="absolute inset-0 bg-gradient-to-t from-[#021511]/80 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity flex items-end justify-center p-3">
                        <span class="w-8 h-8 rounded-full bg-[#d4af37] text-[#021511] flex items-center justify-center text-sm shadow-md">
                            🔍
                        </span>
                    </div>
                </div>
                @endforeach
            </div>
            @else
            <div class="p-8 text-center border-2 border-dashed border-[#d4af37]/30 rounded-2xl bg-[#021511]/60">
                <span class="text-3xl block mb-2">📸</span>
                <p class="text-xs text-[#8fa39e] font-garamond">Foto galeri pre-wedding akan ditampilkan di sini.</p>
            </div>
            @endif
        </div>

    </div>

</section>
