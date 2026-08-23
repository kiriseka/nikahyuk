{{-- ─── HERO HEADER ────────────────────────────────────────── --}}
<section id="hero" class="relative py-16 px-6 text-center overflow-hidden bg-[#637f94] text-white">
    {{-- Floral Grass Divider at Bottom --}}
    <div class="absolute bottom-0 left-0 right-0 h-16 pointer-events-none z-10 opacity-70 bg-repeat-x bg-bottom"
         style="background-image: url('https://images.ctfassets.net/q40z6pfqje6o/7E9r8DQIacHcVcxCCs2Lo3/62f3197fb320a270fa750e0238505cd1/rmputblu.png'); background-size: contain;"></div>

    {{-- Megamendung Clouds Sways --}}
    <div class="absolute top-8 -left-10 w-36 pointer-events-none z-0 opacity-60 animation-tree-left">
        <svg viewBox="0 0 200 100" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M10,80 Q30,40 60,60 Q90,20 130,50 Q170,30 190,70 C160,95 40,95 10,80 Z" fill="#414e53" opacity="0.6"/>
            <path d="M25,75 Q45,45 70,62 Q95,30 130,55 Q160,40 175,72 C150,90 50,90 25,75 Z" fill="#f2e8e8" opacity="0.5"/>
        </svg>
    </div>
    <div class="absolute top-12 -right-10 w-36 pointer-events-none z-0 opacity-60 animation-tree-right transform scale-x-[-1]">
        <svg viewBox="0 0 200 100" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M10,80 Q30,40 60,60 Q90,20 130,50 Q170,30 190,70 C160,95 40,95 10,80 Z" fill="#414e53" opacity="0.6"/>
            <path d="M25,75 Q45,45 70,62 Q95,30 130,55 Q160,40 175,72 C150,90 50,90 25,75 Z" fill="#f2e8e8" opacity="0.5"/>
        </svg>
    </div>

    <div class="relative z-10 max-w-lg mx-auto">
        <p class="text-xs uppercase tracking-[0.3em] text-[#f2e8e8]/90 font-medium font-content mb-3">
            Walimatul 'Ursy
        </p>
        <h2 class="text-sm uppercase tracking-[0.2em] text-[#f2e8e8] font-bold font-content mb-6">
            The Wedding Of
        </h2>

        {{-- Arched Couple Photo Frame --}}
        <div class="relative mx-auto w-56 sm:w-64 mb-6">
            <div class="aspect-[3/4] rounded-t-[999px] rounded-b-2xl overflow-hidden border-4 border-[#f2e8e8] shadow-2xl bg-[#414e53]/50 relative z-10">
                @if($couple->galleryPhotos->isNotEmpty())
                <img src="{{ $couple->galleryPhotos->first()->url }}"
                     alt="{{ $couple->bride_name }} & {{ $couple->groom_name }}"
                     class="w-full h-full object-cover animate__zoomOutIn">
                @else
                <img src="https://images.ctfassets.net/q40z6pfqje6o/7C7zA895X4sdWcuXGVArlu/4f510cd4b7c91657ba164a737239d231/framejv.png"
                     alt="{{ $couple->bride_name }} & {{ $couple->groom_name }}"
                     class="w-full h-full object-cover">
                @endif
            </div>

            {{-- Decorative Outer Glow Frame --}}
            <div class="absolute -inset-2 rounded-t-[999px] rounded-b-3xl border border-[#f2e8e8]/40 pointer-events-none -z-0"></div>
        </div>

        {{-- Couple Names in Style Script --}}
        <h1 class="font-title text-5xl sm:text-6xl text-[#f2e8e8] leading-tight mb-2 drop-shadow-md">
            {{ $couple->bride_name }} <span class="font-content text-2xl font-light text-[#f2e8e8]/80">&amp;</span> {{ $couple->groom_name }}
        </h1>

        @if($couple->wedding_date)
        <p class="font-content text-sm text-[#f2e8e8]/95 font-medium tracking-wide mt-3">
            {{ $couple->wedding_date->translatedFormat('l, d F Y') }}
        </p>
        @endif
    </div>
</section>
