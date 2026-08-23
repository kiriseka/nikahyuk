{{-- ─── OCEANIC GLAMOUR STORY SECTION ────────────────────────── --}}
<section id="story" class="relative text-center" data-aos="fade-up">
    <div class="mb-6">
        <p class="text-xs uppercase tracking-[0.3em] text-[#38bdf8] font-ocean font-bold mb-1">Perjalanan Hati</p>
        <h2 class="font-ocean text-2xl sm:text-3xl text-[#f8fafc]">
            {{ $couple->getSectionTitle('story', 'Kisah Kasih Kami') }}
        </h2>
        <div class="w-16 h-0.5 bg-[#fef08a]/60 mx-auto mt-2"></div>
    </div>

    <div class="og-card rounded-3xl p-6 sm:p-8 text-center relative">
        <div class="prose prose-invert max-w-none text-xs sm:text-sm text-[#94a3b8] leading-relaxed whitespace-pre-line font-sans">
            {{ $couple->story }}
        </div>
    </div>
</section>
