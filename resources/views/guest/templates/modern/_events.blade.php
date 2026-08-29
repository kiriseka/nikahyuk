{{-- ─── MODERN EVENTS SECTION ───────────────────────────────────── --}}
<section id="events" data-builder-section="events" class="relative py-20 px-6 text-center @if(!empty($isBuilder) && !$couple->hasSection('events')) builder-section-hidden @endif" data-aos="fade-up">
    <div class="max-w-xl mx-auto">
        <div class="mb-10">
            <p data-builder-section="events" data-builder-part="subtitle" class="text-xs uppercase tracking-[0.3em] text-[#e94560] font-semibold mb-1">
                {{ $couple->getSectionSubtitle('events', 'Rangkaian Acara') }}
            </p>
            <h2 data-builder-section="events" data-builder-part="title" class="font-serif text-3xl sm:text-4xl text-white mb-3">
                {{ $couple->getSectionTitle('events', 'Agenda Pernikahan') }}
            </h2>
            <div class="w-16 h-0.5 bg-[#e94560] mx-auto mt-2"></div>
            <p data-builder-section="events" data-builder-part="content" data-multiline="true" class="text-xs sm:text-sm text-gray-400 max-w-md mx-auto mt-4 leading-relaxed">
                {{ $couple->getSectionContent('events', 'Merupakan suatu kehormatan dan kebahagiaan bagi kami apabila Bapak/Ibu/Saudara/i berkenan hadir untuk memberikan doa restu.') }}
            </p>
        </div>

        <div class="space-y-6">
            @foreach($couple->events as $event)
            <div class="bg-[#16213e]/90 backdrop-blur-md rounded-3xl p-6 sm:p-8 border border-white/10 shadow-2xl text-center" data-aos="fade-up" data-aos-delay="{{ $loop->iteration * 100 }}">
                <span class="inline-block px-4 py-1.5 rounded-full border border-[#e94560]/40 bg-[#e94560]/10 text-xs font-serif text-[#e94560] font-semibold tracking-wider uppercase mb-3">
                    {{ $event->title }}
                </span>

                <div class="my-3 space-y-1 text-white">
                    @if($event->date)
                    <p class="font-serif text-lg sm:text-xl text-[#e94560] font-semibold">
                        {{ $event->date->translatedFormat('l, d F Y') }}
                    </p>
                    @endif
                    <p class="text-xs sm:text-sm text-gray-300">
                        {{ $event->start_time ? \Carbon\Carbon::parse($event->start_time)->format('H:i') : '' }}
                        @if($event->end_time)
                            — {{ \Carbon\Carbon::parse($event->end_time)->format('H:i') }} WIB
                        @else
                            — Selesai
                        @endif
                    </p>
                </div>

                @if($event->location_name || $event->address)
                <div class="mt-4 pt-4 border-t border-white/10 text-xs sm:text-sm text-gray-300">
                    @if($event->location_name)
                        <p class="font-semibold text-white font-serif">{{ $event->location_name }}</p>
                    @endif
                    @if($event->address)
                        <p class="text-[11px] sm:text-xs mt-1 text-gray-400">{{ $event->address }}</p>
                    @endif
                </div>
                @endif

                <div class="mt-5 flex items-center justify-center gap-2 flex-wrap">
                    <a href="{{ $event->google_calendar_url }}"
                       target="_blank"
                       rel="noopener noreferrer"
                       class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-xl border border-white/20 bg-white/5 hover:bg-[#e94560] text-xs font-semibold text-white transition-all transform hover:scale-[1.02]">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                        <span>Google Calendar</span>
                    </a>
                    <a href="{{ route('calendar.event', ['couple' => $couple->slug ?? 'preview', 'event' => $event->id ?? 1]) }}"
                       class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-xl border border-white/20 bg-white/5 hover:bg-[#e94560] text-xs font-semibold text-white transition-all transform hover:scale-[1.02]">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                        </svg>
                        <span>Apple / iCal (.ics)</span>
                    </a>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
