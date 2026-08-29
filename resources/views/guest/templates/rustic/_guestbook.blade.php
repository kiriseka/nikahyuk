{{-- ─── RUSTIC GUESTBOOK SECTION ────────────────────────────────── --}}
<section id="guestbook" data-builder-section="guestbook" class="relative py-20 px-6 text-center @if(!empty($isBuilder) && !$couple->hasSection('guestbook')) builder-section-hidden @endif" data-aos="fade-up">
    <div class="max-w-xl mx-auto">
        <p data-builder-section="guestbook" data-builder-part="subtitle" class="text-xs uppercase tracking-[0.3em] text-[#7c6043] font-semibold mb-2">
            {{ $couple->getSectionSubtitle('guestbook', 'Doa Restu') }}
        </p>
        <h2 data-builder-section="guestbook" data-builder-part="title" class="font-serif text-3xl sm:text-4xl text-[#5c4a35] italic mb-3">
            {{ $couple->getSectionTitle('guestbook', 'Buku Tamu & Ucapan') }}
        </h2>
        <div class="w-16 h-0.5 bg-[#7c6043]/50 mx-auto mb-4"></div>
        <p data-builder-section="guestbook" data-builder-part="content" data-multiline="true" class="text-xs sm:text-sm text-[#5c4a35] opacity-80 max-w-md mx-auto mb-10 leading-relaxed">
            {{ $couple->getSectionContent('guestbook', 'Tuliskan untaian doa, ucapan selamat, dan harapan terbaik Anda untuk kedua mempelai:') }}
        </p>

        <div class="bg-[#fdfbf7] rounded-3xl p-6 sm:p-8 border-2 border-dashed border-[#7c6043]/30 shadow-md text-left">
            @livewire('guestbook-wall', ['couple' => $couple, 'prefillName' => $guestName])
        </div>
    </div>
</section>
