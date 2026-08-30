{{-- ─── ROYAL EMERALD RSVP SECTION ────────────────────────── --}}
<section id="rsvp" data-builder-section="rsvp" class="re-manga-page w-full py-8 sm:py-12 flex flex-col justify-center items-center @if(!empty($isBuilder) && !$couple->hasSection('rsvp')) builder-section-hidden @endif">

    <div class="w-full max-w-md mx-auto space-y-6">

        {{-- Section Header --}}
        <div class="text-center">
            <h2 class="font-garamond text-2xl sm:text-4xl text-[#f9f6f0] font-normal"
                data-builder-section="rsvp" data-builder-part="title">
                {{ $couple->getSectionTitle('rsvp', 'Konfirmasi Kehadiran') }}
            </h2>
            <p class="text-xs uppercase tracking-[0.25em] text-[#d4af37] font-garamond mt-1"
               data-builder-section="rsvp" data-builder-part="subtitle">
                {{ $couple->getSectionSubtitle('rsvp', 'RSVP Form') }}
            </p>
            <div class="flex items-center justify-center gap-2 mt-2">
                <span class="h-px w-8 bg-[#d4af37]/60"></span>
                <span class="text-[#d4af37] text-xs">✦</span>
                <span class="h-px w-8 bg-[#d4af37]/60"></span>
            </div>
            <p class="text-xs text-[#8fa39e] font-garamond mt-3 max-w-xs mx-auto leading-relaxed"
               data-builder-section="rsvp" data-builder-part="content" data-multiline="true">
                {{ $couple->getSectionContent('rsvp', 'Merupakan suatu kehormatan dan kebahagiaan bagi kami apabila Bapak/Ibu/Saudara/i berkenan hadir dan memberikan doa restu.') }}
            </p>
        </div>

        {{-- RSVP Card Wrapper --}}
        <div class="re-card rounded-[2.5rem] p-6 sm:p-8 relative">
            @livewire('rsvp-form', ['couple' => $couple, 'prefillName' => $guestName])
        </div>

    </div>

</section>
