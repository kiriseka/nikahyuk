{{-- ─── BOHO TERRACOTTA FOOTER ────────────────────────── --}}
<footer class="pt-10 pb-4 text-center text-xs text-[#7c2d12] space-y-3" data-aos="fade-up" data-builder-section="footer" class="@if(!empty($isBuilder) && !$couple->hasSection('footer')) builder-section-hidden @endif">
    <div class="w-16 h-0.5 bg-[#c2410c]/40 mx-auto"></div>
    <p class="font-boho text-lg text-[#291a15]">Terima Kasih</p>
    <p class="text-xs font-boho text-[#c2410c] uppercase tracking-widest">
        {{ $couple->bride_name }} &amp; {{ $couple->groom_name }}
    </p>
    <p class="text-[11px] text-[#785848]/70 pt-4">
        Undangan Pernikahan Digital diciptakan dengan penuh cinta oleh <span class="text-[#c2410c] font-semibold">TemanHidup</span>
    </p>
</footer>
