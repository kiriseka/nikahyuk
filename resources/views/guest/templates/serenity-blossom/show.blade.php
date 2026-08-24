<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $couple->bride_name }} &amp; {{ $couple->groom_name }} — Undangan Pernikahan</title>
    <meta name="description" content="Undangan Pernikahan {{ $couple->bride_name }} &amp; {{ $couple->groom_name }} - {{ $couple->wedding_date?->translatedFormat('d F Y') }}">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles

    {{-- Google Fonts (Great Vibes, Playfair Display, Amiri Arabic, Plus Jakarta Sans) --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Amiri:ital,wght@0,400;0,700;1,400&family=Great+Vibes&family=Playfair+Display:ital,wght@0,400;0,600;0,700;1,400;1,600&family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    {{-- AOS (Animate On Scroll) --}}
    <link rel="stylesheet" href="https://unpkg.com/aos@next/dist/aos.css" />

    {{-- Leaflet.js for Maps --}}
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" defer></script>

    {{-- Custom Styles & Keyframe Animations --}}
    <style>
        :root {
            --c-bg-pink: #fdf2f5;
            --c-bg-blue: #edf4f9;
            --c-bg-white: #fbfcfe;
            --c-rose: #d87a88;
            --c-rose-light: #fce7ea;
            --c-rose-deep: #b85966;
            --c-blue: #537a99;
            --c-blue-light: #dbe9f4;
            --c-blue-deep: #36536b;
            --c-text-deep: #223547;
            --c-text-muted: #627b8f;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: linear-gradient(160deg, #fbfcfe 0%, #fdf2f5 35%, #edf4f9 70%, #fbfcfe 100%);
            background-attachment: fixed;
            color: var(--c-text-deep);
            margin: 0;
            padding: 0;
            overflow-x: hidden;
        }

        .font-script {
            font-family: 'Great Vibes', cursive;
        }

        .font-serif {
            font-family: 'Playfair Display', serif;
        }

        .font-arabic {
            font-family: 'Amiri', serif;
        }

        /* 3D Butterfly Wings Animation */
        .butterfly-3d {
            perspective: 600px;
            transform-style: preserve-3d;
        }

        .butterfly-3d .wing-left {
            transform-origin: right center;
            animation: wingFlapLeft 0.5s ease-in-out infinite alternate;
        }

        .butterfly-3d .wing-right {
            transform-origin: left center;
            animation: wingFlapRight 0.5s ease-in-out infinite alternate;
        }

        @keyframes wingFlapLeft {
            0% { transform: rotateY(0deg); }
            100% { transform: rotateY(-65deg); }
        }

        @keyframes wingFlapRight {
            0% { transform: rotateY(0deg); }
            100% { transform: rotateY(65deg); }
        }

        @keyframes flutterFlight {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(-8px) rotate(3deg); }
        }

        .animate-flutter {
            animation: flutterFlight 3s ease-in-out infinite;
        }

        @keyframes pulseSlow {
            0%, 100% { opacity: 0.8; transform: scale(1); }
            50% { opacity: 1; transform: scale(1.04); }
        }

        .animate-pulse-slow {
            animation: pulseSlow 4s ease-in-out infinite;
        }

        @keyframes bounceSlow {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-6px); }
        }

        .animate-bounce-slow {
            animation: bounceSlow 2.5s ease-in-out infinite;
        }

        @keyframes spinSlow {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }

        .animate-spin-slow {
            animation: spinSlow 12s linear infinite;
        }

        @keyframes flowerSwayLeft {
            0%, 100% { transform: translateY(0px) rotate(-12deg) scale(1); }
            50% { transform: translateY(-10px) rotate(-4deg) scale(1.06); }
        }

        @keyframes flowerSwayRight {
            0%, 100% { transform: translateY(0px) rotate(168deg) scaleX(-1) scale(1); }
            50% { transform: translateY(-10px) rotate(176deg) scaleX(-1) scale(1.06); }
        }

        .animate-flower-sway-left {
            animation: flowerSwayLeft 5s ease-in-out infinite;
        }

        .animate-flower-sway-right {
            animation: flowerSwayRight 5.5s ease-in-out infinite;
        }

        /* Falling Blossom Petals & Sparkles */
        .blossom-particle {
            position: fixed;
            top: -30px;
            z-index: 55;
            pointer-events: none;
            user-select: none;
            animation: floatBlossom linear infinite;
            will-change: transform, opacity;
        }

        @keyframes floatBlossom {
            0% {
                transform: translateY(-5vh) translateX(0) rotate(0deg);
                opacity: 0.9;
            }
            50% {
                transform: translateY(50vh) translateX(25px) rotate(180deg);
                opacity: 0.7;
            }
            100% {
                transform: translateY(110vh) translateX(-20px) rotate(360deg);
                opacity: 0.1;
            }
        }
    </style>

    {{-- Pre-initialize Alpine Data Controllers --}}
    <script>
        function serenityBlossom() {
            return {
                opened: false,
                isPlaying: false,

                init() {
                    this.spawnParticles();
                },

                openInvitation() {
                    this.opened = true;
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
                    }, 400);

                    this.playAudio();
                },

                playAudio() {
                    const audio = document.getElementById('ambient-audio');
                    if (audio) {
                        audio.play().then(() => {
                            this.isPlaying = true;
                        }).catch(() => {
                            this.isPlaying = false;
                        });
                    }
                },

                toggleAudio() {
                    const audio = document.getElementById('ambient-audio');
                    if (audio) {
                        if (this.isPlaying) {
                            audio.pause();
                            this.isPlaying = false;
                        } else {
                            audio.play().then(() => {
                                this.isPlaying = true;
                            });
                        }
                    }
                },

                spawnParticles() {
                    const container = document.getElementById('blossom-particles-container');
                    if (!container || container.children.length > 0) return;

                    const symbols = ['🌸', '✨', '🦋', '🌸', '🍃', '🤍'];
                    const count = window.innerWidth < 640 ? 14 : 24;

                    for (let i = 0; i < count; i++) {
                        const el = document.createElement('div');
                        el.className = 'blossom-particle';
                        el.textContent = symbols[Math.floor(Math.random() * symbols.length)];
                        el.style.left = (Math.random() * 95) + 'vw';
                        el.style.fontSize = (Math.random() * 10 + 14) + 'px';
                        el.style.animationDuration = (Math.random() * 6 + 7) + 's';
                        el.style.animationDelay = (Math.random() * 8) + 's';
                        container.appendChild(el);
                    }
                }
            };
        }

        function countdownTimer(targetDate) {
            return {
                target: new Date(targetDate + 'T00:00:00').getTime(),
                days: '00',
                hours: '00',
                minutes: '00',
                seconds: '00',

                init() {
                    this.update();
                    setInterval(() => this.update(), 1000);
                },

                update() {
                    const now = new Date().getTime();
                    const diff = this.target - now;

                    if (diff <= 0) {
                        this.days = '00';
                        this.hours = '00';
                        this.minutes = '00';
                        this.seconds = '00';
                        return;
                    }

                    this.days = String(Math.floor(diff / (1000 * 60 * 60 * 24))).padStart(2, '0');
                    this.hours = String(Math.floor((diff % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60))).padStart(2, '0');
                    this.minutes = String(Math.floor((diff % (1000 * 60 * 60)) / (1000 * 60))).padStart(2, '0');
                    this.seconds = String(Math.floor((diff % (1000 * 60)) / 1000)).padStart(2, '0');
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
<body x-data="serenityBlossom()"
      :class="opened ? 'overflow-auto' : 'overflow-hidden max-h-screen'"
      class="antialiased selection:bg-pink-100 selection:text-pink-900">

    {{-- Ambient Falling Blossom & Sparkle Particles Container --}}
    <div id="blossom-particles-container" class="pointer-events-none fixed inset-0 overflow-hidden" style="z-index: 55;"></div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            setTimeout(() => {
                const c = document.getElementById('blossom-particles-container');
                if (c && c.children.length === 0 && typeof serenityBlossom === 'function') {
                    const inst = serenityBlossom();
                    if (inst && typeof inst.spawnParticles === 'function') inst.spawnParticles();
                }
            }, 100);
        });
    </script>

    {{-- 1. Opening Cover Envelope --}}
    @include('guest.templates.serenity-blossom._cover', ['couple' => $couple, 'guestName' => $guestName])

    {{-- Main Content Container (Revealed After Opening) --}}
    <main class="relative z-10 w-full min-h-screen">
        
        {{-- 2. Hero Section --}}
        @include('guest.templates.serenity-blossom._hero', ['couple' => $couple])

        {{-- 3. Holy Verse / Quote Section --}}
        @if($couple->hasSection('quote'))
            @include('guest.templates.serenity-blossom._quote', ['couple' => $couple])
        @endif

        {{-- 4. Bride & Groom Profile Section --}}
        @include('guest.templates.serenity-blossom._profile', ['couple' => $couple])

        {{-- 5. Countdown Section --}}
        @if($couple->hasSection('countdown'))
            @include('guest.templates.serenity-blossom._countdown', ['couple' => $couple])
        @endif

        {{-- 6. Events / Schedule Section --}}
        @if($couple->hasSection('events') && $couple->events->isNotEmpty())
            @include('guest.templates.serenity-blossom._events', ['couple' => $couple])
        @endif

        {{-- 7. Location & Map Section --}}
        @if($couple->hasSection('location') && ($couple->venue_name || $couple->venue_address || $couple->maps_url || ($couple->venue_lat && $couple->venue_lng)))
            @include('guest.templates.serenity-blossom._map', ['couple' => $couple])
        @endif

        {{-- 8. Love Story Section --}}
        @if($couple->hasSection('story') && ($couple->loveStories->isNotEmpty() || !empty($couple->story)))
            @include('guest.templates.serenity-blossom._story', ['couple' => $couple])
        @endif

        {{-- 9. Photo Gallery Section --}}
        @if($couple->hasSection('gallery') && $couple->galleryPhotos->isNotEmpty())
            @include('guest.templates.serenity-blossom._gallery', ['couple' => $couple])
        @endif

        {{-- 10. Gift & Tanda Kasih Section --}}
        @if($couple->hasSection('gift') && $couple->giftAccounts->isNotEmpty())
            @include('guest.templates.serenity-blossom._gift', ['couple' => $couple])
        @endif

        {{-- 11. RSVP Section --}}
        @if($couple->hasSection('rsvp'))
            @include('guest.templates.serenity-blossom._rsvp', ['couple' => $couple, 'guestName' => $guestName])
        @endif

        {{-- 12. Guestbook / Doa Restu Section --}}
        @if($couple->hasSection('guestbook'))
            @include('guest.templates.serenity-blossom._guestbook', ['couple' => $couple, 'guestName' => $guestName])
        @endif

        {{-- QR Code Check-in Pass --}}
        @include('guest.components.qr-pass', ['couple' => $couple, 'guest' => $guest ?? null, 'guestName' => $guestName ?? null])

        {{-- 13. Footer Section --}}
        @include('guest.templates.serenity-blossom._footer', ['couple' => $couple])

    </main>

    {{-- Floating Audio Player --}}
    @include('guest.templates.serenity-blossom._audio_player', ['couple' => $couple])

    {{-- Mobile Floating Navigation Dock --}}
    @include('guest.templates.serenity-blossom._floating_dock', ['couple' => $couple])

    @livewireScriptConfig

    {{-- AOS Script --}}
    <script src="https://unpkg.com/aos@next/dist/aos.js"></script>

    @stack('scripts')
</body>
</html>
