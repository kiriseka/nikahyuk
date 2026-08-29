{{-- ─── EDITORIAL VOGUE EVENTS SECTION ────────────────────────── --}}
<section id="events" class="relative text-center" data-aos="fade-up" data-builder-section="events" class="@if(!empty($isBuilder) && !$couple->hasSection('events')) builder-section-hidden @endif">
    <div class="mb-8">
        <p class="text-xs uppercase tracking-[0.35em] text-[#e2d9cc] font-cinzel font-semibold mb-1">Itinerary</p>
        <h2 class="font-editorial text-3xl sm:text-4xl text-[#f4f4f5] tracking-wide">
            {{ $couple->getSectionTitle('events', 'Wedding Events & Agenda') }}
        </h2>
        <div class="w-16 h-px bg-[#e2d9cc]/40 mx-auto mt-2"></div>
    </div>

    <div class="space-y-6">
        @foreach($couple->events as $event)
        <div class="ev-card p-6 sm:p-8 relative text-center" data-aos="fade-up" data-aos-delay="{{ $loop->iteration * 100 }}">
            <span class="inline-block px-5 py-1 border border-[#e2d9cc]/40 bg-[#0a0a0a] text-xs font-cinzel text-[#e2d9cc] font-semibold tracking-[0.25em] uppercase mb-3">
                {{ $event->title }}
            </span>

            <div class="my-3 space-y-1 text-[#f4f4f5]">
                @if($event->date)
                <p class="font-editorial text-2xl text-[#e2d9cc] tracking-wide">
                    {{ $event->date->translatedFormat('l, d F Y') }}
                </p>
                @endif
                <p class="text-xs sm:text-sm text-[#a1a1aa] font-cinzel tracking-wider">
                    {{ $event->start_time ? \Carbon\Carbon::parse($event->start_time)->format('H:i') : '' }}
                    @if($event->end_time)
                        — {{ \Carbon\Carbon::parse($event->end_time)->format('H:i') }} WIB
                    @else
                        — Concluded
                    @endif
                </p>
            </div>

            @if($event->location_name || $event->address)
            <div class="mt-4 pt-4 border-t border-[#e2d9cc]/20 text-xs sm:text-sm text-[#a1a1aa] font-sans">
                @if($event->location_name)
                    <p class="font-semibold text-[#f4f4f5] font-cinzel tracking-wider uppercase">{{ $event->location_name }}</p>
                @endif
                @if($event->address)
                    <p class="text-[11px] sm:text-xs mt-1 text-[#a1a1aa]/80">{{ $event->address }}</p>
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
                   class="inline-flex items-center gap-2 px-5 py-2 border border-[#e2d9cc]/60 bg-[#0a0a0a] hover:bg-[#e2d9cc] hover:text-black text-xs font-cinzel font-bold text-[#e2d9cc] tracking-widest uppercase transition-all transform hover:scale-[1.02]">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                    <span>Save to Calendar</span>
                </a>
            </div>
            @endif
        </div>
        @endforeach
    </div>
</section>
