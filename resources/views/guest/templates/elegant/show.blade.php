<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $couple->bride_name }} &amp; {{ $couple->groom_name }} — Undangan Pernikahan</title>
    <meta name="description" content="Undangan Pernikahan {{ $couple->bride_name }} &amp; {{ $couple->groom_name }} - {{ $couple->wedding_date?->translatedFormat('d F Y') }}">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles

    {{-- Google Fonts covering all customizer options --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Alex+Brush&family=Amiri:ital,wght@0,400;0,700;1,400&family=Cinzel:wght@400;600;700&family=Cormorant+Garamond:ital,wght@0,400;0,600;0,700;1,400&family=Great+Vibes&family=Montserrat:wght@300;400;500;600;700&family=Parisienne&family=Playfair+Display:ital,wght@0,400;0,600;0,700;1,400;1,600&family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Sacramento&display=swap" rel="stylesheet">

    {{-- AOS (Animate On Scroll) --}}
    <link rel="stylesheet" href="https://unpkg.com/aos@next/dist/aos.css" />

    {{-- Leaflet.js for Maps --}}
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" defer></script>

    {{-- Custom Dynamic Theme Styles --}}
    <style id="custom-theme-variables">
        :root {
            --c-primary: {{ $couple->theme?->primary_color ?? '#c9a87c' }};
            --c-secondary: {{ $couple->theme?->secondary_color ?? '#fdfbf7' }};
            --c-accent: {{ $couple->theme?->accent_color ?? '#8b6f47' }};
            --font-script: '{{ $couple->theme?->font_family ?? "Great Vibes" }}', cursive;
            --font-serif: '{{ $couple->theme?->font_family ?? "Cormorant Garamond" }}', serif;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--c-secondary);
            color: #2d2d2d;
            margin: 0;
            padding: 0;
            overflow-x: hidden;
        }

        .text-\[\#c9a87c\], .text-primary-theme { color: var(--c-primary) !important; }
        .bg-\[\#c9a87c\], .bg-primary-theme { background-color: var(--c-primary) !important; }
        .border-\[\#c9a87c\], .border-primary-theme { border-color: var(--c-primary) !important; }

        .text-\[\#8b6f47\], .text-accent-theme { color: var(--c-accent) !important; }
        .bg-\[\#8b6f47\], .bg-accent-theme { background-color: var(--c-accent) !important; }
        .border-\[\#8b6f47\], .border-accent-theme { border-color: var(--c-accent) !important; }

        .bg-\[\#fdfbf7\], .bg-secondary-theme { background-color: var(--c-secondary) !important; }

        .font-script { font-family: var(--font-script) !important; }
        .font-serif { font-family: var(--font-serif) !important; }
        .font-arabic { font-family: 'Amiri', serif; }
    </style>

    {{-- Alpine Data Controller --}}
    <script>
        function elegantController() {
            return {
                opened: {{ !empty($isBuilder) ? 'true' : 'false' }},
                isPlaying: false,

                init() {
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
                    window.dispatchEvent(new CustomEvent('start-audio'));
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
                    this.updateCountdown();
                    setInterval(() => this.updateCountdown(), 1000);
                },

                updateCountdown() {
                    this.update();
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
<body x-data="elegantController()"
      :class="opened ? 'overflow-auto' : 'overflow-hidden max-h-screen'"
      class="antialiased selection:bg-amber-100 selection:text-amber-900 @if(!empty($isBuilder)) pt-16 sm:pt-20 @endif">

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

    {{-- 1. Opening Cover Envelope Screen --}}
    @include('guest.templates.elegant._cover', ['couple' => $couple, 'guestName' => $guestName])

    {{-- Main Content Container (Revealed After Opening) --}}
    <main id="builder-sections-main-container" class="relative z-10 w-full min-h-screen max-w-xl mx-auto px-4 sm:px-6 space-y-16 sm:space-y-24 pb-36 pt-4">
        
        {{-- Hero Header Section --}}
        @include('guest.templates.elegant._hero', ['couple' => $couple])

        {{-- Modular Sections Rendered in Dynamic Custom Order --}}
        @foreach($couple->getOrderedSections() as $sectionKey)
            @if($sectionKey === 'quote' && (!empty($isBuilder) || $couple->hasSection('quote')))
                @include('guest.templates.elegant._quote', ['couple' => $couple])
            @elseif($sectionKey === 'profile')
                @include('guest.templates.elegant._profile', ['couple' => $couple])
            @elseif($sectionKey === 'countdown' && (!empty($isBuilder) || $couple->hasSection('countdown')))
                @include('guest.templates.elegant._countdown', ['couple' => $couple])
            @elseif($sectionKey === 'events' && (!empty($isBuilder) || ($couple->hasSection('events') && $couple->events->isNotEmpty())))
                @include('guest.templates.elegant._events', ['couple' => $couple])
            @elseif($sectionKey === 'location' && (!empty($isBuilder) || ($couple->hasSection('location') && ($couple->venue_name || $couple->venue_address || $couple->maps_url || ($couple->venue_lat && $couple->venue_lng)))))
                @include('guest.templates.elegant._map', ['couple' => $couple])
            @elseif($sectionKey === 'story' && (!empty($isBuilder) || ($couple->hasSection('story') && ($couple->loveStories->isNotEmpty() || !empty($couple->story)))))
                @include('guest.templates.elegant._story', ['couple' => $couple])
            @elseif($sectionKey === 'gallery' && (!empty($isBuilder) || ($couple->hasSection('gallery') && $couple->galleryPhotos->isNotEmpty())))
                @include('guest.templates.elegant._gallery', ['couple' => $couple])
            @elseif($sectionKey === 'video' && (!empty($isBuilder) || ($couple->hasSection('video') && $couple->coupleVideos->isNotEmpty())))
                @include('guest.templates.elegant._video', ['couple' => $couple])
            @elseif($sectionKey === 'gift' && (!empty($isBuilder) || ($couple->hasSection('gift') && $couple->giftAccounts->isNotEmpty())))
                @include('guest.templates.elegant._gift', ['couple' => $couple])
            @elseif($sectionKey === 'rsvp' && (!empty($isBuilder) || $couple->hasSection('rsvp')))
                @include('guest.templates.elegant._rsvp', ['couple' => $couple, 'guestName' => $guestName])
            @elseif($sectionKey === 'guestbook' && (!empty($isBuilder) || $couple->hasSection('guestbook')))
                @include('guest.templates.elegant._guestbook', ['couple' => $couple, 'guestName' => $guestName])
            @elseif($sectionKey === 'footer' && (!empty($isBuilder) || $couple->hasSection('footer')))
                @include('guest.templates.elegant._footer', ['couple' => $couple])
            @endif
        @endforeach

        {{-- QR Code Check-in Pass --}}
        @include('guest.components.qr-pass', ['couple' => $couple, 'guest' => $guest ?? null, 'guestName' => $guestName ?? null])

        {{-- Watermark --}}
        @include('guest.components.watermark', ['couple' => $couple])

    </main>

    {{-- Floating Audio Player --}}
    @include('guest.templates.elegant._audio_player', ['couple' => $couple])

    {{-- Mobile Floating Navigation Dock --}}
    @include('guest.templates.elegant._floating_dock', ['couple' => $couple])

    @livewireScriptConfig

    {{-- AOS Script --}}
    <script src="https://unpkg.com/aos@next/dist/aos.js"></script>

    @stack('scripts')
</body>
</html>
