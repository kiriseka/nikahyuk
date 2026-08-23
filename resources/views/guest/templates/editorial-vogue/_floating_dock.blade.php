{{-- ─── EDITORIAL VOGUE FLOATING DOCK ────────────────────────── --}}
<div x-show="opened"
     x-transition:enter="transition ease-out duration-500"
     x-transition:enter-start="opacity-0 translate-y-10"
     x-transition:enter-end="opacity-100 translate-y-0"
     class="fixed bottom-4 left-1/2 -translate-x-1/2 z-40 w-[92%] max-w-md px-3 py-2 bg-[#121212]/95 border border-[#e2d9cc]/40 shadow-2xl backdrop-blur-lg flex items-center justify-around text-[9px] font-cinzel text-[#a1a1aa] uppercase tracking-wider">

    <a href="#hero" class="flex flex-col items-center hover:text-[#e2d9cc] transition-colors p-1">
        <svg class="w-4 h-4 mb-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
        <span>Top</span>
    </a>

    <a href="#profile" class="flex flex-col items-center hover:text-[#e2d9cc] transition-colors p-1">
        <svg class="w-4 h-4 mb-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
        <span>Couple</span>
    </a>

    @if($couple->hasSection('events'))
    <a href="#events" class="flex flex-col items-center hover:text-[#e2d9cc] transition-colors p-1">
        <svg class="w-4 h-4 mb-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
        <span>Events</span>
    </a>
    @endif

    @if($couple->hasSection('location'))
    <a href="#location" class="flex flex-col items-center hover:text-[#e2d9cc] transition-colors p-1">
        <svg class="w-4 h-4 mb-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
        <span>Venue</span>
    </a>
    @endif

    @if($couple->hasSection('gallery'))
    <a href="#gallery" class="flex flex-col items-center hover:text-[#e2d9cc] transition-colors p-1">
        <svg class="w-4 h-4 mb-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
        <span>Gallery</span>
    </a>
    @endif

    @if($couple->hasSection('rsvp'))
    <a href="#rsvp" class="flex flex-col items-center hover:text-[#e2d9cc] transition-colors p-1">
        <svg class="w-4 h-4 mb-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        <span>RSVP</span>
    </a>
    @endif

    @if($couple->hasSection('guestbook'))
    <a href="#guestbook" class="flex flex-col items-center hover:text-[#e2d9cc] transition-colors p-1">
        <svg class="w-4 h-4 mb-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
        <span>Wishes</span>
    </a>
    @endif
</div>
