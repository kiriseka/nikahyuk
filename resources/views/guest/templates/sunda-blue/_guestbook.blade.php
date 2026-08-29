{{-- ─── BUKU TAMU & DOA RESTU / GUESTBOOK ──────────────────── --}}
<section id="wishes" class="relative py-20 px-6 overflow-hidden bg-gradient-to-b from-[#526f84] via-[#466377] to-[#526f84] text-white" data-builder-section="guestbook" class="@if(!empty($isBuilder) && !$couple->hasSection('guestbook')) builder-section-hidden @endif">
    {{-- Background Megamendung Clouds for 3D Depth --}}
    <div class="absolute top-8 -left-10 w-44 sm:w-56 pointer-events-none z-0 opacity-75 animation-megamendung-left">
        <img src="{{ asset('assets/templates/sunda-blue/megamendung_cloud.png') }}" 
             alt="Megamendung" 
             class="w-full filter drop-shadow-lg">
    </div>
    <div class="absolute top-12 -right-10 w-44 sm:w-56 pointer-events-none z-0 opacity-75 animation-megamendung-right">
        <img src="{{ asset('assets/templates/sunda-blue/megamendung_cloud.png') }}" 
             alt="Megamendung" 
             class="w-full filter drop-shadow-lg">
    </div>

    <div class="relative z-10 max-w-xl mx-auto text-center">
        
        {{-- Section Subtitle & Title --}}
        <p class="text-xs uppercase tracking-[0.3em] text-[#f5e6a3] font-serif-royal font-semibold mb-2"
           data-aos="fade-up">
            Doa &amp; Harapan
        </p>
        <h2 class="font-title text-4xl sm:text-5xl text-[#fbf7f4] mb-8 drop-shadow-md"
           data-aos="fade-up" data-aos-delay="100">
            {{ $couple->getSectionTitle('guestbook', 'Ucapan & Doa') }}
        </h2>

        {{-- Guestbook Card Wrapper with 3D Overlapping Layers --}}
        <div class="relative">
            {{-- Floral Stem Behind Left --}}
            <img src="{{ asset('assets/templates/sunda-blue/flower_pink_stem.png') }}" 
                 alt="Flower Stem" 
                 class="absolute -top-16 -left-6 sm:-left-10 w-20 sm:w-28 pointer-events-none z-0 opacity-90 animation-stem-sway-left filter drop-shadow-md">
            
            {{-- Floral Stem Behind Right --}}
            <img src="{{ asset('assets/templates/sunda-blue/flower_pink_stem.png') }}" 
                 alt="Flower Stem" 
                 class="absolute -top-16 -right-6 sm:-right-10 w-20 sm:w-28 pointer-events-none z-0 opacity-90 animation-stem-sway-right filter drop-shadow-md">

            {{-- Guestbook Card Container with 3D Scroll Parallax & Mouse Tilt --}}
            <div data-parallax-3d="card"
                 data-tilt-3d
                 data-aos="zoom-in-up"
                 data-aos-delay="200"
                 class="parallax-3d-card p-6 sm:p-8 rounded-[36px] bg-[#fbf7f4] text-[#37474f] shadow-2xl border-2 border-[#d4af37]/40 text-left relative z-10 group hover:shadow-[0_25px_50px_rgba(34,50,61,0.5)] transition-all">
                
                {{-- Corner Flourishes --}}
                <div class="corner-flourish corner-flourish-tl text-[#d4af37]">
                    <svg viewBox="0 0 40 40" fill="currentColor"><path d="M0 0 L40 0 L40 6 C20 6 6 20 6 40 L0 40 Z"/></svg>
                </div>
                <div class="corner-flourish corner-flourish-tr text-[#d4af37]">
                    <svg viewBox="0 0 40 40" fill="currentColor"><path d="M0 0 L40 0 L40 6 C20 6 6 20 6 40 L0 40 Z"/></svg>
                </div>
                <div class="corner-flourish corner-flourish-bl text-[#d4af37]">
                    <svg viewBox="0 0 40 40" fill="currentColor"><path d="M0 0 L40 0 L40 6 C20 6 6 20 6 40 L0 40 Z"/></svg>
                </div>
                <div class="corner-flourish corner-flourish-br text-[#d4af37]">
                    <svg viewBox="0 0 40 40" fill="currentColor"><path d="M0 0 L40 0 L40 6 C20 6 6 20 6 40 L0 40 Z"/></svg>
                </div>

                @livewire('guestbook-wall', ['couple' => $couple, 'prefillName' => $guestName])
            </div>

            {{-- 3D Foreground Overlapping Botanical Bushes at Bottom Corners --}}
            <img src="{{ asset('assets/templates/sunda-blue/bush_white_rose.png') }}" 
                 alt="Botanical Bush" 
                 class="absolute -bottom-8 -left-6 sm:-left-10 w-32 sm:w-44 pointer-events-none z-20 opacity-95 animation-flora-sway-left filter drop-shadow-2xl">
            <img src="{{ asset('assets/templates/sunda-blue/bush_white_rose.png') }}" 
                 alt="Botanical Bush" 
                 class="absolute -bottom-8 -right-6 sm:-right-10 w-32 sm:w-44 pointer-events-none z-20 opacity-95 animation-flora-sway-right filter drop-shadow-2xl">
        </div>
    </div>
</section>
