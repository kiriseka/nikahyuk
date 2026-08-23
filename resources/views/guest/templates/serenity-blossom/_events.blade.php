{{-- ─── WEDDING EVENTS / TIMELINE SECTION ───────────────────── --}}
<section id="events" class="relative py-20 px-6 overflow-hidden">
    <div class="max-w-3xl mx-auto text-center relative z-10">
        
        {{-- Section Subtitle & Title --}}
        <div data-aos="fade-down" data-aos-duration="1000">
            <p class="text-xs uppercase tracking-[0.3em] text-[#537a99] font-semibold mb-2">
                Agenda &amp; Waktu
            </p>
            <h2 class="font-script text-4xl sm:text-5xl text-[#223547] mb-4">
                {{ $couple->getSectionTitle('events', 'Rangkaian Acara') }}
            </h2>
            <p class="text-xs sm:text-sm text-[#537a99] max-w-md mx-auto mb-12 leading-relaxed">
                Dengan penuh rasa syukur, kami mengundang kehadiran Bapak/Ibu/Saudara/i pada rangkaian acara pernikahan kami:
            </p>
        </div>

        {{-- Events Cards Grid --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 sm:gap-8 text-left">
            @foreach($couple->events as $index => $event)
            <div data-aos="{{ $index % 2 == 0 ? 'fade-right' : 'fade-left' }}" data-aos-duration="1200"
                 class="bg-white/85 backdrop-blur-xl border border-pink-100 rounded-[32px] p-7 sm:p-8 shadow-xl shadow-pink-900/5 relative flex flex-col justify-between group hover:shadow-2xl transition-all duration-300">
                
                {{-- Event Header --}}
                <div>
                    <div class="flex items-center justify-between gap-3 mb-4">
                        <span class="inline-flex items-center gap-1.5 px-3.5 py-1 rounded-full {{ $index % 2 == 0 ? 'bg-[#fdf2f5] text-[#d87a88]' : 'bg-[#edf4f9] text-[#537a99]' }} text-xs font-bold uppercase tracking-wider">
                            <span>💍</span>
                            <span>{{ $event->title }}</span>
                        </span>
                        <span class="text-[11px] text-[#7b9eb8] font-mono">Acara {{ $index + 1 }}</span>
                    </div>

                    {{-- Event Date --}}
                    @if($event->start_time)
                    <p class="font-serif text-lg sm:text-xl font-bold text-[#223547] mb-1">
                        {{ $event->start_time->translatedFormat('l, d F Y') }}
                    </p>

                    {{-- Event Time --}}
                    <p class="text-xs sm:text-sm font-semibold text-[#d87a88] flex items-center gap-1.5 mb-4">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <span>
                            Pukul {{ $event->start_time->format('H:i') }}
                            @if($event->end_time)
                                — {{ $event->end_time->format('H:i') }}
                            @endif
                            WIB
                        </span>
                    </p>
                    @endif

                    {{-- Event Location & Description --}}
                    @if($event->location || $couple->venue_name || $couple->venue_address)
                    <div class="pt-3 border-t border-pink-100/70 space-y-1">
                        <p class="text-xs font-bold text-[#223547] flex items-center gap-1.5">
                            <span>📍</span>
                            <span>{{ $event->location ?? $couple->venue_name ?? 'Lokasi Acara' }}</span>
                        </p>
                        @if($event->description)
                        <p class="text-xs text-[#537a99] leading-relaxed pl-5 italic">
                            {{ $event->description }}
                        </p>
                        @elseif($couple->venue_address)
                        <p class="text-xs text-[#537a99] leading-relaxed pl-5">
                            {{ $couple->venue_address }}
                        </p>
                        @endif
                    </div>
                    @endif
                </div>

                {{-- Map Navigation Link / Button --}}
                @if($couple->maps_url)
                <div class="mt-6 pt-3 border-t border-pink-100/50 text-right">
                    <a href="{{ $couple->maps_url }}" target="_blank" rel="noopener"
                       class="inline-flex items-center gap-1.5 text-xs font-semibold text-[#537a99] hover:text-[#d87a88] transition-colors">
                        <span>Petunjuk Lokasi</span>
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                        </svg>
                    </a>
                </div>
                @endif

            </div>
            @endforeach
        </div>

    </div>
</section>
