{{-- ─── CUTE CARTOON STORY SECTION ────────────────────────── --}}
<section id="story" class="relative text-center py-10 overflow-hidden" data-aos="fade-up" data-builder-section="story" class="@if(!empty($isBuilder) && !$couple->hasSection('story')) builder-section-hidden @endif">
    <div class="mb-8">
        <p class="text-xs uppercase tracking-[0.3em] text-[#ec4899] font-bold mb-1">Kisah Lucu Kami</p>
        <h2 class="text-2xl sm:text-3xl text-[#831843] font-bold">
            {{ $couple->getSectionTitle('story', 'Cerita Kasih Kami') }}
        </h2>
        <div class="w-16 h-1 bg-[#ec4899]/40 rounded-full mx-auto mt-2"></div>
    </div>

    @include('guest.components.love-story-timeline', ['couple' => $couple])
</section>
