{{--
    Shared Video Section Partial
    Variables: $couple (Couple), $sectionTitle (optional override)
--}}
@if($couple->hasSection('video') && $couple->coupleVideos->isNotEmpty())

@php
    $sectionTitle = $couple->getSectionTitle('video', 'Video Pernikahan');
@endphp

<section class="py-14 sm:py-20" style="background-color: var(--c-bg, #faf9f7);">
    <div class="max-w-3xl mx-auto px-5 sm:px-6">

        {{-- Section Heading --}}
        <div class="text-center mb-10">
            <p class="text-xs font-semibold uppercase tracking-[0.25em] mb-2" style="color: var(--c-accent, #b89d72);">
                🎬
            </p>
            <h2 class="text-2xl sm:text-3xl font-light" style="font-family: var(--font-display, 'Cormorant Garamond', serif); color: var(--c-primary, #2c2416);">
                {{ $sectionTitle }}
            </h2>
            <div class="w-10 h-px mx-auto mt-4" style="background-color: var(--c-accent, #b89d72);"></div>
        </div>

        {{-- Video Embeds --}}
        <div class="space-y-8">
            @foreach($couple->coupleVideos as $video)
                @if($video->embed_url)
                <div class="rounded-2xl overflow-hidden shadow-md bg-black">
                    @if($video->title)
                    <div class="px-4 py-2.5 text-center" style="background-color: var(--c-secondary, #f5efe6);">
                        <p class="text-sm font-medium" style="font-family: var(--font-display, 'Cormorant Garamond', serif); color: var(--c-primary, #2c2416);">
                            {{ $video->title }}
                        </p>
                    </div>
                    @endif
                    <div class="relative w-full" style="padding-bottom: 56.25%;">
                        <iframe
                            src="{{ $video->embed_url }}"
                            class="absolute inset-0 w-full h-full"
                            frameborder="0"
                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                            allowfullscreen
                            loading="lazy"
                            title="{{ $video->title ?? 'Video Pernikahan' }}">
                        </iframe>
                    </div>
                </div>
                @endif
            @endforeach
        </div>

    </div>
</section>

@endif
