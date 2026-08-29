{{-- ─── MODERN HERO SECTION ────────────────────────────────────── --}}
<section id="hero" class="relative min-h-screen flex flex-col items-center justify-center text-center overflow-hidden px-6 py-20" data-aos="fade-up">

    <div class="relative z-10 max-w-lg mx-auto">
        <div class="mb-3">
            <span class="inline-block px-4 py-1.5 rounded-full border border-[#e94560]/40 bg-[#e94560]/10 text-xs font-semibold uppercase tracking-[0.25em] text-[#e94560] shadow-sm">
                ✨ <span data-builder-field="greeting_badge">{{ $couple->greeting_badge_text }}</span> ✨
            </span>
        </div>

        <p data-builder-field="cover_title" class="text-xs uppercase tracking-[0.3em] text-gray-400 font-medium mb-4">
            {{ $couple->cover_title_text }}
        </p>

        {{-- Couple Photo Frame --}}
        <div class="relative mx-auto w-48 h-64 sm:w-56 sm:h-72 my-6" data-builder-photo="couple_photo">
            <div class="w-full h-full rounded-2xl overflow-hidden border-2 border-[#e94560] bg-[#16213e] shadow-2xl shadow-[#e94560]/20">
                @if($couple->couple_photo_url)
                    <img src="{{ $couple->couple_photo_url }}"
                         alt="{{ $couple->bride_name }} &amp; {{ $couple->groom_name }}"
                         class="w-full h-full object-cover">
                @else
                    <div class="w-full h-full flex items-center justify-center bg-[#0f3460] text-white font-serif text-4xl">
                        {{ $couple->bride_initial }} &amp; {{ $couple->groom_initial }}
                    </div>
                @endif
            </div>
            <div class="absolute -inset-2 rounded-3xl border border-white/10 pointer-events-none"></div>
        </div>

        {{-- Couple Names --}}
        <h1 class="font-serif text-4xl sm:text-6xl text-white leading-tight my-2">
            <span data-builder-field="bride_name">{{ $couple->bride_name }}</span>
        </h1>
        <div class="flex items-center justify-center gap-4 my-2">
            <div class="h-px w-12 bg-[#e94560]"></div>
            <span class="font-serif text-2xl text-[#e94560]">&amp;</span>
            <div class="h-px w-12 bg-[#e94560]"></div>
        </div>
        <h1 class="font-serif text-4xl sm:text-6xl text-white leading-tight mb-6">
            <span data-builder-field="groom_name">{{ $couple->groom_name }}</span>
        </h1>

        @if($couple->wedding_date)
        <div class="inline-block border border-white/20 rounded-2xl px-6 py-2.5 my-3 bg-white/5 backdrop-blur-md">
            <p class="font-sans text-xs tracking-widest uppercase text-gray-300">
                {{ $couple->wedding_date->translatedFormat('l, d F Y') }}
            </p>
        </div>
        @endif

        @if($couple->venue_name)
        <p class="text-xs text-gray-400 mt-2">
            📍 <span data-builder-field="venue_name">{{ $couple->venue_name }}</span>
        </p>
        @endif

        {{-- Scroll Indicator --}}
        <div class="mt-8 flex flex-col items-center gap-1 animate-bounce text-[#e94560]">
            <span class="text-[10px] uppercase tracking-widest text-gray-400">Gulir ke bawah</span>
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"/>
            </svg>
        </div>
    </div>
</section>
