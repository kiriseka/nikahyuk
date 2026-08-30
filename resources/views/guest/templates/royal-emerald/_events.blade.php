{{-- ─── ROYAL EMERALD EVENTS SCHEDULE SECTION ────────────────────────── --}}
<section id="events" data-builder-section="events" class="re-manga-page w-full py-8 sm:py-12 flex flex-col justify-center items-center @if(!empty($isBuilder) && !$couple->hasSection('events')) builder-section-hidden @endif">

    <div class="w-full max-w-md mx-auto space-y-6">

        {{-- Section Header --}}
        <div class="text-center">
            <h2 class="font-garamond text-2xl sm:text-4xl text-[#f9f6f0] font-normal"
                data-builder-section="events" data-builder-part="title">
                {{ $couple->getSectionTitle('events', 'Rangkaian Acara') }}
            </h2>
            <p class="text-xs uppercase tracking-[0.25em] text-[#d4af37] font-garamond mt-1"
               data-builder-section="events" data-builder-part="subtitle">
                {{ $couple->getSectionSubtitle('events', 'Save The Date') }}
            </p>
            <div class="flex items-center justify-center gap-2 mt-2">
                <span class="h-px w-8 bg-[#d4af37]/60"></span>
                <span class="text-[#d4af37] text-xs">✦</span>
                <span class="h-px w-8 bg-[#d4af37]/60"></span>
            </div>
            <p class="text-xs text-[#8fa39e] font-garamond mt-3 max-w-xs mx-auto leading-relaxed"
               data-builder-section="events" data-builder-part="content" data-multiline="true">
                {{ $couple->getSectionContent('events', 'Dengan memohon rahmat dan ridho Allah SWT, kami bermaksud menyelenggarakan rangkaian acara pernikahan kami:') }}
            </p>
        </div>

        {{-- Event Cards List --}}
        <div class="space-y-4">
            @if($couple->events && $couple->events->isNotEmpty())
                @foreach($couple->events as $event)
                <div class="re-card rounded-[2.5rem] p-6 sm:p-7 relative overflow-hidden">
                    
                    {{-- Top Event Title Pill --}}
                    <div class="flex items-center justify-between border-b border-[#d4af37]/20 pb-3 mb-4">
                        <span class="font-garamond text-xl sm:text-2xl text-[#fef08a] font-normal">
                            {{ $event->title }}
                        </span>
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-[10px] uppercase tracking-wider font-garamond font-bold bg-[#d4af37]/20 text-[#d4af37] border border-[#d4af37]/30">
                            {{ $event->category ?: 'Acara Utama' }}
                        </span>
                    </div>

                    {{-- Date & Time --}}
                    <div class="space-y-2 mb-4 text-xs sm:text-sm text-[#f9f6f0]/90 font-garamond">
                        <div class="flex items-start gap-3">
                            <div class="w-7 h-7 rounded-full bg-[#021511] border border-[#d4af37]/40 flex items-center justify-center shrink-0 text-[#d4af37]">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            </div>
                            <div>
                                <p class="text-[10px] uppercase tracking-wider text-[#8fa39e]">Hari &amp; Tanggal</p>
                                <p class="font-semibold text-sm sm:text-base text-[#f9f6f0]">{{ $event->date?->translatedFormat('l, d F Y') }}</p>
                            </div>
                        </div>

                        <div class="flex items-start gap-3">
                            <div class="w-7 h-7 rounded-full bg-[#021511] border border-[#d4af37]/40 flex items-center justify-center shrink-0 text-[#d4af37]">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            </div>
                            <div>
                                <p class="text-[10px] uppercase tracking-wider text-[#8fa39e]">Waktu Acara</p>
                                <p class="font-semibold text-sm sm:text-base text-[#f9f6f0]">
                                    {{ $event->start_time ? \Carbon\Carbon::parse($event->start_time)->format('H:i') : '' }}
                                    @if($event->end_time)
                                        - {{ \Carbon\Carbon::parse($event->end_time)->format('H:i') }} WIB
                                    @else
                                        - Selesai
                                    @endif
                                </p>
                            </div>
                        </div>

                        <div class="flex items-start gap-3">
                            <div class="w-7 h-7 rounded-full bg-[#021511] border border-[#d4af37]/40 flex items-center justify-center shrink-0 text-[#d4af37]">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            </div>
                            <div>
                                <p class="text-[10px] uppercase tracking-wider text-[#8fa39e]">Tempat / Lokasi</p>
                                <p class="font-semibold text-sm sm:text-base text-[#fef08a]">{{ $event->location_name ?? $event->location ?? $event->venue_name }}</p>
                                @if($event->address ?? $event->venue_address)
                                <p class="text-xs text-[#8fa39e] mt-0.5 leading-relaxed">{{ $event->address ?? $event->venue_address }}</p>
                                @endif
                            </div>
                        </div>
                    </div>

                    {{-- Add to Google Calendar --}}
                    @php
                        $evtTitle = urlencode($event->title . " - " . $couple->bride_name . " & " . $couple->groom_name);
                        $evtDate = $event->date?->format('Ymd') ?? now()->format('Ymd');
                        $evtStart = $event->start_time ? str_replace(':', '', substr($event->start_time, 0, 5)) . '00' : '010000';
                        $evtEnd = $event->end_time ? str_replace(':', '', substr($event->end_time, 0, 5)) . '00' : '050000';
                        $evtLocation = $event->location_name ?? $event->location ?? $event->venue_name ?? '';
                        $evtAddress = $event->address ?? $event->venue_address ?? '';
                        $evtDetails = urlencode("Pernikahan " . $couple->bride_name . " & " . $couple->groom_name . "\nAcara: " . $event->title . "\nLokasi: " . $evtLocation);
                        $evtLoc = urlencode($evtLocation . ' ' . $evtAddress);
                        $googleCalLink = $event->google_calendar_url ?: "https://calendar.google.com/calendar/render?action=TEMPLATE&text={$evtTitle}&dates={$evtDate}T{$evtStart}Z/{$evtDate}T{$evtEnd}Z&details={$evtDetails}&location={$evtLoc}";
                    @endphp
                    <div class="pt-2 border-t border-[#d4af37]/20 flex justify-center">
                        <a href="{{ $googleCalLink }}" target="_blank" rel="noopener"
                           class="inline-flex items-center gap-2 px-4 py-2 rounded-full border border-[#d4af37]/40 bg-[#021511]/80 text-xs text-[#d4af37] hover:bg-[#d4af37] hover:text-[#021511] transition-all font-garamond font-semibold shadow-sm">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            <span>Ingatkan di Kalender</span>
                        </a>
                    </div>

                </div>
                @endforeach
            @else
                <div class="re-card rounded-[2.5rem] p-6 sm:p-7 relative overflow-hidden">
                    <div class="flex items-center justify-between border-b border-[#d4af37]/20 pb-3 mb-4">
                        <span class="font-garamond text-xl sm:text-2xl text-[#fef08a] font-normal">Akad Nikah &amp; Resepsi</span>
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-[10px] uppercase tracking-wider font-garamond font-bold bg-[#d4af37]/20 text-[#d4af37] border border-[#d4af37]/30">Acara Utama</span>
                    </div>
                    <div class="space-y-2 mb-4 text-xs sm:text-sm text-[#f9f6f0]/90 font-garamond">
                        <p class="text-[#8fa39e]">Kelola jadwal acara detail melalui menu Acara di dashboard.</p>
                    </div>
                </div>
            @endif
        </div>

    </div>

</section>
