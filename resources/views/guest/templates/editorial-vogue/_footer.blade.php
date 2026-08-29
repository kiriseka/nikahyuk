{{-- ─── EDITORIAL VOGUE FOOTER ────────────────────────── --}}
<footer class="pt-10 pb-4 text-center text-xs text-[#a1a1aa] space-y-3" data-aos="fade-up" data-builder-section="footer" class="@if(!empty($isBuilder) && !$couple->hasSection('footer')) builder-section-hidden @endif">
    <div class="w-16 h-px bg-[#e2d9cc]/40 mx-auto"></div>
    <p class="font-editorial text-2xl text-[#f4f4f5] tracking-wide">Thank You</p>
    <p class="text-xs font-cinzel text-[#e2d9cc] uppercase tracking-[0.3em]">
        {{ $couple->bride_name }} &amp; {{ $couple->groom_name }}
    </p>
    <p class="text-[10px] text-[#a1a1aa]/70 pt-4 font-cinzel tracking-widest uppercase">
        Designed exclusively with love by <span class="text-[#e2d9cc] font-semibold">TemanHidup</span>
    </p>
</footer>
