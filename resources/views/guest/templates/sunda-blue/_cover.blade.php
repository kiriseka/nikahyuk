{{-- ─── WELCOME / OPENING COVER ──────────────────────────────── --}}
<div id="welcome"
     x-show="!opened"
     x-transition:leave="transition ease-in duration-700 transform"
     x-transition:leave-start="opacity-100 translate-y-0"
     x-transition:leave-end="opacity-0 -translate-y-full"
     class="fixed inset-0 z-50 flex items-center justify-center overflow-hidden bg-[#637f94] text-white">

    {{-- Background Texture & Gebyok Top Frame --}}
    <div class="absolute inset-0 opacity-25 pointer-events-none bg-cover bg-center"
         style="background-image: url('https://images.ctfassets.net/q40z6pfqje6o/3oMlwtsh0bs1jUhtwciZj2/2c72522dd4632069357c668d07921551/Quote_6_-_Copy.jpg');"></div>

    {{-- Gebyok Arch Header Decoration --}}
    <div class="absolute top-0 left-0 right-0 h-40 pointer-events-none z-10 flex justify-center">
        <svg class="w-full max-w-lg h-28 opacity-90" viewBox="0 0 500 120" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M0,0 L500,0 L500,60 C400,100 350,115 250,115 C150,115 100,100 0,60 Z" fill="#414e53" opacity="0.4"/>
            <path d="M0,0 L500,0 L500,45 C380,85 330,95 250,95 C170,95 120,85 0,45 Z" fill="#2d3748" opacity="0.6"/>
            <circle cx="250" cy="50" r="30" fill="#f2e8e8" opacity="0.15"/>
            <path d="M220,50 Q250,20 280,50 Q250,80 220,50" stroke="#f2e8e8" stroke-width="2" fill="none" opacity="0.7"/>
        </svg>
    </div>

    {{-- 3D Flying Butterfly Animation --}}
    <div class="kupu-kupu pointer-events-none">
        <div class="box-kupu"></div>
    </div>

    {{-- Megamendung Clouds (Left & Right) --}}
    <div class="absolute top-1/4 -left-12 w-44 pointer-events-none z-10 opacity-75 animation-tree-left">
        <svg viewBox="0 0 200 100" fill="none" xmlns="http://www.w3.org/2000/svg" class="w-full">
            <path d="M10,80 Q30,40 60,60 Q90,20 130,50 Q170,30 190,70 C160,95 40,95 10,80 Z" fill="#414e53" opacity="0.5"/>
            <path d="M25,75 Q45,45 70,62 Q95,30 130,55 Q160,40 175,72 C150,90 50,90 25,75 Z" fill="#f2e8e8" opacity="0.4"/>
        </svg>
    </div>
    <div class="absolute top-1/4 -right-12 w-44 pointer-events-none z-10 opacity-75 animation-tree-right transform scale-x-[-1]">
        <svg viewBox="0 0 200 100" fill="none" xmlns="http://www.w3.org/2000/svg" class="w-full">
            <path d="M10,80 Q30,40 60,60 Q90,20 130,50 Q170,30 190,70 C160,95 40,95 10,80 Z" fill="#414e53" opacity="0.5"/>
            <path d="M25,75 Q45,45 70,62 Q95,30 130,55 Q160,40 175,72 C150,90 50,90 25,75 Z" fill="#f2e8e8" opacity="0.4"/>
        </svg>
    </div>

    {{-- Central Arched Card --}}
    <div class="relative z-20 w-[88%] max-w-sm mx-auto p-6 sm:p-8 rounded-[999px] text-center border border-[#f2e8e8]/50 shadow-2xl backdrop-blur-md bg-[#637f94]/85 flex flex-col items-center justify-between min-h-[580px] my-auto">
        
        {{-- Top Title --}}
        <div class="pt-6">
            <p class="text-xs uppercase tracking-[0.25em] text-[#f2e8e8]/90 font-medium font-content">
                The Wedding Of
            </p>
        </div>

        {{-- Couple Names in Script --}}
        <div class="my-auto py-4">
            <h1 class="font-title text-4xl sm:text-5xl text-[#f2e8e8] leading-tight drop-shadow-md">
                <span class="block">{{ $couple->bride_name }}</span>
                <span class="block text-2xl sm:text-3xl my-1 text-[#f2e8e8]/80 font-normal">&amp;</span>
                <span class="block">{{ $couple->groom_name }}</span>
            </h1>

            @if($couple->wedding_date)
            <div class="mt-4 inline-block px-4 py-1 rounded-full border border-[#f2e8e8]/40 bg-[#414e53]/40 text-xs text-[#f2e8e8] font-content">
                {{ $couple->wedding_date->translatedFormat('l, d F Y') }}
            </div>
            @endif
        </div>

        {{-- Guest Recipient & Open Button --}}
        <div class="pb-6 w-full">
            <div class="mb-5 p-3 rounded-2xl bg-[#414e53]/30 border border-[#f2e8e8]/20">
                <p class="text-[11px] text-[#f2e8e8]/80 font-content mb-1">Kepada Yth. Bapak/Ibu/Saudara/i:</p>
                <p class="font-title text-2xl text-[#f2e8e8] font-semibold tracking-wide truncate">
                    {{ $guestName ?: 'Tamu Undangan' }}
                </p>
                <p class="text-[10px] text-[#f2e8e8]/70 italic mt-0.5 font-content">*Mohon maaf bila ada kesalahan penulisan nama &amp; gelar</p>
            </div>

            {{-- Open Invitation Button --}}
            <button type="button"
                    id="button-open"
                    @click="openInvitation()"
                    class="w-full py-3.5 px-6 rounded-xl font-content font-semibold text-sm text-[#414e53] bg-[#f2e8e8] hover:bg-white transition-all transform hover:scale-[1.02] active:scale-[0.98] shadow-lg flex items-center justify-center gap-2 group cursor-pointer">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-[#414e53] transition-transform group-hover:rotate-12" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                </svg>
                <span>Buka Undangan</span>
            </button>
        </div>
    </div>

    {{-- Bottom Gebyok Pillar Base Decoration --}}
    <div class="absolute bottom-0 left-0 right-0 h-16 pointer-events-none z-10 opacity-70 bg-repeat-x bg-bottom"
         style="background-image: url('https://images.ctfassets.net/q40z6pfqje6o/7E9r8DQIacHcVcxCCs2Lo3/62f3197fb320a270fa750e0238505cd1/rmputblu.png'); background-size: contain;"></div>
</div>
