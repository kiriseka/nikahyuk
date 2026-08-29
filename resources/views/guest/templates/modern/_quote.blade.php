{{-- ─── MODERN QUOTE SECTION ───────────────────────────────────── --}}
<section id="quote" data-builder-section="quote" class="relative py-16 px-6 text-center @if(!empty($isBuilder) && !$couple->hasSection('quote')) builder-section-hidden @endif" data-aos="fade-up">
    <div class="max-w-2xl mx-auto bg-[#16213e]/80 backdrop-blur-md rounded-3xl p-8 border border-white/10 shadow-2xl">
        <p data-builder-section="quote" data-builder-part="subtitle" class="text-xs uppercase tracking-[0.3em] text-[#e94560] font-semibold mb-2">
            {{ $couple->getSectionSubtitle('quote', 'Untaian Doa Suci') }}
        </p>
        <h2 data-builder-section="quote" data-builder-part="title" class="font-serif text-2xl sm:text-3xl text-white mb-4">
            {{ $couple->getSectionTitle('quote', 'Ayat Suci') }}
        </h2>
        <div class="w-12 h-0.5 bg-[#e94560] mx-auto mb-6"></div>

        @if($couple->quote_arabic_text)
        <p data-builder-field="quote_arabic" class="font-arabic text-xl sm:text-2xl text-gray-200 leading-loose mb-4" dir="rtl">
            {{ $couple->quote_arabic_text }}
        </p>
        @endif

        <p data-builder-section="quote" data-builder-part="content" data-multiline="true" data-builder-field="quote_content" class="font-serif text-sm sm:text-base italic leading-relaxed text-gray-300 max-w-lg mx-auto mb-4">
            "{{ $couple->quote_content_text }}"
        </p>

        @if($couple->quote_source_text)
        <p data-builder-field="quote_source" class="text-xs uppercase tracking-widest font-semibold text-[#e94560]">
            — {{ $couple->quote_source_text }} —
        </p>
        @endif
    </div>
</section>
