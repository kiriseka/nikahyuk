{{-- ─── HITUNG MUNDUR / COUNTDOWN ──────────────────────────── --}}
@php
    $targetDate = $couple->wedding_date ? $couple->wedding_date->format('Y-m-d H:i:s') : now()->addDays(30)->format('Y-m-d H:i:s');
@endphp

<section id="countdown" class="relative py-20 px-6 overflow-hidden bg-[#637f94] text-white">
    <div class="relative z-10 max-w-xl mx-auto text-center"
         x-data="{
             target: new Date('{{ $targetDate }}').getTime(),
             days: '00',
             hours: '00',
             minutes: '00',
             seconds: '00',
             isFinished: false,
             init() {
                 this.update();
                 setInterval(() => this.update(), 1000);
             },
             update() {
                 const now = new Date().getTime();
                 const diff = this.target - now;
                 if (diff <= 0) {
                     this.isFinished = true;
                     this.days = '00'; this.hours = '00'; this.minutes = '00'; this.seconds = '00';
                     return;
                 }
                 this.days = String(Math.floor(diff / (1000 * 60 * 60 * 24))).padStart(2, '0');
                 this.hours = String(Math.floor((diff % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60))).padStart(2, '0');
                 this.minutes = String(Math.floor((diff % (1000 * 60 * 60)) / (1000 * 60))).padStart(2, '0');
                 this.seconds = String(Math.floor((diff % (1000 * 60)) / 1000)).padStart(2, '0');
             }
         }">

        <p class="text-xs uppercase tracking-[0.25em] text-[#f2e8e8]/80 font-medium font-content mb-2">
            Menuju Hari Bahagia
        </p>
        <h2 class="font-title text-4xl sm:text-5xl text-[#f2e8e8] mb-8 drop-shadow-md">
            {{ $couple->getSectionTitle('countdown', 'Hitung Mundur') }}
        </h2>

        @if($couple->wedding_date)
        <p class="font-content text-sm sm:text-base text-[#f2e8e8]/90 font-medium mb-8">
            {{ $couple->wedding_date->translatedFormat('l, d F Y') }}
        </p>
        @endif

        {{-- 4-Col Countdown Badges --}}
        <div class="grid grid-cols-4 gap-3 sm:gap-4 max-w-md mx-auto mb-8">
            <div class="p-3 sm:p-4 rounded-2xl bg-[#f2e8e8] border-2 border-[#414e53] text-[#414e53] shadow-lg">
                <span class="block font-content font-bold text-2xl sm:text-3xl leading-none" x-text="days">00</span>
                <span class="block font-content text-[11px] uppercase tracking-wider font-semibold text-[#637f94] mt-1.5">Hari</span>
            </div>
            <div class="p-3 sm:p-4 rounded-2xl bg-[#f2e8e8] border-2 border-[#414e53] text-[#414e53] shadow-lg">
                <span class="block font-content font-bold text-2xl sm:text-3xl leading-none" x-text="hours">00</span>
                <span class="block font-content text-[11px] uppercase tracking-wider font-semibold text-[#637f94] mt-1.5">Jam</span>
            </div>
            <div class="p-3 sm:p-4 rounded-2xl bg-[#f2e8e8] border-2 border-[#414e53] text-[#414e53] shadow-lg">
                <span class="block font-content font-bold text-2xl sm:text-3xl leading-none" x-text="minutes">00</span>
                <span class="block font-content text-[11px] uppercase tracking-wider font-semibold text-[#637f94] mt-1.5">Menit</span>
            </div>
            <div class="p-3 sm:p-4 rounded-2xl bg-[#f2e8e8] border-2 border-[#414e53] text-[#414e53] shadow-lg">
                <span class="block font-content font-bold text-2xl sm:text-3xl leading-none" x-text="seconds">00</span>
                <span class="block font-content text-[11px] uppercase tracking-wider font-semibold text-[#637f94] mt-1.5">Detik</span>
            </div>
        </div>

        {{-- Add to Calendar Link --}}
        @if($couple->wedding_date)
        @php
            $calTitle = urlencode("Pernikahan {$couple->bride_name} & {$couple->groom_name}");
            $calDetails = urlencode("Undangan Pernikahan {$couple->bride_name} & {$couple->groom_name}. Informasi: " . route('invite.show', $couple));
            $calStart = $couple->wedding_date->format('Ymd\THis\Z');
            $calEnd = $couple->wedding_date->addHours(4)->format('Ymd\THis\Z');
            $calLocation = urlencode($couple->venue_name . ', ' . $couple->venue_address);
            $googleCalUrl = "https://calendar.google.com/calendar/render?action=TEMPLATE&text={$calTitle}&dates={$calStart}/{$calEnd}&details={$calDetails}&location={$calLocation}";
        @endphp
        <a href="{{ $googleCalUrl }}" target="_blank" rel="noopener"
           class="inline-flex items-center gap-2 px-6 py-3 rounded-xl bg-[#414e53] hover:bg-[#2d3748] text-[#f2e8e8] text-xs font-content font-semibold transition-all transform hover:scale-105 shadow-md">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
            </svg>
            <span>Simpan ke Google Calendar</span>
        </a>
        @endif
    </div>
</section>
