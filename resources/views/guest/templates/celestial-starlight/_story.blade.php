{{-- ─── CELESTIAL STARLIGHT STORY SECTION ────────────────────────── --}}
<section id="story" class="relative text-center py-10 overflow-hidden" data-aos="fade-up" data-builder-section="story" class="@if(!empty($isBuilder) && !$couple->hasSection('story')) builder-section-hidden @endif">
    <div class="mb-8">
        <p class="text-xs uppercase tracking-[0.3em] text-[#fde047] font-celestial font-semibold mb-1">Jalinan Bintang</p>
        <h2 class="font-celestial text-2xl sm:text-3xl text-[#f1f5f9]">
            {{ $couple->getSectionTitle('story', 'Cerita Cinta Kami') }}
        </h2>
        <div class="w-16 h-0.5 bg-[#fde047]/50 mx-auto mt-2"></div>
    </div>

    @include('guest.components.love-story-timeline', ['couple' => $couple])
</section>
