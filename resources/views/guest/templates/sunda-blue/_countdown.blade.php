{{-- ─── HITUNG MUNDUR / COUNTDOWN ──────────────────────────── --}}
@php
    $targetDate = $couple->wedding_date ? $couple->wedding_date->format('Y-m-d H:i:s') : now()->addDays(30)->format('Y-m-d H:i:s');
@endphp

<section id="countdown" class="relative py-20 px-6 overflow-hidden bg-gradient-to-b from-[#354a59] via-[#2a3c48] to-[#354a59] text-white">
    {{-- Background Megamendung Clouds for 3D Depth --}}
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

        {{-- Siger Sunda Motif with AOS --}}
        <div class="flex justify-center mb-2" data-aos="zoom-in">
            <svg class="w-14 h-7 text-[#f5e6a3] filter drop-shadow-md" viewBox="0 0 100 45" fill="currentColor">
                <path d="M50 0 L58 18 L68 10 L64 26 L76 20 L70 34 L85 30 L74 42 L50 36 L26 42 L15 30 L30 34 L24 20 L36 26 L32 10 L42 18 Z" opacity="0.95"/>
                <circle cx="50" cy="10" r="3" fill="#ffffff"/>
            </svg>
        </div>

        <p class="text-xs uppercase tracking-[0.3em] text-[#f5e6a3] font-serif-royal font-semibold mb-2"
           data-aos="fade-up" data-aos-delay="100">
            Menuju Hari Bahagia
        </p>
        <h2 class="font-title text-4xl sm:text-5xl text-[#fbf7f4] mb-4 drop-shadow-md"
            data-aos="fade-up" data-aos-delay="150">
            {{ $couple->getSectionTitle('countdown', 'Hitung Mundur') }}
        </h2>

        @if($couple->wedding_date)
        <p class="font-content text-sm sm:text-base text-white/90 font-medium mb-8"
           data-aos="fade-up" data-aos-delay="200">
            {{ $couple->wedding_date->translatedFormat('l, d F Y') }}
        </p>
        @endif

        {{-- 4-Col Luxury Countdown Badges with Staggered AOS & 3D Tilt --}}
        <div class="grid grid-cols-4 gap-2.5 sm:gap-4 max-w-md mx-auto mb-8"
             data-parallax-3d="card"
             data-tilt-3d>
            <div class="p-3 sm:p-4 rounded-2xl bg-gradient-to-b from-[#354a59] to-[#22323d] border-2 border-[#d4af37]/50 text-center shadow-xl backdrop-blur-md transition-all duration-300 hover:border-[#f5e6a3] hover:scale-105"
                 data-aos="zoom-in" data-aos-delay="250">
                <span class="block font-serif-royal font-bold text-2xl sm:text-3xl text-[#f5e6a3] leading-none drop-shadow-sm" x-text="days">00</span>
                <span class="block font-content text-[10px] sm:text-xs uppercase tracking-wider font-semibold text-white/80 mt-2">Hari</span>
            </div>
            <div class="p-3 sm:p-4 rounded-2xl bg-gradient-to-b from-[#354a59] to-[#22323d] border-2 border-[#d4af37]/50 text-center shadow-xl backdrop-blur-md transition-all duration-300 hover:border-[#f5e6a3] hover:scale-105"
                 data-aos="zoom-in" data-aos-delay="300">
                <span class="block font-serif-royal font-bold text-2xl sm:text-3xl text-[#f5e6a3] leading-none drop-shadow-sm" x-text="hours">00</span>
                <span class="block font-content text-[10px] sm:text-xs uppercase tracking-wider font-semibold text-white/80 mt-2">Jam</span>
            </div>
            <div class="p-3 sm:p-4 rounded-2xl bg-gradient-to-b from-[#354a59] to-[#22323d] border-2 border-[#d4af37]/50 text-center shadow-xl backdrop-blur-md transition-all duration-300 hover:border-[#f5e6a3] hover:scale-105"
                 data-aos="zoom-in" data-aos-delay="350">
                <span class="block font-serif-royal font-bold text-2xl sm:text-3xl text-[#f5e6a3] leading-none drop-shadow-sm" x-text="minutes">00</span>
                <span class="block font-content text-[10px] sm:text-xs uppercase tracking-wider font-semibold text-white/80 mt-2">Menit</span>
            </div>
            <div class="p-3 sm:p-4 rounded-2xl bg-gradient-to-b from-[#354a59] to-[#22323d] border-2 border-[#d4af37]/50 text-center shadow-xl backdrop-blur-md transition-all duration-300 hover:border-[#f5e6a3] hover:scale-105"
                 data-aos="zoom-in" data-aos-delay="400">
                <span class="block font-serif-royal font-bold text-2xl sm:text-3xl text-[#f5e6a3] leading-none drop-shadow-sm animate-pulse" x-text="seconds">00</span>
                <span class="block font-content text-[10px] sm:text-xs uppercase tracking-wider font-semibold text-white/80 mt-2">Detik</span>
            </div>
        </div>

        {{-- Add to Google Calendar Action Button --}}
        @if($couple->wedding_date)
        @php
            $calTitle = urlencode("Pernikahan {$couple->bride_name} & {$couple->groom_name}");
            $calDetails = urlencode("Undangan Pernikahan {$couple->bride_name} & {$couple->groom_name}. Informasi: " . route('invite.show', $couple));
            $calStart = $couple->wedding_date->format('Ymd\THis\Z');
            $calEnd = $couple->wedding_date->addHours(4)->format('Ymd\THis\Z');
            $calLocation = urlencode($couple->venue_name . ', ' . $couple->venue_address);
            $googleCalUrl = "https://calendar.google.com/calendar/render?action=TEMPLATE&text={$calTitle}&dates={$calStart}/{$calEnd}&details={$calDetails}&location={$calLocation}";
        @endphp
        <div data-aos="fade-up" data-aos-delay="450">
            <a href="{{ $googleCalUrl }}" target="_blank" rel="noopener"
               class="inline-flex items-center gap-2 px-6 py-3 rounded-2xl bg-gradient-to-r from-[#f7e7a9] via-[#d4af37] to-[#caa02b] hover:from-white hover:to-[#f5e6a3] text-[#22323d] text-xs font-content font-bold transition-all transform hover:scale-105 shadow-xl border border-[#fff2b2]/40 gold-aura-pulse">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
                <span>Simpan ke Google Calendar</span>
            </a>
        </div>
        @endif
    </div>
</section>
