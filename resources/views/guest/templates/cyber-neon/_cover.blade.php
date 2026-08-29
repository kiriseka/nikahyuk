{{-- ─── CYBER NEON OPENING COVER SCREEN ────────────────────────── --}}
<div id="invitation-cover" id="welcome"
     x-show="!opened"
     x-transition:leave="transition ease-in-out duration-1000 transform"
     x-transition:leave-start="opacity-100 scale-100 translate-y-0"
     x-transition:leave-end="opacity-0 scale-105 -translate-y-full pointer-events-none"
     class="fixed inset-0 z-50 flex items-center justify-center overflow-hidden bg-gradient-to-b from-[#090d16] via-[#111827] to-[#05070c] text-[#f8fafc] select-none p-4"
     @if(!empty($isBuilder)) style="display: none !important;" @endif>

    {{-- Neon Grid Matrix Line Art --}}
    <div class="absolute bottom-0 left-0 right-0 h-48 opacity-20 pointer-events-none bg-repeat"
         style="background-image: linear-gradient(0deg, rgba(6,182,212,0.3) 1px, transparent 1px), linear-gradient(90deg, rgba(236,72,153,0.3) 1px, transparent 1px); background-size: 30px 30px;"></div>

    {{-- Central Cyber HUD Card --}}
    <div class="relative z-20 w-full max-w-sm px-6 py-8 rounded-3xl text-center border-2 border-[#06b6d4]/50 shadow-2xl backdrop-blur-md bg-[#090d16]/95 flex flex-col items-center justify-between min-h-[560px] max-h-[92vh] overflow-y-auto">
        
        {{-- Top Cyber Badge --}}
        <div class="pt-2">
            <div class="flex items-center justify-center gap-2 mb-2">
                <span class="h-px w-6 bg-[#06b6d4]/60"></span>
                <span class="text-[11px] uppercase tracking-[0.3em] text-[#06b6d4] font-cyber font-bold">
                    <span data-builder-field="greeting_badge">{{ $couple->greeting_badge_text }}</span>
                </span>
                <span class="h-px w-6 bg-[#06b6d4]/60"></span>
            </div>
            <p class="text-xs uppercase tracking-[0.25em] text-[#94a3b8] font-cyber">
                <span data-builder-field="cover_title">{{ $couple->cover_title_text }}</span>
            </p>
        </div>

        {{-- Couple Portrait Frame in Cyber Hexagon/Neon --}}
        <div data-builder-photo="couple_photo" class="inline-block relative">@if($couple->couple_photo_url)
        <div class="relative w-28 h-36 my-3 shrink-0">
            <div class="w-full h-full rounded-2xl overflow-hidden border-2 border-[#ec4899] shadow-2xl bg-[#090d16]">
                <img src="{{ $couple->couple_photo_url }}"
                     alt="{{ $couple->bride_name }} &amp; {{ $couple->groom_name }}"
                     class="w-full h-full object-cover">
            </div>
            <div class="absolute -inset-1.5 rounded-3xl border border-[#06b6d4]/40 pointer-events-none"></div>
        </div>
        @else
        <div class="w-20 h-20 my-4 rounded-2xl border-2 border-[#ec4899] flex items-center justify-center bg-[#090d16] text-[#06b6d4] font-cyber text-2xl shadow-lg">
            {{ substr($couple->bride_name, 0, 1) }} &amp; {{ substr($couple->groom_name, 0, 1) }}
        </div>
        @endif

        {{-- Couple Names in Cyber & Syne --}}
        <div class="my-auto py-1 w-full">
            <h1 class="font-syne text-3xl sm:text-4xl text-[#f8fafc] leading-snug drop-shadow-md font-bold">
                {{ $couple->bride_name }}
            </h1>
            <div class="flex items-center justify-center gap-3 my-1">
                <span class="h-px w-8 bg-[#ec4899]/60"></span>
                <span class="font-cyber text-lg text-[#ec4899]">&amp;</span>
                <span class="h-px w-8 bg-[#ec4899]/60"></span>
            </div>
            <h1 class="font-syne text-3xl sm:text-4xl text-[#f8fafc] leading-snug drop-shadow-md font-bold">
                {{ $couple->groom_name }}
            </h1>

            @if($couple->wedding_date)
            <div class="mt-3 inline-flex items-center gap-1.5 px-4 py-1 rounded-full border border-[#06b6d4]/40 bg-[#111827]/80 text-xs text-[#06b6d4] font-cyber">
                <svg class="w-3.5 h-3.5 text-[#06b6d4]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
                <span>{{ $couple->wedding_date->translatedFormat('l, d F Y') }}</span>
            </div>
            @endif
        </div></div>

        {{-- Guest Recipient & Open Button --}}
        <div class="pt-3 pb-2 w-full">
            <div class="mb-4 p-3.5 rounded-2xl bg-[#111827]/90 border border-[#06b6d4]/30 shadow-inner">
                <p class="text-[11px] text-[#94a3b8] font-cyber mb-1">Kepada Yth. Bapak/Ibu/Saudara/i:</p>
                <p class="font-syne text-lg text-[#f8fafc] font-bold tracking-wide break-words line-clamp-2">
                    {{ $guestName ?: 'Tamu Undangan' }}
                </p>
                <p class="text-[10px] text-[#94a3b8]/70 italic mt-1">*Mohon maaf bila ada kesalahan penulisan nama &amp; gelar</p>
            </div>

            <button type="button"
                    @click="openInvitation()" onclick="typeof openInvitationGlobal === 'function' && openInvitationGlobal()"
                    class="w-full py-3.5 px-6 rounded-xl font-cyber font-bold text-sm text-white bg-gradient-to-r from-[#ec4899] via-[#8b5cf6] to-[#06b6d4] hover:brightness-110 transition-all transform hover:scale-[1.02] active:scale-[0.98] shadow-xl flex items-center justify-center gap-2 cursor-pointer border border-[#06b6d4]/60">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                </svg>
                <span class="tracking-widest uppercase">Buka Undangan</span>
            </button>
        </div>
    </div>
</div>
