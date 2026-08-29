{{-- ─── EMERALD BOTANICAL STORY SECTION ────────────────────────── --}}
<section id="story" class="relative text-center py-10 overflow-hidden" data-aos="fade-up" data-builder-section="story" class="@if(!empty($isBuilder) && !$couple->hasSection('story')) builder-section-hidden @endif">
    <div class="mb-8">
        <p class="text-xs uppercase tracking-[0.3em] text-[#059669] font-serif italic mb-1">Our Journey</p>
        <h2 class="text-2xl sm:text-3xl text-[#064e3b] font-serif">
            {{ $couple->getSectionTitle('story', 'Cerita Kasih Kami') }}
        </h2>
        <div class="w-16 h-0.5 bg-[#059669]/40 mx-auto mt-2"></div>
    </div>

    @include('guest.components.love-story-timeline', ['couple' => $couple])
</section>
