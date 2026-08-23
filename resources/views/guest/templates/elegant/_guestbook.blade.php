<section class="py-20 px-6" id="guestbook">
    <div class="max-w-xl mx-auto text-center">
        <p class="font-sans text-xs tracking-[0.3em] uppercase mb-4 opacity-60" style="color: var(--c-accent);">Ucapan & Doa</p>
        <div class="h-px w-12 mx-auto mb-12" style="background-color: var(--c-primary);"></div>

        @livewire('guestbook-wall', ['couple' => $couple, 'prefillName' => $guestName])
    </div>
</section>
