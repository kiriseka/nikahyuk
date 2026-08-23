{{-- ─── EDITORIAL VOGUE STORY SECTION ────────────────────────── --}}
<section id="story" class="relative text-center" data-aos="fade-up">
    <div class="mb-6">
        <p class="text-xs uppercase tracking-[0.35em] text-[#e2d9cc] font-cinzel font-semibold mb-1">Our Journey</p>
        <h2 class="font-editorial text-3xl sm:text-4xl text-[#f4f4f5] tracking-wide">
            {{ $couple->getSectionTitle('story', 'The Love Story') }}
        </h2>
        <div class="w-16 h-px bg-[#e2d9cc]/40 mx-auto mt-2"></div>
    </div>

    <div class="ev-card p-6 sm:p-8 text-center relative">
        <div class="prose prose-invert max-w-none text-xs sm:text-sm text-[#a1a1aa] leading-relaxed whitespace-pre-line font-sans">
            {{ $couple->story }}
        </div>
    </div>
</section>
