{{-- ─── ROYAL EMERALD QUOTE & HOLY SCRIPTURE SECTION ────────────────────────── --}}
<section id="quote" data-builder-section="quote" class="re-manga-page w-full py-8 sm:py-12 flex flex-col justify-center items-center text-center @if(!empty($isBuilder) && !$couple->hasSection('quote')) builder-section-hidden @endif">

    <div class="w-full max-w-md mx-auto re-card rounded-[2.5rem] p-6 sm:p-8 relative">

        {{-- Top Gold Arch Motif --}}
        <div class="flex items-center justify-center gap-3 mb-6">
            <span class="h-px w-12 bg-gradient-to-r from-transparent to-[#d4af37]/60"></span>
            <span class="text-[#d4af37] text-lg">✦</span>
            <span class="h-px w-12 bg-gradient-to-l from-transparent to-[#d4af37]/60"></span>
        </div>

        {{-- Section Title --}}
        <h2 class="font-garamond text-2xl sm:text-3xl text-[#f9f6f0] mb-2 font-normal"
            data-builder-section="quote" data-builder-part="title">
            {{ $couple->getSectionTitle('quote', 'Kutipan Suci') }}
        </h2>
        <p class="text-xs uppercase tracking-[0.2em] text-[#d4af37] font-garamond mb-6"
           data-builder-section="quote" data-builder-part="subtitle">
            {{ $couple->getSectionSubtitle('quote', 'The Holy Scripture') }}
        </p>

        {{-- Arabic Text --}}
        @if(!empty($isBuilder) || $couple->quote_arabic_text)
        <div class="p-4 rounded-2xl bg-[#021511]/80 border border-[#d4af37]/20 mb-6">
            <p class="font-arabic text-xl sm:text-2xl text-[#fef08a] leading-loose text-center"
               data-builder-field="quote_arabic">
                {{ $couple->quote_arabic_text ?: 'وَمِنْ آيَاتِهِ أَنْ خَلَقَ لَكُم مِّنْ أَنفُسِكُمْ أَزْوَاجًا' }}
            </p>
        </div>
        @endif

        {{-- Content Translation --}}
        <div class="text-sm sm:text-base text-[#f9f6f0]/90 font-garamond italic leading-relaxed px-2 mb-6"
             data-builder-field="quote_content" data-multiline="true">
            &ldquo;{{ $couple->quote_content_text }}&rdquo;
        </div>

        {{-- Source Badge --}}
        @if(!empty($isBuilder) || $couple->quote_source_text)
        <div class="inline-flex items-center gap-2 px-4 py-1 rounded-full border border-[#d4af37]/40 bg-[#021511]/90 text-xs text-[#d4af37] font-garamond">
            <span data-builder-field="quote_source">{{ $couple->quote_source_text ?: 'QS. Ar-Rum: 21' }}</span>
        </div>
        @endif

        {{-- Bottom Gold Divider --}}
        <div class="flex items-center justify-center gap-3 mt-6">
            <span class="h-px w-12 bg-gradient-to-r from-transparent to-[#d4af37]/60"></span>
            <span class="text-[#d4af37] text-lg">✦</span>
            <span class="h-px w-12 bg-gradient-to-l from-transparent to-[#d4af37]/60"></span>
        </div>

    </div>

</section>
