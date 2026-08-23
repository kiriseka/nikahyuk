{{-- ─── COUPLE PROFILE (BRIDE & GROOM) ──────────────────────── --}}
<section class="py-20 px-6 max-w-4xl mx-auto text-center" style="background-color: var(--c-secondary);">
    <p class="font-sans text-xs tracking-[0.3em] uppercase mb-2 opacity-60" style="color: var(--c-accent);">
        Pasangan Mempelai
    </p>
    <h2 class="font-invitation text-4xl sm:text-5xl italic mb-12" style="color: var(--c-primary);">
        Mempelai Bahagia
    </h2>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-8 items-center max-w-3xl mx-auto">
        
        {{-- Mempelai Wanita (Bride) --}}
        <div class="p-8 rounded-2xl border shadow-sm flex flex-col items-center text-center group hover:shadow-md transition-all"
             style="background-color: #ffffff; border-color: var(--c-primary); border-opacity: 0.3;">
            
            {{-- Photo / Avatar Frame --}}
            <div class="relative w-36 h-48 mb-6 rounded-t-full rounded-b-xl overflow-hidden border-2 shadow-md shrink-0"
                 style="border-color: var(--c-primary); background-color: var(--c-secondary);">
                @if($couple->bride_photo_url)
                <img src="{{ $couple->bride_photo_url }}" alt="{{ $couple->bride_name }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                @else
                <div class="w-full h-full flex items-center justify-center font-invitation text-5xl italic" style="color: var(--c-primary);">
                    {{ substr($couple->bride_name, 0, 1) }}
                </div>
                @endif
            </div>

            <span class="font-sans text-[11px] uppercase tracking-[0.2em] font-semibold px-3 py-1 rounded-full mb-2"
                  style="background-color: var(--c-secondary); color: var(--c-accent);">
                Mempelai Wanita
            </span>

            <h3 class="font-invitation text-3xl sm:text-4xl leading-tight my-2" style="color: var(--c-charcoal, #2d2d2d);">
                {{ $couple->bride_name }}
            </h3>

            @if($couple->bride_parents)
            <p class="font-sans text-xs mt-2 leading-relaxed opacity-80" style="color: var(--c-accent);">
                Putri tercinta dari: <br>
                <strong class="font-medium text-stone-800">{{ $couple->bride_parents }}</strong>
            </p>
            @endif

            @if($couple->bride_instagram)
            <a href="https://instagram.com/{{ ltrim($couple->bride_instagram, '@') }}" target="_blank" rel="noopener"
               class="inline-flex items-center gap-1.5 mt-5 px-4 py-1.5 rounded-full border text-xs font-sans font-medium transition-all hover:opacity-80 shadow-xs"
               style="border-color: var(--c-primary); color: var(--c-primary); background-color: var(--c-secondary);">
                <svg class="w-3.5 h-3.5 fill-current" viewBox="0 0 24 24">
                    <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/>
                </svg>
                <span>{{ '@' . ltrim($couple->bride_instagram, '@') }}</span>
            </a>
            @endif
        </div>

        {{-- Mempelai Pria (Groom) --}}
        <div class="p-8 rounded-2xl border shadow-sm flex flex-col items-center text-center group hover:shadow-md transition-all"
             style="background-color: #ffffff; border-color: var(--c-primary); border-opacity: 0.3;">
            
            {{-- Photo / Avatar Frame --}}
            <div class="relative w-36 h-48 mb-6 rounded-t-full rounded-b-xl overflow-hidden border-2 shadow-md shrink-0"
                 style="border-color: var(--c-primary); background-color: var(--c-secondary);">
                @if($couple->groom_photo_url)
                <img src="{{ $couple->groom_photo_url }}" alt="{{ $couple->groom_name }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                @else
                <div class="w-full h-full flex items-center justify-center font-invitation text-5xl italic" style="color: var(--c-primary);">
                    {{ substr($couple->groom_name, 0, 1) }}
                </div>
                @endif
            </div>

            <span class="font-sans text-[11px] uppercase tracking-[0.2em] font-semibold px-3 py-1 rounded-full mb-2"
                  style="background-color: var(--c-secondary); color: var(--c-accent);">
                Mempelai Pria
            </span>

            <h3 class="font-invitation text-3xl sm:text-4xl leading-tight my-2" style="color: var(--c-charcoal, #2d2d2d);">
                {{ $couple->groom_name }}
            </h3>

            @if($couple->groom_parents)
            <p class="font-sans text-xs mt-2 leading-relaxed opacity-80" style="color: var(--c-accent);">
                Putra tercinta dari: <br>
                <strong class="font-medium text-stone-800">{{ $couple->groom_parents }}</strong>
            </p>
            @endif

            @if($couple->groom_instagram)
            <a href="https://instagram.com/{{ ltrim($couple->groom_instagram, '@') }}" target="_blank" rel="noopener"
               class="inline-flex items-center gap-1.5 mt-5 px-4 py-1.5 rounded-full border text-xs font-sans font-medium transition-all hover:opacity-80 shadow-xs"
               style="border-color: var(--c-primary); color: var(--c-primary); background-color: var(--c-secondary);">
                <svg class="w-3.5 h-3.5 fill-current" viewBox="0 0 24 24">
                    <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/>
                </svg>
                <span>{{ '@' . ltrim($couple->groom_instagram, '@') }}</span>
            </a>
            @endif
        </div>

    </div>
</section>
