{{-- ─── JAPANESE ZEN OPENING COVER SCREEN ────────────────────────── --}}
<div id="invitation-cover" id="welcome"
     x-show="!opened"
     x-transition:leave="transition ease-in-out duration-1000 transform"
     x-transition:leave-start="opacity-100 scale-100 translate-y-0"
     x-transition:leave-end="opacity-0 scale-105 -translate-y-full pointer-events-none"
     class="fixed inset-0 z-50 flex items-center justify-center overflow-hidden bg-[#fdfbf7] text-[#1e293b] select-none p-4"
     @if(!empty($isBuilder)) style="display: none !important;" @endif>

    {{-- Subtle Japanese Torii / Bamboo Silhouette Background --}}
    <div class="absolute top-10 left-1/2 -translate-x-1/2 w-48 h-48 opacity-10 pointer-events-none">
        <svg viewBox="0 0 100 100" fill="none" xmlns="http://www.w3.org/2000/svg" class="w-full h-full text-[#db7093]">
            <circle cx="50" cy="50" r="40" stroke="currentColor" stroke-width="6" stroke-dasharray="180 50"/>
        </svg>
    </div>

    {{-- Central Washi Paper Invitation Card --}}
    <div class="relative z-20 w-full max-w-sm px-6 py-8 rounded-3xl text-center border border-[#db7093]/30 shadow-2xl backdrop-blur-md bg-white/95 flex flex-col items-center justify-between min-h-[560px] max-h-[92vh] overflow-y-auto">
        
        {{-- Top Red Hanko Seal Badge --}}
        <div class="pt-2">
            <div class="inline-flex items-center justify-center w-7 h-7 rounded border border-[#dc2626] text-[#dc2626] font-zen text-xs font-bold mb-2 shadow-sm">
                結
            </div>
            <p class="text-xs uppercase tracking-[0.3em] text-[#db7093] font-zen font-semibold">
                <span data-builder-field="greeting_badge">{{ $couple->greeting_badge_text }}</span>
            </p>
            <p class="text-xs uppercase tracking-[0.2em] text-[#64748b] font-sans mt-0.5">
                <span data-builder-field="cover_title">{{ $couple->cover_title_text }}</span>
            </p>
        </div>

        {{-- Couple Portrait Frame --}}
        <div data-builder-photo="couple_photo" class="inline-block relative">@if($couple->couple_photo_url)
        <div class="relative w-28 h-36 my-3 shrink-0">
            <div class="w-full h-full rounded-2xl overflow-hidden border-2 border-[#db7093]/50 shadow-lg bg-[#fdf2f4]">
                <img src="{{ $couple->couple_photo_url }}"
                     alt="{{ $couple->bride_name }} &amp; {{ $couple->groom_name }}"
                     class="w-full h-full object-cover">
            </div>
            <div class="absolute -inset-1.5 rounded-3xl border border-[#db7093]/20 pointer-events-none"></div>
        </div>
        @else
        <div class="w-20 h-20 my-4 rounded-full border-2 border-[#db7093]/50 flex items-center justify-center bg-[#fdf2f4] text-[#db7093] font-zen text-2xl shadow">
            {{ substr($couple->bride_name, 0, 1) }} &amp; {{ substr($couple->groom_name, 0, 1) }}
        </div>
        @endif

        {{-- Couple Names in Zen Font --}}
        <div class="my-auto py-1 w-full">
            <h1 class="font-zen text-3xl sm:text-4xl text-[#1e293b] leading-snug">
                {{ $couple->bride_name }}
            </h1>
            <div class="flex items-center justify-center gap-3 my-1">
                <span class="h-px w-8 bg-[#db7093]/40"></span>
                <span class="font-zen text-lg text-[#db7093]">&amp;</span>
                <span class="h-px w-8 bg-[#db7093]/40"></span>
            </div>
            <h1 class="font-zen text-3xl sm:text-4xl text-[#1e293b] leading-snug">
                {{ $couple->groom_name }}
            </h1>

            @if($couple->wedding_date)
            <div class="mt-3 inline-flex items-center gap-1.5 px-4 py-1 rounded-full border border-[#db7093]/30 bg-[#fdf2f4] text-xs text-[#db7093] font-sans">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
                <span>{{ $couple->wedding_date->translatedFormat('l, d F Y') }}</span>
            </div>
            @endif
        </div></div>

        {{-- Guest Recipient & Open Button --}}
        <div class="pt-3 pb-2 w-full">
            <div class="mb-4 p-3.5 rounded-2xl bg-[#fdf2f4]/80 border border-[#db7093]/20 shadow-inner">
                <p class="text-[11px] text-[#64748b] mb-1">Kepada Yth. Bapak/Ibu/Saudara/i:</p>
                <p class="font-zen text-lg text-[#1e293b] font-bold tracking-wide break-words line-clamp-2">
                    {{ $guestName ?: 'Tamu Undangan' }}
                </p>
                <p class="text-[10px] text-[#64748b]/80 italic mt-1">*Mohon maaf bila ada kesalahan penulisan nama &amp; gelar</p>
            </div>

            <button type="button"
                    @click="openInvitation()" onclick="typeof openInvitationGlobal === 'function' && openInvitationGlobal()"
                    class="w-full py-3.5 px-6 rounded-xl font-zen font-bold text-sm text-white bg-gradient-to-r from-[#db7093] via-[#e284a3] to-[#db7093] hover:brightness-105 transition-all transform hover:scale-[1.02] active:scale-[0.98] shadow-lg flex items-center justify-center gap-2 cursor-pointer border border-[#fce7ee]">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                </svg>
                <span class="tracking-widest uppercase">Buka Undangan</span>
            </button>
        </div>
    </div>
</div>
