<!DOCTYPE html>
<html lang="id" class="h-full bg-stone-100/60">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>@yield('title', 'Dashboard') — TemanHidup</title>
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
        window.copyToClipboard = function(text, el, successText = '✓ Disalin', duration = 2000) {
            if (!text) return Promise.reject('No text provided');

            return new Promise((resolve) => {
                const onSuccess = () => {
                    if (el) {
                        const originalText = el.getAttribute('data-orig-text') || el.innerHTML;
                        if (!el.getAttribute('data-orig-text')) {
                            el.setAttribute('data-orig-text', originalText);
                        }
                        el.innerHTML = successText;
                        setTimeout(() => {
                            el.innerHTML = el.getAttribute('data-orig-text');
                        }, duration);
                    }
                    resolve(true);
                };

                const fallbackCopy = () => {
                    try {
                        const textarea = document.createElement('textarea');
                        textarea.value = text;
                        textarea.style.position = 'fixed';
                        textarea.style.top = '0';
                        textarea.style.left = '0';
                        textarea.style.width = '2em';
                        textarea.style.height = '2em';
                        textarea.style.padding = '0';
                        textarea.style.border = 'none';
                        textarea.style.outline = 'none';
                        textarea.style.boxShadow = 'none';
                        textarea.style.background = 'transparent';
                        textarea.style.opacity = '0';
                        textarea.setAttribute('readonly', '');
                        document.body.appendChild(textarea);
                        textarea.focus();
                        textarea.select();
                        textarea.setSelectionRange(0, textarea.value.length);
                        const successful = document.execCommand('copy');
                        document.body.removeChild(textarea);
                        if (successful) {
                            onSuccess();
                        } else {
                            window.prompt('Salin link berikut (Ctrl+C / Cmd+C):', text);
                            onSuccess();
                        }
                    } catch (err) {
                        window.prompt('Salin link berikut (Ctrl+C / Cmd+C):', text);
                        onSuccess();
                    }
                };

                if (navigator.clipboard && window.isSecureContext) {
                    navigator.clipboard.writeText(text).then(onSuccess).catch(fallbackCopy);
                } else {
                    fallbackCopy();
                }
            });
        };

        window.toggleCoupleSidebar = function(open) {
            try {
                const body = document.querySelector('body[x-data]');
                if (body && body._x_dataStack && body._x_dataStack[0]) {
                    body._x_dataStack[0].mobileMenuOpen = (open !== undefined ? open : !body._x_dataStack[0].mobileMenuOpen);
                    return;
                }
            } catch(e) {}
            const drawer = document.getElementById('couple-mobile-drawer');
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
<body class="h-full text-stone-800 antialiased selection:bg-stone-800 selection:text-white"
      style="font-family: 'Instrument Sans', sans-serif;"
      x-data="{ mobileMenuOpen: false, moreMenuOpen: false }"
      @keydown.escape.window="mobileMenuOpen = false; moreMenuOpen = false">

<div class="min-h-full flex flex-col">

    {{-- Impersonation Alert Banner --}}
    @if(session()->has('impersonator_id'))
    <div class="bg-amber-500 text-stone-950 px-4 py-2 text-xs font-medium flex items-center justify-between shadow-xs sticky top-0 z-50">
        <div class="flex items-center gap-2">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
            </svg>
            <span><strong>Mode Impersonasi Admin:</strong> Anda sedang mengelola akun <strong>{{ $couple->bride_name }} & {{ $couple->groom_name }}</strong>.</span>
        </div>
        <form method="POST" action="{{ route('admin.impersonate.leave') }}">
            @csrf
            <button type="submit" class="bg-stone-900 text-white px-3 py-1 rounded-md text-[11px] font-semibold hover:bg-stone-800 transition-colors shadow-xs">
                Kembali ke Admin Panel &rarr;
            </button>
        </form>
    </div>
    @endif

    {{-- Top Navbar --}}
    <header class="sticky top-0 z-40 bg-white/95 backdrop-blur border-b border-stone-200/80 px-4 sm:px-6 py-3.5 flex items-center justify-between">
        {{-- Left: Mobile menu toggle + Brand --}}
        <div class="flex items-center gap-3">
            <button @click="mobileMenuOpen = true"
                    type="button"
                    class="md:hidden p-2 -ml-1 text-stone-600 hover:text-stone-900 rounded-lg hover:bg-stone-100 transition-colors"
                    aria-label="Buka Menu">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
            </button>

            <a href="{{ route('couple.dashboard', $couple) }}" class="flex items-center gap-2">
                <img src="{{ asset('assets/brand/logo.png') }}" alt="TemanHidup" class="h-8 sm:h-9 w-auto object-contain">
                <span class="hidden sm:inline-block text-xs font-semibold px-2 py-0.5 rounded-full bg-stone-100 text-stone-600 border border-stone-200">
                    Couple Portal
                </span>
            </a>
        </div>

        {{-- Center/Right: Couple Label & Action Buttons --}}
        <div class="flex items-center gap-2 sm:gap-3">
            <a href="{{ route('couple.upgrade.show', $couple) }}"
               class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-semibold {{ $couple->isGold() ? 'bg-yellow-100 text-yellow-900 border border-yellow-300' : ($couple->isSilver() ? 'bg-slate-100 text-slate-900 border border-slate-300' : ($couple->isBronze() ? 'bg-amber-100 text-amber-900 border border-amber-300' : 'bg-stone-100 text-stone-700 hover:bg-stone-200 border border-stone-200')) }} transition-all shadow-xs">
                <span>{{ $couple->plan_label }}</span>
                @if(!$couple->isGold())
                    <span class="text-[10px] bg-stone-900 text-white px-1.5 py-0.5 rounded-full font-bold">Upgrade ↗</span>
                @endif
            </a>

            <div class="hidden lg:flex items-center text-xs text-stone-500 font-medium bg-stone-50 px-3 py-1.5 rounded-full border border-stone-200">
                <span class="w-2 h-2 rounded-full bg-emerald-500 mr-2 animate-pulse"></span>
                {{ $couple->bride_name }} & {{ $couple->groom_name }}
            </div>

            <a href="{{ route('invite.show', $couple) }}" target="_blank" rel="noopener"
               class="text-xs font-medium text-stone-700 hover:text-stone-900 bg-stone-100 hover:bg-stone-200/80 border border-stone-200 px-3 py-2 rounded-lg transition-colors flex items-center gap-1.5 shadow-xs">
                <span>Lihat Undangan</span>
                <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5 opacity-70" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                </svg>
            </a>

            <form method="POST" action="{{ route('logout') }}" class="hidden sm:block">
                @csrf
                <button type="submit" class="text-xs text-stone-500 hover:text-red-600 px-3 py-2 rounded-lg hover:bg-red-50 transition-colors font-medium">
                    Keluar
                </button>
            </form>
        </div>
    </header>

    <div class="flex flex-1 relative">

        {{-- Desktop Sidebar --}}
        <aside class="hidden md:flex flex-col w-64 bg-white border-r border-stone-200/80 shrink-0 sticky top-[57px] h-[calc(100vh-57px)]">
            <div class="p-4 pb-2">
                <div class="px-3 py-2.5 bg-stone-50 rounded-xl border border-stone-200/60">
                    <p class="text-[10px] text-stone-400 font-semibold uppercase tracking-wider">Pasangan Pengantin</p>
                    <p class="text-sm font-semibold text-stone-800 truncate mt-0.5" style="font-family: 'Cormorant Garamond', serif; font-size: 1.1rem;">
                        {{ $couple->bride_name }} & {{ $couple->groom_name }}
                    </p>
                    <p class="text-[11px] text-stone-500 mt-0.5 truncate">
                        temanhidup.my.id/{{ $couple->slug }}
                    </p>
                </div>
            </div>

            @php
                $navSections = [
                    [
                        'title' => null,
                        'items' => [
                            ['route' => 'couple.dashboard', 'label' => 'Ringkasan', 'icon' => 'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6'],
                        ],
                    ],
                    [
                        'title' => '1. Desain & Konten',
                        'items' => [
                            ['route' => 'couple.builder.index', 'label' => '🎨 Visual Builder', 'icon' => 'M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z'],
                            ['route' => 'couple.theme.edit', 'label' => 'Tema & Desain', 'icon' => 'M4 5a1 1 0 011-1h14a1 1 0 011 1v2a1 1 0 01-1 1H5a1 1 0 01-1-1V5zM4 13a1 1 0 011-1h6a1 1 0 011 1v6a1 1 0 01-1 1H5a1 1 0 01-1-1v-6zM16 13a1 1 0 011-1h2a1 1 0 011 1v6a1 1 0 01-1 1h-2a1 1 0 01-1-1v-6z'],
                            ['route' => 'couple.invitation-settings.edit', 'label' => 'Konten & Fitur', 'icon' => 'M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z'],
                            ['route' => 'couple.events.index', 'label' => 'Jadwal Acara & Lokasi', 'icon' => 'M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z'],
                            ['route' => 'couple.gallery.index', 'label' => 'Galeri Foto', 'icon' => 'M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z'],
                            ['route' => 'couple.videos.index', 'label' => 'Video Pernikahan', 'icon' => 'M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z M21 12a9 9 0 11-18 0 9 9 0 0118 0z'],
                            ['route' => 'couple.love-story.index', 'label' => 'Kisah Cinta', 'icon' => 'M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z'],
                            ['route' => 'couple.gift-accounts.index', 'label' => 'Rekening & Hadiah', 'icon' => 'M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z'],
                        ],
                    ],
                    [
                        'title' => '2. Tamu & Sebar Undangan',
                        'items' => [
                            ['route' => 'couple.guests.index', 'label' => 'Daftar Tamu & RSVP', 'icon' => 'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z'],
                            ['route' => 'couple.whatsapp.edit', 'label' => 'Broadcast WhatsApp', 'icon' => 'M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z'],
                            ['route' => 'couple.guestbook.index', 'label' => 'Doa & Ucapan Restu', 'icon' => 'M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z'],
                        ],
                    ],
                    [
                        'title' => '3. Hari-H & Resepsi',
                        'items' => [
                            ['route' => 'couple.reception.index', 'label' => 'Buku Tamu Digital & QR', 'icon' => 'M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z'],
                            ['route' => 'couple.seating.index', 'label' => 'Penataan Meja', 'icon' => 'M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4'],
                            ['route' => 'couple.photobooth.index', 'label' => 'Virtual Photobooth', 'icon' => 'M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z M15 13a3 3 0 11-6 0 3 3 0 016 0z'],
                            ['route' => 'couple.wishlist.index', 'label' => 'Kado Impian (Wishlist)', 'icon' => 'M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4'],
                        ],
                    ],
                    [
                        'title' => '4. Perencanaan & Akun',
                        'items' => [
                            ['route' => 'couple.budget.index', 'label' => 'Anggaran Biaya', 'icon' => 'M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z'],
                            ['route' => 'couple.upgrade.show', 'label' => 'Paket & Upgrade', 'icon' => 'M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z'],
                        ],
                    ],
                ];
            @endphp

            <nav class="flex-1 overflow-y-auto px-4 py-2 space-y-4">
                @foreach($navSections as $section)
                <div class="space-y-1">
                    @if($section['title'])
                    <p class="px-3 pt-2 pb-1 text-[10px] font-bold uppercase tracking-wider text-stone-400">
                        {{ $section['title'] }}
                    </p>
                    @endif
                    @foreach($section['items'] as $item)
                    @php $isActive = request()->routeIs($item['route'].'*'); @endphp
                    <a href="{{ route($item['route'], $couple) }}"
                       class="flex items-center gap-2.5 px-3 py-2 rounded-xl text-xs font-medium transition-all {{ $isActive ? 'bg-stone-900 text-white shadow-xs font-semibold' : 'text-stone-600 hover:text-stone-900 hover:bg-stone-100' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 shrink-0 {{ $isActive ? 'text-white' : 'text-stone-400' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="{{ $item['icon'] }}"/>
                        </svg>
                        <span class="truncate">{{ $item['label'] }}</span>
                    </a>
                    @endforeach
                </div>
                @endforeach
            </nav>

            <div class="p-4 pt-2 border-t border-stone-100 mt-auto space-y-2">
                <div class="flex items-center justify-between text-[10px] text-stone-400 px-1">
                    <a href="{{ route('pages.terms') }}" target="_blank" class="hover:text-stone-700 underline">S&amp;K</a>
                    <span>·</span>
                    <a href="{{ route('pages.privacy') }}" target="_blank" class="hover:text-stone-700 underline">Privasi</a>
                    <span>·</span>
                    <a href="{{ route('pages.refund') }}" target="_blank" class="hover:text-stone-700 underline">Refund</a>
                    <span>·</span>
                    <a href="{{ route('pages.contact') }}" target="_blank" class="hover:text-stone-700 underline">Bantuan</a>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full flex items-center gap-2.5 px-3 py-2 rounded-xl text-xs text-stone-500 hover:text-red-600 hover:bg-red-50 transition-colors font-medium">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                        </svg>
                        <span>Keluar Akun</span>
                    </button>
                </form>
            </div>
        </aside>

        {{-- Mobile Drawer Slide-over --}}
        <div id="couple-mobile-drawer"
             x-show="mobileMenuOpen"
             x-cloak
             x-transition:enter="transition-opacity ease-linear duration-200"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition-opacity ease-linear duration-200"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             class="fixed inset-0 z-50 bg-stone-950/70 backdrop-blur-sm md:hidden"
             @click="mobileMenuOpen = false"
             onclick="typeof toggleCoupleSidebar === 'function' && toggleCoupleSidebar(false)">
            
            <div @click.stop
                 x-show="mobileMenuOpen"
                 x-transition:enter="transition ease-out duration-300 transform"
                 x-transition:enter-start="-translate-x-full"
                 x-transition:enter-end="translate-x-0"
                 x-transition:leave="transition ease-in duration-200 transform"
                 x-transition:leave-start="translate-x-0"
                 x-transition:leave-end="-translate-x-full"
                 class="fixed inset-y-0 left-0 w-4/5 max-w-xs bg-white shadow-2xl p-5 flex flex-col justify-between overflow-hidden">
                
                <div class="flex flex-col h-full overflow-hidden">
                    <div class="flex items-center justify-between pb-3 mb-3 border-b border-stone-100 shrink-0">
                        <img src="{{ asset('assets/brand/logo.png') }}" alt="TemanHidup" class="h-8 w-auto object-contain">
                        <button type="button"
                                @click="mobileMenuOpen = false"
                                onclick="typeof toggleCoupleSidebar === 'function' && toggleCoupleSidebar(false)"
                                class="p-2 text-stone-400 hover:text-stone-700 rounded-lg cursor-pointer"
                                aria-label="Tutup Menu">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                        </button>
                    </div>

                    <div class="mb-3 p-3 bg-stone-50 rounded-xl border border-stone-200 shrink-0">
                        <p class="text-[10px] text-stone-400 font-semibold uppercase tracking-wider">Mempelai</p>
                        <p class="text-sm font-semibold text-stone-800 mt-0.5">
                            {{ $couple->bride_name }} & {{ $couple->groom_name }}
                        </p>
                    </div>

                    <nav class="flex-1 overflow-y-auto space-y-3 pr-1">
                        @foreach($navSections as $section)
                        <div class="space-y-1">
                            @if($section['title'])
                            <p class="px-2 pt-2 pb-0.5 text-[10px] font-bold uppercase tracking-wider text-stone-400">
                                {{ $section['title'] }}
                            </p>
                            @endif
                            @foreach($section['items'] as $item)
                            @php $isActive = request()->routeIs($item['route'].'*'); @endphp
                            <a href="{{ route($item['route'], $couple) }}"
                               @click="mobileMenuOpen = false"
                               class="flex items-center gap-3 px-3 py-2 rounded-xl text-xs font-medium transition-colors {{ $isActive ? 'bg-stone-900 text-white font-semibold' : 'text-stone-600 hover:bg-stone-100' }}">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 shrink-0 {{ $isActive ? 'text-white' : 'text-stone-400' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="{{ $item['icon'] }}"/>
                                </svg>
                                <span class="truncate">{{ $item['label'] }}</span>
                            </a>
                            @endforeach
                        </div>
                        @endforeach
                    </nav>
                </div>

                <div class="pt-3 border-t border-stone-100 space-y-2 shrink-0">
                    <a href="{{ route('invite.show', $couple) }}" target="_blank"
                       class="w-full flex items-center justify-center gap-2 py-2.5 bg-stone-100 text-stone-700 text-xs font-semibold rounded-xl hover:bg-stone-200 transition-colors">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                        </svg>
                        Buka Undangan Tamu
                    </a>
                    <div class="flex items-center justify-center gap-3 text-[10px] text-stone-400 py-1">
                        <a href="{{ route('pages.terms') }}" target="_blank" class="hover:text-stone-700 underline">S&amp;K</a>
                        <span>·</span>
                        <a href="{{ route('pages.privacy') }}" target="_blank" class="hover:text-stone-700 underline">Privasi</a>
                        <span>·</span>
                        <a href="{{ route('pages.refund') }}" target="_blank" class="hover:text-stone-700 underline">Refund</a>
                        <span>·</span>
                        <a href="{{ route('pages.contact') }}" target="_blank" class="hover:text-stone-700 underline">Bantuan</a>
                    </div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="w-full py-2 text-center text-xs text-red-600 font-medium rounded-xl hover:bg-red-50 transition-colors">
                            Keluar dari Akun
                        </button>
                    </form>
                </div>

            </div>
        </div>

        {{-- Main content area --}}
        <main class="flex-1 w-full max-w-6xl mx-auto px-4 sm:px-6 md:px-8 py-6 md:py-8 pb-28 md:pb-12">
            {{-- In-page Flash Alerts --}}
            @if(session('success'))
            <div class="mb-6 p-4 bg-emerald-50 border border-emerald-200/80 rounded-2xl text-xs sm:text-sm text-emerald-800 flex items-start gap-3 shadow-xs animate-fadeIn">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-emerald-600 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <div class="flex-1 font-medium">{{ session('success') }}</div>
            </div>
            @endif

            @if(session('error'))
            <div class="mb-6 p-4 bg-rose-50 border border-rose-200/80 rounded-2xl text-xs sm:text-sm text-rose-800 flex items-start gap-3 shadow-xs animate-fadeIn">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-rose-600 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                </svg>
                <div class="flex-1">
                    <p class="font-semibold">{{ session('error') }}</p>
                    @if(str_contains(session('error'), 'upgrade') || str_contains(session('error'), 'Kuota') || str_contains(session('error'), 'terkunci'))
                    <a href="{{ route('couple.upgrade.show', $couple) }}"
                       class="inline-flex items-center gap-1 mt-2 text-xs font-bold text-rose-700 hover:text-rose-900 underline">
                        <span>Tingkatkan Paket Anda Sekarang</span> &rarr;
                    </a>
                    @endif
                </div>
            </div>
            @endif

            @if(session('warning'))
            <div class="mb-6 p-4 bg-amber-50 border border-amber-200/80 rounded-2xl text-xs sm:text-sm text-amber-800 flex items-start gap-3 shadow-xs animate-fadeIn">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-amber-600 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <div class="flex-1 font-medium">{{ session('warning') }}</div>
            </div>
            @endif

            @if($errors->any())
            <div class="mb-6 p-4 bg-rose-50 border border-rose-200/80 rounded-2xl text-xs sm:text-sm text-rose-800 shadow-xs animate-fadeIn">
                <div class="flex items-center gap-2 font-bold mb-1">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-rose-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <span>Mohon periksa kembali isian formulir:</span>
                </div>
                <ul class="list-disc list-inside space-y-0.5 ml-6 text-xs text-rose-700">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            @endif

            @yield('dashboard-content')
        </main>
    </div>

    {{-- Global Floating Toast System --}}
    @include('components.toast')

    {{-- Interactive Tier Upsell Modal --}}
    @include('couple.components.upsell-modal', ['couple' => $couple])

    {{-- Mobile Bottom Navigation Bar (App-like feel) --}}
    <nav class="md:hidden fixed bottom-0 left-0 right-0 z-40 bg-white/95 backdrop-blur-md border-t border-stone-200/90 px-2 py-2 flex items-center justify-around shadow-lg">
        <a href="{{ route('couple.dashboard', $couple) }}"
           class="flex flex-col items-center gap-1 py-1 px-2.5 rounded-lg text-[10px] font-medium transition-colors {{ request()->routeIs('couple.dashboard') ? 'text-stone-900 font-bold' : 'text-stone-400 hover:text-stone-700' }}">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 {{ request()->routeIs('couple.dashboard') ? 'text-stone-900 stroke-[2.2]' : 'text-stone-400' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
            </svg>
            <span>Ringkasan</span>
        </a>

        <a href="{{ route('couple.guests.index', $couple) }}"
           class="flex flex-col items-center gap-1 py-1 px-2.5 rounded-lg text-[10px] font-medium transition-colors {{ request()->routeIs('couple.guests.*') ? 'text-stone-900 font-bold' : 'text-stone-400 hover:text-stone-700' }}">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 {{ request()->routeIs('couple.guests.*') ? 'text-stone-900 stroke-[2.2]' : 'text-stone-400' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
            </svg>
            <span>Tamu</span>
        </a>

        <a href="{{ route('couple.events.index', $couple) }}"
           class="flex flex-col items-center gap-1 py-1 px-2.5 rounded-lg text-[10px] font-medium transition-colors {{ request()->routeIs('couple.events.*') ? 'text-stone-900 font-bold' : 'text-stone-400 hover:text-stone-700' }}">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 {{ request()->routeIs('couple.events.*') ? 'text-stone-900 stroke-[2.2]' : 'text-stone-400' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
            </svg>
            <span>Acara</span>
        </a>

        <a href="{{ route('couple.gallery.index', $couple) }}"
           class="flex flex-col items-center gap-1 py-1 px-2.5 rounded-lg text-[10px] font-medium transition-colors {{ request()->routeIs('couple.gallery.*') ? 'text-stone-900 font-bold' : 'text-stone-400 hover:text-stone-700' }}">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 {{ request()->routeIs('couple.gallery.*') ? 'text-stone-900 stroke-[2.2]' : 'text-stone-400' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
            </svg>
            <span>Galeri</span>
        </a>

        <button @click="mobileMenuOpen = true"
                onclick="typeof toggleCoupleSidebar === 'function' && toggleCoupleSidebar(true)"
                type="button"
                class="flex flex-col items-center gap-1 py-1 px-2.5 rounded-lg text-[10px] font-medium text-stone-400 hover:text-stone-700 cursor-pointer">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M4 6h16M4 12h16M4 18h16"/>
            </svg>
            <span>Menu</span>
        </button>
    </nav>
</div>

@livewireScriptConfig
@stack('scripts')
</body>
</html>
