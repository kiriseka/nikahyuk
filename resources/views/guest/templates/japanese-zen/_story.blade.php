{{-- ─── JAPANESE ZEN STORY SECTION ────────────────────────── --}}
<section id="story" class="relative text-center" data-aos="fade-up">
    <div class="mb-6">
        <p class="text-xs uppercase tracking-[0.3em] text-[#db7093] font-zen font-semibold mb-1">Kisah Kami</p>
        <h2 class="font-zen text-2xl sm:text-3xl text-[#1e293b]">
            {{ $couple->getSectionTitle('story', 'Cerita Kasih') }}
        </h2>
        <div class="w-16 h-0.5 bg-[#db7093]/40 mx-auto mt-2"></div>
    </div>

    <div class="jz-card rounded-3xl p-6 sm:p-8 text-center relative">
        <div class="prose max-w-none text-xs sm:text-sm text-[#64748b] leading-relaxed whitespace-pre-line font-sans">
            {{ $couple->story }}
        </div>
    </div>
</section>
