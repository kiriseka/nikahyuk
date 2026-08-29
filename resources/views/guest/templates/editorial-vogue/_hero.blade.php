{{-- ─── EDITORIAL VOGUE HERO SECTION ────────────────────────── --}}
<section id="hero" class="relative pt-12 pb-8 text-center flex flex-col items-center" data-aos="fade-up">
    {{-- Haute Diamond Motif --}}
    <div class="text-[#e2d9cc] text-lg mb-3 tracking-[0.5em] font-cinzel">
        ✧ &bull; ✧
    </div>

    {{-- Subtitle Greeting --}}
    <p class="text-xs uppercase tracking-[0.4em] text-[#e2d9cc] font-cinzel font-semibold mb-1">
        <span data-builder-field="greeting_badge">{{ $couple->greeting_badge_text }}</span>
    </p>
    <p class="text-[11px] uppercase tracking-[0.3em] text-[#a1a1aa] font-cinzel mb-4">
        <span data-builder-field="cover_title">{{ $couple->cover_title_text }}</span>
    </p>

    {{-- Couple Portrait Frame in Editorial Style --}}
    @if($couple->couple_photo_url)
    <div class="relative w-44 h-60 sm:w-52 sm:h-72 my-4">
        <div class="w-full h-full overflow-hidden border border-[#e2d9cc]/60 shadow-2xl bg-black">
            <img src="{{ $couple->couple_photo_url }}"
                 alt="{{ $couple->bride_name }} &amp; {{ $couple->groom_name }}"
                 class="w-full h-full object-cover">
        </div>
        <div class="absolute -inset-2 border border-[#e2d9cc]/20 pointer-events-none"></div>
    </div>
    @endif

    {{-- Couple Names in Editorial Typography --}}
    <div class="py-2">
        <h1 class="font-editorial text-4xl sm:text-6xl text-[#f4f4f5] leading-tight tracking-wider">
            <span data-builder-field="bride_name">{{ $couple->bride_name }}</span>
        </h1>
        <div class="flex items-center justify-center gap-4 my-2">
            <span class="h-px w-12 bg-[#e2d9cc]/40"></span>
            <span class="font-cinzel text-xs text-[#e2d9cc] tracking-[0.3em]">AND</span>
            <span class="h-px w-12 bg-[#e2d9cc]/40"></span>
        </div>
        <h1 class="font-editorial text-4xl sm:text-6xl text-[#f4f4f5] leading-tight tracking-wider">
            <span data-builder-field="groom_name">{{ $couple->groom_name }}</span>
        </h1>
    </div>

    @if($couple->wedding_date)
    <div class="mt-4 inline-flex items-center gap-2 px-6 py-2 border border-[#e2d9cc]/40 bg-[#121212] text-xs font-cinzel tracking-[0.25em] text-[#e2d9cc] uppercase shadow-lg">
        <span>{{ $couple->wedding_date->translatedFormat('l, d F Y') }}</span>
    </div>
    @endif
</section>
