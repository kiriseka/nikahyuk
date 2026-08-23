<section class="py-20 px-6" style="background-color: var(--c-secondary);">
    <div class="max-w-lg mx-auto text-center">
        <p class="font-sans text-xs tracking-[0.3em] uppercase mb-4 opacity-60" style="color: var(--c-accent);">Rangkaian Acara</p>
        <div class="h-px w-12 mx-auto mb-12" style="background-color: var(--c-primary);"></div>

        <div class="space-y-10">
            @foreach($events as $event)
            <div class="relative flex flex-col items-center">
                {{-- Timeline dot --}}
                <div class="w-3 h-3 rounded-full mb-4" style="background-color: var(--c-primary);"></div>

                <h3 class="font-invitation text-2xl mb-1" style="color: var(--c-charcoal, #333);">
                    {{ $event->title }}
                </h3>

                @if($event->description)
                <p class="font-sans text-sm opacity-70 mb-2" style="color: var(--c-accent);">
                    {{ $event->description }}
                </p>
                @endif

                <p class="font-sans text-sm font-medium" style="color: var(--c-primary);">
                    {{ $event->start_time->translatedFormat('d F Y') }}
                    · {{ $event->start_time->format('H:i') }}
                    @if($event->end_time) – {{ $event->end_time->format('H:i') }} @endif WIB
                </p>

                @if($event->location)
                <p class="font-sans text-xs mt-1 opacity-60" style="color: var(--c-accent);">
                    📍 {{ $event->location }}
                </p>
                @endif

                {{-- Add to calendar links --}}
                <div class="mt-3 flex items-center justify-center gap-2 flex-wrap">
                    <a href="{{ $event->google_calendar_url }}" target="_blank" rel="noopener"
                       class="inline-flex items-center gap-1.5 font-sans text-xs border rounded-full px-3.5 py-1.5 transition-colors hover:opacity-80"
                       style="border-color: var(--c-primary); color: var(--c-primary);">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                        <span>Google Calendar</span>
                    </a>
                    <a href="{{ route('calendar.event', ['couple' => $couple->slug ?? 'preview', 'event' => $event->id ?? 1]) }}"
                       class="inline-flex items-center gap-1.5 font-sans text-xs border rounded-full px-3.5 py-1.5 transition-colors hover:opacity-80"
                       style="border-color: var(--c-primary); color: var(--c-primary);">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                        </svg>
                        <span>Apple / iCal (.ics)</span>
                    </a>
                </div>

                {{-- Connector line between events --}}
                @if(! $loop->last)
                <div class="w-px h-8 mt-6" style="background-color: var(--c-primary); opacity: 0.3;"></div>
                @endif
            </div>
            @endforeach
        </div>
    </div>
</section>
