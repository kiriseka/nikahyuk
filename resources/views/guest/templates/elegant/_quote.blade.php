{{-- ─── ELEGANT QUOTE / AYAT SUCI ───────────────────────────── --}}
@if($couple->hasSection('quote'))
<section class="py-16 px-6 text-center" style="background-color: var(--c-secondary);">
    <div class="max-w-xl mx-auto border p-8 rounded-sm shadow-xs" style="border-color: var(--c-primary); border-opacity: 0.3; background-color: rgba(255,255,255,0.6);">
        
        <p class="font-sans text-xs tracking-[0.3em] uppercase mb-4 opacity-60" style="color: var(--c-accent);">
            {{ $couple->getSectionTitle('quote', 'Ayat & Kutipan Suci') }}
        </p>
        <div class="h-px w-12 mx-auto mb-6" style="background-color: var(--c-primary);"></div>

        @if(!empty($couple->quote_arabic_text))
        <p class="font-arabic text-xl sm:text-2xl leading-loose mb-4 opacity-90" style="color: var(--c-charcoal, #333);" dir="rtl">
            {{ $couple->quote_arabic_text }}
        </p>
        @endif

        <p class="font-invitation text-base sm:text-lg italic leading-relaxed mb-4 opacity-80" style="color: var(--c-charcoal, #333);">
            "{{ $couple->quote_content_text }}"
        </p>

        @if(!empty($couple->quote_source_text))
        <p class="font-sans text-xs tracking-widest uppercase opacity-70 font-semibold" style="color: var(--c-primary);">
            — {{ $couple->quote_source_text }} —
        </p>
        @endif

    </div>
</section>
@endif
