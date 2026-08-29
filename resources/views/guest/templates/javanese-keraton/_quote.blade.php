{{-- ─── JAVANESE KERATON QUOTE SECTION ────────────────────────── --}}
<section id="quote" class="relative" data-aos="fade-up" data-builder-section="quote" class="@if(!empty($isBuilder) && !$couple->hasSection('quote')) builder-section-hidden @endif">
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
            <span data-builder-field="quote_arabic">{{ $couple->quote_arabic_text }}</span>
        </p>
        @endif

        <p class="text-xs sm:text-sm text-[#c4b59d] italic leading-relaxed font-sans mb-3">
            "<span data-builder-field="quote_content" data-multiline="true">{{ $couple->quote_content_text }}</span>"
        </p>

        @if($couple->quote_source_text)
        <p class="text-xs font-cinzel font-semibold text-[#e5c158] tracking-widest uppercase">
            — <span data-builder-field="quote_source">{{ $couple->quote_source_text }}</span> —
        </p>
        @endif
    </div>
</section>
