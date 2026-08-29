{{-- ─── JAVANESE KERATON OPENING COVER SCREEN ────────────────────────── --}}
<div id="invitation-cover" id="welcome"
     x-show="!opened"
     x-transition:leave="transition ease-in-out duration-1000 transform"
     x-transition:leave-start="opacity-100 scale-100 translate-y-0"
     x-transition:leave-end="opacity-0 scale-105 -translate-y-full pointer-events-none"
     class="fixed inset-0 z-50 flex items-center justify-center overflow-hidden bg-gradient-to-b from-[#181613] via-[#24211c] to-[#121110] text-[#f5eedb] select-none p-4"
     @if(!empty($isBuilder)) style="display: none !important;" @endif>

    {{-- Subtle Batik Parang Pattern Overlay --}}
    <div class="absolute inset-0 opacity-15 pointer-events-none bg-repeat"
         style="background-image: radial-gradient(#e5c158 1px, transparent 1px); background-size: 24px 24px;"></div>

    {{-- Gunungan Wayang Royal Peak Silhouette --}}
    <div class="absolute -top-10 left-1/2 -translate-x-1/2 w-64 h-64 opacity-20 pointer-events-none">
        <svg viewBox="0 0 100 120" fill="none" xmlns="http://www.w3.org/2000/svg" class="w-full h-full text-[#e5c158]">
            <path d="M50 5 L85 75 C85 95 65 110 50 110 C35 110 15 95 15 75 Z" stroke="currentColor" stroke-width="1.5" fill="none"/>
            <path d="M50 15 L75 75 C75 90 60 100 50 100 C40 100 25 90 25 75 Z" stroke="currentColor" stroke-width="1" fill="none"/>
            <circle cx="50" cy="50" r="10" stroke="currentColor" stroke-width="1"/>
            <line x1="50" y1="5" x2="50" y2="110" stroke="currentColor" stroke-width="1"/>
        </svg>
    </div>

    {{-- Central Royal Joglo Card --}}
    <div class="relative z-20 w-full max-w-sm px-6 py-8 rounded-3xl text-center border border-[#e5c158]/40 shadow-2xl backdrop-blur-md bg-[#1a1917]/95 flex flex-col items-center justify-between min-h-[560px] max-h-[92vh] overflow-y-auto">
        
        {{-- Top Royal Badge --}}
        <div class="pt-2">
            <div class="flex items-center justify-center gap-2 mb-2">
                <span class="h-px w-6 bg-[#e5c158]/50"></span>
                <span class="text-xs uppercase tracking-[0.3em] text-[#e5c158] font-cinzel font-semibold">
                    <span data-builder-field="greeting_badge">{{ $couple->greeting_badge_text }}</span>
                </span>
                <span class="h-px w-6 bg-[#e5c158]/50"></span>
            </div>
            <p class="text-xs uppercase tracking-[0.25em] text-[#c4b59d] font-cinzel font-medium">
                <span data-builder-field="cover_title">{{ $couple->cover_title_text }}</span>
            </p>
        </div>

        {{-- Couple Portrait Frame --}}
        <div data-builder-photo="couple_photo" class="inline-block relative">@if($couple->couple_photo_url)
        <div class="relative w-28 h-36 my-3 shrink-0">
            <div class="w-full h-full rounded-t-full rounded-b-2xl overflow-hidden border-2 border-[#e5c158] shadow-2xl bg-[#282623]">
                <img src="{{ $couple->couple_photo_url }}"
                     alt="{{ $couple->bride_name }} &amp; {{ $couple->groom_name }}"
                     class="w-full h-full object-cover">
            </div>
            <div class="absolute -inset-1.5 rounded-t-full rounded-b-3xl border border-[#e5c158]/30 pointer-events-none"></div>
        </div>
        @else
        <div class="w-20 h-20 my-4 rounded-full border-2 border-[#e5c158]/70 flex items-center justify-center bg-[#282623] shadow-lg">
            <span class="font-royal text-2xl text-[#e5c158]">{{ substr($couple->bride_name, 0, 1) }} &amp; {{ substr($couple->groom_name, 0, 1) }}</span>
        </div>
        @endif

        {{-- Couple Names in Royal Script --}}
        <div class="my-auto py-1 w-full">
            <h1 class="font-royal text-3xl sm:text-4xl text-[#faf6f0] leading-snug drop-shadow-md">
                {{ $couple->bride_name }}
            </h1>
            <div class="flex items-center justify-center gap-3 my-1">
                <span class="h-px w-8 bg-[#e5c158]/60"></span>
                <span class="font-cinzel text-lg text-[#e5c158]">&amp;</span>
                <span class="h-px w-8 bg-[#e5c158]/60"></span>
            </div>
            <h1 class="font-royal text-3xl sm:text-4xl text-[#faf6f0] leading-snug drop-shadow-md">
                {{ $couple->groom_name }}
            </h1>

            @if($couple->wedding_date)
            <div class="mt-3 inline-flex items-center gap-1.5 px-4 py-1 rounded-full border border-[#e5c158]/30 bg-[#282623]/80 text-xs text-[#e5c158] font-cinzel">
                <svg class="w-3.5 h-3.5 text-[#e5c158]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
                <span>{{ $couple->wedding_date->translatedFormat('l, d F Y') }}</span>
            </div>
            @endif
        </div></div>

        {{-- Guest Recipient & Open Button --}}
        <div class="pt-3 pb-2 w-full">
            <div class="mb-4 p-3.5 rounded-2xl bg-[#282623]/80 border border-[#e5c158]/30 shadow-inner">
                <p class="text-[11px] text-[#c4b59d] font-cinzel mb-1">Kepada Yth. Bapak/Ibu/Saudara/i:</p>
                <p class="font-royal text-lg text-[#faf6f0] font-bold tracking-wide break-words line-clamp-2">
                    {{ $guestName ?: 'Tamu Undangan' }}
                </p>
                <p class="text-[10px] text-[#c4b59d]/70 italic mt-1">*Mohon maaf bila ada kesalahan penulisan nama &amp; gelar</p>
            </div>

            {{-- Open Invitation Button --}}
            <button type="button"
                    @click="openInvitation()" onclick="typeof openInvitationGlobal === 'function' && openInvitationGlobal()"
                    class="w-full py-3.5 px-6 rounded-xl font-cinzel font-bold text-sm text-[#141413] bg-gradient-to-r from-[#e5c158] via-[#fef3c7] to-[#d97706] hover:brightness-110 transition-all transform hover:scale-[1.02] active:scale-[0.98] shadow-xl flex items-center justify-center gap-2 cursor-pointer border border-[#fef3c7]/60">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-[#141413]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                </svg>
                <span class="tracking-widest uppercase">Buka Undangan</span>
            </button>
        </div>
    </div>
</div>
