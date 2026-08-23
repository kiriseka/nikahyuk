{{-- ─── CYBER NEON QUOTE SECTION ────────────────────────── --}}
<section id="quote" class="relative" data-aos="fade-up">
    <div class="cn-card rounded-3xl p-6 sm:p-8 text-center relative overflow-hidden">
        <h2 class="text-xs uppercase tracking-[0.3em] text-[#06b6d4] font-cyber font-bold mb-4">
            {{ $couple->getSectionTitle('quote', 'Ayat & Ikatan Suci') }}
        </h2>

        @if($couple->quote_arabic_text)
        <p class="font-arabic text-xl sm:text-2xl text-[#f8fafc] leading-relaxed mb-4 dir-rtl" dir="rtl">
            {{ $couple->quote_arabic_text }}
        </p>
        @endif

        <p class="text-xs sm:text-sm text-[#94a3b8] italic leading-relaxed font-sans mb-3">
            "{{ $couple->quote_content_text }}"
        </p>

        @if($couple->quote_source_text)
        <p class="text-xs font-cyber font-bold text-[#ec4899] tracking-widest uppercase">
            — {{ $couple->quote_source_text }} —
        </p>
        @endif
    </div>
</section>
