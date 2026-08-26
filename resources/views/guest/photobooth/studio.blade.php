<!DOCTYPE html>
<html lang="id" class="h-full overflow-hidden">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Virtual Photo Booth - {{ $couple->bride_nickname ?? $couple->bride_name }} &amp; {{ $couple->groom_nickname ?? $couple->groom_name }}</title>

    @vite(['resources/css/app.css'])
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=cormorant-garamond:400,600,700|instrument-sans:400,500,600,700|sacramento:400|playfair-display:400,600,700" rel="stylesheet" />

    <style>
        html, body {
            height: 100dvh;
            max-height: 100dvh;
            overflow: hidden;
            margin: 0;
            padding: 0;
            background-color: #0c0a09;
            color: #f5f5f4;
            font-family: 'Instrument Sans', sans-serif;
            touch-action: manipulation;
            -webkit-user-select: none;
            user-select: none;
        }
        .mirror-video {
            transform: scaleX(-1);
        }
        @keyframes flash-anim {
            0% { opacity: 0; }
            40% { opacity: 0.95; background: white; }
            100% { opacity: 0; }
        }
        .flash-effect {
            animation: flash-anim 0.35s ease-out;
        }
        .no-scrollbar::-webkit-scrollbar {
            display: none;
        }
        .no-scrollbar {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }

        /* Strict Viewfinder & Result Aspect Ratio Fit Containers */
        #viewfinder-wrapper {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 100%;
            height: 100%;
            min-height: 0;
            min-width: 0;
            overflow: hidden;
            position: relative;
        }
        #viewfinder-box {
            position: relative;
            height: 100% !important;
            width: auto !important;
            max-height: 100% !important;
            max-width: 100% !important;
            margin: auto;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            border-radius: 1.5rem;
            transition: aspect-ratio 0.25s ease-in-out;
        }
        #result-box {
            position: relative;
            height: 100% !important;
            width: auto !important;
            max-height: 100% !important;
            max-width: 100% !important;
            margin: auto;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            border-radius: 1.25rem;
            transition: aspect-ratio 0.25s ease-in-out;
        }

        /* Live Video & Preview Filter Presets */
        .filter-normal { filter: none; }
        .filter-warm { filter: sepia(0.22) contrast(1.08) saturate(1.22) brightness(1.02); }
        .filter-vintage { filter: contrast(1.15) brightness(1.04) saturate(0.82) sepia(0.2); }
        .filter-bw { filter: grayscale(1) contrast(1.25) brightness(1.05); }
        .filter-glam { filter: brightness(1.08) contrast(0.96) saturate(1.15); }
        .filter-cool { filter: contrast(1.15) brightness(0.96) hue-rotate(15deg) saturate(0.92); }
    </style>
