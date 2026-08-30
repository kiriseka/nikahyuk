<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $couple->bride_name }} &amp; {{ $couple->groom_name }} — Undangan Pernikahan</title>
    <meta name="description" content="Undangan Pernikahan {{ $couple->bride_name }} &amp; {{ $couple->groom_name }} - {{ $couple->wedding_date?->translatedFormat('d F Y') }}">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles

    {{-- Google Fonts (EB Garamond, Playfair Display, Plus Jakarta Sans, Amiri) --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Alex+Brush&family=Amiri:ital,wght@0,400;0,700;1,400&family=Anek+Kannada:wght@300;400;500;600;700&family=Caveat:wght@400;600;700&family=Cinzel:wght@400;600;700;800;900&family=Cormorant+Garamond:ital,wght@0,400;0,600;0,700;1,400&family=EB+Garamond:ital,wght@0,400;0,500;0,600;0,700;1,400;1,600&family=Great+Vibes&family=Lora:ital,wght@0,400;0,600;0,700;1,400&family=Montserrat:wght@300;400;500;600;700&family=Parisienne&family=Playfair+Display:ital,wght@0,400;0,600;0,700;1,400;1,600&family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Poppins:wght@300;400;500;600;700&family=Prata&family=Sacramento&display=swap" rel="stylesheet">

    {{-- Leaflet.js for Maps --}}
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" defer></script>

    {{-- Custom Styles & Keyframe Animations --}}
    <style>
        :root {
            --re-noir: #021511;
            --re-emerald: #062b22;
            --re-emerald-light: #0d4a3b;
            --re-gold: {{ $couple->theme?->primary_color ?? '#d4af37' }};
            --re-gold-light: #fef08a;
            --re-gold-glow: rgba(212, 175, 55, 0.35);
            --re-cream: {{ $couple->theme?->secondary_color ?? '#f9f6f0' }};
            --re-muted: #8fa39e;
            --re-accent: {{ $couple->theme?->accent_color ?? '#e9c349' }};
            --font-serif: 'EB Garamond', 'Playfair Display', serif;
            --font-script: 'Great Vibes', 'Alex Brush', cursive;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--re-noir);
            background-image: radial-gradient(circle at 50% 0%, #0a382c 0%, #021511 75%);
            color: var(--re-cream);
            margin: 0;
            padding: 0;
            overflow-x: hidden;
        }

        .font-garamond {
            font-family: 'EB Garamond', serif;
        }

        .font-playfair {
            font-family: 'Playfair Display', serif;
        }

        .font-arabic {
            font-family: 'Amiri', serif;
        }

        .font-script {
            font-family: 'Great Vibes', cursive;
        }

        /* Glassmorphic Emerald Card */
        .re-card {
            background: linear-gradient(180deg, rgba(6, 43, 34, 0.85) 0%, rgba(2, 21, 17, 0.95) 100%);
            border: 1px solid rgba(212, 175, 55, 0.35);
            box-shadow: 0 16px 36px -8px rgba(0, 0, 0, 0.7), 0 0 20px rgba(212, 175, 55, 0.08);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
        }

        .re-card:hover {
            border-color: rgba(212, 175, 55, 0.55);
            box-shadow: 0 20px 40px -8px rgba(0, 0, 0, 0.8), 0 0 25px rgba(212, 175, 55, 0.15);
        }

        /* Gold Foil Border Highlight */
        .re-gold-border {
            border: 1px solid var(--re-gold);
        }

        .re-gold-gradient {
            background: linear-gradient(135deg, #d4af37 0%, #fef08a 50%, #d4af37 100%);
        }

        .re-gold-text {
            background: linear-gradient(135deg, #d4af37 0%, #fff1a8 50%, #d4af37 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        /* Floating Gold Stardust Particles */
        .re-particle {
            position: fixed;
            top: -20px;
            z-index: 25;
            pointer-events: none;
            user-select: none;
            animation: floatEmeraldDust linear infinite;
            will-change: transform, opacity;
        }

        @keyframes floatEmeraldDust {
            0% {
                transform: translateY(-5vh) translateX(0) rotate(0deg);
                opacity: 0.8;
            }
            50% {
                transform: translateY(50vh) translateX(20px) rotate(180deg);
                opacity: 0.6;
            }
            100% {
                transform: translateY(110vh) translateX(-15px) rotate(360deg);
                opacity: 0.05;
            }
        }

        /* ─── MOBILE MANGA-STYLE PER-PAGE SNAPPING ─── */
        @media (max-width: 768px) {
            html.re-snap-enabled, body.re-snap-enabled {
                scroll-snap-type: y mandatory;
                scroll-behavior: smooth;
            }

            .re-manga-page {
                scroll-snap-align: start;
                scroll-snap-stop: always;
                min-height: 100vh;
                min-height: 100dvh;
                display: flex;
                flex-direction: column;
                justify-content: center;
                align-items: center;
                position: relative;
                padding-top: 1.5rem;
                padding-bottom: 5.5rem;
                box-sizing: border-box;
            }
        }

        @media (min-width: 769px) {
            .re-manga-page {
                min-height: auto;
                padding-top: 4rem;
                padding-bottom: 4rem;
                display: flex;
                flex-direction: column;
                justify-content: center;
                align-items: center;
            }
        }
    </style>

    {{-- Pre-initialize Alpine Data Controller --}}
    <script>
        function royalEmerald() {
            return {
                opened: {{ !empty($isBuilder) ? 'true' : 'false' }},
                audioPlaying: false,
                audioElement: null,
                activeSection: 'hero',
                lightboxOpen: false,
                lightboxImg: '',
                copiedAccount: null,

                init() {
                    if (this.opened) {
                        document.documentElement.classList.add('re-snap-enabled');
                        document.body.classList.add('re-snap-enabled');
                    }

                    this.$nextTick(() => {
                        this.audioElement = document.getElementById('bg-music');
                        this.initParticles();
                    });

                    // Track active section for bottom navbar
                    window.addEventListener('scroll', () => {
                        const sections = ['hero', 'profile', 'events', 'location', 'rsvp'];
                        for (const sec of sections) {
                            const el = document.getElementById(sec);
                            if (el) {
                                const rect = el.getBoundingClientRect();
                                if (rect.top <= window.innerHeight * 0.5 && rect.bottom >= window.innerHeight * 0.2) {
                                    this.activeSection = sec;
                                    break;
                                }
                            }
                        }
                    }, { passive: true });
                },

                scrollToSection(sectionId) {
                    this.activeSection = sectionId;
                    const target = document.getElementById(sectionId);
                    if (target) {
                        target.scrollIntoView({ behavior: 'smooth', block: 'start' });
                    }
                },

                openInvitation() {
                    this.opened = true;
                    document.documentElement.classList.add('re-snap-enabled');
                    document.body.classList.add('re-snap-enabled');

                    this.$nextTick(() => {
                        if (this.audioElement && this.audioElement.src) {
                            this.audioElement.play().then(() => {
                                this.audioPlaying = true;
                            }).catch(() => {
                                this.audioPlaying = false;
                            });
                        }
                        const heroEl = document.getElementById('hero');
                        if (heroEl) {
                            heroEl.scrollIntoView({ behavior: 'smooth' });
                        }
                    });
                },

                toggleAudio() {
                    if (!this.audioElement) return;
                    if (this.audioPlaying) {
                        this.audioElement.pause();
                        this.audioPlaying = false;
                    } else {
                        this.audioElement.play().then(() => {
                            this.audioPlaying = true;
                        }).catch(() => {
                            this.audioPlaying = false;
                        });
                    }
                },

                openLightbox(url) {
                    this.lightboxImg = url;
                    this.lightboxOpen = true;
                },

                closeLightbox() {
                    this.lightboxOpen = false;
                    this.lightboxImg = '';
                },

                copyToClipboard(text, id) {
                    if (navigator.clipboard) {
                        navigator.clipboard.writeText(text).then(() => {
                            this.copiedAccount = id;
                            setTimeout(() => {
                                this.copiedAccount = null;
                            }, 2500);
                        });
                    } else {
                        const input = document.createElement('input');
                        input.value = text;
                        document.body.appendChild(input);
                        input.select();
                        document.execCommand('copy');
                        document.body.removeChild(input);
                        this.copiedAccount = id;
                        setTimeout(() => {
                            this.copiedAccount = null;
                        }, 2500);
                    }
                },

                initParticles() {
                    const container = document.getElementById('re-particle-container');
                    if (!container) return;
                    const symbols = ['✦', '✧', '•', '⋆', '✨'];
                    for (let i = 0; i < 18; i++) {
                        const p = document.createElement('span');
                        p.className = 're-particle text-[#d4af37]';
                        p.innerText = symbols[Math.floor(Math.random() * symbols.length)];
                        p.style.left = (Math.random() * 96) + '%';
                        p.style.animationDuration = (8 + Math.random() * 12) + 's';
                        p.style.animationDelay = (Math.random() * 8) + 's';
                        p.style.fontSize = (8 + Math.random() * 14) + 'px';
                        p.style.opacity = (0.2 + Math.random() * 0.6).toString();
                        container.appendChild(p);
                    }
                }
            };
        }

        window.openInvitationGlobal = function() {
            const root = document.querySelector('[x-data]');
            if (root && root.__x) {
                root.__x.$data.openInvitation();
            }
        };
    </script>
</head>
<body x-data="royalEmerald()" class="antialiased min-h-screen text-[#f9f6f0] selection:bg-[#d4af37] selection:text-[#021511] relative @if(!empty($isBuilder)) pt-16 sm:pt-20 @endif">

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

    {{-- Particle Container --}}
    <div id="re-particle-container" class="fixed inset-0 pointer-events-none z-20 overflow-hidden" aria-hidden="true"></div>

    {{-- 1. Fullscreen Opening Cover (Envelope) --}}
    @include('guest.templates.royal-emerald._cover')

    {{-- Main Invitation Content Container --}}
    <main id="builder-sections-main-container" class="w-full max-w-xl mx-auto min-h-screen relative z-10 px-3 sm:px-4">

        {{-- 2. Hero Section --}}
        @include('guest.templates.royal-emerald._hero')

        {{-- Modular Sections Rendered in Dynamic Custom Order --}}
        @foreach($couple->getOrderedSections() as $sectionKey)
            @if($sectionKey === 'quote' && (!empty($isBuilder) || $couple->hasSection('quote')))
                @include('guest.templates.royal-emerald._quote')
            @elseif($sectionKey === 'profile')
                @include('guest.templates.royal-emerald._profile')
            @elseif($sectionKey === 'countdown' && (!empty($isBuilder) || $couple->hasSection('countdown')))
                @include('guest.templates.royal-emerald._countdown')
            @elseif($sectionKey === 'events' && (!empty($isBuilder) || ($couple->hasSection('events') && $couple->events->isNotEmpty())))
                @include('guest.templates.royal-emerald._events')
            @elseif($sectionKey === 'location' && (!empty($isBuilder) || ($couple->hasSection('location') && ($couple->venue_name || $couple->venue_address || $couple->maps_url || ($couple->venue_lat && $couple->venue_lng)))))
                @include('guest.templates.royal-emerald._map')
            @elseif($sectionKey === 'story' && (!empty($isBuilder) || ($couple->hasSection('story') && ($couple->loveStories->isNotEmpty() || !empty($couple->story)))))
                @include('guest.templates.royal-emerald._story')
            @elseif($sectionKey === 'gallery' && (!empty($isBuilder) || ($couple->hasSection('gallery') && $couple->galleryPhotos->isNotEmpty())))
                @include('guest.templates.royal-emerald._gallery')
            @elseif($sectionKey === 'video' && (!empty($isBuilder) || ($couple->hasSection('video') && $couple->coupleVideos->isNotEmpty())))
                @include('guest.templates.royal-emerald._video')
            @elseif($sectionKey === 'gift' && (!empty($isBuilder) || ($couple->hasSection('gift') && $couple->giftAccounts->isNotEmpty())))
                @include('guest.templates.royal-emerald._gift')
            @elseif($sectionKey === 'rsvp' && (!empty($isBuilder) || $couple->hasSection('rsvp')))
                @include('guest.templates.royal-emerald._rsvp')
            @elseif($sectionKey === 'guestbook' && (!empty($isBuilder) || $couple->hasSection('guestbook')))
                @include('guest.templates.royal-emerald._guestbook')
            @elseif($sectionKey === 'footer' && (!empty($isBuilder) || $couple->hasSection('footer')))
                @include('guest.templates.royal-emerald._footer')
            @endif
        @endforeach

    </main>

    {{-- 15. Fixed Floating Bottom Navbar --}}
    @include('guest.templates.royal-emerald._floating_dock')

    {{-- 16. Floating Audio Player --}}
    @include('guest.templates.royal-emerald._audio_player')

    {{-- Lightbox Modal --}}
    <div x-show="lightboxOpen"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         @click.self="closeLightbox()"
         class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-[#021511]/90 backdrop-blur-md"
         style="display: none;">
        <div class="relative max-w-4xl max-h-[90vh] p-2 rounded-2xl border border-[#d4af37]/40 bg-[#062b22]/90 shadow-2xl">
            <button @click="closeLightbox()"
                    class="absolute -top-3 -right-3 w-9 h-9 rounded-full bg-[#d4af37] text-[#021511] font-bold flex items-center justify-center shadow-lg hover:scale-110 transition-transform">
                ✕
            </button>
            <img :src="lightboxImg" alt="Foto Galeri" class="max-h-[82vh] w-auto max-w-full rounded-xl object-contain">
        </div>
    </div>

    @livewireScriptConfig
    @stack('scripts')
</body>
</html>
