{{-- ─── ELEGANT RSVP SECTION ───────────────────────────────────── --}}
<section id="rsvp" data-builder-section="rsvp" class="relative py-20 px-6 text-center @if(!empty($isBuilder) && !$couple->hasSection('rsvp')) builder-section-hidden @endif" data-aos="fade-up">
    <div class="max-w-xl mx-auto">
        <p data-builder-section="rsvp" data-builder-part="subtitle" class="text-xs uppercase tracking-[0.3em] text-[#8b6f47] font-semibold mb-2">
            {{ $couple->getSectionSubtitle('rsvp', 'Konfirmasi') }}
        </p>
        <h2 data-builder-section="rsvp" data-builder-part="title" class="font-serif text-3xl sm:text-4xl text-[#2d2d2d] mb-3">
            {{ $couple->getSectionTitle('rsvp', 'Konfirmasi Kehadiran (RSVP)') }}
        </h2>
        <div class="w-16 h-0.5 bg-[#c9a87c] mx-auto mb-4"></div>
        <p data-builder-section="rsvp" data-builder-part="content" data-multiline="true" class="text-xs sm:text-sm text-[#8b6f47] max-w-md mx-auto mb-10 leading-relaxed">
            {{ $couple->getSectionContent('rsvp', 'Mohon konfirmasikan kehadiran Anda untuk membantu kami mempersiapkan jamuan terbaik.') }}
        </p>

        <div class="bg-white/90 backdrop-blur-md rounded-3xl p-6 sm:p-8 border border-[#c9a87c]/30 shadow-xl text-left">
            @livewire('rsvp-form', ['couple' => $couple, 'prefillName' => $guestName])
        </div>
    </div>
</section>
