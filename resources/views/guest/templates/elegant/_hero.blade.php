{{-- ─── ELEGANT HERO SECTION ───────────────────────────────────── --}}
<section id="hero" class="relative min-h-screen flex flex-col items-center justify-center text-center overflow-hidden bg-[#fdfbf7] px-6 py-20" data-aos="fade-up">

    {{-- Decorative floral corner ornaments --}}
    <div class="absolute top-0 left-0 w-40 h-40 opacity-25 pointer-events-none" aria-hidden="true">
        <svg viewBox="0 0 200 200" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M0 0 Q50 50 0 100 Q50 50 100 0" stroke="#c9a87c" stroke-width="1.5"/>
            <circle cx="100" cy="0" r="3" fill="#c9a87c"/>
            <circle cx="0" cy="100" r="3" fill="#c9a87c"/>
        </svg>
    </div>
    <div class="absolute top-0 right-0 w-40 h-40 opacity-25 pointer-events-none rotate-90" aria-hidden="true">
        <svg viewBox="0 0 200 200" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M0 0 Q50 50 0 100 Q50 50 100 0" stroke="#c9a87c" stroke-width="1.5"/>
        </svg>
    </div>

    <div class="relative z-10 max-w-lg mx-auto">
        {{-- Opening Badge --}}
        <p class="text-xs uppercase tracking-[0.3em] font-semibold mb-2 text-[#8b6f47]">
            🌸 <span data-builder-field="greeting_badge">{{ $couple->greeting_badge_text }}</span> 🌸
        </p>

        <p data-builder-field="cover_title" class="text-xs uppercase tracking-[0.25em] text-[#8b6f47] font-medium mb-4">
            {{ $couple->cover_title_text }}
        </p>

        {{-- Couple Picture Arch Frame --}}
        <div class="relative mx-auto w-44 h-60 sm:w-52 sm:h-68 my-6" data-builder-photo="couple_photo">
            <div class="w-full h-full rounded-t-full rounded-b-xl overflow-hidden border-2 border-[#c9a87c] bg-[#fdfbf7] shadow-xl">
                @if($couple->couple_photo_url)
                    <img src="{{ $couple->couple_photo_url }}"
                         alt="{{ $couple->bride_name }} &amp; {{ $couple->groom_name }}"
                         class="w-full h-full object-cover">
                @else
                    <div class="w-full h-full flex items-center justify-center bg-[#f7f2ea] text-[#8b6f47] font-serif text-3xl">
                        {{ $couple->bride_initial }} &amp; {{ $couple->groom_initial }}
                    </div>
                @endif
            </div>
            <div class="absolute -inset-1.5 rounded-t-full rounded-b-2xl border border-[#dfb770]/60 pointer-events-none"></div>
        </div>

        {{-- Bride & Groom names --}}
        <h1 class="font-serif text-4xl sm:text-6xl text-[#2d2d2d] leading-tight my-2">
            <span data-builder-field="bride_name">{{ $couple->bride_name }}</span>
        </h1>
        <div class="flex items-center justify-center gap-4 my-2">
            <div class="h-px w-16 bg-[#c9a87c]/50"></div>
            <span class="font-serif text-2xl italic text-[#c9a87c]">&amp;</span>
            <div class="h-px w-16 bg-[#c9a87c]/50"></div>
        </div>
        <h1 class="font-serif text-4xl sm:text-6xl text-[#2d2d2d] leading-tight mb-6">
            <span data-builder-field="groom_name">{{ $couple->groom_name }}</span>
        </h1>

        {{-- Date --}}
        @if($couple->wedding_date)
        <div class="inline-block border border-[#c9a87c]/50 rounded-2xl px-6 py-2.5 my-4 bg-white/80 backdrop-blur-xs shadow-xs">
            <p class="font-sans text-[11px] tracking-[0.25em] uppercase mb-0.5 text-[#8b6f47]">
                {{ $couple->wedding_date->translatedFormat('l') }}
            </p>
            <p class="font-serif text-lg sm:text-xl font-bold text-[#c9a87c]">
                {{ $couple->wedding_date->translatedFormat('d F Y') }}
            </p>
        </div>
        @endif

        {{-- Venue --}}
        @if($couple->venue_name)
        <p class="text-xs sm:text-sm text-[#8b6f47] mt-2">
            📍 <span data-builder-field="venue_name">{{ $couple->venue_name }}</span>
        </p>
        @endif

        {{-- Scroll cue --}}
        <div class="mt-8 flex flex-col items-center gap-1 animate-bounce text-[#c9a87c]">
            <span class="text-[10px] uppercase tracking-widest text-[#8b6f47]">Gulir ke bawah</span>
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
            </svg>
        </div>
    </div>
</section>
