{{-- ─── JAVANESE KERATON STORY SECTION ────────────────────────── --}}
<section id="story" class="relative text-center" data-aos="fade-up">
    <div class="mb-6">
        <p class="text-xs uppercase tracking-[0.3em] text-[#e5c158] font-cinzel font-semibold mb-1">Perjalanan Kasih</p>
        <h2 class="font-royal text-2xl sm:text-3xl text-[#faf6f0]">
            {{ $couple->getSectionTitle('story', 'Cerita Cinta Kami') }}
        </h2>
        <div class="w-16 h-0.5 bg-[#e5c158]/50 mx-auto mt-2"></div>
    </div>

    <div class="jk-card rounded-3xl p-6 sm:p-8 text-center relative">
        <div class="prose prose-invert max-w-none text-xs sm:text-sm text-[#c4b59d] leading-relaxed whitespace-pre-line font-sans">
            {{ $couple->story }}
        </div>
    </div>
</section>
