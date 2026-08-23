<!DOCTYPE html>
<html lang="id" class="h-full bg-stone-950 text-white">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Scanner Meja Resepsionis • {{ $couple->bride_name }} & {{ $couple->groom_name }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- html5-qrcode scanner engine with multiple fallback CDNs -->
    <script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        [x-cloak] { display: none !important; }
        #qr-reader {
            width: 100% !important;
            height: 100% !important;
            border: none !important;
        }
        #qr-reader video {
            width: 100% !important;
            height: 100% !important;
            object-fit: cover !important;
            border-radius: 1.25rem !important;
        }
    </style>
</head>
<body class="h-full flex flex-col antialiased select-none"
      x-data="receptionScannerComponent({
          checkinUrl: '{{ route('reception.checkin.process', $couple) }}',
          searchUrl: '{{ route('reception.search', $couple) }}',
          csrfToken: '{{ csrf_token() }}',
          initialCheckedIn: {{ $checkedInCount }},
          initialTotal: {{ $totalGuests }},
          initialSouvenirs: {{ $remainingSouvenirs }},
          enableSouvenirs: {{ $couple->enable_souvenir_tracking ? 'true' : 'false' }},
          enableGifts: {{ $couple->enable_physical_gift_tracking ? 'true' : 'false' }}
      })"
      x-init="initComponent()">

    {{-- Top Navbar --}}
    <header class="bg-stone-900/90 border-b border-stone-800/80 px-4 py-3 shrink-0 backdrop-blur-md sticky top-0 z-30">
        <div class="max-w-2xl mx-auto flex items-center justify-between gap-3">
            <div class="flex items-center gap-2.5">
                <span class="w-2.5 h-2.5 rounded-full bg-emerald-500 animate-pulse"></span>
                <div>
                    <h1 class="text-xs sm:text-sm font-bold text-white leading-tight">
                        {{ $couple->bride_name }} & {{ $couple->groom_name }}
                    </h1>
                    <p class="text-[10px] text-amber-400 font-medium truncate max-w-[160px] sm:max-w-xs">
                        {{ $stationName }}
                    </p>
                </div>
            </div>

            {{-- Live Counters --}}
            <div class="flex items-center gap-2">
                <div class="px-2.5 py-1 rounded-xl bg-stone-800 border border-stone-700 text-center">
                    <span class="text-[9px] uppercase tracking-wider text-stone-400 block font-bold">Hadir</span>
                    <span class="text-xs font-extrabold text-emerald-400">
                        <span x-text="checkedInCount">0</span>/<span x-text="totalGuests">0</span>
                    </span>
                </div>

                <template x-if="enableSouvenirs">
                    <div class="px-2.5 py-1 rounded-xl bg-stone-800 border border-stone-700 text-center">
                        <span class="text-[9px] uppercase tracking-wider text-stone-400 block font-bold">Souvenir</span>
                        <span class="text-xs font-extrabold text-amber-300" x-text="remainingSouvenirs">0</span>
                    </div>
                </template>

                {{-- Mode Switcher: Camera / Manual Search --}}
                <button type="button"
                        @click="toggleMode()"
                        class="p-2 rounded-xl border transition-colors cursor-pointer"
                        :class="mode === 'search' ? 'bg-amber-400 text-stone-950 border-amber-400 font-bold' : 'bg-stone-800 border-stone-700 text-stone-300 hover:text-white'"
                        :title="mode === 'scanner' ? 'Beralih ke Cari Manual' : 'Beralih ke Kamera Scanner'">
                    <template x-if="mode === 'scanner'">
                        <div class="flex items-center gap-1">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                            </svg>
                            <span class="text-[10px] hidden sm:inline">Cari Tamu</span>
                        </div>
                    </template>
                    <template x-if="mode === 'search'">
                        <div class="flex items-center gap-1">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/>
                            </svg>
                            <span class="text-[10px] hidden sm:inline">Kamera</span>
                        </div>
                    </template>
                </button>
            </div>
        </div>
    </header>

    {{-- Main Viewport --}}
    <main class="flex-1 max-w-2xl w-full mx-auto p-4 flex flex-col justify-between overflow-hidden">
        
        {{-- VIEW 1: Camera Scanner Mode --}}
        <div x-show="mode === 'scanner'" class="flex-1 flex flex-col justify-center items-center relative min-h-0 space-y-3">
            
            {{-- Camera Viewfinder Box --}}
            <div class="relative w-full max-w-sm aspect-square rounded-3xl overflow-hidden border-2 border-stone-800 bg-stone-900 shadow-2xl flex items-center justify-center">
                
                {{-- HTML5 QR Camera Element --}}
                <div id="qr-reader" class="w-full h-full"></div>

                {{-- Laser Scan Line Animation (Active when camera running) --}}
                <div x-show="cameraActive"
                     class="absolute inset-x-4 h-0.5 bg-gradient-to-r from-transparent via-amber-400 to-transparent animate-pulse pointer-events-none"
                     style="top: 50%; box-shadow: 0 0 12px #f59e0b;"></div>

                {{-- Viewfinder Corner Guides --}}
                <div class="absolute top-3 left-3 w-6 h-6 border-t-3 border-l-3 border-amber-400 rounded-tl-lg pointer-events-none"></div>
                <div class="absolute top-3 right-3 w-6 h-6 border-t-3 border-r-3 border-amber-400 rounded-tr-lg pointer-events-none"></div>
                <div class="absolute bottom-3 left-3 w-6 h-6 border-b-3 border-l-3 border-amber-400 rounded-bl-lg pointer-events-none"></div>
                <div class="absolute bottom-3 right-3 w-6 h-6 border-b-3 border-r-3 border-amber-400 rounded-br-lg pointer-events-none"></div>

                {{-- Camera Not Started / Permission Denied Placeholder --}}
                <div x-show="!cameraActive && !isProcessing"
                     x-cloak
                     class="absolute inset-0 bg-stone-950/95 flex flex-col items-center justify-center p-6 text-center z-10 space-y-3">
                    <div class="w-12 h-12 rounded-2xl bg-amber-500/10 border border-amber-500/20 text-amber-400 flex items-center justify-center text-2xl">
                        📷
                    </div>
                    <div>
                        <h3 class="text-xs sm:text-sm font-bold text-white" x-text="cameraErrorTitle || 'Kamera Belum Aktif'"></h3>
                        <p class="text-[11px] text-stone-400 mt-1 max-w-xs leading-relaxed" x-text="cameraErrorMessage || 'Klik tombol di bawah untuk memberikan izin kamera browser.'"></p>
                    </div>

                    <div class="flex flex-col gap-2 w-full max-w-xs pt-1">
                        <button type="button"
                                @click="startCamera()"
                                class="w-full py-2.5 px-4 bg-gradient-to-r from-amber-400 to-yellow-500 hover:from-amber-500 text-stone-950 font-bold rounded-xl text-xs uppercase tracking-wider transition-all shadow-md cursor-pointer">
                            Aktifkan Kamera &rarr;
                        </button>

                        <label class="w-full py-2 px-3 bg-stone-800 hover:bg-stone-700 text-stone-300 font-semibold rounded-xl text-xs text-center cursor-pointer transition-colors border border-stone-700 flex items-center justify-center gap-1.5">
                            <svg class="w-4 h-4 text-stone-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                            <span>Scan dari File / Galeri Foto</span>
                            <input type="file" accept="image/*" @change="scanFromFile($event)" class="hidden">
                        </label>
                    </div>
                </div>

                {{-- Loading / Processing Overlay --}}
                <div x-show="isProcessing"
                     x-cloak
                     class="absolute inset-0 bg-stone-950/85 backdrop-blur-xs flex flex-col items-center justify-center text-amber-300 gap-2 z-20">
                    <svg class="animate-spin h-8 w-8" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path>
                    </svg>
                    <span class="text-xs font-bold uppercase tracking-wider">Memproses Check-in...</span>
                </div>
            </div>

            {{-- Instructions / Quick Tools below viewfinder --}}
            <div class="flex items-center gap-2 max-w-sm w-full justify-center text-xs text-stone-400">
                <label class="px-3 py-1.5 bg-stone-900 hover:bg-stone-800 text-stone-300 rounded-xl border border-stone-800 cursor-pointer flex items-center gap-1.5 transition-colors">
                    <span>📁</span>
                    <span>Upload Foto QR</span>
                    <input type="file" accept="image/*" @change="scanFromFile($event)" class="hidden">
                </label>

                <button type="button" @click="toggleMode()" class="px-3 py-1.5 bg-stone-900 hover:bg-stone-800 text-stone-300 rounded-xl border border-stone-800 flex items-center gap-1.5 transition-colors cursor-pointer">
                    <span>🔍</span>
                    <span>Cari Nama Tamu</span>
                </button>
            </div>
        </div>

        {{-- VIEW 2: Manual Search Mode --}}
        <div x-show="mode === 'search'" x-cloak class="flex-1 flex flex-col min-h-0 space-y-3">
            <div class="relative">
                <input type="text"
                       x-model="searchQuery"
                       @input.debounce.300ms="performSearch()"
                       placeholder="Ketik nama tamu, nomor meja, atau nomor HP..."
                       class="w-full text-xs sm:text-sm bg-stone-900 border border-stone-800 rounded-2xl px-4 py-3.5 pl-11 text-white placeholder-stone-500 focus:outline-none focus:border-amber-400 transition-colors">
                <svg class="w-5 h-5 text-stone-500 absolute left-3.5 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
            </div>

            <div class="flex-1 overflow-y-auto space-y-2 pr-1">
                <template x-for="guest in searchResults" :key="guest.id">
                    <div class="p-3.5 bg-stone-900/90 border rounded-2xl flex items-center justify-between gap-3 transition-colors"
                         :class="guest.is_checked_in ? 'border-emerald-500/30' : 'border-stone-800'">
                        <div class="flex-1 min-w-0">
                            <div class="flex items-center gap-2 mb-0.5">
                                <span class="text-xs sm:text-sm font-bold text-white truncate" x-text="guest.name"></span>
                                <span class="text-[9px] font-bold px-2 py-0.5 rounded-full"
                                      :class="guest.category === 'vip' ? 'bg-amber-400 text-stone-950 font-bold' : 'bg-stone-800 text-stone-400'"
                                      x-text="guest.category_label"></span>
                            </div>
                            <p class="text-[11px] text-stone-400">
                                Meja: <strong class="text-stone-200" x-text="guest.table_number"></strong> • <span x-text="guest.party_size"></span> Pax
                            </p>
                        </div>

                        <template x-if="guest.is_checked_in">
                            <span class="px-3 py-1.5 rounded-xl bg-emerald-500/20 text-emerald-400 text-xs font-bold shrink-0">
                                ✓ Hadir (<span x-text="guest.checked_in_at"></span>)
                            </span>
                        </template>
                        <template x-if="!guest.is_checked_in">
                            <button type="button"
                                    @click="processManualCheckin(guest)"
                                    class="px-4 py-2 rounded-xl bg-gradient-to-r from-amber-400 to-yellow-500 text-stone-950 text-xs font-bold uppercase tracking-wider shrink-0 cursor-pointer shadow-md hover:from-amber-500 hover:to-yellow-600">
                                Check-in &rarr;
                            </button>
                        </template>
                    </div>
                </template>

                <template x-if="searchQuery.length >= 2 && searchResults.length === 0 && !isSearching">
                    <div class="text-center py-10 text-stone-500 text-xs">
                        Tamu dengan nama "<span x-text="searchQuery"></span>" tidak ditemukan.
                    </div>
                </template>
            </div>
        </div>

    </main>

    {{-- Bottom Bar --}}
    <footer class="bg-stone-900/90 border-t border-stone-800/80 px-4 py-3 shrink-0">
        <div class="max-w-2xl mx-auto flex items-center justify-between text-xs text-stone-400">
            <button type="button" @click="toggleCamera()" class="flex items-center gap-1.5 hover:text-white transition-colors cursor-pointer">
                <svg class="w-4 h-4 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                </svg>
                <span>Ganti Kamera</span>
            </button>

            <form method="POST" action="{{ route('reception.logout', $couple) }}" onsubmit="return confirm('Keluar dari sesi meja resepsionis?')">
                @csrf
                <button type="submit" class="hover:text-red-400 transition-colors cursor-pointer">
                    Keluar Sesi ✕
                </button>
            </form>
        </div>
    </footer>

    {{-- POP-UP MODAL: Scan Result / Check-in Confirmation --}}
    <div x-show="modalOpen"
         x-cloak
         class="fixed inset-0 z-50 overflow-y-auto flex items-end sm:items-center justify-center sm:p-4 bg-stone-950/80 backdrop-blur-sm">
        
        <div x-show="modalOpen"
             x-transition:enter="ease-out duration-300"
             x-transition:enter-start="opacity-0 translate-y-8 sm:scale-95"
             x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
             x-transition:leave="ease-in duration-200"
             x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
             x-transition:leave-end="opacity-0 translate-y-8 sm:scale-95"
             class="bg-stone-900 border rounded-t-3xl sm:rounded-3xl shadow-2xl w-full max-w-md overflow-hidden text-left p-6 space-y-4"
             :class="modalState === 'SUCCESS' ? 'border-emerald-500/50' : (modalState === 'ALREADY_CHECKED_IN' ? 'border-amber-500/60' : 'border-red-500/60')">
            
            {{-- Modal Status Badge & Icon --}}
            <div class="flex items-start justify-between gap-3">
                <div class="flex items-center gap-3">
                    <div class="w-12 h-12 rounded-2xl flex items-center justify-center text-2xl shadow-inner shrink-0"
                         :class="modalState === 'SUCCESS' ? 'bg-emerald-500/20 text-emerald-400 border border-emerald-500/30' : (modalState === 'ALREADY_CHECKED_IN' ? 'bg-amber-500/20 text-amber-400 border border-amber-500/30' : 'bg-red-500/20 text-red-400 border border-red-500/30')">
                        <template x-if="modalState === 'SUCCESS'"><span>✓</span></template>
                        <template x-if="modalState === 'ALREADY_CHECKED_IN'"><span>⚠️</span></template>
                        <template x-if="modalState === 'ERROR' || modalState === 'NOT_FOUND'"><span>✕</span></template>
                    </div>
                    <div>
                        <span class="text-[10px] font-extrabold uppercase tracking-wider px-2 py-0.5 rounded-md"
                              :class="modalState === 'SUCCESS' ? 'bg-emerald-500 text-stone-950' : (modalState === 'ALREADY_CHECKED_IN' ? 'bg-amber-400 text-stone-950' : 'bg-red-500 text-white')"
                              x-text="modalState === 'SUCCESS' ? 'Check-in Berhasil' : (modalState === 'ALREADY_CHECKED_IN' ? 'Sudah Pernah Check-in' : 'Gagal / Tidak Valid')">
                        </span>
                        <h3 class="text-base sm:text-lg font-bold text-white mt-1 leading-snug" x-text="scannedGuest.name || 'Tamu Tidak Dikenali'"></h3>
                    </div>
                </div>

                <button @click="closeModal()" type="button" class="text-stone-400 hover:text-white p-1">
                    ✕
                </button>
            </div>

            {{-- Guest Info Card --}}
            <template x-if="scannedGuest.id">
                <div class="p-4 rounded-2xl bg-stone-950 border border-stone-800 space-y-2.5 text-xs">
                    <div class="flex items-center justify-between border-b border-stone-800/80 pb-2">
                        <span class="text-stone-400">Kategori Tamu:</span>
                        <span class="font-bold px-2 py-0.5 rounded"
                              :class="scannedGuest.category === 'vip' ? 'bg-amber-400 text-stone-950 font-extrabold' : 'bg-stone-800 text-stone-300'"
                              x-text="scannedGuest.category_label"></span>
                    </div>

                    <div class="flex items-center justify-between border-b border-stone-800/80 pb-2">
                        <span class="text-stone-400">Penempatan Meja:</span>
                        <span class="font-bold text-amber-300 text-sm" x-text="scannedGuest.table_number"></span>
                    </div>

                    <div class="flex items-center justify-between">
                        <span class="text-stone-400">Undangan (Pax):</span>
                        <span class="font-bold text-white" x-text="scannedGuest.party_size + ' Orang'"></span>
                    </div>

                    <template x-if="scannedGuest.custom_greeting">
                        <div class="pt-2 border-t border-stone-800 text-stone-300 italic text-[11px]">
                            "<span x-text="scannedGuest.custom_greeting"></span>"
                        </div>
                    </template>
                </div>
            </template>

            {{-- Message & Alert Details --}}
            <div class="text-xs text-stone-300 leading-relaxed" x-text="modalMessage"></div>

            {{-- Action Controls for Check-in (Souvenir & Amplop) --}}
            <template x-if="modalState === 'SUCCESS' || modalState === 'ALREADY_CHECKED_IN'">
                <div class="space-y-2.5 pt-1">
                    <template x-if="enableSouvenirs">
                        <label class="flex items-center gap-3 p-3 rounded-xl bg-stone-950 border border-stone-800 cursor-pointer">
                            <input type="checkbox" x-model="formSouvenir" class="w-4 h-4 rounded text-amber-400 focus:ring-amber-400 bg-stone-900 border-stone-700">
                            <span class="text-xs font-semibold text-stone-200">🎁 Berikan Souvenir</span>
                        </label>
                    </template>

                    <template x-if="enableGifts">
                        <label class="flex items-center gap-3 p-3 rounded-xl bg-stone-950 border border-stone-800 cursor-pointer">
                            <input type="checkbox" x-model="formGift" class="w-4 h-4 rounded text-amber-400 focus:ring-amber-400 bg-stone-900 border-stone-700">
                            <span class="text-xs font-semibold text-stone-200">💌 Catat Amplop / Kado Fisik</span>
                        </label>
                    </template>
                </div>
            </template>

            {{-- Modal Primary Buttons --}}
            <div class="pt-2">
                <button type="button"
                        @click="confirmAndNext()"
                        class="w-full py-3.5 px-4 bg-gradient-to-r from-amber-400 to-yellow-500 hover:from-amber-500 hover:to-yellow-600 text-stone-950 rounded-xl font-bold text-xs uppercase tracking-wider shadow-lg transition-all cursor-pointer">
                    Selesai &amp; Tamu Berikutnya &rarr;
                </button>
            </div>

        </div>
    </div>

    <script>
    function receptionScannerComponent(config) {
        return {
            mode: 'scanner', // 'scanner' or 'search'
            html5QrCode: null,
            currentCameraFacing: 'environment', // 'environment' (back) or 'user' (front)
            availableCameras: [],
            currentCameraIndex: 0,
            cameraActive: false,
            cameraErrorTitle: '',
            cameraErrorMessage: '',
            isProcessing: false,
            modalOpen: false,
            modalState: 'SUCCESS', // 'SUCCESS', 'ALREADY_CHECKED_IN', 'ERROR', 'NOT_FOUND'
            modalMessage: '',
            scannedGuest: {},
            formSouvenir: true,
            formGift: false,
            searchQuery: '',
            searchResults: [],
            isSearching: false,
            
            // Counters
            checkedInCount: config.initialCheckedIn,
            totalGuests: config.initialTotal,
            remainingSouvenirs: config.initialSouvenirs,
            enableSouvenirs: config.enableSouvenirs,
            enableGifts: config.enableGifts,

            initComponent() {
                this.$nextTick(() => {
                    this.startCamera();
                });
            },

            async startCamera() {
                this.cameraErrorTitle = '';
                this.cameraErrorMessage = '';

                // Verify Secure Context (WebRTC / Camera requirements)
                if (window.isSecureContext === false && location.hostname !== 'localhost' && location.hostname !== '127.0.0.1') {
                    console.warn("Camera WebRTC requires HTTPS or localhost.");
                    this.cameraErrorTitle = 'Kamera Butuh Akses HTTPS / Localhost';
                    this.cameraErrorMessage = 'Browser membatasi akses kamera pada IP HTTP biasa (' + location.hostname + '). Gunakan Scan dari Galeri Foto di bawah atau jalankan dengan HTTPS/Ngrok.';
                }

                try {
                    if (typeof Html5Qrcode === 'undefined') {
                        throw new Error('Html5Qrcode scanner library belum termuat.');
                    }

                    if (this.html5QrCode) {
                        try {
                            await this.html5QrCode.stop();
                        } catch (e) {}
                    }

                    this.html5QrCode = new Html5Qrcode("qr-reader");

                    // Try Camera Enumeration first
                    try {
                        const devices = await Html5Qrcode.getCameras();
                        if (devices && devices.length > 0) {
                            this.availableCameras = devices;
                            // Prefer back / environment camera
                            const backIndex = devices.findIndex(d => 
                                d.label.toLowerCase().includes('back') || 
                                d.label.toLowerCase().includes('rear') || 
                                d.label.toLowerCase().includes('environment') ||
                                d.label.toLowerCase().includes('belakang')
                            );
                            this.currentCameraIndex = backIndex !== -1 ? backIndex : 0;
                            const selectedId = devices[this.currentCameraIndex].id;

                            await this.html5QrCode.start(
                                selectedId,
                                {
                                    fps: 15,
                                    qrbox: (viewfinderWidth, viewfinderHeight) => {
                                        const minEdge = Math.min(viewfinderWidth, viewfinderHeight);
                                        const qrEdge = Math.floor(minEdge * 0.75);
                                        return { width: qrEdge, height: qrEdge };
                                    },
                                    aspectRatio: 1.0
                                },
                                (decodedText) => this.onQrScanned(decodedText),
                                (errorMessage) => {}
                            );

                            this.cameraActive = true;
                            return;
                        }
                    } catch (enumErr) {
                        console.warn("Camera enum error, falling back to facingMode:", enumErr);
                    }

                    // Fallback to facingMode directly
                    await this.html5QrCode.start(
                        { facingMode: this.currentCameraFacing },
                        {
                            fps: 15,
                            qrbox: (viewfinderWidth, viewfinderHeight) => {
                                const minEdge = Math.min(viewfinderWidth, viewfinderHeight);
                                const qrEdge = Math.floor(minEdge * 0.75);
                                return { width: qrEdge, height: qrEdge };
                            },
                            aspectRatio: 1.0
                        },
                        (decodedText) => this.onQrScanned(decodedText),
                        (errorMessage) => {}
                    );

                    this.cameraActive = true;

                } catch (err) {
                    console.error("Camera start exception:", err);
                    this.cameraActive = false;
                    this.cameraErrorTitle = 'Tidak Dapat Membuka Kamera';
                    this.cameraErrorMessage = err.message || 'Mohon izinkan akses kamera pada browser Anda, atau gunakan Scan dari Foto/Cari Tamu.';
                }
            },

            async toggleCamera() {
                if (this.availableCameras.length > 1) {
                    this.currentCameraIndex = (this.currentCameraIndex + 1) % this.availableCameras.length;
                    const selectedId = this.availableCameras[this.currentCameraIndex].id;
                    try {
                        if (this.html5QrCode) {
                            await this.html5QrCode.stop();
                            await this.html5QrCode.start(
                                selectedId,
                                { fps: 15, qrbox: { width: 250, height: 250 } },
                                (decodedText) => this.onQrScanned(decodedText),
                                (err) => {}
                            );
                        }
                    } catch (e) {
                        this.startCamera();
                    }
                } else {
                    this.currentCameraFacing = this.currentCameraFacing === 'environment' ? 'user' : 'environment';
                    this.startCamera();
                }
            },

            async scanFromFile(event) {
                const file = event.target.files[0];
                if (!file) return;

                if (!this.html5QrCode) {
                    this.html5QrCode = new Html5Qrcode("qr-reader");
                }

                this.isProcessing = true;
                try {
                    const decodedText = await this.html5QrCode.scanFile(file, true);
                    this.onQrScanned(decodedText);
                } catch (err) {
                    this.playSound('error');
                    this.modalState = 'NOT_FOUND';
                    this.modalMessage = 'QR Code tidak terdeteksi pada gambar yang diunggah. Pastikan gambar jelas dan tidak buram.';
                    this.scannedGuest = {};
                    this.modalOpen = true;
                } finally {
                    this.isProcessing = false;
                    event.target.value = '';
                }
            },

            toggleMode() {
                this.mode = this.mode === 'scanner' ? 'search' : 'scanner';
                if (this.mode === 'scanner') {
                    this.startCamera();
                } else if (this.html5QrCode && this.cameraActive) {
                    this.html5QrCode.stop().catch(() => {});
                    this.cameraActive = false;
                }
            },

            async onQrScanned(decodedText) {
                if (this.isProcessing || this.modalOpen) return;
                this.isProcessing = true;

                try {
                    const res = await fetch(config.checkinUrl, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': config.csrfToken,
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify({
                            qr_data: decodedText,
                            souvenir_claimed: this.formSouvenir,
                            physical_gift_received: this.formGift
                        })
                    });

                    const data = await res.json();
                    this.handleCheckinResult(data);
                } catch (err) {
                    this.playSound('error');
                    this.modalState = 'ERROR';
                    this.modalMessage = 'Terjadi gangguan koneksi internet saat memproses check-in.';
                    this.scannedGuest = {};
                    this.modalOpen = true;
                } finally {
                    this.isProcessing = false;
                }
            },

            async processManualCheckin(guest) {
                this.onQrScanned(guest.qr_data);
            },

            handleCheckinResult(data) {
                this.modalState = data.status || 'ERROR';
                this.modalMessage = data.message || '';
                this.scannedGuest = data.guest || {};
                
                if (data.status === 'SUCCESS') {
                    this.playSound('success');
                    if (data.stats) {
                        this.checkedInCount = data.stats.total_checked_in;
                        this.remainingSouvenirs = data.stats.remaining_souvenirs;
                    }
                } else if (data.status === 'ALREADY_CHECKED_IN') {
                    this.playSound('warning');
                } else {
                    this.playSound('error');
                }

                this.modalOpen = true;
            },

            async performSearch() {
                if (this.searchQuery.trim().length < 2) {
                    this.searchResults = [];
                    return;
                }
                this.isSearching = true;
                try {
                    const res = await fetch(`${config.searchUrl}?q=${encodeURIComponent(this.searchQuery.trim())}`, {
                        headers: { 'Accept': 'application/json' }
                    });
                    const data = await res.json();
                    this.searchResults = data.guests || [];
                } catch (e) {
                    this.searchResults = [];
                } finally {
                    this.isSearching = false;
                }
            },

            closeModal() {
                this.modalOpen = false;
            },

            confirmAndNext() {
                this.modalOpen = false;
                this.scannedGuest = {};
                if (this.mode === 'search') {
                    this.performSearch();
                }
            },

            playSound(type) {
                try {
                    const ctx = new (window.AudioContext || window.webkitAudioContext)();
                    const osc = ctx.createOscillator();
                    const gain = ctx.createGain();
                    osc.connect(gain);
                    gain.connect(ctx.destination);

                    if (type === 'success') {
                        // High chime
                        osc.frequency.setValueAtTime(587.33, ctx.currentTime); // D5
                        osc.frequency.setValueAtTime(880, ctx.currentTime + 0.1); // A5
                        gain.gain.setValueAtTime(0.3, ctx.currentTime);
                        gain.gain.exponentialRampToValueAtTime(0.01, ctx.currentTime + 0.35);
                        osc.start(ctx.currentTime);
                        osc.stop(ctx.currentTime + 0.35);
                    } else if (type === 'warning') {
                        // Low double buzz
                        osc.frequency.setValueAtTime(329.63, ctx.currentTime); // E4
                        gain.gain.setValueAtTime(0.3, ctx.currentTime);
                        gain.gain.exponentialRampToValueAtTime(0.01, ctx.currentTime + 0.4);
                        osc.start(ctx.currentTime);
                        osc.stop(ctx.currentTime + 0.4);
                    } else {
                        // Error buzz
                        osc.frequency.setValueAtTime(196, ctx.currentTime); // G3
                        gain.gain.setValueAtTime(0.4, ctx.currentTime);
                        gain.gain.exponentialRampToValueAtTime(0.01, ctx.currentTime + 0.3);
                        osc.start(ctx.currentTime);
                        osc.stop(ctx.currentTime + 0.3);
                    }
                } catch (e) {}
            }
        };
    }
    </script>
</body>
</html>
