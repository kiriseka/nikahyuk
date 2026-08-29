{{-- ─── celestial-starlight VIDEO SECTION ──────────────────────────────────── --}}
@if(!empty($isBuilder) || ($couple->hasSection('video') && $couple->coupleVideos->isNotEmpty()))
<section id="video" data-builder-section="video" class="relative py-20 px-6 text-center @if(!empty($isBuilder) && !$couple->hasSection('video')) builder-section-hidden @endif" data-aos="fade-up">
    <div class="max-w-3xl mx-auto">
        <div class="mb-10">
            <p data-builder-section="video" data-builder-part="subtitle" class="text-xs uppercase tracking-[0.3em] text-[#fde047] font-semibold mb-1">
                {{ $couple->getSectionSubtitle('video', 'Momen Indah') }}
            </p>
            <h2 data-builder-section="video" data-builder-part="title" class="font-serif text-3xl sm:text-4xl text-[#f8fafc] mb-3">
                {{ $couple->getSectionTitle('video', 'Our Video Story') }}
            </h2>
            <div class="w-16 h-0.5 bg-[#fde047] mx-auto mt-2"></div>
            <p data-builder-section="video" data-builder-part="content" data-multiline="true" class="text-xs sm:text-sm text-[#94a3b8] max-w-md mx-auto mt-4 leading-relaxed">
                {{ $couple->getSectionContent('video', 'Kilas balik momen bahagia dan kisah perjalanan cinta kami dalam cuplikan video berikut:') }}
            </p>
        </div>

        <div class="space-y-8 max-w-xl mx-auto">
            @foreach($couple->coupleVideos as $video)
                @if($video->embed_url)
                <div class="rounded-3xl p-4 sm:p-6 border border-[#fde047]/30 shadow-xl overflow-hidden bg-[#0e1224]/90 backdrop-blur-md">
                    @if($video->title)
                    <div class="mb-3 text-center">
                        <span class="inline-block px-3 py-1 rounded-full bg-[rgba(253, 224, 71, 0.15)] border border-[#fde047]/30 text-xs font-serif text-[#fde047] font-semibold tracking-wide">
                            🎬 {{ $video->title }}
                        </span>
                    </div>
                    @endif
                    <div class="relative w-full rounded-2xl overflow-hidden shadow-inner bg-black" style="padding-bottom: 56.25%;">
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