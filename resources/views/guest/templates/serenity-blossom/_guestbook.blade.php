{{-- ─── GUESTBOOK / DOA RESTU SECTION ───────────────────────── --}}
<section id="guestbook" data-builder-section="guestbook" class="relative py-20 px-6 overflow-hidden @if(!empty($isBuilder) && !$couple->hasSection('guestbook')) builder-section-hidden @endif">
    <div class="max-w-xl mx-auto text-center relative z-10">
        
        {{-- Section Subtitle & Title --}}
        <div data-aos="fade-down" data-aos-duration="1000">
            <p data-builder-section="guestbook" data-builder-part="subtitle" class="text-xs uppercase tracking-[0.3em] text-[#d87a88] font-semibold mb-2">
                {{ $couple->getSectionSubtitle('guestbook', 'Ucapan & Doa Restu') }}
            </p>
            <h2 data-builder-section="guestbook" data-builder-part="title" class="font-script text-4xl sm:text-5xl text-[#223547] mb-4">
                {{ $couple->getSectionTitle('guestbook', 'Buku Tamu & Doa') }}
            </h2>
            <p data-builder-section="guestbook" data-builder-part="content" class="text-xs sm:text-sm text-[#537a99] max-w-md mx-auto mb-10 leading-relaxed">
                {{ $couple->getSectionContent('guestbook', 'Tinggalkan pesan cinta, untaian doa, dan ucapan selamat untuk kedua mempelai:') }}
            </p>
        </div>

        {{-- Livewire Guestbook Wall Card --}}
        <div data-aos="fade-up" data-aos-duration="1200"
             class="bg-white/85 backdrop-blur-xl border border-pink-100 rounded-[36px] p-6 sm:p-9 shadow-2xl shadow-pink-900/5 text-left">
            @livewire('guestbook-wall', ['couple' => $couple, 'prefillName' => $guestName])
        </div>

    </div>
</section>
