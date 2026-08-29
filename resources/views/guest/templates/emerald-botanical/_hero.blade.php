{{-- ─── EMERALD BOTANICAL HERO SECTION ────────────────────────── --}}
<section id="hero" class="relative pt-12 pb-8 text-center flex flex-col items-center" data-aos="fade-up">
    {{-- Laurel Wreath Crest --}}
    <div class="w-16 h-16 mb-3 text-[#d4af37] opacity-85">
        <svg viewBox="0 0 100 100" fill="none" xmlns="http://www.w3.org/2000/svg" class="w-full h-full">
            <path d="M30 80 C20 60 20 40 35 25 C38 35 32 50 40 60" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
            <path d="M70 80 C80 60 80 40 65 25 C62 35 68 50 60 60" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
            <circle cx="50" cy="50" r="3" fill="#d4af37"/>
        </svg>
    </div>

    {{-- Subtitle Greeting --}}
    <p class="text-xs uppercase tracking-[0.35em] text-[#d4af37] font-serif font-semibold mb-1">
        <span data-builder-field="greeting_badge">{{ $couple->greeting_badge_text }}</span>
    </p>
    <p class="text-xs uppercase tracking-[0.25em] text-[#cbd5e1] font-serif mb-4">
        <span data-builder-field="cover_title">{{ $couple->cover_title_text }}</span>
    </p>

    {{-- Couple Portrait Frame --}}
    @if($couple->couple_photo_url)
    <div class="relative w-40 h-52 sm:w-48 sm:h-60 my-4">
        <div class="w-full h-full rounded-t-full rounded-b-2xl overflow-hidden border-2 border-[#d4af37] shadow-2xl bg-[#011a14]">
            <img src="{{ $couple->couple_photo_url }}"
                 alt="{{ $couple->bride_name }} &amp; {{ $couple->groom_name }}"
                 class="w-full h-full object-cover">
        </div>
        <div class="absolute -inset-2 rounded-t-full rounded-b-3xl border border-[#d4af37]/30 pointer-events-none"></div>
    </div>
    @endif

    {{-- Couple Names in Script & Serif --}}
    <div class="py-2">
        <h1 class="font-script text-4xl sm:text-5xl text-[#f8fafc] leading-tight">
            <span data-builder-field="bride_name">{{ $couple->bride_name }}</span>
        </h1>
        <div class="flex items-center justify-center gap-4 my-2">
            <span class="h-px w-12 bg-[#d4af37]/50"></span>
            <span class="font-serif text-xl text-[#d4af37]">&amp;</span>
            <span class="h-px w-12 bg-[#d4af37]/50"></span>
        </div>
        <h1 class="font-script text-4xl sm:text-5xl text-[#f8fafc] leading-tight">
            <span data-builder-field="groom_name">{{ $couple->groom_name }}</span>
        </h1>
    </div>

    @if($couple->wedding_date)
    <div class="mt-4 inline-flex items-center gap-2 px-5 py-1.5 rounded-full border border-[#d4af37]/40 bg-[#064e3b] text-xs sm:text-sm text-[#d4af37] font-serif tracking-wider shadow-lg">
        <svg class="w-4 h-4 text-[#d4af37]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
        </svg>
        <span>{{ $couple->wedding_date->translatedFormat('l, d F Y') }}</span>
    </div>
    @endif
</section>
