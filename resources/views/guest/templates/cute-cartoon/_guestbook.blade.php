{{-- ─── CUTE CARTOON GUESTBOOK SECTION ────────────────────────── --}}
<section id="guestbook" class="relative text-center" data-aos="fade-up" data-builder-section="guestbook" class="@if(!empty($isBuilder) && !$couple->hasSection('guestbook')) builder-section-hidden @endif">
    <div class="mb-8">
        <p class="text-xs uppercase tracking-wider text-[#f472b6] font-fredoka font-bold mb-1">Pesan Manis</p>
        <h2 class="font-pacifico text-2xl sm:text-3xl text-[#1e293b]">
            {{ $couple->getSectionTitle('guestbook', 'Buku Tamu & Ucapan Doa') }}
        </h2>
        <div class="w-16 h-1 bg-[#f472b6]/40 rounded-full mx-auto mt-2"></div>
        <p class="text-xs sm:text-sm text-[#64748b] max-w-md mx-auto mt-3 font-fredoka">
            Tuliskan harapan, ucapan manis, dan doa untuk kedua mempelai di sini yuk!
        </p>
    </div>

    <div class="cc-card p-6 sm:p-8 text-left relative max-w-lg mx-auto">
        @livewire('guestbook-wall', ['couple' => $couple, 'prefillName' => $guestName])
    </div>
</section>
