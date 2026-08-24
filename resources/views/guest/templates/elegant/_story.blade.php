<section id="story" class="py-20 px-4 text-center max-w-4xl mx-auto overflow-hidden">
    <p class="font-sans text-xs tracking-[0.3em] uppercase mb-2 opacity-70" style="color: var(--c-accent);">Our Story</p>
    <h2 class="text-3xl sm:text-4xl font-light mb-4" style="font-family: var(--font-invitation, 'Cormorant Garamond', serif); color: var(--c-primary);">
        {{ $couple->getSectionTitle('story', 'Cerita Kasih Kami') }}
    </h2>
    <div class="h-px w-16 mx-auto mb-10" style="background-color: var(--c-primary);"></div>

    @include('guest.components.love-story-timeline', ['couple' => $couple])
</section>
