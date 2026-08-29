{{-- ─── BOHO TERRACOTTA EVENTS SECTION ────────────────────────── --}}
<section id="events" class="relative text-center" data-aos="fade-up" data-builder-section="events" class="@if(!empty($isBuilder) && !$couple->hasSection('events')) builder-section-hidden @endif">
    <div class="mb-8">
        <p class="text-xs uppercase tracking-[0.3em] text-[#c2410c] font-boho font-semibold mb-1">Rangkaian Acara</p>
        <h2 class="font-boho text-2xl sm:text-3xl text-[#291a15]">
            {{ $couple->getSectionTitle('events', 'Agenda Pernikahan') }}
        </h2>
        <div class="w-16 h-0.5 bg-[#c2410c]/40 mx-auto mt-2"></div>
    </div>

    <div class="space-y-6">
        @foreach($couple->events as $event)
        <div class="bt-card rounded-3xl p-6 sm:p-8 relative text-center" data-aos="fade-up" data-aos-delay="{{ $loop->iteration * 100 }}">
            <span class="inline-block px-4 py-1 rounded-full border border-[#c2410c]/30 bg-[#fdf0e6] text-xs font-boho text-[#c2410c] font-semibold tracking-wider uppercase mb-3">
                {{ $event->title }}
            </span>

            <div class="my-3 space-y-1 text-[#291a15]">
                @if($event->date)
                <p class="font-boho text-lg sm:text-xl text-[#c2410c]">
                    {{ $event->date->translatedFormat('l, d F Y') }}
                </p>
                @endif
                <p class="text-xs sm:text-sm text-[#785848] font-sans">
                    {{ $event->start_time ? \Carbon\Carbon::parse($event->start_time)->format('H:i') : '' }}
                    @if($event->end_time)
                        — {{ \Carbon\Carbon::parse($event->end_time)->format('H:i') }} WIB
                    @else
                        — Selesai
                    @endif
                </p>
            </div>

            @if($event->location_name || $event->address)
            <div class="mt-4 pt-4 border-t border-[#c2410c]/20 text-xs sm:text-sm text-[#785848]">
                @if($event->location_name)
                    <p class="font-semibold text-[#291a15]">{{ $event->location_name }}</p>
                @endif
                @if($event->address)
                    <p class="text-[11px] sm:text-xs mt-1 text-[#785848]/80">{{ $event->address }}</p>
                @endif
            </div>
            @endif

            <div class="mt-5 flex items-center justify-center gap-2 flex-wrap">
                <a href="{{ $event->google_calendar_url }}"
                   target="_blank"
                   rel="noopener noreferrer"
                   class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-xl border border-[#c2410c]/40 bg-[#fdf0e6] hover:bg-[#c2410c] hover:text-white text-xs font-sans font-semibold text-[#c2410c] transition-all transform hover:scale-[1.02]">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                    <span>Google Calendar</span>
                </a>
                <a href="{{ route('calendar.event', ['couple' => $couple->slug ?? 'preview', 'event' => $event->id ?? 1]) }}"
                   class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-xl border border-[#c2410c]/40 bg-[#fdf0e6] hover:bg-[#c2410c] hover:text-white text-xs font-sans font-semibold text-[#c2410c] transition-all transform hover:scale-[1.02]">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                    </svg>
                    <span>Apple / iCal (.ics)</span>
                </a>
            </div>
        </div>
        @endforeach
    </div>
</section>
