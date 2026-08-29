{{-- ─── CYBER NEON GUESTBOOK SECTION ────────────────────────── --}}
<section id="guestbook" class="relative text-center" data-aos="fade-up" data-builder-section="guestbook" class="@if(!empty($isBuilder) && !$couple->hasSection('guestbook')) builder-section-hidden @endif">
    <div class="mb-8">
        <p class="text-xs uppercase tracking-[0.3em] text-[#06b6d4] font-cyber font-bold mb-1">Pesan &amp; Doa</p>
        <h2 class="font-syne text-2xl sm:text-3xl text-[#f8fafc] font-bold">
            {{ $couple->getSectionTitle('guestbook', 'Buku Tamu & Doa Restu') }}
        </h2>
        <div class="w-16 h-0.5 bg-[#ec4899]/60 mx-auto mt-2"></div>
        <p class="text-xs sm:text-sm text-[#94a3b8] max-w-md mx-auto mt-3 font-sans">
            Tinggalkan pesan hangat, doa, dan restu untuk kedua mempelai.
        </p>
    </div>

    <div class="cn-card rounded-3xl p-6 sm:p-8 text-left relative max-w-lg mx-auto">
        @livewire('guestbook-wall', ['couple' => $couple, 'prefillName' => $guestName])
    </div>
</section>
