import { Livewire, Alpine } from '../../vendor/livewire/livewire/dist/livewire.esm';

window.Alpine = Alpine;
window.Livewire = Livewire;

/**
 * TemanHidup - Global Application Script
 * Universal Alpine.js components, toast notifications, modals, and animation utilities.
 */

// 1. Toast Notification Component
window.toastComponent = function () {
    return {
        toasts: [],
        initToasts() {
            window.addEventListener('toast', (e) => {
                const detail = e.detail || {};
                this.add(
                    detail.type || 'info',
                    detail.title || (detail.type === 'error' ? 'Terjadi Kesalahan' : 'Pemberitahuan'),
                    detail.message || '',
                    detail.timeout || 5000
                );
            });

            window.addEventListener('notify', (e) => {
                const detail = e.detail || {};
                this.add(
                    detail.type || 'success',
                    detail.title || 'Informasi',
                    detail.message || (typeof detail === 'string' ? detail : ''),
                    detail.timeout || 5000
                );
            });
        },
        add(type, title, message, timeout = 5000) {
            const id = Date.now() + Math.random();
            const toast = { id, type, title, message, visible: true };
            this.toasts.push(toast);

            setTimeout(() => {
                this.remove(id);
            }, timeout);
        },
        remove(id) {
            const index = this.toasts.findIndex((t) => t.id === id);
            if (index !== -1) {
                this.toasts[index].visible = false;
                setTimeout(() => {
                    this.toasts = this.toasts.filter((t) => t.id !== id);
                }, 250);
            }
        }
    };
};

// 2. Interactive Tier Upsell Modal Component
window.upsellModalComponent = function () {
    return {
        isOpen: false,
        title: 'Tingkatkan Paket Anda',
        rawMessage: '',
        icon: '👑',
        selectedPlan: 'silver',
        tierConfigs: {
            bronze: {
                name: 'Paket Bronze',
                priceFormatted: 'Rp 25.000',
                features: [
                    '<strong>100 Tamu Undangan</strong> (5x lipat dari paket Free)',
                    '<strong>8 Foto Pre-Wedding</strong> & 3 Sesi Acara',
                    '<strong>2 Rekening Hadiah</strong> / Bank Transfer',
                    'Sinkronisasi <strong>Google Calendar & Apple (.ics)</strong>',
                    'Template Desain Kategori Basic & Kartun'
                ]
            },
            silver: {
                name: 'Paket Silver',
                priceFormatted: 'Rp 99.000',
                features: [
                    '<strong>350 Tamu Undangan</strong> & 20 Foto Pre-Wedding',
                    '<strong>Upload Musik MP3 Pilihan Sendiri</strong> (Kustom Bebas)',
                    '<strong>Kategori Tamu VIP, Keluarga, Sahabat</strong> & Nomor Meja',
                    '<strong>WhatsApp Broadcast Helper</strong> & Template Kustom',
                    'Akses ke <strong>10+ Desain Tema Modern Elegan</strong>'
                ]
            },
            gold: {
                name: 'Paket Gold VIP',
                priceFormatted: 'Rp 199.000',
                features: [
                    '<strong>Kuota UNLIMITED</strong> (Tamu, Foto, Acara, & Rekening Bebas)',
                    '<strong>100% BEBAS HAPUS WATERMARK</strong> (White-Label)',
                    'Buka <strong>Semua 16+ Tema Eksklusif</strong> Adat & Animasi 3D',
                    'Lagu MP3 Kustom, Segmentasi Tamu & WhatsApp Blaster',
                    'Dukungan VIP & Prioritas Server TemanHidup'
                ]
            }
        },
        get cleanMessage() {
            if (!this.rawMessage) {
                return 'Fitur ini memerlukan kuota atau paket langganan yang lebih tinggi. Silakan pilih paket upgrade yang sesuai di bawah ini.';
            }
            let txt = this.rawMessage;
            let temp = document.createElement('div');
            temp.innerHTML = txt;
            return temp.innerHTML || txt;
        },
        initUpsell() {},
        openModal(detail = {}) {
            this.title = detail.title || 'Tingkatkan Paket Anda';
            this.rawMessage = detail.message || '';
            this.icon = detail.icon || '👑';

            if (detail.plan && this.tierConfigs[detail.plan]) {
                this.selectedPlan = detail.plan;
            } else if (detail.title && (detail.title.includes('Tema') || detail.title.includes('Watermark'))) {
                this.selectedPlan = 'gold';
            } else {
                this.selectedPlan = 'silver';
            }

            this.isOpen = true;
        },
        closeModal() {
            this.isOpen = false;
        }
    };
};

