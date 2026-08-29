{{-- ─── ELEGANT COVER ENVELOPE / OPENING SCREEN ──────────────────── --}}
<div id="invitation-cover" x-show="!opened" x-cloak
     @if(!empty($isBuilder)) style="display: none !important;" @endif
     x-transition:leave="transition ease-in-out duration-1000 transform"
     x-transition:leave-start="opacity-100 translate-y-0 scale-100"
     x-transition:leave-end="opacity-0 -translate-y-full scale-105"
     class="fixed inset-0 z-50 flex items-center justify-center overflow-hidden bg-gradient-to-b from-[#fdfbf7] via-[#f7f2ea] to-[#f0e8dc] text-[#2d2d2d] px-4 py-8 select-none">

    {{-- Ambient Decorative Corner Flourishes --}}
    <div class="absolute inset-0 pointer-events-none overflow-hidden opacity-30">
        <div class="absolute top-0 left-0 w-48 h-48 border-t-2 border-l-2 border-[#c9a87c] m-4 rounded-tl-3xl"></div>
        <div class="absolute top-0 right-0 w-48 h-48 border-t-2 border-r-2 border-[#c9a87c] m-4 rounded-tr-3xl"></div>
        <div class="absolute bottom-0 left-0 w-48 h-48 border-b-2 border-l-2 border-[#c9a87c] m-4 rounded-bl-3xl"></div>
        <div class="absolute bottom-0 right-0 w-48 h-48 border-b-2 border-r-2 border-[#c9a87c] m-4 rounded-br-3xl"></div>
    </div>

    {{-- Main Cover Card --}}
    <div class="relative z-10 w-full max-w-sm sm:max-w-md mx-auto text-center bg-white/85 backdrop-blur-xl border border-[#c9a87c]/40 rounded-[32px] p-7 sm:p-9 shadow-2xl shadow-stone-900/10">
        
        {{-- Top Subtitle / Greeting --}}
        <div class="mb-3">
            <span class="inline-block px-3 py-1 rounded-full border border-[#c9a87c]/50 bg-[#fdfbf7] text-[11px] font-semibold uppercase tracking-[0.25em] text-[#8b6f47]">
                <span data-builder-field="greeting_badge">{{ $couple->greeting_badge_text }}</span>
            </span>
        </div>

        <p data-builder-field="cover_title" class="text-xs uppercase tracking-[0.3em] text-[#8b6f47] font-medium mb-2">
            {{ $couple->cover_title_text }}
        </p>

        {{-- Couple Names in Elegant Serif / Script --}}
        <h1 class="font-serif text-3xl sm:text-4xl text-[#2d2d2d] my-3 leading-tight">
            <span data-builder-field="bride_nickname">{{ $couple->bride_nickname ?? $couple->bride_name }}</span>
            <span class="text-[#c9a87c] text-2xl font-light mx-2">&amp;</span>
            <span data-builder-field="groom_nickname">{{ $couple->groom_nickname ?? $couple->groom_name }}</span>
        </h1>

        {{-- Couple Portrait Frame (Arch) --}}
        <div class="my-4 relative inline-block" data-builder-photo="couple_photo">
            <div class="w-28 h-36 sm:w-32 sm:h-40 rounded-t-full rounded-b-2xl p-1 border-2 border-[#c9a87c] bg-[#fdfbf7] shadow-md mx-auto overflow-hidden">
                <div class="w-full h-full rounded-t-full rounded-b-xl overflow-hidden bg-[#f7f2ea] flex items-center justify-center">
                    @if($couple->couple_photo_url)
                        <img src="{{ $couple->couple_photo_url }}" alt="{{ $couple->bride_name }} &amp; {{ $couple->groom_name }}" class="w-full h-full object-cover">
                    @else
                        <span class="font-serif text-2xl text-[#8b6f47] font-semibold">
                            {{ $couple->bride_initial }} &amp; {{ $couple->groom_initial }}
                        </span>
                    @endif
                </div>
            </div>
        </div>

        {{-- Wedding Date --}}
        @if($couple->wedding_date)
        <p class="text-xs tracking-wider text-[#8b6f47] font-medium mb-4">
            {{ $couple->wedding_date->translatedFormat('l, d F Y') }}
        </p>
        @endif

        {{-- Guest Name Box --}}
        <div class="bg-[#fdfbf7] border border-[#c9a87c]/30 rounded-2xl p-4 my-4 shadow-2xs">
            <p class="text-[11px] text-[#8b6f47] uppercase tracking-widest mb-1">Kepada Yth. Bapak/Ibu/Saudara/i:</p>
            <h2 class="text-base sm:text-lg font-bold text-[#2d2d2d] font-serif capitalize">
                {{ $guestName ?? 'Tamu Undangan' }}
            </h2>
            @if(!empty($guest))
                @if($guest->category === 'vip')
                    <div class="mt-1.5">
                        <span class="inline-block px-3 py-0.5 rounded-full text-[10px] font-bold bg-amber-100 text-amber-900 border border-amber-300">
                            Tamu Kehormatan (VIP)
                        </span>
                    </div>
                @elseif($guest->category_label && $guest->category !== 'regular')
                    <div class="mt-1.5">
                        <span class="inline-block px-3 py-0.5 rounded-full text-[10px] font-bold {{ $guest->category_badge_class }}">
                            {{ $guest->category_label }}
                        </span>
                    </div>
                @endif
                @if($guest->table_number)
                    <p class="text-[11px] font-bold text-stone-700 mt-1">Meja: {{ $guest->table_number }}</p>
                @endif
                @if($guest->custom_greeting)
                    <p class="text-[11px] italic text-[#8b6f47] mt-1">{{ $guest->custom_greeting }}</p>
                @endif
            @endif
            <p class="text-[10px] text-[#8b6f47]/80 mt-1.5 italic">
                *Mohon maaf bila ada kesalahan penulisan nama/gelar
            </p>
        </div>

        {{-- Open Invitation Button --}}
        <button type="button"
                @click="openInvitation()" onclick="typeof openInvitationGlobal === 'function' && openInvitationGlobal()"
                class="group relative w-full inline-flex items-center justify-center gap-2 px-6 py-3.5 rounded-2xl bg-gradient-to-r from-[#c9a87c] via-[#dfb770] to-[#c9a87c] text-white text-xs font-semibold uppercase tracking-widest shadow-lg shadow-[#c9a87c]/25 hover:shadow-xl hover:scale-[1.02] active:scale-95 transition-all duration-300 cursor-pointer overflow-hidden border border-[#dfb770]/60">
            <svg class="w-4 h-4 text-white animate-bounce" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 19v-8.93a2 2 0 01.89-1.664l7-4.666a2 2 0 012.22 0l7 4.666A2 2 0 0121 10.07V19M3 19a2 2 0 002 2h14a2 2 0 002-2M3 19l6.75-4.5M21 19l-6.75-4.5M3 10l6.75 4.5M21 10l-6.75 4.5m0 0l-1.14.76a2 2 0 01-2.22 0l-1.14-.76"/>
            </svg>
            <span>Buka Undangan</span>
        </button>

    </div>
</div>
