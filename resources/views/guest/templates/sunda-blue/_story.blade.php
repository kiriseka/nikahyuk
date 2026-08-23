{{-- ─── CERITA CINTA / LOVE STORY ──────────────────────────── --}}
<section id="story" class="relative py-20 px-6 overflow-hidden bg-gradient-to-b from-[#526f84] via-[#466377] to-[#526f84] text-white">
    
    {{-- Background Texture with Parallax --}}
    <div class="absolute inset-0 opacity-15 pointer-events-none bg-cover bg-center mix-blend-overlay"
         data-parallax-depth="0.12"
         style="background-image: url('https://images.ctfassets.net/q40z6pfqje6o/4FaJGU3lcAufT8Ovm1fXnj/4836fa32479b5cde6d59b08ebd5e12e9/kkkk.png');"></div>

    <div class="relative z-10 max-w-xl mx-auto text-center">
        
        {{-- Section Header with AOS --}}
        <p class="text-xs uppercase tracking-[0.3em] text-[#f5e6a3] font-serif-royal font-semibold mb-2"
           data-aos="fade-up">
            Perjalanan Kami
        </p>
        <h2 class="font-title text-4xl sm:text-5xl text-[#fbf7f4] mb-8 drop-shadow-md"
            data-aos="fade-up" data-aos-delay="100">
            {{ $couple->getSectionTitle('story', 'Cerita Cinta') }}
        </h2>

        {{-- Story Card with 3D Scroll Parallax & Mouse Tilt --}}
        <div data-parallax-3d="card"
             data-tilt-3d
             data-aos="fade-up"
             data-aos-delay="200"
             class="parallax-3d-card p-6 sm:p-10 rounded-[36px] bg-[#fbf7f4] text-[#37474f] shadow-2xl border-2 border-[#d4af37]/40 relative group hover:shadow-[0_25px_50px_rgba(34,50,61,0.5)] transition-all">
            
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

            <div class="prose prose-stone max-w-none text-xs sm:text-sm font-content leading-relaxed text-[#45535e] text-center whitespace-pre-line">
                {!! nl2br(e($couple->story)) !!}
            </div>
        </div>
    </div>
</section>
