{{-- Love Story Component (Supports Timeline & Narrative Modes) --}}
@if($couple->isNarrativeStory() && !empty($couple->story))
    {{-- Single Narrative Paragraph Mode --}}
    <div class="max-w-2xl mx-auto p-6 sm:p-8 bg-white/90 border border-stone-200/80 rounded-3xl shadow-md text-center" data-aos="fade-up">
        <p class="text-xs sm:text-sm text-stone-700 leading-relaxed whitespace-pre-line font-sans">
            {{ $couple->story }}
        </p>
    </div>
@elseif($couple->isTimelineStory() && $couple->loveStories->isNotEmpty())
    {{-- Interactive Multi-Chapter Timeline Mode --}}
    <div class="relative max-w-3xl mx-auto py-6 px-2 sm:px-4 md:px-6 overflow-hidden">
        
        {{-- Central Timeline Spine --}}
        <div class="absolute left-1/2 top-8 bottom-8 w-0.5 bg-gradient-to-b from-transparent via-amber-400/50 to-transparent -translate-x-1/2 pointer-events-none"></div>

        <div class="space-y-6 sm:space-y-8 md:space-y-12">
            @foreach($couple->loveStories as $index => $story)
                @php $isEven = $index % 2 === 1; @endphp
                <div class="relative flex flex-row items-center justify-between gap-2.5 sm:gap-6 md:gap-8 {{ $isEven ? 'flex-row-reverse' : '' }}"
                     data-aos="{{ $isEven ? 'fade-left' : 'fade-right' }}">
                    
                    {{-- Timeline Node Dot (Centered on mobile & desktop) --}}
                    <div class="absolute left-1/2 top-1/2 -translate-x-1/2 -translate-y-1/2 z-10">
                        <div class="w-5 h-5 sm:w-6 sm:h-6 md:w-7 md:h-7 rounded-full bg-white border-2 border-amber-500 shadow-md flex items-center justify-center text-xs">
                            <span class="w-1.5 h-1.5 sm:w-2 sm:h-2 md:w-2.5 md:h-2.5 rounded-full bg-amber-500"></span>
                        </div>
                    </div>

                    {{-- Story Card --}}
                    <div class="w-[calc(50%-0.625rem)] sm:w-[calc(50%-1.25rem)] md:w-[calc(50%-2rem)]">
                        <div class="bg-white/95 border border-stone-200/90 rounded-2xl sm:rounded-3xl p-3 sm:p-5 md:p-6 shadow-lg backdrop-blur-md text-stone-800 space-y-2 sm:space-y-3 transition-all hover:shadow-xl text-left">
                            
                            {{-- Date Badge & Chapter --}}
                            <div class="flex flex-wrap items-center justify-between gap-1 sm:gap-2">
                                @if($story->date_label)
                                    <span class="inline-flex items-center px-2 sm:px-3 py-0.5 sm:py-1 rounded-full text-[9px] sm:text-[10px] font-extrabold uppercase tracking-wider bg-amber-100 text-amber-900 border border-amber-300">
                                        {{ $story->date_label }}
                                    </span>
                                @endif
                                <span class="text-[9px] sm:text-[10px] font-mono text-stone-400">Chapter #{{ $index + 1 }}</span>
                            </div>

                            {{-- Photo (if exists) --}}
                            @if($story->photo_url)
                                <div class="w-full aspect-video rounded-xl sm:rounded-2xl overflow-hidden bg-stone-100 border border-stone-200/80 shadow-inner">
                                    <img src="{{ $story->photo_url }}"
                                         alt="{{ $story->title }}"
                                         loading="lazy"
                                         class="w-full h-full object-cover transition-transform duration-500 hover:scale-105">
                                </div>
                            @endif

                            {{-- Title & Narration --}}
                            <div>
                                <h4 class="text-xs sm:text-base md:text-lg font-bold text-stone-900 leading-snug break-words">
                                    {{ $story->title }}
                                </h4>
                                <p class="text-[11px] sm:text-xs md:text-sm text-stone-600 leading-relaxed whitespace-pre-line mt-1 sm:mt-1.5 font-sans">
                                    {{ $story->story }}
                                </p>
                            </div>

                        </div>
                    </div>

                    {{-- Empty Placeholder for Grid Balance on Mobile & Desktop --}}
                    <div class="w-[calc(50%-0.625rem)] sm:w-[calc(50%-1.25rem)] md:w-[calc(50%-2rem)] pointer-events-none" aria-hidden="true"></div>

                </div>
            @endforeach
        </div>

    </div>
@elseif(!empty($couple->story))
    {{-- Fallback single narrative --}}
    <div class="max-w-2xl mx-auto p-6 sm:p-8 bg-white/90 border border-stone-200/80 rounded-3xl shadow-md text-center" data-aos="fade-up">
        <p class="text-xs sm:text-sm text-stone-700 leading-relaxed whitespace-pre-line font-sans">
            {{ $couple->story }}
        </p>
    </div>
@endif
