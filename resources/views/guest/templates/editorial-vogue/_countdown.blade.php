<section id="countdown" data-builder-section="countdown" class="relative @if(!empty($isBuilder) && !$couple->hasSection('countdown')) builder-section-hidden @endif" data-aos="fade-up" x-data="countdownTimer('{{ $couple->countdown_target_iso ?? ($couple->wedding_date ? $couple->wedding_date->format('Y-m-d\T08:00:00+07:00') : now()->addMonths(3)->format('Y-m-d\T08:00:00+07:00')) }}')">
    <div class="ev-card p-6 sm:p-8 text-center relative overflow-hidden">
        <p class="text-xs uppercase tracking-[0.35em] text-[#e2d9cc] font-cinzel font-semibold mb-1">
            {{ $couple->getSectionTitle('countdown', 'Countdown') }}
        </p>
        <h2 class="font-editorial text-3xl sm:text-4xl text-[#f4f4f5] tracking-wide mb-6">Counting Down to The Big Day</h2>

        <div class="grid grid-cols-4 gap-2 sm:gap-4 max-w-md mx-auto">
            {{-- Days --}}
            <div class="p-3 sm:p-4 bg-[#0a0a0a] border border-[#e2d9cc]/30 shadow-inner flex flex-col items-center">
                <span class="font-editorial text-3xl sm:text-4xl text-[#e2d9cc] font-bold" x-text="days">00</span>
                <span class="text-[9px] sm:text-[10px] uppercase tracking-[0.25em] text-[#a1a1aa] font-cinzel mt-1">Days</span>
            </div>

            {{-- Hours --}}
            <div class="p-3 sm:p-4 bg-[#0a0a0a] border border-[#e2d9cc]/30 shadow-inner flex flex-col items-center">
                <span class="font-editorial text-3xl sm:text-4xl text-[#e2d9cc] font-bold" x-text="hours">00</span>
                <span class="text-[9px] sm:text-[10px] uppercase tracking-[0.25em] text-[#a1a1aa] font-cinzel mt-1">Hours</span>
            </div>

            {{-- Minutes --}}
            <div class="p-3 sm:p-4 bg-[#0a0a0a] border border-[#e2d9cc]/30 shadow-inner flex flex-col items-center">
                <span class="font-editorial text-3xl sm:text-4xl text-[#e2d9cc] font-bold" x-text="minutes">00</span>
                <span class="text-[9px] sm:text-[10px] uppercase tracking-[0.25em] text-[#a1a1aa] font-cinzel mt-1">Mins</span>
            </div>

            {{-- Seconds --}}
            <div class="p-3 sm:p-4 bg-[#0a0a0a] border border-[#e2d9cc]/30 shadow-inner flex flex-col items-center">
                <span class="font-editorial text-3xl sm:text-4xl text-[#e2d9cc] font-bold" x-text="seconds">00</span>
                <span class="text-[9px] sm:text-[10px] uppercase tracking-[0.25em] text-[#a1a1aa] font-cinzel mt-1">Secs</span>
            </div>
        </div>

        @if($couple->wedding_date)
        <p class="mt-6 text-xs text-[#a1a1aa] font-cinzel tracking-[0.2em] uppercase">
            {{ $couple->wedding_date->translatedFormat('l, d F Y') }}
        </p>
        @endif
    </div>
</section>
