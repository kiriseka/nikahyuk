{{-- ─── EMERALD BOTANICAL RSVP SECTION ────────────────────────── --}}
<section id="rsvp" class="relative text-center" data-aos="fade-up" data-builder-section="rsvp" class="@if(!empty($isBuilder) && !$couple->hasSection('rsvp')) builder-section-hidden @endif">
    <div class="mb-8">
        <p class="text-xs uppercase tracking-[0.3em] text-[#d4af37] font-serif font-semibold mb-1">Konfirmasi</p>
        <h2 class="font-serif text-2xl sm:text-3xl text-[#f8fafc]">
            {{ $couple->getSectionTitle('rsvp', 'Konfirmasi Kehadiran (RSVP)') }}
        </h2>
        <div class="w-16 h-0.5 bg-[#d4af37]/50 mx-auto mt-2"></div>
        <p class="text-xs sm:text-sm text-[#cbd5e1] max-w-md mx-auto mt-3">
            Mohon konfirmasikan kehadiran Anda untuk membantu kami mempersiapkan jamuan terbaik.
        </p>
    </div>

    <div class="eb-card rounded-3xl p-6 sm:p-8 text-left relative max-w-lg mx-auto">
        @livewire('rsvp-form', ['couple' => $couple, 'prefillName' => $guestName])
    </div>
</section>
