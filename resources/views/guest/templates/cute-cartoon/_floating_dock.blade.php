{{-- ─── CUTE CARTOON FLOATING DOCK ────────────────────────── --}}
<div x-show="opened"
     x-transition:enter="transition ease-out duration-500"
     x-transition:enter-start="opacity-0 translate-y-10"
     x-transition:enter-end="opacity-100 translate-y-0"
     class="fixed bottom-4 left-1/2 -translate-x-1/2 z-40 w-[92%] max-w-md px-3 py-2 rounded-3xl bg-white/95 border-2 border-[#f472b6]/40 shadow-xl backdrop-blur-lg flex items-center justify-around text-[10px] font-fredoka font-semibold text-[#64748b]">

    <a href="#hero" class="flex flex-col items-center hover:text-[#f472b6] transition-colors p-1">
        <span class="text-xs mb-0.5">🏠</span>
        <span>Awal</span>
    </a>

    <a href="#profile" class="flex flex-col items-center hover:text-[#f472b6] transition-colors p-1">
        <span class="text-xs mb-0.5">👫</span>
        <span>Mempelai</span>
    </a>

    @if($couple->hasSection('events'))
    <a href="#events" class="flex flex-col items-center hover:text-[#f472b6] transition-colors p-1">
        <span class="text-xs mb-0.5">📅</span>
        <span>Acara</span>
    </a>
    @endif

    @if($couple->hasSection('location'))
    <a href="#location" class="flex flex-col items-center hover:text-[#f472b6] transition-colors p-1">
        <span class="text-xs mb-0.5">📍</span>
        <span>Lokasi</span>
    </a>
    @endif

    @if($couple->hasSection('gallery'))
    <a href="#gallery" class="flex flex-col items-center hover:text-[#f472b6] transition-colors p-1">
        <span class="text-xs mb-0.5">📸</span>
        <span>Galeri</span>
    </a>
    @endif

    @if($couple->hasSection('rsvp'))
    <a href="#rsvp" class="flex flex-col items-center hover:text-[#f472b6] transition-colors p-1">
        <span class="text-xs mb-0.5">💌</span>
        <span>RSVP</span>
    </a>
    @endif

    @if($couple->hasSection('guestbook'))
    <a href="#guestbook" class="flex flex-col items-center hover:text-[#f472b6] transition-colors p-1">
        <span class="text-xs mb-0.5">💬</span>
        <span>Doa</span>
    </a>
    @endif
</div>
