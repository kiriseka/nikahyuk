<section id="countdown" data-builder-section="countdown" class="relative @if(!empty($isBuilder) && !$couple->hasSection('countdown')) builder-section-hidden @endif" data-aos="fade-up" x-data="countdownTimer('{{ $couple->countdown_target_iso ?? ($couple->wedding_date ? $couple->wedding_date->format('Y-m-d\T08:00:00+07:00') : now()->addMonths(3)->format('Y-m-d\T08:00:00+07:00')) }}')">
    <div class="jz-card rounded-3xl p-6 sm:p-8 text-center relative overflow-hidden">
        <p class="text-xs uppercase tracking-[0.3em] text-[#db7093] font-zen font-semibold mb-1">
            {{ $couple->getSectionTitle('countdown', 'Hitung Mundur') }}
        </p>
        <h2 class="font-zen text-2xl sm:text-3xl text-[#1e293b] mb-6">Menuju Hari Bahagia</h2>

        <div class="grid grid-cols-4 gap-2 sm:gap-4 max-w-md mx-auto">
            {{-- Days --}}
            <div class="p-3 sm:p-4 rounded-2xl bg-white/90 border border-[#db7093]/30 shadow-sm flex flex-col items-center">
                <span class="font-zen text-2xl sm:text-4xl text-[#db7093] font-bold" x-text="days">00</span>
                <span class="text-[10px] sm:text-xs uppercase tracking-widest text-[#64748b] font-sans mt-1">Hari</span>
            </div>

            {{-- Hours --}}
            <div class="p-3 sm:p-4 rounded-2xl bg-white/90 border border-[#db7093]/30 shadow-sm flex flex-col items-center">
                <span class="font-zen text-2xl sm:text-4xl text-[#db7093] font-bold" x-text="hours">00</span>
                <span class="text-[10px] sm:text-xs uppercase tracking-widest text-[#64748b] font-sans mt-1">Jam</span>
            </div>

            {{-- Minutes --}}
            <div class="p-3 sm:p-4 rounded-2xl bg-white/90 border border-[#db7093]/30 shadow-sm flex flex-col items-center">
                <span class="font-zen text-2xl sm:text-4xl text-[#db7093] font-bold" x-text="minutes">00</span>
                <span class="text-[10px] sm:text-xs uppercase tracking-widest text-[#64748b] font-sans mt-1">Menit</span>
            </div>

            {{-- Seconds --}}
            <div class="p-3 sm:p-4 rounded-2xl bg-white/90 border border-[#db7093]/30 shadow-sm flex flex-col items-center">
                <span class="font-zen text-2xl sm:text-4xl text-[#db7093] font-bold" x-text="seconds">00</span>
                <span class="text-[10px] sm:text-xs uppercase tracking-widest text-[#64748b] font-sans mt-1">Detik</span>
            </div>
        </div>

        @if($couple->wedding_date)
        <p class="mt-6 text-xs sm:text-sm text-[#64748b] font-sans">
            {{ $couple->wedding_date->translatedFormat('l, d F Y') }}
        </p>
        @endif
    </div>
</section>
