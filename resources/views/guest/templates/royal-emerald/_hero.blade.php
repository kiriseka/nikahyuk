{{-- ─── ROYAL EMERALD HERO SECTION ────────────────────────── --}}
<section id="hero" data-builder-section="hero" class="re-manga-page w-full text-center relative py-8 sm:py-12 flex flex-col justify-center items-center">
    
    <div class="w-full max-w-md mx-auto re-card rounded-[2.5rem] p-6 sm:p-8 relative overflow-hidden">
        
        {{-- Decorative Corner Flourish --}}
        <div class="absolute -top-12 -right-12 w-28 h-28 bg-[#d4af37]/10 rounded-full blur-xl pointer-events-none"></div>
        <div class="absolute -bottom-12 -left-12 w-28 h-28 bg-[#d4af37]/10 rounded-full blur-xl pointer-events-none"></div>

        {{-- Greeting Badge --}}
        <div class="mb-4 inline-flex items-center gap-2 px-4 py-1 rounded-full border border-[#d4af37]/40 bg-[#021511]/70">
            <span class="w-1.5 h-1.5 rounded-full bg-[#d4af37] animate-ping"></span>
            <span class="text-xs uppercase tracking-[0.25em] text-[#d4af37] font-garamond font-semibold" data-builder-field="greeting_badge">
                {{ $couple->greeting_badge_text }}
            </span>
        </div>

        {{-- Arched Couple Frame --}}
        <div class="relative mx-auto my-4 w-44 sm:w-52 h-60 sm:h-72" data-builder-photo="couple_photo">
            @if($couple->couple_photo_url)
            <div class="w-full h-full rounded-t-full rounded-b-3xl overflow-hidden border-2 border-[#d4af37] shadow-2xl bg-[#021511]">
                <img src="{{ $couple->couple_photo_url }}"
                     alt="{{ $couple->bride_name }} &amp; {{ $couple->groom_name }}"
                     class="w-full h-full object-cover">
            </div>
            <div class="absolute -inset-2 rounded-t-full rounded-b-[2rem] border border-[#d4af37]/30 pointer-events-none"></div>
            @else
            <div class="w-full h-full rounded-t-full rounded-b-3xl border-2 border-[#d4af37] flex flex-col items-center justify-center bg-[#021511] text-[#d4af37] shadow-xl p-4">
                <span class="font-garamond text-4xl mb-2">{{ substr($couple->bride_name, 0, 1) }} &amp; {{ substr($couple->groom_name, 0, 1) }}</span>
                <span class="text-xs uppercase tracking-widest text-[#8fa39e]">The Wedding</span>
            </div>
            @endif
        </div>

        {{-- Couple Names --}}
        <div class="mt-4">
            <p class="text-xs uppercase tracking-[0.3em] text-[#8fa39e] font-garamond mb-1" data-builder-field="cover_title">
                {{ $couple->cover_title_text }}
            </p>
            <h1 class="font-garamond text-3xl sm:text-5xl text-[#f9f6f0] leading-tight font-normal" data-builder-field="bride_name">
                {{ $couple->bride_name }}
            </h1>
            <div class="flex items-center justify-center gap-3 my-1">
                <span class="h-px w-10 bg-[#d4af37]/60"></span>
                <span class="font-playfair italic text-2xl text-[#d4af37]">&amp;</span>
                <span class="h-px w-10 bg-[#d4af37]/60"></span>
            </div>
            <h1 class="font-garamond text-3xl sm:text-5xl text-[#f9f6f0] leading-tight font-normal" data-builder-field="groom_name">
                {{ $couple->groom_name }}
            </h1>
        </div>

        {{-- Wedding Date Badge --}}
        @if($couple->wedding_date)
        <div class="mt-6 inline-flex items-center gap-2 px-5 py-1.5 rounded-full border border-[#d4af37]/40 bg-[#021511]/80 text-xs text-[#d4af37] font-garamond shadow-md">
            <svg class="w-4 h-4 text-[#d4af37]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
            </svg>
            <span class="tracking-wider">{{ $couple->wedding_date->translatedFormat('l, d F Y') }}</span>
        </div>
        @endif

        {{-- Scroll Down Indicator --}}
        <div class="mt-6 flex flex-col items-center justify-center gap-1 text-[#8fa39e] opacity-80 animate-bounce">
            <span class="text-[10px] uppercase tracking-widest font-garamond">Gulir ke Bawah</span>
            <svg class="w-4 h-4 text-[#d4af37]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"/>
            </svg>
        </div>

    </div>

</section>
