{{-- ─── EDITORIAL VOGUE QUOTE SECTION ────────────────────────── --}}
<section id="quote" class="relative" data-aos="fade-up">
    <div class="ev-card p-6 sm:p-8 text-center relative overflow-hidden">
        <h2 class="text-xs uppercase tracking-[0.35em] text-[#e2d9cc] font-cinzel font-semibold mb-4">
            {{ $couple->getSectionTitle('quote', 'The Scripture / Sacred Verse') }}
        </h2>

        @if($couple->quote_arabic_text)
        <p class="font-arabic text-xl sm:text-2xl text-[#f4f4f5] leading-relaxed mb-4 dir-rtl" dir="rtl">
            {{ $couple->quote_arabic_text }}
        </p>
        @endif

        <p class="text-xs sm:text-sm text-[#a1a1aa] italic leading-relaxed font-sans mb-3">
            "{{ $couple->quote_content_text }}"
        </p>

        @if($couple->quote_source_text)
        <p class="text-xs font-cinzel font-semibold text-[#e2d9cc] tracking-[0.25em] uppercase">
            — {{ $couple->quote_source_text }} —
        </p>
        @endif
    </div>
</section>
