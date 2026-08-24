{{-- Love Story Component (Supports Timeline & Narrative Modes) --}}
@if($couple->isNarrativeStory() && !empty($couple->story))
    {{-- Single Narrative Paragraph Mode --}}
    <div class="max-w-2xl mx-auto p-6 sm:p-8 bg-white/90 border border-stone-200/80 rounded-3xl shadow-md text-center" data-aos="fade-up">
        <p class="text-xs sm:text-sm text-stone-700 leading-relaxed whitespace-pre-line font-sans">
            {{ $couple->story }}
        </p>
    </div>
@elseif($couple->isTimelineStory() && $couple->loveStories->isNotEmpty())
    {{-- Interactive Multi-Chapter Timeline Mode with Clickable Photo Lightbox --}}
    <div x-data="{
             activeStoryModal: false,
             activePhotoUrl: '',
             activePhotoTitle: '',
             activePhotoDate: ''
         }"
         class="relative max-w-3xl mx-auto py-6 px-2 sm:px-4 md:px-6 overflow-hidden">
        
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

                            {{-- Clickable Photo (if exists) --}}
                            @if($story->photo_url)
                                <div @click="activePhotoUrl = '{{ $story->photo_url }}'; activePhotoTitle = '{{ addslashes($story->title) }}'; activePhotoDate = '{{ addslashes($story->date_label ?? '') }}'; activeStoryModal = true"
                                     class="group/photo relative w-full aspect-video rounded-xl sm:rounded-2xl overflow-hidden bg-stone-100 border border-stone-200/80 shadow-inner cursor-pointer"
                                     title="Klik untuk melihat foto lebih jelas">
                                    <img src="{{ $story->photo_url }}"
                                         alt="{{ $story->title }}"
                                         loading="lazy"
                                         class="w-full h-full object-cover transition-transform duration-500 group-hover/photo:scale-105">
                                    
                                    {{-- Hover Indicator Overlay --}}
                                    <div class="absolute inset-0 bg-black/25 opacity-0 group-hover/photo:opacity-100 transition-opacity duration-300 flex items-center justify-center">
                                        <div class="w-8 h-8 rounded-full bg-white/90 backdrop-blur-sm flex items-center justify-center text-stone-900 shadow-md text-xs">
                                            🔍
                                        </div>
                                    </div>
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

        {{-- Fullscreen Story Photo Modal / Lightbox --}}
        <div x-show="activeStoryModal"
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             @keydown.escape.window="activeStoryModal = false"
             class="fixed inset-0 z-[70] flex items-center justify-center bg-black/85 backdrop-blur-md p-4"
             style="display: none;">
            
            {{-- Close Button --}}
            <button type="button"
                    @click="activeStoryModal = false"
                    class="absolute top-4 right-4 z-50 text-white/90 hover:text-white p-2.5 rounded-full bg-white/10 hover:bg-white/20 backdrop-blur-sm transition-colors cursor-pointer"
                    title="Tutup">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>

            {{-- Modal Image Container --}}
            <div class="relative max-w-4xl max-h-[85vh] flex flex-col items-center justify-center p-2"
                 @click.away="activeStoryModal = false">
                <img :src="activePhotoUrl"
                     :alt="activePhotoTitle || 'Foto Kisah Cinta'"
                     class="max-w-full max-h-[75vh] object-contain rounded-2xl shadow-2xl border-2 border-white/20">
                
                <div class="mt-3 text-center">
                    <span x-show="activePhotoDate"
                          x-text="activePhotoDate"
                          class="inline-block text-[10px] uppercase tracking-wider font-bold bg-amber-500/30 text-amber-200 px-2.5 py-0.5 rounded-full mb-1">
                    </span>
                    <p class="text-sm sm:text-base font-semibold text-white drop-shadow-md"
                       x-text="activePhotoTitle">
                    </p>
                </div>
            </div>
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
