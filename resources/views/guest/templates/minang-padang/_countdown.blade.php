<section id="countdown" data-builder-section="countdown" class="mp-section @if(!empty($isBuilder) && !$couple->hasSection('countdown')) builder-section-hidden @endif" data-aos="fade-up" x-data="countdownTimer('{{ $couple->countdown_target_iso ?? ($couple->wedding_date ? $couple->wedding_date->format('Y-m-d\T08:00:00+07:00') : now()->addMonths(3)->format('Y-m-d\T08:00:00+07:00')) }}')">
    <div class="mp-card rounded-3xl p-6 sm:p-8 text-center relative overflow-hidden">
        <p class="text-xs uppercase tracking-[0.3em] text-[#d4af37] font-cinzel font-semibold mb-1">
            {{ $couple->getSectionTitle('countdown', 'Hitung Mundur') }}
        </p>
        <h2 class="font-minang text-2xl sm:text-3xl text-[#fbf8f2] mb-6">Menuju Baralek Gadang</h2>

        <div class="grid grid-cols-4 gap-2 sm:gap-4 max-w-md mx-auto">
            {{-- Days --}}
            <div class="p-3 sm:p-4 rounded-2xl bg-[#200408]/90 border border-[#d4af37]/30 shadow-inner flex flex-col items-center">
                <span class="font-minang text-2xl sm:text-4xl text-[#d4af37] font-bold" x-text="days">00</span>
                <span class="text-[10px] sm:text-xs uppercase tracking-widest text-[#e2d1c3] font-cinzel mt-1">Hari</span>
            </div>

            {{-- Hours --}}
            <div class="p-3 sm:p-4 rounded-2xl bg-[#200408]/90 border border-[#d4af37]/30 shadow-inner flex flex-col items-center">
                <span class="font-minang text-2xl sm:text-4xl text-[#d4af37] font-bold" x-text="hours">00</span>
                <span class="text-[10px] sm:text-xs uppercase tracking-widest text-[#e2d1c3] font-cinzel mt-1">Jam</span>
            </div>

            {{-- Minutes --}}
            <div class="p-3 sm:p-4 rounded-2xl bg-[#200408]/90 border border-[#d4af37]/30 shadow-inner flex flex-col items-center">
                <span class="font-minang text-2xl sm:text-4xl text-[#d4af37] font-bold" x-text="minutes">00</span>
                <span class="text-[10px] sm:text-xs uppercase tracking-widest text-[#e2d1c3] font-cinzel mt-1">Menit</span>
            </div>

            {{-- Seconds --}}
            <div class="p-3 sm:p-4 rounded-2xl bg-[#200408]/90 border border-[#d4af37]/30 shadow-inner flex flex-col items-center">
                <span class="font-minang text-2xl sm:text-4xl text-[#d4af37] font-bold" x-text="seconds">00</span>
                <span class="text-[10px] sm:text-xs uppercase tracking-widest text-[#e2d1c3] font-cinzel mt-1">Detik</span>
            </div>
        </div>

        @if($couple->wedding_date)
        <p class="mt-6 text-xs sm:text-sm text-[#e2d1c3] font-cinzel">
            {{ $couple->wedding_date->translatedFormat('l, d F Y') }}
        </p>
        @endif
    </div>
</section>
