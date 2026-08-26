{{-- ─── RSVP SECTION ────────────────────────────────────────── --}}
<section id="rsvp" data-builder-section="rsvp" class="relative py-20 px-6 overflow-hidden @if(!empty($isBuilder) && !$couple->hasSection('rsvp')) builder-section-hidden @endif">
    <div class="max-w-xl mx-auto text-center relative z-10">
        
        {{-- Section Subtitle & Title --}}
        <div data-aos="fade-down" data-aos-duration="1000">
            <p data-builder-section="rsvp" data-builder-part="subtitle" class="text-xs uppercase tracking-[0.3em] text-[#537a99] font-semibold mb-2">
                {{ $couple->getSectionSubtitle('rsvp', 'Konfirmasi') }}
            </p>
            <h2 data-builder-section="rsvp" data-builder-part="title" class="font-script text-4xl sm:text-5xl text-[#223547] mb-4">
                {{ $couple->getSectionTitle('rsvp', 'Konfirmasi Kehadiran') }}
            </h2>
            <p data-builder-section="rsvp" data-builder-part="content" class="text-xs sm:text-sm text-[#537a99] max-w-md mx-auto mb-10 leading-relaxed">
                {{ $couple->getSectionContent('rsvp', 'Mohon konfirmasikan kehadiran Bapak/Ibu/Saudara/i untuk membantu kami mempersiapkan jamuan terbaik:') }}
            </p>
        </div>

        {{-- Livewire RSVP Form Card --}}
        <div data-aos="zoom-in" data-aos-duration="1200"
             class="bg-white/85 backdrop-blur-xl border border-pink-100 rounded-[36px] p-6 sm:p-9 shadow-2xl shadow-pink-900/5 text-left">
            @livewire('rsvp-form', ['couple' => $couple, 'prefillName' => $guestName])
        </div>

    </div>
</section>
