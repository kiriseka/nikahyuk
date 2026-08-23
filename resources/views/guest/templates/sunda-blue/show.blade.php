<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $couple->bride_name }} & {{ $couple->groom_name }} — Undangan Pernikahan</title>
    <meta name="description" content="Undangan Pernikahan {{ $couple->bride_name }} & {{ $couple->groom_name }} - {{ $couple->wedding_date?->translatedFormat('d F Y') }}">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles

    {{-- Google Fonts (Style Script & Anek Kannada) --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Anek+Kannada:wght@300;400;500;600;700&family=Style+Script&display=swap" rel="stylesheet">

    {{-- Leaflet.js --}}
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" defer></script>

    {{-- Sunda Blue Custom Styles & Animations --}}
    <style>
        :root {
            --c-primary: #637f94;
            --c-secondary: #f2e8e8;
            --c-dark: #414e53;
            --c-text: #45535e;
            --font-title: 'Style Script', cursive;
            --font-content: 'Anek Kannada', sans-serif;
        }

        body {
            font-family: var(--font-content);
            background-color: var(--c-primary);
            color: var(--c-secondary);
            margin: 0;
            padding: 0;
        }

        .font-title {
            font-family: var(--font-title);
        }

        .font-content {
            font-family: var(--font-content);
        }

        /* 3D Butterfly Animations */
        .kupu-kupu {
            width: 80px;
            position: absolute;
            top: 20%;
            left: -20%;
            z-index: 25;
            animation: kupu 18s infinite linear, blinksize 1s infinite alternate;
        }

        .box-kupu {
            width: 80px;
            height: 50px;
            display: flex;
            perspective: 300px;
        }

        .box-kupu::before,
        .box-kupu::after {
            content: "";
            flex: 1;
            background-image: url("https://images.ctfassets.net/q40z6pfqje6o/Fntc43GndHl6LOSq21yB3/314cba68ce1d36b3ab99d4d4d59aa419/jkhjkh.png");
            background-size: 200% 100%;
            animation: leftWing 0.5s linear infinite alternate;
            transform-origin: right center;
        }

        .box-kupu::after {
            background-position: right;
            animation-name: rightWing;
            transform-origin: left center;
        }

        @keyframes leftWing {
            from { transform: rotateY(-15deg); }
            to { transform: rotateY(60deg); }
        }

        @keyframes rightWing {
            from { transform: rotateY(15deg); }
            to { transform: rotateY(-60deg); }
        }

        @keyframes blinksize {
            0% { transform: scale(1); }
            100% { transform: scale(0.85); }
        }

        @keyframes kupu {
            0% { left: -20%; top: 15%; opacity: 0; }
            5% { opacity: 1; }
            40% { top: 35%; }
            70% { top: 10%; }
            100% { left: 120%; top: 5%; opacity: 0; }
        }

        /* Floral Sways */
        .animation-tree-left {
            animation: treeLeftSway 3s ease-in-out infinite alternate;
        }

        .animation-tree-right {
            animation: treeRightSway 2.8s ease-in-out infinite alternate;
        }

        @keyframes treeLeftSway {
            from { transform: rotate(0deg); }
            to { transform: rotate(4deg); }
        }

        @keyframes treeRightSway {
            from { transform: scaleX(-1) rotate(0deg); }
            to { transform: scaleX(-1) rotate(-4deg); }
        }

        @keyframes zoomOutIn {
            0% { transform: scale(1.15); }
            100% { transform: scale(1); }
        }

        .animate__zoomOutIn {
            animation: zoomOutIn 2.5s ease-out;
        }
    </style>
</head>

<body class="antialiased selection:bg-[#414e53] selection:text-white"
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
    <div class="min-h-screen flex flex-col lg:flex-row bg-[#637f94] text-white">

        {{-- ─── DESKTOP LEFT STICKY HERO (Visible on 1024px+) ──────── --}}
        <div class="hidden lg:flex lg:w-5/12 xl:w-1/2 sticky top-0 h-screen bg-[#637f94] flex-col justify-between p-12 overflow-hidden border-r border-[#f2e8e8]/20 text-center relative">
            {{-- Background Texture --}}
            <div class="absolute inset-0 opacity-20 pointer-events-none bg-cover bg-center"
                 style="background-image: url('https://images.ctfassets.net/q40z6pfqje6o/3oMlwtsh0bs1jUhtwciZj2/2c72522dd4632069357c668d07921551/Quote_6_-_Copy.jpg');"></div>

            {{-- 3D Flying Butterfly on Left Banner --}}
            <div class="kupu-kupu pointer-events-none">
                <div class="box-kupu"></div>
            </div>

            {{-- Top Details --}}
            <div class="relative z-10 pt-4">
                <p class="text-xs uppercase tracking-[0.3em] text-[#f2e8e8]/90 font-medium font-content">
                    Walimatul 'Ursy
                </p>
                <p class="text-sm uppercase tracking-[0.2em] text-[#f2e8e8] font-bold font-content mt-1">
                    The Wedding Of
                </p>
            </div>

            {{-- Center Portrait & Couple Name --}}
            <div class="relative z-10 my-auto py-6">
                <div class="relative mx-auto w-56 xl:w-64 mb-6">
                    <div class="aspect-[3/4] rounded-t-[999px] rounded-b-2xl overflow-hidden border-4 border-[#f2e8e8] shadow-2xl bg-[#414e53]/50">
                        @if($couple->galleryPhotos->isNotEmpty())
                        <img src="{{ $couple->galleryPhotos->first()->url }}"
                             alt="{{ $couple->bride_name }} & {{ $couple->groom_name }}"
                             class="w-full h-full object-cover">
                        @else
                        <img src="https://images.ctfassets.net/q40z6pfqje6o/7C7zA895X4sdWcuXGVArlu/4f510cd4b7c91657ba164a737239d231/framejv.png"
                             alt="{{ $couple->bride_name }} & {{ $couple->groom_name }}"
                             class="w-full h-full object-cover">
                        @endif
                    </div>
                </div>

                <h1 class="font-title text-5xl xl:text-6xl text-[#f2e8e8] leading-tight drop-shadow-md">
                    {{ $couple->bride_name }} <span class="text-2xl font-content font-light text-[#f2e8e8]/80">&amp;</span> {{ $couple->groom_name }}
                </h1>

                @if($couple->wedding_date)
                <p class="font-content text-sm text-[#f2e8e8]/90 font-medium tracking-wide mt-3">
                    {{ $couple->wedding_date->translatedFormat('l, d F Y') }}
                </p>
                @endif
            </div>

            {{-- Bottom Recipient Banner --}}
            <div class="relative z-10 pb-4">
                <div class="inline-block px-6 py-2 rounded-full bg-[#414e53]/40 border border-[#f2e8e8]/25 text-xs text-[#f2e8e8] font-content">
                    Kepada Yth: <strong class="font-semibold text-white">{{ $guestName ?: 'Tamu Undangan' }}</strong>
                </div>
            </div>

            {{-- Bottom Grass Divider --}}
            <div class="absolute bottom-0 left-0 right-0 h-12 pointer-events-none z-10 opacity-70 bg-repeat-x bg-bottom"
                 style="background-image: url('https://images.ctfassets.net/q40z6pfqje6o/7E9r8DQIacHcVcxCCs2Lo3/62f3197fb320a270fa750e0238505cd1/rmputblu.png'); background-size: contain;"></div>
        </div>

        {{-- ─── RIGHT SCROLLABLE INVITATION CANVAS ───────────────────── --}}
        <div class="w-full lg:w-7/12 xl:w-1/2 min-h-screen relative overflow-x-hidden">

            {{-- 1. Hero Header --}}
            @include('guest.templates.sunda-blue._hero', ['couple' => $couple, 'guestName' => $guestName])

            {{-- 2. Quran Verse Quote --}}
            @include('guest.templates.sunda-blue._quote', ['couple' => $couple])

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
            @if($couple->hasSection('location') && ($couple->venue_name || $couple->venue_address || ($couple->venue_lat && $couple->venue_lng)))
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
