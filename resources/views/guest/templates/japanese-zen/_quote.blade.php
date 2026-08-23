{{-- ─── JAPANESE ZEN QUOTE SECTION ────────────────────────── --}}
<section id="quote" class="relative" data-aos="fade-up">
    <div class="jz-card rounded-3xl p-6 sm:p-8 text-center relative overflow-hidden">
        <h2 class="text-xs uppercase tracking-[0.3em] text-[#db7093] font-zen font-semibold mb-4">
            {{ $couple->getSectionTitle('quote', 'Untaian Doa & Kutipan') }}
        </h2>

        @if($couple->quote_arabic_text)
        <p class="font-arabic text-xl sm:text-2xl text-[#1e293b] leading-relaxed mb-4 dir-rtl" dir="rtl">
            {{ $couple->quote_arabic_text }}
        </p>
        @endif

        <p class="text-xs sm:text-sm text-[#64748b] italic leading-relaxed font-sans mb-3">
            "{{ $couple->quote_content_text }}"
        </p>

        @if($couple->quote_source_text)
        <p class="text-xs font-zen font-semibold text-[#db7093] tracking-widest uppercase">
            — {{ $couple->quote_source_text }} —
        </p>
        @endif
    </div>
</section>
