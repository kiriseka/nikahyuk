<section class="py-20 px-6" style="background-color: var(--c-secondary);">
    <div class="max-w-4xl mx-auto text-center">
        <p class="font-sans text-xs tracking-[0.3em] uppercase mb-4 opacity-60" style="color: var(--c-accent);">Galeri Foto</p>
        <div class="h-px w-12 mx-auto mb-12" style="background-color: var(--c-primary);"></div>

        <div class="columns-2 md:columns-3 gap-3 space-y-3">
            @foreach($photos as $photo)
            <div class="break-inside-avoid overflow-hidden rounded-sm shadow-sm group">
                <img src="{{ $photo->url }}"
                     alt="{{ $photo->caption ?: 'Foto pernikahan' }}"
                     loading="lazy"
                     class="w-full h-auto object-cover transition-transform duration-500 group-hover:scale-105">
            </div>
            @endforeach
        </div>
    </div>
</section>
