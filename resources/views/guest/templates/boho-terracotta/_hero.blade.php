{{-- ─── BOHO TERRACOTTA HERO SECTION ────────────────────────── --}}
<section id="hero" class="relative pt-12 pb-8 text-center flex flex-col items-center" data-aos="fade-up">
    {{-- Bohemian Sunburst Arch --}}
    <div class="w-16 h-12 mb-3 text-[#c2410c] opacity-80">
        <svg viewBox="0 0 100 50" fill="none" xmlns="http://www.w3.org/2000/svg" class="w-full h-full">
            <path d="M10,50 A40,40 0 0,1 90,50 Z" stroke="currentColor" stroke-width="2.5" fill="none"/>
            <circle cx="50" cy="50" r="15" fill="#fed7aa"/>
        </svg>
    </div>

    {{-- Subtitle Greeting --}}
    <p class="text-xs uppercase tracking-[0.35em] text-[#c2410c] font-boho font-semibold mb-1">
        <span data-builder-field="greeting_badge">{{ $couple->greeting_badge_text }}</span>
    </p>
    <p class="text-xs uppercase tracking-[0.2em] text-[#785848] font-sans mb-4">
        <span data-builder-field="cover_title">{{ $couple->cover_title_text }}</span>
    </p>

    {{-- Couple Portrait Frame in Arch --}}
    @if($couple->couple_photo_url)
    <div class="relative w-40 h-52 sm:w-48 sm:h-60 my-4">
        <div class="w-full h-full rounded-t-full rounded-b-2xl overflow-hidden border-2 border-[#c2410c] shadow-xl bg-[#fdf0e6]">
            <img src="{{ $couple->couple_photo_url }}"
                 alt="{{ $couple->bride_name }} &amp; {{ $couple->groom_name }}"
                 class="w-full h-full object-cover">
        </div>
        <div class="absolute -inset-2 rounded-t-full rounded-b-3xl border border-[#fed7aa] pointer-events-none"></div>
    </div>
    @endif

    {{-- Couple Names in Boho Font --}}
    <div class="py-2">
        <h1 class="font-boho text-4xl sm:text-5xl text-[#291a15] leading-tight">
            <span data-builder-field="bride_name">{{ $couple->bride_name }}</span>
        </h1>
        <div class="flex items-center justify-center gap-4 my-2">
            <span class="h-px w-12 bg-[#c2410c]/40"></span>
            <span class="font-hand text-3xl text-[#c2410c]">&amp;</span>
            <span class="h-px w-12 bg-[#c2410c]/40"></span>
        </div>
        <h1 class="font-boho text-4xl sm:text-5xl text-[#291a15] leading-tight">
            <span data-builder-field="groom_name">{{ $couple->groom_name }}</span>
        </h1>
    </div>

    @if($couple->wedding_date)
    <div class="mt-4 inline-flex items-center gap-2 px-5 py-1.5 rounded-full border border-[#c2410c]/30 bg-white text-xs sm:text-sm text-[#c2410c] font-sans tracking-wider shadow-sm">
        <svg class="w-4 h-4 text-[#c2410c]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
        </svg>
        <span>{{ $couple->wedding_date->translatedFormat('l, d F Y') }}</span>
    </div>
    @endif
</section>
