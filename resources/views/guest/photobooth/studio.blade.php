<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Virtual Photo Booth - {{ $couple->bride_nickname ?? $couple->bride_name }} &amp; {{ $couple->groom_nickname ?? $couple->groom_name }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=cormorant-garamond:400,600,700|instrument-sans:400,500,600,700" rel="stylesheet" />

    <style>
        body {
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
            50% { opacity: 1; background: white; }
            100% { opacity: 0; }
        }
        .flash-effect {
            animation: flash-anim 0.35s ease-out;
        }
    </style>
</head>
<body class="h-screen w-screen overflow-hidden flex flex-col justify-between bg-stone-950">

    {{-- Flash Overlay --}}
    <div id="flash-overlay" class="fixed inset-0 pointer-events-none z-50 opacity-0 transition-opacity"></div>

    {{-- TOP BAR --}}
    <header class="relative z-30 flex items-center justify-between px-4 py-3 bg-gradient-to-b from-black/80 to-transparent">
        <a href="{{ route('invite.show', $couple) }}" class="flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-white/10 backdrop-blur-md text-white text-xs font-semibold hover:bg-white/20 transition-colors">
            <span>&larr;</span>
            <span>Undangan</span>
        </a>

        <div class="text-center">
            <h1 class="text-xs font-bold uppercase tracking-widest text-amber-400 font-mono">
                Virtual Photobooth
            </h1>
            <p class="text-[11px] text-stone-300 font-serif">
                {{ $couple->bride_nickname ?? $couple->bride_name }} &amp; {{ $couple->groom_nickname ?? $couple->groom_name }}
            </p>
        </div>

        <div class="flex items-center gap-2">
            {{-- Timer Toggle --}}
            <button id="timer-toggle-btn" type="button" class="w-8 h-8 rounded-full bg-white/10 backdrop-blur-md flex items-center justify-center text-xs text-white hover:bg-white/20 transition-colors" title="Toggle Timer">
                <span id="timer-label">3s</span>
            </button>

            {{-- Flip Camera --}}
            <button id="flip-camera-btn" type="button" class="w-8 h-8 rounded-full bg-white/10 backdrop-blur-md flex items-center justify-center text-sm text-white hover:bg-white/20 transition-colors" title="Putar Kamera">
                🔄
            </button>
        </div>
    </header>

    {{-- VIEWFINDER CONTAINER --}}
    <main class="flex-1 relative flex items-center justify-center p-2 sm:p-4 overflow-hidden">
        
        <div id="viewfinder-box" class="relative w-full max-w-sm aspect-square bg-stone-900 rounded-3xl overflow-hidden shadow-2xl border border-stone-800 flex items-center justify-center">
            
            {{-- Live Video Stream --}}
            <video id="camera-stream" autoplay playsinline muted class="absolute inset-0 w-full h-full object-cover mirror-video"></video>

            {{-- Twibbon Frame Overlay --}}
            <div id="frame-overlay-container" class="absolute inset-0 pointer-events-none z-10 flex items-center justify-center">
                <img id="active-frame-img" src="" alt="Twibbon Frame" class="w-full h-full object-cover">
                
                {{-- Fallback Default Frame (if no custom uploaded frame) --}}
                <div id="default-frame" class="absolute inset-0 border-[14px] border-amber-400/80 rounded-3xl p-4 flex flex-col justify-between pointer-events-none">
                    <div class="flex justify-between items-center text-amber-300 text-xs font-serif italic">
                        <span>✨ Walimatul 'Ursy</span>
                        <span>✨</span>
                    </div>
                    <div class="text-center bg-stone-950/70 backdrop-blur-md py-2 px-3 rounded-2xl border border-amber-400/50">
                        <p class="text-xs uppercase tracking-widest text-amber-400 font-mono font-bold">The Wedding Of</p>
                        <h2 class="text-base font-serif text-white font-bold" style="font-family: 'Cormorant Garamond', serif;">
                            {{ $couple->bride_nickname ?? $couple->bride_name }} &amp; {{ $couple->groom_nickname ?? $couple->groom_name }}
                        </h2>
                        @if($couple->wedding_date)
                            <p class="text-[10px] text-amber-200/80 font-sans mt-0.5">{{ $couple->wedding_date->translatedFormat('d F Y') }}</p>
                        @endif
                    </div>
                </div>
            </div>

            {{-- Countdown Big Numbers Display --}}
            <div id="countdown-overlay" class="absolute inset-0 z-20 flex items-center justify-center bg-black/40 text-7xl font-bold text-white hidden">
                <span id="countdown-number">3</span>
            </div>

            {{-- Permission / Error Notice --}}
            <div id="camera-error-notice" class="absolute inset-0 z-20 flex flex-col items-center justify-center p-6 text-center bg-stone-950 text-stone-300 hidden space-y-3">
                <span class="text-3xl">📷</span>
                <p class="text-xs text-stone-300">Kamera tidak dapat diakses atau browser memerlukan izin akses kamera.</p>
                <label class="px-4 py-2 bg-amber-500 hover:bg-amber-600 text-stone-950 font-bold rounded-xl text-xs uppercase tracking-wider cursor-pointer">
                    <span>Unggah Foto dari Galeri</span>
                    <input type="file" id="file-upload-input" accept="image/*" class="hidden">
                </label>
            </div>

        </div>

    </main>

    {{-- BOTTOM CONTROLS & TWIBBON CAROUSEL --}}
    <footer class="relative z-30 pb-6 pt-3 px-4 bg-gradient-to-t from-black via-black/90 to-transparent space-y-4">
        
        {{-- Frame Thumbnails Selector --}}
        <div class="flex items-center justify-center gap-3 overflow-x-auto py-1 px-2 no-scrollbar">
            {{-- Default System Frame --}}
            <button type="button"
                    class="frame-thumb-btn w-12 h-12 rounded-2xl bg-stone-800 border-2 border-amber-400 p-1 flex flex-col items-center justify-center text-[9px] font-bold text-amber-300 shrink-0 transition-all scale-105 shadow-md"
                    data-frame-src=""
                    data-is-default="true">
                <span>✨</span>
                <span>Default</span>
            </button>

            @foreach($frames as $frame)
                <button type="button"
                        class="frame-thumb-btn w-12 h-12 rounded-2xl bg-stone-800 border-2 border-stone-600 p-1 flex items-center justify-center shrink-0 transition-all hover:border-amber-400"
                        data-frame-src="{{ $frame->frame_url }}"
                        data-is-default="false">
                    <img src="{{ $frame->frame_url }}" alt="{{ $frame->name }}" class="w-full h-full object-contain">
                </button>
            @endforeach
        </div>

        {{-- Shutter Bar --}}
        <div class="flex items-center justify-around max-w-sm mx-auto pt-1">
            
            {{-- Upload File Alternative --}}
            <label class="w-12 h-12 rounded-full bg-white/10 backdrop-blur-md flex items-center justify-center text-lg text-white hover:bg-white/20 transition-all cursor-pointer shadow-md" title="Pilih dari Galeri">
                <span>🖼️</span>
                <input type="file" id="gallery-upload-btn" accept="image/*" class="hidden">
            </label>

            {{-- Main Shutter Capture Button --}}
            <button id="shutter-btn" type="button" class="w-20 h-20 rounded-full border-4 border-white p-1.5 flex items-center justify-center transition-transform active:scale-90 shadow-xl cursor-pointer">
                <div class="w-full h-full rounded-full bg-amber-400 hover:bg-amber-300 transition-colors shadow-inner"></div>
            </button>

            {{-- Retake / Info --}}
            <div class="w-12 h-12 flex items-center justify-center text-xs text-stone-400">
                <span>📸</span>
            </div>

        </div>

    </footer>

    {{-- RESULT PREVIEW & SHARING MODAL --}}
    <div id="result-modal" class="fixed inset-0 z-50 bg-stone-950/95 backdrop-blur-md flex flex-col justify-between p-4 overflow-y-auto hidden">
        
        {{-- Modal Header --}}
        <div class="flex items-center justify-between py-2 border-b border-stone-800">
            <h3 class="text-sm font-bold text-white flex items-center gap-2">
                <span>✨</span> Hasil Foto Virtual Photobooth
            </h3>
            <button id="close-result-modal-btn" type="button" class="text-stone-400 hover:text-white p-1.5 text-lg">✕</button>
        </div>

        {{-- Captured Image Canvas Result --}}
        <div class="flex-1 flex items-center justify-center py-4">
            <div class="w-full max-w-xs aspect-square rounded-3xl overflow-hidden shadow-2xl border border-amber-400/50 relative bg-black">
                <img id="result-preview-img" src="" alt="Hasil Foto Photobooth" class="w-full h-full object-contain">
            </div>
        </div>

        {{-- Action Buttons & Submit Form --}}
        <div class="space-y-3 max-w-sm mx-auto w-full pb-2">
            
            {{-- Quick Share Grid --}}
            <div class="grid grid-cols-2 gap-2 text-xs">
                <button id="download-photo-btn" type="button"
                        class="py-3 px-4 bg-white hover:bg-stone-100 text-stone-950 font-bold rounded-2xl flex items-center justify-center gap-1.5 shadow-md cursor-pointer">
                    <span>📥</span>
                    <span>Simpan Foto</span>
                </button>

                <button id="share-instagram-btn" type="button"
                        class="py-3 px-4 bg-gradient-to-r from-pink-500 via-rose-500 to-amber-500 text-white font-bold rounded-2xl flex items-center justify-center gap-1.5 shadow-md cursor-pointer">
                    <span>📲</span>
                    <span>Share IG / WA</span>
                </button>
            </div>

            {{-- Send to Couple Form --}}
            <form id="send-to-couple-form" class="bg-stone-900/90 border border-stone-800 rounded-2xl p-3.5 space-y-2.5 text-xs text-left">
                <div>
                    <label class="block font-semibold text-stone-300 mb-1">
                        💌 Kirim Foto ke Dasbor Pengantin:
                    </label>
                    <input type="text"
                           id="guest-name-input"
                           required
                           value="{{ $guestName }}"
                           placeholder="Nama Anda / Pasangan..."
                           class="w-full text-xs bg-stone-950 border border-stone-700 text-white rounded-xl px-3 py-2 focus:border-amber-400 focus:outline-none">
                </div>

                <div>
                    <input type="text"
                           id="guest-caption-input"
                           placeholder="Tulis pesan / doa singkat (opsional)..."
                           class="w-full text-xs bg-stone-950 border border-stone-700 text-white rounded-xl px-3 py-2 focus:border-amber-400 focus:outline-none">
                </div>

                <button id="submit-to-couple-btn" type="submit"
                        class="w-full py-2.5 bg-amber-500 hover:bg-amber-600 text-stone-950 font-bold uppercase tracking-wider rounded-xl transition-colors cursor-pointer shadow-sm">
                    Kirim Kenangan ke Mempelai
                </button>
            </form>

            <button id="retake-btn" type="button" class="w-full py-2 text-stone-400 hover:text-white text-xs font-semibold">
                🔄 Ambil Foto Ulang
            </button>
        </div>

    </div>

    {{-- HIDDEN CANVAS FOR HIGH-RES COMPOSITE RENDERING --}}
    <canvas id="composite-canvas" class="hidden"></canvas>

    {{-- JAVASCRIPT LOGIC --}}
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const video = document.getElementById('camera-stream');
            const shutterBtn = document.getElementById('shutter-btn');
            const flipCameraBtn = document.getElementById('flip-camera-btn');
            const timerToggleBtn = document.getElementById('timer-toggle-btn');
            const timerLabel = document.getElementById('timer-label');
            const flashOverlay = document.getElementById('flash-overlay');
            const countdownOverlay = document.getElementById('countdown-overlay');
            const countdownNumber = document.getElementById('countdown-number');
            const cameraErrorNotice = document.getElementById('camera-error-notice');
            
            const frameThumbBtns = document.querySelectorAll('.frame-thumb-btn');
            const activeFrameImg = document.getElementById('active-frame-img');
            const defaultFrame = document.getElementById('default-frame');

            const resultModal = document.getElementById('result-modal');
            const resultPreviewImg = document.getElementById('result-preview-img');
            const closeResultModalBtn = document.getElementById('close-result-modal-btn');
            const retakeBtn = document.getElementById('retake-btn');
            const downloadPhotoBtn = document.getElementById('download-photo-btn');
            const shareInstagramBtn = document.getElementById('share-instagram-btn');
            const galleryUploadBtn = document.getElementById('gallery-upload-btn');
            const fileUploadInput = document.getElementById('file-upload-input');

            const sendToCoupleForm = document.getElementById('send-to-couple-form');
            const guestNameInput = document.getElementById('guest-name-input');
            const guestCaptionInput = document.getElementById('guest-caption-input');
            const submitToCoupleBtn = document.getElementById('submit-to-couple-btn');

            let currentFacingMode = 'user'; // 'user' (front) or 'environment' (back)
            let stream = null;
            let timerSeconds = 3; // 0, 3, 5
            let activeFrameSrc = '';
            let isDefaultFrameActive = true;
            let capturedDataUrl = null;
            let userUploadedImg = null;

            // 1. Initialize Camera
            async function startCamera() {
                if (stream) {
                    stream.getTracks().forEach(track => track.stop());
                }

                try {
                    stream = await navigator.mediaDevices.getUserMedia({
                        video: {
                            facingMode: currentFacingMode,
                            width: { ideal: 1080 },
                            height: { ideal: 1080 }
                        },
                        audio: false
                    });
                    video.srcObject = stream;
                    cameraErrorNotice.classList.add('hidden');

                    if (currentFacingMode === 'user') {
                        video.classList.add('mirror-video');
                    } else {
                        video.classList.remove('mirror-video');
                    }
                } catch (err) {
                    console.warn('Camera access error:', err);
                    cameraErrorNotice.classList.remove('hidden');
                }
            }

            startCamera();

            // 2. Flip Camera
            flipCameraBtn.addEventListener('click', () => {
                currentFacingMode = (currentFacingMode === 'user') ? 'environment' : 'user';
                startCamera();
            });

            // 3. Timer Toggle (0s -> 3s -> 5s)
            timerToggleBtn.addEventListener('click', () => {
                if (timerSeconds === 3) {
                    timerSeconds = 5;
                } else if (timerSeconds === 5) {
                    timerSeconds = 0;
                } else {
                    timerSeconds = 3;
                }
                timerLabel.textContent = timerSeconds === 0 ? 'Off' : timerSeconds + 's';
            });

            // 4. Twibbon Frame Selection
            frameThumbBtns.forEach(btn => {
                btn.addEventListener('click', () => {
                    frameThumbBtns.forEach(b => {
                        b.classList.remove('border-amber-400', 'scale-105', 'shadow-md');
                        b.classList.add('border-stone-600');
                    });
                    btn.classList.add('border-amber-400', 'scale-105', 'shadow-md');
                    btn.classList.remove('border-stone-600');

                    const isDefault = btn.dataset.isDefault === 'true';
                    const src = btn.dataset.frameSrc;

                    if (isDefault || !src) {
                        isDefaultFrameActive = true;
                        activeFrameSrc = '';
                        defaultFrame.classList.remove('hidden');
                        activeFrameImg.src = '';
                    } else {
                        isDefaultFrameActive = false;
                        activeFrameSrc = src;
                        defaultFrame.classList.add('hidden');
                        activeFrameImg.src = src;
                    }
                });
            });

            // 5. Trigger Capture with Countdown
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

            // 6. Flash effect & Canvas Composite
            function snapPhoto() {
                // Flash animation
                flashOverlay.classList.remove('opacity-0');
                flashOverlay.classList.add('flash-effect');
                setTimeout(() => {
                    flashOverlay.classList.remove('flash-effect');
                    flashOverlay.classList.add('opacity-0');
                }, 350);

                generateCompositeImage();
            }

            // 7. Composite Image Merger on Canvas
            async function generateCompositeImage() {
                const canvas = document.getElementById('composite-canvas');
                const ctx = canvas.getContext('2d');
                const size = 1080;
                canvas.width = size;
                canvas.height = size;

                // A. Draw Camera Video Feed (or user uploaded photo)
                if (userUploadedImg) {
                    // Draw user uploaded image centered with cover aspect
                    const hRatio = canvas.width / userUploadedImg.width;
                    const vRatio = canvas.height / userUploadedImg.height;
                    const ratio = Math.max(hRatio, vRatio);
                    const centerShiftX = (canvas.width - userUploadedImg.width * ratio) / 2;
                    const centerShiftY = (canvas.height - userUploadedImg.height * ratio) / 2;
                    ctx.drawImage(userUploadedImg, 0, 0, userUploadedImg.width, userUploadedImg.height,
                                  centerShiftX, centerShiftY, userUploadedImg.width * ratio, userUploadedImg.height * ratio);
                } else if (video.videoWidth) {
                    ctx.save();
                    if (currentFacingMode === 'user') {
                        // Flip horizontally for selfie mirror effect
                        ctx.translate(size, 0);
                        ctx.scale(-1, 1);
                    }

                    // Crop to square cover
                    const minDim = Math.min(video.videoWidth, video.videoHeight);
                    const startX = (video.videoWidth - minDim) / 2;
                    const startY = (video.videoHeight - minDim) / 2;

                    ctx.drawImage(video, startX, startY, minDim, minDim, 0, 0, size, size);
                    ctx.restore();
                } else {
                    ctx.fillStyle = '#1c1917';
                    ctx.fillRect(0, 0, size, size);
                }

                // B. Draw Frame Overlay
                if (!isDefaultFrameActive && activeFrameSrc) {
                    const frameImg = new Image();
                    frameImg.crossOrigin = 'anonymous';
                    await new Promise((resolve) => {
                        frameImg.onload = () => {
                            ctx.drawImage(frameImg, 0, 0, size, size);
                            resolve();
                        };
                        frameImg.onerror = () => resolve();
                        frameImg.src = activeFrameSrc;
                    });
                } else {
                    // Draw Default Gold Luxury Frame directly onto canvas
                    ctx.save();
                    // Outer border
                    ctx.strokeStyle = '#f59e0b';
                    ctx.lineWidth = 36;
                    ctx.strokeRect(18, 18, size - 36, size - 36);

                    // Inner decorative line
                    ctx.strokeStyle = 'rgba(255, 255, 255, 0.4)';
                    ctx.lineWidth = 4;
                    ctx.strokeRect(48, 48, size - 96, size - 96);

                    // Bottom badge container
                    ctx.fillStyle = 'rgba(12, 10, 9, 0.85)';
                    ctx.beginPath();
                    ctx.roundRect(140, size - 220, size - 280, 160, 24);
                    ctx.fill();
                    ctx.strokeStyle = '#f59e0b';
                    ctx.lineWidth = 3;
                    ctx.stroke();

                    // Text
                    ctx.textAlign = 'center';
                    ctx.fillStyle = '#fbbf24';
                    ctx.font = 'bold 24px monospace';
                    ctx.fillText('THE WEDDING OF', size / 2, size - 170);

                    ctx.fillStyle = '#ffffff';
                    ctx.font = 'bold 38px serif';
                    const coupleName = '{{ addslashes($couple->bride_nickname ?? $couple->bride_name) }} & {{ addslashes($couple->groom_nickname ?? $couple->groom_name) }}';
                    ctx.fillText(coupleName, size / 2, size - 120);

                    ctx.fillStyle = '#fde68a';
                    ctx.font = '20px sans-serif';
                    ctx.fillText('{{ $couple->wedding_date ? $couple->wedding_date->translatedFormat("d F Y") : "The Happy Wedding" }}', size / 2, size - 82);
                    ctx.restore();
                }

                // Output as JPEG data URL
                capturedDataUrl = canvas.toDataURL('image/jpeg', 0.92);
                resultPreviewImg.src = capturedDataUrl;
                resultModal.classList.remove('hidden');
            }

            // 8. Handle Gallery Upload Alternative
            function handleFileUpload(file) {
                if (file) {
                    const reader = new FileReader();
                    reader.onload = (e) => {
                        const img = new Image();
                        img.onload = () => {
                            userUploadedImg = img;
                            generateCompositeImage();
                        };
                        img.src = e.target.result;
                    };
                    reader.readAsDataURL(file);
                }
            }

            galleryUploadBtn?.addEventListener('change', (e) => handleFileUpload(e.target.files[0]));
            fileUploadInput?.addEventListener('change', (e) => handleFileUpload(e.target.files[0]));

            // 9. Close / Retake
            closeResultModalBtn.addEventListener('click', () => {
                resultModal.classList.add('hidden');
                userUploadedImg = null;
            });
            retakeBtn.addEventListener('click', () => {
                resultModal.classList.add('hidden');
                userUploadedImg = null;
            });

            // 10. Download Photo
            downloadPhotoBtn.addEventListener('click', () => {
                if (!capturedDataUrl) return;
                const link = document.createElement('a');
                link.download = 'Photobooth_{{ $couple->slug }}_' + Date.now() + '.jpg';
                link.href = capturedDataUrl;
                link.click();
            });

            // 11. Share to Instagram Stories / WhatsApp
            shareInstagramBtn.addEventListener('click', async () => {
                if (!capturedDataUrl) return;

                try {
                    // Convert dataURL to Blob/File for Web Share API
                    const res = await fetch(capturedDataUrl);
                    const blob = await res.blob();
                    const file = new File([blob], 'photobooth_memory.jpg', { type: 'image/jpeg' });

                    if (navigator.canShare && navigator.canShare({ files: [file] })) {
                        await navigator.share({
                            files: [file],
                            title: 'Pernikahan {{ $couple->bride_nickname }} & {{ $couple->groom_nickname }}',
                            text: 'Selamat berbahagia untuk {{ $couple->bride_nickname }} & {{ $couple->groom_nickname }}! #{{ Str::slug($couple->bride_nickname.$couple->groom_nickname) }}'
                        });
                    } else {
                        // Fallback download if Web Share is not supported
                        const link = document.createElement('a');
                        link.download = 'photobooth_instagram_story.jpg';
                        link.href = capturedDataUrl;
                        link.click();
                        alert('Foto telah diunduh! Silakan buka Instagram Stories dan pilih foto ini dari galeri Anda.');
                    }
                } catch (err) {
                    console.log('Share dismissed or failed:', err);
                }
            });

            // 12. Submit to Couple Ajax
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
