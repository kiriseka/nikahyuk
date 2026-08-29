{{-- ─── CUTE CARTOON BRIDE & GROOM PROFILE ────────────────────────── --}}
<section id="profile" class="relative text-center" data-aos="fade-up" data-builder-section="profile">
    {{-- Section Header --}}
    <div class="mb-8">
        <p class="text-xs uppercase tracking-wider text-[#f472b6] font-fredoka font-bold mb-1">Pasangan Gemas</p>
        <h2 class="font-pacifico text-2xl sm:text-3xl text-[#1e293b]">Kedua Mempelai</h2>
        <div class="w-16 h-1 bg-[#f472b6]/40 rounded-full mx-auto mt-2"></div>
    </div>

    <div class="space-y-10">
        {{-- Bride Profile Card --}}
        <div class="cc-card p-6 sm:p-8 flex flex-col items-center text-center relative" data-aos="fade-up" data-aos-delay="100">
            <div class="relative w-32 h-40 mb-4">
                <div class="absolute -top-2 left-1/2 -translate-x-1/2 w-14 h-5 bg-[#7dd3fc] rotate-[-4deg] rounded shadow z-10"></div>
                @if($couple->bride_photo_url)
                    <div class="w-full h-full rounded-2xl overflow-hidden border-3 border-[#f472b6] bg-[#fdf4ff] shadow-md">
                        <img src="{{ $couple->bride_photo_url }}" alt="<span data-builder-field="bride_name">{{ $couple->bride_name }}</span>" class="w-full h-full object-cover">
                    </div>
                @else
                    <div class="w-24 h-24 rounded-full border-3 border-[#f472b6] flex items-center justify-center bg-[#fdf4ff] text-[#f472b6] font-pacifico text-3xl shadow mx-auto mt-6">
                        {{ substr($couple->bride_name, 0, 1) }}
                    </div>
                @endif
                <div class="absolute -inset-1 rounded-3xl border border-[#c084fc] pointer-events-none"></div>
            </div>

            <h3 class="font-pacifico text-2xl text-[#1e293b] leading-snug"><span data-builder-field="bride_name">{{ $couple->bride_name }}</span></h3>
            @if($couple->bride_nickname)
                <p class="text-xs font-fredoka text-[#f472b6] font-bold tracking-wider mt-0.5">(<span data-builder-field="bride_nickname">{{ $couple->bride_nickname ?? $couple->bride_name }}</span>)</p>
            @endif

            @if($couple->bride_parents)
                <p class="text-xs sm:text-sm text-[#64748b] mt-3 max-w-sm font-fredoka">
                    Putri tercinta dari <span data-builder-field="bride_parents">{{ $couple->bride_parents }}</span>
                </p>
            @endif

            @if($couple->bride_instagram)
                <a href="https://instagram.com/{{ $couple->bride_instagram_clean }}"
                   target="_blank"
                   rel="noopener noreferrer"
                   class="mt-4 inline-flex items-center gap-1.5 px-3.5 py-1 rounded-full border border-[#f472b6]/40 bg-[#fdf2f8] text-xs text-[#f472b6] hover:bg-[#f472b6] hover:text-white transition-colors font-fredoka font-semibold">
                    <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/>
                    </svg>
                    <span><span data-builder-field="bride_instagram">{{ '@' . $couple->bride_instagram_clean }}</span></span>
                </a>
            @endif
        </div>

        {{-- Center Divider Motif --}}
        <div class="flex items-center justify-center gap-3">
            <span class="h-0.5 w-16 bg-[#f472b6]/40"></span>
            <span class="text-2xl">💖</span>
            <span class="h-0.5 w-16 bg-[#f472b6]/40"></span>
        </div>

        {{-- Groom Profile Card --}}
        <div class="cc-card p-6 sm:p-8 flex flex-col items-center text-center relative" data-aos="fade-up" data-aos-delay="200">
            <div class="relative w-32 h-40 mb-4">
                <div class="absolute -top-2 left-1/2 -translate-x-1/2 w-14 h-5 bg-[#fef08a] rotate-[3deg] rounded shadow z-10"></div>
                @if($couple->groom_photo_url)
                    <div class="w-full h-full rounded-2xl overflow-hidden border-3 border-[#7dd3fc] bg-[#fdf4ff] shadow-md">
                        <img src="{{ $couple->groom_photo_url }}" alt="<span data-builder-field="groom_name">{{ $couple->groom_name }}</span>" class="w-full h-full object-cover">
                    </div>
                @else
                    <div class="w-24 h-24 rounded-full border-3 border-[#7dd3fc] flex items-center justify-center bg-[#fdf4ff] text-[#7dd3fc] font-pacifico text-3xl shadow mx-auto mt-6">
                        {{ substr($couple->groom_name, 0, 1) }}
                    </div>
                @endif
                <div class="absolute -inset-1 rounded-3xl border border-[#f472b6] pointer-events-none"></div>
            </div>

            <h3 class="font-pacifico text-2xl text-[#1e293b] leading-snug"><span data-builder-field="groom_name">{{ $couple->groom_name }}</span></h3>
            @if($couple->groom_nickname)
                <p class="text-xs font-fredoka text-[#7dd3fc] font-bold tracking-wider mt-0.5">(<span data-builder-field="groom_nickname">{{ $couple->groom_nickname ?? $couple->groom_name }}</span>)</p>
            @endif

            @if($couple->groom_parents)
                <p class="text-xs sm:text-sm text-[#64748b] mt-3 max-w-sm font-fredoka">
                    Putra tercinta dari <span data-builder-field="groom_parents">{{ $couple->groom_parents }}</span>
                </p>
            @endif

            @if($couple->groom_instagram)
                <a href="https://instagram.com/{{ $couple->groom_instagram_clean }}"
                   target="_blank"
                   rel="noopener noreferrer"
                   class="mt-4 inline-flex items-center gap-1.5 px-3.5 py-1 rounded-full border border-[#7dd3fc]/40 bg-[#f0f9ff] text-xs text-[#0284c7] hover:bg-[#7dd3fc] hover:text-white transition-colors font-fredoka font-semibold">
                    <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/>
                    </svg>
                    <span><span data-builder-field="groom_instagram">{{ '@' . $couple->groom_instagram_clean }}</span></span>
                </a>
            @endif
        </div>
    </div>
</section>
