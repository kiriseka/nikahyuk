{{-- ─── EDITORIAL VOGUE QUOTE SECTION ────────────────────────── --}}
<section id="quote" class="relative" data-aos="fade-up" data-builder-section="quote" class="@if(!empty($isBuilder) && !$couple->hasSection('quote')) builder-section-hidden @endif">
    <div class="ev-card p-6 sm:p-8 text-center relative overflow-hidden">
        <h2 class="text-xs uppercase tracking-[0.35em] text-[#e2d9cc] font-cinzel font-semibold mb-4">
            {{ $couple->getSectionTitle('quote', 'The Scripture / Sacred Verse') }}
        </h2>

        @if($couple->quote_arabic_text)
        <p class="font-arabic text-xl sm:text-2xl text-[#f4f4f5] leading-relaxed mb-4 dir-rtl" dir="rtl">
            <span data-builder-field="quote_arabic">{{ $couple->quote_arabic_text }}</span>
        </p>
        @endif

        <p class="text-xs sm:text-sm text-[#a1a1aa] italic leading-relaxed font-sans mb-3">
            "<span data-builder-field="quote_content" data-multiline="true">{{ $couple->quote_content_text }}</span>"
        </p>

        @if($couple->quote_source_text)
        <p class="text-xs font-cinzel font-semibold text-[#e2d9cc] tracking-[0.25em] uppercase">
            — <span data-builder-field="quote_source">{{ $couple->quote_source_text }}</span> —
        </p>
        @endif
    </div>
</section>