</head>
<body class="h-[100dvh] w-screen overflow-hidden flex flex-col justify-between bg-stone-950 select-none">

    {{-- Flash Overlay --}}
    <div id="flash-overlay" class="fixed inset-0 pointer-events-none z-50 opacity-0 transition-opacity"></div>

    {{-- TOP BAR (Clean, Balanced, Professional Navigation) --}}
    <header class="relative z-30 flex items-center justify-between px-3 sm:px-4 py-2 bg-gradient-to-b from-stone-950 via-stone-950/80 to-transparent shrink-0">
        <a href="{{ route('invite.show', $couple) }}" class="w-8 h-8 rounded-full bg-white/10 backdrop-blur-md flex items-center justify-center text-stone-300 hover:text-white hover:bg-white/20 transition-all text-xs font-bold shadow-xs shrink-0 active:scale-95" title="Kembali ke Undangan">
            ✕
        </a>

        <div class="text-center flex-1 min-w-0 px-2">
            <div class="inline-flex items-center gap-1 text-[9px] uppercase tracking-[0.25em] text-amber-400 font-mono font-bold">
                <span class="inline-block w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
                <span>PHOTOBOOTH</span>
            </div>
            <p class="text-xs sm:text-sm font-serif text-stone-100 font-semibold truncate tracking-wide" style="font-family: 'Cormorant Garamond', serif;">
                {{ $couple->bride_nickname ?? $couple->bride_name }} &amp; {{ $couple->groom_nickname ?? $couple->groom_name }}
            </p>
        </div>

        <div class="flex items-center gap-1.5 shrink-0">
            {{-- Interactive Aspect Ratio Button --}}
            <button id="ratio-toggle-btn" type="button" class="h-7 px-2.5 rounded-full bg-amber-400 text-stone-950 font-bold font-mono text-[10px] flex items-center justify-center transition-all cursor-pointer shadow-xs hover:bg-amber-300 active:scale-95" title="Ganti Rasio Foto (1:1 / 4:5 / 9:16)">
                <span id="ratio-label">1:1</span>
            </button>

            {{-- Timer Toggle --}}
            <button id="timer-toggle-btn" type="button" class="w-7 h-7 rounded-full bg-white/10 backdrop-blur-md flex items-center justify-center text-[10px] text-white hover:bg-white/20 transition-all active:scale-95" title="Timer Shutter">
                <span id="timer-label">3s</span>
            </button>

            {{-- Mirror Toggle --}}
            <button id="mirror-toggle-btn" type="button" class="w-7 h-7 rounded-full bg-white/10 text-white font-bold backdrop-blur-md flex items-center justify-center text-xs hover:bg-white/20 transition-all active:scale-95" title="Cermin Selfie">
                🪞
            </button>

            {{-- Flip Camera --}}
            <button id="flip-camera-btn" type="button" class="w-7 h-7 rounded-full bg-white/10 backdrop-blur-md flex items-center justify-center text-xs text-white hover:bg-white/20 transition-all active:scale-95" title="Putar Kamera">
                🔄
            </button>
        </div>
    </header>

    {{-- VIEWFINDER CONTAINER (Adaptive Dynamic Aspect Ratio - Guaranteed Containment) --}}
    <main class="flex-1 relative flex items-center justify-center p-2 sm:p-3 overflow-hidden min-h-0 min-w-0 w-full">
        
        <div id="viewfinder-wrapper" class="w-full h-full flex items-center justify-center relative min-h-0 min-w-0 overflow-hidden">
            <div id="viewfinder-box"
                 class="relative rounded-3xl overflow-hidden shadow-2xl border border-stone-800/80 flex items-center justify-center"
                 style="aspect-ratio: 1 / 1;">
                
                {{-- Live Video Stream --}}
                <video id="camera-stream" autoplay playsinline muted class="absolute inset-0 w-full h-full object-cover mirror-video filter-normal transition-all duration-200"></video>

                {{-- Gallery Upload Image Preview (if uploaded) --}}
                <img id="gallery-preview-img" src="" alt="Gallery Preview" class="absolute inset-0 w-full h-full object-cover filter-normal hidden transition-all duration-200">

                {{-- Twibbon Frame Overlay Container --}}
                <div id="frame-overlay-container" class="absolute inset-0 pointer-events-none z-10 flex items-center justify-center">
                    
                    {{-- 1. Custom Uploaded PNG Frame --}}
                    <img id="active-frame-img" src="" alt="Twibbon Frame" class="w-full h-full object-contain pointer-events-none hidden">

                    {{-- 2. Preset: Gold Luxury & Calligraphy --}}
                    <div id="preset-gold-luxury" class="absolute inset-0 border-[6px] sm:border-[8px] border-amber-400/90 rounded-3xl p-3 sm:p-4 flex flex-col justify-between pointer-events-none">
                        <div class="flex justify-between items-center text-amber-300 text-[10px] sm:text-xs font-serif italic drop-shadow-md">
                            <span class="bg-black/50 backdrop-blur-md px-2.5 py-0.5 rounded-full border border-amber-400/30">✨ The Wedding</span>
                            <span class="bg-black/50 backdrop-blur-md px-2 py-0.5 rounded-full border border-amber-400/30">💍</span>
                        </div>

                        {{-- Subtle, elegant frosted lower nameplate --}}
                        <div class="bg-stone-950/75 backdrop-blur-md py-1.5 px-4 rounded-2xl border border-amber-400/60 shadow-xl text-center max-w-[90%] mx-auto">
                            <p class="text-[8px] uppercase tracking-[0.25em] text-amber-300 font-mono font-bold">The Wedding Of</p>
                            <h2 class="text-xs sm:text-sm font-serif text-white font-bold tracking-wide" style="font-family: 'Cormorant Garamond', serif;">
                                {{ $couple->bride_nickname ?? $couple->bride_name }} &amp; {{ $couple->groom_nickname ?? $couple->groom_name }}
                            </h2>
                            @if($couple->wedding_date)
                                <p class="text-[8px] sm:text-[9px] text-amber-200/90 font-mono mt-0.5">{{ $couple->wedding_date->translatedFormat('d F Y') }}</p>
                            @endif
                        </div>
                    </div>

                    {{-- 3. Preset: Modern Minimalist Editorial --}}
                    <div id="preset-modern-minimal" class="absolute inset-0 p-3 sm:p-4 flex flex-col justify-between pointer-events-none hidden">
                        <div class="flex justify-between items-center text-white/90 text-[9px] font-mono uppercase tracking-[0.2em] bg-stone-950/60 backdrop-blur-md px-2.5 py-1 rounded-full border border-white/20 self-center">
                            <span>#{{ Str::slug(($couple->bride_nickname ?? 'Bride').($couple->groom_nickname ?? 'Groom')) }}</span>
                        </div>

                        <div class="bg-stone-950/75 backdrop-blur-md py-1.5 px-3 rounded-xl border border-white/30 text-center max-w-[90%] mx-auto">
                            <h2 class="text-[11px] sm:text-xs font-sans font-bold text-white uppercase tracking-[0.15em]">
                                {{ $couple->bride_nickname ?? $couple->bride_name }} <span class="text-amber-400">&amp;</span> {{ $couple->groom_nickname ?? $couple->groom_name }}
                            </h2>
                            <p class="text-[8px] text-stone-300 font-mono mt-0.5">VIRTUAL PHOTO BOOTH • {{ $couple->wedding_date?->translatedFormat('d.m.Y') ?? date('d.m.Y') }}</p>
                        </div>
                    </div>

                    {{-- 4. Preset: Retro Polaroid Strip --}}
                    <div id="preset-retro-polaroid" class="absolute inset-0 border-t-[8px] border-x-[8px] border-b-0 border-white rounded-3xl pointer-events-none flex flex-col justify-end hidden overflow-hidden shadow-2xl">
                        <div class="bg-white w-full py-2 px-3 text-center flex flex-col items-center justify-center pointer-events-none shrink-0">
                            <p class="text-xs sm:text-sm font-normal text-stone-900 leading-tight" style="font-family: 'Sacramento', cursive;">
                                Forever with {{ $couple->bride_nickname ?? $couple->bride_name }} &amp; {{ $couple->groom_nickname ?? $couple->groom_name }}
                            </p>
                            <p class="text-[8px] text-stone-500 font-mono mt-0.5">{{ $couple->wedding_date?->translatedFormat('d.m.Y') ?? date('d.m.Y') }}</p>
                        </div>
                    </div>

                </div>

                {{-- Countdown Big Numbers Overlay --}}
                <div id="countdown-overlay" class="absolute inset-0 z-30 flex items-center justify-center bg-black/40 backdrop-blur-xs text-8xl font-extrabold text-amber-300 hidden animate-pulse">
                    <span id="countdown-number">3</span>
                </div>

                {{-- Camera Permission / Fallback Notice --}}
                <div id="camera-error-notice" class="absolute inset-0 z-30 flex flex-col items-center justify-center p-6 text-center bg-stone-950 text-stone-300 hidden space-y-3">
                    <span class="text-4xl">📷</span>
                    <p class="text-xs text-stone-300 max-w-xs">Kamera tidak dapat diakses atau memerlukan izin akses kamera browser.</p>
                    <label class="px-4 py-2.5 bg-amber-500 hover:bg-amber-600 text-stone-950 font-bold rounded-xl text-xs uppercase tracking-wider cursor-pointer shadow-md">
                        <span>Pilih Foto dari Galeri</span>
                        <input type="file" id="fallback-file-input" accept="image/*" class="hidden">
                    </label>
                </div>

            </div>
        </div>

    </main>

    {{-- BOTTOM CONTROLS & SELECTORS (Clean, Compact, Never Overflows) --}}
    <footer class="relative z-30 pb-3 sm:pb-4 pt-1.5 px-3 bg-gradient-to-t from-black via-black/95 to-transparent space-y-2 shrink-0">
        
        {{-- Row 1: Filter Carousel --}}
        <div class="flex items-center gap-1.5 overflow-x-auto py-0.5 px-1 no-scrollbar justify-start sm:justify-center">
            <span class="text-[10px] font-bold text-stone-400 uppercase tracking-wider shrink-0 px-1">Filter:</span>
            
            <button type="button" class="filter-pill px-2.5 py-1 rounded-full text-[10px] font-medium bg-amber-400 text-stone-950 font-bold shrink-0 transition-all cursor-pointer shadow-xs" data-filter="normal">
                ✨ Natural
            </button>
            <button type="button" class="filter-pill px-2.5 py-1 rounded-full text-[10px] font-medium bg-stone-800 text-stone-300 hover:bg-stone-700 shrink-0 transition-all cursor-pointer" data-filter="warm">
                🌅 Warm Glow
            </button>
            <button type="button" class="filter-pill px-2.5 py-1 rounded-full text-[10px] font-medium bg-stone-800 text-stone-300 hover:bg-stone-700 shrink-0 transition-all cursor-pointer" data-filter="vintage">
                🎞️ Vintage
            </button>
            <button type="button" class="filter-pill px-2.5 py-1 rounded-full text-[10px] font-medium bg-stone-800 text-stone-300 hover:bg-stone-700 shrink-0 transition-all cursor-pointer" data-filter="bw">
                🖤 B&amp;W Noir
            </button>
            <button type="button" class="filter-pill px-2.5 py-1 rounded-full text-[10px] font-medium bg-stone-800 text-stone-300 hover:bg-stone-700 shrink-0 transition-all cursor-pointer" data-filter="glam">
                🌸 Soft Glam
            </button>
            <button type="button" class="filter-pill px-2.5 py-1 rounded-full text-[10px] font-medium bg-stone-800 text-stone-300 hover:bg-stone-700 shrink-0 transition-all cursor-pointer" data-filter="cool">
                🧊 Moody Cool
            </button>
        </div>

        {{-- Row 2: Frame Thumbnails Selector --}}
        <div class="flex items-center gap-2 overflow-x-auto py-0.5 px-1 no-scrollbar justify-start sm:justify-center">
            
            {{-- Preset 1: Gold Luxury --}}
            <button type="button"
                    class="frame-thumb-btn w-11 h-11 sm:w-12 sm:h-12 rounded-xl bg-stone-900 border-2 border-amber-400 p-1 flex flex-col items-center justify-center text-[7px] font-bold text-amber-300 shrink-0 transition-all scale-105 shadow-md relative"
                    data-frame-type="preset-gold-luxury"
                    data-frame-src=""
                    data-aspect-ratio="1:1"
                    title="Gold Luxury (1:1)">
                <span class="text-xs">✨</span>
                <span>Gold 1:1</span>
            </button>

            {{-- Preset 2: Modern Minimal --}}
            <button type="button"
                    class="frame-thumb-btn w-11 h-11 sm:w-12 sm:h-12 rounded-xl bg-stone-900 border-2 border-stone-700 p-1 flex flex-col items-center justify-center text-[7px] font-bold text-stone-300 shrink-0 transition-all hover:border-amber-400 relative"
                    data-frame-type="preset-modern-minimal"
                    data-frame-src=""
                    data-aspect-ratio="4:5"
                    title="Modern Minimal (4:5)">
                <span class="text-xs">🌿</span>
                <span>Minimal 4:5</span>
            </button>

            {{-- Preset 3: Retro Polaroid --}}
            <button type="button"
                    class="frame-thumb-btn w-11 h-11 sm:w-12 sm:h-12 rounded-xl bg-stone-900 border-2 border-stone-700 p-1 flex flex-col items-center justify-center text-[7px] font-bold text-stone-300 shrink-0 transition-all hover:border-amber-400 relative"
                    data-frame-type="preset-retro-polaroid"
                    data-frame-src=""
                    data-aspect-ratio="4:5"
                    title="Retro Polaroid (4:5)">
                <span class="text-xs">🎞️</span>
                <span>Polaroid</span>
            </button>

            {{-- Custom Uploaded Twibbon Frames --}}
            @foreach($frames as $frame)
                <button type="button"
                        class="frame-thumb-btn w-11 h-11 sm:w-12 sm:h-12 rounded-xl bg-stone-900 border-2 border-stone-700 p-1 flex flex-col items-center justify-center shrink-0 transition-all hover:border-amber-400 relative overflow-hidden group"
                        data-frame-type="custom"
                        data-frame-src="{{ $frame->frame_url }}"
                        data-aspect-ratio="{{ $frame->aspect_ratio ?? '1:1' }}"
                        title="{{ $frame->name }} ({{ $frame->aspect_ratio }})">
                    <img src="{{ $frame->frame_url }}" alt="{{ $frame->name }}" class="w-full h-full object-contain pointer-events-none">
                    <span class="absolute top-0.5 right-0.5 px-1 py-0.2 rounded bg-black/80 text-[7px] font-mono font-bold text-amber-300 pointer-events-none shadow-2xs">
                        {{ $frame->aspect_ratio }}
                    </span>
                </button>
            @endforeach

            {{-- Option: No Frame (Clean) --}}
            <button type="button"
                    class="frame-thumb-btn w-11 h-11 sm:w-12 sm:h-12 rounded-xl bg-stone-900 border-2 border-stone-700 p-1 flex flex-col items-center justify-center text-[7px] font-bold text-stone-400 shrink-0 transition-all hover:border-amber-400"
                    data-frame-type="none"
                    data-frame-src=""
                    data-aspect-ratio="1:1"
                    title="Tanpa Frame">
                <span class="text-xs">🚫</span>
                <span>Polos</span>
            </button>

        </div>

        {{-- Row 3: Shutter Capture & Controls --}}
        <div class="flex items-center justify-between max-w-xs mx-auto pt-0.5">
            
            {{-- Choose from Gallery Button --}}
            <label class="w-10 h-10 rounded-full bg-white/10 backdrop-blur-md flex items-center justify-center text-sm text-white hover:bg-white/20 transition-all cursor-pointer shadow-md active:scale-95" title="Pilih dari Galeri">
                <span>🖼️</span>
                <input type="file" id="gallery-upload-btn" accept="image/*" class="hidden">
            </label>

            {{-- Big Shutter Button --}}
            <button id="shutter-btn" type="button" class="w-16 h-16 rounded-full border-4 border-white/90 p-1 flex items-center justify-center transition-all active:scale-90 shadow-2xl cursor-pointer hover:border-amber-400">
                <div class="w-full h-full rounded-full bg-gradient-to-tr from-amber-500 to-yellow-300 hover:from-amber-400 hover:to-yellow-200 transition-colors shadow-inner flex items-center justify-center">
                    <div class="w-4 h-4 rounded-full border-2 border-stone-950/30"></div>
                </div>
            </button>

            {{-- Reset / Retake to Camera --}}
            <button id="reset-camera-btn" type="button" class="w-10 h-10 rounded-full bg-white/10 backdrop-blur-md flex items-center justify-center text-xs text-white hover:bg-white/20 transition-all cursor-pointer shadow-md active:scale-95" title="Kamera Langsung">
                <span>📷</span>
            </button>

        </div>

    </footer>

    {{-- RESULT PREVIEW & SHARING MODAL (Strict Containment) --}}
    <div id="result-modal" class="fixed inset-0 z-50 bg-stone-950/95 backdrop-blur-md flex flex-col justify-between p-3 sm:p-4 overflow-hidden hidden">
        
        {{-- Modal Header --}}
        <div class="flex items-center justify-between py-1.5 border-b border-stone-800 max-w-sm mx-auto w-full shrink-0">
            <h3 class="text-xs sm:text-sm font-bold text-white flex items-center gap-1.5">
                <span>✨</span> Hasil Foto Virtual Photobooth
            </h3>
            <button id="close-result-modal-btn" type="button" class="text-stone-400 hover:text-white p-1 text-base cursor-pointer">✕</button>
        </div>

        {{-- Captured Image Canvas Result Preview (Responsive Aspect Box) --}}
        <div class="flex-1 min-h-0 min-w-0 flex items-center justify-center p-2 overflow-hidden">
            <div id="result-box" class="rounded-2xl sm:rounded-3xl overflow-hidden shadow-2xl border border-amber-400/60 relative bg-black flex items-center justify-center" style="aspect-ratio: 1 / 1;">
                <img id="result-preview-img" src="" alt="Hasil Foto Photobooth" class="w-full h-full object-contain">
            </div>
        </div>

        {{-- Action Buttons & Submit Form --}}
        <div class="space-y-2 max-w-sm mx-auto w-full shrink-0 overflow-y-auto max-h-[42vh] pr-0.5">
            
            {{-- Quick Actions --}}
            <div class="grid grid-cols-2 gap-2 text-xs">
                <button id="download-photo-btn" type="button"
                        class="py-2.5 px-3 bg-white hover:bg-stone-100 text-stone-950 font-bold rounded-xl flex items-center justify-center gap-1.5 shadow-md cursor-pointer transition-colors">
                    <span>📥</span>
                    <span>Simpan Foto</span>
                </button>

                <button id="share-instagram-btn" type="button"
                        class="py-2.5 px-3 bg-gradient-to-r from-pink-500 via-rose-500 to-amber-500 hover:from-pink-600 hover:to-amber-600 text-white font-bold rounded-xl flex items-center justify-center gap-1.5 shadow-md cursor-pointer transition-all">
                    <span>📲</span>
                    <span>Share IG / WA</span>
                </button>
            </div>

            {{-- Send to Couple Form --}}
            <form id="send-to-couple-form" class="bg-stone-900/95 border border-stone-800 rounded-2xl p-2.5 sm:p-3 space-y-2 text-xs text-left shadow-lg">
                <div>
                    <label class="block font-semibold text-stone-300 mb-0.5 text-[10px] sm:text-[11px]">
                        💌 Kirim ke Dasbor Galeri Pengantin:
                    </label>
                    <input type="text"
                           id="guest-name-input"
                           required
                           value="{{ $guestName }}"
                           placeholder="Nama Anda / Pasangan..."
                           class="w-full text-xs bg-stone-950 border border-stone-700 text-white rounded-xl px-3 py-1.5 sm:py-2 focus:border-amber-400 focus:outline-none">
                </div>

                <div>
                    <input type="text"
                           id="guest-caption-input"
                           placeholder="Tulis ucapan singkat (opsional)..."
                           class="w-full text-xs bg-stone-950 border border-stone-700 text-white rounded-xl px-3 py-1.5 sm:py-2 focus:border-amber-400 focus:outline-none">
                </div>

                <button id="submit-to-couple-btn" type="submit"
                        class="w-full py-2 bg-amber-500 hover:bg-amber-400 text-stone-950 font-bold uppercase tracking-wider rounded-xl transition-colors cursor-pointer shadow-sm text-xs">
                    Kirim Kenangan ke Mempelai
                </button>
            </form>

            <button id="retake-btn" type="button" class="w-full py-1 text-stone-400 hover:text-white text-xs font-semibold cursor-pointer">
                🔄 Ambil Foto Ulang
            </button>
        </div>

    </div>

    {{-- HIDDEN CANVAS FOR HIGH-RES COMPOSITE RENDERING --}}
    <canvas id="composite-canvas" class="hidden"></canvas>

    {{-- JAVASCRIPT LOGIC --}}
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            // DOM Elements
            const video = document.getElementById('camera-stream');
            const galleryPreviewImg = document.getElementById('gallery-preview-img');
            const shutterBtn = document.getElementById('shutter-btn');
            const flipCameraBtn = document.getElementById('flip-camera-btn');
            const mirrorToggleBtn = document.getElementById('mirror-toggle-btn');
            const timerToggleBtn = document.getElementById('timer-toggle-btn');
            const timerLabel = document.getElementById('timer-label');
            const ratioLabel = document.getElementById('ratio-label');
            const flashOverlay = document.getElementById('flash-overlay');
            const countdownOverlay = document.getElementById('countdown-overlay');
            const countdownNumber = document.getElementById('countdown-number');
            const cameraErrorNotice = document.getElementById('camera-error-notice');
            const fallbackFileInput = document.getElementById('fallback-file-input');
            const resetCameraBtn = document.getElementById('reset-camera-btn');
            
            const viewfinderBox = document.getElementById('viewfinder-box');
            const frameThumbBtns = document.querySelectorAll('.frame-thumb-btn');
            const filterPills = document.querySelectorAll('.filter-pill');
            const activeFrameImg = document.getElementById('active-frame-img');
            
            const presetGoldLuxury = document.getElementById('preset-gold-luxury');
            const presetModernMinimal = document.getElementById('preset-modern-minimal');
            const presetRetroPolaroid = document.getElementById('preset-retro-polaroid');

            const resultModal = document.getElementById('result-modal');
            const resultBox = document.getElementById('result-box');
            const resultPreviewImg = document.getElementById('result-preview-img');
            const closeResultModalBtn = document.getElementById('close-result-modal-btn');
            const retakeBtn = document.getElementById('retake-btn');
            const downloadPhotoBtn = document.getElementById('download-photo-btn');
            const shareInstagramBtn = document.getElementById('share-instagram-btn');
            const galleryUploadBtn = document.getElementById('gallery-upload-btn');

            const sendToCoupleForm = document.getElementById('send-to-couple-form');
            const guestNameInput = document.getElementById('guest-name-input');
            const guestCaptionInput = document.getElementById('guest-caption-input');
            const submitToCoupleBtn = document.getElementById('submit-to-couple-btn');

            // State variables
            let currentFacingMode = 'user'; // 'user' (front) or 'environment' (back)
            let isMirrored = true;
            let stream = null;
            let timerSeconds = 3; // 0, 3, 5
            let activeFilter = 'normal'; // normal, warm, vintage, bw, glam, cool
            let activeFrameType = 'preset-gold-luxury'; // 'preset-gold-luxury', 'preset-modern-minimal', 'preset-retro-polaroid', 'custom', 'none'
            let activeFrameSrc = '';
            let currentAspectRatio = '1:1'; // '1:1', '4:5', '9:16'
            let capturedDataUrl = null;
            let userUploadedImg = null;

            // 1. Web Audio Shutter Sound Synthesizer
            function playShutterSound() {
                try {
                    const AudioContext = window.AudioContext || window.webkitAudioContext;
                    if (!AudioContext) return;
                    const ctx = new AudioContext();
                    const osc = ctx.createOscillator();
                    const gain = ctx.createGain();
                    
                    osc.type = 'triangle';
                    osc.frequency.setValueAtTime(800, ctx.currentTime);
                    osc.frequency.exponentialRampToValueAtTime(120, ctx.currentTime + 0.08);
                    
                    gain.gain.setValueAtTime(0.25, ctx.currentTime);
                    gain.gain.exponentialRampToValueAtTime(0.01, ctx.currentTime + 0.08);
                    
                    osc.connect(gain);
                    gain.connect(ctx.destination);
                    
                    osc.start();
                    osc.stop(ctx.currentTime + 0.09);
                } catch (e) {
                    console.log('AudioContext not allowed or supported', e);
                }
            }

            // 2. Camera Stream Manager
            async function startCamera() {
                if (stream) {
                    stream.getTracks().forEach(track => track.stop());
                }

                try {
                    stream = await navigator.mediaDevices.getUserMedia({
                        video: {
                            facingMode: currentFacingMode,
                            width: { ideal: 1920 },
                            height: { ideal: 1080 }
                        },
                        audio: false
                    });
                    video.srcObject = stream;
                    cameraErrorNotice.classList.add('hidden');
                    video.classList.remove('hidden');
                    galleryPreviewImg.classList.add('hidden');
                    userUploadedImg = null;

                    updateMirrorStyle();
                } catch (err) {
                    console.warn('Camera access error:', err);
                    cameraErrorNotice.classList.remove('hidden');
                }
            }

            function updateMirrorStyle() {
                if (currentFacingMode === 'user' && isMirrored) {
                    video.classList.add('mirror-video');
                } else {
                    video.classList.remove('mirror-video');
                }
            }

            startCamera();

            // 3. Flip Camera & Mirror Controls
            flipCameraBtn.addEventListener('click', () => {
                currentFacingMode = (currentFacingMode === 'user') ? 'environment' : 'user';
                isMirrored = (currentFacingMode === 'user');
                startCamera();
            });

            mirrorToggleBtn.addEventListener('click', () => {
                isMirrored = !isMirrored;
                updateMirrorStyle();
                mirrorToggleBtn.classList.toggle('bg-amber-400', isMirrored);
                mirrorToggleBtn.classList.toggle('text-stone-950', isMirrored);
            });

            // 4. Timer Toggle (0s -> 3s -> 5s)
            timerToggleBtn.addEventListener('click', () => {
                if (timerSeconds === 3) {
                    timerSeconds = 5;
                } else if (timerSeconds === 5) {
                    timerSeconds = 0;
                } else {
                    timerSeconds = 3;
                }
                timerLabel.textContent = timerSeconds === 0 ? 'Off' : timerSeconds + 's';
                timerToggleBtn.classList.toggle('bg-amber-400', timerSeconds > 0);
                timerToggleBtn.classList.toggle('text-stone-950', timerSeconds > 0);
            });

            // 5. Filter Selection Handler
            filterPills.forEach(pill => {
                pill.addEventListener('click', () => {
                    filterPills.forEach(p => {
                        p.classList.remove('bg-amber-400', 'text-stone-950', 'font-bold');
                        p.classList.add('bg-stone-800', 'text-stone-300');
                    });
                    pill.classList.add('bg-amber-400', 'text-stone-950', 'font-bold');
                    pill.classList.remove('bg-stone-800', 'text-stone-300');

                    activeFilter = pill.dataset.filter || 'normal';

                    // Remove all previous filter classes from video and gallery preview
                    ['filter-normal', 'filter-warm', 'filter-vintage', 'filter-bw', 'filter-glam', 'filter-cool'].forEach(cls => {
                        video.classList.remove(cls);
                        galleryPreviewImg.classList.remove(cls);
                    });

                    // Add new filter class
                    video.classList.add('filter-' + activeFilter);
                    galleryPreviewImg.classList.add('filter-' + activeFilter);
                });
            });

            // Helper to get Canvas Filter string matching CSS filters
            function getCanvasFilterString(filterName) {
                switch (filterName) {
                    case 'warm':
                        return 'sepia(0.22) contrast(1.08) saturate(1.22) brightness(1.02)';
                    case 'vintage':
                        return 'contrast(1.15) brightness(1.04) saturate(0.82) sepia(0.2)';
                    case 'bw':
                        return 'grayscale(1) contrast(1.25) brightness(1.05)';
                    case 'glam':
                        return 'brightness(1.08) contrast(0.96) saturate(1.15)';
                    case 'cool':
                        return 'contrast(1.15) brightness(0.96) hue-rotate(15deg) saturate(0.92)';
                    default:
                        return 'none';
                }
            }

            // 6. Viewfinder Aspect Ratio Manager & Switcher
            const ratioToggleBtn = document.getElementById('ratio-toggle-btn');
            function setViewfinderAspectRatio(ratio) {
                currentAspectRatio = ratio;
                if (ratioLabel) ratioLabel.textContent = ratio;

                let cssRatio = '1 / 1';
                if (ratio === '4:5') cssRatio = '4 / 5';
                if (ratio === '9:16') cssRatio = '9 / 16';

                viewfinderBox.style.aspectRatio = cssRatio;
                resultBox.style.aspectRatio = cssRatio;
            }

            ratioToggleBtn?.addEventListener('click', () => {
                let nextRatio = '1:1';
                if (currentAspectRatio === '1:1') nextRatio = '4:5';
                else if (currentAspectRatio === '4:5') nextRatio = '9:16';
                else nextRatio = '1:1';

                setViewfinderAspectRatio(nextRatio);
            });

            // 7. Twibbon Frame Selection
            frameThumbBtns.forEach(btn => {
                btn.addEventListener('click', () => {
                    frameThumbBtns.forEach(b => {
                        b.classList.remove('border-amber-400', 'scale-105', 'shadow-md');
                        b.classList.add('border-stone-700');
                    });
                    btn.classList.add('border-amber-400', 'scale-105', 'shadow-md');
                    btn.classList.remove('border-stone-700');

                    activeFrameType = btn.dataset.frameType || 'preset-gold-luxury';
                    activeFrameSrc = btn.dataset.frameSrc || '';
                    const aspect = btn.dataset.aspectRatio || '1:1';

                    // Update Viewfinder Aspect Ratio
                    setViewfinderAspectRatio(aspect);

                    // Hide all frame presets first
                    presetGoldLuxury.classList.add('hidden');
                    presetModernMinimal.classList.add('hidden');
                    presetRetroPolaroid.classList.add('hidden');
                    activeFrameImg.classList.add('hidden');
                    activeFrameImg.src = '';

                    // Activate selected frame
                    if (activeFrameType === 'preset-gold-luxury') {
                        presetGoldLuxury.classList.remove('hidden');
                    } else if (activeFrameType === 'preset-modern-minimal') {
                        presetModernMinimal.classList.remove('hidden');
                    } else if (activeFrameType === 'preset-retro-polaroid') {
                        presetRetroPolaroid.classList.remove('hidden');
                    } else if (activeFrameType === 'custom' && activeFrameSrc) {
                        activeFrameImg.onload = () => {
                            if (activeFrameImg.naturalWidth && activeFrameImg.naturalHeight && !['1:1', '4:5', '9:16'].includes(aspect)) {
                                const natRatio = `${activeFrameImg.naturalWidth} / ${activeFrameImg.naturalHeight}`;
                                viewfinderBox.style.aspectRatio = natRatio;
                                resultBox.style.aspectRatio = natRatio;
                            }
                        };
                        activeFrameImg.src = activeFrameSrc;
                        activeFrameImg.classList.remove('hidden');
                    }
                });
            });

            // 8. Trigger Capture with Countdown
            shutterBtn.addEventListener('click', () => {
                if (timerSeconds > 0) {
                    let count = timerSeconds;
                    countdownNumber.textContent = count;
                    countdownOverlay.classList.remove('hidden');

                    const interval = setInterval(() => {
                        count--;
                        if (count > 0) {
                            countdownNumber.textContent = count;
                        } else {
                            clearInterval(interval);
                            countdownOverlay.classList.add('hidden');
                            snapPhoto();
                        }
                    }, 1000);
                } else {
                    snapPhoto();
                }
            });

            // 9. Flash & Snap Handler
            function snapPhoto() {
                playShutterSound();

                // Trigger Flash animation
                flashOverlay.classList.remove('opacity-0');
                flashOverlay.classList.add('flash-effect');
                setTimeout(() => {
                    flashOverlay.classList.remove('flash-effect');
                    flashOverlay.classList.add('opacity-0');
                }, 350);

                generateCompositeImage();
            }

            // 10. High-DPI Composite Image Merger on Canvas (Ratio & Quality Perfect)
            async function generateCompositeImage() {
                const canvas = document.getElementById('composite-canvas');
                const ctx = canvas.getContext('2d');

                // Determine Canvas Resolution based on Aspect Ratio
                let canvasWidth = 1080;
                let canvasHeight = 1080;

                if (currentAspectRatio === '4:5') {
                    canvasWidth = 1080;
                    canvasHeight = 1350;
                } else if (currentAspectRatio === '9:16') {
                    canvasWidth = 1080;
                    canvasHeight = 1920;
                }

                // If custom image loaded, check if frame natural dimension provides higher resolution
                let loadedCustomFrameImg = null;
                if (activeFrameType === 'custom' && activeFrameSrc) {
                    // 1. Prefer the DOM element if it is already loaded
                    if (activeFrameImg && activeFrameImg.complete && activeFrameImg.naturalWidth > 0) {
                        loadedCustomFrameImg = activeFrameImg;
                    } else {
                        // 2. Load safely with fallback
                        loadedCustomFrameImg = new Image();
                        if (activeFrameSrc.startsWith('http://') || activeFrameSrc.startsWith('https://')) {
                            try {
                                const parsed = new URL(activeFrameSrc, window.location.href);
                                if (parsed.origin !== window.location.origin) {
                                    loadedCustomFrameImg.crossOrigin = 'anonymous';
                                }
                            } catch (e) {}
                        }

                        await new Promise((resolve) => {
                            loadedCustomFrameImg.onload = () => resolve();
                            loadedCustomFrameImg.onerror = () => {
                                // If crossOrigin failed, retry standard image
                                const fallback = new Image();
                                fallback.onload = () => {
                                    loadedCustomFrameImg = fallback;
                                    resolve();
                                };
                                fallback.onerror = () => {
                                    loadedCustomFrameImg = null;
                                    resolve();
                                };
                                fallback.src = activeFrameSrc;
                            };
                            loadedCustomFrameImg.src = activeFrameSrc;
                        });
                    }

                    if (loadedCustomFrameImg && loadedCustomFrameImg.naturalWidth && loadedCustomFrameImg.naturalHeight) {
                        const frameAspect = loadedCustomFrameImg.naturalWidth / loadedCustomFrameImg.naturalHeight;
                        if (Math.abs(frameAspect - 1.0) < 0.05) {
                            canvasWidth = 1080; canvasHeight = 1080;
                        } else if (Math.abs(frameAspect - 0.8) < 0.05) {
                            canvasWidth = 1080; canvasHeight = 1350;
                        } else if (Math.abs(frameAspect - 0.5625) < 0.05) {
                            canvasWidth = 1080; canvasHeight = 1920;
                        } else {
                            canvasWidth = 1080;
                            canvasHeight = Math.round(1080 / frameAspect);
                        }
                    }
                }

                canvas.width = canvasWidth;
                canvas.height = canvasHeight;

                // Step A: Draw Camera Feed or User Uploaded Photo with Accurate Aspect "Cover" Crop
                ctx.save();
                
                // Apply Canvas Filter
                ctx.filter = getCanvasFilterString(activeFilter);

                const targetAspect = canvasWidth / canvasHeight;

                if (userUploadedImg) {
                    // Uploaded Gallery Photo
                    const imgAspect = userUploadedImg.width / userUploadedImg.height;
                    let sx, sy, sWidth, sHeight;

                    if (imgAspect > targetAspect) {
                        // Image is wider than canvas -> crop horizontal sides
                        sHeight = userUploadedImg.height;
                        sWidth = userUploadedImg.height * targetAspect;
                        sx = (userUploadedImg.width - sWidth) / 2;
                        sy = 0;
                    } else {
                        // Image is taller than canvas -> crop top/bottom
                        sWidth = userUploadedImg.width;
                        sHeight = userUploadedImg.width / targetAspect;
                        sx = 0;
                        sy = (userUploadedImg.height - sHeight) / 2;
                    }

                    ctx.drawImage(userUploadedImg, sx, sy, sWidth, sHeight, 0, 0, canvasWidth, canvasHeight);
                } else if (video.videoWidth) {
                    // Live Camera Stream
                    if (currentFacingMode === 'user' && isMirrored) {
                        ctx.translate(canvasWidth, 0);
                        ctx.scale(-1, 1);
                    }

                    const videoAspect = video.videoWidth / video.videoHeight;
                    let sx, sy, sWidth, sHeight;

                    if (videoAspect > targetAspect) {
                        sHeight = video.videoHeight;
                        sWidth = video.videoHeight * targetAspect;
                        sx = (video.videoWidth - sWidth) / 2;
                        sy = 0;
                    } else {
                        sWidth = video.videoWidth;
                        sHeight = video.videoWidth / targetAspect;
                        sx = 0;
                        sy = (video.videoHeight - sHeight) / 2;
                    }

                    ctx.drawImage(video, sx, sy, sWidth, sHeight, 0, 0, canvasWidth, canvasHeight);
                } else {
                    ctx.fillStyle = '#1c1917';
                    ctx.fillRect(0, 0, canvasWidth, canvasHeight);
                }

                ctx.restore(); // Restores filter and mirror transform

                // Step B: Draw Overlay Twibbon Frame
                if (activeFrameType === 'custom' && loadedCustomFrameImg && loadedCustomFrameImg.naturalWidth > 0) {
                    try {
                        ctx.drawImage(loadedCustomFrameImg, 0, 0, canvasWidth, canvasHeight);
                    } catch (drawErr) {
                        console.warn('Could not draw custom frame on canvas:', drawErr);
                    }
                } else if (activeFrameType === 'preset-gold-luxury') {
                    // Draw High-Res Gold Luxury Frame
                    ctx.save();
                    
                    // Outer Gold Border
                    ctx.strokeStyle = '#f59e0b';
                    ctx.lineWidth = Math.max(12, Math.round(canvasWidth * 0.016));
                    ctx.strokeRect(16, 16, canvasWidth - 32, canvasHeight - 32);

                    // Inner White/Gold Hairline
                    ctx.strokeStyle = 'rgba(251, 191, 36, 0.4)';
                    ctx.lineWidth = 2;
                    ctx.strokeRect(32, 32, canvasWidth - 64, canvasHeight - 64);

                    // Top Badge text
                    ctx.textAlign = 'left';
                    ctx.fillStyle = '#fbbf24';
                    ctx.font = 'italic 20px serif';
                    ctx.fillText('✨ The Wedding', 48, 64);

                    // Bottom Floating Nameplate Badge
                    const badgeWidth = Math.round(canvasWidth * 0.74);
                    const badgeHeight = Math.round(canvasHeight * 0.095);
                    const badgeX = (canvasWidth - badgeWidth) / 2;
                    const badgeY = canvasHeight - badgeHeight - Math.round(canvasHeight * 0.035);

                    ctx.fillStyle = 'rgba(12, 10, 9, 0.78)';
                    ctx.beginPath();
                    ctx.roundRect(badgeX, badgeY, badgeWidth, badgeHeight, 20);
                    ctx.fill();
                    ctx.strokeStyle = '#f59e0b';
                    ctx.lineWidth = 2;
                    ctx.stroke();

                    // Badge Texts
                    ctx.textAlign = 'center';
                    ctx.fillStyle = '#fbbf24';
                    ctx.font = 'bold 13px monospace';
                    ctx.fillText('THE WEDDING OF', canvasWidth / 2, badgeY + Math.round(badgeHeight * 0.30));

                    ctx.fillStyle = '#ffffff';
                    ctx.font = 'bold 26px serif';
                    const coupleName = '{{ addslashes($couple->bride_nickname ?? $couple->bride_name) }} & {{ addslashes($couple->groom_nickname ?? $couple->groom_name) }}';
                    ctx.fillText(coupleName, canvasWidth / 2, badgeY + Math.round(badgeHeight * 0.64));

                    ctx.fillStyle = '#fde68a';
                    ctx.font = '13px monospace';
                    ctx.fillText('{{ $couple->wedding_date ? $couple->wedding_date->translatedFormat("d F Y") : date("d F Y") }}', canvasWidth / 2, badgeY + Math.round(badgeHeight * 0.88));

                    ctx.restore();
                } else if (activeFrameType === 'preset-modern-minimal') {
                    // Draw Modern Minimalist Editorial Frame
                    ctx.save();
                    
                    // Hashtag badge top
                    ctx.textAlign = 'center';
                    ctx.fillStyle = 'rgba(12, 10, 9, 0.65)';
                    ctx.beginPath();
                    ctx.roundRect((canvasWidth - 320) / 2, 32, 320, 40, 20);
                    ctx.fill();
                    ctx.strokeStyle = 'rgba(255, 255, 255, 0.25)';
                    ctx.lineWidth = 1.5;
                    ctx.stroke();

                    ctx.fillStyle = '#ffffff';
                    ctx.font = 'bold 15px monospace';
                    ctx.fillText('#{{ Str::slug(($couple->bride_nickname ?? "Bride").($couple->groom_nickname ?? "Groom")) }}', canvasWidth / 2, 57);

                    // Bottom Bar
                    const barHeight = Math.round(canvasHeight * 0.075);
                    const barY = canvasHeight - barHeight - Math.round(canvasHeight * 0.035);
                    const barWidth = Math.round(canvasWidth * 0.82);
                    const barX = (canvasWidth - barWidth) / 2;

                    ctx.fillStyle = 'rgba(12, 10, 9, 0.75)';
                    ctx.beginPath();
                    ctx.roundRect(barX, barY, barWidth, barHeight, 16);
                    ctx.fill();
                    ctx.strokeStyle = 'rgba(255, 255, 255, 0.3)';
                    ctx.lineWidth = 1.5;
                    ctx.stroke();

                    ctx.fillStyle = '#ffffff';
                    ctx.font = 'bold 22px sans-serif';
                    ctx.fillText('{{ strtoupper(addslashes($couple->bride_nickname ?? $couple->bride_name)) }} & {{ strtoupper(addslashes($couple->groom_nickname ?? $couple->groom_name)) }}', canvasWidth / 2, barY + Math.round(barHeight * 0.48));

                    ctx.fillStyle = '#fbbf24';
                    ctx.font = 'bold 12px monospace';
                    ctx.fillText('VIRTUAL PHOTO BOOTH • {{ $couple->wedding_date?->translatedFormat("d.m.Y") ?? date("d.m.Y") }}', canvasWidth / 2, barY + Math.round(barHeight * 0.82));

                    ctx.restore();
                } else if (activeFrameType === 'preset-retro-polaroid') {
                    // Draw Retro Polaroid Photo Booth Frame
                    ctx.save();
                    
                    const borderThickness = Math.round(canvasWidth * 0.024);
                    const bottomChin = Math.round(canvasHeight * 0.11);

                    ctx.fillStyle = '#ffffff';
                    // Top, Left, Right
                    ctx.fillRect(0, 0, canvasWidth, borderThickness);
                    ctx.fillRect(0, 0, borderThickness, canvasHeight);
                    ctx.fillRect(canvasWidth - borderThickness, 0, borderThickness, canvasHeight);
                    // Bottom Chin
                    ctx.fillRect(0, canvasHeight - bottomChin, canvasWidth, bottomChin);

                    // Script Text centered in bottom chin
                    ctx.textAlign = 'center';
                    ctx.fillStyle = '#1c1917';
                    ctx.font = '36px cursive';
                    ctx.fillText('Forever with {{ addslashes($couple->bride_nickname ?? $couple->bride_name) }} & {{ addslashes($couple->groom_nickname ?? $couple->groom_name) }}', canvasWidth / 2, canvasHeight - bottomChin + Math.round(bottomChin * 0.50));

                    ctx.fillStyle = '#78716c';
                    ctx.font = '13px monospace';
                    ctx.fillText('{{ $couple->wedding_date?->translatedFormat("d.m.Y") ?? date("d.m.Y") }}', canvasWidth / 2, canvasHeight - bottomChin + Math.round(bottomChin * 0.82));

                    ctx.restore();
                }

                // Step C: Export as JPEG / WebP data URL
                capturedDataUrl = canvas.toDataURL('image/jpeg', 0.94);
                resultPreviewImg.src = capturedDataUrl;
                resultModal.classList.remove('hidden');
            }

            // 11. Handle Gallery Upload
            function handleFileUpload(file) {
                if (file) {
                    const reader = new FileReader();
                    reader.onload = (e) => {
                        const img = new Image();
                        img.onload = () => {
                            userUploadedImg = img;
                            galleryPreviewImg.src = e.target.result;
                            galleryPreviewImg.classList.remove('hidden');
                            video.classList.add('hidden');
                            cameraErrorNotice.classList.add('hidden');
                        };
                        img.src = e.target.result;
                    };
                    reader.readAsDataURL(file);
                }
            }

            galleryUploadBtn?.addEventListener('change', (e) => handleFileUpload(e.target.files[0]));
            fallbackFileInput?.addEventListener('change', (e) => handleFileUpload(e.target.files[0]));

            // Reset back to live camera
            resetCameraBtn?.addEventListener('click', () => {
                userUploadedImg = null;
                galleryPreviewImg.classList.add('hidden');
                video.classList.remove('hidden');
                startCamera();
            });

            // 12. Modal Close & Retake
            closeResultModalBtn.addEventListener('click', () => {
                resultModal.classList.add('hidden');
            });
            retakeBtn.addEventListener('click', () => {
                resultModal.classList.add('hidden');
            });

            // 13. Download Photo
            downloadPhotoBtn.addEventListener('click', () => {
                if (!capturedDataUrl) return;
                const link = document.createElement('a');
                link.download = 'Photobooth_{{ $couple->slug }}_' + Date.now() + '.jpg';
                link.href = capturedDataUrl;
                link.click();
            });

            // 14. Share to Instagram Stories / WhatsApp
            shareInstagramBtn.addEventListener('click', async () => {
                if (!capturedDataUrl) return;

                try {
                    const res = await fetch(capturedDataUrl);
                    const blob = await res.blob();
                    const file = new File([blob], 'photobooth_memory_{{ $couple->slug }}.jpg', { type: 'image/jpeg' });

                    if (navigator.canShare && navigator.canShare({ files: [file] })) {
                        await navigator.share({
                            files: [file],
                            title: 'Pernikahan {{ $couple->bride_nickname }} & {{ $couple->groom_nickname }}',
                            text: 'Selamat berbahagia untuk {{ $couple->bride_nickname }} & {{ $couple->groom_nickname }}! #{{ Str::slug(($couple->bride_nickname ?? "Bride").($couple->groom_nickname ?? "Groom")) }}'
                        });
                    } else {
                        const link = document.createElement('a');
                        link.download = 'photobooth_story_{{ $couple->slug }}.jpg';
                        link.href = capturedDataUrl;
                        link.click();
                        alert('Foto telah diunduh! Buka Instagram Stories dan pilih foto ini dari galeri Anda.');
                    }
                } catch (err) {
                    console.log('Share dismissed or failed:', err);
                }
            });

            // 15. Submit Photo to Couple via AJAX
            sendToCoupleForm.addEventListener('submit', async (e) => {
                e.preventDefault();
                if (!capturedDataUrl) return;

                const guestName = guestNameInput.value.trim();
                const caption = guestCaptionInput.value.trim();

                if (!guestName) {
                    alert('Mohon isi nama Anda.');
                    return;
                }

                submitToCoupleBtn.disabled = true;
                submitToCoupleBtn.textContent = 'Mengirim...';

                try {
                    const response = await fetch('{{ route("photobooth.submit", $couple) }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify({
                            guest_name: guestName,
                            caption: caption,
                            photo_data: capturedDataUrl,
                            guest_token: '{{ request()->query("t") }}'
                        })
                    });

                    const data = await response.json();

                    if (data.success) {
                        alert('🎉 ' + data.message);
                        submitToCoupleBtn.textContent = '✅ Terkirim!';
                        submitToCoupleBtn.classList.remove('bg-amber-500');
                        submitToCoupleBtn.classList.add('bg-emerald-600', 'text-white');
                    } else {
                        alert('⚠️ ' + (data.message || 'Terjadi kesalahan.'));
                        submitToCoupleBtn.disabled = false;
                        submitToCoupleBtn.textContent = 'Kirim Kenangan ke Mempelai';
                    }
                } catch (err) {
                    alert('Gagal mengirim foto. Silakan periksa koneksi internet Anda.');
                    submitToCoupleBtn.disabled = false;
                    submitToCoupleBtn.textContent = 'Kirim Kenangan ke Mempelai';
                }
            });
        });
    </script>
</body>
</html>
