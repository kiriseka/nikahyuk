{{-- ─── ROYAL EMERALD DEDICATED BOTTOM NAVBAR ────────────────────────── --}}
<nav x-show="opened"
     x-transition:enter="transition ease-out duration-500"
     x-transition:enter-start="opacity-0 translate-y-12"
     x-transition:enter-end="opacity-100 translate-y-0"
     role="navigation"
     aria-label="Navigasi Menu Undangan"
     class="fixed bottom-3 left-1/2 -translate-x-1/2 z-40 w-[92%] max-w-md px-2 py-1.5 rounded-full bg-[#062b22]/95 border border-[#d4af37]/45 shadow-2xl backdrop-blur-xl flex items-center justify-between text-[11px] font-garamond text-[#8fa39e]">

    {{-- 1. Home / Hero --}}
    <button type="button"
            @click="scrollToSection('hero')"
            :aria-current="activeSection === 'hero' ? 'page' : false"
            aria-label="Navigasi ke Halaman Utama"
            :class="activeSection === 'hero' ? 'text-[#d4af37] font-bold scale-105 bg-[#d4af37]/15' : 'text-[#8fa39e] hover:text-[#d4af37] hover:bg-[#d4af37]/10'"
            class="flex-1 py-1 px-1.5 flex flex-col items-center justify-center transition-all duration-200 cursor-pointer min-h-[44px] min-w-[48px] rounded-full focus:outline-hidden focus-visible:ring-2 focus-visible:ring-[#d4af37]">
        <svg class="w-4 h-4 mb-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
        </svg>
        <span class="text-[10px] tracking-wider uppercase font-sans">Utama</span>
    </button>

    {{-- 2. Couple Profile --}}
    <button type="button"
            @click="scrollToSection('profile')"
            :aria-current="activeSection === 'profile' ? 'page' : false"
            aria-label="Navigasi ke Profil Mempelai"
            :class="activeSection === 'profile' ? 'text-[#d4af37] font-bold scale-105 bg-[#d4af37]/15' : 'text-[#8fa39e] hover:text-[#d4af37] hover:bg-[#d4af37]/10'"
            class="flex-1 py-1 px-1.5 flex flex-col items-center justify-center transition-all duration-200 cursor-pointer min-h-[44px] min-w-[48px] rounded-full focus:outline-hidden focus-visible:ring-2 focus-visible:ring-[#d4af37]">
        <svg class="w-4 h-4 mb-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
        </svg>
        <span class="text-[10px] tracking-wider uppercase font-sans">Mempelai</span>
    </button>

    {{-- 3. Events --}}
    @if($couple->hasSection('events'))
    <button type="button"
            @click="scrollToSection('events')"
            :aria-current="activeSection === 'events' ? 'page' : false"
            aria-label="Navigasi ke Jadwal Acara"
            :class="activeSection === 'events' ? 'text-[#d4af37] font-bold scale-105 bg-[#d4af37]/15' : 'text-[#8fa39e] hover:text-[#d4af37] hover:bg-[#d4af37]/10'"
            class="flex-1 py-1 px-1.5 flex flex-col items-center justify-center transition-all duration-200 cursor-pointer min-h-[44px] min-w-[48px] rounded-full focus:outline-hidden focus-visible:ring-2 focus-visible:ring-[#d4af37]">
        <svg class="w-4 h-4 mb-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
        </svg>
        <span class="text-[10px] tracking-wider uppercase font-sans">Acara</span>
    </button>
    @endif

    {{-- 4. Map / Location --}}
    @if($couple->hasSection('location'))
    <button type="button"
            @click="scrollToSection('location')"
            :aria-current="activeSection === 'location' ? 'page' : false"
            aria-label="Navigasi ke Lokasi Acara"
            :class="activeSection === 'location' ? 'text-[#d4af37] font-bold scale-105 bg-[#d4af37]/15' : 'text-[#8fa39e] hover:text-[#d4af37] hover:bg-[#d4af37]/10'"
            class="flex-1 py-1 px-1.5 flex flex-col items-center justify-center transition-all duration-200 cursor-pointer min-h-[44px] min-w-[48px] rounded-full focus:outline-hidden focus-visible:ring-2 focus-visible:ring-[#d4af37]">
        <svg class="w-4 h-4 mb-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
        </svg>
        <span class="text-[10px] tracking-wider uppercase font-sans">Lokasi</span>
    </button>
    @endif

    {{-- 5. RSVP & Wishes --}}
    @if($couple->hasSection('rsvp'))
    <button type="button"
            @click="scrollToSection('rsvp')"
            :aria-current="activeSection === 'rsvp' ? 'page' : false"
            aria-label="Navigasi ke RSVP dan Konfirmasi Kehadiran"
            :class="activeSection === 'rsvp' ? 'text-[#d4af37] font-bold scale-105 bg-[#d4af37]/15' : 'text-[#8fa39e] hover:text-[#d4af37] hover:bg-[#d4af37]/10'"
            class="flex-1 py-1 px-1.5 flex flex-col items-center justify-center transition-all duration-200 cursor-pointer min-h-[44px] min-w-[48px] rounded-full focus:outline-hidden focus-visible:ring-2 focus-visible:ring-[#d4af37]">
        <svg class="w-4 h-4 mb-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
        </svg>
        <span class="text-[10px] tracking-wider uppercase font-sans">RSVP</span>
    </button>
    @endif

</nav>
