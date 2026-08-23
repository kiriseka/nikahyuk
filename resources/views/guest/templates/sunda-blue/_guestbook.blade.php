{{-- ─── BUKU TAMU & DOA RESTU / GUESTBOOK ──────────────────── --}}
<section id="wishes" class="relative py-20 px-6 overflow-hidden bg-gradient-to-b from-[#526f84] via-[#466377] to-[#526f84] text-white">
    <div class="relative z-10 max-w-xl mx-auto text-center">
        
        {{-- Section Subtitle & Title --}}
        <p class="text-xs uppercase tracking-[0.3em] text-[#f5e6a3] font-serif-royal font-semibold mb-2">
            Doa &amp; Harapan
        </p>
        <h2 class="font-title text-4xl sm:text-5xl text-[#fbf7f4] mb-8 drop-shadow-md">
            {{ $couple->getSectionTitle('guestbook', 'Ucapan & Doa') }}
        </h2>

        {{-- Guestbook Card Container --}}
        <div class="p-6 sm:p-8 rounded-[36px] bg-[#fbf7f4] text-[#37474f] shadow-2xl border-2 border-[#d4af37]/40 text-left relative">
            
            {{-- Corner Flourishes --}}
            <div class="corner-flourish corner-flourish-tl text-[#d4af37]">
                <svg viewBox="0 0 40 40" fill="currentColor"><path d="M0 0 L40 0 L40 6 C20 6 6 20 6 40 L0 40 Z"/></svg>
            </div>
            <div class="corner-flourish corner-flourish-tr text-[#d4af37]">
                <svg viewBox="0 0 40 40" fill="currentColor"><path d="M0 0 L40 0 L40 6 C20 6 6 20 6 40 L0 40 Z"/></svg>
            </div>
            <div class="corner-flourish corner-flourish-bl text-[#d4af37]">
                <svg viewBox="0 0 40 40" fill="currentColor"><path d="M0 0 L40 0 L40 6 C20 6 6 20 6 40 L0 40 Z"/></svg>
            </div>
            <div class="corner-flourish corner-flourish-br text-[#d4af37]">
                <svg viewBox="0 0 40 40" fill="currentColor"><path d="M0 0 L40 0 L40 6 C20 6 6 20 6 40 L0 40 Z"/></svg>
            </div>

            @livewire('guestbook-wall', ['couple' => $couple, 'prefillName' => $guestName])
        </div>
    </div>
</section>
