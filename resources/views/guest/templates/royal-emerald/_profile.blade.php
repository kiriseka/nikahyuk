{{-- ─── ROYAL EMERALD COUPLE PROFILE SECTION ────────────────────────── --}}
<section id="profile" data-builder-section="profile" class="re-manga-page w-full py-8 sm:py-12 flex flex-col justify-center items-center">

    <div class="w-full max-w-md mx-auto space-y-6">

        {{-- Section Header --}}
        <div class="text-center">
            <h2 class="font-garamond text-2xl sm:text-4xl text-[#f9f6f0] font-normal"
                data-builder-section="profile" data-builder-part="title">
                {{ $couple->getSectionTitle('profile', 'Kedua Mempelai') }}
            </h2>
            <p class="text-xs uppercase tracking-[0.25em] text-[#d4af37] font-garamond mt-1"
               data-builder-section="profile" data-builder-part="subtitle">
                {{ $couple->getSectionSubtitle('profile', 'Groom & Bride') }}
            </p>
            <div class="flex items-center justify-center gap-2 mt-2">
                <span class="h-px w-8 bg-[#d4af37]/60"></span>
                <span class="text-[#d4af37] text-xs">✦</span>
                <span class="h-px w-8 bg-[#d4af37]/60"></span>
            </div>
        </div>

        {{-- 1. Groom Profile Card --}}
        <div class="re-card rounded-[2.5rem] p-6 sm:p-8 text-center relative overflow-hidden">
            
            {{-- Groom Photo Arch --}}
            <div class="relative mx-auto mb-4 w-36 h-48 sm:w-40 sm:h-52 builder-photo-container" data-builder-photo="groom_photo">
                @if($couple->groom_photo_url)
                <div class="w-full h-full rounded-t-full rounded-b-2xl overflow-hidden border-2 border-[#d4af37] shadow-xl bg-[#021511]">
                    <img src="{{ $couple->groom_photo_url }}"
                         alt="{{ $couple->groom_name }}"
                         class="w-full h-full object-cover">
                </div>
                <div class="absolute -inset-1.5 rounded-t-full rounded-b-3xl border border-[#d4af37]/30 pointer-events-none"></div>
                @else
                <div class="w-full h-full rounded-t-full rounded-b-2xl border-2 border-[#d4af37] flex flex-col items-center justify-center bg-[#021511] text-[#d4af37] shadow-lg">
                    <span class="font-garamond text-3xl">{{ substr($couple->groom_name, 0, 1) }}</span>
                    <span class="text-[10px] uppercase tracking-widest text-[#8fa39e] mt-1">The Groom</span>
                </div>
                @endif
            </div>

            {{-- Groom Name --}}
            <h3 class="font-garamond text-2xl sm:text-3xl text-[#f9f6f0] font-normal leading-snug"
                data-builder-field="groom_name">
                {{ $couple->groom_name }}
            </h3>
            
            @if(!empty($isBuilder) || $couple->groom_nickname)
            <p class="text-xs uppercase tracking-widest text-[#d4af37] font-garamond mt-0.5"
               data-builder-field="groom_nickname">
                ({{ $couple->groom_nickname ?: 'Nama Panggilan' }})
            </p>
            @endif

            {{-- Groom Parents --}}
            @if(!empty($isBuilder) || $couple->groom_parents)
            <div class="mt-4 pt-3 border-t border-[#d4af37]/20 text-xs text-[#8fa39e] leading-relaxed">
                <p class="text-[11px] uppercase tracking-wider text-[#d4af37]/90 mb-1 font-garamond">Putra dari Pasangan</p>
                <p class="text-[#f9f6f0]/90 font-garamond text-sm" data-builder-field="groom_parents">
                    {{ $couple->groom_parents ?: 'Bpk. Nama Ayah & Ibu Nama Ibu' }}
                </p>
            </div>
            @endif

            {{-- Groom Instagram --}}
            @if(!empty($isBuilder) || $couple->groom_instagram)
            <div class="mt-4">
                <a id="groom-instagram-link"
                   href="https://instagram.com/{{ $couple->groom_instagram_clean }}"
                   target="_blank" rel="noopener"
                   class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full border border-[#d4af37]/40 bg-[#021511]/80 text-xs text-[#d4af37] hover:bg-[#d4af37] hover:text-[#021511] transition-colors shadow-sm font-garamond">
                    <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                    <span data-builder-field="groom_instagram">{{ '@' . $couple->groom_instagram_clean }}</span>
                </a>
            </div>
            @endif
        </div>

        {{-- Center Ampersand Connector --}}
        <div class="flex items-center justify-center my-2">
            <div class="w-10 h-10 rounded-full border border-[#d4af37]/50 bg-[#062b22] flex items-center justify-center font-playfair italic text-xl text-[#d4af37] shadow-lg">
                &amp;
            </div>
        </div>

        {{-- 2. Bride Profile Card --}}
        <div class="re-card rounded-[2.5rem] p-6 sm:p-8 text-center relative overflow-hidden">
            
            {{-- Bride Photo Arch --}}
            <div class="relative mx-auto mb-4 w-36 h-48 sm:w-40 sm:h-52 builder-photo-container" data-builder-photo="bride_photo">
                @if($couple->bride_photo_url)
                <div class="w-full h-full rounded-t-full rounded-b-2xl overflow-hidden border-2 border-[#d4af37] shadow-xl bg-[#021511]">
                    <img src="{{ $couple->bride_photo_url }}"
                         alt="{{ $couple->bride_name }}"
                         class="w-full h-full object-cover">
                </div>
                <div class="absolute -inset-1.5 rounded-t-full rounded-b-3xl border border-[#d4af37]/30 pointer-events-none"></div>
                @else
                <div class="w-full h-full rounded-t-full rounded-b-2xl border-2 border-[#d4af37] flex flex-col items-center justify-center bg-[#021511] text-[#d4af37] shadow-lg">
                    <span class="font-garamond text-3xl">{{ substr($couple->bride_name, 0, 1) }}</span>
                    <span class="text-[10px] uppercase tracking-widest text-[#8fa39e] mt-1">The Bride</span>
                </div>
                @endif
            </div>

            {{-- Bride Name --}}
            <h3 class="font-garamond text-2xl sm:text-3xl text-[#f9f6f0] font-normal leading-snug"
                data-builder-field="bride_name">
                {{ $couple->bride_name }}
            </h3>
            
            @if(!empty($isBuilder) || $couple->bride_nickname)
            <p class="text-xs uppercase tracking-widest text-[#d4af37] font-garamond mt-0.5"
               data-builder-field="bride_nickname">
                ({{ $couple->bride_nickname ?: 'Nama Panggilan' }})
            </p>
            @endif

            {{-- Bride Parents --}}
            @if(!empty($isBuilder) || $couple->bride_parents)
            <div class="mt-4 pt-3 border-t border-[#d4af37]/20 text-xs text-[#8fa39e] leading-relaxed">
                <p class="text-[11px] uppercase tracking-wider text-[#d4af37]/90 mb-1 font-garamond">Putri dari Pasangan</p>
                <p class="text-[#f9f6f0]/90 font-garamond text-sm" data-builder-field="bride_parents">
                    {{ $couple->bride_parents ?: 'Bpk. Nama Ayah & Ibu Nama Ibu' }}
                </p>
            </div>
            @endif

            {{-- Bride Instagram --}}
            @if(!empty($isBuilder) || $couple->bride_instagram)
            <div class="mt-4">
                <a id="bride-instagram-link"
                   href="https://instagram.com/{{ $couple->bride_instagram_clean }}"
                   target="_blank" rel="noopener"
                   class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full border border-[#d4af37]/40 bg-[#021511]/80 text-xs text-[#d4af37] hover:bg-[#d4af37] hover:text-[#021511] transition-colors shadow-sm font-garamond">
                    <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                    <span data-builder-field="bride_instagram">{{ '@' . $couple->bride_instagram_clean }}</span>
                </a>
            </div>
            @endif
        </div>

    </div>

</section>
