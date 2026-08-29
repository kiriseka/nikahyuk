{{-- ─── RUSTIC HERO SECTION ────────────────────────────────────── --}}
<section id="hero" class="relative min-h-screen flex flex-col items-center justify-center text-center overflow-hidden px-6 py-20" data-aos="fade-up">

    <div class="relative z-10 max-w-lg mx-auto">
        <div class="mb-3">
            <span class="inline-block px-4 py-1 rounded-full border border-[#7c6043]/40 bg-[#f0e9dc] text-xs font-semibold uppercase tracking-[0.25em] text-[#7c6043] shadow-xs">
                ~ <span data-builder-field="greeting_badge">{{ $couple->greeting_badge_text }}</span> ~
            </span>
        </div>

        <p data-builder-field="cover_title" class="text-xs uppercase tracking-[0.3em] text-[#5c4a35] font-medium mb-4 opacity-80">
            {{ $couple->cover_title_text }}
        </p>

        {{-- Couple Photo Frame --}}
        <div class="relative mx-auto w-48 h-64 sm:w-56 sm:h-72 my-6 p-2 rounded-xl border-2 border-dashed border-[#7c6043] bg-[#fdfbf7] shadow-md rotate-[-1deg]" data-builder-photo="couple_photo">
            <div class="w-full h-full rounded-t-full rounded-b-md overflow-hidden border border-[#7c6043] bg-[#f0e9dc]">
                @if($couple->couple_photo_url)
                    <img src="{{ $couple->couple_photo_url }}"
                         alt="{{ $couple->bride_name }} &amp; {{ $couple->groom_name }}"
                         class="w-full h-full object-cover">
                @else
                    <div class="w-full h-full flex items-center justify-center bg-[#f0e9dc] text-[#7c6043] font-serif text-4xl italic">
                        {{ $couple->bride_initial }} &amp; {{ $couple->groom_initial }}
                    </div>
                @endif
            </div>
        </div>

        {{-- Couple Names --}}
        <h1 class="font-serif text-4xl sm:text-6xl text-[#7c6043] leading-tight my-2">
            <span data-builder-field="bride_name">{{ $couple->bride_name }}</span>
        </h1>
        <div class="flex items-center justify-center gap-4 my-2">
            <div class="h-px w-12 bg-[#7c6043]/40"></div>
            <span class="font-serif text-2xl italic text-[#5c4a35]">dan</span>
            <div class="h-px w-12 bg-[#7c6043]/40"></div>
        </div>
        <h1 class="font-serif text-4xl sm:text-6xl text-[#7c6043] leading-tight mb-6">
            <span data-builder-field="groom_name">{{ $couple->groom_name }}</span>
        </h1>

        @if($couple->wedding_date)
        <div class="inline-block border border-[#7c6043]/40 rounded-2xl px-6 py-2.5 my-3 bg-[#fdfbf7] shadow-xs">
            <p class="font-serif text-sm italic text-[#5c4a35]">
                {{ $couple->wedding_date->translatedFormat('l, d F Y') }}
            </p>
        </div>
        @endif

        @if($couple->venue_name)
        <p class="text-xs text-[#5c4a35] opacity-80 mt-2">
            📍 <span data-builder-field="venue_name">{{ $couple->venue_name }}</span>
        </p>
        @endif

        {{-- Scroll Indicator --}}
        <div class="mt-8 flex flex-col items-center gap-1 animate-bounce text-[#7c6043]">
            <span class="text-[10px] uppercase tracking-widest text-[#5c4a35]">Gulir ke bawah</span>
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"/>
            </svg>
        </div>
    </div>
</section>
