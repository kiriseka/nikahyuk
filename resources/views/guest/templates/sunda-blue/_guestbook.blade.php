{{-- ─── BUKU TAMU & DOA RESTU / GUESTBOOK ──────────────────── --}}
<section id="wishes" class="relative py-20 px-6 overflow-hidden bg-[#637f94] text-white">
    <div class="relative z-10 max-w-xl mx-auto text-center">
        <p class="text-xs uppercase tracking-[0.25em] text-[#f2e8e8]/80 font-medium font-content mb-2">
            Doa &amp; Harapan
        </p>
        <h2 class="font-title text-4xl sm:text-5xl text-[#f2e8e8] mb-8 drop-shadow-md">
            {{ $couple->getSectionTitle('guestbook', 'Ucapan & Doa') }}
        </h2>

        <div class="p-6 sm:p-8 rounded-[40px] bg-[#f2e8e8] text-[#414e53] shadow-2xl border-2 border-[#414e53]/20 text-left">
            @livewire('guestbook-wall', ['couple' => $couple, 'prefillName' => $guestName])
        </div>
    </div>
</section>
