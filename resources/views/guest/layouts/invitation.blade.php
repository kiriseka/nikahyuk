<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $couple->bride_name }} & {{ $couple->groom_name }} — TemanHidup</title>
    <link rel="icon" type="image/png" href="{{ asset('assets/brand/favicon.png') }}">
    <meta name="description" content="Undangan Pernikahan {{ $couple->bride_name }} & {{ $couple->groom_name }} - {{ $couple->wedding_date?->translatedFormat('d F Y') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
    <style>
        [x-cloak] { display: none !important; }
    </style>
    {{-- Google Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,600;1,300;1,400&family=Lato:wght@300;400&display=swap" rel="stylesheet">
    {{-- Leaflet.js --}}
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" defer></script>

    {{-- Theme CSS Variables --}}
    @if($couple->theme)
    <style>
        :root {
            --c-primary: {{ $couple->theme->primary_color }};
            --c-secondary: {{ $couple->theme->secondary_color }};
            --c-accent: {{ $couple->theme->accent_color }};
            --font-invitation: '{{ $couple->theme->font_family }}', serif;
        }
    </style>
    @else
    <style>
        :root {
            --c-primary: #c9a87c;
            --c-secondary: #f5f0ea;
            --c-accent: #8b6f47;
            --font-invitation: 'Cormorant Garamond', serif;
        }
    </style>
    @endif
    <style>
        body { font-family: var(--font-invitation); }
        .font-invitation { font-family: var(--font-invitation); }
        .text-primary { color: var(--c-primary); }
        .bg-primary { background-color: var(--c-primary); }
        .border-primary { border-color: var(--c-primary); }
        .bg-secondary { background-color: var(--c-secondary); }
        .text-accent { color: var(--c-accent); }
        .bg-accent { background-color: var(--c-accent); }
        .divider-primary { border-color: var(--c-primary); }
    </style>
    @stack('head')
</head>
<body class="antialiased @if(!empty($isBuilder)) pt-16 sm:pt-20 @endif">
    @if(!empty($isBuilder))
        @include('couple.builder._live_toolbar', [
            'couple' => $couple,
            'availableSections' => $availableSections ?? \App\Models\Couple::defaultSections(),
            'currentSections' => $currentSections ?? $couple->sections_config ?? \App\Models\Couple::defaultSections(),
            'musicTracks' => $musicTracks ?? collect(),
            'templates' => $templates ?? collect(),
        ])
    @endif
    @yield('content')
    @include('guest.components.qr-pass', ['couple' => $couple, 'guest' => $guest ?? null, 'guestName' => $guestName ?? null])
    @include('guest.components.watermark', ['couple' => $couple])
    @livewireScriptConfig
    @stack('scripts')
</body>
</html>
