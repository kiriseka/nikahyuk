{{-- ─── EDITORIAL VOGUE RSVP SECTION ────────────────────────── --}}
<section id="rsvp" class="relative text-center" data-aos="fade-up" data-builder-section="rsvp" class="@if(!empty($isBuilder) && !$couple->hasSection('rsvp')) builder-section-hidden @endif">
    <div class="mb-8">
        <p class="text-xs uppercase tracking-[0.35em] text-[#e2d9cc] font-cinzel font-semibold mb-1">Confirmation</p>
        <h2 class="font-editorial text-3xl sm:text-4xl text-[#f4f4f5] tracking-wide">
            {{ $couple->getSectionTitle('rsvp', 'RSVP & Guest Attendance') }}
        </h2>
        <div class="w-16 h-px bg-[#e2d9cc]/40 mx-auto mt-2"></div>
        <p class="text-xs sm:text-sm text-[#a1a1aa] max-w-md mx-auto mt-3 font-sans">
            Please kindly confirm your attendance so we may prepare the most exquisite reception for you.
        </p>
    </div>

    <div class="ev-card p-6 sm:p-8 text-left relative max-w-lg mx-auto">
        @livewire('rsvp-form', ['couple' => $couple, 'prefillName' => $guestName])
    </div>
</section>
