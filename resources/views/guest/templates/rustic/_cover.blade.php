{{-- ─── RUSTIC OPENING COVER ENVELOPE ──────────────────────────── --}}
<div id="invitation-cover" x-show="!opened" x-cloak
     @if(!empty($isBuilder)) style="display: none !important;" @endif
     x-transition:leave="transition ease-in-out duration-1000 transform"
     x-transition:leave-start="opacity-100 scale-100 translate-y-0"
     x-transition:leave-end="opacity-0 scale-105 -translate-y-full pointer-events-none"
     class="fixed inset-0 z-50 flex items-center justify-center overflow-hidden bg-[#faf6f0] text-[#5c4a35] select-none p-4"
     style="background-image: url('data:image/svg+xml,%3Csvg width=\'60\' height=\'60\' viewBox=\'0 0 60 60\' xmlns=\'http://www.w3.org/2000/svg\'%3E%3Cg fill=\'none\' fill-rule=\'evenodd\'%3E%3Cg fill=\'%237c6043\' fill-opacity=\'0.04\'%3E%3Cpath d=\'M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z\'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E');">

    {{-- Main Cover Card --}}
    <div class="relative z-10 w-full max-w-sm sm:max-w-md mx-auto text-center bg-[#fdfbf7] border-2 border-dashed border-[#7c6043]/40 rounded-3xl p-7 sm:p-9 shadow-xl">
        <div class="mb-3">
            <span class="inline-block px-3.5 py-1 rounded-full border border-[#7c6043]/40 bg-[#f0e9dc] text-[11px] font-semibold uppercase tracking-[0.25em] text-[#7c6043]">
                ~ <span data-builder-field="greeting_badge">{{ $couple->greeting_badge_text }}</span> ~
            </span>
        </div>

        <p data-builder-field="cover_title" class="text-xs uppercase tracking-[0.3em] text-[#5c4a35] font-medium mb-2 opacity-80">
            {{ $couple->cover_title_text }}
        </p>

        {{-- Couple Names --}}
        <h1 class="font-serif text-3xl sm:text-4xl text-[#7c6043] my-3 leading-tight">
            <span data-builder-field="bride_nickname">{{ $couple->bride_nickname ?? $couple->bride_name }}</span>
            <span class="text-[#5c4a35] text-2xl font-light italic mx-2">dan</span>
            <span data-builder-field="groom_nickname">{{ $couple->groom_nickname ?? $couple->groom_name }}</span>
        </h1>

        {{-- Couple Portrait Frame in Vintage Dashed Border --}}
        <div class="my-4 relative inline-block" data-builder-photo="couple_photo">
            <div class="w-28 h-36 sm:w-32 sm:h-40 rounded-t-full rounded-b-lg p-1.5 border-2 border-dashed border-[#7c6043] bg-[#fdfbf7] shadow-md mx-auto overflow-hidden">
                <div class="w-full h-full rounded-t-full rounded-b-md overflow-hidden bg-[#f0e9dc] flex items-center justify-center">
                    @if($couple->couple_photo_url)
                        <img src="{{ $couple->couple_photo_url }}" alt="{{ $couple->bride_name }} &amp; {{ $couple->groom_name }}" class="w-full h-full object-cover">
                    @else
                        <span class="font-serif text-2xl text-[#7c6043] font-semibold">
                            {{ $couple->bride_initial }} &amp; {{ $couple->groom_initial }}
                        </span>
                    @endif
                </div>
            </div>
        </div>

        {{-- Wedding Date --}}
        @if($couple->wedding_date)
        <p class="text-xs tracking-wider text-[#5c4a35] font-medium mb-4 italic font-serif text-sm">
            {{ $couple->wedding_date->translatedFormat('l, d F Y') }}
        </p>
        @endif

        {{-- Guest Name Box --}}
        <div class="bg-[#f0e9dc]/80 border border-[#7c6043]/30 rounded-2xl p-4 my-4 shadow-inner">
            <p class="text-[11px] text-[#5c4a35] uppercase tracking-widest mb-1">Kepada Yth. Bapak/Ibu/Saudara/i:</p>
            <h2 class="text-base sm:text-lg font-bold text-[#7c6043] font-serif capitalize">
                {{ $guestName ?? 'Tamu Undangan' }}
            </h2>
            <p class="text-[10px] text-[#5c4a35]/80 mt-1 italic">
                *Mohon maaf bila ada kesalahan penulisan nama/gelar
            </p>
        </div>

        {{-- Open Button --}}
        <button type="button"
                @click="openInvitation()" onclick="typeof openInvitationGlobal === 'function' && openInvitationGlobal()"
                class="group relative w-full inline-flex items-center justify-center gap-2 px-6 py-3.5 rounded-2xl bg-gradient-to-r from-[#7c6043] to-[#5c4a35] text-white text-xs font-semibold uppercase tracking-widest shadow-lg hover:shadow-xl hover:scale-[1.02] active:scale-95 transition-all duration-300 cursor-pointer overflow-hidden border border-[#7c6043]">
            <svg class="w-4 h-4 text-white animate-bounce" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 19v-8.93a2 2 0 01.89-1.664l7-4.666a2 2 0 012.22 0l7 4.666A2 2 0 0121 10.07V19M3 19a2 2 0 002 2h14a2 2 0 002-2M3 19l6.75-4.5M21 19l-6.75-4.5M3 10l6.75 4.5M21 10l-6.75 4.5m0 0l-1.14.76a2 2 0 01-2.22 0l-1.14-.76"/>
            </svg>
            <span>Buka Undangan</span>
        </button>
    </div>
</div>
