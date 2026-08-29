{{-- ─── CYBER NEON STORY SECTION ────────────────────────── --}}
<section id="story" class="relative text-center py-10 overflow-hidden" data-aos="fade-up" data-builder-section="story" class="@if(!empty($isBuilder) && !$couple->hasSection('story')) builder-section-hidden @endif">
    <div class="mb-8">
        <p class="text-xs uppercase tracking-[0.3em] text-[#06b6d4] font-bold mb-1">Our Journey</p>
        <h2 class="text-2xl sm:text-3xl text-white font-bold">
            {{ $couple->getSectionTitle('story', 'Cerita Kasih Kami') }}
        </h2>
        <div class="w-16 h-0.5 bg-[#06b6d4] mx-auto mt-2 shadow-[0_0_10px_#06b6d4]"></div>
    </div>

    @include('guest.components.love-story-timeline', ['couple' => $couple])
</section>
