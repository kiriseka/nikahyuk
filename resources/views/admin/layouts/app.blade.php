<!DOCTYPE html>
<html lang="id" class="h-full bg-stone-100/70">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Portal') — TemanHidup</title>
    <link rel="icon" type="image/png" href="{{ asset('assets/brand/favicon.png') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,600;1,400&family=Instrument+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    @livewireStyles
    <style>
        [x-cloak] { display: none !important; }
    </style>
    <script data-cfasync="false">
        window.toggleAdminSidebar = function(open) {
            try {
                const body = document.querySelector('body[x-data]');
                if (body && body._x_dataStack && body._x_dataStack[0]) {
                    body._x_dataStack[0].sidebarOpen = (open !== undefined ? open : !body._x_dataStack[0].sidebarOpen);
                    return;
                }
            } catch(e) {}
            const drawer = document.getElementById('admin-mobile-drawer');
            if (drawer) {
                if (open) {
                    drawer.classList.remove('hidden');
                    drawer.style.display = 'block';
                } else {
                    drawer.classList.add('hidden');
                    drawer.style.display = 'none';
                }
            }
        };
    </script>
</head>
<body class="h-full text-stone-800 antialiased selection:bg-amber-600 selection:text-white"
      style="font-family: 'Instrument Sans', sans-serif;"
      x-data="{ sidebarOpen: false }"
      @keydown.escape.window="sidebarOpen = false">