// 3. QR Pass Downloader & Share Component
window.qrPassDownloader = function (cfg) {
    return {
        modalOpen: false,
        isDownloading: false,
        downloadBtnText: 'Unduh Tiket QR Pass (Galeri HP)',
        hasShareApi: typeof navigator !== 'undefined' && typeof navigator.share === 'function',

        openModal() {
            this.modalOpen = true;
        },

        closeModal() {
            this.modalOpen = false;
        },

        async generateTicketCanvas() {
            const canvas = document.getElementById('ticket-canvas') || document.createElement('canvas');
            canvas.width = 600;
            canvas.height = 850;
            const ctx = canvas.getContext('2d');

            // Background
            ctx.fillStyle = '#ffffff';
            ctx.fillRect(0, 0, 600, 850);

            // Header Banner
            const grad = ctx.createLinearGradient(0, 0, 600, 200);
            grad.addColorStop(0, '#1c1917');
            grad.addColorStop(1, '#292524');
            ctx.fillStyle = grad;
            ctx.fillRect(0, 0, 600, 180);

            // Accent Line
            ctx.fillStyle = '#d97706';
            ctx.fillRect(0, 175, 600, 5);

            // Text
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

            // Draw QR Image
            await new Promise((resolve) => {
                const qrImg = new Image();
                qrImg.crossOrigin = 'anonymous';
                qrImg.onload = () => {
                    ctx.fillStyle = '#f5f5f4';
                    ctx.fillRect(150, 215, 300, 300);
                    ctx.strokeStyle = '#e7e5e4';
                    ctx.lineWidth = 2;
                    ctx.strokeRect(150, 215, 300, 300);
                    ctx.drawImage(qrImg, 165, 230, 270, 270);
                    resolve();
                };
                qrImg.onerror = () => resolve();
                qrImg.src = cfg.qrImageUrl;
            });

            // Guest Box
            ctx.fillStyle = '#f5f5f4';
            ctx.fillRect(50, 545, 500, 190);
            ctx.strokeStyle = '#e7e5e4';
            ctx.lineWidth = 1;
            ctx.strokeRect(50, 545, 500, 190);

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

            ctx.textAlign = 'center';
            ctx.fillStyle = '#78716c';
            ctx.font = 'italic 13px sans-serif';
            ctx.fillText('Tunjukkan tiket ini kepada penerima tamu saat tiba di lokasi.', 300, 775);

            ctx.fillStyle = '#a8a29e';
            ctx.font = '11px sans-serif';
            ctx.fillText('Powered by TemanHidup Digital Reception System', 300, 810);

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
                console.error('Download ticket error:', err);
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
};

// 4. Universal Countdown Timer Component
window.countdownTimer = function (target) {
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
            this.update();
            setInterval(() => this.update(), 1000);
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
};

// 5. Universal Fallback Cover Opener
window.openInvitationGlobal = function () {
    try {
        if (window.Alpine) {
            const bodyEl = document.querySelector('body[x-data]');
            if (bodyEl && bodyEl._x_dataStack) {
                bodyEl._x_dataStack[0].opened = true;
            }
        }
    } catch (e) {}

    const cover = document.getElementById('invitation-cover') || document.getElementById('welcome');
    if (cover) {
        cover.style.transition = 'opacity 0.8s ease, transform 0.8s ease';
        cover.style.opacity = '0';
        cover.style.transform = 'translateY(-100%) scale(1.05)';
        setTimeout(() => {
            cover.style.display = 'none';
        }, 800);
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
};

// 6. Universal Copy to Clipboard Utility (Works across HTTPS, HTTP, and local network IPs)
window.copyToClipboard = function (text, el, successText = '✓ Disalin', duration = 2000) {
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

// 7. Register Alpine components & Start Livewire
Alpine.data('toastComponent', window.toastComponent);
Alpine.data('upsellModalComponent', window.upsellModalComponent);
Alpine.data('qrPassDownloader', window.qrPassDownloader);
Alpine.data('countdownTimer', window.countdownTimer);

Livewire.start();

