<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>TemanHidup - Platform Undangan Pernikahan Digital & Manajemen Resepsi #1</title>
    <meta name="description" content="Buat undangan pernikahan online mewah dan elegan dalam 5 menit. 16+ pilihan tema adat & modern, broadcast WhatsApp otomatis, RSVP real-time, dan QR Check-in hari-H.">

    <!-- Favicon -->
    <link rel="icon" type="image/png" href="{{ asset('assets/brand/favicon.png') }}">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,500;0,600;0,700;1,400;1,600&family=Playfair+Display:ital,wght@0,400;0,600;0,700;1,400&family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Alpine.js & Tailwind -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <script src="https://cdn.tailwindcss.com"></script>
    @endif

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #FAF8F5;
            color: #1C1917;
        }
        .font-serif-luxury {
            font-family: 'Cormorant Garamond', Georgia, serif;
        }
        .font-display {
            font-family: 'Playfair Display', Georgia, serif;
        }
        .bg-gold-gradient {
            background: linear-gradient(135deg, #F59E0B 0%, #D97706 50%, #B45309 100%);
        }
        .text-gold-gradient {
            background: linear-gradient(135deg, #F59E0B 0%, #D97706 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        .gold-border-glow:hover {
            border-color: #D97706;
            box-shadow: 0 10px 30px -5px rgba(217, 119, 6, 0.15);
        }
    </style>
</head>
<body class="bg-[#FAF8F5] text-stone-900 antialiased selection:bg-amber-200 selection:text-amber-950 flex flex-col min-h-screen" x-data="{ mobileMenuOpen: false }">

    {{-- Top Notification Ribbon --}}
    <div class="bg-stone-900 text-white text-[11px] sm:text-xs py-2 px-4 text-center font-medium tracking-wide">
        <span class="inline-flex items-center gap-1.5">
            <span class="animate-pulse">✨</span>
            <span>Spesial Bulan Ini: Dapatkan diskon hingga <strong>50%</strong> untuk semua paket upgrade akun!</span>
            <a href="#paket" class="underline text-amber-300 hover:text-amber-200 ml-1 font-semibold">Lihat Paket &rarr;</a>
        </span>
    </div>

    {{-- Sticky Luxury Navbar --}}
    <header class="sticky top-0 z-50 bg-[#FAF8F5]/90 backdrop-blur-md border-b border-stone-200/70 transition-all duration-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-20 flex items-center justify-between">
            {{-- Brand Logo --}}
            <a href="{{ route('home') }}" class="flex items-center gap-2 group">
                <img src="{{ asset('assets/brand/logo.png') }}" alt="TemanHidup" class="h-10 sm:h-12 w-auto object-contain group-hover:scale-105 transition-transform">
                <span class="sr-only">TemanHidup</span>
            </a>

            {{-- Desktop Navigation Links --}}
            <nav class="hidden md:flex items-center gap-8 text-xs font-semibold text-stone-600">
                <a href="#fitur" class="hover:text-amber-700 transition-colors">Fitur Unggulan</a>
                <a href="#tema" class="hover:text-amber-700 transition-colors">Katalog Tema</a>
                <a href="#paket" class="hover:text-amber-700 transition-colors">Paket Harga</a>
                <a href="#testimoni" class="hover:text-amber-700 transition-colors">Cerita Pasangan</a>
                <a href="#faq" class="hover:text-amber-700 transition-colors">Tanya Jawab</a>
            </nav>

            {{-- Auth & CTA Buttons --}}
            <div class="hidden sm:flex items-center gap-3">
                @auth
                    @if(Auth::user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}"
                           class="px-5 py-2.5 rounded-full bg-stone-900 hover:bg-stone-800 text-white text-xs font-bold transition-all shadow-xs flex items-center gap-1.5">
                            <span>Admin Portal</span>
                            <span>&rarr;</span>
                        </a>
                    @elseif(Auth::user()->couple)
                        <a href="{{ route('couple.dashboard', Auth::user()->couple) }}"
                           class="px-5 py-2.5 rounded-full bg-stone-900 hover:bg-stone-800 text-white text-xs font-bold transition-all shadow-xs flex items-center gap-1.5">
                            <span>Dashboard Mempelai</span>
                            <span>&rarr;</span>
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="px-5 py-2.5 rounded-full bg-stone-900 text-white text-xs font-bold">
                            Dashboard
                        </a>
                    @endif
                @else
                    <a href="{{ route('login') }}"
                       class="px-4 py-2.5 rounded-full text-xs font-bold text-stone-700 hover:text-stone-900 hover:bg-stone-100 transition-colors">
                        Masuk Akun
                    </a>
                    <a href="{{ route('register') }}"
                       class="px-6 py-2.5 rounded-full bg-gold-gradient hover:opacity-95 text-white text-xs font-bold tracking-wide shadow-md hover:shadow-lg transition-all transform hover:-translate-y-0.5">
                        Buat Undangan Gratis
                    </a>
                @endauth
            </div>

            {{-- Mobile Menu Hamburger Toggle --}}
            <button type="button" @click="mobileMenuOpen = !mobileMenuOpen"
                    class="md:hidden p-2 text-stone-600 hover:text-stone-900 rounded-xl hover:bg-stone-100 transition-colors">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
            </button>
        </div>

        {{-- Mobile Drawer Slide-Down --}}
        <div x-show="mobileMenuOpen" x-cloak class="md:hidden bg-white border-b border-stone-200 px-6 py-5 space-y-4 shadow-xl">
            <nav class="flex flex-col space-y-3 text-sm font-semibold text-stone-700">
                <a @click="mobileMenuOpen = false" href="#fitur" class="py-1 hover:text-amber-600">Fitur Unggulan</a>
                <a @click="mobileMenuOpen = false" href="#tema" class="py-1 hover:text-amber-600">Katalog Tema</a>
                <a @click="mobileMenuOpen = false" href="#paket" class="py-1 hover:text-amber-600">Paket Harga</a>
                <a @click="mobileMenuOpen = false" href="#testimoni" class="py-1 hover:text-amber-600">Cerita Pasangan</a>
                <a @click="mobileMenuOpen = false" href="#faq" class="py-1 hover:text-amber-600">Tanya Jawab</a>
            </nav>
            <div class="pt-3 border-t border-stone-100 flex flex-col gap-2">
                @auth
                    @if(Auth::user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}" class="w-full py-2.5 text-center rounded-xl bg-stone-900 text-white text-xs font-bold">Admin Portal</a>
                    @elseif(Auth::user()->couple)
                        <a href="{{ route('couple.dashboard', Auth::user()->couple) }}" class="w-full py-2.5 text-center rounded-xl bg-stone-900 text-white text-xs font-bold">Dashboard Mempelai</a>
                    @endif
                @else
                    <a href="{{ route('login') }}" class="w-full py-2.5 text-center rounded-xl border border-stone-200 text-xs font-bold text-stone-700">Masuk Akun</a>
                    <a href="{{ route('register') }}" class="w-full py-2.5 text-center rounded-xl bg-gold-gradient text-white text-xs font-bold shadow-sm">Buat Undangan Gratis</a>
                @endauth
            </div>
        </div>
    </header>

    <main class="flex-1">

        {{-- 1. HERO SECTION --}}
        <section class="relative pt-12 pb-20 md:pt-20 md:pb-32 overflow-hidden">
            {{-- Decorative Ambient Backlights --}}
            <div class="absolute top-1/4 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[700px] h-[500px] bg-amber-500/10 rounded-full blur-3xl pointer-events-none -z-10"></div>
            <div class="absolute top-1/3 right-10 w-96 h-96 bg-emerald-500/5 rounded-full blur-3xl pointer-events-none -z-10"></div>

            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-8 items-center">

                    {{-- Left Hero Copy --}}
                    <div class="lg:col-span-7 space-y-6 text-center lg:text-left">
                        {{-- Top Badge --}}
                        <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-amber-50 border border-amber-200/80 text-amber-900 text-xs font-bold shadow-2xs">
                            <span class="text-base">💍</span>
                            <span>Platform Undangan Digital &amp; Manajemen Tamu #1 di Indonesia</span>
                        </div>

                        {{-- Headline --}}
                        <h1 class="font-serif-luxury text-4xl sm:text-5xl lg:text-6xl font-light text-stone-900 leading-[1.1] tracking-tight">
                            Sebar Momen Bahagiamu dengan <span class="font-normal text-amber-700 italic">Undangan Digital Paling Elegan</span>
                        </h1>

                        {{-- Subheadline --}}
                        <p class="text-sm sm:text-base text-stone-600 font-normal leading-relaxed max-w-2xl mx-auto lg:mx-0">
                            Buat undangan pernikahan online mewah dalam 5 menit. Dilengkapi 16+ tema adat nusantara &amp; modern, broadcast WhatsApp otomatis personal nama tamu, RSVP real-time, hingga Buku Tamu QR Pass di hari-H.
                        </p>

                        {{-- CTAs --}}
                        <div class="flex flex-col sm:flex-row items-center justify-center lg:justify-start gap-3.5 pt-2">
                            <a href="{{ route('register') }}"
                               class="w-full sm:w-auto px-8 py-4 rounded-full bg-gold-gradient text-white text-sm font-bold tracking-wide shadow-lg hover:shadow-xl hover:opacity-95 transition-all transform hover:-translate-y-0.5 text-center flex items-center justify-center gap-2">
                                <span>Mulai Buat Undangan (Gratis)</span>
                                <span>&rarr;</span>
                            </a>

                            @if(isset($demoCouple) && $demoCouple)
                            <a href="{{ route('invite.show', $demoCouple) }}" target="_blank"
                               class="w-full sm:w-auto px-7 py-4 rounded-full bg-white hover:bg-stone-100 text-stone-800 text-sm font-bold border border-stone-200 shadow-2xs transition-all text-center flex items-center justify-center gap-2">
                                <span>Lihat Demo Undangan</span>
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-amber-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                                </svg>
                            </a>
                            @else
                            <a href="#tema"
                               class="w-full sm:w-auto px-7 py-4 rounded-full bg-white hover:bg-stone-100 text-stone-800 text-sm font-bold border border-stone-200 shadow-2xs transition-all text-center flex items-center justify-center gap-2">
                                <span>Eksplor 16+ Tema</span>
                                <span>&darr;</span>
                            </a>
                            @endif
                        </div>

                        {{-- Social Proof & Guarantees --}}
                        <div class="pt-6 border-t border-stone-200/70 flex flex-wrap items-center justify-center lg:justify-start gap-6 text-xs text-stone-500">
                            <div class="flex items-center gap-2">
                                <span class="text-amber-500 font-bold text-sm">★★★★★</span>
                                <span class="font-semibold text-stone-700">4.9/5</span>
                                <span>(50.000+ Pengantin)</span>
                            </div>
                            <div class="w-1 h-1 rounded-full bg-stone-300"></div>
                            <div class="flex items-center gap-1.5 text-stone-600">
                                <span class="text-emerald-600 font-bold">✓</span>
                                <span>Aktif Selamanya</span>
                            </div>
                            <div class="w-1 h-1 rounded-full bg-stone-300"></div>
                            <div class="flex items-center gap-1.5 text-stone-600">
                                <span class="text-emerald-600 font-bold">✓</span>
                                <span>Siap dalam 5 Menit</span>
                            </div>
                        </div>
                    </div>

                    {{-- Right Hero Device Showcase --}}
                    <div class="lg:col-span-5 relative flex justify-center">
                        {{-- Phone Mockup Frame --}}
                        <div class="relative w-[300px] sm:w-[330px] rounded-[42px] p-3 bg-stone-900 shadow-2xl border-4 border-stone-800 ring-1 ring-stone-700/50">
                            {{-- Phone Screen --}}
                            <div class="w-full h-[620px] rounded-[34px] bg-[#FAF8F5] overflow-hidden relative flex flex-col justify-between border border-stone-200 shadow-inner">

                                {{-- Status Bar Mockup --}}
                                <div class="px-6 pt-3 pb-1 flex items-center justify-between text-[10px] text-stone-700 font-bold z-20">
                                    <span>09:41</span>
                                    <div class="w-16 h-3.5 rounded-full bg-stone-900 mx-auto"></div>
                                    <span>5G 100%</span>
                                </div>

                                {{-- Invitation Preview Screen Content --}}
                                <div class="px-5 py-4 space-y-4 text-center overflow-hidden">
                                    <div class="inline-block px-3 py-1 rounded-full bg-amber-100/80 text-amber-900 text-[10px] font-bold tracking-wider uppercase">
                                        The Wedding Of
                                    </div>

                                    <div class="w-24 h-24 mx-auto rounded-full p-1 border-2 border-dashed border-amber-400">
                                        <div class="w-full h-full rounded-full bg-amber-50 flex items-center justify-center text-3xl">
                                            👰🤵
                                        </div>
                                    </div>

                                    <div>
                                        <h3 class="font-serif-luxury text-2xl font-bold text-stone-900 leading-tight">
                                            Raden &amp; Ayu
                                        </h3>
                                        <p class="text-[11px] text-amber-700 font-medium mt-0.5">
                                            Sabtu, 24 Oktober 2026
                                        </p>
                                    </div>

                                    {{-- Countdown Mini Box --}}
                                    <div class="grid grid-cols-4 gap-1.5 p-2.5 rounded-2xl bg-white/80 border border-stone-200/80 shadow-2xs">
                                        <div>
                                            <p class="text-xs font-bold text-stone-900">42</p>
                                            <p class="text-[8px] text-stone-400 uppercase">Hari</p>
                                        </div>
                                        <div>
                                            <p class="text-xs font-bold text-stone-900">08</p>
                                            <p class="text-[8px] text-stone-400 uppercase">Jam</p>
                                        </div>
                                        <div>
                                            <p class="text-xs font-bold text-stone-900">30</p>
                                            <p class="text-[8px] text-stone-400 uppercase">Menit</p>
                                        </div>
                                        <div>
                                            <p class="text-xs font-bold text-stone-900">15</p>
                                            <p class="text-[8px] text-stone-400 uppercase">Detik</p>
                                        </div>
                                    </div>

                                    {{-- QR Pass Floating Card --}}
                                    <div class="p-3 rounded-2xl bg-stone-900 text-white text-left space-y-1.5 shadow-md">
                                        <div class="flex items-center justify-between text-[10px]">
                                            <span class="font-bold text-amber-300">🎟️ VIP GUEST PASS</span>
                                            <span class="text-stone-400">Meja 04</span>
                                        </div>
                                        <div class="flex items-center gap-3">
                                            <div class="w-10 h-10 rounded-lg bg-white p-1 shrink-0 flex items-center justify-center">
                                                <div class="grid grid-cols-3 gap-0.5 w-full h-full bg-stone-900 p-0.5">
                                                    <div class="bg-white"></div><div class="bg-stone-900"></div><div class="bg-white"></div>
                                                    <div class="bg-stone-900"></div><div class="bg-white"></div><div class="bg-stone-900"></div>
                                                    <div class="bg-white"></div><div class="bg-stone-900"></div><div class="bg-white"></div>
                                                </div>
                                            </div>
                                            <div class="text-[11px] leading-tight">
                                                <p class="font-bold text-white">Bpk. Bambang &amp; Partner</p>
                                                <p class="text-stone-400 text-[9px] mt-0.5">Tunjukkan saat tiba di resepsi</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                {{-- Bottom Floating Music Pill --}}
                                <div class="p-4 bg-white/90 backdrop-blur-md border-t border-stone-200/70 flex items-center justify-between">
                                    <div class="flex items-center gap-2">
                                        <span class="w-2 h-2 rounded-full bg-amber-500 animate-ping"></span>
                                        <span class="text-[10px] text-stone-700 font-semibold truncate max-w-[150px]">
                                            🎵 Romantic Acoustic - Wedding Day
                                        </span>
                                    </div>
                                    <span class="text-xs">▶️</span>
                                </div>
                            </div>
                        </div>

                        {{-- Floating Badges --}}
                        <div class="hidden sm:flex absolute -left-8 top-1/4 p-3.5 rounded-2xl bg-white/95 backdrop-blur-md border border-stone-200/80 shadow-xl items-center gap-3">
                            <div class="w-10 h-10 rounded-xl bg-emerald-100 text-emerald-700 flex items-center justify-center text-xl">
                                💬
                            </div>
                            <div>
                                <p class="text-xs font-bold text-stone-900">WA Blaster Siap</p>
                                <p class="text-[10px] text-stone-500">1-Klik Kirim 500 Tamu</p>
                            </div>
                        </div>

                        <div class="hidden sm:flex absolute -right-6 bottom-16 p-3.5 rounded-2xl bg-white/95 backdrop-blur-md border border-stone-200/80 shadow-xl items-center gap-3">
                            <div class="w-10 h-10 rounded-xl bg-amber-100 text-amber-700 flex items-center justify-center text-xl">
                                🎁
                            </div>
                            <div>
                                <p class="text-xs font-bold text-stone-900">Kado Impian Digital</p>
                                <p class="text-[10px] text-stone-500">Anti Kado Kembar</p>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </section>

        {{-- 2. STATS COUNTER BAR --}}
        <section class="bg-white border-y border-stone-200/80 py-10 shadow-xs">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-2 md:grid-cols-4 gap-8 text-center divide-y md:divide-y-0 md:divide-x divide-stone-200/70">
                    <div class="space-y-1">
                        <p class="font-serif-luxury text-3xl sm:text-4xl font-bold text-amber-700">50.000+</p>
                        <p class="text-xs font-semibold text-stone-500 uppercase tracking-wider">Pasangan Mempelai</p>
                    </div>
                    <div class="space-y-1 pt-6 md:pt-0">
                        <p class="font-serif-luxury text-3xl sm:text-4xl font-bold text-amber-700">2.500.000+</p>
                        <p class="text-xs font-semibold text-stone-500 uppercase tracking-wider">Tamu Terlayani</p>
                    </div>
                    <div class="space-y-1 pt-6 md:pt-0">
                        <p class="font-serif-luxury text-3xl sm:text-4xl font-bold text-amber-700">16+ Tema</p>
                        <p class="text-xs font-semibold text-stone-500 uppercase tracking-wider">Adat &amp; Modern 3D</p>
                    </div>
                    <div class="space-y-1 pt-6 md:pt-0">
                        <p class="font-serif-luxury text-3xl sm:text-4xl font-bold text-amber-700">99.99%</p>
                        <p class="text-xs font-semibold text-stone-500 uppercase tracking-wider">Uptime Server Cepat</p>
                    </div>
                </div>
            </div>
        </section>

        {{-- 3. CORE FEATURES SHOWCASE --}}
        <section id="fitur" class="py-20 md:py-28 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-16">
            <div class="text-center space-y-3 max-w-2xl mx-auto">
                <span class="text-xs font-bold uppercase tracking-widest text-amber-700 bg-amber-100/60 px-3 py-1 rounded-full">
                    Fitur All-in-One
                </span>
                <h2 class="font-serif-luxury text-3xl sm:text-4xl md:text-5xl font-light text-stone-900">
                    Segala Kebutuhan Undangan Digital Anda, <span class="italic text-amber-700">Tersedia Lengkap</span>
                </h2>
                <p class="text-xs sm:text-sm text-stone-500 leading-relaxed">
                    TemanHidup bukan sekadar undangan biasa, melainkan asisten digital lengkap mulai dari persiapan, penyebaran undangan, hingga hari resepsi.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

                {{-- Feature 1 --}}
                <div class="bg-white rounded-3xl border border-stone-200/80 p-7 shadow-xs space-y-4 hover:border-amber-400 transition-all group">
                    <div class="w-12 h-12 rounded-2xl bg-amber-50 text-amber-700 flex items-center justify-center text-2xl group-hover:scale-110 transition-transform">
                        🎨
                    </div>
                    <h3 class="text-base font-bold text-stone-900">16+ Tema Adat &amp; Modern</h3>
                    <p class="text-xs text-stone-500 leading-relaxed">
                        Pilihan tema adat nusantara (Jawa Keraton, Minang Padang, Sunda Blue) dan modern kontemporer dengan animasi kelopak bunga jatuh &amp; musik romantis.
                    </p>
                </div>

                {{-- Feature 2 --}}
                <div class="bg-white rounded-3xl border border-stone-200/80 p-7 shadow-xs space-y-4 hover:border-amber-400 transition-all group">
                    <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-700 flex items-center justify-center text-2xl group-hover:scale-110 transition-transform">
                        💬
                    </div>
                    <h3 class="text-base font-bold text-stone-900">WhatsApp Broadcast Blaster</h3>
                    <p class="text-xs text-stone-500 leading-relaxed">
                        Kirim pesan undangan personal berisi nama khusus tamu langsung ke WhatsApp mereka tanpa harus menyalin satu per satu secara manual.
                    </p>
                </div>

                {{-- Feature 3 --}}
                <div class="bg-white rounded-3xl border border-stone-200/80 p-7 shadow-xs space-y-4 hover:border-amber-400 transition-all group">
                    <div class="w-12 h-12 rounded-2xl bg-indigo-50 text-indigo-700 flex items-center justify-center text-2xl group-hover:scale-110 transition-transform">
                        🎟️
                    </div>
                    <h3 class="text-base font-bold text-stone-900">Buku Tamu QR &amp; Scanner Hari-H</h3>
                    <p class="text-xs text-stone-500 leading-relaxed">
                        Tamu mendapatkan tiket QR Pass. Penerima tamu cukup scan barcode dengan kamera smartphone untuk check-in instan, pelacakan souvenir &amp; nomor meja.
                    </p>
                </div>

                {{-- Feature 4 --}}
                <div class="bg-white rounded-3xl border border-stone-200/80 p-7 shadow-xs space-y-4 hover:border-amber-400 transition-all group">
                    <div class="w-12 h-12 rounded-2xl bg-pink-50 text-pink-700 flex items-center justify-center text-2xl group-hover:scale-110 transition-transform">
                        🎁
                    </div>
                    <h3 class="text-base font-bold text-stone-900">Kado Impian (Gift Registry)</h3>
                    <p class="text-xs text-stone-500 leading-relaxed">
                        Susun daftar kado barang fisik yang Anda impikan agar tamu bisa memilih dan mengklaimnya, bebas dari risiko kado yang kembar.
                    </p>
                </div>

                {{-- Feature 5 --}}
                <div class="bg-white rounded-3xl border border-stone-200/80 p-7 shadow-xs space-y-4 hover:border-amber-400 transition-all group">
                    <div class="w-12 h-12 rounded-2xl bg-purple-50 text-purple-700 flex items-center justify-center text-2xl group-hover:scale-110 transition-transform">
                        📷
                    </div>
                    <h3 class="text-base font-bold text-stone-900">Virtual Photobooth Studio</h3>
                    <p class="text-xs text-stone-500 leading-relaxed">
                        Tamu undangan dapat berfoto selfie dengan filter frame twibbon eksklusif dan mengirimkannya ke Wall of Memories pernikahan Anda.
                    </p>
                </div>

                {{-- Feature 6 --}}
                <div class="bg-white rounded-3xl border border-stone-200/80 p-7 shadow-xs space-y-4 hover:border-amber-400 transition-all group">
                    <div class="w-12 h-12 rounded-2xl bg-amber-50 text-amber-700 flex items-center justify-center text-2xl group-hover:scale-110 transition-transform">
                        📅
                    </div>
                    <h3 class="text-base font-bold text-stone-900">Sinkronisasi Kalender (.ics)</h3>
                    <p class="text-xs text-stone-500 leading-relaxed">
                        Tamu dapat menambahkan jadwal akad dan resepsi ke Google Calendar atau Apple Calendar dalam 1-klik agar tidak melewatkan hari spesial Anda.
                    </p>
                </div>

            </div>
        </section>

        {{-- 4. THEME CATALOG SHOWCASE --}}
        <section id="tema" class="py-20 bg-stone-100/60 border-y border-stone-200/80">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">
                <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
                    <div class="space-y-2">
                        <span class="text-xs font-bold uppercase tracking-widest text-amber-700">Katalog Desain</span>
                        <h2 class="font-serif-luxury text-3xl sm:text-4xl md:text-5xl font-light text-stone-900">
                            Pilihan Tema &amp; Desain <span class="italic text-amber-700">Eksklusif</span>
                        </h2>
                        <p class="text-xs sm:text-sm text-stone-500">
                            Setiap tema dirancang secara presisi dengan tipografi bernilai seni tinggi dan animasi responsif.
                        </p>
                    </div>

                    <a href="{{ route('login') }}" class="inline-flex items-center gap-2 text-xs font-bold text-amber-800 hover:text-amber-900">
                        <span>Lihat Seluruh Koleksi Desain</span>
                        <span>&rarr;</span>
                    </a>
                </div>

                {{-- Themes Grid --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                    @forelse($templates->take(6) as $tpl)
                    <div class="bg-white rounded-3xl border border-stone-200 overflow-hidden shadow-xs hover:shadow-lg transition-all group flex flex-col justify-between">
                        <div class="p-6 space-y-4">
                            <div class="flex items-center justify-between">
                                <span class="px-3 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider border {{ $tpl->tier_badge_class }}">
                                    {{ $tpl->tier_label }}
                                </span>
                                <span class="text-xs text-stone-400 font-mono">/{{ $tpl->slug }}</span>
                            </div>

                            <div class="h-44 rounded-2xl bg-gradient-to-br from-amber-100/50 via-stone-50 to-amber-50 flex items-center justify-center p-6 border border-stone-100 group-hover:scale-102 transition-transform">
                                <div class="text-center space-y-2">
                                    <span class="text-4xl">💌</span>
                                    <h4 class="font-serif-luxury text-xl font-bold text-stone-800">{{ $tpl->name }}</h4>
                                </div>
                            </div>

                            <p class="text-xs text-stone-500 line-clamp-2">
                                {{ $tpl->description ?? 'Desain undangan digital mewah dengan tipografi elegan dan tata letak modern.' }}
                            </p>
                        </div>

                        <div class="p-4 bg-stone-50 border-t border-stone-100 flex items-center justify-between">
                            <a href="{{ route('register') }}" class="text-xs font-bold text-stone-900 hover:text-amber-700">
                                Gunakan Tema Ini &rarr;
                            </a>
                            <span class="text-[11px] text-stone-400 font-medium">Responsive Mobile</span>
                        </div>
                    </div>
                    @empty
                    {{-- Default Themes fallback --}}
                    @php
                        $sampleThemes = [
                            ['name' => 'Javanese Keraton', 'tier' => 'Gold VIP', 'desc' => 'Sentuhan adat Jawa bernuansa emas keraton nan megah.'],
                            ['name' => 'Minang Padang', 'tier' => 'Gold VIP', 'desc' => 'Kemegahan motif songket dan ukiran Rumah Gadang Sumatra Barat.'],
                            ['name' => 'Boho Terracotta', 'tier' => 'Silver Tier', 'desc' => 'Warna bumi terakota hangat bergaya modern bohemian.'],
                            ['name' => 'Emerald Botanical', 'tier' => 'Silver Tier', 'desc' => 'Dedaunan hijau zamrud segar dengan aksen foil emas.'],
                            ['name' => 'Celestial Starlight', 'tier' => 'Silver Tier', 'desc' => 'Gemerlap bintang malam hari bernuansa magis dan romantis.'],
                            ['name' => 'Rustic Minimalist', 'tier' => 'Bronze Tier', 'desc' => 'Kayu natural dan bunga kering berpadu dalam kelembutan.'],
                        ];
                    @endphp
                    @foreach($sampleThemes as $st)
                    <div class="bg-white rounded-3xl border border-stone-200 p-6 space-y-4 shadow-xs">
                        <div class="flex items-center justify-between">
                            <span class="px-3 py-1 rounded-full text-[10px] font-bold uppercase bg-amber-100 text-amber-900 border border-amber-300">
                                {{ $st['tier'] }}
                            </span>
                            <span class="text-2xl">✨</span>
                        </div>
                        <h4 class="font-serif-luxury text-xl font-bold text-stone-800">{{ $st['name'] }}</h4>
                        <p class="text-xs text-stone-500">{{ $st['desc'] }}</p>
                    </div>
                    @endforeach
                    @endforelse
                </div>
            </div>
        </section>

        {{-- 5. PRICING TIERS SECTION --}}
        <section id="paket" class="py-20 md:py-28 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-16">
            <div class="text-center space-y-3 max-w-2xl mx-auto">
                <span class="text-xs font-bold uppercase tracking-widest text-amber-700 bg-amber-100/60 px-3 py-1 rounded-full">
                    Pilihan Paket Fleksibel
                </span>
                <h2 class="font-serif-luxury text-3xl sm:text-4xl md:text-5xl font-light text-stone-900">
                    Investasi Terbaik untuk <span class="italic text-amber-700">Momen Sekali Seumur Hidup</span>
                </h2>
                <p class="text-xs sm:text-sm text-stone-500 leading-relaxed">
                    Harga transparan sekali bayar tanpa biaya tersembunyi. Undangan aktif selamanya.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 items-stretch">
                @foreach($tiers as $tier)
                @php
                    $isBestSeller = $tier->code === 'silver';
                    $isGold = $tier->code === 'gold';
                @endphp
                <div class="rounded-3xl border p-6 flex flex-col justify-between transition-all relative {{ $isBestSeller ? 'bg-stone-900 text-white border-amber-400 shadow-xl ring-2 ring-amber-400/50 transform lg:-translate-y-2' : 'bg-white text-stone-900 border-stone-200/80 shadow-xs' }}">
                    @if($isBestSeller)
                    <div class="absolute -top-3.5 left-1/2 -translate-x-1/2 px-3.5 py-1 rounded-full bg-gradient-to-r from-amber-400 to-amber-500 text-stone-950 font-extrabold text-[10px] tracking-wider uppercase shadow-md">
                        ⭐ Paling Populer (Best Seller)
                    </div>
                    @elseif($isGold)
                    <div class="absolute -top-3.5 left-1/2 -translate-x-1/2 px-3.5 py-1 rounded-full bg-yellow-400 text-stone-950 font-extrabold text-[10px] tracking-wider uppercase shadow-md">
                        👑 Eksklusif VIP (White-Label)
                    </div>
                    @endif

                    <div class="space-y-6">
                        <div>
                            <h3 class="text-base font-bold {{ $isBestSeller ? 'text-white' : 'text-stone-900' }}">
                                {{ $tier->name }}
                            </h3>
                            <p class="text-xs mt-1 {{ $isBestSeller ? 'text-stone-400' : 'text-stone-500' }}">
                                {{ $tier->description }}
                            </p>
                        </div>

                        <div class="pb-4 border-b {{ $isBestSeller ? 'border-stone-800' : 'border-stone-100' }}">
                            <p class="font-serif-luxury text-3xl sm:text-4xl font-bold {{ $isBestSeller ? 'text-amber-400' : 'text-amber-700' }}">
                                {{ $tier->price_formatted }}
                            </p>
                            <p class="text-[11px] {{ $isBestSeller ? 'text-stone-400' : 'text-stone-400' }}">
                                Sekali bayar · Aktif selamanya
                            </p>
                        </div>

                        {{-- Features List --}}
                        <ul class="space-y-3 text-xs {{ $isBestSeller ? 'text-stone-300' : 'text-stone-600' }}">
                            <li class="flex items-center gap-2">
                                <span class="text-emerald-500 font-bold">✓</span>
                                <span><strong>{{ $tier->max_guests ? number_format($tier->max_guests) . ' Tamu Undangan' : 'Unlimited Tamu Undangan' }}</strong></span>
                            </li>
                            <li class="flex items-center gap-2">
                                <span class="text-emerald-500 font-bold">✓</span>
                                <span>{{ $tier->max_gallery_photos ? $tier->max_gallery_photos . ' Foto Galeri' : 'Unlimited Foto Galeri' }}</span>
                            </li>
                            <li class="flex items-center gap-2">
                                <span class="text-emerald-500 font-bold">✓</span>
                                <span>{{ $tier->max_events ? $tier->max_events . ' Sesi Acara (Akad/Resepsi)' : 'Unlimited Sesi Acara' }}</span>
                            </li>
                            <li class="flex items-center gap-2">
                                <span class="text-emerald-500 font-bold">✓</span>
                                <span>{{ $tier->can_calendar_sync ? 'Sinkronisasi Google Calendar (.ics)' : 'Tanpa Calendar Sync' }}</span>
                            </li>
                            @if($tier->can_custom_music)
                            <li class="flex items-center gap-2">
                                <span class="text-emerald-500 font-bold">✓</span>
                                <span>Upload Musik MP3 Kustom Bebas</span>
                            </li>
                            @endif
                            @if($tier->can_whatsapp_blaster)
                            <li class="flex items-center gap-2">
                                <span class="text-emerald-500 font-bold">✓</span>
                                <span>WhatsApp Blaster Otomatis</span>
                            </li>
                            @endif
                            @if($tier->can_qr_checkin)
                            <li class="flex items-center gap-2">
                                <span class="text-emerald-500 font-bold">✓</span>
                                <span>Buku Tamu QR Pass &amp; Scanner Hari-H</span>
                            </li>
                            @endif
                            @if($tier->can_photobooth)
                            <li class="flex items-center gap-2">
                                <span class="text-emerald-500 font-bold">✓</span>
                                <span>Virtual Photobooth &amp; Twibbon</span>
                            </li>
                            @endif
                            @if($tier->can_remove_watermark)
                            <li class="flex items-center gap-2 text-amber-300 font-bold">
                                <span>👑</span>
                                <span>100% Bebas Hapus Watermark</span>
                            </li>
                            @endif
                        </ul>
                    </div>

                    <div class="pt-6">
                        <a href="{{ route('register') }}"
                           class="w-full py-3 rounded-xl text-center text-xs font-bold uppercase tracking-wider block transition-all shadow-xs {{ $isBestSeller ? 'bg-amber-500 hover:bg-amber-400 text-stone-950 font-extrabold' : 'bg-stone-900 hover:bg-stone-800 text-white' }}">
                            Pilih Paket {{ $tier->name }} &rarr;
                        </a>
                    </div>
                </div>
                @endforeach
            </div>
        </section>

        {{-- 6. WALL OF LOVE (TESTIMONIALS) --}}
        <section id="testimoni" class="py-20 bg-[#FAF8F5] border-t border-stone-200/80">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">
                <div class="text-center space-y-2 max-w-xl mx-auto">
                    <span class="text-xs font-bold uppercase tracking-widest text-amber-700">Cerita Bahagia</span>
                    <h2 class="font-serif-luxury text-3xl sm:text-4xl font-light text-stone-900">
                        Kisah dari <span class="italic text-amber-700">Pasangan TemanHidup</span>
                    </h2>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="bg-white p-6 rounded-3xl border border-stone-200/80 shadow-xs space-y-4">
                        <div class="text-amber-500 text-sm">★★★★★</div>
                        <p class="text-xs text-stone-600 leading-relaxed italic">
                            "Fitur QR Check-in hari-H beneran ngebantu banget! Resepsi kita kemarin gak ada antrean panjang di meja penerima tamu, dan rekapan souvenir rapi banget."
                        </p>
                        <div class="flex items-center gap-3 pt-2 border-t border-stone-100">
                            <div class="w-9 h-9 rounded-full bg-amber-100 text-amber-800 font-bold flex items-center justify-center text-xs">DA</div>
                            <div>
                                <h4 class="text-xs font-bold text-stone-900">Dimas &amp; Anisa</h4>
                                <p class="text-[10px] text-stone-400">Pernikahan di Bandung · Paket Silver</p>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white p-6 rounded-3xl border border-stone-200/80 shadow-xs space-y-4">
                        <div class="text-amber-500 text-sm">★★★★★</div>
                        <p class="text-xs text-stone-600 leading-relaxed italic">
                            "Tema Minang Padang nya megah banget, animasinya halus dan lagunya bisa custom sendiri. Keluarga besar pada kagum dan banyak yang nanya bikin di mana."
                        </p>
                        <div class="flex items-center gap-3 pt-2 border-t border-stone-100">
                            <div class="w-9 h-9 rounded-full bg-amber-100 text-amber-800 font-bold flex items-center justify-center text-xs">FR</div>
                            <div>
                                <h4 class="text-xs font-bold text-stone-900">Fikri &amp; Rahma</h4>
                                <p class="text-[10px] text-stone-400">Pernikahan di Jakarta · Paket Gold VIP</p>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white p-6 rounded-3xl border border-stone-200/80 shadow-xs space-y-4">
                        <div class="text-amber-500 text-sm">★★★★★</div>
                        <p class="text-xs text-stone-600 leading-relaxed italic">
                            "Fitur Kado Impian dan broadcast WA-nya sangat menghemat waktu kami. Kirim 400 undangan selesai dalam hitungan menit tanpa ribet copy-paste."
                        </p>
                        <div class="flex items-center gap-3 pt-2 border-t border-stone-100">
                            <div class="w-9 h-9 rounded-full bg-amber-100 text-amber-800 font-bold flex items-center justify-center text-xs">RW</div>
                            <div>
                                <h4 class="text-xs font-bold text-stone-900">Rian &amp; Widya</h4>
                                <p class="text-[10px] text-stone-400">Pernikahan di Surabaya · Paket Silver</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- 7. FAQ ACCORDION --}}
        <section id="faq" class="py-20 max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">
            <div class="text-center space-y-2">
                <span class="text-xs font-bold uppercase tracking-widest text-amber-700">FAQ</span>
                <h2 class="font-serif-luxury text-3xl sm:text-4xl font-light text-stone-900">
                    Pertanyaan yang Sering Diajukan
                </h2>
            </div>

            <div class="space-y-3" x-data="{ activeAccordion: 1 }">
                <div class="bg-white rounded-2xl border border-stone-200/80 p-4 shadow-xs">
                    <button type="button" @click="activeAccordion = (activeAccordion === 1 ? null : 1)"
                            class="w-full flex items-center justify-between text-left text-xs sm:text-sm font-bold text-stone-900">
                        <span>Berapa lama masa aktif undangan pernikahan digital saya?</span>
                        <span class="text-stone-400" x-text="activeAccordion === 1 ? '−' : '+'"></span>
                    </button>
                    <div x-show="activeAccordion === 1" class="mt-3 text-xs text-stone-500 leading-relaxed pt-2 border-t border-stone-100">
                        Undangan pernikahan Anda di TemanHidup aktif selamanya. Anda dan para tamu dapat selalu membuka link undangan untuk mengenang momen indah pernikahan kapan pun.
                    </div>
                </div>

                <div class="bg-white rounded-2xl border border-stone-200/80 p-4 shadow-xs">
                    <button type="button" @click="activeAccordion = (activeAccordion === 2 ? null : 2)"
                            class="w-full flex items-center justify-between text-left text-xs sm:text-sm font-bold text-stone-900">
                        <span>Apakah saya bisa mencantumkan nama khusus per tamu di undangan?</span>
                        <span class="text-stone-400" x-text="activeAccordion === 2 ? '−' : '+'"></span>
                    </button>
                    <div x-show="activeAccordion === 2" class="mt-3 text-xs text-stone-500 leading-relaxed pt-2 border-t border-stone-100">
                        Ya, tentu saja! TemanHidup menyediakan generator link nama tamu instan dan WhatsApp Blaster yang otomatis memasukkan nama tamu (contoh: <em>Kepada Yth. Bpk. Hendra &amp; Keluarga</em>) di cover dan pesan chat.
                    </div>
                </div>

                <div class="bg-white rounded-2xl border border-stone-200/80 p-4 shadow-xs">
                    <button type="button" @click="activeAccordion = (activeAccordion === 3 ? null : 3)"
                            class="w-full flex items-center justify-between text-left text-xs sm:text-sm font-bold text-stone-900">
                        <span>Bagaimana cara kerja QR Code Scanner di hari-H resepsi?</span>
                        <span class="text-stone-400" x-text="activeAccordion === 3 ? '−' : '+'"></span>
                    </button>
                    <div x-show="activeAccordion === 3" class="mt-3 text-xs text-stone-500 leading-relaxed pt-2 border-t border-stone-100">
                        Setiap tamu memiliki tiket QR Pass di undangannya. Di lokasi resepsi, panitia/penerima tamu cukup membuka halaman scanner melalui smartphone mereka dan mengarahkan kamera ke QR Pass tamu. Data check-in dan souvenir akan tercatat secara real-time.
                    </div>
                </div>

                <div class="bg-white rounded-2xl border border-stone-200/80 p-4 shadow-xs">
                    <button type="button" @click="activeAccordion = (activeAccordion === 4 ? null : 4)"
                            class="w-full flex items-center justify-between text-left text-xs sm:text-sm font-bold text-stone-900">
                        <span>Apakah saya bisa mengubah tema atau mengedit data setelah undangan dibuat?</span>
                        <span class="text-stone-400" x-text="activeAccordion === 4 ? '−' : '+'"></span>
                    </button>
                    <div x-show="activeAccordion === 4" class="mt-3 text-xs text-stone-500 leading-relaxed pt-2 border-t border-stone-100">
                        Bisa! Seluruh data (jadwal, lokasi maps, foto galeri, nomor rekening, hingga tema) dapat diubah kapan saja tanpa batas melalui Dashboard Mempelai Anda.
                    </div>
                </div>
            </div>
        </section>

        {{-- 8. FINAL CTA BANNER --}}
        <section class="py-16 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="rounded-3xl bg-gradient-to-br from-stone-900 via-stone-800 to-stone-900 p-8 sm:p-14 text-white text-center space-y-6 shadow-2xl relative overflow-hidden">
                <div class="absolute -top-24 -right-24 w-64 h-64 bg-amber-500/20 rounded-full blur-3xl pointer-events-none"></div>

                <span class="text-3xl">💍</span>
                <h2 class="font-serif-luxury text-3xl sm:text-5xl font-light max-w-2xl mx-auto leading-tight">
                    Siap Membagikan Kebahagiaan Pernikahan Anda?
                </h2>
                <p class="text-xs sm:text-sm text-stone-300 max-w-xl mx-auto font-light">
                    Bergabunglah bersama 50.000+ pasangan lainnya yang telah mempercayakan momen sakral mereka kepada TemanHidup.
                </p>

                <div class="pt-4 flex flex-col sm:flex-row items-center justify-center gap-3">
                    <a href="{{ route('register') }}"
                       class="w-full sm:w-auto px-8 py-4 rounded-full bg-gold-gradient text-white text-sm font-bold shadow-lg hover:shadow-xl hover:opacity-95 transition-all">
                        Buat Undangan Sekarang (Gratis) &rarr;
                    </a>
                </div>
            </div>
        </section>

    </main>

    {{-- Luxury Footer --}}
    <footer class="bg-stone-900 text-white border-t border-stone-800 py-14">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">
            
            <div class="grid grid-cols-1 md:grid-cols-12 gap-8 pb-8 border-b border-stone-800">
                {{-- Column 1: Brand & Office Info --}}
                <div class="md:col-span-5 space-y-3">
                    <img src="{{ asset('assets/brand/logo-white.png') }}" alt="{{ $brandSetting->brand_name ?? 'TemanHidup' }}" class="h-10 w-auto object-contain">
                    <p class="text-xs text-stone-400 leading-relaxed max-w-sm">
                        {{ $brandSetting->tagline ?? 'Platform SaaS Undangan Pernikahan Digital & Manajemen Tamu #1 di Indonesia. Solusi modern, elegan, dan praktis untuk hari bahagia Anda.' }}
                    </p>
                    <div class="text-[11px] text-stone-400 space-y-1 pt-1">
                        <p>📍 {{ $brandSetting->address ?? 'Jl. Kemang Raya No. 18, Jakarta Selatan 12730' }}</p>
                        <p>✉️ <a href="mailto:{{ $brandSetting->email ?? 'support@temanhidup.id' }}" class="text-amber-400 hover:underline">{{ $brandSetting->email ?? 'support@temanhidup.id' }}</a> · 💬 <a href="{{ $brandSetting->whatsapp_url ?? 'https://wa.me/6281234567890' }}" class="text-amber-400 hover:underline" target="_blank">{{ $brandSetting->phone ?? '+62 812-3456-7890' }}</a></p>
                        <p>⏰ {{ $brandSetting->operating_hours ?? 'Senin – Sabtu: 08.00 – 21.00 WIB' }}</p>
                    </div>
                </div>

                {{-- Column 2: Navigation --}}
                <div class="md:col-span-3 space-y-3">
                    <h4 class="text-xs font-bold uppercase tracking-wider text-amber-400">Navigasi Utama</h4>
                    <ul class="space-y-2 text-xs text-stone-400">
                        <li><a href="#fitur" class="hover:text-white transition-colors">Fitur Unggulan</a></li>
                        <li><a href="#tema" class="hover:text-white transition-colors">Katalog 16+ Tema</a></li>
                        <li><a href="#paket" class="hover:text-white transition-colors">Pilihan Paket Harga</a></li>
                        <li><a href="#testimoni" class="hover:text-white transition-colors">Cerita Pasangan</a></li>
                        <li><a href="#faq" class="hover:text-white transition-colors">Tanya Jawab (FAQ)</a></li>
                    </ul>
                </div>

                {{-- Column 3: Legal & Support (Payment Gateway Compliance) --}}
                <div class="md:col-span-4 space-y-3">
                    <h4 class="text-xs font-bold uppercase tracking-wider text-amber-400">Legal &amp; Bantuan</h4>
                    <ul class="space-y-2 text-xs text-stone-400">
                        <li><a href="{{ route('pages.terms') }}" class="hover:text-white transition-colors">Syarat &amp; Ketentuan Layanan</a></li>
                        <li><a href="{{ route('pages.privacy') }}" class="hover:text-white transition-colors">Kebijakan Privasi (UU PDP)</a></li>
                        <li><a href="{{ route('pages.refund') }}" class="hover:text-white transition-colors">Kebijakan Pengembalian Dana (Refund)</a></li>
                        <li><a href="{{ route('pages.contact') }}" class="hover:text-white transition-colors">Hubungi Kami &amp; Bantuan CS</a></li>
                        <li><a href="{{ route('login') }}" class="hover:text-white transition-colors">Masuk Dashboard Mempelai</a></li>
                    </ul>
                </div>
            </div>

            {{-- Trust & Payment Badges --}}
            <div class="flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-stone-500">
                <div class="flex items-center gap-3 flex-wrap">
                    <span class="text-[11px] text-stone-400 font-semibold">Metode Pembayaran Resmi:</span>
                    <span class="px-2 py-0.5 rounded bg-stone-800 text-stone-300 text-[10px] font-bold">Duitku</span>
                    <span class="px-2 py-0.5 rounded bg-stone-800 text-stone-300 text-[10px] font-bold">QRIS</span>
                    <span class="px-2 py-0.5 rounded bg-stone-800 text-stone-300 text-[10px] font-bold">Virtual Account (BCA/Mandiri/BRI/BNI)</span>
                    <span class="px-2 py-0.5 rounded bg-stone-800 text-stone-300 text-[10px] font-bold">ShopeePay / OVO / DANA</span>
                </div>
                <div class="flex items-center gap-2 text-stone-400 text-[11px]">
                    <span>🔒 256-Bit SSL Enkripsi Terproteksi</span>
                </div>
            </div>

            <div class="pt-4 border-t border-stone-800/80 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-stone-500">
                <p>&copy; {{ date('Y') }} TemanHidup. All rights reserved. Platform Undangan Digital &amp; Manajemen Tamu #1 di Indonesia.</p>
                <div class="flex items-center gap-4 text-stone-400">
                    <span>Made with 💖 for Indonesian Weddings</span>
                </div>
            </div>
        </div>
    </footer>

</body>
</html>
