{{-- ─── ROYAL EMERALD LOVE STORY SECTION ────────────────────────── --}}
<section id="story" data-builder-section="story" class="re-manga-page w-full py-8 sm:py-12 flex flex-col justify-center items-center @if(!empty($isBuilder) && !$couple->hasSection('story')) builder-section-hidden @endif">

    <div class="w-full max-w-md mx-auto space-y-6">

        {{-- Section Header --}}
        <div class="text-center">
            <h2 class="font-garamond text-2xl sm:text-4xl text-[#f9f6f0] font-normal"
                data-builder-section="story" data-builder-part="title">
                {{ $couple->getSectionTitle('story', 'Kisah Cinta Kami') }}
            </h2>
            <p class="text-xs uppercase tracking-[0.25em] text-[#d4af37] font-garamond mt-1"
               data-builder-section="story" data-builder-part="subtitle">
                {{ $couple->getSectionSubtitle('story', 'Our Love Journey') }}
            </p>
            <div class="flex items-center justify-center gap-2 mt-2">
                <span class="h-px w-8 bg-[#d4af37]/60"></span>
                <span class="text-[#d4af37] text-xs">✦</span>
                <span class="h-px w-8 bg-[#d4af37]/60"></span>
            </div>
        </div>

        {{-- Timeline Cards --}}
        <div class="re-card rounded-[2.5rem] p-6 sm:p-8 relative">
            @if($couple->loveStories && $couple->loveStories->isNotEmpty())
            <div class="relative pl-6 space-y-6 before:content-[''] before:absolute before:left-2 before:top-2 before:bottom-2 before:w-0.5 before:bg-gradient-to-b before:from-[#d4af37] before:via-[#d4af37]/50 before:to-transparent">
                @foreach($couple->loveStories as $story)
                <div class="relative group">
                    {{-- Timeline Dot --}}
                    <div class="absolute -left-[1.85rem] top-1.5 w-3.5 h-3.5 rounded-full border-2 border-[#d4af37] bg-[#021511] shadow-md group-hover:scale-125 transition-transform"></div>
                    
                    @if($story->year || $story->date)
                    <span class="inline-block text-[11px] font-garamond font-bold uppercase tracking-wider text-[#d4af37] px-2.5 py-0.5 rounded-full bg-[#021511] border border-[#d4af37]/30 mb-1">
                        {{ $story->year ?: $story->date?->translatedFormat('F Y') }}
                    </span>
                    @endif

                    <h3 class="font-garamond text-lg sm:text-xl text-[#fef08a] font-normal">
                        {{ $story->title }}
                    </h3>

                    @if($story->story)
                    <p class="text-xs sm:text-sm text-[#f9f6f0]/85 font-garamond leading-relaxed mt-1">
                        {{ $story->story }}
                    </p>
                    @endif
                </div>
                @endforeach
            </div>
            @else
            <div class="text-sm sm:text-base text-[#f9f6f0]/90 font-garamond leading-relaxed italic text-center p-2"
                 data-builder-section="story" data-builder-part="content" data-multiline="true">
                {{ $couple->getSectionContent('story', !empty($couple->story) ? $couple->story : 'Tuliskan kisah perjalanan cinta Anda di sini...') }}
            </div>
            @endif
        </div>

    </div>

</section>
