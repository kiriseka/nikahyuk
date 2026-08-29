{{-- ─── QUOTE / AYAT SUCI ─────────────────────────────────── --}}
@if($couple->hasSection('quote'))
<section id="quote" class="relative py-20 px-6 text-center overflow-hidden bg-[#526f84] text-white" data-builder-section="quote" class="@if(!empty($isBuilder) && !$couple->hasSection('quote')) builder-section-hidden @endif">
    {{-- Background Megamendung Clouds for 3D Depth --}}
    <div class="absolute top-6 -left-10 w-40 sm:w-56 pointer-events-none z-0 opacity-75 animation-megamendung-left">
        <img src="{{ asset('assets/templates/sunda-blue/megamendung_cloud.png') }}" 
             alt="Megamendung" 
             class="w-full filter drop-shadow-lg">
    </div>
    <div class="absolute top-10 -right-10 w-40 sm:w-56 pointer-events-none z-0 opacity-75 animation-megamendung-right">
        <img src="{{ asset('assets/templates/sunda-blue/megamendung_cloud.png') }}" 
             alt="Megamendung" 
             class="w-full filter drop-shadow-lg">
    </div>

    <div class="relative z-10 max-w-xl mx-auto">
        
        @if(!empty($couple->quote_arabic_text))
        {{-- Arabic Calligraphy / Sacred Scripture with AOS --}}
        <p class="font-arabic text-2xl sm:text-3xl text-[#f5e6a3] mb-4 leading-loose drop-shadow-md" dir="rtl"
           data-aos="fade-down" data-aos-duration="1000">
            <span data-builder-field="quote_arabic">{{ $couple->quote_arabic_text }}</span>
        </p>
        @endif
        
        <p class="text-xs uppercase tracking-[0.25em] text-[#f5e6a3]/90 font-medium font-content mb-6"
           data-aos="fade-up" data-aos-delay="100">
            {{ $couple->getSectionTitle('quote', 'Ayat & Kutipan Suci') }}
        </p>

        {{-- Quran Verse / Scripture Luxury Card with 3D Scroll Parallax & Mouse Tilt --}}
        <div data-parallax-3d="card"
             data-tilt-3d
             data-aos="zoom-in-up"
             data-aos-delay="200"
             class="parallax-3d-card group p-6 sm:p-8 rounded-3xl bg-gradient-to-b from-[#354a59]/90 to-[#253643]/95 border-2 border-[#d4af37]/40 backdrop-blur-md shadow-2xl relative transition-all duration-300 hover:border-[#f5e6a3]/70 hover:shadow-[0_20px_50px_rgba(26,42,53,0.6)]">
            
            {{-- Corner Ornaments --}}
            <div class="corner-flourish corner-flourish-tl text-[#f5e6a3]">
                <svg viewBox="0 0 40 40" fill="currentColor"><path d="M0 0 L40 0 L40 8 C20 8 8 20 8 40 L0 40 Z"/></svg>
            </div>
            <div class="corner-flourish corner-flourish-tr text-[#f5e6a3]">
                <svg viewBox="0 0 40 40" fill="currentColor"><path d="M0 0 L40 0 L40 8 C20 8 8 20 8 40 L0 40 Z"/></svg>
            </div>
            <div class="corner-flourish corner-flourish-bl text-[#f5e6a3]">
                <svg viewBox="0 0 40 40" fill="currentColor"><path d="M0 0 L40 0 L40 8 C20 8 8 20 8 40 L0 40 Z"/></svg>
            </div>
            <div class="corner-flourish corner-flourish-br text-[#f5e6a3]">
                <svg viewBox="0 0 40 40" fill="currentColor"><path d="M0 0 L40 0 L40 8 C20 8 8 20 8 40 L0 40 Z"/></svg>
            </div>

            {{-- Quote SVG Icon --}}
            <div class="flex justify-center mb-3 text-[#d4af37]/70 group-hover:text-[#f5e6a3] transition-colors duration-300">
                <svg class="w-8 h-8 filter drop-shadow-sm" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M14.017 21v-7.391c0-5.704 3.731-9.57 8.983-10.609l.995 2.151c-2.432.917-3.995 3.638-3.995 5.849h4v10h-9.983zm-14.017 0v-7.391c0-5.704 3.748-9.57 9-10.609l.996 2.151c-2.433.917-3.996 3.638-3.996 5.849h3.983v10h-9.983z"/>
                </svg>
            </div>

            <p class="font-content text-sm sm:text-base italic leading-relaxed text-[#fbf7f4] mb-5">
                "<span data-builder-field="quote_content" data-multiline="true">{{ $couple->quote_content_text }}</span>"
            </p>
            
            @if(!empty($couple->quote_source_text))
            <div class="inline-block px-5 py-1 rounded-full bg-[#d4af37]/20 border border-[#d4af37]/40 text-[#f5e6a3] font-serif-royal font-bold text-xs uppercase tracking-widest shadow-inner">
                — <span data-builder-field="quote_source">{{ $couple->quote_source_text }}</span> —
            </div>
            @endif
        </div>
    </div>
</section>
@endif
