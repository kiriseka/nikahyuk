{{-- ─── BOHO TERRACOTTA QUOTE SECTION ────────────────────────── --}}
<section id="quote" class="relative" data-aos="fade-up">
    <div class="bt-card rounded-3xl p-6 sm:p-8 text-center relative overflow-hidden">
        <h2 class="text-xs uppercase tracking-[0.3em] text-[#c2410c] font-boho font-semibold mb-4">
            {{ $couple->getSectionTitle('quote', 'Ayat & Ungkapan Kasih') }}
        </h2>

        @if($couple->quote_arabic_text)
        <p class="font-arabic text-xl sm:text-2xl text-[#291a15] leading-relaxed mb-4 dir-rtl" dir="rtl">
            {{ $couple->quote_arabic_text }}
        </p>
        @endif

        <p class="text-xs sm:text-sm text-[#785848] italic leading-relaxed font-sans mb-3">
            "{{ $couple->quote_content_text }}"
        </p>

        @if($couple->quote_source_text)
        <p class="text-xs font-boho font-semibold text-[#c2410c] tracking-widest uppercase">
            — {{ $couple->quote_source_text }} —
        </p>
        @endif
    </div>
</section>
