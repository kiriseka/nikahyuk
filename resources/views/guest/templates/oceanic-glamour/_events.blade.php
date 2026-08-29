{{-- ─── OCEANIC GLAMOUR EVENTS SECTION ────────────────────────── --}}
<section id="events" class="relative text-center" data-aos="fade-up" data-builder-section="events" class="@if(!empty($isBuilder) && !$couple->hasSection('events')) builder-section-hidden @endif">
    <div class="mb-8">
        <p class="text-xs uppercase tracking-[0.3em] text-[#38bdf8] font-ocean font-bold mb-1">Rangkaian Acara</p>
        <h2 class="font-ocean text-2xl sm:text-3xl text-[#f8fafc]">
            {{ $couple->getSectionTitle('events', 'Agenda Pernikahan') }}
        </h2>
        <div class="w-16 h-0.5 bg-[#fef08a]/60 mx-auto mt-2"></div>
    </div>

    <div class="space-y-6">
        @foreach($couple->events as $event)
        <div class="og-card rounded-3xl p-6 sm:p-8 relative text-center" data-aos="fade-up" data-aos-delay="{{ $loop->iteration * 100 }}">
            <span class="inline-block px-4 py-1 rounded-full border border-[#38bdf8]/40 bg-[#040d18] text-xs font-montserrat text-[#38bdf8] font-bold tracking-wider uppercase mb-3">
                {{ $event->title }}
            </span>

            <div class="my-3 space-y-1 text-[#f8fafc]">
                @if($event->date)
                <p class="font-ocean text-xl sm:text-2xl text-[#fef08a]">
                    {{ $event->date->translatedFormat('l, d F Y') }}
                </p>
                @endif
                <p class="text-xs sm:text-sm text-[#94a3b8] font-montserrat">
                    {{ $event->start_time ? \Carbon\Carbon::parse($event->start_time)->format('H:i') : '' }}
                    @if($event->end_time)
                        — {{ \Carbon\Carbon::parse($event->end_time)->format('H:i') }} WIB
                    @else
                        — Selesai
                    @endif
                </p>
            </div>

            @if($event->location_name || $event->address)
            <div class="mt-4 pt-4 border-t border-[#38bdf8]/20 text-xs sm:text-sm text-[#94a3b8] font-sans">
                @if($event->location_name)
                    <p class="font-semibold text-[#f8fafc] font-montserrat">{{ $event->location_name }}</p>
                @endif
                @if($event->address)
                    <p class="text-[11px] sm:text-xs mt-1 text-[#94a3b8]/80">{{ $event->address }}</p>
                @endif
            </div>
            @endif

            @if($event->date)
            @php
                $startDate = $event->date->format('Ymd');
                $startT = $event->start_time ? \Carbon\Carbon::parse($event->start_time)->format('His') : '090000';
                $endT = $event->end_time ? \Carbon\Carbon::parse($event->end_time)->format('His') : '130000';
                $calUrl = 'https://calendar.google.com/calendar/render?action=TEMPLATE&text='.urlencode($event->title.' - '.$couple->bride_name.' & '.$couple->groom_name).'&dates='.$startDate.'T'.$startT.'/'.$startDate.'T'.$endT.'&details='.urlencode('Pernikahan '.$couple->bride_name.' & '.$couple->groom_name).'&location='.urlencode($event->location_name.' '.$event->address);
            @endphp
            <div class="mt-5">
                <a href="{{ $calUrl }}"
                   target="_blank"
                   rel="noopener noreferrer"
                   class="inline-flex items-center gap-2 px-4 py-2 rounded-xl border border-[#38bdf8]/50 bg-[#0c2340] hover:bg-[#38bdf8] hover:text-[#071526] text-xs font-montserrat font-bold text-[#38bdf8] transition-all transform hover:scale-[1.02]">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                    <span>Simpan ke Google Calendar</span>
                </a>
            </div>
            @endif
        </div>
        @endforeach
    </div>
</section>
