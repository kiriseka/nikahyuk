{{-- ─── COVER ENVELOPE / OPENING SCREEN ──────────────────────── --}}
<div id="invitation-cover" x-show="!opened" x-cloak
     @if(!empty($isBuilder)) style="display: none !important;" @endif
     x-transition:leave="transition ease-in-out duration-1000 transform"
     x-transition:leave-start="opacity-100 translate-y-0 scale-100"
     x-transition:leave-end="opacity-0 -translate-y-full scale-105"
     class="fixed inset-0 z-50 flex items-center justify-center overflow-hidden bg-gradient-to-b from-[#edf4f9] via-[#fdf2f5] to-[#fbfcfe] text-[#223547] px-4 py-8 select-none">

    {{-- Ambient Floating Ornaments in Cover Background --}}
    <div class="absolute inset-0 pointer-events-none overflow-hidden">
        {{-- Soft Glow Orbs --}}
        <div class="absolute top-1/4 -left-20 w-72 h-72 rounded-full bg-pink-200/40 blur-3xl animate-pulse"></div>
        <div class="absolute bottom-1/4 -right-20 w-80 h-80 rounded-full bg-sky-200/40 blur-3xl animate-pulse" style="animation-delay: 2s;"></div>
        
        {{-- Decorative Animated Pink Blossom Flowers in Corners --}}
        <div class="absolute -top-3 -left-3 sm:top-2 sm:left-2 pointer-events-none opacity-90 animate-flower-sway-left z-0">
            <img src="{{ asset('assets/templates/serenity-blossom/pink_flower.png') }}"
                 alt="Pink Blossom"
                 class="w-24 h-24 sm:w-32 sm:h-32 object-contain filter drop-shadow-md">
        </div>
        <div class="absolute -bottom-3 -right-3 sm:bottom-2 sm:right-2 pointer-events-none opacity-90 animate-flower-sway-right z-0" style="animation-delay: 1.5s;">
            <img src="{{ asset('assets/templates/serenity-blossom/pink_flower.png') }}"
                 alt="Pink Blossom"
                 class="w-24 h-24 sm:w-32 sm:h-32 object-contain filter drop-shadow-md">
        </div>
    </div>

    {{-- Main Cover Card --}}
    <div class="relative z-10 w-full max-w-sm sm:max-w-md mx-auto text-center bg-white/75 backdrop-blur-xl border border-white/80 rounded-[36px] p-7 sm:p-9 shadow-2xl shadow-pink-900/10">
        
        {{-- Top Fluttering Butterfly Ornament --}}
        <div class="flex justify-center mb-3">
            <div class="relative w-12 h-12 flex items-center justify-center">
                {{-- 3D Butterfly SVG --}}
                <div class="butterfly-3d animate-flutter">
                    <svg class="w-10 h-10 text-[#d87a88]" viewBox="0 0 64 64" fill="currentColor">
                        <path d="M32 28 C28 14 12 10 6 18 C0 26 8 42 28 34 C30 33 32 30 32 28 Z" class="wing-left" fill="#d87a88"/>
                        <path d="M32 28 C36 14 52 10 58 18 C64 26 56 42 36 34 C34 33 32 30 32 28 Z" class="wing-right" fill="#7b9eb8"/>
                        <ellipse cx="32" cy="30" rx="2" ry="10" fill="#223547"/>
                    </svg>
                </div>
            </div>
        </div>

        {{-- Subtitle --}}
        <p data-builder-field="cover_title" class="text-[11px] uppercase tracking-[0.35em] text-[#537a99] font-medium mb-1 inline-block">
            {{ $couple->cover_title_text }}
        </p>

        {{-- Couple Names in Elegant Script --}}
        <h1 class="font-script text-4xl sm:text-5xl text-[#223547] my-2 leading-tight">
            <span data-builder-field="bride_nickname">{{ $couple->bride_nickname ?? $couple->bride_name }}</span>
            <span class="text-[#d87a88] text-3xl font-light mx-1">&amp;</span>
            <span data-builder-field="groom_nickname">{{ $couple->groom_nickname ?? $couple->groom_name }}</span>
        </h1>

        {{-- Couple Portrait Thumbnail (If Available) --}}
        <div class="my-4 relative inline-block">
            <div class="w-24 h-24 sm:w-28 sm:h-28 rounded-full p-1 bg-gradient-to-tr from-[#d87a88] via-[#dfb770] to-[#537a99] shadow-md mx-auto animate-pulse-slow">
                <div class="w-full h-full rounded-full overflow-hidden bg-[#fdf2f5] flex items-center justify-center">
                    @if($couple->couple_photo_url)
                        <img src="{{ $couple->couple_photo_url }}" alt="{{ $couple->bride_name }} & {{ $couple->groom_name }}" class="w-full h-full object-cover">
                    @else
                        <span class="font-serif text-xl sm:text-2xl text-[#537a99] font-semibold">
                            {{ mb_substr($couple->bride_nickname ?? $couple->bride_name, 0, 1) }} &amp; {{ mb_substr($couple->groom_nickname ?? $couple->groom_name, 0, 1) }}
                        </span>
                    @endif
                </div>
            </div>
        </div>

        {{-- Wedding Date --}}
        @if($couple->wedding_date)
        <p class="text-xs tracking-wider text-[#537a99] font-medium mb-4">
            {{ $couple->wedding_date->translatedFormat('l, d F Y') }}
        </p>
        @endif

        {{-- Guest Name Box --}}
        <div class="bg-gradient-to-r from-[#fdf2f5]/80 via-white/90 to-[#edf4f9]/80 border border-pink-100 rounded-2xl p-4 my-4 shadow-2xs">
            <p class="text-[11px] text-[#7b9eb8] uppercase tracking-widest mb-1">Kepada Yth. Bapak/Ibu/Saudara/i:</p>
            <h2 class="text-base sm:text-lg font-bold text-[#223547] font-serif capitalize">
                {{ $guestName ?? 'Tamu Undangan' }}
            </h2>
            <p class="text-[10px] text-[#7b9eb8] mt-1 italic">
                *Mohon maaf bila ada kesalahan penulisan nama/gelar
            </p>
        </div>

        {{-- Open Invitation Button --}}
        <button type="button"
                @click="openInvitation()" onclick="typeof openInvitationGlobal === 'function' && openInvitationGlobal()"
                class="group relative w-full inline-flex items-center justify-center gap-2 px-6 py-3.5 rounded-2xl bg-gradient-to-r from-[#d87a88] via-[#e28e9b] to-[#537a99] text-white text-xs font-semibold uppercase tracking-widest shadow-lg shadow-pink-900/15 hover:shadow-xl hover:scale-[1.02] active:scale-95 transition-all duration-300 cursor-pointer overflow-hidden">
            
            {{-- Button Shimmer Animation --}}
            <div class="absolute inset-0 w-1/2 h-full bg-white/20 skew-x-12 -translate-x-full group-hover:translate-x-[300%] transition-transform duration-1000"></div>

            <svg class="w-4 h-4 text-white animate-bounce" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 19v-8.93a2 2 0 01.89-1.664l7-4.666a2 2 0 012.22 0l7 4.666A2 2 0 0121 10.07V19M3 19a2 2 0 002 2h14a2 2 0 002-2M3 19l6.75-4.5M21 19l-6.75-4.5M3 10l6.75 4.5M21 10l-6.75 4.5m0 0l-1.14.76a2 2 0 01-2.22 0l-1.14-.76"/>
            </svg>
            <span>Buka Undangan</span>
        </button>

    </div>
</div>
