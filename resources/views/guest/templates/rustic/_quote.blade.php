{{-- ─── RUSTIC QUOTE SECTION ───────────────────────────────────── --}}
<section id="quote" data-builder-section="quote" class="relative py-16 px-6 text-center @if(!empty($isBuilder) && !$couple->hasSection('quote')) builder-section-hidden @endif" data-aos="fade-up">
    <div class="max-w-2xl mx-auto bg-[#fdfbf7] rounded-3xl p-8 border-2 border-dashed border-[#7c6043]/30 shadow-md">
        <p data-builder-section="quote" data-builder-part="subtitle" class="text-xs uppercase tracking-[0.3em] text-[#7c6043] font-semibold mb-2">
            {{ $couple->getSectionSubtitle('quote', 'Untaian Doa Suci') }}
        </p>
        <h2 data-builder-section="quote" data-builder-part="title" class="font-serif text-2xl sm:text-3xl text-[#5c4a35] italic mb-4">
            {{ $couple->getSectionTitle('quote', 'Ayat Suci') }}
        </h2>
        <div class="w-12 h-0.5 bg-[#7c6043]/50 mx-auto mb-6"></div>

        @if($couple->quote_arabic_text)
        <p data-builder-field="quote_arabic" class="font-arabic text-xl sm:text-2xl text-[#5c4a35] leading-loose mb-4" dir="rtl">
            {{ $couple->quote_arabic_text }}
        </p>
        @endif

        <p data-builder-section="quote" data-builder-part="content" data-multiline="true" data-builder-field="quote_content" class="font-serif text-sm sm:text-base italic leading-relaxed text-[#5c4a35] max-w-lg mx-auto mb-4">
            "{{ $couple->quote_content_text }}"
        </p>

        @if($couple->quote_source_text)
        <p data-builder-field="quote_source" class="text-xs uppercase tracking-widest font-semibold text-[#7c6043]">
            — {{ $couple->quote_source_text }} —
        </p>
        @endif
    </div>
</section>
