{{-- ─── JAVANESE KERATON GUESTBOOK SECTION ────────────────────────── --}}
<section id="guestbook" class="relative text-center" data-aos="fade-up" data-builder-section="guestbook" class="@if(!empty($isBuilder) && !$couple->hasSection('guestbook')) builder-section-hidden @endif">
    <div class="mb-8">
        <p class="text-xs uppercase tracking-[0.3em] text-[#e5c158] font-cinzel font-semibold mb-1">Ucapan &amp; Doa</p>
        <h2 class="font-royal text-2xl sm:text-3xl text-[#faf6f0]">
            {{ $couple->getSectionTitle('guestbook', 'Buku Tamu & Doa Restu') }}
        </h2>
        <div class="w-16 h-0.5 bg-[#e5c158]/50 mx-auto mt-2"></div>
        <p class="text-xs sm:text-sm text-[#c4b59d] max-w-md mx-auto mt-3">
            Tinggalkan pesan hangat, doa, dan restu untuk kedua mempelai.
        </p>
    </div>

    <div class="jk-card rounded-3xl p-6 sm:p-8 text-left relative max-w-lg mx-auto">
        @livewire('guestbook-wall', ['couple' => $couple, 'prefillName' => $guestName])
    </div>
</section>
