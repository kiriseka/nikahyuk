{{-- ─── RUSTIC COUNTDOWN SECTION ────────────────────────────────── --}}
<section id="countdown" data-builder-section="countdown" class="relative py-16 px-6 text-center @if(!empty($isBuilder) && !$couple->hasSection('countdown')) builder-section-hidden @endif" data-aos="fade-up" x-data="countdownTimer('{{ $couple->countdown_target_iso ?? ($couple->wedding_date ? $couple->wedding_date->format('Y-m-d\T08:00:00+07:00') : now()->addMonths(3)->format('Y-m-d\T08:00:00+07:00')) }}')">
    <div class="max-w-xl mx-auto bg-[#fdfbf7] rounded-3xl p-6 sm:p-8 border-2 border-dashed border-[#7c6043]/30 shadow-md">
        <p data-builder-section="countdown" data-builder-part="subtitle" class="text-xs uppercase tracking-[0.3em] text-[#7c6043] font-semibold mb-1">
            {{ $couple->getSectionSubtitle('countdown', 'Save The Date') }}
        </p>
        <h2 data-builder-section="countdown" data-builder-part="title" class="font-serif text-2xl sm:text-3xl text-[#5c4a35] italic mb-6">
            {{ $couple->getSectionTitle('countdown', 'Menuju Hari Bahagia') }}
        </h2>

        <div class="grid grid-cols-4 gap-2 sm:gap-4 max-w-md mx-auto">
            <div class="p-3 sm:p-4 rounded-2xl bg-[#f0e9dc] border border-[#7c6043]/20 shadow-xs flex flex-col items-center">
                <span class="font-serif text-2xl sm:text-4xl text-[#7c6043] font-bold" x-text="days">00</span>
                <span class="text-[10px] sm:text-xs uppercase tracking-widest text-[#5c4a35] font-sans mt-1">Hari</span>
            </div>
            <div class="p-3 sm:p-4 rounded-2xl bg-[#f0e9dc] border border-[#7c6043]/20 shadow-xs flex flex-col items-center">
                <span class="font-serif text-2xl sm:text-4xl text-[#7c6043] font-bold" x-text="hours">00</span>
                <span class="text-[10px] sm:text-xs uppercase tracking-widest text-[#5c4a35] font-sans mt-1">Jam</span>
            </div>
            <div class="p-3 sm:p-4 rounded-2xl bg-[#f0e9dc] border border-[#7c6043]/20 shadow-xs flex flex-col items-center">
                <span class="font-serif text-2xl sm:text-4xl text-[#7c6043] font-bold" x-text="minutes">00</span>
                <span class="text-[10px] sm:text-xs uppercase tracking-widest text-[#5c4a35] font-sans mt-1">Menit</span>
            </div>
            <div class="p-3 sm:p-4 rounded-2xl bg-[#f0e9dc] border border-[#7c6043]/20 shadow-xs flex flex-col items-center">
                <span class="font-serif text-2xl sm:text-4xl text-[#7c6043] font-bold" x-text="seconds">00</span>
                <span class="text-[10px] sm:text-xs uppercase tracking-widest text-[#5c4a35] font-sans mt-1">Detik</span>
            </div>
        </div>

        @if($couple->wedding_date)
        <p class="mt-6 text-xs sm:text-sm text-[#5c4a35] font-serif italic">
            {{ $couple->wedding_date->translatedFormat('l, d F Y') }}
        </p>
        @endif
    </div>
</section>
