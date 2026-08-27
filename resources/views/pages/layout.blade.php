<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Legal') — TemanHidup</title>
    <meta name="description" content="@yield('meta_description', 'Platform Undangan Pernikahan Digital & Manajemen Resepsi #1 di Indonesia.')">
    <link rel="icon" type="image/png" href="{{ asset('assets/brand/favicon.png') }}">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,600;0,700;1,400&family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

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
        .bg-gold-gradient {
            background: linear-gradient(135deg, #F59E0B 0%, #D97706 50%, #B45309 100%);
        }
    </style>
</head>
<body class="bg-[#FAF8F5] text-stone-900 antialiased selection:bg-amber-200 selection:text-amber-950 flex flex-col min-h-screen">

    {{-- Sticky Navbar --}}
    <header class="sticky top-0 z-50 bg-[#FAF8F5]/90 backdrop-blur-md border-b border-stone-200/80 transition-all duration-300">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 h-20 flex items-center justify-between">
            <a href="{{ route('home') }}" class="flex items-center gap-2 group">
                <img src="{{ asset('assets/brand/logo.png') }}" alt="TemanHidup" class="h-10 w-auto object-contain group-hover:scale-105 transition-transform">
                <span class="sr-only">TemanHidup</span>
            </a>

            <nav class="hidden md:flex items-center gap-6 text-xs font-semibold text-stone-600">
                <a href="{{ route('home') }}#fitur" class="hover:text-amber-700 transition-colors">Fitur</a>
                <a href="{{ route('home') }}#paket" class="hover:text-amber-700 transition-colors">Paket Harga</a>
                <a href="{{ route('pages.terms') }}" class="hover:text-amber-700 transition-colors {{ request()->routeIs('pages.terms') ? 'text-amber-800 font-bold' : '' }}">Syarat &amp; Ketentuan</a>
                <a href="{{ route('pages.privacy') }}" class="hover:text-amber-700 transition-colors {{ request()->routeIs('pages.privacy') ? 'text-amber-800 font-bold' : '' }}">Kebijakan Privasi</a>
                <a href="{{ route('pages.refund') }}" class="hover:text-amber-700 transition-colors {{ request()->routeIs('pages.refund') ? 'text-amber-800 font-bold' : '' }}">Kebijakan Refund</a>
                <a href="{{ route('pages.contact') }}" class="hover:text-amber-700 transition-colors {{ request()->routeIs('pages.contact') ? 'text-amber-800 font-bold' : '' }}">Hubungi Kami</a>
            </nav>

            <div class="flex items-center gap-3">
                <a href="{{ route('login') }}" class="px-5 py-2.5 rounded-full bg-stone-900 hover:bg-stone-800 text-white text-xs font-bold transition-all shadow-xs">
                    Masuk Akun &rarr;
                </a>
            </div>
        </div>
    </header>

    {{-- Main Content --}}
    <main class="flex-1 py-12 sm:py-16">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            {{-- Breadcrumb --}}
            <div class="mb-6 flex items-center gap-2 text-xs text-stone-500">
                <a href="{{ route('home') }}" class="hover:text-stone-900 transition-colors">Beranda</a>
                <span>/</span>
                <span class="text-stone-800 font-medium">@yield('title')</span>
            </div>

            <div class="bg-white border border-stone-200/90 rounded-3xl p-6 sm:p-12 shadow-xs space-y-8">
                @yield('content')
            </div>
        </div>
    </main>

    {{-- Footer --}}
    <footer class="bg-stone-900 text-white border-t border-stone-800 py-12">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
            <div class="flex flex-col md:flex-row items-center justify-between gap-6">
                <div class="flex items-center gap-2.5">
                    <img src="{{ asset('assets/brand/logo-white.png') }}" alt="TemanHidup" class="h-10 w-auto object-contain">
                </div>

                <div class="flex flex-wrap justify-center gap-6 text-xs text-stone-400">
                    <a href="{{ route('pages.terms') }}" class="hover:text-amber-400 transition-colors">Syarat &amp; Ketentuan</a>
                    <a href="{{ route('pages.privacy') }}" class="hover:text-amber-400 transition-colors">Kebijakan Privasi</a>
                    <a href="{{ route('pages.refund') }}" class="hover:text-amber-400 transition-colors">Kebijakan Refund</a>
                    <a href="{{ route('pages.contact') }}" class="hover:text-amber-400 transition-colors">Hubungi Kami</a>
                    <a href="{{ route('login') }}" class="hover:text-amber-400 transition-colors">Masuk Akun</a>
                </div>
            </div>

            <div class="pt-6 border-t border-stone-800/80 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-stone-500">
                <p>&copy; {{ date('Y') }} TemanHidup. All rights reserved. Platform Undangan Digital &amp; Manajemen Tamu #1 di Indonesia.</p>
                <div class="flex items-center gap-2 text-stone-400 text-[11px]">
                    <span>🔒 Secured by Midtrans &amp; SSL 256-Bit</span>
                </div>
            </div>
        </div>
    </footer>

</body>
</html>
