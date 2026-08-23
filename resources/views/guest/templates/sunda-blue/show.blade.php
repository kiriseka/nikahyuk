<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $couple->bride_name }} & {{ $couple->groom_name }} — Undangan Pernikahan Tradisional Sunda</title>
    <meta name="description" content="Undangan Pernikahan {{ $couple->bride_name }} & {{ $couple->groom_name }} - {{ $couple->wedding_date?->translatedFormat('d F Y') }}">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles

    {{-- Google Fonts (Cinzel, Great Vibes, Amiri Arabic, Plus Jakarta Sans, Anek Kannada) --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Amiri:ital,wght@0,400;0,700;1,400&family=Anek+Kannada:wght@300;400;500;600;700&family=Cinzel:wght@500;600;700;800;900&family=Great+Vibes&family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    {{-- Leaflet.js for Maps --}}
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" defer></script>

    {{-- Sunda Blue Custom Styles & Animations --}}
    <style>
        :root {
            --c-primary: #526f84;
            --c-primary-light: #6a8ba3;
            --c-primary-dark: #354a59;
            --c-primary-deep: #22323d;
            --c-gold: #d4af37;
            --c-gold-light: #f5e6a3;
            --c-gold-dark: #9d7c1a;
            --c-secondary: #fbf7f4;
            --c-cream: #f4ece6;
            --c-dark: #37474f;
            --c-text: #45535e;
            --font-title: 'Great Vibes', cursive;
            --font-serif: 'Cinzel', serif;
            --font-arabic: 'Amiri', serif;
            --font-content: 'Plus Jakarta Sans', 'Anek Kannada', sans-serif;
        }

        body {
            font-family: var(--font-content);
            background-color: var(--c-primary);
            color: var(--c-secondary);
            margin: 0;
            padding: 0;
            overflow-x: hidden;
        }

        .font-title {
            font-family: var(--font-title);
        }

        .font-serif-royal {
            font-family: var(--font-serif);
            letter-spacing: 0.12em;
        }

        .font-arabic {
            font-family: var(--font-arabic);
            direction: rtl;
        }

        .font-content {
            font-family: var(--font-content);
        }

        /* Gold Gradient Text & Elements */
        .gold-gradient-text {
            background: linear-gradient(135deg, #fff2b2 0%, #d4af37 50%, #aa8010 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .gold-border-glow {
            border: 1px solid rgba(212, 175, 55, 0.4);
            box-shadow: 0 0 15px rgba(212, 175, 55, 0.15);
        }

        .gold-shimmer {
            background: linear-gradient(90deg, rgba(212,175,55,0) 0%, rgba(245,230,163,0.4) 50%, rgba(212,175,55,0) 100%);
            background-size: 200% 100%;
            animation: shimmer 3s infinite linear;
        }

        @keyframes shimmer {
            0% { background-position: -200% 0; }
            100% { background-position: 200% 0; }
        }

        /* 3D Butterfly Animations */
        .kupu-kupu {
            width: 70px;
            position: absolute;
            top: 20%;
            left: -15%;
            z-index: 30;
            pointer-events: none;
            animation: kupuPath1 22s infinite linear, butterflyBlink 1.2s infinite alternate;
        }

        .kupu-kupu-2 {
            width: 55px;
            position: absolute;
            top: 60%;
            left: -15%;
            z-index: 30;
            pointer-events: none;
            animation: kupuPath2 26s 7s infinite linear, butterflyBlink 1s infinite alternate;
        }

        .box-kupu {
            width: 70px;
            height: 46px;
            display: flex;
            perspective: 350px;
        }

        .box-kupu::before,
        .box-kupu::after {
            content: "";
            flex: 1;
            background-image: url("https://images.ctfassets.net/q40z6pfqje6o/Fntc43GndHl6LOSq21yB3/314cba68ce1d36b3ab99d4d4d59aa419/jkhjkh.png");
            background-size: 200% 100%;
            animation: leftWing 0.4s ease-in-out infinite alternate;
            transform-origin: right center;
            filter: drop-shadow(0 4px 6px rgba(0,0,0,0.3));
        }

        .box-kupu::after {
            background-position: right;
            animation-name: rightWing;
            transform-origin: left center;
        }

        @keyframes leftWing {
            from { transform: rotateY(-15deg); }
            to { transform: rotateY(65deg); }
        }

        @keyframes rightWing {
            from { transform: rotateY(15deg); }
            to { transform: rotateY(-65deg); }
        }

        @keyframes butterflyBlink {
            0% { transform: scale(1) translateY(0); }
            100% { transform: scale(0.88) translateY(-6px); }
        }

        @keyframes kupuPath1 {
            0% { left: -15%; top: 18%; opacity: 0; transform: rotate(10deg); }
            5% { opacity: 1; }
            35% { top: 38%; transform: rotate(5deg); }
            70% { top: 15%; transform: rotate(-5deg); }
            95% { opacity: 1; }
            100% { left: 115%; top: 8%; opacity: 0; transform: rotate(0deg); }
        }

        @keyframes kupuPath2 {
            0% { left: -15%; top: 70%; opacity: 0; transform: rotate(-15deg); }
            6% { opacity: 0.9; }
            45% { top: 48%; transform: rotate(10deg); }
            75% { top: 65%; transform: rotate(-8deg); }
            94% { opacity: 0.9; }
            100% { left: 115%; top: 40%; opacity: 0; transform: rotate(5deg); }
        }

        /* Drifting Jasmine Petals (Roncean Melati) */
        .jasmine-petal {
            position: absolute;
            background: radial-gradient(circle at 30% 30%, #ffffff, #f4ece6 70%, #d8caa8 100%);
            border-radius: 50% 0 50% 50%;
            pointer-events: none;
            opacity: 0.75;
            box-shadow: 0 2px 4px rgba(0,0,0,0.08);
            animation: fallAndSway linear infinite;
        }

        @keyframes fallAndSway {
            0% {
                transform: translate(0, -10px) rotate(0deg) scale(0.8);
                opacity: 0;
            }
            10% {
                opacity: 0.8;
            }
            50% {
                transform: translate(35px, 50vh) rotate(180deg) scale(1);
            }
            90% {
                opacity: 0.8;
            }
            100% {
                transform: translate(-20px, 105vh) rotate(360deg) scale(0.7);
                opacity: 0;
            }
        }

        /* Megamendung Sways */
        .animation-tree-left,
        .animation-megamendung-left {
            animation: treeLeftSway 4s ease-in-out infinite alternate;
        }

        .animation-tree-right,
        .animation-megamendung-right {
            animation: treeRightSway 3.6s ease-in-out infinite alternate;
        }

        @keyframes treeLeftSway {
            from { transform: rotate(0deg) translateY(0); }
            to { transform: rotate(3.5deg) translateY(-4px); }
        }

        @keyframes treeRightSway {
            from { transform: scaleX(-1) rotate(0deg) translateY(0); }
            to { transform: scaleX(-1) rotate(-3.5deg) translateY(-4px); }
        }

        @keyframes zoomOutIn {
            0% { transform: scale(1.1); }
            100% { transform: scale(1); }
        }

        .animate__zoomOutIn {
            animation: zoomOutIn 2.5s ease-out;
        }

        /* Smooth glassmorphic card */
        .sunda-card {
            background: #fbf7f4;
            color: #37474f;
            border-radius: 28px;
            box-shadow: 0 20px 40px -15px rgba(26, 42, 53, 0.4), 0 0 0 1px rgba(212, 175, 55, 0.25);
            position: relative;
        }

        /* Ornate corner flourish */
        .corner-flourish {
            position: absolute;
            width: 32px;
            height: 32px;
            pointer-events: none;
            opacity: 0.6;
        }
        .corner-flourish-tl { top: 10px; left: 10px; }
        .corner-flourish-tr { top: 10px; right: 10px; transform: scaleX(-1); }
        .corner-flourish-bl { bottom: 10px; left: 10px; transform: scaleY(-1); }
        .corner-flourish-br { bottom: 10px; right: 10px; transform: scale(-1); }
    </style>
</head>

<body class="antialiased selection:bg-[#354a59] selection:text-white"
      x-data="{
          opened: false,
          openInvitation() {
              this.opened = true;
              window.dispatchEvent(new CustomEvent('start-audio'));
          }
      }"
      :class="{ 'overflow-hidden': !opened }">

    {{-- ─── OPENING WELCOME COVER SCREEN (Mobile & Desktop Overlay) ── --}}
    @include('guest.templates.sunda-blue._cover', ['couple' => $couple, 'guestName' => $guestName])

    {{-- ─── MAIN INVITATION CONTENT CONTAINER ─────────────────────── --}}
    <div class="min-h-screen flex flex-col lg:flex-row bg-[#526f84] text-white">

        {{-- ─── DESKTOP LEFT STICKY HERO (Visible on 1024px+) ──────── --}}
        <div class="hidden lg:flex lg:w-5/12 xl:w-1/2 sticky top-0 h-screen bg-gradient-to-b from-[#354a59] via-[#526f84] to-[#354a59] flex-col justify-between p-12 overflow-hidden border-r border-[#d4af37]/30 text-center relative shadow-2xl">
            
            {{-- Background Texture & Batik Megamendung --}}
            <div class="absolute inset-0 opacity-15 pointer-events-none bg-cover bg-center mix-blend-overlay"
                 style="background-image: url('https://images.ctfassets.net/q40z6pfqje6o/3oMlwtsh0bs1jUhtwciZj2/2c72522dd4632069357c668d07921551/Quote_6_-_Copy.jpg');"></div>

            {{-- Floating Jasmine Petals Animation in Left Banner --}}
            <div class="jasmine-petal" style="width: 14px; height: 18px; top: -5%; left: 20%; animation-duration: 9s; animation-delay: 0s;"></div>
            <div class="jasmine-petal" style="width: 12px; height: 16px; top: -5%; left: 70%; animation-duration: 12s; animation-delay: 3s;"></div>
            <div class="jasmine-petal" style="width: 16px; height: 20px; top: -5%; left: 45%; animation-duration: 11s; animation-delay: 6s;"></div>

            {{-- 3D Flying Butterfly on Left Banner --}}
            <div class="kupu-kupu">
                <div class="box-kupu"></div>
            </div>

            {{-- Top Details with Siger Sunda Crest --}}
            <div class="relative z-10 pt-4">
                {{-- Siger Sunda Minimal Vector Crest --}}
                <div class="flex justify-center mb-3">
                    <svg class="w-16 h-8 text-[#f5e6a3]" viewBox="0 0 100 45" fill="currentColor">
                        <path d="M50 0 L58 18 L68 10 L64 26 L76 20 L70 34 L85 30 L74 42 L50 36 L26 42 L15 30 L30 34 L24 20 L36 26 L32 10 L42 18 Z" opacity="0.9"/>
                        <circle cx="50" cy="10" r="3" fill="#ffffff"/>
                        <circle cx="35" cy="18" r="2" fill="#ffffff"/>
                        <circle cx="65" cy="18" r="2" fill="#ffffff"/>
                    </svg>
                </div>

                <p class="text-xs uppercase tracking-[0.35em] text-[#f5e6a3] font-serif-royal font-semibold">
                    Walimatul 'Ursy
                </p>
                <h2 class="text-sm uppercase tracking-[0.25em] text-white/90 font-content font-semibold mt-1">
                    The Wedding Of
                </h2>
            </div>

            {{-- Center Portrait & Couple Name --}}
            <div class="relative z-10 my-auto py-4">
                <div class="relative mx-auto w-56 xl:w-64 mb-6">
                    {{-- Ornate Outer Glow Frame --}}
                    <div class="absolute -inset-2 rounded-t-[999px] rounded-b-3xl border border-[#d4af37]/40 pointer-events-none"></div>
                    <div class="aspect-[3/4] rounded-t-[999px] rounded-b-2xl overflow-hidden border-3 border-[#f5e6a3] shadow-2xl bg-[#354a59]/60 relative z-10">
                        @if($couple->couple_photo_url)
                        <img src="{{ $couple->couple_photo_url }}"
                             alt="{{ $couple->bride_name }} & {{ $couple->groom_name }}"
                             class="w-full h-full object-cover">
                        @else
                        <img src="https://images.ctfassets.net/q40z6pfqje6o/7C7zA895X4sdWcuXGVArlu/4f510cd4b7c91657ba164a737239d231/framejv.png"
                             alt="{{ $couple->bride_name }} & {{ $couple->groom_name }}"
                             class="w-full h-full object-cover">
                        @endif
                    </div>
                </div>

                <h1 class="font-title text-5xl xl:text-6xl text-[#fbf7f4] leading-tight drop-shadow-lg">
                    {{ $couple->bride_name }}
                </h1>
                <div class="flex items-center justify-center gap-3 my-1">
                    <span class="h-px w-10 bg-[#d4af37]/60"></span>
                    <span class="text-2xl font-serif-royal text-[#f5e6a3] font-normal">&amp;</span>
                    <span class="h-px w-10 bg-[#d4af37]/60"></span>
                </div>
                <h1 class="font-title text-5xl xl:text-6xl text-[#fbf7f4] leading-tight drop-shadow-lg">
                    {{ $couple->groom_name }}
                </h1>

                @if($couple->wedding_date)
                <div class="mt-4 inline-flex items-center gap-2 px-5 py-1.5 rounded-full bg-[#22323d]/50 border border-[#d4af37]/40 shadow-inner">
                    <svg class="w-3.5 h-3.5 text-[#f5e6a3]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                    <span class="font-content text-xs text-[#fbf7f4] font-medium tracking-wide">
                        {{ $couple->wedding_date->translatedFormat('l, d F Y') }}
                    </span>
                </div>
                @endif
            </div>

            {{-- Bottom Recipient Banner --}}
            <div class="relative z-10 pb-4">
                <div class="inline-block px-6 py-2.5 rounded-full bg-[#22323d]/60 border border-[#d4af37]/35 text-xs text-[#fbf7f4] font-content backdrop-blur-xs shadow-lg">
                    <span class="text-white/70">Kepada Yth:</span>
                    <strong class="font-semibold text-[#f5e6a3] ml-1">{{ $guestName ?: 'Tamu Undangan' }}</strong>
                </div>
            </div>

            {{-- Bottom Grass Divider --}}
            <div class="absolute bottom-0 left-0 right-0 h-14 pointer-events-none z-10 opacity-70 bg-repeat-x bg-bottom"
                 style="background-image: url('https://images.ctfassets.net/q40z6pfqje6o/7E9r8DQIacHcVcxCCs2Lo3/62f3197fb320a270fa750e0238505cd1/rmputblu.png'); background-size: contain;"></div>
        </div>

        {{-- ─── RIGHT SCROLLABLE INVITATION CANVAS ───────────────────── --}}
        <div class="w-full lg:w-7/12 xl:w-1/2 min-h-screen relative overflow-x-hidden">

            {{-- Global Falling Jasmine Petals on Scroll Canvas --}}
            <div class="jasmine-petal" style="width: 12px; height: 15px; top: -5%; left: 15%; animation-duration: 10s; animation-delay: 1s;"></div>
            <div class="jasmine-petal" style="width: 15px; height: 18px; top: -5%; left: 80%; animation-duration: 13s; animation-delay: 4s;"></div>
            <div class="jasmine-petal" style="width: 10px; height: 14px; top: -5%; left: 50%; animation-duration: 11s; animation-delay: 8s;"></div>

            {{-- 3D Flying Butterflies --}}
            <div class="kupu-kupu">
                <div class="box-kupu"></div>
            </div>
            <div class="kupu-kupu-2">
                <div class="box-kupu"></div>
            </div>

            {{-- 1. Hero Header --}}
            @include('guest.templates.sunda-blue._hero', ['couple' => $couple, 'guestName' => $guestName])

            {{-- 2. Quran Verse Quote --}}
            @if($couple->hasSection('quote'))
            @include('guest.templates.sunda-blue._quote', ['couple' => $couple])
            @endif

            {{-- 3. Bride & Groom Profiles --}}
            @include('guest.templates.sunda-blue._profile', ['couple' => $couple])

            {{-- 4. Countdown Timer --}}
            @if($couple->hasSection('countdown'))
            @include('guest.templates.sunda-blue._countdown', ['couple' => $couple])
            @endif

            {{-- 5. Events / Timeline --}}
            @if($couple->hasSection('events') && $couple->events->isNotEmpty())
            @include('guest.templates.sunda-blue._events', ['couple' => $couple])
            @endif

            {{-- 6. Location Map --}}
            @if($couple->hasSection('location') && ($couple->venue_name || $couple->venue_address || $couple->maps_url || ($couple->venue_lat && $couple->venue_lng)))
            @include('guest.templates.sunda-blue._map', ['couple' => $couple])
            @endif

            {{-- 7. Love Story --}}
            @if($couple->hasSection('story') && !empty($couple->story))
            @include('guest.templates.sunda-blue._story', ['couple' => $couple])
            @endif

            {{-- 8. Photo Gallery --}}
            @if($couple->hasSection('gallery') && $couple->galleryPhotos->isNotEmpty())
            @include('guest.templates.sunda-blue._gallery', ['couple' => $couple])
            @endif

            {{-- 9. Digital Gifts / Angpao --}}
            @if($couple->hasSection('gift') && $couple->giftAccounts->isNotEmpty())
            @include('guest.templates.sunda-blue._gift', ['couple' => $couple])
            @endif

            {{-- 10. RSVP Form --}}
            @if($couple->hasSection('rsvp'))
            @include('guest.templates.sunda-blue._rsvp', ['couple' => $couple, 'guestName' => $guestName])
            @endif

            {{-- 11. Guestbook Wishes --}}
            @if($couple->hasSection('guestbook'))
            @include('guest.templates.sunda-blue._guestbook', ['couple' => $couple, 'guestName' => $guestName])
            @endif

            {{-- 12. Closing & Footer --}}
            @include('guest.templates.sunda-blue._footer', ['couple' => $couple])

        </div>
    </div>

    {{-- ─── FLOATING BOTTOM NAVIGATION DOCK ───────────────────────── --}}
    @include('guest.templates.sunda-blue._floating_dock', ['couple' => $couple])

    {{-- ─── FLOATING AUDIO PLAYER ─────────────────────────────────── --}}
    @include('guest.templates.sunda-blue._audio_player', ['couple' => $couple])

    @livewireScripts
    @stack('scripts')
</body>
</html>
