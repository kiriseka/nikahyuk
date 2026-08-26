{{-- ─── MOBILE FLOATING NAVIGATION DOCK ─────────────────────── --}}
<div x-show="opened"
     x-transition:enter="transition ease-out duration-500 delay-300"
     x-transition:enter-start="opacity-0 translate-y-10"
     x-transition:enter-end="opacity-100 translate-y-0"
     class="fixed bottom-4 inset-x-0 z-40 flex justify-center px-4 pointer-events-none">

    <nav class="pointer-events-auto flex items-center gap-1 sm:gap-2 px-3 py-2 sm:px-4 sm:py-2.5 rounded-full bg-white/85 backdrop-blur-xl border border-pink-200/80 shadow-2xl shadow-pink-900/15 max-w-sm sm:max-w-md">
        
        {{-- Hero / Home --}}
        <a href="#hero" class="p-2 sm:px-3 rounded-full text-[#537a99] hover:text-[#d87a88] hover:bg-pink-50 transition-all flex flex-col items-center gap-0.5 text-[10px] font-semibold">
            <span>🏠</span>
            <span class="hidden sm:inline">Home</span>
        </a>

        {{-- Couple Profile --}}
        <a href="#profile" class="p-2 sm:px-3 rounded-full text-[#537a99] hover:text-[#d87a88] hover:bg-pink-50 transition-all flex flex-col items-center gap-0.5 text-[10px] font-semibold">
            <span>👥</span>
            <span class="hidden sm:inline">Mempelai</span>
        </a>

        {{-- Events --}}
        @if($couple->hasSection('events') && $couple->events->isNotEmpty())
        <a href="#events" class="p-2 sm:px-3 rounded-full text-[#537a99] hover:text-[#d87a88] hover:bg-pink-50 transition-all flex flex-col items-center gap-0.5 text-[10px] font-semibold">
            <span>📅</span>
            <span class="hidden sm:inline">Acara</span>
        </a>
        @endif

        {{-- Location / Map --}}
        @if($couple->hasSection('location') && ($couple->venue_name || $couple->venue_address || $couple->maps_url || ($couple->venue_lat && $couple->venue_lng)))
        <a href="#location" class="p-2 sm:px-3 rounded-full text-[#537a99] hover:text-[#d87a88] hover:bg-pink-50 transition-all flex flex-col items-center gap-0.5 text-[10px] font-semibold">
            <span>📍</span>
            <span class="hidden sm:inline">Lokasi</span>
        </a>
        @endif

        {{-- Gallery --}}
        @if($couple->hasSection('gallery') && $couple->galleryPhotos->isNotEmpty())
        <a href="#gallery" class="p-2 sm:px-3 rounded-full text-[#537a99] hover:text-[#d87a88] hover:bg-pink-50 transition-all flex flex-col items-center gap-0.5 text-[10px] font-semibold">
            <span>🖼️</span>
            <span class="hidden sm:inline">Galeri</span>
        </a>
        @endif

        {{-- Video --}}
        @if($couple->hasSection('video') && $couple->coupleVideos->isNotEmpty())
        <a href="#video" class="p-2 sm:px-3 rounded-full text-[#537a99] hover:text-[#d87a88] hover:bg-pink-50 transition-all flex flex-col items-center gap-0.5 text-[10px] font-semibold">
            <span>🎬</span>
            <span class="hidden sm:inline">Video</span>
        </a>
        @endif

        {{-- Gift --}}
        @if($couple->hasSection('gift') && $couple->giftAccounts->isNotEmpty())
        <a href="#gift" class="p-2 sm:px-3 rounded-full text-[#537a99] hover:text-[#d87a88] hover:bg-pink-50 transition-all flex flex-col items-center gap-0.5 text-[10px] font-semibold">
            <span>🎁</span>
            <span class="hidden sm:inline">Hadiah</span>
        </a>
        @endif

        {{-- Wishes / Doa --}}
        @if($couple->hasSection('guestbook'))
        <a href="#guestbook" class="p-2 sm:px-3 rounded-full text-[#537a99] hover:text-[#d87a88] hover:bg-pink-50 transition-all flex flex-col items-center gap-0.5 text-[10px] font-semibold">
            <span>💬</span>
            <span class="hidden sm:inline">Ucapan</span>
        </a>
        @endif

    </nav>
</div>
