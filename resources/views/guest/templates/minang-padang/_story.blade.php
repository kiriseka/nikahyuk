{{-- ─── MINANG PADANG STORY SECTION ────────────────────────── --}}
<section id="story" class="relative text-center" data-aos="fade-up">
    <div class="mb-6">
        <p class="text-xs uppercase tracking-[0.3em] text-[#d4af37] font-cinzel font-semibold mb-1">Kisah Kasih</p>
        <h2 class="font-minang text-2xl sm:text-3xl text-[#fbf8f2]">
            {{ $couple->getSectionTitle('story', 'Cerita Cinta Kami') }}
        </h2>
        <div class="w-16 h-0.5 bg-[#d4af37]/50 mx-auto mt-2"></div>
    </div>

    <div class="mp-card rounded-3xl p-6 sm:p-8 text-center relative">
        <div class="prose prose-invert max-w-none text-xs sm:text-sm text-[#e2d1c3] leading-relaxed whitespace-pre-line font-sans">
            {{ $couple->story }}
        </div>
    </div>
</section>
