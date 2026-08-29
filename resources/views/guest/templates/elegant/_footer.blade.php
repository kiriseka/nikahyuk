{{-- ─── ELEGANT FOOTER SECTION ─────────────────────────────────── --}}
<footer id="footer" data-builder-section="footer" class="py-16 px-6 text-center bg-[#fdfbf7] border-t border-[#c9a87c]/30 text-[#8b6f47] space-y-4 @if(!empty($isBuilder) && !$couple->hasSection('footer')) builder-section-hidden @endif" data-aos="fade-up">
    <div class="w-16 h-0.5 bg-[#c9a87c] mx-auto"></div>
    <p data-builder-section="footer" data-builder-part="title" class="font-serif text-2xl text-[#2d2d2d] italic">
        {{ $couple->getSectionTitle('footer', 'Terima Kasih') }}
    </p>
    <p class="text-sm font-serif text-[#c9a87c] uppercase tracking-widest font-semibold">
        {{ $couple->bride_name }} &amp; {{ $couple->groom_name }}
    </p>
    <p data-builder-section="footer" data-builder-part="content" data-multiline="true" class="text-xs text-[#8b6f47] max-w-sm mx-auto pt-1 leading-relaxed">
        {{ $couple->getSectionContent('footer', 'Merupakan suatu kehormatan dan kebahagiaan bagi kami apabila Bapak/Ibu/Saudara/i berkenan hadir dan memberikan doa restu.') }}
    </p>
    <div class="pt-6">
        <p class="text-xs text-[#8b6f47]/70 font-sans">
            Undangan Pernikahan Digital diciptakan dengan penuh cinta oleh <span class="text-[#c9a87c] font-semibold">TemanHidup</span>
        </p>
    </div>
</footer>
