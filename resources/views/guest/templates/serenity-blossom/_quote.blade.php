{{-- ─── QUOTE / HOLY VERSE SECTION ───────────────────────────── --}}
@if(!empty($isBuilder) || $couple->hasSection('quote'))
<section id="quote" data-builder-section="quote" class="relative py-20 px-6 overflow-hidden @if(!empty($isBuilder) && !$couple->hasSection('quote')) builder-section-hidden @endif">
    <div class="max-w-xl mx-auto text-center relative z-10" data-aos="fade-up" data-aos-duration="1200">
        
        {{-- Card with Glassmorphism --}}
        <div class="bg-white/75 backdrop-blur-xl border border-white/90 rounded-[32px] p-7 sm:p-10 shadow-xl shadow-pink-900/5 relative">
            
            {{-- Section Subtitle & Title --}}
            <p data-builder-section="quote" data-builder-part="subtitle" class="text-xs uppercase tracking-[0.3em] text-[#d87a88] font-semibold mb-1">
                {{ $couple->getSectionSubtitle('quote', 'Untaian Doa & Firman') }}
            </p>
            <h2 data-builder-section="quote" data-builder-part="title" class="font-serif text-lg sm:text-xl font-bold text-[#223547] mb-4">
                {{ $couple->getSectionTitle('quote', 'Ayat & Kutipan Suci') }}
            </h2>

            {{-- Decorative Top Icon --}}
            <div class="w-10 h-10 mx-auto mb-4 rounded-full bg-gradient-to-tr from-[#fdf2f5] to-[#edf4f9] border border-pink-100 flex items-center justify-center text-lg shadow-2xs">
                🕊️
            </div>

            {{-- Arabic / Original Scripture (if available) --}}
            @if(!empty($couple->quote_arabic_text) || !empty($isBuilder))
            <p data-builder-field="quote_arabic" class="font-arabic text-xl sm:text-2xl text-[#223547] leading-loose mb-5" dir="rtl">
                {{ $couple->quote_arabic_text }}
            </p>
            <div class="w-16 h-0.5 bg-gradient-to-r from-transparent via-[#d87a88] to-transparent mx-auto mb-5"></div>
            @endif

            {{-- Translation / Quote Content --}}
            <p data-builder-field="quote_content" class="text-xs sm:text-sm text-[#455a64] leading-relaxed italic mb-4 font-serif">
                "{{ $couple->quote_content_text }}"
            </p>

            {{-- Source / Reference --}}
            @if(!empty($couple->quote_source_text) || !empty($isBuilder))
            <p class="text-xs font-semibold text-[#537a99] uppercase tracking-widest">
                — <span data-builder-field="quote_source">{{ $couple->quote_source_text }}</span> —
            </p>
            @endif
        </div>

    </div>
</section>
@endif
