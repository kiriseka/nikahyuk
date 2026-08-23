{{-- ─── JAVANESE KERATON QUOTE SECTION ────────────────────────── --}}
<section id="quote" class="relative" data-aos="fade-up">
    <div class="jk-card rounded-2xl p-6 sm:p-8 text-center relative overflow-hidden">
        {{-- Corner Ornaments --}}
        <div class="absolute top-2 left-2 w-6 h-6 border-t border-l border-[#e5c158]/50"></div>
        <div class="absolute top-2 right-2 w-6 h-6 border-t border-r border-[#e5c158]/50"></div>
        <div class="absolute bottom-2 left-2 w-6 h-6 border-b border-l border-[#e5c158]/50"></div>
        <div class="absolute bottom-2 right-2 w-6 h-6 border-b border-r border-[#e5c158]/50"></div>

        <h2 class="text-xs uppercase tracking-[0.3em] text-[#e5c158] font-cinzel font-semibold mb-4">
            {{ $couple->getSectionTitle('quote', 'Ayat & Kutipan Suci') }}
        </h2>

        @if($couple->quote_arabic_text)
        <p class="font-arabic text-xl sm:text-2xl text-[#faf6f0] leading-relaxed mb-4 dir-rtl" dir="rtl">
            {{ $couple->quote_arabic_text }}
        </p>
        @endif

        <p class="text-xs sm:text-sm text-[#c4b59d] italic leading-relaxed font-sans mb-3">
            "{{ $couple->quote_content_text }}"
        </p>

        @if($couple->quote_source_text)
        <p class="text-xs font-cinzel font-semibold text-[#e5c158] tracking-widest uppercase">
            — {{ $couple->quote_source_text }} —
        </p>
        @endif
    </div>
</section>
