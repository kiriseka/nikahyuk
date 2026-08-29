{{-- ─── CUTE CARTOON EVENTS SECTION ────────────────────────── --}}
<section id="events" class="relative text-center" data-aos="fade-up" data-builder-section="events" class="@if(!empty($isBuilder) && !$couple->hasSection('events')) builder-section-hidden @endif">
    <div class="mb-8">
        <p class="text-xs uppercase tracking-wider text-[#f472b6] font-fredoka font-bold mb-1">Rangkaian Acara</p>
        <h2 class="font-pacifico text-2xl sm:text-3xl text-[#1e293b]">
            {{ $couple->getSectionTitle('events', 'Jadwal Acara Kita') }}
        </h2>
        <div class="w-16 h-1 bg-[#f472b6]/40 rounded-full mx-auto mt-2"></div>
    </div>

    <div class="space-y-6">
        @foreach($couple->events as $event)
        <div class="cc-card p-6 sm:p-8 relative text-center" data-aos="fade-up" data-aos-delay="{{ $loop->iteration * 100 }}">
            <span class="inline-block px-4 py-1 rounded-full border border-[#f472b6]/30 bg-[#fdf2f8] text-xs font-fredoka text-[#f472b6] font-bold tracking-wider uppercase mb-3 shadow-sm">
                {{ $event->title }}
            </span>

            <div class="my-3 space-y-1 text-[#1e293b]">
                @if($event->date)
                <p class="font-pacifico text-lg sm:text-xl text-[#f472b6]">
                    {{ $event->date->translatedFormat('l, d F Y') }}
                </p>
                @endif
                <p class="text-xs sm:text-sm text-[#64748b] font-fredoka">
                    {{ $event->start_time ? \Carbon\Carbon::parse($event->start_time)->format('H:i') : '' }}
                    @if($event->end_time)
                        — {{ \Carbon\Carbon::parse($event->end_time)->format('H:i') }} WIB
                    @else
                        — Selesai
                    @endif
                </p>
            </div>

            @if($event->location_name || $event->address)
            <div class="mt-4 pt-4 border-t border-[#f472b6]/20 text-xs sm:text-sm text-[#64748b] font-fredoka">
                @if($event->location_name)
                    <p class="font-bold text-[#1e293b]">{{ $event->location_name }}</p>
                @endif
                @if($event->address)
                    <p class="text-[11px] sm:text-xs mt-1 text-[#64748b]/80">{{ $event->address }}</p>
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
                   class="inline-flex items-center gap-2 px-4 py-2 rounded-2xl border border-[#f472b6]/40 bg-[#fdf2f8] hover:bg-[#f472b6] hover:text-white text-xs font-fredoka font-bold text-[#f472b6] transition-all transform hover:scale-[1.03] shadow-sm">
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
