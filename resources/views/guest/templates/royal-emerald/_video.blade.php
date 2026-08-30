{{-- ─── ROYAL EMERALD VIDEO SECTION ────────────────────────── --}}
<section id="video" data-builder-section="video" class="re-manga-page w-full py-8 sm:py-12 flex flex-col justify-center items-center @if(!empty($isBuilder) && !$couple->hasSection('video')) builder-section-hidden @endif">

    <div class="w-full max-w-md mx-auto space-y-6">

        {{-- Section Header --}}
        <div class="text-center">
            <h2 class="font-garamond text-2xl sm:text-4xl text-[#f9f6f0] font-normal"
                data-builder-section="video" data-builder-part="title">
                {{ $couple->getSectionTitle('video', 'Momen Spesial') }}
            </h2>
            <p class="text-xs uppercase tracking-[0.25em] text-[#d4af37] font-garamond mt-1"
               data-builder-section="video" data-builder-part="subtitle">
                {{ $couple->getSectionSubtitle('video', 'Our Video Teaser') }}
            </p>
            <div class="flex items-center justify-center gap-2 mt-2">
                <span class="h-px w-8 bg-[#d4af37]/60"></span>
                <span class="text-[#d4af37] text-xs">✦</span>
                <span class="h-px w-8 bg-[#d4af37]/60"></span>
            </div>
        </div>

        {{-- Video Container Card --}}
        <div class="re-card rounded-[2.5rem] p-4 sm:p-6 relative overflow-hidden">
            @php
                $videoUrl = $couple->video_url ?? '';
                $embedUrl = '';
                if ($videoUrl) {
                    if (str_contains($videoUrl, 'youtube.com/watch?v=')) {
                        $embedUrl = str_replace('watch?v=', 'embed/', $videoUrl);
                    } elseif (str_contains($videoUrl, 'youtu.be/')) {
                        $embedUrl = str_replace('youtu.be/', 'www.youtube.com/embed/', $videoUrl);
                    } else {
                        $embedUrl = $videoUrl;
                    }
                }
            @endphp

            @if($embedUrl)
            <div class="relative w-full aspect-video rounded-2xl overflow-hidden border-2 border-[#d4af37]/50 shadow-2xl bg-[#021511]">
                <iframe src="{{ $embedUrl }}"
                        title="Video Teaser Pernikahan"
                        class="w-full h-full object-cover"
                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                        allowfullscreen>
                </iframe>
            </div>
            @else
            <div class="w-full aspect-video rounded-2xl border-2 border-dashed border-[#d4af37]/40 flex flex-col items-center justify-center p-6 text-center bg-[#021511]/80">
                <div class="w-12 h-12 rounded-full bg-[#d4af37]/20 border border-[#d4af37] flex items-center justify-center text-[#d4af37] mb-2">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <p class="font-garamond text-sm text-[#fef08a]">Video Momen Bahagia</p>
                <p class="text-xs text-[#8fa39e] mt-1 font-garamond">Video pre-wedding / cinematic akan tampil di sini</p>
            </div>
            @endif
        </div>

    </div>

</section>
