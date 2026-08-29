{{-- ─── ELEGANT QUOTE SECTION ──────────────────────────────────── --}}
<section id="quote" data-builder-section="quote" class="relative py-16 px-6 text-center @if(!empty($isBuilder) && !$couple->hasSection('quote')) builder-section-hidden @endif" data-aos="fade-up">
    <div class="max-w-2xl mx-auto bg-white/90 backdrop-blur-md rounded-3xl p-8 border border-[#c9a87c]/30 shadow-lg">
        <p data-builder-section="quote" data-builder-part="subtitle" class="text-xs uppercase tracking-[0.3em] text-[#8b6f47] font-semibold mb-2">
            {{ $couple->getSectionSubtitle('quote', 'Untaian Doa Suci') }}
        </p>
        <h2 data-builder-section="quote" data-builder-part="title" class="font-serif text-2xl sm:text-3xl text-[#2d2d2d] mb-4">
            {{ $couple->getSectionTitle('quote', 'Ayat Suci') }}
        </h2>
        <div class="w-12 h-0.5 bg-[#c9a87c] mx-auto mb-6"></div>

        @if($couple->quote_arabic_text)
        <p data-builder-field="quote_arabic" class="font-arabic text-xl sm:text-2xl text-[#2d2d2d] leading-loose mb-4" dir="rtl">
            {{ $couple->quote_arabic_text }}
        </p>
        @endif

        <p data-builder-section="quote" data-builder-part="content" data-multiline="true" data-builder-field="quote_content" class="font-serif text-sm sm:text-base italic leading-relaxed text-[#8b6f47] max-w-lg mx-auto mb-4">
            "{{ $couple->quote_content_text }}"
        </p>

        @if($couple->quote_source_text)
        <p data-builder-field="quote_source" class="text-xs uppercase tracking-widest font-semibold text-[#c9a87c]">
            — {{ $couple->quote_source_text }} —
        </p>
        @endif
    </div>
</section>
