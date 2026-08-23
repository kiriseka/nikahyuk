{{-- ─── QUOTE / HOLY VERSE SECTION ───────────────────────────── --}}
@if($couple->hasSection('quote'))
<section id="quote" class="relative py-20 px-6 overflow-hidden">
    <div class="max-w-xl mx-auto text-center relative z-10" data-aos="fade-up" data-aos-duration="1200">
        
        {{-- Card with Glassmorphism --}}
        <div class="bg-white/75 backdrop-blur-xl border border-white/90 rounded-[32px] p-7 sm:p-10 shadow-xl shadow-pink-900/5 relative">
            
            {{-- Decorative Top Icon --}}
            <div class="w-12 h-12 mx-auto mb-4 rounded-full bg-gradient-to-tr from-[#fdf2f5] to-[#edf4f9] border border-pink-100 flex items-center justify-center text-xl shadow-2xs">
                🕊️
            </div>

            {{-- Arabic / Original Scripture (if available) --}}
            @if(!empty($couple->quote_arabic_text))
            <p class="font-arabic text-xl sm:text-2xl text-[#223547] leading-loose mb-5" dir="rtl">
                {{ $couple->quote_arabic_text }}
            </p>
            <div class="w-16 h-0.5 bg-gradient-to-r from-transparent via-[#d87a88] to-transparent mx-auto mb-5"></div>
            @endif

            {{-- Translation / Quote Content --}}
            <p class="text-xs sm:text-sm text-[#455a64] leading-relaxed italic mb-4 font-serif">
                "{{ $couple->quote_content_text }}"
            </p>

            {{-- Source / Reference --}}
            @if(!empty($couple->quote_source_text))
            <p class="text-xs font-semibold text-[#537a99] uppercase tracking-widest">
                — {{ $couple->quote_source_text }} —
            </p>
            @endif
        </div>

    </div>
</section>
@endif
