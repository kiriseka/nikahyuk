{{-- ─── CUTE CARTOON QUOTE SECTION ────────────────────────── --}}
<section id="quote" class="relative" data-aos="fade-up">
    <div class="cc-card p-6 sm:p-8 text-center relative overflow-hidden">
        <h2 class="text-xs uppercase tracking-wider text-[#f472b6] font-fredoka font-bold mb-4">
            {{ $couple->getSectionTitle('quote', 'Kutipan Penuh Cinta') }}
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
        <p class="text-xs font-fredoka font-bold text-[#f472b6] tracking-wider">
            — {{ $couple->quote_source_text }} —
        </p>
        @endif
    </div>
</section>
