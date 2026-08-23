{{-- Interactive Love Story Timeline Component --}}
@if($couple->loveStories->isNotEmpty())
<div class="relative max-w-3xl mx-auto py-6 px-4">
    
    {{-- Central Timeline Spine --}}
    <div class="absolute left-6 md:left-1/2 top-8 bottom-8 w-0.5 bg-gradient-to-b from-transparent via-amber-400/50 to-transparent md:-translate-x-1/2 pointer-events-none"></div>

    <div class="space-y-8 md:space-y-12">
        @foreach($couple->loveStories as $index => $story)
            @php $isEven = $index % 2 === 1; @endphp
            <div class="relative flex flex-col md:flex-row items-start md:items-center gap-4 md:gap-8 {{ $isEven ? 'md:flex-row-reverse' : '' }}"
                 data-aos="{{ $isEven ? 'fade-left' : 'fade-right' }}">
                
                {{-- Timeline Node Dot (Mobile & Desktop) --}}
                <div class="absolute left-6 md:left-1/2 top-4 md:top-1/2 -translate-x-1/2 md:-translate-y-1/2 z-10">
                    <div class="w-7 h-7 rounded-full bg-white border-2 border-amber-500 shadow-md flex items-center justify-center text-xs">
                        <span class="w-2.5 h-2.5 rounded-full bg-amber-500"></span>
                    </div>
                </div>

                {{-- Story Card --}}
                <div class="w-full md:w-[calc(50%-2rem)] pl-12 md:pl-0">
                    <div class="bg-white/95 border border-stone-200/90 rounded-3xl p-5 sm:p-6 shadow-lg backdrop-blur-md text-stone-800 space-y-3 transition-all hover:shadow-xl text-left">
                        
                        {{-- Date Badge --}}
                        <div class="flex items-center justify-between gap-2">
                            @if($story->date_label)
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-[10px] font-extrabold uppercase tracking-wider bg-amber-100 text-amber-900 border border-amber-300">
                                    {{ $story->date_label }}
                                </span>
                            @endif
                            <span class="text-[10px] font-mono text-stone-400">Chapter #{{ $index + 1 }}</span>
                        </div>

                        {{-- Photo (if exists) --}}
                        @if($story->photo_url)
                            <div class="w-full aspect-video rounded-2xl overflow-hidden bg-stone-100 border border-stone-200/80 shadow-inner">
                                <img src="{{ $story->photo_url }}"
                                     alt="{{ $story->title }}"
                                     loading="lazy"
                                     class="w-full h-full object-cover transition-transform duration-500 hover:scale-105">
                            </div>
                        @endif

                        {{-- Title & Narration --}}
                        <div>
                            <h4 class="text-base sm:text-lg font-bold text-stone-900 leading-snug">
                                {{ $story->title }}
                            </h4>
                            <p class="text-xs sm:text-sm text-stone-600 leading-relaxed whitespace-pre-line mt-1.5 font-sans">
                                {{ $story->story }}
                            </p>
                        </div>

                    </div>
                </div>

                {{-- Empty Placeholder for Grid Balance on Desktop --}}
                <div class="hidden md:block w-[calc(50%-2rem)]"></div>

            </div>
        @endforeach
    </div>

</div>
@elseif(!empty($couple->story))
    {{-- Backward-compatible fallback single narrative --}}
    <div class="max-w-2xl mx-auto p-6 sm:p-8 bg-white/90 border border-stone-200/80 rounded-3xl shadow-md text-center">
        <p class="text-xs sm:text-sm text-stone-700 leading-relaxed whitespace-pre-line font-sans">
            {{ $couple->story }}
        </p>
    </div>
@endif
