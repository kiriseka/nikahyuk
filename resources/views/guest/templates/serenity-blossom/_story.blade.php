{{-- ─── SERENITY BLOSSOM STORY SECTION ────────────────────────── --}}
<section id="story" data-builder-section="story" class="relative text-center py-16 px-4 sm:px-6 overflow-hidden @if(!empty($isBuilder) && !$couple->hasSection('story')) builder-section-hidden @endif" data-aos="fade-up">
    <div class="mb-10 text-center" data-aos="fade-down" data-aos-duration="1000">
        <p data-builder-section="story" data-builder-part="subtitle" class="text-xs uppercase tracking-[0.3em] text-[#d87a88] font-bold mb-1.5">
            {{ $couple->getSectionSubtitle('story', 'Our Journey') }}
        </p>
        <div class="relative inline-block">
            <h2 data-builder-section="story" data-builder-part="title" class="font-script text-4xl sm:text-5xl text-[#223547]">
                {{ $couple->getSectionTitle('story', 'Cerita Kasih Kami') }}
            </h2>
            <div class="w-20 sm:w-24 h-1 bg-pink-300/80 rounded-full mx-auto mt-2"></div>
            {{-- Decorative Accents --}}
            <span class="absolute -top-1 -right-6 text-sm select-none">✨</span>
            <span class="absolute -bottom-1 -left-5 text-xs opacity-75 select-none">🌸</span>
        </div>
    </div>

    @include('guest.components.love-story-timeline', ['couple' => $couple])
</section>

