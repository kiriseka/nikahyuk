{{-- ─── JAVANESE KERATON FOOTER ────────────────────────── --}}
<footer class="pt-10 pb-4 text-center text-xs text-[#c4b59d] space-y-3" data-aos="fade-up" data-builder-section="footer" class="@if(!empty($isBuilder) && !$couple->hasSection('footer')) builder-section-hidden @endif">
    <div class="w-16 h-0.5 bg-[#e5c158]/40 mx-auto"></div>
    <p class="font-royal text-lg text-[#faf6f0]">Matur Nuwun</p>
    <p class="text-xs font-cinzel text-[#e5c158] uppercase tracking-widest">
        {{ $couple->bride_name }} &amp; {{ $couple->groom_name }}
    </p>
    <p class="text-[11px] text-[#c4b59d]/70 pt-4">
        Undangan Pernikahan Digital diciptakan dengan penuh cinta oleh <span class="text-[#e5c158] font-semibold">TemanHidup</span>
    </p>
</footer>
