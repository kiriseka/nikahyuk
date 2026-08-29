{{-- ─── MODERN OPENING COVER ENVELOPE ──────────────────────────── --}}
<div id="invitation-cover" x-show="!opened" x-cloak
     @if(!empty($isBuilder)) style="display: none !important;" @endif
     x-transition:leave="transition ease-in-out duration-1000 transform"
     x-transition:leave-start="opacity-100 scale-100 translate-y-0"
     x-transition:leave-end="opacity-0 scale-105 -translate-y-full pointer-events-none"
     class="fixed inset-0 z-50 flex items-center justify-center overflow-hidden bg-[#1a1a2e] text-[#f0f0f0] select-none p-4">

    {{-- Background Geometric Glow --}}
    <div class="absolute inset-0 pointer-events-none overflow-hidden">
        <div class="absolute -top-20 -right-20 w-96 h-96 rounded-full opacity-20 bg-[#e94560] blur-3xl"></div>
        <div class="absolute -bottom-20 -left-20 w-96 h-96 rounded-full opacity-20 bg-[#0f3460] blur-3xl"></div>
    </div>

    {{-- Main Cover Card --}}
    <div class="relative z-10 w-full max-w-sm sm:max-w-md mx-auto text-center bg-[#16213e]/90 backdrop-blur-xl border border-[#e94560]/40 rounded-3xl p-7 sm:p-9 shadow-2xl shadow-black/50">
        <div class="mb-3">
            <span class="inline-block px-3.5 py-1 rounded-full border border-[#e94560]/50 bg-[#e94560]/10 text-[11px] font-semibold uppercase tracking-[0.25em] text-[#e94560]">
                <span data-builder-field="greeting_badge">{{ $couple->greeting_badge_text }}</span>
            </span>
        </div>

        <p data-builder-field="cover_title" class="text-xs uppercase tracking-[0.3em] text-gray-400 font-medium mb-2">
            {{ $couple->cover_title_text }}
        </p>

        {{-- Couple Names --}}
        <h1 class="font-serif text-3xl sm:text-4xl text-white my-3 leading-tight">
            <span data-builder-field="bride_nickname">{{ $couple->bride_nickname ?? $couple->bride_name }}</span>
            <span class="text-[#e94560] text-2xl font-light mx-2">&amp;</span>
            <span data-builder-field="groom_nickname">{{ $couple->groom_nickname ?? $couple->groom_name }}</span>
        </h1>

        {{-- Couple Portrait Frame --}}
        <div class="my-4 relative inline-block" data-builder-photo="couple_photo">
            <div class="w-28 h-36 sm:w-32 sm:h-40 rounded-2xl p-1 border-2 border-[#e94560] bg-[#1a1a2e] shadow-xl mx-auto overflow-hidden">
                <div class="w-full h-full rounded-xl overflow-hidden bg-[#0f3460] flex items-center justify-center">
                    @if($couple->couple_photo_url)
                        <img src="{{ $couple->couple_photo_url }}" alt="{{ $couple->bride_name }} &amp; {{ $couple->groom_name }}" class="w-full h-full object-cover">
                    @else
                        <span class="font-serif text-2xl text-white font-semibold">
                            {{ $couple->bride_initial }} &amp; {{ $couple->groom_initial }}
                        </span>
                    @endif
                </div>
            </div>
        </div>

        {{-- Wedding Date --}}
        @if($couple->wedding_date)
        <p class="text-xs tracking-wider text-gray-300 font-medium mb-4">
            {{ $couple->wedding_date->translatedFormat('l, d F Y') }}
        </p>
        @endif

        {{-- Guest Name Box --}}
        <div class="bg-[#1a1a2e]/80 border border-white/10 rounded-2xl p-4 my-4 shadow-inner">
            <p class="text-[11px] text-gray-400 uppercase tracking-widest mb-1">Kepada Yth. Bapak/Ibu/Saudara/i:</p>
            <h2 class="text-base sm:text-lg font-bold text-white font-serif capitalize">
                {{ $guestName ?? 'Tamu Undangan' }}
            </h2>
            <p class="text-[10px] text-gray-500 mt-1 italic">
                *Mohon maaf bila ada kesalahan penulisan nama/gelar
            </p>
        </div>

        {{-- Open Button --}}
        <button type="button"
                @click="openInvitation()" onclick="typeof openInvitationGlobal === 'function' && openInvitationGlobal()"
                class="group relative w-full inline-flex items-center justify-center gap-2 px-6 py-3.5 rounded-2xl bg-gradient-to-r from-[#e94560] to-[#ff6b81] text-white text-xs font-semibold uppercase tracking-widest shadow-lg shadow-[#e94560]/30 hover:shadow-xl hover:scale-[1.02] active:scale-95 transition-all duration-300 cursor-pointer overflow-hidden border border-[#ff6b81]/50">
            <svg class="w-4 h-4 text-white animate-bounce" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 19v-8.93a2 2 0 01.89-1.664l7-4.666a2 2 0 012.22 0l7 4.666A2 2 0 0121 10.07V19M3 19a2 2 0 002 2h14a2 2 0 002-2M3 19l6.75-4.5M21 19l-6.75-4.5M3 10l6.75 4.5M21 10l-6.75 4.5m0 0l-1.14.76a2 2 0 01-2.22 0l-1.14-.76"/>
            </svg>
            <span>Buka Undangan</span>
        </button>
    </div>
</div>
