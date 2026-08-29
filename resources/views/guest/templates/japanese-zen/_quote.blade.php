{{-- ─── JAPANESE ZEN QUOTE SECTION ────────────────────────── --}}
<section id="quote" class="relative" data-aos="fade-up" data-builder-section="quote" class="@if(!empty($isBuilder) && !$couple->hasSection('quote')) builder-section-hidden @endif">
    <div class="jz-card rounded-3xl p-6 sm:p-8 text-center relative overflow-hidden">
        <h2 class="text-xs uppercase tracking-[0.3em] text-[#db7093] font-zen font-semibold mb-4">
            {{ $couple->getSectionTitle('quote', 'Untaian Doa & Kutipan') }}
        </h2>

        @if($couple->quote_arabic_text)
        <p class="font-arabic text-xl sm:text-2xl text-[#1e293b] leading-relaxed mb-4 dir-rtl" dir="rtl">
            <span data-builder-field="quote_arabic">{{ $couple->quote_arabic_text }}</span>
        </p>
        @endif

        <p class="text-xs sm:text-sm text-[#64748b] italic leading-relaxed font-sans mb-3">
            "<span data-builder-field="quote_content" data-multiline="true">{{ $couple->quote_content_text }}</span>"
        </p>

        @if($couple->quote_source_text)
        <p class="text-xs font-zen font-semibold text-[#db7093] tracking-widest uppercase">
            — <span data-builder-field="quote_source">{{ $couple->quote_source_text }}</span> —
        </p>
        @endif
    </div>
</section>
