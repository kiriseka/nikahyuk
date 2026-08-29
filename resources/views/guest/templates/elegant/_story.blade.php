{{-- ─── ELEGANT STORY SECTION ──────────────────────────────────── --}}
<section id="story" data-builder-section="story" class="relative py-20 px-6 text-center @if(!empty($isBuilder) && !$couple->hasSection('story')) builder-section-hidden @endif" data-aos="fade-up">
    <div class="max-w-2xl mx-auto">
        <p data-builder-section="story" data-builder-part="subtitle" class="text-xs uppercase tracking-[0.3em] text-[#8b6f47] font-semibold mb-2">
            {{ $couple->getSectionSubtitle('story', 'Kisah Kasih Kami') }}
        </p>
        <h2 data-builder-section="story" data-builder-part="title" class="font-serif text-3xl sm:text-4xl text-[#2d2d2d] mb-3">
            {{ $couple->getSectionTitle('story', 'Cerita Cinta') }}
        </h2>
        <div class="w-16 h-0.5 bg-[#c9a87c] mx-auto mb-6"></div>
        <p data-builder-section="story" data-builder-part="content" data-multiline="true" class="text-xs sm:text-sm text-[#8b6f47] max-w-md mx-auto mb-10 leading-relaxed">
            {{ $couple->getSectionContent('story', 'Setiap detik perjalanan kami hingga menuju hari bahagia ini adalah anugerah terindah:') }}
        </p>

        @include('guest.components.love-story-timeline', ['couple' => $couple])
    </div>
</section>
