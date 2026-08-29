{{-- ─── OCEANIC GLAMOUR HERO SECTION ────────────────────────── --}}
<section id="hero" class="relative pt-12 pb-8 text-center flex flex-col items-center" data-aos="fade-up">
    {{-- Seashell Pearl Crest --}}
    <div class="w-16 h-16 mb-3 text-[#38bdf8] opacity-85">
        <svg viewBox="0 0 100 100" fill="none" xmlns="http://www.w3.org/2000/svg" class="w-full h-full">
            <path d="M50 20 C30 35 20 60 30 85 C45 88 55 88 70 85 C80 60 70 35 50 20 Z" stroke="currentColor" stroke-width="2"/>
            <circle cx="50" cy="70" r="6" fill="#fef08a"/>
        </svg>
    </div>

    {{-- Subtitle Greeting --}}
    <p class="text-xs uppercase tracking-[0.35em] text-[#38bdf8] font-ocean font-bold mb-1">
        <span data-builder-field="greeting_badge">{{ $couple->greeting_badge_text }}</span>
    </p>
    <p class="text-xs uppercase tracking-[0.25em] text-[#94a3b8] font-montserrat mb-4">
        <span data-builder-field="cover_title">{{ $couple->cover_title_text }}</span>
    </p>

    {{-- Couple Portrait Frame --}}
    @if($couple->couple_photo_url)
    <div class="relative w-40 h-52 sm:w-48 sm:h-60 my-4">
        <div class="w-full h-full rounded-t-full rounded-b-2xl overflow-hidden border-2 border-[#fef08a] shadow-2xl bg-[#040d18]">
            <img src="{{ $couple->couple_photo_url }}"
                 alt="{{ $couple->bride_name }} &amp; {{ $couple->groom_name }}"
                 class="w-full h-full object-cover">
        </div>
        <div class="absolute -inset-2 rounded-t-full rounded-b-3xl border border-[#38bdf8]/30 pointer-events-none"></div>
    </div>
    @endif

    {{-- Couple Names in Oceanic & Montserrat --}}
    <div class="py-2">
        <h1 class="font-ocean text-3xl sm:text-5xl text-[#f8fafc] leading-tight">
            <span data-builder-field="bride_name">{{ $couple->bride_name }}</span>
        </h1>
        <div class="flex items-center justify-center gap-4 my-2">
            <span class="h-px w-12 bg-[#38bdf8]/50"></span>
            <span class="font-ocean text-lg text-[#fef08a]">&amp;</span>
            <span class="h-px w-12 bg-[#38bdf8]/50"></span>
        </div>
        <h1 class="font-ocean text-3xl sm:text-5xl text-[#f8fafc] leading-tight">
            <span data-builder-field="groom_name">{{ $couple->groom_name }}</span>
        </h1>
    </div>

    @if($couple->wedding_date)
    <div class="mt-4 inline-flex items-center gap-2 px-5 py-1.5 rounded-full border border-[#38bdf8]/40 bg-[#0c2340] text-xs sm:text-sm text-[#38bdf8] font-montserrat tracking-wider shadow-lg">
        <svg class="w-4 h-4 text-[#38bdf8]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
        </svg>
        <span>{{ $couple->wedding_date->translatedFormat('l, d F Y') }}</span>
    </div>
    @endif
</section>
