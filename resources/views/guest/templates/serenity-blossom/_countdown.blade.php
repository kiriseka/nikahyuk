{{-- ─── COUNTDOWN TIMER SECTION ──────────────────────────────── --}}
@if(!empty($isBuilder) || ($couple->wedding_date && $couple->hasSection('countdown')))
<section id="countdown" data-builder-section="countdown" class="relative py-20 px-6 overflow-hidden @if(!empty($isBuilder) && !$couple->hasSection('countdown')) builder-section-hidden @endif">
    <div class="max-w-xl mx-auto text-center relative z-10"
         x-data="countdownTimer('{{ $couple->countdown_target_iso ?? ($couple->wedding_date ? $couple->wedding_date->format('Y-m-d\T08:00:00+07:00') : now()->addMonths(3)->format('Y-m-d\T08:00:00+07:00')) }}')">
        
        {{-- Section Subtitle & Title --}}
        <div data-aos="fade-down" data-aos-duration="1000">
            <p data-builder-section="countdown" data-builder-part="subtitle" class="text-xs uppercase tracking-[0.3em] text-[#d87a88] font-semibold mb-2">
                {{ $couple->getSectionSubtitle('countdown', 'Menghitung Hari') }}
            </p>
            <h2 data-builder-section="countdown" data-builder-part="title" class="font-script text-4xl sm:text-5xl text-[#223547] mb-8">
                {{ $couple->getSectionTitle('countdown', 'Hari Bahagia') }}
            </h2>
        </div>

        {{-- Countdown Units Cards --}}
        <div data-aos="zoom-in" data-aos-duration="1200"
             class="grid grid-cols-4 gap-2.5 sm:gap-4 max-w-md mx-auto">
            
            {{-- Days --}}
            <div class="bg-white/85 backdrop-blur-md border border-pink-100/90 rounded-2xl sm:rounded-3xl p-3 sm:p-5 shadow-lg shadow-pink-900/5 flex flex-col items-center">
                <span class="font-serif text-2xl sm:text-4xl font-bold text-[#223547]" x-text="days">0</span>
                <span class="text-[10px] sm:text-xs text-[#d87a88] uppercase tracking-wider font-semibold mt-1">Hari</span>
            </div>

            {{-- Hours --}}
            <div class="bg-white/85 backdrop-blur-md border border-pink-100/90 rounded-2xl sm:rounded-3xl p-3 sm:p-5 shadow-lg shadow-pink-900/5 flex flex-col items-center">
                <span class="font-serif text-2xl sm:text-4xl font-bold text-[#223547]" x-text="hours">0</span>
                <span class="text-[10px] sm:text-xs text-[#d87a88] uppercase tracking-wider font-semibold mt-1">Jam</span>
            </div>

            {{-- Minutes --}}
            <div class="bg-white/85 backdrop-blur-md border border-sky-100/90 rounded-2xl sm:rounded-3xl p-3 sm:p-5 shadow-lg shadow-sky-900/5 flex flex-col items-center">
                <span class="font-serif text-2xl sm:text-4xl font-bold text-[#223547]" x-text="minutes">0</span>
                <span class="text-[10px] sm:text-xs text-[#537a99] uppercase tracking-wider font-semibold mt-1">Menit</span>
            </div>

            {{-- Seconds --}}
            <div class="bg-white/85 backdrop-blur-md border border-sky-100/90 rounded-2xl sm:rounded-3xl p-3 sm:p-5 shadow-lg shadow-sky-900/5 flex flex-col items-center">
                <span class="font-serif text-2xl sm:text-4xl font-bold text-[#223547]" x-text="seconds">0</span>
                <span class="text-[10px] sm:text-xs text-[#537a99] uppercase tracking-wider font-semibold mt-1">Detik</span>
            </div>

        </div>

        {{-- Save to Google Calendar Button --}}
        <div data-aos="fade-up" data-aos-delay="200" class="mt-8">
            <a href="https://calendar.google.com/calendar/render?action=TEMPLATE&text={{ urlencode('Pernikahan ' . ($couple->bride_nickname ?? $couple->bride_name) . ' & ' . ($couple->groom_nickname ?? $couple->groom_name)) }}&dates={{ $couple->wedding_date->format('Ymd') }}T020000Z/{{ $couple->wedding_date->format('Ymd') }}T140000Z&details={{ urlencode('Undangan Pernikahan ' . $couple->bride_name . ' & ' . $couple->groom_name) }}&location={{ urlencode($couple->venue_name . ' ' . $couple->venue_address) }}"
               target="_blank" rel="noopener"
               class="inline-flex items-center gap-2 px-6 py-3 rounded-full bg-white/90 hover:bg-white border border-pink-200/80 text-[#223547] text-xs font-semibold shadow-md hover:shadow-lg transition-all duration-300 hover:scale-105">
                <svg class="w-4 h-4 text-[#d87a88]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
                <span>Simpan ke Google Calendar</span>
            </a>
        </div>

    </div>
</section>
@endif
