{{-- ─── MINANG PADANG HERO SECTION ────────────────────────── --}}
<section id="hero" class="mp-section pt-16 pb-12 flex flex-col items-center" data-aos="fade-up">
    {{-- Decorative Gonjong Crest --}}
    <div class="w-20 h-12 mb-3 text-[#d4af37] opacity-85">
        <svg viewBox="0 0 100 50" fill="none" xmlns="http://www.w3.org/2000/svg" class="w-full h-full">
            <path d="M0,45 Q25,5 50,30 Q75,5 100,45 L100,20 Q75,0 50,20 Q25,0 0,20 Z" fill="currentColor"/>
        </svg>
    </div>

    {{-- Subtitle Greeting --}}
    <p class="text-xs uppercase tracking-[0.35em] text-[#d4af37] font-cinzel font-semibold mb-1">
        <span data-builder-field="greeting_badge">{{ $couple->greeting_badge_text }}</span>
    </p>
    <p class="text-xs uppercase tracking-[0.25em] text-[#e2d1c3] font-cinzel mb-4">
        <span data-builder-field="cover_title">{{ $couple->cover_title_text }}</span>
    </p>

    {{-- Couple Portrait Frame --}}
    @if($couple->couple_photo_url)
    <div class="relative w-40 h-52 sm:w-48 sm:h-60 my-4">
        <div class="w-full h-full rounded-t-full rounded-b-2xl overflow-hidden border-2 border-[#d4af37] shadow-2xl bg-[#200408]">
            <img src="{{ $couple->couple_photo_url }}"
                 alt="{{ $couple->bride_name }} &amp; {{ $couple->groom_name }}"
                 class="w-full h-full object-cover">
        </div>
        <div class="absolute -inset-2 rounded-t-full rounded-b-3xl border border-[#d4af37]/40 pointer-events-none"></div>
    </div>
    @endif

    {{-- Couple Names in Minang Font --}}
    <div class="py-2">
        <h1 class="font-minang text-4xl sm:text-5xl text-[#fbf8f2] leading-tight">
            <span data-builder-field="bride_name">{{ $couple->bride_name }}</span>
        </h1>
        <div class="flex items-center justify-center gap-4 my-2">
            <span class="h-px w-12 bg-[#d4af37]/50"></span>
            <span class="font-cinzel text-xl text-[#d4af37]">&amp;</span>
            <span class="h-px w-12 bg-[#d4af37]/50"></span>
        </div>
        <h1 class="font-minang text-4xl sm:text-5xl text-[#fbf8f2] leading-tight">
            <span data-builder-field="groom_name">{{ $couple->groom_name }}</span>
        </h1>
    </div>

    @if($couple->wedding_date)
    <div class="mt-4 inline-flex items-center gap-2 px-5 py-1.5 rounded-full border border-[#d4af37]/40 bg-[#3b0b13] text-xs sm:text-sm text-[#d4af37] font-cinzel tracking-wider shadow-lg">
        <svg class="w-4 h-4 text-[#d4af37]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
        </svg>
        <span>{{ $couple->wedding_date->translatedFormat('l, d F Y') }}</span>
    </div>
    @endif
</section>
