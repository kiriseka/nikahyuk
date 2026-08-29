{{-- ─── HERO HEADER ────────────────────────────────────────── --}}
<section id="hero" class="relative py-16 px-6 text-center overflow-hidden bg-gradient-to-b from-[#354a59] via-[#526f84] to-[#354a59] text-white">
    
    {{-- Floral Grass Divider at Bottom --}}
    <div class="absolute bottom-0 left-0 right-0 h-16 pointer-events-none z-10 opacity-75 bg-repeat-x bg-bottom"
         style="background-image: url('https://images.ctfassets.net/q40z6pfqje6o/7E9r8DQIacHcVcxCCs2Lo3/62f3197fb320a270fa750e0238505cd1/rmputblu.png'); background-size: contain;"></div>

    {{-- Megamendung Clouds Sways with 3D Parallax --}}
    <div class="absolute top-6 -left-12 sm:-left-6 w-40 sm:w-56 pointer-events-none z-0 opacity-80 animation-megamendung-left"
         data-parallax-3d="cloud" data-parallax-speed="0.2">
        <img src="{{ asset('assets/templates/sunda-blue/megamendung_cloud.png') }}" 
             alt="Megamendung" 
             class="w-full filter drop-shadow-lg">
    </div>
    <div class="absolute top-10 -right-12 sm:-right-6 w-40 sm:w-56 pointer-events-none z-0 opacity-80 animation-megamendung-right"
         data-parallax-3d="cloud" data-parallax-speed="-0.2">
        <img src="{{ asset('assets/templates/sunda-blue/megamendung_cloud.png') }}" 
             alt="Megamendung" 
             class="w-full filter drop-shadow-lg">
    </div>

    <div class="relative z-10 max-w-lg mx-auto">
        {{-- Siger Sunda Crest --}}
        <div class="flex justify-center mb-3" data-aos="zoom-in" data-aos-duration="900">
            <svg class="w-16 h-8 text-[#f5e6a3] filter drop-shadow-lg" viewBox="0 0 100 45" fill="currentColor">
                <path d="M50 0 L58 18 L68 10 L64 26 L76 20 L70 34 L85 30 L74 42 L50 36 L26 42 L15 30 L30 34 L24 20 L36 26 L32 10 L42 18 Z" opacity="0.95"/>
                <circle cx="50" cy="10" r="3" fill="#ffffff"/>
                <circle cx="35" cy="18" r="2" fill="#ffffff"/>
                <circle cx="65" cy="18" r="2" fill="#ffffff"/>
            </svg>
        </div>

        <p class="text-xs uppercase tracking-[0.35em] text-[#f5e6a3] font-serif-royal font-semibold mb-1"
           data-aos="fade-up" data-aos-delay="100">
            <span data-builder-field="greeting_badge">{{ $couple->greeting_badge_text }}</span>
        </p>
        <h2 class="text-sm uppercase tracking-[0.25em] text-white/90 font-content font-bold mb-6"
            data-aos="fade-up" data-aos-delay="200">
            <span data-builder-field="cover_title">{{ $couple->cover_title_text }}</span>
        </h2>

        {{-- Arched Couple Photo Frame with 3D Mouse Tilt & Scroll Parallax --}}
        <div class="relative mx-auto w-56 sm:w-64 mb-6 group cursor-pointer"
             data-tilt-3d
             data-parallax-3d="hero"
             data-aos="zoom-in"
             data-aos-delay="300"
             data-aos-duration="1000">
            <div class="aspect-[3/4] rounded-t-[999px] rounded-b-2xl overflow-hidden border-3 border-[#f5e6a3] shadow-2xl bg-[#354a59]/60 relative z-10 transition-transform duration-700 group-hover:scale-[1.02]">
                @if($couple->couple_photo_url)
                <img src="{{ $couple->couple_photo_url }}"
                     alt="{{ $couple->bride_name }} &amp; {{ $couple->groom_name }}"
                     class="w-full h-full object-cover animate__zoomOutIn">
                @else
                <img src="https://images.ctfassets.net/q40z6pfqje6o/7C7zA895X4sdWcuXGVArlu/4f510cd4b7c91657ba164a737239d231/framejv.png"
                     alt="{{ $couple->bride_name }} &amp; {{ $couple->groom_name }}"
                     class="w-full h-full object-cover">
                @endif
            </div>

            {{-- Decorative Outer Gold Glow Frame with Hover Expansion --}}
            <div class="absolute -inset-2.5 rounded-t-[999px] rounded-b-3xl border border-[#d4af37]/40 pointer-events-none -z-0 transition-all duration-500 group-hover:scale-105 group-hover:border-[#f5e6a3]/80 group-hover:shadow-[0_0_30px_rgba(212,175,55,0.4)]"></div>
        </div>

        {{-- Couple Names in Great Vibes Script --}}
        <h1 class="font-title text-5xl sm:text-6xl text-[#fbf7f4] leading-tight drop-shadow-md"
            data-aos="fade-up" data-aos-delay="400">
            <span data-builder-field="bride_name">{{ $couple->bride_name }}</span>
        </h1>
        <div class="flex items-center justify-center gap-3 my-1"
             data-aos="zoom-in" data-aos-delay="450">
            <span class="h-px w-10 bg-[#d4af37]/60"></span>
            <span class="font-serif-royal text-2xl text-[#f5e6a3] font-normal">&amp;</span>
            <span class="h-px w-10 bg-[#d4af37]/60"></span>
        </div>
        <h1 class="font-title text-5xl sm:text-6xl text-[#fbf7f4] leading-tight drop-shadow-md"
            data-aos="fade-up" data-aos-delay="500">
            <span data-builder-field="groom_name">{{ $couple->groom_name }}</span>
        </h1>

        @if($couple->wedding_date)
        <div class="mt-5 inline-flex items-center gap-2 px-5 py-1.5 rounded-full bg-[#22323d]/70 border border-[#d4af37]/40 text-xs font-content text-[#f5e6a3] shadow-lg backdrop-blur-sm"
             data-aos="fade-up" data-aos-delay="600">
            <svg class="w-3.5 h-3.5 text-[#f5e6a3]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
            </svg>
            <span class="font-medium tracking-wide">
                {{ $couple->wedding_date->translatedFormat('l, d F Y') }}
            </span>
        </div>
        @endif
    </div>
</section>
