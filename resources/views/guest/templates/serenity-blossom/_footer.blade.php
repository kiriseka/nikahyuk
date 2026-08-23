{{-- ─── FOOTER SECTION ──────────────────────────────────────── --}}
<footer class="relative py-16 px-6 text-center text-[#223547] overflow-hidden pb-24 sm:pb-20">
    <div class="max-w-xl mx-auto relative z-10" data-aos="fade-up" data-aos-duration="1000">
        
        <p class="text-xs sm:text-sm text-[#537a99] italic mb-4 leading-relaxed font-serif">
            Merupakan suatu kehormatan dan kebahagiaan bagi kami apabila Bapak/Ibu/Saudara/i berkenan hadir untuk memberikan doa restu kepada kami.
        </p>

        <p class="text-xs uppercase tracking-widest text-[#d87a88] font-bold mb-6">
            Kami Yang Berbahagia,
        </p>

        <h2 class="font-script text-4xl sm:text-6xl text-[#223547] mb-8">
            {{ $couple->bride_nickname ?? $couple->bride_name }} &amp; {{ $couple->groom_nickname ?? $couple->groom_name }}
        </h2>

        {{-- NikahYuk Branding Badge --}}
        <div class="inline-flex items-center gap-1.5 px-4 py-1.5 rounded-full bg-white/70 backdrop-blur-xs border border-pink-100/80 text-[11px] text-[#7b9eb8] shadow-2xs">
            <span>Dibuat dengan cinta di</span>
            <a href="/" target="_blank" class="font-bold text-[#d87a88] hover:underline">NikahYuk</a>
        </div>

    </div>
</footer>
