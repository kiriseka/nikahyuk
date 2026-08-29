{{-- ─── MINANG PADANG FOOTER ────────────────────────── --}}
<footer class="pt-16 pb-28 text-center text-xs text-[#e2d1c3] space-y-3" data-aos="fade-up" data-builder-section="footer" class="@if(!empty($isBuilder) && !$couple->hasSection('footer')) builder-section-hidden @endif">
    <div class="w-16 h-0.5 bg-[#d4af37]/40 mx-auto"></div>
    <p class="font-minang text-lg text-[#fbf8f2]">Tarimo Kasih</p>
    <p class="text-xs font-cinzel text-[#d4af37] uppercase tracking-widest">
        {{ $couple->bride_name }} &amp; {{ $couple->groom_name }}
    </p>
    <p class="text-[11px] text-[#e2d1c3]/70 pt-4">
        Undangan Pernikahan Digital diciptakan dengan penuh cinta oleh <span class="text-[#d4af37] font-semibold">TemanHidup</span>
    </p>
</footer>
