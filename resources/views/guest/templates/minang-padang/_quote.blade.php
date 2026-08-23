{{-- ─── MINANG PADANG QUOTE SECTION ────────────────────────── --}}
<section id="quote" class="mp-section" data-aos="fade-up">
    <div class="mp-card rounded-2xl p-6 sm:p-8 text-center relative overflow-hidden">
        <h2 class="text-xs uppercase tracking-[0.3em] text-[#d4af37] font-cinzel font-semibold mb-4">
            {{ $couple->getSectionTitle('quote', 'Kutipan & Ayat Suci') }}
        </h2>

        @if($couple->quote_arabic_text)
        <p class="font-arabic text-xl sm:text-2xl text-[#fbf8f2] leading-relaxed mb-4 dir-rtl" dir="rtl">
            {{ $couple->quote_arabic_text }}
        </p>
        @endif

        <p class="text-xs sm:text-sm text-[#e2d1c3] italic leading-relaxed font-sans mb-3">
            "{{ $couple->quote_content_text }}"
        </p>

        @if($couple->quote_source_text)
        <p class="text-xs font-cinzel font-semibold text-[#d4af37] tracking-widest uppercase">
            — {{ $couple->quote_source_text }} —
        </p>
        @endif
    </div>
</section>
