{{-- ─── BOHO TERRACOTTA RSVP SECTION ────────────────────────── --}}
<section id="rsvp" class="relative text-center" data-aos="fade-up" data-builder-section="rsvp" class="@if(!empty($isBuilder) && !$couple->hasSection('rsvp')) builder-section-hidden @endif">
    <div class="mb-8">
        <p class="text-xs uppercase tracking-[0.3em] text-[#c2410c] font-boho font-semibold mb-1">Konfirmasi</p>
        <h2 class="font-boho text-2xl sm:text-3xl text-[#291a15]">
            {{ $couple->getSectionTitle('rsvp', 'Konfirmasi Kehadiran (RSVP)') }}
        </h2>
        <div class="w-16 h-0.5 bg-[#c2410c]/40 mx-auto mt-2"></div>
        <p class="text-xs sm:text-sm text-[#785848] max-w-md mx-auto mt-3">
            Mohon konfirmasikan kehadiran Anda untuk membantu kami mempersiapkan jamuan terbaik.
        </p>
    </div>

    <div class="bt-card rounded-3xl p-6 sm:p-8 text-left relative max-w-lg mx-auto">
        @livewire('rsvp-form', ['couple' => $couple, 'prefillName' => $guestName])
    </div>
</section>
