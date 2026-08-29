{{-- ─── CUTE CARTOON FOOTER ────────────────────────── --}}
<footer class="pt-10 pb-4 text-center text-xs text-[#64748b] space-y-3" data-aos="fade-up" data-builder-section="footer" class="@if(!empty($isBuilder) && !$couple->hasSection('footer')) builder-section-hidden @endif">
    <div class="w-16 h-1 bg-[#f472b6]/40 rounded-full mx-auto"></div>
    <p class="font-pacifico text-lg text-[#1e293b]">Terima Kasih Banyak! 💖</p>
    <p class="text-xs font-fredoka font-bold text-[#f472b6] uppercase tracking-wider">
        {{ $couple->bride_name }} &amp; {{ $couple->groom_name }}
    </p>
    <p class="text-[11px] text-[#64748b]/70 pt-4 font-fredoka">
        Undangan Pernikahan Digital dibuat dengan penuh cinta oleh <span class="text-[#f472b6] font-bold">TemanHidup</span>
    </p>
</footer>
