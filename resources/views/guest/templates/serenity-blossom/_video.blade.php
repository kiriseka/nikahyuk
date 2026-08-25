{{-- ─── SERENITY BLOSSOM VIDEO SECTION ───────────────────────── --}}
@if(!empty($isBuilder) || ($couple->hasSection('video') && $couple->coupleVideos->isNotEmpty()))

<section id="video" data-builder-section="video" class="relative py-20 px-6 overflow-hidden @if(!empty($isBuilder) && !$couple->hasSection('video')) builder-section-hidden @endif">
    <div class="max-w-3xl mx-auto text-center relative z-10">

        {{-- Section Subtitle & Title --}}
        <div data-aos="fade-down" data-aos-duration="1000">
            <p data-builder-section="video" data-builder-part="subtitle" class="text-xs uppercase tracking-[0.3em] text-[#d87a88] font-semibold mb-2">
                {{ $couple->getSectionSubtitle('video', 'Momen Indah') }}
            </p>
            <div class="relative inline-block mb-8">
                <h2 data-builder-section="video" data-builder-part="title" class="font-script text-4xl sm:text-5xl text-[#223547]">
                    {{ $couple->getSectionTitle('video', 'Our Movie') }}
                </h2>
                <div class="w-20 sm:w-24 h-1 bg-pink-300/80 rounded-full mx-auto mt-2"></div>
                <span class="absolute -top-1 -right-6 text-sm select-none">✨</span>
                <span class="absolute -bottom-1 -left-5 text-xs opacity-75 select-none">🌸</span>
            </div>
            <p data-builder-section="video" data-builder-part="content" class="text-xs sm:text-sm text-[#537a99] max-w-md mx-auto mb-10 leading-relaxed">
                {{ $couple->getSectionContent('video', 'Kilas balik momen bahagia dan kisah perjalanan cinta kami dalam cuplikan video berikut:') }}
            </p>
        </div>

        {{-- Video List / Cards --}}
        <div class="space-y-8">
            @foreach($couple->coupleVideos as $index => $video)
                @if($video->embed_url)
                <div data-aos="zoom-in" data-aos-delay="{{ $index * 150 }}"
                     class="bg-white/85 backdrop-blur-xl border border-pink-100 rounded-[32px] sm:rounded-[36px] p-4 sm:p-6 shadow-xl shadow-pink-900/5 transition-all duration-300 hover:shadow-2xl hover:border-pink-200">
                    
                    @if($video->title)
                    <div class="mb-4 text-center">
                        <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-[#fdf2f5] border border-pink-200/80 text-xs font-semibold text-[#223547]">
                            <span>🎬</span>
                            <span class="font-serif">{{ $video->title }}</span>
                        </div>
                    </div>
                    @endif

                    {{-- 16:9 Video Frame with curved corners & border --}}
                    <div class="relative w-full rounded-2xl sm:rounded-3xl overflow-hidden border border-pink-200/70 shadow-inner bg-[#223547]" style="padding-bottom: 56.25%;">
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

                    @if($video->platform)
                    <div class="mt-3 flex items-center justify-center gap-1.5 text-[11px] text-[#537a99] font-medium">
                        <span class="w-1.5 h-1.5 rounded-full bg-[#d87a88]"></span>
                        <span class="capitalize">{{ $video->platform }}</span>
                    </div>
                    @endif

                </div>
                @endif
            @endforeach
        </div>

    </div>
</section>

@endif
