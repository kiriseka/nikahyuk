{{-- ─── BOHO TERRACOTTA OPENING COVER SCREEN ────────────────────────── --}}
<div id="invitation-cover" id="welcome"
     x-show="!opened"
     x-transition:leave="transition ease-in-out duration-1000 transform"
     x-transition:leave-start="opacity-100 scale-100 translate-y-0"
     x-transition:leave-end="opacity-0 scale-105 -translate-y-full pointer-events-none"
     class="fixed inset-0 z-50 flex items-center justify-center overflow-hidden bg-[#faf4ed] text-[#291a15] select-none p-4"
     @if(!empty($isBuilder)) style="display: none !important;" @endif>

    {{-- Sunburst & Arch Line Art Motif --}}
    <div class="absolute top-10 left-1/2 -translate-x-1/2 w-64 h-64 opacity-15 pointer-events-none">
        <svg viewBox="0 0 100 100" fill="none" xmlns="http://www.w3.org/2000/svg" class="w-full h-full text-[#c2410c]">
            <path d="M10 90 A40 40 0 0 1 90 90 Z" fill="currentColor"/>
            <line x1="50" y1="40" x2="50" y2="20" stroke="currentColor" stroke-width="2"/>
            <line x1="25" y1="50" x2="10" y2="35" stroke="currentColor" stroke-width="2"/>
            <line x1="75" y1="50" x2="90" y2="35" stroke="currentColor" stroke-width="2"/>
        </svg>
    </div>

    {{-- Central Bohemian Clay Card --}}
    <div class="relative z-20 w-full max-w-sm px-6 py-8 rounded-3xl text-center border-2 border-[#c2410c]/30 shadow-2xl backdrop-blur-md bg-white/95 flex flex-col items-center justify-between min-h-[560px] max-h-[92vh] overflow-y-auto">
        
        {{-- Top Sunburst Badge --}}
        <div class="pt-2">
            <div class="flex items-center justify-center gap-2 mb-2">
                <span class="h-px w-6 bg-[#c2410c]/50"></span>
                <span class="text-xs uppercase tracking-[0.3em] text-[#c2410c] font-boho font-semibold">
                    <span data-builder-field="greeting_badge">{{ $couple->greeting_badge_text }}</span>
                </span>
                <span class="h-px w-6 bg-[#c2410c]/50"></span>
            </div>
            <p class="text-xs uppercase tracking-[0.2em] text-[#785848] font-sans">
                <span data-builder-field="cover_title">{{ $couple->cover_title_text }}</span>
            </p>
        </div>

        {{-- Couple Portrait Frame in Arch --}}
        <div data-builder-photo="couple_photo" class="inline-block relative">@if($couple->couple_photo_url)
        <div class="relative w-28 h-36 my-3 shrink-0">
            <div class="w-full h-full rounded-t-full rounded-b-2xl overflow-hidden border-2 border-[#c2410c] shadow-lg bg-[#fdf0e6]">
                <img src="{{ $couple->couple_photo_url }}"
                     alt="{{ $couple->bride_name }} &amp; {{ $couple->groom_name }}"
                     class="w-full h-full object-cover">
            </div>
            <div class="absolute -inset-1.5 rounded-t-full rounded-b-3xl border border-[#fed7aa] pointer-events-none"></div>
        </div>
        @else
        <div class="w-20 h-20 my-4 rounded-full border-2 border-[#c2410c] flex items-center justify-center bg-[#fdf0e6] text-[#c2410c] font-boho text-2xl shadow">
            {{ substr($couple->bride_name, 0, 1) }} &amp; {{ substr($couple->groom_name, 0, 1) }}
        </div>
        @endif

        {{-- Couple Names in Boho Style --}}
        <div class="my-auto py-1 w-full">
            <h1 class="font-boho text-3xl sm:text-4xl text-[#291a15] leading-snug">
                {{ $couple->bride_name }}
            </h1>
            <div class="flex items-center justify-center gap-3 my-1">
                <span class="h-px w-8 bg-[#c2410c]/40"></span>
                <span class="font-hand text-2xl text-[#c2410c]">&amp;</span>
                <span class="h-px w-8 bg-[#c2410c]/40"></span>
            </div>
            <h1 class="font-boho text-3xl sm:text-4xl text-[#291a15] leading-snug">
                {{ $couple->groom_name }}
            </h1>

            @if($couple->wedding_date)
            <div class="mt-3 inline-flex items-center gap-1.5 px-4 py-1 rounded-full border border-[#c2410c]/30 bg-[#fdf0e6] text-xs text-[#c2410c] font-sans">
                <svg class="w-3.5 h-3.5 text-[#c2410c]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
                <span>{{ $couple->wedding_date->translatedFormat('l, d F Y') }}</span>
            </div>
            @endif
        </div></div>

        {{-- Guest Recipient & Open Button --}}
        <div class="pt-3 pb-2 w-full">
            <div class="mb-4 p-3.5 rounded-2xl bg-[#fdf0e6]/80 border border-[#c2410c]/20 shadow-inner">
                <p class="text-[11px] text-[#785848] mb-1">Kepada Yth. Bapak/Ibu/Saudara/i:</p>
                <p class="font-boho text-lg text-[#291a15] font-bold tracking-wide break-words line-clamp-2">
                    {{ $guestName ?: 'Tamu Undangan' }}
                </p>
                <p class="text-[10px] text-[#785848]/80 italic mt-1">*Mohon maaf bila ada kesalahan penulisan nama &amp; gelar</p>
            </div>

            <button type="button"
                    @click="openInvitation()" onclick="typeof openInvitationGlobal === 'function' && openInvitationGlobal()"
                    class="w-full py-3.5 px-6 rounded-xl font-boho font-bold text-sm text-white bg-gradient-to-r from-[#c2410c] via-[#d97706] to-[#c2410c] hover:brightness-105 transition-all transform hover:scale-[1.02] active:scale-[0.98] shadow-lg flex items-center justify-center gap-2 cursor-pointer border border-[#fed7aa]/50">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                </svg>
                <span class="tracking-widest uppercase">Buka Undangan</span>
            </button>
        </div>
    </div>
</div>
