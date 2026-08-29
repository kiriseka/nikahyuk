{{-- ─── EMERALD BOTANICAL FOOTER ────────────────────────── --}}
<footer class="pt-10 pb-4 text-center text-xs text-[#94a3b8] space-y-3" data-aos="fade-up" data-builder-section="footer" class="@if(!empty($isBuilder) && !$couple->hasSection('footer')) builder-section-hidden @endif">
    <div class="w-16 h-0.5 bg-[#d4af37]/40 mx-auto"></div>
    <p class="font-serif text-lg text-[#f8fafc]">Terima Kasih</p>
    <p class="text-xs font-serif text-[#d4af37] uppercase tracking-widest">
        {{ $couple->bride_name }} &amp; {{ $couple->groom_name }}
    </p>
    <p class="text-[11px] text-[#cbd5e1]/70 pt-4">
        Undangan Pernikahan Digital diciptakan dengan penuh cinta oleh <span class="text-[#d4af37] font-semibold">TemanHidup</span>
    </p>
</footer>