<div class="min-h-full flex flex-col md:flex-row">

    {{-- 1. Desktop Sidebar (Only visible on md+ screens) --}}
    <aside class="hidden md:flex md:sticky md:top-0 md:z-30 h-screen w-72 bg-stone-900 text-stone-300 flex-col border-r border-stone-800 shrink-0">

        {{-- Brand & Header --}}
        <div class="p-6 border-b border-stone-800 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <a href="{{ route('admin.dashboard') }}" class="block">
                    <img src="{{ asset('assets/brand/logo-white.png') }}" alt="TemanHidup" class="h-9 w-auto object-contain">
                </a>
                <span class="text-[10px] font-semibold tracking-widest uppercase text-amber-400/90 bg-amber-500/10 px-2 py-0.5 rounded-full border border-amber-500/20">
                    Admin
                </span>
            </div>
        </div>

        {{-- Nav Links --}}
        <nav class="flex-1 overflow-y-auto px-4 py-5 space-y-1.5 text-sm">
            <div class="px-3 pb-2 text-[11px] font-semibold uppercase tracking-wider text-stone-500">
                Menu Utama
            </div>

            <a href="{{ route('admin.dashboard') }}"
               class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition-all font-medium {{ request()->routeIs('admin.dashboard') ? 'bg-amber-500/15 text-amber-300 border border-amber-500/30 shadow-xs' : 'text-stone-400 hover:bg-stone-800/80 hover:text-stone-200' }}">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 {{ request()->routeIs('admin.dashboard') ? 'text-amber-400' : 'text-stone-400' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/>
                </svg>
                <span>Dashboard Overview</span>
            </a>

            <a href="{{ route('admin.couples.index') }}"
               class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition-all font-medium {{ request()->routeIs('admin.couples.*') ? 'bg-amber-500/15 text-amber-300 border border-amber-500/30 shadow-xs' : 'text-stone-400 hover:bg-stone-800/80 hover:text-stone-200' }}">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 {{ request()->routeIs('admin.couples.*') ? 'text-amber-400' : 'text-stone-400' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                </svg>
                <div class="flex-1 flex items-center justify-between">
                    <span>Pasangan & Akun</span>
                </div>
            </a>

            <div class="pt-4 px-3 pb-2 text-[11px] font-semibold uppercase tracking-wider text-stone-500">
                Katalog & Konten
            </div>

            <a href="{{ route('admin.templates.index') }}"
               class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition-all font-medium {{ request()->routeIs('admin.templates.*') ? 'bg-amber-500/15 text-amber-300 border border-amber-500/30 shadow-xs' : 'text-stone-400 hover:bg-stone-800/80 hover:text-stone-200' }}">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 {{ request()->routeIs('admin.templates.*') ? 'text-amber-400' : 'text-stone-400' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M4 5a1 1 0 011-1h14a1 1 0 011 1v2a1 1 0 01-1 1H5a1 1 0 01-1-1V5zM4 13a1 1 0 011-1h6a1 1 0 011 1v6a1 1 0 01-1 1H5a1 1 0 01-1-1v-6zM16 13a1 1 0 011-1h2a1 1 0 011 1v6a1 1 0 01-1 1h-2a1 1 0 01-1-1v-6z"/>
                </svg>
                <span>Tema & Template</span>
            </a>

            <a href="{{ route('admin.music-tracks.index') }}"
               class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition-all font-medium {{ request()->routeIs('admin.music-tracks.*') ? 'bg-amber-500/15 text-amber-300 border border-amber-500/30 shadow-xs' : 'text-stone-400 hover:bg-stone-800/80 hover:text-stone-200' }}">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 {{ request()->routeIs('admin.music-tracks.*') ? 'text-amber-400' : 'text-stone-400' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M9 19V6l12-3v13M9 19c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zm12-3c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zM9 10l12-3"/>
                </svg>
                <span>Pustaka Musik</span>
            </a>

            <a href="{{ route('admin.guestbook.index') }}"
               class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition-all font-medium {{ request()->routeIs('admin.guestbook.*') ? 'bg-amber-500/15 text-amber-300 border border-amber-500/30 shadow-xs' : 'text-stone-400 hover:bg-stone-800/80 hover:text-stone-200' }}">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 {{ request()->routeIs('admin.guestbook.*') ? 'text-amber-400' : 'text-stone-400' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/>
                </svg>
                <span>Moderasi Doa & Pesan</span>
            </a>

            <div class="pt-4 px-3 pb-2 text-[11px] font-semibold uppercase tracking-wider text-stone-500">
                Monetisasi & Konfigurasi
            </div>

            <a href="{{ route('admin.plan-tiers.index') }}"
               class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition-all font-medium {{ request()->routeIs('admin.plan-tiers.*') ? 'bg-amber-500/15 text-amber-300 border border-amber-500/30 shadow-xs' : 'text-stone-400 hover:bg-stone-800/80 hover:text-stone-200' }}">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 {{ request()->routeIs('admin.plan-tiers.*') ? 'text-amber-400' : 'text-stone-400' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <span>Paket & Fitur Tier</span>
            </a>

            <a href="{{ route('admin.coupons.index') }}"
               class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition-all font-medium {{ request()->routeIs('admin.coupons.*') ? 'bg-amber-500/15 text-amber-300 border border-amber-500/30 shadow-xs' : 'text-stone-400 hover:bg-stone-800/80 hover:text-stone-200' }}">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 {{ request()->routeIs('admin.coupons.*') ? 'text-amber-400' : 'text-stone-400' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                </svg>
                <span>Kupon & Diskon</span>
            </a>

            <a href="{{ route('admin.brand-settings.edit') }}"
               class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition-all font-medium {{ request()->routeIs('admin.brand-settings.*') ? 'bg-amber-500/15 text-amber-300 border border-amber-500/30 shadow-xs' : 'text-stone-400 hover:bg-stone-800/80 hover:text-stone-200' }}">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 {{ request()->routeIs('admin.brand-settings.*') ? 'text-amber-400' : 'text-stone-400' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                </svg>
                <span>Brand & Kontak Legal</span>
            </a>
        </nav>

        {{-- Admin Footer / Profile --}}
        <div class="p-4 border-t border-stone-800 bg-stone-950/50">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-3 min-w-0">
                    <div class="w-8 h-8 rounded-lg bg-stone-800 border border-stone-700 flex items-center justify-center text-xs font-semibold text-amber-400 shrink-0">
                        {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}
                    </div>
                    <div class="min-w-0">
                        <p class="text-xs font-medium text-white truncate">{{ auth()->user()->name ?? 'Super Administrator' }}</p>
                        <p class="text-[11px] text-stone-500 truncate">{{ auth()->user()->email ?? 'admin@temanhidup.my.id' }}</p>
                    </div>
                </div>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" title="Keluar" class="text-stone-400 hover:text-rose-400 p-1.5 rounded-lg hover:bg-stone-800 transition-colors cursor-pointer">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                        </svg>
                    </button>
                </form>
            </div>
        </div>
    </aside>

    {{-- 2. Mobile Drawer Slide-over (Only rendered when sidebarOpen is true on mobile) --}}
    <div id="admin-mobile-drawer"
         x-show="sidebarOpen"
         x-cloak
         class="fixed inset-0 z-50 md:hidden"
         role="dialog"
         aria-modal="true">

        {{-- Backdrop --}}
        <div x-show="sidebarOpen"
             x-transition:enter="transition-opacity ease-linear duration-200"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition-opacity ease-linear duration-200"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             class="fixed inset-0 bg-stone-950/75 backdrop-blur-xs"
             @click="sidebarOpen = false"
             onclick="typeof toggleAdminSidebar === 'function' && toggleAdminSidebar(false)"
             aria-hidden="true"></div>

        {{-- Slide-over Panel --}}
        <div @click.stop
             x-show="sidebarOpen"
             x-transition:enter="transition ease-out duration-300 transform"
             x-transition:enter-start="-translate-x-full"
             x-transition:enter-end="translate-x-0"
             x-transition:leave="transition ease-in duration-200 transform"
             x-transition:leave-start="translate-x-0"
             x-transition:leave-end="-translate-x-full"
             class="fixed inset-y-0 left-0 w-72 max-w-[85vw] bg-stone-900 text-stone-300 shadow-2xl flex flex-col border-r border-stone-800 z-50">

            {{-- Brand & Header + Close Button --}}
            <div class="p-5 border-b border-stone-800 flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <a href="{{ route('admin.dashboard') }}" class="block">
                        <img src="{{ asset('assets/brand/logo-white.png') }}" alt="TemanHidup" class="h-8 w-auto object-contain">
                    </a>
                    <span class="text-[10px] font-semibold tracking-widest uppercase text-amber-400/90 bg-amber-500/10 px-2 py-0.5 rounded-full border border-amber-500/20">
                        Admin
                    </span>
                </div>

                <button type="button"
                        @click="sidebarOpen = false"
                        onclick="typeof toggleAdminSidebar === 'function' && toggleAdminSidebar(false)"
                        class="text-stone-400 hover:text-white p-2 rounded-xl hover:bg-stone-800 transition-colors cursor-pointer"
                        aria-label="Tutup Menu">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            {{-- Mobile Nav Links --}}
            <nav class="flex-1 overflow-y-auto px-4 py-5 space-y-1.5 text-sm">
                <div class="px-3 pb-2 text-[11px] font-semibold uppercase tracking-wider text-stone-500">
                    Menu Utama
                </div>

                <a href="{{ route('admin.dashboard') }}"
                   @click="sidebarOpen = false"
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition-all font-medium {{ request()->routeIs('admin.dashboard') ? 'bg-amber-500/15 text-amber-300 border border-amber-500/30 shadow-xs' : 'text-stone-400 hover:bg-stone-800/80 hover:text-stone-200' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 {{ request()->routeIs('admin.dashboard') ? 'text-amber-400' : 'text-stone-400' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/>
                    </svg>
                    <span>Dashboard Overview</span>
                </a>

                <a href="{{ route('admin.couples.index') }}"
                   @click="sidebarOpen = false"
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition-all font-medium {{ request()->routeIs('admin.couples.*') ? 'bg-amber-500/15 text-amber-300 border border-amber-500/30 shadow-xs' : 'text-stone-400 hover:bg-stone-800/80 hover:text-stone-200' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 {{ request()->routeIs('admin.couples.*') ? 'text-amber-400' : 'text-stone-400' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                    </svg>
                    <div class="flex-1 flex items-center justify-between">
                        <span>Pasangan & Akun</span>
                    </div>
                </a>

                <div class="pt-4 px-3 pb-2 text-[11px] font-semibold uppercase tracking-wider text-stone-500">
                    Katalog & Konten
                </div>

                <a href="{{ route('admin.templates.index') }}"
                   @click="sidebarOpen = false"
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition-all font-medium {{ request()->routeIs('admin.templates.*') ? 'bg-amber-500/15 text-amber-300 border border-amber-500/30 shadow-xs' : 'text-stone-400 hover:bg-stone-800/80 hover:text-stone-200' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 {{ request()->routeIs('admin.templates.*') ? 'text-amber-400' : 'text-stone-400' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M4 5a1 1 0 011-1h14a1 1 0 011 1v2a1 1 0 01-1 1H5a1 1 0 01-1-1V5zM4 13a1 1 0 011-1h6a1 1 0 011 1v6a1 1 0 01-1 1H5a1 1 0 01-1-1v-6zM16 13a1 1 0 011-1h2a1 1 0 011 1v6a1 1 0 01-1 1h-2a1 1 0 01-1-1v-6z"/>
                    </svg>
                    <span>Tema & Template</span>
                </a>

                <a href="{{ route('admin.music-tracks.index') }}"
                   @click="sidebarOpen = false"
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition-all font-medium {{ request()->routeIs('admin.music-tracks.*') ? 'bg-amber-500/15 text-amber-300 border border-amber-500/30 shadow-xs' : 'text-stone-400 hover:bg-stone-800/80 hover:text-stone-200' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 {{ request()->routeIs('admin.music-tracks.*') ? 'text-amber-400' : 'text-stone-400' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M9 19V6l12-3v13M9 19c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zm12-3c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zM9 10l12-3"/>
                    </svg>
                    <span>Pustaka Musik</span>
                </a>

                <a href="{{ route('admin.guestbook.index') }}"
                   @click="sidebarOpen = false"
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition-all font-medium {{ request()->routeIs('admin.guestbook.*') ? 'bg-amber-500/15 text-amber-300 border border-amber-500/30 shadow-xs' : 'text-stone-400 hover:bg-stone-800/80 hover:text-stone-200' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 {{ request()->routeIs('admin.guestbook.*') ? 'text-amber-400' : 'text-stone-400' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/>
                    </svg>
                    <span>Moderasi Doa & Pesan</span>
                </a>

                <div class="pt-4 px-3 pb-2 text-[11px] font-semibold uppercase tracking-wider text-stone-500">
                    Monetisasi & Konfigurasi
                </div>

                <a href="{{ route('admin.plan-tiers.index') }}"
                   @click="sidebarOpen = false"
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition-all font-medium {{ request()->routeIs('admin.plan-tiers.*') ? 'bg-amber-500/15 text-amber-300 border border-amber-500/30 shadow-xs' : 'text-stone-400 hover:bg-stone-800/80 hover:text-stone-200' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 {{ request()->routeIs('admin.plan-tiers.*') ? 'text-amber-400' : 'text-stone-400' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <span>Paket & Fitur Tier</span>
                </a>

                <a href="{{ route('admin.coupons.index') }}"
                   @click="sidebarOpen = false"
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition-all font-medium {{ request()->routeIs('admin.coupons.*') ? 'bg-amber-500/15 text-amber-300 border border-amber-500/30 shadow-xs' : 'text-stone-400 hover:bg-stone-800/80 hover:text-stone-200' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 {{ request()->routeIs('admin.coupons.*') ? 'text-amber-400' : 'text-stone-400' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                    </svg>
                    <span>Kupon & Diskon</span>
                </a>

                <a href="{{ route('admin.brand-settings.edit') }}"
                   @click="sidebarOpen = false"
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition-all font-medium {{ request()->routeIs('admin.brand-settings.*') ? 'bg-amber-500/15 text-amber-300 border border-amber-500/30 shadow-xs' : 'text-stone-400 hover:bg-stone-800/80 hover:text-stone-200' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 {{ request()->routeIs('admin.brand-settings.*') ? 'text-amber-400' : 'text-stone-400' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                    </svg>
                    <span>Brand & Kontak Legal</span>
                </a>
            </nav>

            {{-- Mobile Admin Profile & Logout --}}
            <div class="p-4 border-t border-stone-800 bg-stone-950/50">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-3 min-w-0">
                        <div class="w-8 h-8 rounded-lg bg-stone-800 border border-stone-700 flex items-center justify-center text-xs font-semibold text-amber-400 shrink-0">
                            {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}
                        </div>
                        <div class="min-w-0">
                            <p class="text-xs font-medium text-white truncate">{{ auth()->user()->name ?? 'Super Administrator' }}</p>
                            <p class="text-[11px] text-stone-500 truncate">{{ auth()->user()->email ?? 'admin@temanhidup.my.id' }}</p>
                        </div>
                    </div>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" title="Keluar" class="text-stone-400 hover:text-rose-400 p-1.5 rounded-lg hover:bg-stone-800 transition-colors cursor-pointer">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                            </svg>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    {{-- Main Content Area --}}
    <div class="flex-1 flex flex-col min-w-0">
        
        {{-- Top Navigation Bar --}}
        <header class="sticky top-0 z-20 bg-white/95 backdrop-blur border-b border-stone-200/80 px-4 sm:px-8 py-3.5 flex items-center justify-between shadow-xs">
            <div class="flex items-center gap-2.5 sm:gap-3">
                <button @click="sidebarOpen = true"
                        onclick="typeof toggleAdminSidebar === 'function' && toggleAdminSidebar(true)"
                        type="button"
                        class="md:hidden text-stone-600 hover:text-stone-900 p-1.5 rounded-lg hover:bg-stone-100 transition-colors cursor-pointer"
                        aria-label="Buka Navigasi">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
                <div class="flex items-center gap-1.5 sm:gap-2 text-xs text-stone-500">
                    <span class="hidden sm:inline font-medium text-stone-400">Admin</span>
                    <span class="hidden sm:inline text-stone-300">/</span>
                    <span class="font-semibold text-stone-800 truncate max-w-[150px] sm:max-w-none">@yield('page-title', 'Overview')</span>
                </div>
            </div>

            <div class="flex items-center gap-2 sm:gap-3">
                <a href="{{ route('admin.couples.create') }}"
                   class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-semibold rounded-lg bg-amber-600 text-white hover:bg-amber-700 shadow-sm transition-all">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                    </svg>
                    <span class="hidden sm:inline">Buat Akun Baru</span>
                    <span class="sm:hidden">Akun Baru</span>
                </a>
            </div>
        </header>

        {{-- Flash Messages --}}
        <div class="px-4 sm:px-8 pt-4 sm:pt-6">
            @if(session('success'))
            <div class="mb-4 bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-xl flex items-center gap-3 text-xs sm:text-sm shadow-xs animate-fade-in" role="alert">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-emerald-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <span class="font-medium flex-1">{{ session('success') }}</span>
            </div>
            @endif

            @if(session('error'))
            <div class="mb-4 bg-rose-50 border border-rose-200 text-rose-800 px-4 py-3 rounded-xl flex items-center gap-3 text-xs sm:text-sm shadow-xs" role="alert">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-rose-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <span class="font-medium flex-1">{{ session('error') }}</span>
            </div>
            @endif
        </div>

        {{-- Main Page Slot --}}
        <main class="flex-1 px-4 sm:px-8 py-4 sm:py-6 pb-24 md:pb-8 max-w-7xl w-full mx-auto">
            @yield('content')
        </main>
    </div>

    {{-- Admin Mobile Bottom Navigation Bar (App-like feel) --}}
    <nav class="md:hidden fixed bottom-0 left-0 right-0 z-40 bg-stone-900/95 backdrop-blur-md border-t border-stone-800 px-2 py-2 flex items-center justify-around shadow-2xl text-stone-400">
        <a href="{{ route('admin.dashboard') }}"
           class="flex flex-col items-center gap-1 py-1 px-2 rounded-lg text-[10px] font-medium transition-colors {{ request()->routeIs('admin.dashboard') ? 'text-amber-400 font-bold' : 'hover:text-stone-200' }}">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 {{ request()->routeIs('admin.dashboard') ? 'text-amber-400' : 'text-stone-400' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/>
            </svg>
            <span>Ringkasan</span>
        </a>

        <a href="{{ route('admin.couples.index') }}"
           class="flex flex-col items-center gap-1 py-1 px-2 rounded-lg text-[10px] font-medium transition-colors {{ request()->routeIs('admin.couples.*') ? 'text-amber-400 font-bold' : 'hover:text-stone-200' }}">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 {{ request()->routeIs('admin.couples.*') ? 'text-amber-400' : 'text-stone-400' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
            </svg>
            <span>Pasangan</span>
        </a>

        <a href="{{ route('admin.templates.index') }}"
           class="flex flex-col items-center gap-1 py-1 px-2 rounded-lg text-[10px] font-medium transition-colors {{ request()->routeIs('admin.templates.*') ? 'text-amber-400 font-bold' : 'hover:text-stone-200' }}">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 {{ request()->routeIs('admin.templates.*') ? 'text-amber-400' : 'text-stone-400' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M4 5a1 1 0 011-1h14a1 1 0 011 1v2a1 1 0 01-1 1H5a1 1 0 01-1-1V5zM4 13a1 1 0 011-1h6a1 1 0 011 1v6a1 1 0 01-1 1H5a1 1 0 01-1-1v-6zM16 13a1 1 0 011-1h2a1 1 0 011 1v6a1 1 0 01-1 1h-2a1 1 0 01-1-1v-6z"/>
            </svg>
            <span>Tema</span>
        </a>

        <a href="{{ route('admin.music-tracks.index') }}"
           class="flex flex-col items-center gap-1 py-1 px-2 rounded-lg text-[10px] font-medium transition-colors {{ request()->routeIs('admin.music-tracks.*') ? 'text-amber-400 font-bold' : 'hover:text-stone-200' }}">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 {{ request()->routeIs('admin.music-tracks.*') ? 'text-amber-400' : 'text-stone-400' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M9 19V6l12-3v13M9 19c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zm12-3c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zM9 10l12-3"/>
            </svg>
            <span>Musik</span>
        </a>

        <button @click="sidebarOpen = true"
                onclick="typeof toggleAdminSidebar === 'function' && toggleAdminSidebar(true)"
                type="button"
                class="flex flex-col items-center gap-1 py-1 px-2 rounded-lg text-[10px] font-medium text-stone-400 hover:text-amber-400 transition-colors cursor-pointer">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M4 6h16M4 12h16M4 18h16"/>
            </svg>
            <span>Menu</span>
        </button>
    </nav>
</div>

@include('components.toast')

@livewireScriptConfig
</body>
</html>
