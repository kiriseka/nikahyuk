{{-- ─── RANGKAIAN ACARA / EVENTS ───────────────────────────── --}}
<section id="list-rundown" class="relative py-20 px-6 overflow-hidden bg-[#637f94] text-white">
    <div class="relative z-10 max-w-xl mx-auto text-center">
        <p class="text-xs uppercase tracking-[0.25em] text-[#f2e8e8]/80 font-medium font-content mb-2">
            Informasi Acara
        </p>
        <h2 class="font-title text-4xl sm:text-5xl text-[#f2e8e8] mb-12 drop-shadow-md">
            {{ $couple->getSectionTitle('events', 'Rangkaian Acara') }}
        </h2>

        {{-- Grand Pill Container --}}
        <div class="p-6 sm:p-10 rounded-[48px] bg-[#f2e8e8] text-[#414e53] shadow-2xl border-2 border-[#414e53]/20 space-y-10">
            @foreach($couple->events as $index => $event)
            <div class="item-rundown text-center relative {{ $loop->last ? '' : 'border-b border-[#414e53]/20 pb-10' }}">
                <div class="inline-block px-4 py-1 rounded-full bg-[#637f94] text-[#f2e8e8] text-xs font-content uppercase tracking-wider font-semibold mb-3">
                    Acara {{ $index + 1 }}
                </div>
                
                <h3 class="font-title text-3xl sm:text-4xl text-[#414e53] font-bold mb-2">
                    {{ $event->title }}
                </h3>

                <p class="font-content font-semibold text-sm text-[#637f94] uppercase tracking-wide mb-1">
                    {{ $event->start_time->translatedFormat('l, d F Y') }}
                </p>

                <p class="font-content text-xs sm:text-sm text-[#45535e] font-medium mb-3">
                    Pukul {{ $event->start_time->format('H:i') }} @if($event->end_time) - {{ $event->end_time->format('H:i') }} @endif WIB
                </p>

                @if($event->location)
                <div class="max-w-md mx-auto p-3 rounded-2xl bg-white/70 border border-stone-200 text-xs text-[#45535e] font-content leading-relaxed mb-4">
                    <p class="font-semibold text-[#414e53]">{{ $event->location }}</p>
                    @if($event->address)
                    <p class="text-[11px] text-stone-500 mt-0.5">{{ $event->address }}</p>
                    @endif
                </div>
                @endif

                @php
                    $eventCalTitle = urlencode("{$event->title} - {$couple->bride_name} & {$couple->groom_name}");
                    $eventCalStart = $event->start_time->format('Ymd\THis\Z');
                    $eventCalEnd = $event->end_time ? $event->end_time->format('Ymd\THis\Z') : $event->start_time->addHours(3)->format('Ymd\THis\Z');
                    $eventCalLoc = urlencode($event->location . ($event->address ? ', ' . $event->address : ''));
                    $eventCalUrl = "https://calendar.google.com/calendar/render?action=TEMPLATE&text={$eventCalTitle}&dates={$eventCalStart}/{$eventCalEnd}&location={$eventCalLoc}";
                @endphp
                <a href="{{ $eventCalUrl }}" target="_blank" rel="noopener"
                   class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-[#637f94] hover:bg-[#414e53] text-white text-xs font-content font-medium transition-colors shadow-xs">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                    </svg>
                    <span>Ingatkan di Kalender</span>
                </a>
            </div>
            @endforeach
        </div>
    </div>
</section>
