{{-- ─── CUTE CARTOON OPENING COVER SCREEN ────────────────────────── --}}
<div id="invitation-cover" id="welcome"
     x-show="!opened"
     x-transition:leave="transition ease-in-out duration-1000 transform"
     x-transition:leave-start="opacity-100 scale-100 translate-y-0"
     x-transition:leave-end="opacity-0 scale-105 -translate-y-full pointer-events-none"
     class="fixed inset-0 z-50 flex items-center justify-center overflow-hidden bg-gradient-to-b from-[#fdf4ff] via-[#fefce8] to-[#fdf2f8] text-[#1e293b] select-none p-4"
     @if(!empty($isBuilder)) style="display: none !important;" @endif>

    {{-- Fluffy Cloud & Hearts Background --}}
    <div class="absolute top-10 left-1/2 -translate-x-1/2 w-64 h-64 opacity-25 pointer-events-none text-[#f472b6]">
        <svg viewBox="0 0 100 100" fill="none" xmlns="http://www.w3.org/2000/svg" class="w-full h-full">
            <path d="M20 50 Q30 30 50 40 Q70 20 80 45 Q95 55 80 75 Q60 90 40 75 Q10 80 20 50 Z" fill="currentColor"/>
        </svg>
    </div>

    {{-- Central Storybook Pop-up Card --}}
    <div class="relative z-20 w-full max-w-sm px-6 py-8 rounded-3xl text-center border-2 border-dashed border-[#f472b6] shadow-2xl backdrop-blur-md bg-white/95 flex flex-col items-center justify-between min-h-[560px] max-h-[92vh] overflow-y-auto">
        
        {{-- Top Cute Badge --}}
        <div class="pt-2">
            <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-[#fdf2f8] text-[#f472b6] text-xs font-fredoka font-bold mb-2 shadow-sm">
                <span>✨</span>
                <span><span data-builder-field="greeting_badge">{{ $couple->greeting_badge_text }}</span></span>
                <span>✨</span>
            </div>
            <p class="text-xs uppercase tracking-wider text-[#64748b] font-fredoka">
                <span data-builder-field="cover_title">{{ $couple->cover_title_text }}</span>
            </p>
        </div>

        {{-- Couple Portrait Frame with Washi Tape --}}
        <div data-builder-photo="couple_photo" class="inline-block relative">@if($couple->couple_photo_url)
        <div class="relative w-28 h-36 my-3 shrink-0">
            {{-- Washi Tape Sticker --}}
            <div class="absolute -top-2 left-1/2 -translate-x-1/2 w-16 h-5 bg-[#fef08a]/90 rotate-[-4deg] rounded-sm shadow z-10 border border-[#fde047]"></div>
            
            <div class="w-full h-full rounded-2xl overflow-hidden border-3 border-[#f472b6] shadow-lg bg-[#fdf4ff]">
                <img src="{{ $couple->couple_photo_url }}"
                     alt="{{ $couple->bride_name }} &amp; {{ $couple->groom_name }}"
                     class="w-full h-full object-cover">
            </div>
            <div class="absolute -inset-1.5 rounded-3xl border border-[#7dd3fc] pointer-events-none"></div>
        </div>
        @else
        <div class="w-20 h-20 my-4 rounded-full border-3 border-[#f472b6] flex items-center justify-center bg-[#fdf4ff] text-[#f472b6] font-pacifico text-2xl shadow">
            {{ substr($couple->bride_name, 0, 1) }} &amp; {{ substr($couple->groom_name, 0, 1) }}
        </div>
        @endif

        {{-- Couple Names in Pacifico & Fredoka --}}
        <div class="my-auto py-1 w-full">
            <h1 class="font-pacifico text-3xl sm:text-4xl text-[#1e293b] leading-snug">
                {{ $couple->bride_name }}
            </h1>
            <div class="flex items-center justify-center gap-3 my-1">
                <span class="h-px w-8 bg-[#f472b6]/40"></span>
                <span class="font-pacifico text-xl text-[#f472b6]">&amp;</span>
                <span class="h-px w-8 bg-[#f472b6]/40"></span>
            </div>
            <h1 class="font-pacifico text-3xl sm:text-4xl text-[#1e293b] leading-snug">
                {{ $couple->groom_name }}
            </h1>

            @if($couple->wedding_date)
            <div class="mt-3 inline-flex items-center gap-1.5 px-4 py-1 rounded-full border border-[#f472b6]/30 bg-[#fdf2f8] text-xs text-[#f472b6] font-fredoka font-semibold">
                <svg class="w-3.5 h-3.5 text-[#f472b6]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
                <span>{{ $couple->wedding_date->translatedFormat('l, d F Y') }}</span>
            </div>
            @endif
        </div></div>

        {{-- Guest Recipient & Open Button --}}
        <div class="pt-3 pb-2 w-full">
            <div class="mb-4 p-3.5 rounded-2xl bg-[#fdf4ff] border border-[#f472b6]/25 shadow-inner">
                <p class="text-[11px] text-[#64748b] mb-1 font-fredoka">Kepada Yth. Teman &amp; Keluarga:</p>
                <p class="font-fredoka text-lg text-[#1e293b] font-bold tracking-wide break-words line-clamp-2">
                    {{ $guestName ?: 'Tamu Undangan' }}
                </p>
                <p class="text-[10px] text-[#64748b]/80 italic mt-1 font-sans">*Mohon maaf bila ada kesalahan penulisan nama</p>
            </div>

            <button type="button"
                    @click="openInvitation()" onclick="typeof openInvitationGlobal === 'function' && openInvitationGlobal()"
                    class="w-full py-3.5 px-6 rounded-2xl font-fredoka font-bold text-sm text-white bg-gradient-to-r from-[#f472b6] via-[#c084fc] to-[#7dd3fc] hover:brightness-105 transition-all transform hover:scale-[1.03] active:scale-[0.98] shadow-lg flex items-center justify-center gap-2 cursor-pointer border border-white">
                <span class="text-base">💌</span>
                <span class="tracking-wide">Buka Undangan</span>
            </button>
        </div>
    </div>
</div>
