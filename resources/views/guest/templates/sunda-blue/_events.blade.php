{{-- ─── RANGKAIAN ACARA / EVENTS ───────────────────────────── --}}
<section id="list-rundown" class="relative py-20 px-6 overflow-hidden bg-gradient-to-b from-[#526f84] via-[#466377] to-[#526f84] text-white" data-builder-section="events" class="@if(!empty($isBuilder) && !$couple->hasSection('events')) builder-section-hidden @endif">
    {{-- Background Megamendung Clouds --}}
    <div class="absolute top-6 -left-10 w-44 sm:w-56 pointer-events-none z-0 opacity-75 animation-megamendung-left">
        <img src="{{ asset('assets/templates/sunda-blue/megamendung_cloud.png') }}" 
             alt="Megamendung" 
             class="w-full filter drop-shadow-lg">
    </div>
    <div class="absolute top-10 -right-10 w-44 sm:w-56 pointer-events-none z-0 opacity-75 animation-megamendung-right">
        <img src="{{ asset('assets/templates/sunda-blue/megamendung_cloud.png') }}" 
             alt="Megamendung" 
             class="w-full filter drop-shadow-lg">
    </div>

    <div class="relative z-10 max-w-xl mx-auto text-center">
        
        {{-- Section Header --}}
        <p class="text-xs uppercase tracking-[0.3em] text-[#f5e6a3] font-serif-royal font-semibold mb-2"
           data-aos="fade-up">
            Informasi Acara
        </p>
        <h2 class="font-title text-4xl sm:text-5xl text-[#fbf7f4] mb-12 drop-shadow-md"
            data-aos="fade-up" data-aos-delay="100">
            {{ $couple->getSectionTitle('events', 'Rangkaian Acara') }}
        </h2>

        {{-- Grand Royal Card Container with 3D Scroll Parallax & Mouse Tilt --}}
        <div class="relative">
            {{-- Floral Stem Behind --}}
            <img src="{{ asset('assets/templates/sunda-blue/flower_pink_stem.png') }}" 
                 alt="Flower Stem" 
                 class="absolute -top-14 -left-6 sm:-left-8 w-20 sm:w-28 pointer-events-none z-0 opacity-90 animation-stem-sway-left filter drop-shadow-md">
            <img src="{{ asset('assets/templates/sunda-blue/flower_pink_stem.png') }}" 
                 alt="Flower Stem" 
                 class="absolute -top-14 -right-6 sm:-right-8 w-20 sm:w-28 pointer-events-none z-0 opacity-90 animation-stem-sway-right filter drop-shadow-md">

            <div data-parallax-3d="card"
                 data-tilt-3d
                 data-aos="fade-up"
                 data-aos-delay="200"
                 class="parallax-3d-card p-6 sm:p-10 rounded-[36px] bg-[#fbf7f4] text-[#37474f] shadow-2xl border-2 border-[#d4af37]/40 space-y-10 relative z-10 group hover:shadow-[0_25px_50px_rgba(34,50,61,0.5)] transition-all">
            
            {{-- Corner Flourishes --}}
            <div class="corner-flourish corner-flourish-tl text-[#d4af37]">
                <svg viewBox="0 0 40 40" fill="currentColor"><path d="M0 0 L40 0 L40 6 C20 6 6 20 6 40 L0 40 Z"/></svg>
            </div>
            <div class="corner-flourish corner-flourish-tr text-[#d4af37]">
                <svg viewBox="0 0 40 40" fill="currentColor"><path d="M0 0 L40 0 L40 6 C20 6 6 20 6 40 L0 40 Z"/></svg>
            </div>
            <div class="corner-flourish corner-flourish-bl text-[#d4af37]">
                <svg viewBox="0 0 40 40" fill="currentColor"><path d="M0 0 L40 0 L40 6 C20 6 6 20 6 40 L0 40 Z"/></svg>
            </div>
            <div class="corner-flourish corner-flourish-br text-[#d4af37]">
                <svg viewBox="0 0 40 40" fill="currentColor"><path d="M0 0 L40 0 L40 6 C20 6 6 20 6 40 L0 40 Z"/></svg>
            </div>

            @foreach($couple->events as $index => $event)
            <div class="item-rundown text-center relative {{ $loop->last ? '' : 'border-b border-[#354a59]/15 pb-10' }}"
                 data-aos="fade-up"
                 data-aos-delay="{{ 250 + ($index * 120) }}">
                
                {{-- Event Number / Badge with Glow --}}
                <div class="inline-block px-4 py-1 rounded-full bg-gradient-to-r from-[#354a59] to-[#22323d] text-[#f5e6a3] text-xs font-serif-royal uppercase tracking-widest font-bold mb-3 shadow-md border border-[#d4af37]/30">
                    Acara {{ $index + 1 }}
                </div>
                
                <h3 class="font-title text-3xl sm:text-4xl text-[#22323d] font-bold mb-2">
                    {{ $event->title }}
                </h3>

                {{-- Date and Time --}}
                <div class="my-3 space-y-1">
                    <p class="font-serif-royal font-bold text-sm text-[#526f84] uppercase tracking-wider">
                        {{ $event->start_time->translatedFormat('l, d F Y') }}
                    </p>
                    <p class="font-content text-xs sm:text-sm text-[#45535e] font-semibold flex items-center justify-center gap-1.5">
                        <svg class="w-4 h-4 text-[#d4af37]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <span>Pukul {{ $event->start_time->format('H:i') }} @if($event->end_time) - {{ $event->end_time->format('H:i') }} @endif WIB</span>
                    </p>
                </div>

                @if($event->location)
                <div class="max-w-md mx-auto p-4 rounded-2xl bg-white/90 border border-stone-200 text-xs text-[#45535e] font-content leading-relaxed mb-4 shadow-inner transition-transform group-hover:scale-[1.01]">
                    <div class="flex items-start justify-center gap-2">
                        <svg class="w-4 h-4 text-[#354a59] shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                        <div>
                            <p class="font-bold text-[#22323d] text-sm">{{ $event->location }}</p>
                            @if($event->address)
                            <p class="text-[11px] text-stone-500 mt-1">{{ $event->address }}</p>
                            @endif
                        </div>
                    </div>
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
                   class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-[#354a59] hover:bg-[#22323d] text-[#f5e6a3] text-xs font-content font-semibold transition-all transform hover:scale-105 shadow-md border border-[#d4af37]/30">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                    <span>Ingatkan di Kalender</span>
                </a>
            </div>
            @endforeach
        </div>

        {{-- 3D Foreground Overlapping Botanical Bushes at Bottom Corners --}}
        <img src="{{ asset('assets/templates/sunda-blue/bush_white_rose.png') }}" 
             alt="Botanical Bush" 
             class="absolute -bottom-8 -left-6 sm:-left-10 w-32 sm:w-44 pointer-events-none z-20 opacity-95 animation-flora-sway-left filter drop-shadow-2xl">
        <img src="{{ asset('assets/templates/sunda-blue/bush_white_rose.png') }}" 
             alt="Botanical Bush" 
             class="absolute -bottom-8 -right-6 sm:-right-10 w-32 sm:w-44 pointer-events-none z-20 opacity-95 animation-flora-sway-right filter drop-shadow-2xl">
    </div>
</div>
</section>
