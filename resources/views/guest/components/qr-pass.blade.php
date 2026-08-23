{{-- Guest QR Code Pass Floating Button, Modal & Direct Downloader --}}
@php
    $displayName = $guest ? $guest->name : ($guestName ?: null);
    $qrToken = $guest?->unique_token ?? ($displayName ? $displayName : null);
    $qrData = $guest ? $guest->qr_code_data : ($displayName ? "NIKAHYUK:CHECKIN:{$couple->slug}:" . urlencode($displayName) : null);
    $qrImageUrl = $qrData ? 'https://api.qrserver.com/v1/create-qr-code/?size=300x300&margin=10&data=' . urlencode($qrData) : null;
@endphp

@if($couple->canUseQrCheckin() && $displayName && $qrImageUrl)
<div x-data="qrPassDownloader({
    brideName: @js($couple->bride_name),
    groomName: @js($couple->groom_name),
    weddingDate: @js($couple->wedding_date ? $couple->wedding_date->translatedFormat('l, d F Y') : 'Hari Bahagia'),
    guestName: @js($displayName),
    categoryLabel: @js($guest ? $guest->category_label : 'Tamu Reguler'),
    tableNumber: @js($guest && $guest->table_number ? $guest->table_number : null),
    paxSize: @js($guest ? $guest->party_size : 1),
    tokenShort: @js($guest ? substr($guest->unique_token, 0, 8) : 'VIP'),
    qrImageUrl: @js($qrImageUrl),
    filename: @js('Tiket-QR-' . Str::slug($displayName) . '.png')
})">

    {{-- 1. FLOATING ACTION BUTTON (Similar to Music Button) --}}
    <div class="fixed top-18 right-5 z-40 sm:top-20 sm:right-6">
        <button type="button"
                @click="openModal()"
                class="relative w-11 h-11 sm:w-12 sm:h-12 rounded-full bg-white/95 text-stone-900 border border-stone-200 shadow-xl backdrop-blur-md flex items-center justify-center transition-all duration-300 transform hover:scale-105 active:scale-95 focus:outline-none cursor-pointer group"
                title="Buka & Unduh Tiket QR Pass Saya">
            
            <svg class="w-5 h-5 sm:w-6 sm:h-6 text-stone-800 group-hover:text-amber-600 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"/>
            </svg>

            {{-- Subtle Notification / Accent Dot --}}
            <span class="absolute -top-0.5 -right-0.5 flex h-3 w-3">
                <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-amber-400 opacity-75"></span>
                <span class="relative inline-flex rounded-full h-3 w-3 bg-amber-500"></span>
            </span>
        </button>
    </div>

    {{-- 2. POP-UP MODAL: TIKET QR PASS & DOWNLOADER --}}
    <div x-show="modalOpen"
         x-cloak
         @keydown.escape.window="closeModal()"
         class="fixed inset-0 z-[9999] flex items-center justify-center p-4 bg-stone-950/80 backdrop-blur-md overflow-y-auto"
         style="display: none;">
        
        <div x-show="modalOpen"
             x-transition:enter="ease-out duration-300"
             x-transition:enter-start="opacity-0 scale-95"
             x-transition:enter-end="opacity-100 scale-100"
             x-transition:leave="ease-in duration-200"
             x-transition:leave-start="opacity-100 scale-100"
             x-transition:leave-end="opacity-0 scale-95"
             @click.stop
             class="relative bg-white rounded-[2rem] border border-stone-200 shadow-2xl w-full max-w-sm overflow-hidden text-left p-6 sm:p-7 space-y-4 max-h-[92vh] overflow-y-auto">
            
            {{-- Close Button --}}
            <button @click="closeModal()"
                    type="button"
                    class="absolute top-4 right-4 p-2 text-stone-400 hover:text-stone-700 rounded-xl hover:bg-stone-100 transition-colors cursor-pointer"
                    title="Tutup">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>

            {{-- Modal Header --}}
            <div class="text-center pt-2">
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[10px] font-extrabold uppercase tracking-wider bg-amber-100 text-amber-900 border border-amber-300 mb-2">
                    <span>✨</span> Tiket Masuk &amp; Buku Tamu
                </span>
                <h4 class="text-xl sm:text-2xl font-bold text-stone-900 leading-tight" style="font-family: var(--font-invitation, 'Cormorant Garamond', serif); font-size: 1.45rem;">
                    {{ $couple->bride_name }} &amp; {{ $couple->groom_name }}
                </h4>
                <p class="text-[11px] text-stone-500 mt-0.5">
                    {{ $couple->wedding_date ? $couple->wedding_date->translatedFormat('l, d F Y') : 'Hari Bahagia' }}
                </p>
            </div>

            {{-- QR Code Image Box --}}
            <div class="p-4 bg-stone-50 border border-stone-200/80 rounded-2xl flex flex-col items-center justify-center">
                <div class="p-3 bg-white rounded-2xl shadow-sm border border-stone-200 inline-block">
                    <img src="{{ $qrImageUrl }}"
                         alt="QR Code Pass"
                         crossorigin="anonymous"
                         class="w-44 h-44 sm:w-48 sm:h-48 object-contain rounded-lg">
                </div>
                <span class="text-[10px] font-mono text-stone-400 mt-2">
                    ID: {{ $guest ? substr($guest->unique_token, 0, 10) : 'PASS' }}...
                </span>
            </div>

            {{-- Guest Identity Info --}}
            <div class="p-4 rounded-2xl bg-stone-50 border border-stone-200/80 space-y-2 text-xs">
                <div class="flex items-center justify-between">
                    <span class="text-stone-500 font-medium">Nama Tamu:</span>
                    <strong class="text-stone-900 text-sm font-bold">{{ $displayName }}</strong>
                </div>

                @if($guest && $guest->category && $guest->category !== 'regular')
                <div class="flex items-center justify-between">
                    <span class="text-stone-500 font-medium">Kategori:</span>
                    <span class="font-bold px-2.5 py-0.5 rounded text-[10px] {{ $guest->category_badge_class }}">
                        {{ $guest->category_label }}
                    </span>
                </div>
                @endif

                @if($guest && $guest->table_number)
                <div class="flex items-center justify-between">
                    <span class="text-stone-500 font-medium">Nomor Meja:</span>
                    <strong class="text-amber-800 text-xs font-bold">{{ $guest->table_number }}</strong>
                </div>
                @endif

                <div class="flex items-center justify-between">
                    <span class="text-stone-500 font-medium">Kapasitas Undangan:</span>
                    <span class="text-stone-800 font-semibold">{{ $guest ? $guest->party_size : 1 }} Orang (Pax)</span>
                </div>
            </div>

            {{-- Action Buttons --}}
            <div class="space-y-2 pt-1">
                {{-- Primary 1-Click Download Button --}}
                <button type="button"
                        @click="downloadTicketCard()"
                        :disabled="isDownloading"
                        class="w-full py-3.5 px-4 bg-stone-900 hover:bg-stone-800 text-white rounded-2xl text-xs sm:text-sm font-bold uppercase tracking-wider transition-all shadow-md hover:shadow-xl flex items-center justify-center gap-2 cursor-pointer transform active:scale-98 disabled:opacity-50">
                    <template x-if="!isDownloading">
                        <svg class="w-4 h-4 text-amber-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                        </svg>
                    </template>
                    <template x-if="isDownloading">
                        <svg class="animate-spin w-4 h-4 text-amber-400 shrink-0" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path>
                        </svg>
                    </template>
                    <span x-text="downloadBtnText">Unduh Tiket QR Pass (Galeri HP)</span>
                </button>

                {{-- Mobile Web Share API Button --}}
                <template x-if="hasShareApi">
                    <button type="button"
                            @click="shareTicketCard()"
                            class="w-full py-2.5 px-3 bg-stone-100 hover:bg-stone-200 text-stone-700 rounded-xl text-xs font-semibold flex items-center justify-center gap-1.5 transition-colors cursor-pointer">
                        <span>📲 Simpan ke Foto / Bagikan Tiket</span>
                    </button>
                </template>
            </div>

            <p class="text-[10px] text-stone-400 text-center leading-relaxed">
                💡 <em>Simpan tiket ini di galeri foto HP untuk ditunjukkan saat tiba di lokasi (bisa digunakan saat offline).</em>
            </p>

        </div>
    </div>

    {{-- Hidden Canvas for Ticket Card Rendering --}}
    <canvas id="ticket-canvas" width="600" height="850" class="hidden"></canvas>
