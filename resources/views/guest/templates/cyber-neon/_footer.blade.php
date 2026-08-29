{{-- ─── CYBER NEON FOOTER ────────────────────────── --}}
<footer class="pt-10 pb-4 text-center text-xs text-[#94a3b8] space-y-3" data-aos="fade-up" data-builder-section="footer" class="@if(!empty($isBuilder) && !$couple->hasSection('footer')) builder-section-hidden @endif">
    <div class="w-16 h-0.5 bg-[#06b6d4]/40 mx-auto"></div>
    <p class="font-syne text-lg text-[#f8fafc] font-bold">Terima Kasih</p>
    <p class="text-xs font-cyber text-[#06b6d4] uppercase tracking-widest">
        {{ $couple->bride_name }} &amp; {{ $couple->groom_name }}
    </p>
    <p class="text-[11px] text-[#94a3b8]/70 pt-4 font-sans">
        Undangan Pernikahan Digital diciptakan dengan penuh cinta oleh <span class="text-[#06b6d4] font-semibold">TemanHidup</span>
    </p>
</footer>
