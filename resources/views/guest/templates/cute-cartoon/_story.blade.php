{{-- ─── CUTE CARTOON STORY SECTION ────────────────────────── --}}
<section id="story" class="relative text-center" data-aos="fade-up">
    <div class="mb-6">
        <p class="text-xs uppercase tracking-wider text-[#f472b6] font-fredoka font-bold mb-1">Cerita Lucu Kita</p>
        <h2 class="font-pacifico text-2xl sm:text-3xl text-[#1e293b]">
            {{ $couple->getSectionTitle('story', 'Cerita Kasih Kami') }}
        </h2>
        <div class="w-16 h-1 bg-[#f472b6]/40 rounded-full mx-auto mt-2"></div>
    </div>

    <div class="cc-card p-6 sm:p-8 text-center relative">
        <div class="prose max-w-none text-xs sm:text-sm text-[#64748b] leading-relaxed whitespace-pre-line font-fredoka">
            {{ $couple->story }}
        </div>
    </div>
</section>
