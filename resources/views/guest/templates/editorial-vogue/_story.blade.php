{{-- ─── EDITORIAL VOGUE STORY SECTION ────────────────────────── --}}
<section id="story" class="relative text-center py-12 overflow-hidden" data-aos="fade-up" data-builder-section="story" class="@if(!empty($isBuilder) && !$couple->hasSection('story')) builder-section-hidden @endif">
    <div class="mb-10">
        <p class="text-xs uppercase tracking-[0.4em] text-stone-500 font-semibold mb-1">Chapter of Love</p>
        <h2 class="text-3xl sm:text-4xl text-stone-900 font-serif italic">
            {{ $couple->getSectionTitle('story', 'Cerita Kasih Kami') }}
        </h2>
        <div class="w-12 h-px bg-stone-900 mx-auto mt-3"></div>
    </div>

    @include('guest.components.love-story-timeline', ['couple' => $couple])
</section>