</div>

<script>
function qrPassDownloader(cfg) {
    return {
        modalOpen: false,
        isDownloading: false,
        downloadBtnText: 'Unduh Tiket QR Pass (Galeri HP)',
        hasShareApi: navigator.share !== undefined,

        openModal() {
            this.modalOpen = true;
        },

        closeModal() {
            this.modalOpen = false;
        },

        async generateTicketCanvas() {
            const canvas = document.getElementById('ticket-canvas');
            const ctx = canvas.getContext('2d');

            // 1. Background
            ctx.fillStyle = '#ffffff';
            ctx.fillRect(0, 0, 600, 850);

            // Header Banner
            const grad = ctx.createLinearGradient(0, 0, 600, 200);
            grad.addColorStop(0, '#1c1917');
            grad.addColorStop(1, '#292524');
            ctx.fillStyle = grad;
            ctx.fillRect(0, 0, 600, 180);

            // Gold accent line
            ctx.fillStyle = '#d97706';
            ctx.fillRect(0, 175, 600, 5);

            // 2. Header Text
            ctx.fillStyle = '#fef3c7';
            ctx.font = 'bold 16px sans-serif';
            ctx.textAlign = 'center';
            ctx.fillText('TIKET MASUK & BUKU TAMU DIGITAL', 300, 50);

            ctx.fillStyle = '#ffffff';
            ctx.font = 'bold 28px serif';
            ctx.fillText(`${cfg.brideName} & ${cfg.groomName}`, 300, 95);

            ctx.fillStyle = '#a8a29e';
            ctx.font = '15px sans-serif';
            ctx.fillText(cfg.weddingDate, 300, 135);

            // 3. Draw Scannable QR Code Image
            await new Promise((resolve) => {
                const qrImg = new Image();
                qrImg.crossOrigin = 'anonymous';
                qrImg.onload = () => {
                    // White container box for QR
                    ctx.fillStyle = '#f5f5f4';
                    ctx.fillRect(150, 215, 300, 300);
                    ctx.strokeStyle = '#e7e5e4';
                    ctx.lineWidth = 2;
                    ctx.strokeRect(150, 215, 300, 300);

                    // Draw QR
                    ctx.drawImage(qrImg, 165, 230, 270, 270);
                    resolve();
                };
                qrImg.onerror = () => resolve();
                qrImg.src = cfg.qrImageUrl;
            });

            // 4. Guest Details Box
            ctx.fillStyle = '#f5f5f4';
            ctx.fillRect(50, 545, 500, 190);
            ctx.strokeStyle = '#e7e5e4';
            ctx.lineWidth = 1;
            ctx.strokeRect(50, 545, 500, 190);

            // Detail Lines
            ctx.textAlign = 'left';
            ctx.fillStyle = '#78716c';
            ctx.font = 'bold 15px sans-serif';
            ctx.fillText('NAMA TAMU:', 75, 585);
            ctx.fillStyle = '#1c1917';
            ctx.font = 'bold 20px sans-serif';
            ctx.fillText(cfg.guestName, 75, 615);

            ctx.fillStyle = '#78716c';
            ctx.font = 'bold 14px sans-serif';
            ctx.fillText('KATEGORI:', 75, 660);
            ctx.fillStyle = '#b45309';
            ctx.font = 'bold 16px sans-serif';
            ctx.fillText(cfg.categoryLabel, 75, 685);

            if (cfg.tableNumber) {
                ctx.fillStyle = '#78716c';
                ctx.font = 'bold 14px sans-serif';
                ctx.fillText('NOMOR MEJA:', 340, 660);
                ctx.fillStyle = '#1c1917';
                ctx.font = 'bold 16px sans-serif';
                ctx.fillText(cfg.tableNumber, 340, 685);
            }

            // 5. Footer Instruction
            ctx.textAlign = 'center';
            ctx.fillStyle = '#78716c';
            ctx.font = 'italic 13px sans-serif';
            ctx.fillText('Tunjukkan tiket ini kepada penerima tamu saat tiba di lokasi.', 300, 775);

            ctx.fillStyle = '#a8a29e';
            ctx.font = '11px sans-serif';
            ctx.fillText('Powered by NikahYuk Digital Reception System', 300, 810);

            return canvas;
        },

        async downloadTicketCard() {
            this.isDownloading = true;
            this.downloadBtnText = 'Membuat Gambar Tiket...';

            try {
                const canvas = await this.generateTicketCanvas();
                canvas.toBlob((blob) => {
                    if (!blob) throw new Error('Blob conversion failed');
                    const url = URL.createObjectURL(blob);
                    const link = document.createElement('a');
                    link.href = url;
                    link.download = cfg.filename;
                    document.body.appendChild(link);
                    link.click();
                    document.body.removeChild(link);
                    URL.revokeObjectURL(url);

                    this.downloadBtnText = '✓ Berhasil Diunduh!';
                    setTimeout(() => {
                        this.downloadBtnText = 'Unduh Tiket QR Pass (Galeri HP)';
                        this.isDownloading = false;
                    }, 2500);
                }, 'image/png');
            } catch (err) {
                console.error("Download ticket error:", err);
                window.open(cfg.qrImageUrl, '_blank');
                this.isDownloading = false;
                this.downloadBtnText = 'Unduh Tiket QR Pass (Galeri HP)';
            }
        },

        async shareTicketCard() {
            try {
                const canvas = await this.generateTicketCanvas();
                canvas.toBlob(async (blob) => {
                    if (!blob) return;
                    const file = new File([blob], cfg.filename, { type: 'image/png' });
                    if (navigator.canShare && navigator.canShare({ files: [file] })) {
                        await navigator.share({
                            files: [file],
                            title: `Tiket QR Pass • ${cfg.brideName} & ${cfg.groomName}`,
                            text: `Tiket Masuk Pernikahan ${cfg.brideName} & ${cfg.groomName} untuk ${cfg.guestName}`
                        });
                    } else {
                        this.downloadTicketCard();
                    }
                }, 'image/png');
            } catch (e) {
                this.downloadTicketCard();
            }
        }
    };
}
</script>
@endif

{{-- 2. FLOATING VIRTUAL PHOTOBOOTH BUTTON --}}
@include('guest.components.photobooth-badge', ['couple' => $couple])
