{{-- ─── BUKU TAMU & DOA RESTU / GUESTBOOK ──────────────────── --}}
<section id="wishes" class="relative py-20 px-6 overflow-hidden bg-gradient-to-b from-[#526f84] via-[#466377] to-[#526f84] text-white">
    <div class="relative z-10 max-w-xl mx-auto text-center">
        
        {{-- Section Subtitle & Title --}}
        <p class="text-xs uppercase tracking-[0.3em] text-[#f5e6a3] font-serif-royal font-semibold mb-2"
           data-aos="fade-up">
            Doa &amp; Harapan
        </p>
        <h2 class="font-title text-4xl sm:text-5xl text-[#fbf7f4] mb-8 drop-shadow-md"
            data-aos="fade-up" data-aos-delay="100">
            {{ $couple->getSectionTitle('guestbook', 'Ucapan & Doa') }}
        </h2>

        {{-- Guestbook Card Container with 3D Scroll Parallax & Mouse Tilt --}}
        <div data-parallax-3d="card"
             data-tilt-3d
             data-aos="zoom-in-up"
             data-aos-delay="200"
             class="parallax-3d-card p-6 sm:p-8 rounded-[36px] bg-[#fbf7f4] text-[#37474f] shadow-2xl border-2 border-[#d4af37]/40 text-left relative group hover:shadow-[0_25px_50px_rgba(34,50,61,0.5)] transition-all">
            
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
