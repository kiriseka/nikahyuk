{{-- ─── MINANG PADANG GUESTBOOK SECTION ────────────────────────── --}}
<section id="guestbook" class="mp-section" data-aos="fade-up" data-builder-section="guestbook" class="@if(!empty($isBuilder) && !$couple->hasSection('guestbook')) builder-section-hidden @endif">
    <div class="mp-section-header">
        <p class="text-xs uppercase tracking-[0.3em] text-[#d4af37] font-cinzel font-semibold mb-1">Ucapan &amp; Doa</p>
        <h2 class="font-minang text-2xl sm:text-3xl text-[#fbf8f2]">
            {{ $couple->getSectionTitle('guestbook', 'Buku Tamu & Doa Restu') }}
        </h2>
        <div class="w-16 h-0.5 bg-[#d4af37]/50 mx-auto mt-2"></div>
        <p class="text-xs sm:text-sm text-[#e2d1c3] max-w-md mx-auto mt-3">
            Tinggalkan pesan hangat, doa, dan restu untuk kedua mempelai.
        </p>
    </div>

    <div class="mp-card rounded-3xl p-6 sm:p-8 text-left relative max-w-lg mx-auto">
        @livewire('guestbook-wall', ['couple' => $couple, 'prefillName' => $guestName])
    </div>
</section>
