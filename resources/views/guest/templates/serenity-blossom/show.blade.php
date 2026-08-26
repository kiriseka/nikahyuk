<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $couple->bride_name }} &amp; {{ $couple->groom_name }} — Undangan Pernikahan</title>
    <meta name="description" content="Undangan Pernikahan {{ $couple->bride_name }} &amp; {{ $couple->groom_name }} - {{ $couple->wedding_date?->translatedFormat('d F Y') }}">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles

    {{-- Google Fonts (Great Vibes, Playfair Display, Amiri Arabic, Plus Jakarta Sans, Cormorant, Cinzel, Montserrat, Alex Brush, Parisienne) --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Alex+Brush&family=Amiri:ital,wght@0,400;0,700;1,400&family=Cinzel:wght@400;600;700&family=Cormorant+Garamond:ital,wght@0,400;0,600;0,700;1,400&family=Great+Vibes&family=Montserrat:wght@300;400;500;600;700&family=Parisienne&family=Playfair+Display:ital,wght@0,400;0,600;0,700;1,400;1,600&family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Sacramento&display=swap" rel="stylesheet">

    {{-- AOS (Animate On Scroll) --}}
    <link rel="stylesheet" href="https://unpkg.com/aos@next/dist/aos.css" />

    {{-- Leaflet.js for Maps --}}
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" defer></script>

    {{-- Custom Styles & Keyframe Animations --}}
    <style id="custom-theme-variables">
        :root {
            --c-bg-pink: {{ $couple->theme?->secondary_color ?? '#fdf2f5' }};
            --c-bg-blue: #edf4f9;
            --c-bg-white: #fbfcfe;
            --c-rose: {{ $couple->theme?->primary_color ?? '#d87a88' }};
            --c-rose-light: #fce7ea;
            --c-rose-deep: #b85966;
            --c-blue: {{ $couple->theme?->accent_color ?? '#537a99' }};
            --c-blue-light: #dbe9f4;
            --c-blue-deep: #36536b;
            --c-text-deep: #223547;
            --c-text-muted: #627b8f;
            --c-primary: {{ $couple->theme?->primary_color ?? '#d87a88' }};
            --c-secondary: {{ $couple->theme?->secondary_color ?? '#fdf2f5' }};
            --c-accent: {{ $couple->theme?->accent_color ?? '#537a99' }};
            --font-script: '{{ $couple->theme?->font_family ?? "Great Vibes" }}', cursive;
            --font-serif: '{{ $couple->theme?->font_family ?? "Playfair Display" }}', serif;
        }

        /* Dynamic Theme Utility Overrides */
        .text-\[\#d87a88\], .text-rose-theme { color: var(--c-rose) !important; }
        .bg-\[\#d87a88\], .bg-rose-theme { background-color: var(--c-rose) !important; }
        .border-\[\#d87a88\], .border-rose-theme { border-color: var(--c-rose) !important; }
        .fill-\[\#d87a88\] { fill: var(--c-rose) !important; }

        .text-\[\#537a99\], .text-blue-theme { color: var(--c-blue) !important; }
        .bg-\[\#537a99\], .bg-blue-theme { background-color: var(--c-blue) !important; }
        .border-\[\#537a99\], .border-blue-theme { border-color: var(--c-blue) !important; }
        .fill-\[\#537a99\] { fill: var(--c-blue) !important; }

        .bg-\[\#fdf2f5\], .bg-pink-theme { background-color: var(--c-bg-pink) !important; }

        .font-script { font-family: var(--font-script) !important; }
        .font-serif { font-family: var(--font-serif) !important; }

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

        /* Falling Blossom Petals & Hearts (Pink Blossom, Blue Blossom, White Heart) */
        .blossom-particle {
            position: fixed;
            top: -30px;
            z-index: 20;
            pointer-events: none;
            user-select: none;
            animation: floatBlossom linear infinite;
            will-change: transform, opacity;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .blossom-particle svg {
            filter: drop-shadow(0 2px 4px rgba(0, 0, 0, 0.08));
        }

        @keyframes floatBlossom {
            0% {
                transform: translateY(-5vh) translateX(0) rotate(0deg);
                opacity: 0.75;
            }
            50% {
                transform: translateY(50vh) translateX(15px) rotate(160deg);
                opacity: 0.6;
            }
            100% {
                transform: translateY(110vh) translateX(-12px) rotate(320deg);
                opacity: 0.08;
            }
        }
    </style>

    {{-- Pre-initialize Alpine Data Controllers --}}
    <script>
        function serenityBlossom() {
            return {
                opened: {{ !empty($isBuilder) ? 'true' : 'false' }},
                isPlaying: false,

                init() {
                    this.spawnParticles();
                    @if(!empty($isBuilder))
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
                    }, 200);
                    @endif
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

                    const pinkFlowerSvg = `<svg viewBox="0 0 24 24" width="100%" height="100%" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M12 12 C12 6, 7 3, 4 7 C1 11, 7 12, 12 12 Z" fill="#f48fb1"/><path d="M12 12 C17 12, 21 7, 17 4 C13 1, 12 7, 12 12 Z" fill="#f06292"/><path d="M12 12 C12 17, 17 21, 20 17 C23 13, 17 12, 12 12 Z" fill="#f48fb1"/><path d="M12 12 C7 12, 3 17, 7 20 C11 23, 12 17, 12 12 Z" fill="#f8bbd0"/><path d="M12 12 C7 7, 3 12, 4 16 C5 20, 10 16, 12 12 Z" fill="#f48fb1"/><circle cx="12" cy="12" r="2.6" fill="#ffd54f"/></svg>`;

                    const blueFlowerSvg = `<svg viewBox="0 0 24 24" width="100%" height="100%" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M12 12 C12 6, 7 3, 4 7 C1 11, 7 12, 12 12 Z" fill="#64b5f6"/><path d="M12 12 C17 12, 21 7, 17 4 C13 1, 12 7, 12 12 Z" fill="#42a5f5"/><path d="M12 12 C12 17, 17 21, 20 17 C23 13, 17 12, 12 12 Z" fill="#64b5f6"/><path d="M12 12 C7 12, 3 17, 7 20 C11 23, 12 17, 12 12 Z" fill="#90caf9"/><path d="M12 12 C7 7, 3 12, 4 16 C5 20, 10 16, 12 12 Z" fill="#64b5f6"/><circle cx="12" cy="12" r="2.6" fill="#ffd54f"/></svg>`;

                    const whiteHeartSvg = `<svg viewBox="0 0 24 24" width="100%" height="100%" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z" fill="#ffffff" stroke="#f8bbd0" stroke-width="1"/></svg>`;

                    const items = [
                        pinkFlowerSvg,
                        blueFlowerSvg,
                        whiteHeartSvg,
                        pinkFlowerSvg,
                        blueFlowerSvg,
                        whiteHeartSvg
                    ];

                    // Subtle, non-distracting ambient count
                    const count = window.innerWidth < 640 ? 5 : 8;

                    for (let i = 0; i < count; i++) {
                        const el = document.createElement('div');
                        el.className = 'blossom-particle';
                        el.innerHTML = items[Math.floor(Math.random() * items.length)];
                        el.style.left = (Math.random() * 92 + 3) + 'vw';
                        const size = Math.floor(Math.random() * 6 + 15);
                        el.style.width = size + 'px';
                        el.style.height = size + 'px';
                        el.style.animationDuration = (Math.random() * 8 + 12) + 's';
                        el.style.animationDelay = (Math.random() * 10) + 's';
                        container.appendChild(el);
                    }
                }
            };
        }

        function countdownTimer(target) {
            let targetMs = 0;
            if (typeof target === 'number') {
                targetMs = target;
            } else if (typeof target === 'string') {
                const clean = target.trim();
                if (clean.includes('T') || clean.includes('+') || clean.endsWith('Z')) {
                    targetMs = new Date(clean).getTime();
                } else if (/^\d{4}-\d{2}-\d{2}$/.test(clean)) {
                    targetMs = new Date(clean + 'T08:00:00+07:00').getTime();
                } else {
                    targetMs = new Date(clean).getTime();
                }
            }

            return {
                target: targetMs,
                days: '00',
                hours: '00',
                minutes: '00',
                seconds: '00',
                isFinished: false,

                init() {
                    this.update();
                    setInterval(() => this.update(), 1000);
                },

                update() {
                    if (!this.target || isNaN(this.target)) {
                        this.days = '00';
                        this.hours = '00';
                        this.minutes = '00';
                        this.seconds = '00';
                        return;
                    }

                    const diff = this.target - Date.now();

                    if (isNaN(diff) || diff <= 0) {
                        this.isFinished = true;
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
        window.countdownTimer = countdownTimer;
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
      class="antialiased selection:bg-pink-100 selection:text-pink-900 @if(!empty($isBuilder)) pt-16 sm:pt-20 @endif">

    {{-- Live Visual Builder Floating Bar (Injected when isBuilder is true) --}}
    @if(!empty($isBuilder))
        @include('couple.builder._live_toolbar', [
            'couple' => $couple,
            'availableSections' => $availableSections ?? \App\Models\Couple::defaultSections(),
            'currentSections' => $currentSections ?? $couple->sections_config ?? \App\Models\Couple::defaultSections(),
            'musicTracks' => $musicTracks ?? collect(),
            'templates' => $templates ?? collect(),
        ])
    @endif

    {{-- Ambient Falling Blossom & Hearts Particles Container (Beneath Modals) --}}
    <div id="blossom-particles-container" class="pointer-events-none fixed inset-0 overflow-hidden" style="z-index: 20;"></div>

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
    <main id="builder-sections-main-container" class="relative z-10 w-full min-h-screen">
        
        {{-- Hero Header Section --}}
        @include('guest.templates.serenity-blossom._hero', ['couple' => $couple])

        {{-- Modular Sections Rendered in Dynamic Custom Order --}}
        @foreach($couple->getOrderedSections() as $sectionKey)
            @if($sectionKey === 'quote' && (!empty($isBuilder) || $couple->hasSection('quote')))
                @include('guest.templates.serenity-blossom._quote', ['couple' => $couple])
            @elseif($sectionKey === 'profile')
                @include('guest.templates.serenity-blossom._profile', ['couple' => $couple])
            @elseif($sectionKey === 'countdown' && (!empty($isBuilder) || $couple->hasSection('countdown')))
                @include('guest.templates.serenity-blossom._countdown', ['couple' => $couple])
            @elseif($sectionKey === 'events' && (!empty($isBuilder) || ($couple->hasSection('events') && $couple->events->isNotEmpty())))
                @include('guest.templates.serenity-blossom._events', ['couple' => $couple])
            @elseif($sectionKey === 'location' && (!empty($isBuilder) || ($couple->hasSection('location') && ($couple->venue_name || $couple->venue_address || $couple->maps_url || ($couple->venue_lat && $couple->venue_lng)))))
                @include('guest.templates.serenity-blossom._map', ['couple' => $couple])
            @elseif($sectionKey === 'story' && (!empty($isBuilder) || ($couple->hasSection('story') && ($couple->loveStories->isNotEmpty() || !empty($couple->story)))))
                @include('guest.templates.serenity-blossom._story', ['couple' => $couple])
            @elseif($sectionKey === 'gallery' && (!empty($isBuilder) || ($couple->hasSection('gallery') && $couple->galleryPhotos->isNotEmpty())))
                @include('guest.templates.serenity-blossom._gallery', ['couple' => $couple])
            @elseif($sectionKey === 'video' && (!empty($isBuilder) || ($couple->hasSection('video') && $couple->coupleVideos->isNotEmpty())))
                @include('guest.templates.serenity-blossom._video', ['couple' => $couple])
            @elseif($sectionKey === 'gift' && (!empty($isBuilder) || ($couple->hasSection('gift') && $couple->giftAccounts->isNotEmpty())))
                @include('guest.templates.serenity-blossom._gift', ['couple' => $couple])
            @elseif($sectionKey === 'rsvp' && (!empty($isBuilder) || $couple->hasSection('rsvp')))
                @include('guest.templates.serenity-blossom._rsvp', ['couple' => $couple, 'guestName' => $guestName])
            @elseif($sectionKey === 'guestbook' && (!empty($isBuilder) || $couple->hasSection('guestbook')))
                @include('guest.templates.serenity-blossom._guestbook', ['couple' => $couple, 'guestName' => $guestName])
            @elseif($sectionKey === 'footer' && (!empty($isBuilder) || $couple->hasSection('footer')))
                @include('guest.templates.serenity-blossom._footer', ['couple' => $couple])
            @endif
        @endforeach

        {{-- QR Code Check-in Pass --}}
        @include('guest.components.qr-pass', ['couple' => $couple, 'guest' => $guest ?? null, 'guestName' => $guestName ?? null])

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
