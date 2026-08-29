{{-- ─── WELCOME / OPENING COVER SCREEN ────────────────────────── --}}
<div id="invitation-cover" id="welcome"
     x-show="!opened"
     x-transition:leave="transition ease-in-out duration-1000 transform"
     x-transition:leave-start="opacity-100 scale-100 translate-y-0"
     x-transition:leave-end="opacity-0 scale-105 -translate-y-full pointer-events-none"
     class="fixed inset-0 z-50 flex items-center justify-center overflow-hidden bg-gradient-to-b from-[#253643] via-[#466377] to-[#253643] text-white select-none"
     @if(!empty($isBuilder)) style="display: none !important;" @endif>

    {{-- Background Texture & Gebyok Motif --}}
    <div class="absolute inset-0 opacity-20 pointer-events-none bg-cover bg-center mix-blend-soft-light"
         style="background-image: url('https://images.ctfassets.net/q40z6pfqje6o/3oMlwtsh0bs1jUhtwciZj2/2c72522dd4632069357c668d07921551/Quote_6_-_Copy.jpg');"></div>

    {{-- Floating Jasmine Petals in Cover --}}
    <div class="jasmine-petal" style="width: 14px; height: 18px; top: -5%; left: 20%; animation-duration: 8.5s; animation-delay: 0s;"></div>
    <div class="jasmine-petal" style="width: 16px; height: 21px; top: -5%; left: 75%; animation-duration: 11.5s; animation-delay: 2.2s;"></div>
    <div class="jasmine-petal" style="width: 12px; height: 15px; top: -5%; left: 48%; animation-duration: 9.8s; animation-delay: 4.8s;"></div>

    {{-- 3D Flying Butterfly on Cover --}}
    <div class="kupu-kupu">
        <div class="box-kupu"></div>
    </div>
    <div class="kupu-kupu-2">
        <div class="box-kupu"></div>
    </div>

    {{-- Gebyok Arch Header Decoration --}}
    <div class="absolute top-0 left-0 right-0 h-36 sm:h-44 pointer-events-none z-10 flex justify-center items-start overflow-hidden">
        <img src="{{ asset('assets/templates/sunda-blue/gebyok_arch.png') }}" 
             alt="Gebyok Sunda" 
             class="w-full max-w-2xl object-contain -mt-4 opacity-90 filter drop-shadow-2xl">
    </div>

    {{-- Megamendung Clouds (Left & Right Sways) --}}
    <div class="absolute top-1/3 -left-12 sm:-left-8 w-44 sm:w-60 pointer-events-none z-10 opacity-85 animation-megamendung-left">
        <img src="{{ asset('assets/templates/sunda-blue/megamendung_cloud.png') }}" 
             alt="Megamendung" 
             class="w-full filter drop-shadow-xl">
    </div>
    <div class="absolute top-1/3 -right-12 sm:-right-8 w-44 sm:w-60 pointer-events-none z-10 opacity-85 animation-megamendung-right">
        <img src="{{ asset('assets/templates/sunda-blue/megamendung_cloud.png') }}" 
             alt="Megamendung" 
             class="w-full filter drop-shadow-xl">
    </div>

    {{-- Central Arched Royal Card with 3D Mouse Tilt & Glow --}}
    <div data-tilt-3d
         class="relative z-20 w-[90%] max-w-sm mx-auto px-6 py-8 rounded-[40px] text-center border-2 border-[#d4af37]/50 shadow-2xl backdrop-blur-md bg-gradient-to-b from-[#354a59]/95 via-[#293d4c]/95 to-[#22323d]/98 flex flex-col items-center justify-between min-h-[560px] max-h-[92vh] overflow-y-auto transition-transform duration-300">
        
        {{-- Top Siger Crest & Subtitle --}}
        <div class="pt-2">
            <div class="flex justify-center mb-2">
                <svg class="w-16 h-8 text-[#f5e6a3] filter drop-shadow-md animate-pulse" viewBox="0 0 100 45" fill="currentColor">
                    <path d="M50 0 L58 18 L68 10 L64 26 L76 20 L70 34 L85 30 L74 42 L50 36 L26 42 L15 30 L30 34 L24 20 L36 26 L32 10 L42 18 Z" opacity="0.95"/>
                    <circle cx="50" cy="10" r="3" fill="#ffffff"/>
                    <circle cx="35" cy="18" r="2" fill="#ffffff"/>
                    <circle cx="65" cy="18" r="2" fill="#ffffff"/>
                </svg>
            </div>
            <p class="text-[11px] uppercase tracking-[0.35em] text-[#f5e6a3] font-serif-royal font-semibold">
                <span data-builder-field="greeting_badge">{{ $couple->greeting_badge_text }}</span>
            </p>
            <p class="text-xs uppercase tracking-[0.25em] text-white/80 font-content font-medium mt-1">
                <span data-builder-field="cover_title">{{ $couple->cover_title_text }}</span>
            </p>
        </div>

        {{-- Couple Picture in Cover Frame with Glow --}}
        <div data-builder-photo="couple_photo" class="inline-block relative">@if($couple->couple_photo_url)
        <div class="relative w-28 h-36 sm:w-32 sm:h-40 my-3 shrink-0 group">
            <div class="w-full h-full rounded-t-full rounded-b-2xl overflow-hidden border-2 border-[#d4af37] shadow-xl bg-[#22323d] relative z-10 transition-transform duration-500 group-hover:scale-105">
                <img src="{{ $couple->couple_photo_url }}"
                     alt="{{ $couple->bride_name }} &amp; {{ $couple->groom_name }}"
                     class="w-full h-full object-cover animate__zoomOutIn">
            </div>
            <div class="absolute -inset-1.5 rounded-t-full rounded-b-2xl border border-[#f5e6a3]/40 pointer-events-none animate-pulse"></div>
        </div>
        @endif

        {{-- Couple Names in Smooth Script --}}
        <div class="my-auto py-2 w-full">
            <h1 class="font-title text-4xl sm:text-5xl text-[#fbf7f4] leading-tight drop-shadow-md">
                {{ $couple->bride_name }}
            </h1>
            <div class="flex items-center justify-center gap-3 my-1">
                <span class="h-px w-8 bg-[#d4af37]/60"></span>
                <span class="font-serif-royal text-xl sm:text-2xl text-[#f5e6a3] font-normal">&amp;</span>
                <span class="h-px w-8 bg-[#d4af37]/60"></span>
            </div>
            <h1 class="font-title text-4xl sm:text-5xl text-[#fbf7f4] leading-tight drop-shadow-md">
                {{ $couple->groom_name }}
            </h1>

            @if($couple->wedding_date)
            <div class="mt-3.5 inline-flex items-center gap-1.5 px-4 py-1 rounded-full border border-[#d4af37]/40 bg-[#22323d]/60 text-xs text-[#f5e6a3] font-content shadow-inner">
                <svg class="w-3 h-3 text-[#f5e6a3]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
                <span>{{ $couple->wedding_date->translatedFormat('l, d F Y') }}</span>
            </div>
            @endif
        </div></div>

        {{-- Guest Recipient & Open Button with Aura Pulse --}}
        <div class="pt-2 pb-2 w-full">
            <div class="mb-4 p-3.5 rounded-2xl bg-[#22323d]/70 border border-[#d4af37]/30 shadow-inner">
                <p class="text-[11px] text-white/80 font-content mb-1">Kepada Yth. Bapak/Ibu/Saudara/i:</p>
                <p class="font-serif-royal text-lg sm:text-xl text-[#f5e6a3] font-bold tracking-wide break-words line-clamp-2 px-1">
                    {{ $guestName ?: 'Tamu Undangan' }}
                </p>
                <p class="text-[10px] text-white/60 italic mt-1 font-content">*Mohon maaf bila ada kesalahan penulisan nama &amp; gelar</p>
            </div>

            {{-- Open Invitation Golden Button with Aura Glow --}}
            <button type="button"
                    id="button-open"
                    @click="openInvitation()" onclick="typeof openInvitationGlobal === 'function' && openInvitationGlobal()"
                    class="w-full py-3.5 px-6 rounded-2xl font-content font-bold text-sm text-[#22323d] bg-gradient-to-r from-[#f7e7a9] via-[#d4af37] to-[#caa02b] hover:from-[#ffffff] hover:to-[#f5e6a3] transition-all transform hover:scale-[1.03] active:scale-[0.98] shadow-xl flex items-center justify-center gap-2.5 group cursor-pointer border border-[#fff2b2]/60 gold-aura-pulse">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-[#22323d] transition-transform duration-300 group-hover:scale-110 group-hover:rotate-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                </svg>
                <span class="tracking-wide uppercase text-xs">Buka Undangan</span>
            </button>
        </div>
    </div>

    {{-- 3D Foreground Layered Botanical Bushes & Flowers --}}
    <div class="absolute bottom-0 left-0 right-0 pointer-events-none z-30 overflow-hidden flex justify-between items-end">
        {{-- Left Bush & Flower Stem --}}
        <div class="relative flex items-end -mb-4 -ml-6 sm:-ml-4">
            <img src="{{ asset('assets/templates/sunda-blue/bush_white_rose.png') }}" 
                 alt="Botanical Bush" 
                 class="w-36 sm:w-52 object-contain animation-flora-sway-left filter drop-shadow-2xl opacity-95">
            <img src="{{ asset('assets/templates/sunda-blue/flower_pink_stem.png') }}" 
                 alt="Flower Stem" 
                 class="absolute -top-16 left-16 sm:left-24 w-16 sm:w-24 object-contain animation-stem-sway-left filter drop-shadow-xl opacity-90">
        </div>

        {{-- Right Bush & Flower Stem --}}
        <div class="relative flex items-end -mb-4 -mr-6 sm:-mr-4">
            <img src="{{ asset('assets/templates/sunda-blue/flower_pink_stem.png') }}" 
                 alt="Flower Stem" 
                 class="absolute -top-16 right-16 sm:right-24 w-16 sm:w-24 object-contain animation-stem-sway-right filter drop-shadow-xl opacity-90">
            <img src="{{ asset('assets/templates/sunda-blue/bush_white_rose.png') }}" 
                 alt="Botanical Bush" 
                 class="w-36 sm:w-52 object-contain animation-flora-sway-right filter drop-shadow-2xl opacity-95">
        </div>
    </div>

    {{-- Bottom Floral Grass Base Divider --}}
    <div class="absolute bottom-0 left-0 right-0 h-16 pointer-events-none z-10 opacity-75 bg-repeat-x bg-bottom"
         style="background-image: url('https://images.ctfassets.net/q40z6pfqje6o/7E9r8DQIacHcVcxCCs2Lo3/62f3197fb320a270fa750e0238505cd1/rmputblu.png'); background-size: contain;"></div>
</div>
