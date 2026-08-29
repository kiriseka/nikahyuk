{{-- ─── BOHO TERRACOTTA STORY SECTION ────────────────────────── --}}
<section id="story" class="relative text-center py-10 overflow-hidden" data-aos="fade-up" data-builder-section="story" class="@if(!empty($isBuilder) && !$couple->hasSection('story')) builder-section-hidden @endif">
    <div class="mb-8">
        <p class="text-xs uppercase tracking-[0.3em] text-[#c2410c] font-boho font-semibold mb-1">Kisah Kami</p>
        <h2 class="font-boho text-2xl sm:text-3xl text-[#291a15]">
            {{ $couple->getSectionTitle('story', 'Cerita Kasih Kami') }}
        </h2>
        <div class="w-16 h-0.5 bg-[#c2410c]/40 mx-auto mt-2"></div>
    </div>

    @include('guest.components.love-story-timeline', ['couple' => $couple])
</section>
