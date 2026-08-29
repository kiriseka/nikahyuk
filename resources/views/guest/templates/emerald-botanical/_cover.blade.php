{{-- ─── EMERALD BOTANICAL OPENING COVER SCREEN ────────────────────────── --}}
<div id="invitation-cover" id="welcome"
     x-show="!opened"
     x-transition:leave="transition ease-in-out duration-1000 transform"
     x-transition:leave-start="opacity-100 scale-100 translate-y-0"
     x-transition:leave-end="opacity-0 scale-105 -translate-y-full pointer-events-none"
     class="fixed inset-0 z-50 flex items-center justify-center overflow-hidden bg-gradient-to-b from-[#064e3b] via-[#022c22] to-[#011a14] text-[#f8fafc] select-none p-4"
     @if(!empty($isBuilder)) style="display: none !important;" @endif>

    {{-- Botanical Terrarium Geometric Hexagon Pattern --}}
    <div class="absolute top-10 left-1/2 -translate-x-1/2 w-64 h-64 opacity-15 pointer-events-none">
        <svg viewBox="0 0 100 100" fill="none" xmlns="http://www.w3.org/2000/svg" class="w-full h-full text-[#d4af37]">
            <polygon points="50,5 90,25 90,75 50,95 10,75 10,25" stroke="currentColor" stroke-width="1.5"/>
            <polygon points="50,15 80,30 80,70 50,85 20,70 20,30" stroke="currentColor" stroke-width="1"/>
        </svg>
    </div>

    {{-- Central Greenhouse Emerald Card --}}
    <div class="relative z-20 w-full max-w-sm px-6 py-8 rounded-3xl text-center border-2 border-[#d4af37]/40 shadow-2xl backdrop-blur-md bg-[#022c22]/95 flex flex-col items-center justify-between min-h-[560px] max-h-[92vh] overflow-y-auto">
        
        {{-- Top Botanical Laurel Badge --}}
        <div class="pt-2">
            <div class="flex items-center justify-center gap-2 mb-2">
                <span class="h-px w-6 bg-[#d4af37]/50"></span>
                <span class="text-xs uppercase tracking-[0.3em] text-[#d4af37] font-serif font-semibold">
                    <span data-builder-field="greeting_badge">{{ $couple->greeting_badge_text }}</span>
                </span>
                <span class="h-px w-6 bg-[#d4af37]/50"></span>
            </div>
            <p class="text-xs uppercase tracking-[0.25em] text-[#cbd5e1] font-serif font-medium">
                <span data-builder-field="cover_title">{{ $couple->cover_title_text }}</span>
            </p>
        </div>

        {{-- Couple Portrait Frame --}}
        <div data-builder-photo="couple_photo" class="inline-block relative">@if($couple->couple_photo_url)
        <div class="relative w-28 h-36 my-3 shrink-0">
            <div class="w-full h-full rounded-t-full rounded-b-2xl overflow-hidden border-2 border-[#d4af37] shadow-2xl bg-[#011a14]">
                <img src="{{ $couple->couple_photo_url }}"
                     alt="{{ $couple->bride_name }} &amp; {{ $couple->groom_name }}"
                     class="w-full h-full object-cover">
            </div>
            <div class="absolute -inset-1.5 rounded-t-full rounded-b-3xl border border-[#d4af37]/30 pointer-events-none"></div>
        </div>
        @else
        <div class="w-20 h-20 my-4 rounded-full border-2 border-[#d4af37] flex items-center justify-center bg-[#011a14] text-[#d4af37] font-script text-3xl shadow-lg">
            {{ substr($couple->bride_name, 0, 1) }} &amp; {{ substr($couple->groom_name, 0, 1) }}
        </div>
        @endif

        {{-- Couple Names in Script & Serif --}}
        <div class="my-auto py-1 w-full">
            <h1 class="font-script text-4xl sm:text-5xl text-[#f8fafc] leading-snug drop-shadow-md">
                {{ $couple->bride_name }}
            </h1>
            <div class="flex items-center justify-center gap-3 my-1">
                <span class="h-px w-8 bg-[#d4af37]/60"></span>
                <span class="font-serif text-lg text-[#d4af37]">&amp;</span>
                <span class="h-px w-8 bg-[#d4af37]/60"></span>
            </div>
            <h1 class="font-script text-4xl sm:text-5xl text-[#f8fafc] leading-snug drop-shadow-md">
                {{ $couple->groom_name }}
            </h1>

            @if($couple->wedding_date)
            <div class="mt-3 inline-flex items-center gap-1.5 px-4 py-1 rounded-full border border-[#d4af37]/40 bg-[#011a14]/80 text-xs text-[#d4af37] font-serif">
                <svg class="w-3.5 h-3.5 text-[#d4af37]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
                <span>{{ $couple->wedding_date->translatedFormat('l, d F Y') }}</span>
            </div>
            @endif
        </div></div>

        {{-- Guest Recipient & Open Button --}}
        <div class="pt-3 pb-2 w-full">
            <div class="mb-4 p-3.5 rounded-2xl bg-[#011a14]/90 border border-[#d4af37]/30 shadow-inner">
                <p class="text-[11px] text-[#cbd5e1] font-serif mb-1">Kepada Yth. Bapak/Ibu/Saudara/i:</p>
                <p class="font-serif text-lg text-[#f8fafc] font-bold tracking-wide break-words line-clamp-2">
                    {{ $guestName ?: 'Tamu Undangan' }}
                </p>
                <p class="text-[10px] text-[#cbd5e1]/70 italic mt-1">*Mohon maaf bila ada kesalahan penulisan nama &amp; gelar</p>
            </div>

            <button type="button"
                    @click="openInvitation()" onclick="typeof openInvitationGlobal === 'function' && openInvitationGlobal()"
                    class="w-full py-3.5 px-6 rounded-xl font-serif font-bold text-sm text-[#022c22] bg-gradient-to-r from-[#d4af37] via-[#fef08a] to-[#d4af37] hover:brightness-110 transition-all transform hover:scale-[1.02] active:scale-[0.98] shadow-xl flex items-center justify-center gap-2 cursor-pointer border border-[#fef08a]/60">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-[#022c22]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                </svg>
                <span class="tracking-widest uppercase">Buka Undangan</span>
            </button>
        </div>
    </div>
</div>
