{{-- ─── ROYAL EMERALD COUNTDOWN SECTION ────────────────────────── --}}
<section id="countdown" data-builder-section="countdown" class="re-manga-page w-full py-8 sm:py-12 flex flex-col justify-center items-center @if(!empty($isBuilder) && !$couple->hasSection('countdown')) builder-section-hidden @endif text-center">

    <div class="w-full max-w-md mx-auto re-card rounded-[2.5rem] p-6 sm:p-8 relative"
         x-data="{
             weddingDate: new Date('{{ $couple->wedding_date ? $couple->wedding_date->format('Y-m-d H:i:s') : now()->addMonths(3)->format('Y-m-d H:i:s') }}').getTime(),
             days: 0,
             hours: 0,
             minutes: 0,
             seconds: 0,
             isPast: false,
             init() {
                 this.updateTimer();
                 setInterval(() => this.updateTimer(), 1000);
             },
             updateTimer() {
                 const now = new Date().getTime();
                 const diff = this.weddingDate - now;
                 if (diff <= 0) {
                     this.isPast = true;
                     this.days = 0; this.hours = 0; this.minutes = 0; this.seconds = 0;
                     return;
                 }
                 this.days = Math.floor(diff / (1000 * 60 * 60 * 24));
                 this.hours = Math.floor((diff % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
                 this.minutes = Math.floor((diff % (1000 * 60 * 60)) / (1000 * 60));
                 this.seconds = Math.floor((diff % (1000 * 60)) / 1000);
             }
         }">

        {{-- Section Title --}}
        <h2 class="font-garamond text-2xl sm:text-3xl text-[#f9f6f0] font-normal mb-1"
            data-builder-section="countdown" data-builder-part="title">
            {{ $couple->getSectionTitle('countdown', 'Menuju Hari Bahagia') }}
        </h2>
        <p class="text-xs uppercase tracking-[0.25em] text-[#d4af37] font-garamond mb-6"
           data-builder-section="countdown" data-builder-part="subtitle">
            {{ $couple->getSectionSubtitle('countdown', 'Counting Down The Moments') }}
        </p>

        {{-- Countdown Boxes Grid --}}
        <div class="grid grid-cols-4 gap-2 sm:gap-3 mb-6">
            {{-- Days --}}
            <div class="p-3 sm:p-4 rounded-2xl bg-[#021511]/90 border border-[#d4af37]/30 shadow-inner flex flex-col items-center justify-center">
                <span class="font-garamond text-2xl sm:text-3xl font-bold text-[#fef08a]" x-text="days">0</span>
                <span class="text-[10px] uppercase tracking-wider text-[#8fa39e] font-garamond mt-1">Hari</span>
            </div>
            {{-- Hours --}}
            <div class="p-3 sm:p-4 rounded-2xl bg-[#021511]/90 border border-[#d4af37]/30 shadow-inner flex flex-col items-center justify-center">
                <span class="font-garamond text-2xl sm:text-3xl font-bold text-[#fef08a]" x-text="hours">0</span>
                <span class="text-[10px] uppercase tracking-wider text-[#8fa39e] font-garamond mt-1">Jam</span>
            </div>
            {{-- Minutes --}}
            <div class="p-3 sm:p-4 rounded-2xl bg-[#021511]/90 border border-[#d4af37]/30 shadow-inner flex flex-col items-center justify-center">
                <span class="font-garamond text-2xl sm:text-3xl font-bold text-[#fef08a]" x-text="minutes">0</span>
                <span class="text-[10px] uppercase tracking-wider text-[#8fa39e] font-garamond mt-1">Menit</span>
            </div>
            {{-- Seconds --}}
            <div class="p-3 sm:p-4 rounded-2xl bg-[#021511]/90 border border-[#d4af37]/30 shadow-inner flex flex-col items-center justify-center">
                <span class="font-garamond text-2xl sm:text-3xl font-bold text-[#fef08a]" x-text="seconds">0</span>
                <span class="text-[10px] uppercase tracking-wider text-[#8fa39e] font-garamond mt-1">Detik</span>
            </div>
        </div>

        {{-- Add to Google Calendar CTA --}}
        @if($couple->wedding_date)
        @php
            $calTitle = urlencode("Pernikahan " . $couple->bride_name . " & " . $couple->groom_name);
            $calDate = $couple->wedding_date->format('Ymd');
            $calDetails = urlencode("Undangan Pernikahan " . $couple->bride_name . " & " . $couple->groom_name . "\nVenue: " . ($couple->venue_name ?? ''));
            $calLocation = urlencode($couple->venue_name . " " . $couple->venue_address);
            $calUrl = "https://calendar.google.com/calendar/render?action=TEMPLATE&text={$calTitle}&dates={$calDate}T010000Z/{$calDate}T130000Z&details={$calDetails}&location={$calLocation}";
        @endphp
        <div class="pt-2">
            <a href="{{ $calUrl }}" target="_blank" rel="noopener"
               class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full font-garamond font-semibold text-xs text-[#021511] bg-gradient-to-r from-[#d4af37] via-[#fef08a] to-[#d4af37] hover:brightness-110 shadow-lg transition-transform hover:scale-105">
                <svg class="w-4 h-4 text-[#021511]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
                <span class="tracking-wider uppercase">Simpan ke Google Calendar</span>
            </a>
        </div>
        @endif

    </div>

</section>
