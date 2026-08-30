{{-- ─── ROYAL EMERALD FOOTER SECTION ────────────────────────── --}}
<footer id="footer" data-builder-section="footer" class="re-manga-page w-full py-8 sm:py-12 flex flex-col justify-center items-center text-center @if(!empty($isBuilder) && !$couple->hasSection('footer')) builder-section-hidden @endif">

    <div class="w-full max-w-md mx-auto re-card rounded-[2.5rem] p-6 sm:p-8 relative">

        {{-- Closing Flower Motif --}}
        <div class="flex items-center justify-center gap-3 mb-6">
            <span class="h-px w-12 bg-gradient-to-r from-transparent to-[#d4af37]/60"></span>
            <span class="text-[#d4af37] text-lg">✦</span>
            <span class="h-px w-12 bg-gradient-to-l from-transparent to-[#d4af37]/60"></span>
        </div>

        {{-- Closing Thanks --}}
        <p class="text-xs uppercase tracking-[0.25em] text-[#d4af37] font-garamond mb-2">
            Ungkapan Terima Kasih
        </p>
        <p class="text-sm sm:text-base text-[#f9f6f0]/90 font-garamond leading-relaxed italic px-2 mb-6">
            Merupakan suatu kehormatan dan kebahagiaan bagi kami apabila Bapak/Ibu/Saudara/i berkenan hadir untuk memberikan doa restu kepada kami.
        </p>

        <p class="text-xs text-[#8fa39e] font-garamond mb-6">
            Kami yang berbahagia,
        </p>

        {{-- Signature Names --}}
        <h3 class="font-garamond text-3xl sm:text-4xl text-[#fef08a] font-normal leading-snug">
            {{ $couple->bride_name }} &amp; {{ $couple->groom_name }}
        </h3>

        {{-- TemanHidup Watermark & Copyright --}}
        <div class="mt-8 pt-6 border-t border-[#d4af37]/20 text-[11px] text-[#8fa39e] font-garamond space-y-2">
            @if(!$couple->canRemoveWatermark())
            <div>
                <a href="{{ route('home') }}" target="_blank" rel="noopener"
                   class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-[#021511]/90 border border-[#d4af37]/30 text-[#d4af37] hover:border-[#d4af37] transition-colors">
                    <span class="text-[10px]">Made with ❤️ by</span>
                    <span class="font-bold font-sans tracking-wide">TemanHidup</span>
                </a>
            </div>
            @endif
            <p>&copy; {{ date('Y') }} {{ $couple->bride_name }} &amp; {{ $couple->groom_name }}. All rights reserved.</p>
        </div>

    </div>

</footer>
