<section class="py-20 px-6" style="background-color: var(--c-secondary);" id="rsvp">
    <div class="max-w-md mx-auto text-center">
        <p class="font-sans text-xs tracking-[0.3em] uppercase mb-4 opacity-60" style="color: var(--c-accent);">RSVP</p>
        <div class="h-px w-12 mx-auto mb-4" style="background-color: var(--c-primary);"></div>
        <p class="font-invitation text-base italic mb-10 opacity-70" style="color: var(--c-accent);">
            Mohon konfirmasi kehadiran Anda sebelum {{ $couple->wedding_date?->subDays(7)->translatedFormat('d F Y') ?? '7 hari sebelum acara' }}.
        </p>

        @livewire('rsvp-form', ['couple' => $couple, 'prefillName' => $guestName])
    </div>
</section>
