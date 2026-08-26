@if($couple->hasSection('countdown') && $couple->wedding_date)
<section class="py-12 px-6" style="background-color: var(--c-secondary, #f8f6f2);">
    <div class="max-w-xl mx-auto text-center"
         x-data="{
            targetDate: new Date('{{ $couple->countdown_target_iso ?? $couple->wedding_date->format('Y-m-d\T08:00:00+07:00') }}').getTime(),
            days: '00',
            hours: '00',
            minutes: '00',
            seconds: '00',
            isPast: false,
            updateCountdown() {
                const diff = this.targetDate - Date.now();

                if (isNaN(diff) || diff <= 0) {
                    this.isPast = true;
                    this.days = '00';
                    this.hours = '00';
                    this.minutes = '00';
                    this.seconds = '00';
                    return;
                }

                const d = Math.floor(diff / (1000 * 60 * 60 * 24));
                const h = Math.floor((diff % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
                const m = Math.floor((diff % (1000 * 60 * 60)) / (1000 * 60));
                const s = Math.floor((diff % (1000 * 60)) / 1000);

                this.days = d < 10 ? '0' + d : String(d);
                this.hours = h < 10 ? '0' + h : String(h);
                this.minutes = m < 10 ? '0' + m : String(m);
                this.seconds = s < 10 ? '0' + s : String(s);
            },
            init() {
                this.updateCountdown();
                setInterval(() => this.updateCountdown(), 1000);
            }
         }">

        <p class="font-sans text-xs tracking-[0.3em] uppercase mb-2 opacity-70" style="color: var(--c-accent, #8b6f47);">
            {{ $couple->getSectionTitle('countdown', 'Hitung Mundur Hari Bahagia') }}
        </p>
        <div class="h-px w-10 mx-auto mb-6" style="background-color: var(--c-primary, #c9a87c);"></div>

        <div class="grid grid-cols-4 gap-2 sm:gap-4 max-w-md mx-auto">
            <div class="bg-white/80 backdrop-blur border border-stone-200/80 rounded-2xl p-3 sm:p-4 text-center shadow-xs">
                <span class="block font-invitation text-2xl sm:text-4xl font-bold" style="color: var(--c-primary, #c9a87c);" x-text="days">00</span>
                <span class="block text-[10px] sm:text-xs font-medium uppercase tracking-wider text-stone-500 mt-0.5">Hari</span>
            </div>
            <div class="bg-white/80 backdrop-blur border border-stone-200/80 rounded-2xl p-3 sm:p-4 text-center shadow-xs">
                <span class="block font-invitation text-2xl sm:text-4xl font-bold" style="color: var(--c-primary, #c9a87c);" x-text="hours">00</span>
                <span class="block text-[10px] sm:text-xs font-medium uppercase tracking-wider text-stone-500 mt-0.5">Jam</span>
            </div>
            <div class="bg-white/80 backdrop-blur border border-stone-200/80 rounded-2xl p-3 sm:p-4 text-center shadow-xs">
                <span class="block font-invitation text-2xl sm:text-4xl font-bold" style="color: var(--c-primary, #c9a87c);" x-text="minutes">00</span>
                <span class="block text-[10px] sm:text-xs font-medium uppercase tracking-wider text-stone-500 mt-0.5">Menit</span>
            </div>
            <div class="bg-white/80 backdrop-blur border border-stone-200/80 rounded-2xl p-3 sm:p-4 text-center shadow-xs">
                <span class="block font-invitation text-2xl sm:text-4xl font-bold" style="color: var(--c-primary, #c9a87c);" x-text="seconds">00</span>
                <span class="block text-[10px] sm:text-xs font-medium uppercase tracking-wider text-stone-500 mt-0.5">Detik</span>
            </div>
        </div>
    </div>
</section>
@endif
