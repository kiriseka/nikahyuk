<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $couple->bride_name }} &amp; {{ $couple->groom_name }} — Undangan Pernikahan Tradisional Sunda</title>
    <meta name="description" content="Undangan Pernikahan {{ $couple->bride_name }} &amp; {{ $couple->groom_name }} - {{ $couple->wedding_date?->translatedFormat('d F Y') }}">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles

    {{-- Google Fonts (Cinzel, Great Vibes, Amiri Arabic, Plus Jakarta Sans, Anek Kannada) --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Alex+Brush&family=Amiri:ital,wght@0,400;0,700;1,400&family=Anek+Kannada:wght@300;400;500;600;700&family=Caveat:wght@400;600;700&family=Cinzel:wght@400;600;700;800;900&family=Cormorant+Garamond:ital,wght@0,400;0,600;0,700;1,400&family=Great+Vibes&family=Lora:ital,wght@0,400;0,600;0,700;1,400&family=Montserrat:wght@300;400;500;600;700&family=Parisienne&family=Playfair+Display:ital,wght@0,400;0,600;0,700;1,400;1,600&family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Poppins:wght@300;400;500;600;700&family=Prata&family=Sacramento&display=swap" rel="stylesheet">

    {{-- AOS (Animate On Scroll) --}}
    <link rel="stylesheet" href="https://unpkg.com/aos@next/dist/aos.css" />

    {{-- Leaflet.js for Maps --}}
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" defer></script>

    {{-- Sunda Blue Custom Styles, 3D Transforms, & Animations --}}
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
            perspective: 1200px;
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

        /* 3D Hardware Accelerated Parallax Containers */
        .parallax-container {
            perspective: 1000px;
            transform-style: preserve-3d;
        }

        .parallax-3d-card {
            transition: transform 0.15s ease-out, box-shadow 0.3s ease;
            transform-style: preserve-3d;
            will-change: transform;
        }

        .parallax-3d-hero {
            transform-style: preserve-3d;
            will-change: transform;
        }

        /* Gold Gradient Text & Shimmer */
        .gold-gradient-text {
            background: linear-gradient(135deg, #fff2b2 0%, #d4af37 50%, #aa8010 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .gold-border-glow {
            border: 1px solid rgba(212, 175, 55, 0.45);
            box-shadow: 0 0 20px rgba(212, 175, 55, 0.25), inset 0 0 10px rgba(245, 230, 163, 0.15);
        }

        .gold-shimmer {
            background: linear-gradient(90deg, rgba(212,175,55,0) 0%, rgba(245,230,163,0.5) 50%, rgba(212,175,55,0) 100%);
            background-size: 200% 100%;
            animation: shimmer 3s infinite linear;
        }

        @keyframes shimmer {
            0% { background-position: -200% 0; }
            100% { background-position: 200% 0; }
        }

        /* Pulsing Golden Aura */
        .gold-aura-pulse {
            box-shadow: 0 0 0 0 rgba(212, 175, 55, 0.6);
            animation: auraPulse 2.4s infinite;
        }

        @keyframes auraPulse {
            0% {
                box-shadow: 0 0 0 0 rgba(212, 175, 55, 0.7);
            }
            70% {
                box-shadow: 0 0 0 18px rgba(212, 175, 55, 0);
            }
            100% {
                box-shadow: 0 0 0 0 rgba(212, 175, 55, 0);
            }
        }

        /* 3D Butterfly Animations with Wing Depth */
        .kupu-kupu {
            width: 70px;
            position: absolute;
            top: 20%;
            left: -15%;
            z-index: 30;
            pointer-events: none;
            animation: kupuPath1 24s infinite linear, butterflyBlink 1.2s infinite alternate;
        }

        .kupu-kupu-2 {
            width: 55px;
            position: absolute;
            top: 60%;
            left: -15%;
            z-index: 30;
            pointer-events: none;
            animation: kupuPath2 28s 8s infinite linear, butterflyBlink 1s infinite alternate;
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
            animation: leftWing 0.35s ease-in-out infinite alternate;
            transform-origin: right center;
            filter: drop-shadow(0 4px 6px rgba(0,0,0,0.35));
        }

        .box-kupu::after {
            background-position: right;
            animation-name: rightWing;
            transform-origin: left center;
        }

        @keyframes leftWing {
            from { transform: rotateY(-15deg); }
            to { transform: rotateY(70deg); }
        }

        @keyframes rightWing {
            from { transform: rotateY(15deg); }
            to { transform: rotateY(-70deg); }
        }

        @keyframes butterflyBlink {
            0% { transform: scale(1) translateY(0); }
            100% { transform: scale(0.88) translateY(-8px); }
        }

        @keyframes kupuPath1 {
            0% { left: -15%; top: 18%; opacity: 0; transform: rotate(12deg); }
            6% { opacity: 1; }
            35% { top: 38%; transform: rotate(6deg); }
            70% { top: 15%; transform: rotate(-6deg); }
            94% { opacity: 1; }
            100% { left: 115%; top: 8%; opacity: 0; transform: rotate(0deg); }
        }

        @keyframes kupuPath2 {
            0% { left: -15%; top: 70%; opacity: 0; transform: rotate(-15deg); }
            7% { opacity: 0.9; }
            45% { top: 48%; transform: rotate(10deg); }
            75% { top: 65%; transform: rotate(-8deg); }
            93% { opacity: 0.9; }
            100% { left: 115%; top: 40%; opacity: 0; transform: rotate(5deg); }
        }

        /* Ambient Dynamic Particles (Roncean Melati & Sunda Sparkles) */
        .sunda-particle {
            position: fixed;
            top: -40px;
            z-index: 55;
            pointer-events: none;
            user-select: none;
            animation: floatSundaParticle linear infinite;
            will-change: transform, opacity;
        }

        @keyframes floatSundaParticle {
            0% {
                transform: translateY(-5vh) translateX(0) rotate(0deg) scale(0.7);
                opacity: 0;
            }
            12% {
                opacity: 0.85;
            }
            50% {
                transform: translateY(52vh) translateX(35px) rotate(180deg) scale(1.05);
                opacity: 0.9;
            }
            85% {
                opacity: 0.75;
            }
            100% {
                transform: translateY(112vh) translateX(-25px) rotate(360deg) scale(0.6);
                opacity: 0;
            }
        }

        /* Drifting Jasmine Petals (Roncean Melati) */
        .jasmine-petal {
            position: absolute;
            background: radial-gradient(circle at 30% 30%, #ffffff 0%, #f4ece6 65%, #d8caa8 100%);
            border-radius: 50% 0 50% 50%;
            pointer-events: none;
            opacity: 0.8;
            box-shadow: 0 3px 6px rgba(0,0,0,0.12);
            animation: fallAndSway linear infinite;
        }

        @keyframes fallAndSway {
            0% {
                transform: translate(0, -10px) rotate(0deg) scale(0.8);
                opacity: 0;
            }
            10% {
                opacity: 0.85;
            }
            50% {
                transform: translate(35px, 50vh) rotate(180deg) scale(1.05);
            }
            90% {
                opacity: 0.85;
            }
            100% {
                transform: translate(-20px, 105vh) rotate(360deg) scale(0.7);
                opacity: 0;
            }
        }

        /* Megamendung Sways */
        .animation-megamendung-left {
            animation: megamendungLeftSway 4.5s ease-in-out infinite alternate;
        }

        .animation-megamendung-right {
            animation: megamendungRightSway 4.2s ease-in-out infinite alternate;
        }

        @keyframes megamendungLeftSway {
            from { transform: rotate(0deg) translateY(0) scale(1); }
            to { transform: rotate(4deg) translateY(-6px) scale(1.03); }
        }

        @keyframes megamendungRightSway {
            from { transform: scaleX(-1) rotate(0deg) translateY(0) scale(1); }
            to { transform: scaleX(-1) rotate(-4deg) translateY(-6px) scale(1.03); }
        }

        /* Botanical Flora & Bush Sways (3D Parallax Depth) */
        .animation-flora-sway-left {
            animation: floraSwayLeft 5s ease-in-out infinite alternate;
            transform-origin: bottom left;
        }

        .animation-flora-sway-right {
            animation: floraSwayRight 5.5s ease-in-out infinite alternate;
            transform-origin: bottom right;
        }

        @keyframes floraSwayLeft {
            0% { transform: rotate(0deg) scale(1); }
            100% { transform: rotate(2.5deg) scale(1.03) translateY(-4px); }
        }

        @keyframes floraSwayRight {
            0% { transform: scaleX(-1) rotate(0deg) scale(1); }
            100% { transform: scaleX(-1) rotate(2.5deg) scale(1.03) translateY(-4px); }
        }

        .animation-stem-sway-left {
            animation: stemSwayLeft 4.2s ease-in-out infinite alternate;
            transform-origin: bottom center;
        }

        .animation-stem-sway-right {
            animation: stemSwayRight 4.6s ease-in-out infinite alternate;
            transform-origin: bottom center;
        }

        @keyframes stemSwayLeft {
            0% { transform: rotate(0deg) translateY(0); }
            100% { transform: rotate(4deg) translateY(-6px) scale(1.02); }
        }

        @keyframes stemSwayRight {
            0% { transform: scaleX(-1) rotate(0deg) translateY(0); }
            100% { transform: scaleX(-1) rotate(4deg) translateY(-6px) scale(1.02); }
        }

        /* Royal Peacock Breathing & Feather Flare */
        .animation-peacock-breathing {
            animation: peacockBreathe 6s ease-in-out infinite alternate;
            transform-origin: bottom center;
        }

        @keyframes peacockBreathe {
            0% { transform: translateY(0) scale(1) rotate(0deg); }
            50% { transform: translateY(-5px) scale(1.015) rotate(0.8deg); }
            100% { transform: translateY(0) scale(1) rotate(0deg); }
        }

        @keyframes zoomOutIn {
            0% { transform: scale(1.1); }
            100% { transform: scale(1); }
        }

        .animate__zoomOutIn {
            animation: zoomOutIn 2.5s ease-out;
        }

        /* Ornate corner flourish */
        .corner-flourish {
            position: absolute;
            width: 32px;
            height: 32px;
            pointer-events: none;
            opacity: 0.7;
            transition: transform 0.4s ease, opacity 0.4s ease;
        }
        .corner-flourish-tl { top: 10px; left: 10px; }
        .corner-flourish-tr { top: 10px; right: 10px; transform: scaleX(-1); }
        .corner-flourish-bl { bottom: 10px; left: 10px; transform: scaleY(-1); }
        .corner-flourish-br { bottom: 10px; right: 10px; transform: scale(-1); }

        /* Card Hover Flourish Reaction */
        .group:hover .corner-flourish {
            opacity: 1;
            transform: scale(1.15);
        }
        .group:hover .corner-flourish-tr {
            transform: scaleX(-1) scale(1.15);
        }
        .group:hover .corner-flourish-bl {
            transform: scaleY(-1) scale(1.15);
        }
        .group:hover .corner-flourish-br {
            transform: scale(-1) scale(1.15);
        }
    </style>

    {{-- Pre-initialize Alpine Data Controllers --}}
    <script>
        function sundaBlueController() {
            return {
                opened: {{ !empty($isBuilder) ? 'true' : 'false' }},

                init() {
                    this.spawnParticles();
                },

                openInvitation() {
                    this.opened = true;
                    window.dispatchEvent(new CustomEvent('start-audio'));
                    this.spawnParticles();

                    setTimeout(() => {
                        if (typeof AOS !== 'undefined') {
                            AOS.init({
                                duration: 900,
                                once: true,
                                easing: 'ease-out-cubic',
                                offset: 30,
                            });
                            if (typeof AOS.refreshHard === 'function') {
                                AOS.refreshHard();
                            } else {
                                AOS.refresh();
                            }
                        }
                        this.initParallax3D();
                        this.initMouseTilt();
                    }, 400);
                },

                spawnParticles() {
                    const container = document.getElementById('sunda-particles-container');
                    if (!container || container.children.length > 0) return;

                    const symbols = ['🌸', '✨', '🤍', '💫', '🌿', '✨'];
                    const count = window.innerWidth < 768 ? 16 : 28;

                    for (let i = 0; i < count; i++) {
                        const el = document.createElement('div');
                        el.className = 'sunda-particle';
                        el.textContent = symbols[Math.floor(Math.random() * symbols.length)];
                        el.style.left = (Math.random() * 95) + 'vw';
                        el.style.fontSize = (Math.random() * 10 + 14) + 'px';
                        el.style.animationDuration = (Math.random() * 6 + 7) + 's';
                        el.style.animationDelay = (Math.random() * 8) + 's';
                        el.style.filter = 'drop-shadow(0 2px 4px rgba(0,0,0,0.2))';
                        container.appendChild(el);
                    }
                },

                initParallax3D() {
                    let ticking = false;

                    const onScroll = () => {
                        if (!ticking) {
                            window.requestAnimationFrame(() => {
                                const windowHeight = window.innerHeight;
                                const scrollY = window.pageYOffset || document.documentElement.scrollTop;

                                // 1. 3D Card tilt on scroll
                                document.querySelectorAll('[data-parallax-3d="card"]').forEach(card => {
                                    const rect = card.getBoundingClientRect();
                                    const cardCenter = rect.top + rect.height / 2;
                                    const progress = (cardCenter - windowHeight / 2) / (windowHeight / 2);

                                    if (rect.top < windowHeight + 100 && rect.bottom > -100) {
                                        // Pitch angle between -6deg and 6deg
                                        const rotateX = Math.max(-6, Math.min(6, -progress * 6));
                                        const translateY = progress * -12;
                                        const translateZ = Math.max(-20, (1 - Math.abs(progress)) * 15);
                                        card.style.transform = `perspective(1000px) rotateX(${rotateX.toFixed(2)}deg) translateY(${translateY.toFixed(2)}px) translateZ(${translateZ.toFixed(2)}px)`;
                                    }
                                });

                                // 2. 3D Cloud & ornament parallax on scroll
                                document.querySelectorAll('[data-parallax-3d="cloud"]').forEach(cloud => {
                                    const speed = parseFloat(cloud.getAttribute('data-parallax-speed') || '0.15');
                                    const rect = cloud.getBoundingClientRect();
                                    const progress = (rect.top - windowHeight / 2) / (windowHeight / 2);
                                    const translateY = progress * (speed * 80);
                                    const rotateZ = progress * 3;
                                    cloud.style.transform = `translateY(${translateY.toFixed(2)}px) rotate(${rotateZ.toFixed(2)}deg)`;
                                });

                                // 3. Megamendung background texture parallax
                                document.querySelectorAll('[data-parallax-depth]').forEach(bg => {
                                    const depth = parseFloat(bg.getAttribute('data-parallax-depth') || '0.1');
                                    bg.style.transform = `translateY(${(scrollY * depth).toFixed(2)}px)`;
                                });

                                ticking = false;
                            });
                            ticking = true;
                        }
                    };

                    window.addEventListener('scroll', onScroll, { passive: true });
                    onScroll();
                },

                initMouseTilt() {
                    // 3D Mouse Tilt for desktop devices
                    if (window.innerWidth < 1024) return;

                    document.querySelectorAll('[data-tilt-3d]').forEach(element => {
                        element.addEventListener('mousemove', (e) => {
                            const rect = element.getBoundingClientRect();
                            const x = e.clientX - rect.left;
                            const y = e.clientY - rect.top;
                            const centerX = rect.width / 2;
                            const centerY = rect.height / 2;
                            const rotateX = ((y - centerY) / centerY) * -8;
                            const rotateY = ((x - centerX) / centerX) * 8;

                            element.style.transform = `perspective(1000px) rotateX(${rotateX.toFixed(2)}deg) rotateY(${rotateY.toFixed(2)}deg) scale3d(1.02, 1.02, 1.02)`;
                        });

                        element.addEventListener('mouseleave', () => {
                            element.style.transform = `perspective(1000px) rotateX(0deg) rotateY(0deg) scale3d(1, 1, 1)`;
                        });
                    });
                }
            };
        }
    </script>

    <script>
        function openInvitationGlobal() {
            try {
                if (window.Alpine) {
                    const bodyEl = document.querySelector('body[x-data]');
                    if (bodyEl && bodyEl._x_dataStack) {
                        bodyEl._x_dataStack[0].opened = true;
                    }
                }
            } catch(e) {}
            const cover = document.getElementById('invitation-cover') || document.getElementById('welcome');
            if (cover) {
                cover.style.transition = 'opacity 0.8s ease, transform 0.8s ease';
                cover.style.opacity = '0';
                cover.style.transform = 'translateY(-100%) scale(1.05)';
                setTimeout(() => { cover.style.display = 'none'; }, 800);
            }
            document.body.classList.remove('overflow-hidden', 'max-h-screen');
            document.body.classList.add('overflow-auto', 'overflow-x-hidden');
            const audio = document.getElementById('ambient-audio');
            if (audio) {
                audio.play().catch(() => {});
            }
            if (typeof AOS !== 'undefined') {
                AOS.init({ duration: 900, once: true });
                AOS.refresh();
            }
        }
    </script>
</head>

<body class="antialiased selection:bg-[#354a59] selection:text-white"
      x-data="sundaBlueController()"
      x-init="init()"
      :class="{ 'overflow-hidden max-h-screen': !opened, 'overflow-x-hidden': opened } @if(!empty($isBuilder)) pt-16 sm:pt-20 @endif">
    {{-- Live Visual Builder Floating Bar --}}
    @if(!empty($isBuilder))
        @include('couple.builder._live_toolbar', [
            'couple' => $couple,
            'availableSections' => $availableSections ?? \App\Models\Couple::defaultSections(),
            'currentSections' => $currentSections ?? $couple->sections_config ?? \App\Models\Couple::defaultSections(),
            'musicTracks' => $musicTracks ?? collect(),
            'templates' => $templates ?? collect(),
        ])
    @endif


    {{-- ─── AMBIENT PARTICLE LAYER (Melati & Golden Sparkles) ─────── --}}
    <div id="sunda-particles-container" class="fixed inset-0 pointer-events-none overflow-hidden" style="z-index: 55;"></div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            setTimeout(() => {
                const c = document.getElementById('sunda-particles-container');
                if (c && c.children.length === 0 && typeof sundaBlueController === 'function') {
                    const inst = sundaBlueController();
                    if (inst && typeof inst.spawnParticles === 'function') inst.spawnParticles();
                }
            }, 100);
        });
    </script>

    {{-- ─── OPENING WELCOME COVER SCREEN (Mobile & Desktop Overlay) ── --}}
    @include('guest.templates.sunda-blue._cover', ['couple' => $couple, 'guestName' => $guestName])

    {{-- ─── MAIN INVITATION CONTENT CONTAINER ─────────────────────── --}}
    <div class="min-h-screen flex flex-col lg:flex-row bg-[#526f84] text-white parallax-container">

        {{-- ─── DESKTOP LEFT STICKY HERO (Visible on 1024px+) ──────── --}}
        <div class="hidden lg:flex lg:w-5/12 xl:w-1/2 sticky top-0 h-screen bg-gradient-to-b from-[#354a59] via-[#526f84] to-[#354a59] flex-col justify-between p-12 overflow-hidden border-r border-[#d4af37]/30 text-center relative shadow-2xl">
            
            {{-- Background Texture & Batik Megamendung --}}
            <div class="absolute inset-0 opacity-15 pointer-events-none bg-cover bg-center mix-blend-overlay"
                 data-parallax-depth="0.08"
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
            <div class="relative z-10 pt-4" data-parallax-3d="ornament">
                {{-- Siger Sunda Minimal Vector Crest --}}
                <div class="flex justify-center mb-3">
                    <svg class="w-16 h-8 text-[#f5e6a3] drop-shadow-md filter" viewBox="0 0 100 45" fill="currentColor">
                        <path d="M50 0 L58 18 L68 10 L64 26 L76 20 L70 34 L85 30 L74 42 L50 36 L26 42 L15 30 L30 34 L24 20 L36 26 L32 10 L42 18 Z" opacity="0.95"/>
                        <circle cx="50" cy="10" r="3" fill="#ffffff"/>
                        <circle cx="35" cy="18" r="2" fill="#ffffff"/>
                        <circle cx="65" cy="18" r="2" fill="#ffffff"/>
                    </svg>
                </div>

                <p class="text-xs uppercase tracking-[0.35em] text-[#f5e6a3] font-serif-royal font-semibold">
                    {{ $couple->greeting_badge_text }}
                </p>
                <h2 class="text-sm uppercase tracking-[0.25em] text-white/90 font-content font-semibold mt-1">
                    {{ $couple->cover_title_text }}
                </h2>
            </div>

            {{-- Center Portrait & Couple Name with 3D Tilt --}}
            <div class="relative z-10 my-auto py-4" data-parallax-3d="hero">
                <div class="relative mx-auto w-56 xl:w-64 mb-6 group cursor-pointer">
                    {{-- Ornate Outer Glow Frame --}}
                    <div class="absolute -inset-2 rounded-t-[999px] rounded-b-3xl border border-[#d4af37]/40 pointer-events-none transition-all duration-500 group-hover:scale-105 group-hover:border-[#f5e6a3]/70 group-hover:shadow-[0_0_25px_rgba(212,175,55,0.4)]"></div>
                    <div class="aspect-[3/4] rounded-t-[999px] rounded-b-2xl overflow-hidden border-3 border-[#f5e6a3] shadow-2xl bg-[#354a59]/60 relative z-10 transition-transform duration-700 group-hover:scale-[1.02]">
                        @if($couple->couple_photo_url)
                        <img src="{{ $couple->couple_photo_url }}"
                             alt="{{ $couple->bride_name }} &amp; {{ $couple->groom_name }}"
                             class="w-full h-full object-cover">
                        @else
                        <img src="https://images.ctfassets.net/q40z6pfqje6o/7C7zA895X4sdWcuXGVArlu/4f510cd4b7c91657ba164a737239d231/framejv.png"
                             alt="{{ $couple->bride_name }} &amp; {{ $couple->groom_name }}"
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
                <div class="mt-4 inline-flex items-center gap-2 px-5 py-1.5 rounded-full bg-[#22323d]/60 border border-[#d4af37]/40 shadow-inner">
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
            <div class="relative z-10 pb-4" data-parallax-3d="ornament">
                <div class="inline-block px-6 py-2.5 rounded-full bg-[#22323d]/70 border border-[#d4af37]/40 text-xs text-[#fbf7f4] font-content backdrop-blur-sm shadow-lg">
                    <span class="text-white/70">Kepada Yth:</span>
                    <strong class="font-semibold text-[#f5e6a3] ml-1">{{ $guestName ?: 'Tamu Undangan' }}</strong>
                </div>
            </div>

            {{-- Bottom Grass Divider --}}
            <div class="absolute bottom-0 left-0 right-0 h-14 pointer-events-none z-10 opacity-70 bg-repeat-x bg-bottom"
                 style="background-image: url('https://images.ctfassets.net/q40z6pfqje6o/7E9r8DQIacHcVcxCCs2Lo3/62f3197fb320a270fa750e0238505cd1/rmputblu.png'); background-size: contain;"></div>
        </div>

        {{-- ─── RIGHT SCROLLABLE INVITATION CANVAS ───────────────────── --}}
        <div id="scrollCanvas" class="w-full lg:w-7/12 xl:w-1/2 min-h-screen relative overflow-x-hidden" id="builder-sections-main-container">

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

                    {{-- Modular Sections Rendered in Dynamic Custom Order --}}
        @foreach($couple->getOrderedSections() as $sectionKey)
            @if($sectionKey === 'quote' && (!empty($isBuilder) || $couple->hasSection('quote')))
                @include('guest.templates.sunda-blue._quote', ['couple' => $couple])
            @elseif($sectionKey === 'profile')
                @include('guest.templates.sunda-blue._profile', ['couple' => $couple])
            @elseif($sectionKey === 'countdown' && (!empty($isBuilder) || $couple->hasSection('countdown')))
                @include('guest.templates.sunda-blue._countdown', ['couple' => $couple])
            @elseif($sectionKey === 'events' && (!empty($isBuilder) || ($couple->hasSection('events') && $couple->events->isNotEmpty())))
                @include('guest.templates.sunda-blue._events', ['couple' => $couple])
            @elseif($sectionKey === 'location' && (!empty($isBuilder) || ($couple->hasSection('location') && ($couple->venue_name || $couple->venue_address || $couple->maps_url || ($couple->venue_lat && $couple->venue_lng)))))
                @include('guest.templates.sunda-blue._map', ['couple' => $couple])
            @elseif($sectionKey === 'story' && (!empty($isBuilder) || ($couple->hasSection('story') && ($couple->loveStories->isNotEmpty() || !empty($couple->story)))))
                @include('guest.templates.sunda-blue._story', ['couple' => $couple])
            @elseif($sectionKey === 'gallery' && (!empty($isBuilder) || ($couple->hasSection('gallery') && $couple->galleryPhotos->isNotEmpty())))
                @include('guest.templates.sunda-blue._gallery', ['couple' => $couple])
            @elseif($sectionKey === 'video' && (!empty($isBuilder) || ($couple->hasSection('video') && $couple->coupleVideos->isNotEmpty())))
                @include('guest.templates.sunda-blue._video', ['couple' => $couple])
            @elseif($sectionKey === 'gift' && (!empty($isBuilder) || ($couple->hasSection('gift') && $couple->giftAccounts->isNotEmpty())))
                @include('guest.templates.sunda-blue._gift', ['couple' => $couple])
            @elseif($sectionKey === 'rsvp' && (!empty($isBuilder) || $couple->hasSection('rsvp')))
                @include('guest.templates.sunda-blue._rsvp', ['couple' => $couple, 'guestName' => $guestName])
            @elseif($sectionKey === 'guestbook' && (!empty($isBuilder) || $couple->hasSection('guestbook')))
                @include('guest.templates.sunda-blue._guestbook', ['couple' => $couple, 'guestName' => $guestName])
            @elseif($sectionKey === 'footer' && (!empty($isBuilder) || $couple->hasSection('footer')))
                @include('guest.templates.sunda-blue._footer', ['couple' => $couple])
            @endif
        @endforeach

        </div>
    </div>

    {{-- ─── FLOATING BOTTOM NAVIGATION DOCK ───────────────────────── --}}
    @include('guest.templates.sunda-blue._floating_dock', ['couple' => $couple])

    {{-- ─── FLOATING AUDIO PLAYER ─────────────────────────────────── --}}
    @include('guest.templates.sunda-blue._audio_player', ['couple' => $couple])

    @livewireScriptConfig

    {{-- AOS Script & Main Controller --}}
    <script src="https://unpkg.com/aos@next/dist/aos.js"></script>
    @stack('scripts')
</body>
</html>
