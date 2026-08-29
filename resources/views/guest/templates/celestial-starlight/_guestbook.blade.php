{{-- ─── CELESTIAL STARLIGHT GUESTBOOK SECTION ────────────────────────── --}}
<section id="guestbook" class="relative text-center" data-aos="fade-up" data-builder-section="guestbook" class="@if(!empty($isBuilder) && !$couple->hasSection('guestbook')) builder-section-hidden @endif">
    <div class="mb-8">
        <p class="text-xs uppercase tracking-[0.3em] text-[#fde047] font-celestial font-semibold mb-1">Doa &amp; Harapan</p>
        <h2 class="font-celestial text-2xl sm:text-3xl text-[#f1f5f9]">
            {{ $couple->getSectionTitle('guestbook', 'Buku Tamu & Doa Restu') }}
        </h2>
        <div class="w-16 h-0.5 bg-[#fde047]/50 mx-auto mt-2"></div>
        <p class="text-xs sm:text-sm text-[#94a3b8] max-w-md mx-auto mt-3">
            Tinggalkan pesan hangat, doa, dan restu untuk kedua mempelai.
        </p>
    </div>

    <div class="cs-card rounded-3xl p-6 sm:p-8 text-left relative max-w-lg mx-auto">
        @livewire('guestbook-wall', ['couple' => $couple, 'prefillName' => $guestName])
    </div>
</section>
