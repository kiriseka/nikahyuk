{{-- ─── JAVANESE KERATON HERO SECTION ────────────────────────── --}}
<section id="hero" class="relative pt-12 pb-8 text-center flex flex-col items-center" data-aos="fade-up">
    {{-- Decorative Wayang Gunungan Crest --}}
    <div class="w-16 h-20 mb-3 text-[#e5c158] opacity-85 gunungan-glow">
        <svg viewBox="0 0 100 120" fill="none" xmlns="http://www.w3.org/2000/svg" class="w-full h-full">
            <path d="M50 5 L85 75 C85 95 65 110 50 110 C35 110 15 95 15 75 Z" stroke="currentColor" stroke-width="2" fill="#282623" fill-opacity="0.6"/>
            <path d="M50 15 L75 75 C75 90 60 100 50 100 C40 100 25 90 25 75 Z" stroke="currentColor" stroke-width="1.5" fill="none"/>
            <circle cx="50" cy="50" r="10" stroke="currentColor" stroke-width="1.5"/>
            <circle cx="50" cy="50" r="4" fill="currentColor"/>
            <line x1="50" y1="5" x2="50" y2="110" stroke="currentColor" stroke-width="1.5"/>
        </svg>
    </div>

    {{-- Subtitle Greeting --}}
    <p class="text-xs uppercase tracking-[0.35em] text-[#e5c158] font-cinzel font-semibold mb-1">
        <span data-builder-field="greeting_badge">{{ $couple->greeting_badge_text }}</span>
    </p>
    <p class="text-xs uppercase tracking-[0.25em] text-[#c4b59d] font-cinzel mb-4">
        <span data-builder-field="cover_title">{{ $couple->cover_title_text }}</span>
    </p>

    {{-- Couple Portrait Frame --}}
    @if($couple->couple_photo_url)
    <div class="relative w-40 h-52 sm:w-48 sm:h-60 my-4">
        <div class="w-full h-full rounded-t-full rounded-b-2xl overflow-hidden border-2 border-[#e5c158] shadow-2xl bg-[#282623]">
            <img src="{{ $couple->couple_photo_url }}"
                 alt="{{ $couple->bride_name }} &amp; {{ $couple->groom_name }}"
                 class="w-full h-full object-cover">
        </div>
        <div class="absolute -inset-2 rounded-t-full rounded-b-3xl border border-[#e5c158]/30 pointer-events-none"></div>
    </div>
    @endif

    {{-- Couple Names in Royal Font --}}
    <div class="py-2">
        <h1 class="font-royal text-4xl sm:text-5xl text-[#faf6f0] leading-tight">
            <span data-builder-field="bride_name">{{ $couple->bride_name }}</span>
        </h1>
        <div class="flex items-center justify-center gap-4 my-2">
            <span class="h-px w-12 bg-[#e5c158]/50"></span>
            <span class="font-cinzel text-xl text-[#e5c158]">&amp;</span>
            <span class="h-px w-12 bg-[#e5c158]/50"></span>
        </div>
        <h1 class="font-royal text-4xl sm:text-5xl text-[#faf6f0] leading-tight">
            <span data-builder-field="groom_name">{{ $couple->groom_name }}</span>
        </h1>
    </div>

    @if($couple->wedding_date)
    <div class="mt-4 inline-flex items-center gap-2 px-5 py-1.5 rounded-full border border-[#e5c158]/40 bg-[#1e1d1b] text-xs sm:text-sm text-[#e5c158] font-cinzel tracking-wider shadow-lg">
        <svg class="w-4 h-4 text-[#e5c158]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
        </svg>
        <span>{{ $couple->wedding_date->translatedFormat('l, d F Y') }}</span>
    </div>
    @endif
</section>
