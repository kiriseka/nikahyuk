<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $couple->bride_name }} &amp; {{ $couple->groom_name }} — Undangan Pernikahan</title>
    <meta name="description" content="Undangan Pernikahan {{ $couple->bride_name }} &amp; {{ $couple->groom_name }} - {{ $couple->wedding_date?->translatedFormat('d F Y') }}">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles

    {{-- Google Fonts (Cinzel Decorative, Cinzel, Amiri, Plus Jakarta Sans) --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Alex+Brush&family=Amiri:ital,wght@0,400;0,700;1,400&family=Anek+Kannada:wght@300;400;500;600;700&family=Caveat:wght@400;600;700&family=Cinzel:wght@400;600;700;800;900&family=Cormorant+Garamond:ital,wght@0,400;0,600;0,700;1,400&family=Great+Vibes&family=Lora:ital,wght@0,400;0,600;0,700;1,400&family=Montserrat:wght@300;400;500;600;700&family=Parisienne&family=Playfair+Display:ital,wght@0,400;0,600;0,700;1,400;1,600&family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Poppins:wght@300;400;500;600;700&family=Prata&family=Sacramento&display=swap" rel="stylesheet">

    {{-- AOS (Animate On Scroll) --}}
    <link rel="stylesheet" href="https://unpkg.com/aos@next/dist/aos.css" />

    {{-- Leaflet.js for Maps --}}
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" defer></script>

    {{-- Custom Styles & Keyframe Animations --}}
    <style>
        :root {
            --jk-gold-primary: #e5c158;
            --jk-gold-light: #fef3c7;
            --jk-gold-deep: #b48c26;
            --jk-charcoal-base: #141413;
            --jk-charcoal-surface: #1e1d1b;
            --jk-charcoal-card: #282623;
            --jk-sogan-accent: #8c5e34;
            --jk-text-light: #f5eedb;
            --jk-text-muted: #c4b59d;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: #141413 radial-gradient(circle at 50% 0%, #2a241c 0%, #141413 75%);
            color: var(--jk-text-light);
            margin: 0;
            padding: 0;
            overflow-x: hidden;
        }

        .font-royal {
            font-family: 'Cinzel Decorative', serif;
        }

        .font-cinzel {
            font-family: 'Cinzel', serif;
        }

        .font-arabic {
            font-family: 'Amiri', serif;
        }

        /* Gold Foil Shimmer Animation */
        .gold-shimmer-text {
            background: linear-gradient(90deg, #e5c158 0%, #fff6d6 50%, #e5c158 100%);
            background-size: 200% auto;
            color: transparent;
            -webkit-background-clip: text;
            background-clip: text;
            animation: goldGleam 4s linear infinite;
        }

        @keyframes goldGleam {
            0% { background-position: 0% 50%; }
            100% { background-position: 200% 50%; }
        }

        /* Ambient Jasmine & Gold Dust Particles */
        .jk-particle {
            position: fixed;
            top: -20px;
            z-index: 55;
            pointer-events: none;
            user-select: none;
            animation: floatKeraton linear infinite;
            will-change: transform, opacity;
        }

        @keyframes floatKeraton {
            0% {
                transform: translateY(-5vh) translateX(0) rotate(0deg);
                opacity: 0.9;
            }
            50% {
                transform: translateY(50vh) translateX(20px) rotate(180deg);
                opacity: 0.7;
            }
            100% {
                transform: translateY(110vh) translateX(-15px) rotate(360deg);
                opacity: 0.1;
            }
        }

        /* Wayang Gunungan Glow */
        .gunungan-glow {
            filter: drop-shadow(0 0 15px rgba(229, 193, 88, 0.35));
        }

        /* Smooth Card Glow */
        .jk-card {
            background: linear-gradient(180deg, rgba(40, 38, 35, 0.9) 0%, rgba(26, 25, 23, 0.95) 100%);
            border: 1px solid rgba(229, 193, 88, 0.25);
            box-shadow: 0 10px 30px -10px rgba(0, 0, 0, 0.8), inset 0 1px 0 rgba(254, 243, 199, 0.1);
        }

        .jk-card:hover {
            border-color: rgba(229, 193, 88, 0.45);
        }
    </style>

    {{-- Pre-initialize Alpine Data Controllers --}}
    <script>
        function javaneseKeraton() {
            return {
                opened: {{ !empty($isBuilder) ? 'true' : 'false' }},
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
                    const container = document.getElementById('jk-particles-container');
                    if (!container || container.children.length > 0) return;

                    const symbols = ['🌸', '✨', '🤍', '🌾', '💫', '✨'];
                    const count = window.innerWidth < 640 ? 14 : 24;

                    for (let i = 0; i < count; i++) {
                        const el = document.createElement('div');
                        el.className = 'jk-particle';
                        el.textContent = symbols[Math.floor(Math.random() * symbols.length)];
                        el.style.left = (Math.random() * 95) + 'vw';
                        el.style.fontSize = (Math.random() * 10 + 13) + 'px';
                        el.style.animationDuration = (Math.random() * 6 + 8) + 's';
                        el.style.animationDelay = (Math.random() * 7) + 's';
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
<body x-data="javaneseKeraton()"
      :class="opened ? 'overflow-auto' : 'overflow-hidden max-h-screen'"
      class="antialiased selection:bg-amber-900 selection:text-amber-100 @if(!empty($isBuilder)) pt-16 sm:pt-20 @endif">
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


    {{-- Ambient Falling Jasmine Petals & Gold Dust Particles Container --}}
    <div id="jk-particles-container" class="pointer-events-none fixed inset-0 overflow-hidden" style="z-index: 55;"></div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            setTimeout(() => {
                const c = document.getElementById('jk-particles-container');
                if (c && c.children.length === 0 && typeof javaneseKeraton === 'function') {
                    const inst = javaneseKeraton();
                    if (inst && typeof inst.spawnParticles === 'function') inst.spawnParticles();
                }
            }, 100);
        });
    </script>

    {{-- 1. Opening Cover Envelope Screen --}}
    @include('guest.templates.javanese-keraton._cover', ['couple' => $couple, 'guestName' => $guestName])

    {{-- Main Invitation Content (Revealed After Opening) --}}
    <main class="relative z-10 w-full min-h-screen max-w-xl mx-auto px-4 sm:px-6 space-y-16 sm:space-y-24 pb-36 pt-4" id="builder-sections-main-container">
        
        {{-- 2. Hero Section --}}
        @include('guest.templates.javanese-keraton._hero', ['couple' => $couple])

                {{-- Modular Sections Rendered in Dynamic Custom Order --}}
        @foreach($couple->getOrderedSections() as $sectionKey)
            @if($sectionKey === 'quote' && (!empty($isBuilder) || $couple->hasSection('quote')))
                @include('guest.templates.javanese-keraton._quote', ['couple' => $couple])
            @elseif($sectionKey === 'profile')
                @include('guest.templates.javanese-keraton._profile', ['couple' => $couple])
            @elseif($sectionKey === 'countdown' && (!empty($isBuilder) || $couple->hasSection('countdown')))
                @include('guest.templates.javanese-keraton._countdown', ['couple' => $couple])
            @elseif($sectionKey === 'events' && (!empty($isBuilder) || ($couple->hasSection('events') && $couple->events->isNotEmpty())))
                @include('guest.templates.javanese-keraton._events', ['couple' => $couple])
            @elseif($sectionKey === 'location' && (!empty($isBuilder) || ($couple->hasSection('location') && ($couple->venue_name || $couple->venue_address || $couple->maps_url || ($couple->venue_lat && $couple->venue_lng)))))
                @include('guest.templates.javanese-keraton._map', ['couple' => $couple])
            @elseif($sectionKey === 'story' && (!empty($isBuilder) || ($couple->hasSection('story') && ($couple->loveStories->isNotEmpty() || !empty($couple->story)))))
                @include('guest.templates.javanese-keraton._story', ['couple' => $couple])
            @elseif($sectionKey === 'gallery' && (!empty($isBuilder) || ($couple->hasSection('gallery') && $couple->galleryPhotos->isNotEmpty())))
                @include('guest.templates.javanese-keraton._gallery', ['couple' => $couple])
            @elseif($sectionKey === 'video' && (!empty($isBuilder) || ($couple->hasSection('video') && $couple->coupleVideos->isNotEmpty())))
                @include('guest.templates.javanese-keraton._video', ['couple' => $couple])
            @elseif($sectionKey === 'gift' && (!empty($isBuilder) || ($couple->hasSection('gift') && $couple->giftAccounts->isNotEmpty())))
                @include('guest.templates.javanese-keraton._gift', ['couple' => $couple])
            @elseif($sectionKey === 'rsvp' && (!empty($isBuilder) || $couple->hasSection('rsvp')))
                @include('guest.templates.javanese-keraton._rsvp', ['couple' => $couple, 'guestName' => $guestName])
            @elseif($sectionKey === 'guestbook' && (!empty($isBuilder) || $couple->hasSection('guestbook')))
                @include('guest.templates.javanese-keraton._guestbook', ['couple' => $couple, 'guestName' => $guestName])
            @elseif($sectionKey === 'footer' && (!empty($isBuilder) || $couple->hasSection('footer')))
                @include('guest.templates.javanese-keraton._footer', ['couple' => $couple])
            @endif
        @endforeach

    </main>

    {{-- Floating Audio Player --}}
    @include('guest.templates.javanese-keraton._audio_player', ['couple' => $couple])

    {{-- Mobile Floating Navigation Dock --}}
    @include('guest.templates.javanese-keraton._floating_dock', ['couple' => $couple])

    @livewireScriptConfig

    {{-- AOS Script & Main Alpine Controller --}}
    <script src="https://unpkg.com/aos@next/dist/aos.js"></script>
    @stack('scripts')
</body>
</html>
