{{-- ─── BOHO TERRACOTTA STORY SECTION ────────────────────────── --}}
<section id="story" class="relative text-center" data-aos="fade-up">
    <div class="mb-6">
        <p class="text-xs uppercase tracking-[0.3em] text-[#c2410c] font-boho font-semibold mb-1">Kisah Kami</p>
        <h2 class="font-boho text-2xl sm:text-3xl text-[#291a15]">
            {{ $couple->getSectionTitle('story', 'Cerita Kasih Kami') }}
        </h2>
        <div class="w-16 h-0.5 bg-[#c2410c]/40 mx-auto mt-2"></div>
    </div>

    <div class="bt-card rounded-3xl p-6 sm:p-8 text-center relative">
        <div class="prose max-w-none text-xs sm:text-sm text-[#785848] leading-relaxed whitespace-pre-line font-sans">
            {{ $couple->story }}
        </div>
    </div>
</section>
