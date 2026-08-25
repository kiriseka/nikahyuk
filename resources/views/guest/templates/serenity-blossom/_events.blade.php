{{-- ─── WEDDING EVENTS / TIMELINE SECTION ───────────────────── --}}
<section id="events" data-builder-section="events" class="relative py-20 px-4 sm:px-6 overflow-hidden @if(!empty($isBuilder) && !$couple->hasSection('events')) builder-section-hidden @endif">
    <div class="max-w-3xl mx-auto text-center relative z-10">
        
        {{-- Section Subtitle & Title with Cute Blossom / Strawberry Accents --}}
        <div class="mb-12 sm:mb-16 text-center" data-aos="fade-down" data-aos-duration="1000">
            <p data-builder-section="events" data-builder-part="subtitle" class="text-xs uppercase tracking-[0.3em] text-[#d87a88] font-bold mb-1.5">
                {{ $couple->getSectionSubtitle('events', 'Rangkaian Acara') }}
            </p>
            <div class="relative inline-block">
                <h2 data-builder-section="events" data-builder-part="title" class="font-script text-4xl sm:text-5xl text-[#223547]">
                    {{ $couple->getSectionTitle('events', 'Rangkaian Acara') }}
                </h2>
                <div class="w-20 sm:w-24 h-1 bg-pink-300/80 rounded-full mx-auto mt-2"></div>
                {{-- Decorative Strawberry & Sparkle Icons --}}
                <span class="absolute -top-1 -right-6 text-sm select-none">🍓</span>
                <span class="absolute -bottom-1 -left-5 text-xs opacity-75 select-none">✨</span>
            </div>
            <p data-builder-section="events" data-builder-part="content" class="text-xs sm:text-sm text-[#537a99] max-w-md mx-auto mt-4 leading-relaxed">
                {{ $couple->getSectionContent('events', 'Dengan penuh rasa syukur, kami mengundang kehadiran Bapak/Ibu/Saudara/i pada rangkaian acara pernikahan kami:') }}
            </p>
        </div>

        {{-- Events Timeline with Middle Line in Cards --}}
        <div class="relative max-w-xl mx-auto py-2">
            
            {{-- Central Vertical Timeline Spine --}}
            <div class="absolute left-1/2 -translate-x-1/2 top-6 bottom-6 w-0.5 border-r-2 border-dashed border-pink-300/60 pointer-events-none z-0"></div>

            <div class="space-y-8 sm:space-y-12 relative z-10">
                @foreach($couple->events as $index => $event)
                <div data-aos="fade-up" data-aos-duration="1000" class="relative group">
                    
                    {{-- Decorative Floating Accents around Box --}}
                    <div class="absolute -top-3 -left-2 text-sm select-none pointer-events-none opacity-80 animate-bounce" style="animation-duration: 4s;">
                        {{ $index % 2 === 0 ? '✨' : '⭐' }}
                    </div>
                    <div class="absolute -bottom-2 -right-2 text-sm select-none pointer-events-none opacity-80 animate-pulse">
                        {{ $index % 2 === 0 ? '🌸' : '🍓' }}
                    </div>

                    {{-- Timeline Card Box with Soft Dashed Pink Border --}}
                    <div class="bg-white/95 backdrop-blur-md border-2 border-dashed border-pink-300/85 rounded-[28px] sm:rounded-[36px] p-6 sm:p-8 shadow-sm text-center relative transition-all duration-300 hover:shadow-md hover:border-pink-400">
                        
                        {{-- Numbered Badge Pill at Top Center --}}
                        <div class="inline-flex items-center justify-center w-8 h-8 sm:w-9 sm:h-9 rounded-full bg-pink-50 border border-pink-300 text-[#d87a88] font-bold text-xs sm:text-sm shadow-2xs mb-3">
                            {{ $index + 1 }}
                        </div>

                        {{-- Event Title --}}
                        <h3 class="font-serif text-xl sm:text-2xl font-bold text-[#223547] mb-1.5">
                            {{ $event->title }}
                        </h3>

                        {{-- Event Date & Time --}}
                        @if($event->start_time)
                        <p class="text-xs sm:text-sm font-semibold text-stone-600 mb-1">
                            {{ $event->start_time->translatedFormat('l, d F Y') }}
                        </p>
                        <p class="text-xs sm:text-sm font-bold text-[#d87a88]">
                            {{ $event->start_time->format('H:i') }} — {{ $event->end_time ? $event->end_time->format('H:i') . ' WIB' : 'Selesai' }}
                        </p>
                        @endif

                        {{-- Horizontal Divider Line in the Middle of the Box --}}
                        <div class="w-full max-w-md mx-auto my-5 border-t border-pink-200/70"></div>

                        {{-- Event Location & Description (Below Middle Line) --}}
                        <div class="space-y-2 text-stone-600">
                            @if($event->location || $couple->venue_name)
                            <p class="text-xs sm:text-sm font-bold text-[#223547] flex items-center justify-center gap-1.5">
                                <span class="text-pink-500">📍</span>
                                <span>{{ $event->location ?? $couple->venue_name }}</span>
                            </p>
                            @endif

                            @if($event->address || $couple->venue_address)
                            <p class="text-[11px] sm:text-xs text-stone-500 max-w-sm mx-auto leading-relaxed">
                                {{ $event->address ?? $couple->venue_address }}
                            </p>
                            @endif

                            @if($event->description)
                            <p class="text-xs text-[#537a99] italic max-w-sm mx-auto leading-relaxed pt-1">
                                {{ $event->description }}
                            </p>
                            @endif
                        </div>

                        {{-- Action Buttons (Google Calendar & Maps) --}}
                        @if($event->google_calendar_url || $event->effective_maps_url)
                        <div class="mt-6 pt-4 border-t border-pink-100/70 flex flex-wrap items-center justify-center gap-2.5">
                            @if($event->google_calendar_url)
                            <a href="{{ $event->google_calendar_url }}" target="_blank" rel="noopener"
                               class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full bg-pink-50 hover:bg-pink-100 text-[#d87a88] border border-pink-200 text-xs font-semibold transition-all shadow-2xs">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                                <span>Ingatkan di Kalender</span>
                            </a>
                            @endif

                            @if($event->effective_maps_url)
                            <a href="{{ $event->effective_maps_url }}" target="_blank" rel="noopener"
                               class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full bg-[#edf4f9] hover:bg-[#dbe9f4] text-[#537a99] border border-[#dbe9f4] text-xs font-semibold transition-all shadow-2xs">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                </svg>
                                <span>Petunjuk Lokasi</span>
                            </a>
                            @endif
                        </div>
                        @endif

                    </div>
                </div>
                @endforeach
            </div>

        </div>

    </div>
</section>
