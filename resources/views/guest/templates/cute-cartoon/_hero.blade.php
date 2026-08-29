{{-- ─── CUTE CARTOON HERO SECTION ────────────────────────── --}}
<section id="hero" class="relative pt-12 pb-8 text-center flex flex-col items-center" data-aos="fade-up">
    {{-- Cute Heart Crown Crest --}}
    <div class="text-3xl mb-2 animate-bounce" style="animation-duration: 2s;">
        👑💖
    </div>

    {{-- Subtitle Greeting --}}
    <p class="text-xs uppercase tracking-widest text-[#f472b6] font-fredoka font-bold mb-1">
        <span data-builder-field="greeting_badge">{{ $couple->greeting_badge_text }}</span>
    </p>
    <p class="text-xs uppercase tracking-wider text-[#64748b] font-fredoka mb-4">
        <span data-builder-field="cover_title">{{ $couple->cover_title_text }}</span>
    </p>

    {{-- Couple Portrait Frame with Washi Tape --}}
    @if($couple->couple_photo_url)
    <div class="relative w-40 h-52 sm:w-48 sm:h-60 my-4">
        <div class="absolute -top-3 left-1/2 -translate-x-1/2 w-20 h-6 bg-[#fef08a] rotate-[-3deg] rounded shadow z-10 border border-[#fde047]"></div>
        <div class="w-full h-full rounded-3xl overflow-hidden border-3 border-[#f472b6] shadow-xl bg-[#fdf4ff]">
            <img src="{{ $couple->couple_photo_url }}"
                 alt="{{ $couple->bride_name }} &amp; {{ $couple->groom_name }}"
                 class="w-full h-full object-cover">
        </div>
        <div class="absolute -inset-2 rounded-[32px] border border-[#7dd3fc] pointer-events-none"></div>
    </div>
    @endif

    {{-- Couple Names in Pacifico --}}
    <div class="py-2">
        <h1 class="font-pacifico text-4xl sm:text-5xl text-[#1e293b] leading-tight">
            <span data-builder-field="bride_name">{{ $couple->bride_name }}</span>
        </h1>
        <div class="flex items-center justify-center gap-4 my-2">
            <span class="h-px w-12 bg-[#f472b6]/40"></span>
            <span class="font-pacifico text-2xl text-[#f472b6]">&amp;</span>
            <span class="h-px w-12 bg-[#f472b6]/40"></span>
        </div>
        <h1 class="font-pacifico text-4xl sm:text-5xl text-[#1e293b] leading-tight">
            <span data-builder-field="groom_name">{{ $couple->groom_name }}</span>
        </h1>
    </div>

    @if($couple->wedding_date)
    <div class="mt-4 inline-flex items-center gap-2 px-5 py-1.5 rounded-full border border-[#f472b6]/30 bg-white text-xs sm:text-sm text-[#f472b6] font-fredoka font-semibold shadow-sm">
        <svg class="w-4 h-4 text-[#f472b6]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
        </svg>
        <span>{{ $couple->wedding_date->translatedFormat('l, d F Y') }}</span>
    </div>
    @endif
</section>
