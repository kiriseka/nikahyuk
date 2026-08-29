{{-- ─── JAPANESE ZEN HERO SECTION ────────────────────────── --}}
<section id="hero" class="relative pt-12 pb-8 text-center flex flex-col items-center" data-aos="fade-up">
    {{-- Enso Circle Motifs --}}
    <div class="w-16 h-16 mb-3 text-[#db7093] opacity-80">
        <svg viewBox="0 0 100 100" fill="none" xmlns="http://www.w3.org/2000/svg" class="w-full h-full">
            <circle cx="50" cy="50" r="38" stroke="currentColor" stroke-width="4" stroke-linecap="round" stroke-dasharray="190 40"/>
        </svg>
    </div>

    {{-- Subtitle Greeting --}}
    <p class="text-xs uppercase tracking-[0.35em] text-[#db7093] font-zen font-semibold mb-1">
        <span data-builder-field="greeting_badge">{{ $couple->greeting_badge_text }}</span>
    </p>
    <p class="text-xs uppercase tracking-[0.2em] text-[#64748b] font-sans mb-4">
        <span data-builder-field="cover_title">{{ $couple->cover_title_text }}</span>
    </p>

    {{-- Couple Portrait Frame --}}
    @if($couple->couple_photo_url)
    <div class="relative w-40 h-52 sm:w-48 sm:h-60 my-4">
        <div class="w-full h-full rounded-2xl overflow-hidden border-2 border-[#db7093]/40 shadow-xl bg-[#fdf2f4]">
            <img src="{{ $couple->couple_photo_url }}"
                 alt="{{ $couple->bride_name }} &amp; {{ $couple->groom_name }}"
                 class="w-full h-full object-cover">
        </div>
        <div class="absolute -inset-2 rounded-3xl border border-[#db7093]/20 pointer-events-none"></div>
    </div>
    @endif

    {{-- Couple Names in Zen Font --}}
    <div class="py-2">
        <h1 class="font-zen text-4xl sm:text-5xl text-[#1e293b] leading-tight">
            <span data-builder-field="bride_name">{{ $couple->bride_name }}</span>
        </h1>
        <div class="flex items-center justify-center gap-4 my-2">
            <span class="h-px w-12 bg-[#db7093]/40"></span>
            <span class="font-zen text-xl text-[#db7093]">&amp;</span>
            <span class="h-px w-12 bg-[#db7093]/40"></span>
        </div>
        <h1 class="font-zen text-4xl sm:text-5xl text-[#1e293b] leading-tight">
            <span data-builder-field="groom_name">{{ $couple->groom_name }}</span>
        </h1>
    </div>

    @if($couple->wedding_date)
    <div class="mt-4 inline-flex items-center gap-2 px-5 py-1.5 rounded-full border border-[#db7093]/30 bg-white/80 text-xs sm:text-sm text-[#db7093] font-sans tracking-wider shadow-sm">
        <svg class="w-4 h-4 text-[#db7093]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
        </svg>
        <span>{{ $couple->wedding_date->translatedFormat('l, d F Y') }}</span>
    </div>
    @endif
</section>
