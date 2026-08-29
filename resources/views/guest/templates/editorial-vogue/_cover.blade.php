{{-- ─── EDITORIAL VOGUE OPENING COVER SCREEN ────────────────────────── --}}
<div id="invitation-cover" id="welcome"
     x-show="!opened"
     x-transition:leave="transition ease-in-out duration-1000 transform"
     x-transition:leave-start="opacity-100 scale-100 translate-y-0"
     x-transition:leave-end="opacity-0 scale-105 -translate-y-full pointer-events-none"
     class="fixed inset-0 z-50 flex items-center justify-center overflow-hidden bg-[#0a0a0a] text-[#f4f4f5] select-none p-4"
     @if(!empty($isBuilder)) style="display: none !important;" @endif>

    {{-- Editorial Issue Header / Marquee Tape --}}
    <div class="absolute top-0 left-0 right-0 py-2 border-b border-[#e2d9cc]/20 bg-[#121212] overflow-hidden whitespace-nowrap">
        <div class="animate-marquee text-[10px] font-cinzel tracking-[0.3em] text-[#e2d9cc]/70">
            <span>THE SPECIAL WEDDING ISSUE &bull; THE UNION OF TWO SOULS &bull; LOVE &bull; TIMELESS ELEGANCE &bull; TEMANHIDUP EXCLUSIVE &bull;&nbsp;</span>
            <span>THE SPECIAL WEDDING ISSUE &bull; THE UNION OF TWO SOULS &bull; LOVE &bull; TIMELESS ELEGANCE &bull; TEMANHIDUP EXCLUSIVE &bull;&nbsp;</span>
        </div>
    </div>

    {{-- Central Magazine Gatefold Card --}}
    <div class="relative z-20 w-full max-w-sm px-6 py-8 rounded-3xl text-center border border-[#e2d9cc]/40 shadow-2xl backdrop-blur-md bg-[#121212]/95 flex flex-col items-center justify-between min-h-[560px] max-h-[92vh] overflow-y-auto mt-6">
        
        {{-- Top Magazine Masthead --}}
        <div class="pt-2 w-full">
            <div class="flex items-center justify-between text-[9px] font-cinzel text-[#a1a1aa] uppercase tracking-[0.25em] border-b border-[#e2d9cc]/20 pb-2 mb-3">
                <span>VOL. 01</span>
                <span>EXCLUSIVE INVITATION</span>
                <span>{{ $couple->wedding_date?->format('Y') ?? date('Y') }}</span>
            </div>
            <p class="text-xs uppercase tracking-[0.35em] text-[#e2d9cc] font-cinzel font-semibold">
                <span data-builder-field="greeting_badge">{{ $couple->greeting_badge_text }}</span>
            </p>
        </div>

        {{-- Couple Portrait Frame in Magazine Cover Layout --}}
        <div data-builder-photo="couple_photo" class="inline-block relative">@if($couple->couple_photo_url)
        <div class="relative w-32 h-44 my-3 shrink-0">
            <div class="w-full h-full overflow-hidden border border-[#e2d9cc]/50 shadow-2xl bg-black">
                <img src="{{ $couple->couple_photo_url }}"
                     alt="{{ $couple->bride_name }} &amp; {{ $couple->groom_name }}"
                     class="w-full h-full object-cover grayscale contrast-110 hover:grayscale-0 transition-all duration-700">
            </div>
            <div class="absolute -inset-1.5 border border-[#e2d9cc]/20 pointer-events-none"></div>
        </div>
        @else
        <div class="w-20 h-20 my-4 border border-[#e2d9cc] flex items-center justify-center bg-[#0a0a0a] text-[#e2d9cc] font-editorial text-3xl shadow-lg">
            {{ substr($couple->bride_name, 0, 1) }} &amp; {{ substr($couple->groom_name, 0, 1) }}
        </div>
        @endif

        {{-- Couple Names in Editorial Typography --}}
        <div class="my-auto py-1 w-full">
            <h1 class="font-editorial text-3xl sm:text-4xl text-[#f4f4f5] leading-snug tracking-wider">
                {{ $couple->bride_name }}
            </h1>
            <div class="flex items-center justify-center gap-3 my-1">
                <span class="h-px w-8 bg-[#e2d9cc]/40"></span>
                <span class="font-cinzel text-xs text-[#e2d9cc] tracking-widest">AND</span>
                <span class="h-px w-8 bg-[#e2d9cc]/40"></span>
            </div>
            <h1 class="font-editorial text-3xl sm:text-4xl text-[#f4f4f5] leading-snug tracking-wider">
                {{ $couple->groom_name }}
            </h1>

            @if($couple->wedding_date)
            <div class="mt-3 inline-flex items-center gap-1.5 px-4 py-1 border border-[#e2d9cc]/30 bg-[#0a0a0a] text-xs text-[#e2d9cc] font-cinzel tracking-widest">
                <span>{{ $couple->wedding_date->translatedFormat('d.m.Y') }}</span>
            </div>
            @endif
        </div></div>

        {{-- Guest Recipient & Open Button --}}
        <div class="pt-3 pb-2 w-full">
            <div class="mb-4 p-3.5 bg-[#0a0a0a] border border-[#e2d9cc]/20 text-left">
                <p class="text-[10px] text-[#a1a1aa] font-cinzel tracking-widest uppercase mb-1">To Our Distinguished Guest:</p>
                <p class="font-editorial text-lg text-[#f4f4f5] font-bold tracking-wider break-words line-clamp-2">
                    {{ $guestName ?: 'Tamu Undangan' }}
                </p>
                <p class="text-[9px] text-[#a1a1aa]/70 italic mt-1 font-sans">*Mohon maaf bila ada kesalahan penulisan nama &amp; gelar</p>
            </div>

            <button type="button"
                    @click="openInvitation()" onclick="typeof openInvitationGlobal === 'function' && openInvitationGlobal()"
                    class="w-full py-3.5 px-6 font-cinzel font-bold text-xs text-[#0a0a0a] bg-[#e2d9cc] hover:bg-white transition-all transform hover:scale-[1.02] active:scale-[0.98] shadow-xl flex items-center justify-center gap-2 cursor-pointer border border-[#e2d9cc]">
                <span class="tracking-[0.25em] uppercase">Open The Invitation</span>
                <span>&rarr;</span>
            </button>
        </div>
    </div>
</div>
