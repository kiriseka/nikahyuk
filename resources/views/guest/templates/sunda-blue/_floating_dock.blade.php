{{-- ─── FLOATING BOTTOM NAVIGATION DOCK ───────────────────── --}}
<nav id="bottom-bar"
     x-show="opened"
     x-transition:enter="transition ease-out duration-500 delay-300"
     x-transition:enter-start="opacity-0 translate-y-12 scale-90"
     x-transition:enter-end="opacity-100 translate-y-0 scale-100"
     class="fixed bottom-4 left-1/2 -translate-x-1/2 z-40 max-w-sm w-[92%] px-3 py-2 rounded-full bg-[#22323d]/90 text-white backdrop-blur-md shadow-2xl border-2 border-[#d4af37]/40 flex items-center justify-around">
    
    {{-- Home / Hero --}}
    <a href="#hero" class="p-2 rounded-full hover:bg-white/15 text-[#f5e6a3] transition-all flex flex-col items-center group" title="Sampul">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 transition-transform group-hover:scale-110" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
        </svg>
        <span class="text-[9px] font-content mt-0.5 tracking-wide">Home</span>
    </a>

    {{-- Couple Profile --}}
    <a href="#coupleProfile" class="p-2 rounded-full hover:bg-white/15 text-[#f5e6a3] transition-all flex flex-col items-center group" title="Mempelai">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 transition-transform group-hover:scale-110" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
        </svg>
        <span class="text-[9px] font-content mt-0.5 tracking-wide">Mempelai</span>
    </a>

    {{-- Events --}}
    @if($couple->hasSection('events'))
    <a href="#list-rundown" class="p-2 rounded-full hover:bg-white/15 text-[#f5e6a3] transition-all flex flex-col items-center group" title="Acara">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 transition-transform group-hover:scale-110" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
        </svg>
        <span class="text-[9px] font-content mt-0.5 tracking-wide">Acara</span>
    </a>
    @endif

    {{-- Gallery --}}
    @if($couple->hasSection('gallery') && $couple->galleryPhotos->isNotEmpty())
    <a href="#galleries" class="p-2 rounded-full hover:bg-white/15 text-[#f5e6a3] transition-all flex flex-col items-center group" title="Galeri">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 transition-transform group-hover:scale-110" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
        </svg>
        <span class="text-[9px] font-content mt-0.5 tracking-wide">Galeri</span>
    </a>
    @endif

    {{-- RSVP --}}
    @if($couple->hasSection('rsvp'))
    <a href="#rsvp" class="p-2 rounded-full hover:bg-white/15 text-[#f5e6a3] transition-all flex flex-col items-center group" title="RSVP">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 transition-transform group-hover:scale-110" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
        </svg>
        <span class="text-[9px] font-content mt-0.5 tracking-wide">RSVP</span>
    </a>
    @endif

    {{-- Wishes --}}
    @if($couple->hasSection('guestbook'))
    <a href="#wishes" class="p-2 rounded-full hover:bg-white/15 text-[#f5e6a3] transition-all flex flex-col items-center group" title="Ucapan">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 transition-transform group-hover:scale-110" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/>
        </svg>
        <span class="text-[9px] font-content mt-0.5 tracking-wide">Ucapan</span>
    </a>
    @endif
</nav>
