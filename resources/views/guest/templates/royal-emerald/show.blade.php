<!DOCTYPE html>
<html lang="id" class="overflow-hidden h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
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

        html, body {
            height: 100%;
            height: 100dvh;
            margin: 0;
            padding: 0;
            overflow: hidden;
            background-color: var(--re-noir);
            background-image: radial-gradient(circle at 50% 0%, #0a382c 0%, #021511 75%);
            color: var(--re-cream);
            font-family: 'Plus Jakarta Sans', sans-serif;
            touch-action: pan-y;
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
            background: linear-gradient(180deg, rgba(6, 43, 34, 0.88) 0%, rgba(2, 21, 17, 0.96) 100%);
            border: 1px solid rgba(212, 175, 55, 0.38);
            box-shadow: 0 16px 36px -8px rgba(0, 0, 0, 0.75), 0 0 20px rgba(212, 175, 55, 0.08);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
        }

        .re-card:hover {
            border-color: rgba(212, 175, 55, 0.55);
            box-shadow: 0 20px 40px -8px rgba(0, 0, 0, 0.85), 0 0 25px rgba(212, 175, 55, 0.15);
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

        /* ─── MANGA DECK / DISCRETE PAGE-FLIP ENGINE ─── */
        #manga-viewport {
            position: fixed;
            inset: 0;
            width: 100vw;
            height: 100vh;
            height: 100dvh;
            overflow: hidden;
            display: flex;
            justify-content: center;
            align-items: center;
            perspective: 1200px;
        }

        @if(!empty($isBuilder))
        #manga-viewport {
            top: 3.5rem !important; /* 56px live toolbar height */
            height: calc(100vh - 3.5rem) !important;
            height: calc(100dvh - 3.5rem) !important;
        }
        #builder-sections-main-container {
            height: calc(100vh - 3.5rem) !important;
            height: calc(100dvh - 3.5rem) !important;
        }
        @endif

        #builder-sections-main-container {
            position: relative;
            width: 100%;
            max-width: 32rem; /* max-w-lg */
            height: 100%;
            height: 100dvh;
            overflow: hidden;
        }

        /* Individual Manga Page - Default Disappeared State */
        .re-manga-page {
            position: absolute !important;
            inset: 0 !important;
            width: 100% !important;
            height: 100% !important;
            overflow-y: auto;
            overscroll-behavior: contain;
            -webkit-overflow-scrolling: touch;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 1.5rem 1rem 6.5rem 1rem;
            box-sizing: border-box;

            /* Hide scrollbar for pristine look */
            scrollbar-width: none;
            -ms-overflow-style: none;

            /* Transitions for Appear & Disappear */
            opacity: 0;
            visibility: hidden;
            pointer-events: none;
            transform: translateY(45px) scale(0.92) rotateX(-5deg);
            transition: opacity 0.55s cubic-bezier(0.16, 1, 0.3, 1),
                        transform 0.55s cubic-bezier(0.16, 1, 0.3, 1),
                        visibility 0.55s;
            will-change: opacity, transform;
            z-index: 1;
        }

        .re-manga-page::-webkit-scrollbar {
            display: none;
        }

        /* Active Page (Appeared State) */
        .re-manga-page.re-page-active {
            opacity: 1 !important;
            visibility: visible !important;
            pointer-events: auto !important;
            transform: translateY(0) scale(1) rotateX(0deg) !important;
            z-index: 10 !important;
        }

        /* Previous Page (Disappeared Upwards) */
        .re-manga-page.re-page-prev {
            opacity: 0 !important;
            visibility: hidden !important;
            pointer-events: none !important;
            transform: translateY(-45px) scale(0.92) rotateX(5deg) !important;
            z-index: 5 !important;
        }

        /* Next Page (Disappeared Downwards) */
        .re-manga-page.re-page-next {
            opacity: 0 !important;
            visibility: hidden !important;
            pointer-events: none !important;
            transform: translateY(45px) scale(0.92) rotateX(-5deg) !important;
            z-index: 5 !important;
        }

        /* Builder Mode Overrides: Ensure absolute positioning is never broken */
        body.builder-mode-edit .re-manga-page,
        body.builder-mode-preview .re-manga-page {
            position: absolute !important;
            inset: 0 !important;
            width: 100% !important;
            height: 100% !important;
        }

        body.builder-mode-edit .re-manga-page:not(.re-page-active),
        body.builder-mode-preview .re-manga-page:not(.re-page-active) {
            opacity: 0 !important;
            visibility: hidden !important;
            pointer-events: none !important;
            transform: translateY(45px) scale(0.92) !important;
            z-index: 1 !important;
        }

        body.builder-mode-edit .re-manga-page.re-page-active {
            opacity: 1 !important;
            visibility: visible !important;
            pointer-events: auto !important;
            transform: translateY(0) scale(1) !important;
            z-index: 10 !important;
        }

        body.builder-mode-edit .re-manga-page.re-page-active.builder-section-hidden {
            opacity: 0.65 !important;
            filter: grayscale(30%) !important;
        }

        /* In Guest Mode (Public), hidden sections stay display none */
        body:not(.builder-mode-edit) .builder-section-hidden {
            display: none !important;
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

                // Manga Deck Navigation State
                pages: [],
                currentPageIndex: 0,
                isAnimating: false,
                touchStartY: 0,
                touchStartX: 0,
                touchStartTime: 0,
                wheelTimeout: null,

                init() {
                    window.royalEmeraldInstance = this;

                    this.$nextTick(() => {
                        this.audioElement = document.getElementById('bg-music');
                        this.initParticles();
                        this.initPages();
                        this.setupGestures();
                        this.setupBuilderSync();
                    });
                },

                initPages() {
                    const pageElements = document.querySelectorAll('#builder-sections-main-container .re-manga-page');
                    // Register all pages so every section is indexed and directly editable
                    this.pages = Array.from(pageElements).map(el => el.id);

                    if (this.pages.length > 0) {
                        this.updateActivePageClasses();
                    }
                },

                setupBuilderSync() {
                    const container = document.getElementById('builder-sections-main-container');
                    if (container && window.MutationObserver) {
                        const observer = new MutationObserver(() => {
                            this.initPages();
                        });
                        observer.observe(container, { childList: true, subtree: false });
                    }
                },

                updateActivePageClasses() {
                    const currentId = this.pages[this.currentPageIndex] || 'hero';
                    this.activeSection = currentId;

                    const allPages = document.querySelectorAll('#builder-sections-main-container .re-manga-page');
                    allPages.forEach((pageEl) => {
                        const pageId = pageEl.id;
                        const pagePosIndex = this.pages.indexOf(pageId);

                        pageEl.classList.remove('re-page-active', 're-page-prev', 're-page-next');

                        if (pagePosIndex === this.currentPageIndex) {
                            pageEl.classList.add('re-page-active');
                            pageEl.scrollTop = 0;
                        } else if (pagePosIndex < this.currentPageIndex) {
                            pageEl.classList.add('re-page-prev');
                        } else {
                            pageEl.classList.add('re-page-next');
                        }
                    });
                },

                goToPage(index) {
                    if (this.isAnimating) return;
                    if (index < 0 || index >= this.pages.length) return;
                    if (index === this.currentPageIndex) return;

                    this.isAnimating = true;
                    this.currentPageIndex = index;
                    this.updateActivePageClasses();

                    setTimeout(() => {
                        this.isAnimating = false;
                    }, 550);
                },

                nextPage() {
                    if (this.currentPageIndex < this.pages.length - 1) {
                        this.goToPage(this.currentPageIndex + 1);
                    }
                },

                prevPage() {
                    if (this.currentPageIndex > 0) {
                        this.goToPage(this.currentPageIndex - 1);
                    }
                },

                scrollToSection(sectionId) {
                    this.goToSection(sectionId);
                },

                goToSection(sectionId) {
                    let idx = this.pages.indexOf(sectionId);
                    if (idx === -1) {
                        const el = document.getElementById(sectionId);
                        if (el) {
                            const parentPage = el.closest('.re-manga-page');
                            if (parentPage) {
                                idx = this.pages.indexOf(parentPage.id);
                            }
                        }
                    }

                    if (idx !== -1) {
                        this.goToPage(idx);
                    }
                },

                setupGestures() {
                    // Touch Gestures for Mobile
                    window.addEventListener('touchstart', (e) => {
                        if (!this.opened) return;
                        this.touchStartY = e.touches[0].clientY;
                        this.touchStartX = e.touches[0].clientX;
                        this.touchStartTime = Date.now();
                    }, { passive: true });

                    window.addEventListener('touchend', (e) => {
                        if (!this.opened || this.isAnimating) return;
                        const endY = e.changedTouches[0].clientY;
                        const endX = e.changedTouches[0].clientX;
                        const deltaY = endY - this.touchStartY;
                        const deltaX = endX - this.touchStartX;
                        const elapsedTime = Date.now() - this.touchStartTime;

                        // Check if vertical swipe is dominant
                        if (Math.abs(deltaY) > Math.abs(deltaX) && Math.abs(deltaY) > 30 && elapsedTime < 700) {
                            const activePage = document.querySelector('.re-manga-page.re-page-active');
                            if (activePage) {
                                const isAtTop = activePage.scrollTop <= 8;
                                const isAtBottom = (activePage.scrollHeight - activePage.scrollTop - activePage.clientHeight) <= 8;

                                if (deltaY < 0) {
                                    // Swiped UP -> Next Page
                                    if (isAtBottom || activePage.scrollHeight <= activePage.clientHeight + 15) {
                                        this.nextPage();
                                    }
                                } else if (deltaY > 0) {
                                    // Swiped DOWN -> Previous Page
                                    if (isAtTop || activePage.scrollHeight <= activePage.clientHeight + 15) {
                                        this.prevPage();
                                    }
                                }
                            } else {
                                if (deltaY < 0) this.nextPage();
                                else if (deltaY > 0) this.prevPage();
                            }
                        }
                    }, { passive: true });

                    // Mouse Wheel Gestures (Desktop / Trackpad)
                    window.addEventListener('wheel', (e) => {
                        if (!this.opened || this.isAnimating) return;
                        if (Math.abs(e.deltaY) < 20) return;

                        const activePage = document.querySelector('.re-manga-page.re-page-active');
                        if (activePage) {
                            const isAtTop = activePage.scrollTop <= 8;
                            const isAtBottom = (activePage.scrollHeight - activePage.scrollTop - activePage.clientHeight) <= 8;

                            if (e.deltaY > 0 && (isAtBottom || activePage.scrollHeight <= activePage.clientHeight + 15)) {
                                clearTimeout(this.wheelTimeout);
                                this.wheelTimeout = setTimeout(() => this.nextPage(), 60);
                            } else if (e.deltaY < 0 && (isAtTop || activePage.scrollHeight <= activePage.clientHeight + 15)) {
                                clearTimeout(this.wheelTimeout);
                                this.wheelTimeout = setTimeout(() => this.prevPage(), 60);
                            }
                        }
                    }, { passive: true });

                    // Keyboard Arrows
                    window.addEventListener('keydown', (e) => {
                        if (!this.opened || this.isAnimating) return;
                        if (['INPUT', 'TEXTAREA', 'SELECT'].includes(document.activeElement?.tagName) || document.activeElement?.isContentEditable) return;

                        if (e.key === 'ArrowDown' || e.key === 'PageDown' || e.key === ' ') {
                            e.preventDefault();
                            this.nextPage();
                        } else if (e.key === 'ArrowUp' || e.key === 'PageUp') {
                            e.preventDefault();
                            this.prevPage();
                        }
                    });
                },

                openInvitation() {
                    this.opened = true;
                    this.$nextTick(() => {
                        this.initPages();
                        this.goToPage(0);

                        if (this.audioElement && this.audioElement.src) {
                            this.audioElement.play().then(() => {
                                this.audioPlaying = true;
                            }).catch(() => {
                                this.audioPlaying = false;
                            });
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
<body x-data="royalEmerald()" class="antialiased h-full overflow-hidden text-[#f9f6f0] selection:bg-[#d4af37] selection:text-[#021511] relative @if(!empty($isBuilder)) pt-16 sm:pt-20 @endif">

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

    {{-- Top Floating Manga Page Counter Indicator --}}
    <div x-show="opened && pages.length > 0"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0 -translate-y-4"
         x-transition:enter-end="opacity-100 translate-y-0"
         class="fixed top-3 left-1/2 -translate-x-1/2 z-30 pointer-events-none select-none">
        <div class="px-3 py-1 rounded-full bg-[#021511]/80 border border-[#d4af37]/30 backdrop-blur-md text-[10px] font-garamond text-[#d4af37] flex items-center gap-1.5 shadow-lg">
            <span>✦</span>
            <span x-text="(currentPageIndex + 1) + ' / ' + pages.length"></span>
            <span>✦</span>
        </div>
    </div>

    {{-- Desktop Side Page Switchers --}}
    <div x-show="opened && pages.length > 0" class="hidden md:flex fixed right-6 top-1/2 -translate-y-1/2 z-30 flex-col gap-2 pointer-events-auto">
        <button type="button"
                @click="prevPage()"
                :disabled="currentPageIndex === 0"
                :class="currentPageIndex === 0 ? 'opacity-30 cursor-not-allowed' : 'opacity-80 hover:opacity-100 hover:scale-110 cursor-pointer'"
                class="w-10 h-10 rounded-full bg-[#062b22]/90 border border-[#d4af37]/40 text-[#d4af37] flex items-center justify-center shadow-xl transition-all"
                title="Halaman Sebelumnya (Panah Atas)">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15l7-7 7 7"/></svg>
        </button>
        <button type="button"
                @click="nextPage()"
                :disabled="currentPageIndex === pages.length - 1"
                :class="currentPageIndex === pages.length - 1 ? 'opacity-30 cursor-not-allowed' : 'opacity-80 hover:opacity-100 hover:scale-110 cursor-pointer'"
                class="w-10 h-10 rounded-full bg-[#062b22]/90 border border-[#d4af37]/40 text-[#d4af37] flex items-center justify-center shadow-xl transition-all"
                title="Halaman Berikutnya (Panah Bawah)">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
        </button>
    </div>

    {{-- Main Manga Viewport Container --}}
    <div id="manga-viewport">
        <main id="builder-sections-main-container">

            {{-- 2. Hero Section (Page 1) --}}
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
    </div>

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
