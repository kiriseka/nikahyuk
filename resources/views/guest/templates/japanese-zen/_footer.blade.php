{{-- ─── JAPANESE ZEN FOOTER ────────────────────────── --}}
<footer class="pt-10 pb-4 text-center text-xs text-[#64748b] space-y-3" data-aos="fade-up" data-builder-section="footer" class="@if(!empty($isBuilder) && !$couple->hasSection('footer')) builder-section-hidden @endif">
    <div class="w-16 h-0.5 bg-[#db7093]/40 mx-auto"></div>
    <p class="font-zen text-lg text-[#1e293b]">Arigatou Gozaimasu</p>
    <p class="text-xs font-zen text-[#db7093] uppercase tracking-widest">
        {{ $couple->bride_name }} &amp; {{ $couple->groom_name }}
    </p>
    <p class="text-[11px] text-[#64748b]/80 pt-4">
        Undangan Pernikahan Digital diciptakan dengan penuh cinta oleh <span class="text-[#db7093] font-semibold">TemanHidup</span>
    </p>
</footer>
