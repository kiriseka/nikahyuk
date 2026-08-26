{{-- ─── HERO SECTION ────────────────────────────────────────── --}}
<section id="hero" class="relative min-h-[92vh] flex items-center justify-center text-center px-4 py-20 overflow-hidden">
    
    {{-- Ambient Light Ring in Background --}}
    <div class="absolute w-96 h-96 rounded-full bg-gradient-to-tr from-pink-200/30 via-sky-200/30 to-rose-200/30 blur-3xl -z-10 animate-pulse-slow"></div>

    <div class="relative z-10 max-w-xl mx-auto flex flex-col items-center">
        
        {{-- Section Subtitle --}}
        <div data-aos="fade-down" data-aos-duration="1000">
            <span class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-white/70 backdrop-blur-md border border-pink-100/80 text-[11px] font-semibold uppercase tracking-[0.25em] text-[#537a99] shadow-2xs mb-4">
                🌸 <span data-builder-field="greeting_badge">{{ $couple->greeting_badge_text }}</span> 🌸
            </span>
        </div>

        {{-- Couple Names Title --}}
        <h1 data-aos="zoom-in" data-aos-duration="1200" class="font-script text-5xl sm:text-7xl text-[#223547] mb-6 leading-tight">
            <span data-builder-field="bride_nickname">{{ $couple->bride_nickname ?? $couple->bride_name }}</span>
            <span class="block sm:inline text-[#d87a88] text-4xl sm:text-5xl font-light sm:mx-2">&amp;</span>
            <span data-builder-field="groom_nickname">{{ $couple->groom_nickname ?? $couple->groom_name }}</span>
        </h1>

        {{-- Couple Main Portrait Photo with Floral Oval Frame --}}
        <div data-aos="zoom-in-up" data-aos-duration="1300" class="relative my-4" data-builder-photo="couple_photo">
            <div class="w-64 h-80 sm:w-72 sm:h-96 rounded-[48px] p-2 bg-gradient-to-b from-[#d87a88]/40 via-white to-[#537a99]/40 shadow-2xl shadow-pink-900/10 relative overflow-hidden group">
                <div class="w-full h-full rounded-[40px] overflow-hidden bg-[#fdf2f5] relative">
                    @if($couple->couple_photo_url)
                        <img src="{{ $couple->couple_photo_url }}"
                             alt="{{ $couple->bride_name }} & {{ $couple->groom_name }}"
                             class="w-full h-full object-cover transition-transform duration-1000 group-hover:scale-105">
                    @else
                        <div class="w-full h-full flex flex-col items-center justify-center bg-gradient-to-tr from-[#fdf2f5] to-[#edf4f9] p-6 text-[#537a99]">
                            <svg class="w-16 h-16 text-[#d87a88] mb-2 animate-bounce-slow" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                            </svg>
                            <span class="font-serif text-2xl font-bold text-[#223547]">
                                {{ $couple->bride_nickname ?? $couple->bride_name }} &amp; {{ $couple->groom_nickname ?? $couple->groom_name }}
                            </span>
                        </div>
                    @endif
                </div>

                {{-- Corner Floating Butterfly on Portrait --}}
                <div class="absolute -top-2 -right-2 w-10 h-10 animate-flutter">
                    <svg class="w-8 h-8 text-[#d87a88]" viewBox="0 0 64 64" fill="currentColor">
                        <path d="M32 28 C28 14 12 10 6 18 C0 26 8 42 28 34 C30 33 32 30 32 28 Z" class="wing-left" fill="#d87a88"/>
                        <path d="M32 28 C36 14 52 10 58 18 C64 26 56 42 36 34 C34 33 32 30 32 28 Z" class="wing-right" fill="#537a99"/>
                    </svg>
                </div>
            </div>
        </div>

        {{-- Wedding Date --}}
        @if($couple->wedding_date)
        <div data-aos="fade-up" data-aos-duration="1200" class="mt-4">
            <p class="font-serif text-lg sm:text-xl font-semibold text-[#223547]">
                {{ $couple->wedding_date->translatedFormat('l, d F Y') }}
            </p>
            @if($couple->venue_name)
            <p class="text-xs text-[#537a99] font-medium mt-1">
                📍 <span data-builder-field="venue_name">{{ $couple->venue_name }}</span>
            </p>
            @endif
        </div>
        @endif

        {{-- Smooth Scroll Down Indicator --}}
        <div data-aos="fade-up" data-aos-delay="400" class="mt-8 animate-bounce-slow">
            <a href="#quote" class="text-xs text-[#7b9eb8] flex flex-col items-center gap-1 font-medium hover:text-[#d87a88] transition-colors">
                <span>Gulir ke Bawah</span>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"/>
                </svg>
            </a>
        </div>

    </div>
</section>
