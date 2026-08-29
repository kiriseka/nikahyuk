{{-- ─── JAPANESE ZEN RSVP SECTION ────────────────────────── --}}
<section id="rsvp" class="relative text-center" data-aos="fade-up" data-builder-section="rsvp" class="@if(!empty($isBuilder) && !$couple->hasSection('rsvp')) builder-section-hidden @endif">
    <div class="mb-8">
        <p class="text-xs uppercase tracking-[0.3em] text-[#db7093] font-zen font-semibold mb-1">Konfirmasi</p>
        <h2 class="font-zen text-2xl sm:text-3xl text-[#1e293b]">
            {{ $couple->getSectionTitle('rsvp', 'Konfirmasi Kehadiran (RSVP)') }}
        </h2>
        <div class="w-16 h-0.5 bg-[#db7093]/40 mx-auto mt-2"></div>
        <p class="text-xs sm:text-sm text-[#64748b] max-w-md mx-auto mt-3">
            Mohon konfirmasikan kehadiran Anda untuk membantu kami mempersiapkan jamuan terbaik.
        </p>
    </div>

    <div class="jz-card rounded-3xl p-6 sm:p-8 text-left relative max-w-lg mx-auto">
        @livewire('rsvp-form', ['couple' => $couple, 'prefillName' => $guestName])
    </div>
</section>
