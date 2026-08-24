@extends('couple.layouts.dashboard')
@section('title', 'Virtual Photobooth & Twibbon Studio')

@section('dashboard-content')

<div class="space-y-6" x-data="{
    uploadFrameModalOpen: false,
    qrStandeeModalOpen: false,
    previewPhotoModalOpen: false,
    selectedPhoto: null
}">

    {{-- Page Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2.5">
                <h1 class="text-2xl sm:text-3xl font-light text-stone-900" style="font-family: 'Cormorant Garamond', serif; font-weight: 600;">
                    Virtual Photobooth &amp; Twibbon Studio
                </h1>
                @if($canUse)
                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-extrabold uppercase tracking-wider bg-emerald-100 text-emerald-800 border border-emerald-300">
                        Aktif
                    </span>
                @else
                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-amber-100 text-amber-900 border border-amber-300">
                        Silver &amp; Gold VIP
                    </span>
                @endif
            </div>
            <p class="text-xs sm:text-sm text-stone-500 mt-0.5">
                Sediakan bingkai twibbon digital pernikahan agar tamu dapat berfoto selfie langsung di smartphone mereka &amp; membagikannya ke Instagram.
            </p>
        </div>

        @if($canUse)
        <div class="flex flex-wrap items-center gap-2">
            <button type="button"
                    @click="qrStandeeModalOpen = true"
                    class="px-4 py-2.5 bg-white hover:bg-stone-50 text-stone-800 border border-stone-200 rounded-xl text-xs font-bold uppercase tracking-wider flex items-center gap-1.5 transition-all shadow-2xs cursor-pointer">
                <span>🖨️ Cetak QR Meja</span>
            </button>

            <a href="{{ $studioUrl }}" target="_blank"
               class="px-4 py-2.5 bg-stone-900 hover:bg-stone-800 text-white rounded-xl text-xs font-bold uppercase tracking-wider flex items-center gap-1.5 transition-all shadow-2xs">
                <span>📸 Buka Studio &rarr;</span>
            </a>

            @if($photosCount > 0)
                @if($couple->canBulkDownloadAlbum())
                    <a href="{{ route('couple.archive.photobooth-zip', $couple) }}"
                       class="px-4 py-2.5 bg-amber-500 hover:bg-amber-600 text-white rounded-xl text-xs font-bold uppercase tracking-wider flex items-center gap-1.5 transition-all shadow-2xs">
                        <span>📥 Unduh ZIP {{ $couple->bulk_download_photos_limit ? "({$couple->bulk_download_photos_limit} Foto)" : '(Semua)' }}</span>
                    </a>
                @else
                    <button type="button"
                            onclick="window.dispatchEvent(new CustomEvent('open-upsell-modal', { detail: { featureName: 'Unduh Massal Album ZIP', requiredTier: 'Silver / Gold VIP' } }))"
                            class="px-4 py-2.5 bg-stone-200 hover:bg-stone-300 text-stone-700 rounded-xl text-xs font-bold uppercase tracking-wider flex items-center gap-1.5 transition-all shadow-2xs cursor-pointer">
                        <span>🔒 Unduh ZIP</span>
                    </button>
                @endif
            @endif
        </div>
        @endif
    </div>

    @if(!$canUse)
        {{-- Locked Tier Upsell Feature Banner --}}
        <div class="bg-gradient-to-br from-amber-500/10 via-yellow-500/5 to-transparent border border-amber-300/80 rounded-3xl p-8 sm:p-12 text-center max-w-2xl mx-auto space-y-5 shadow-xs">
            <div class="w-16 h-16 rounded-3xl bg-amber-100 border border-amber-300 flex items-center justify-center text-3xl mx-auto shadow-inner">
                📸
            </div>
            <div class="space-y-2">
                <span class="px-3 py-1 rounded-full text-[10px] font-extrabold uppercase tracking-widest bg-amber-200 text-amber-900 border border-amber-300">
                    Fitur Eksklusif Silver &amp; Gold VIP
                </span>
                <h3 class="text-xl sm:text-2xl font-bold text-stone-900">
                    Hadirkan Photobooth Interaktif di Meja Tamu Anda!
                </h3>
                <p class="text-xs sm:text-sm text-stone-600 max-w-lg mx-auto leading-relaxed">
                    Tamu dapat memindai QR Code di meja makan / photobooth corner, berfoto selfie dengan filter &amp; twibbon kustom pernikahan Anda, membagikan foto ke Instagram Stories, dan mengirim foto kenangan ke dasbor pengantin.
                </p>
            </div>

            <div class="pt-2">
                <a href="{{ route('couple.upgrade.show', $couple) }}"
                   class="inline-flex items-center gap-2 px-6 py-3 bg-gradient-to-r from-amber-500 to-yellow-500 hover:from-amber-600 hover:to-yellow-600 text-stone-950 font-bold rounded-2xl text-xs uppercase tracking-wider shadow-md transition-all">
                    <span>👑 Upgrade ke Paket Silver / Gold</span>
                    <span>&rarr;</span>
                </a>
            </div>
        </div>
    @else

        {{-- Resource Quotas & Statistics Bar --}}
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div class="bg-white border border-stone-200/80 rounded-2xl p-4 shadow-2xs flex items-center justify-between">
                <div>
                    <span class="text-[11px] font-semibold text-stone-500 uppercase tracking-wider block">Frame Twibbon</span>
                    <span class="text-lg font-bold text-stone-900">
                        {{ $frames->count() }}
                        <span class="text-xs font-normal text-stone-400">/ {{ $framesLimit ?? '∞ Unlimited' }}</span>
                    </span>
                </div>
                <span class="text-2xl">🖼️</span>
            </div>

            <div class="bg-white border border-stone-200/80 rounded-2xl p-4 shadow-2xs flex items-center justify-between">
                <div>
                    <span class="text-[11px] font-semibold text-stone-500 uppercase tracking-wider block">Foto Terkumpul</span>
                    <span class="text-lg font-bold text-stone-900">
                        {{ $photosCount }}
                        <span class="text-xs font-normal text-stone-400">/ {{ $photosLimit ?? '∞ Unlimited' }}</span>
                    </span>
                </div>
                <span class="text-2xl">📸</span>
            </div>

            <div class="bg-white border border-stone-200/80 rounded-2xl p-4 shadow-2xs flex items-center justify-between">
                <div>
                    <span class="text-[11px] font-semibold text-stone-500 uppercase tracking-wider block">Link Studio Tamu</span>
                    <a href="{{ $studioUrl }}" target="_blank" class="text-xs font-bold text-amber-700 hover:underline flex items-center gap-1 mt-0.5">
                        <span>/photobooth</span>
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                    </a>
                </div>
                <span class="text-2xl">🔗</span>
            </div>
        </div>

        {{-- Section 1: Frame Twibbon Management --}}
        <div class="bg-white border border-stone-200/80 rounded-3xl p-6 shadow-2xs space-y-4">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-stone-100 pb-4">
                <div>
                    <h3 class="text-base font-bold text-stone-900 flex items-center gap-2">
                        <span>🖼️</span> Koleksi Frame Twibbon Kustom
                    </h3>
                    <p class="text-xs text-stone-500 mt-0.5">
                        Unggah gambar bingkai transparan format PNG (contoh: ornamen bunga, nama pengantin, hashtag).
                    </p>
                </div>

                @if($canAddFrame)
                    <button type="button"
                            @click="uploadFrameModalOpen = true"
                            class="px-4 py-2 bg-stone-900 hover:bg-stone-800 text-white rounded-xl text-xs font-bold uppercase tracking-wider flex items-center gap-1.5 transition-colors cursor-pointer shadow-2xs">
                        <span>+ Unggah Frame PNG</span>
                    </button>
                @else
                    <button type="button"
                            onclick="window.dispatchEvent(new CustomEvent('open-upsell-modal', { detail: { featureName: 'Kuota Frame Twibbon', requiredTier: 'Gold VIP' } }))"
                            class="px-4 py-2 bg-amber-100 hover:bg-amber-200 text-amber-900 rounded-xl text-xs font-bold uppercase tracking-wider flex items-center gap-1.5 transition-colors cursor-pointer">
                        <span>👑 Kuota Penuh (Upgrade VIP)</span>
                    </button>
                @endif
            </div>

            @if($frames->isEmpty())
                <div class="py-8 text-center bg-stone-50/60 rounded-2xl border border-dashed border-stone-200 space-y-2">
                    <p class="text-xs font-semibold text-stone-700">Belum ada bingkai kustom yang diunggah.</p>
                    <p class="text-[11px] text-stone-500 max-w-sm mx-auto">
                        Studio photobooth tamu saat ini akan otomatis menyediakan template frame elegan standar (Gold Luxury &amp; Minimalist).
                    </p>
                    <div class="pt-1">
                        <button type="button"
                                @click="uploadFrameModalOpen = true"
                                class="px-4 py-2 bg-stone-900 text-white rounded-xl text-xs font-bold hover:bg-stone-800 cursor-pointer">
                            + Unggah Frame Desain Sendiri
                        </button>
                    </div>
                </div>
            @else
                <div class="grid grid-cols-2 sm:grid-cols-4 md:grid-cols-5 gap-4">
                    @foreach($frames as $frame)
                        <div class="bg-stone-50 border border-stone-200 rounded-2xl p-3 flex flex-col items-center text-center space-y-2 relative group">
                            <div class="w-full aspect-square rounded-xl bg-white border border-stone-200/80 flex items-center justify-center p-2 relative overflow-hidden">
                                {{-- Checkered background for PNG transparency visibility --}}
                                <div class="absolute inset-0 opacity-10 bg-[radial-gradient(#000_1px,transparent_1px)] [background-size:8px_8px]"></div>
                                <img src="{{ $frame->frame_url }}" alt="{{ $frame->name }}" class="max-w-full max-h-full object-contain relative z-10">
                            </div>

                            <div class="w-full">
                                <h4 class="text-xs font-bold text-stone-900 truncate">{{ $frame->name }}</h4>
                                <span class="text-[10px] text-stone-500 font-mono">Rasio: {{ $frame->aspect_ratio }}</span>
                            </div>

                            <form method="POST" action="{{ route('couple.photobooth.frames.destroy', [$couple, $frame]) }}"
                                  onsubmit="return confirm('Hapus bingkai twibbon ini?')" class="w-full">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="w-full py-1 text-[11px] text-rose-600 hover:text-rose-700 hover:bg-rose-50 rounded-lg transition-colors font-semibold cursor-pointer">
                                    🗑️ Hapus
                                </button>
                            </form>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        {{-- Section 2: Live Guest Photos Memory Feed --}}
        <div class="bg-white border border-stone-200/80 rounded-3xl p-6 shadow-2xs space-y-4">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-stone-100 pb-4">
                <div>
                    <h3 class="text-base font-bold text-stone-900 flex items-center gap-2">
                        <span>📸</span> Galeri Foto Kenangan Tamu Undangan
                    </h3>
                    <p class="text-xs text-stone-500 mt-0.5">
                        Kumpulan foto selfie dan ucapan yang diambil oleh tamu dari studio photobooth virtual.
                    </p>
                </div>

                @if($photosCount > 0)
                <span class="text-xs text-stone-500 font-medium">
                    Total: <strong class="text-stone-900">{{ $photosCount }} Foto</strong>
                </span>
                @endif
            </div>

            @if($photos->isEmpty())
                <div class="py-14 text-center space-y-3">
                    <div class="w-14 h-14 rounded-full bg-stone-100 flex items-center justify-center text-2xl mx-auto">
                        ✨
                    </div>
                    <h4 class="text-sm font-bold text-stone-800">Belum Ada Foto dari Tamu</h4>
                    <p class="text-xs text-stone-500 max-w-sm mx-auto leading-relaxed">
                        Cetak QR Standee dan letakkan di meja tamu agar para undangan dapat berfoto dan mengirimkan kenangan manis mereka di sini.
                    </p>
                    <div class="pt-2">
                        <button type="button" @click="qrStandeeModalOpen = true" class="px-4 py-2 bg-stone-900 text-white rounded-xl text-xs font-bold hover:bg-stone-800 cursor-pointer">
                            🖨️ Lihat &amp; Cetak QR Meja
                        </button>
                    </div>
                </div>
            @else
                <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-4">
                    @foreach($photos as $photo)
                        <div class="bg-white border border-stone-200/80 rounded-2xl overflow-hidden shadow-2xs flex flex-col group transition-all hover:border-stone-400">
                            
                            {{-- Photo Thumbnail with preview trigger --}}
                            <div class="relative aspect-square bg-stone-100 cursor-pointer overflow-hidden"
                                 @click="selectedPhoto = {{ $photo->toJson() }}; previewPhotoModalOpen = true">
                                <img src="{{ $photo->photo_url }}" alt="{{ $photo->guest_name }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300" loading="lazy">
                                
                                @if(!$photo->is_approved)
                                    <div class="absolute inset-0 bg-stone-950/60 flex items-center justify-center text-white text-[10px] font-bold uppercase tracking-wider">
                                        Disembunyikan
                                    </div>
                                @endif

                                <div class="absolute bottom-1.5 right-1.5 px-2 py-0.5 rounded-md bg-stone-950/70 text-white text-[9px] font-mono">
                                    {{ $photo->created_at->format('H:i') }}
                                </div>
                            </div>

                            {{-- Guest Info & Caption --}}
                            <div class="p-3 flex-1 flex flex-col justify-between space-y-2">
                                <div>
                                    <h4 class="text-xs font-bold text-stone-900 truncate" title="{{ $photo->guest_name }}">
                                        {{ $photo->guest_name }}
                                    </h4>
                                    @if($photo->caption)
                                        <p class="text-[11px] text-stone-500 line-clamp-2 mt-0.5 italic leading-snug">
                                            "{{ $photo->caption }}"
                                        </p>
                                    @endif
                                </div>

                                {{-- Moderation Actions --}}
                                <div class="pt-2 border-t border-stone-100 flex items-center justify-between text-xs">
                                    <form method="POST" action="{{ route('couple.photobooth.photos.toggle', [$couple, $photo]) }}">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="text-[11px] font-semibold {{ $photo->is_approved ? 'text-stone-500 hover:text-stone-800' : 'text-emerald-600 hover:text-emerald-700' }} cursor-pointer">
                                            {{ $photo->is_approved ? 'Sembunyikan' : 'Tampilkan' }}
                                        </button>
                                    </form>

                                    <form method="POST" action="{{ route('couple.photobooth.photos.destroy', [$couple, $photo]) }}"
                                          onsubmit="return confirm('Hapus foto ini secara permanen?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-[11px] text-rose-500 hover:text-rose-700 font-semibold cursor-pointer">
                                            🗑️
                                        </button>
                                    </form>
                                </div>
                            </div>

                        </div>
                    @endforeach
                </div>

                {{-- Pagination --}}
                <div class="pt-4">
                    {{ $photos->links() }}
                </div>
            @endif
        </div>

    @endif

    {{-- MODAL 1: Upload Custom Twibbon Frame --}}
    <div x-show="uploadFrameModalOpen"
         x-cloak
         @keydown.escape.window="uploadFrameModalOpen = false"
         class="fixed inset-0 z-50 overflow-y-auto flex items-center justify-center p-4 bg-stone-950/80 backdrop-blur-sm"
         style="display: none;">
        
        <div x-show="uploadFrameModalOpen"
             x-transition:enter="ease-out duration-300"
             x-transition:enter-start="opacity-0 scale-95"
             x-transition:enter-end="opacity-100 scale-100"
             x-transition:leave="ease-in duration-200"
             x-transition:leave-start="opacity-100 scale-100"
             x-transition:leave-end="opacity-0 scale-95"
             @click.stop
             class="bg-white rounded-3xl border border-stone-200 shadow-2xl w-full max-w-md overflow-hidden text-left p-6 space-y-4">
            
            <div class="flex items-center justify-between">
                <h3 class="text-base font-bold text-stone-900 flex items-center gap-2">
                    <span>🖼️</span> Unggah Bingkai Twibbon Kustom
                </h3>
                <button @click="uploadFrameModalOpen = false" type="button" class="text-stone-400 hover:text-stone-700 p-1">✕</button>
            </div>

            <form method="POST" action="{{ route('couple.photobooth.frames.store', $couple) }}" enctype="multipart/form-data" class="space-y-4 text-xs">
                @csrf

                <div>
                    <label class="block font-semibold text-stone-700 mb-1">
                        Nama Bingkai *
                    </label>
                    <input type="text"
                           name="name"
                           required
                           placeholder="Contoh: Gold Elegant / #BudiAni2026 Floral"
                           class="w-full text-xs bg-stone-50 border border-stone-200 rounded-xl px-3.5 py-2.5 focus:bg-white focus:outline-none focus:border-stone-900 transition-colors">
                </div>

                <div>
                    <label class="block font-semibold text-stone-700 mb-1">
                        Rasio Ukuran *
                    </label>
                    <select name="aspect_ratio" class="w-full text-xs bg-stone-50 border border-stone-200 rounded-xl px-3.5 py-2.5 focus:bg-white focus:outline-none focus:border-stone-900">
                        <option value="1:1">1:1 (Persegi / Square - Standar)</option>
                        <option value="4:5">4:5 (Portrait Feed Instagram)</option>
                        <option value="9:16">9:16 (Instagram Story / Fullscreen Mobile)</option>
                    </select>
                </div>

                <div>
                    <label class="block font-semibold text-stone-700 mb-1">
                        File Desain PNG Transparan *
                    </label>
                    <input type="file"
                           name="frame"
                           accept="image/png"
                           required
                           class="w-full text-xs bg-stone-50 border border-stone-200 rounded-xl px-3 py-2 text-stone-600 focus:outline-none">
                    <p class="text-[10px] text-stone-500 mt-1 leading-relaxed">
                        ⚠️ <strong>Penting:</strong> Gunakan format <strong>PNG transparan</strong> agar wajah tamu terlihat di tengah bingkai. Resolusi yang disarankan min. 1080x1080 px (Maks. 5MB).
                    </p>
                </div>

                <div class="pt-2 flex items-center justify-end gap-2">
                    <button type="button" @click="uploadFrameModalOpen = false" class="px-4 py-2.5 bg-stone-100 hover:bg-stone-200 text-stone-700 rounded-xl font-semibold transition-colors cursor-pointer">
                        Batal
                    </button>
                    <button type="submit" class="px-5 py-2.5 bg-stone-900 hover:bg-stone-800 text-white rounded-xl font-bold uppercase tracking-wider transition-colors cursor-pointer shadow-2xs">
                        Unggah Frame
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- MODAL 2: QR Standee Card for Dinner Tables (Print-Ready) --}}
    <div x-show="qrStandeeModalOpen"
         x-cloak
         @keydown.escape.window="qrStandeeModalOpen = false"
         class="fixed inset-0 z-50 overflow-y-auto flex items-center justify-center p-4 bg-stone-950/80 backdrop-blur-sm no-print"
         style="display: none;">
        
        <div x-show="qrStandeeModalOpen"
             x-transition:enter="ease-out duration-300"
             x-transition:enter-start="opacity-0 scale-95"
             x-transition:enter-end="opacity-100 scale-100"
             x-transition:leave="ease-in duration-200"
             x-transition:leave-start="opacity-100 scale-100"
             x-transition:leave-end="opacity-0 scale-95"
             @click.stop
             class="bg-white rounded-3xl border border-stone-200 shadow-2xl w-full max-w-sm overflow-hidden text-center p-6 space-y-4">
            
            <div class="flex items-center justify-between no-print">
                <h3 class="text-sm font-bold text-stone-900">🖨️ QR Standee Meja Tamu</h3>
                <button @click="qrStandeeModalOpen = false" type="button" class="text-stone-400 hover:text-stone-700 p-1">✕</button>
            </div>

            {{-- Printable Card Preview --}}
            <div id="printable-standee-container">
                <div id="printable-standee" class="p-6 rounded-2xl bg-gradient-to-b from-stone-900 to-stone-950 text-white border border-stone-800 shadow-lg space-y-3">
                    <span class="text-xs uppercase tracking-[0.3em] text-amber-400 font-mono font-bold block">
                        Virtual Photo Booth
                    </span>
                    <h2 class="text-xl font-serif text-white font-semibold">
                        {{ $couple->bride_nickname ?? $couple->bride_name }} &amp; {{ $couple->groom_nickname ?? $couple->groom_name }}
                    </h2>
                    
                    {{-- QR Code Image --}}
                    <div class="w-44 h-44 bg-white rounded-2xl p-2.5 mx-auto shadow-md flex items-center justify-center">
                        <img src="https://api.qrserver.com/v1/create-qr-code/?size=300x300&data={{ urlencode($studioUrl) }}&margin=4"
                             alt="QR Code Photobooth"
                             class="w-full h-full object-contain">
                    </div>

                    <div class="space-y-1 pt-1">
                        <p class="text-xs font-semibold text-stone-200">
                            Scan untuk Berfoto dengan Filter &amp; Twibbon Spesial!
                        </p>
                        <p class="text-[10px] text-stone-400">
                            Bagikan ke Instagram Story &amp; kirim ke pengantin
                        </p>
                    </div>
                </div>
            </div>

            {{-- Modal Action Buttons (hidden during print) --}}
            <div class="pt-2 grid grid-cols-2 gap-2 no-print">
                <button type="button"
                        onclick="downloadStandeePng()"
                        class="py-2.5 px-3 bg-white hover:bg-stone-50 text-stone-800 border border-stone-300 font-bold rounded-xl text-xs flex items-center justify-center gap-1.5 transition-colors cursor-pointer shadow-2xs">
                    <span>📥</span>
                    <span>Unduh PNG</span>
                </button>

                <button type="button"
                        onclick="window.print()"
                        class="py-2.5 px-3 bg-stone-900 hover:bg-stone-800 text-white font-bold rounded-xl text-xs uppercase tracking-wider flex items-center justify-center gap-1.5 transition-colors cursor-pointer shadow-2xs">
                    <span>🖨️</span>
                    <span>Cetak</span>
                </button>
            </div>
        </div>
    </div>

    {{-- PRINT STYLES & STAND-ALONE CANVAS DOWNLOAD SCRIPT --}}
    <style>
        @media print {
            body * {
                visibility: hidden !important;
            }
            #printable-standee-container, #printable-standee-container * {
                visibility: visible !important;
            }
            #printable-standee-container {
                position: fixed !important;
                left: 50% !important;
                top: 50% !important;
                transform: translate(-50%, -50%) !important;
                width: 360px !important;
                max-width: 100% !important;
                margin: 0 !important;
                padding: 0 !important;
                box-shadow: none !important;
                border: none !important;
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }
            .no-print {
                display: none !important;
            }
        }
    </style>

    <script>
        async function downloadStandeePng() {
            const canvas = document.createElement('canvas');
            const ctx = canvas.getContext('2d');
            canvas.width = 800;
            canvas.height = 1050;

            // 1. Dark Luxury Gradient Background
            const grad = ctx.createLinearGradient(0, 0, 0, canvas.height);
            grad.addColorStop(0, '#1c1917');
            grad.addColorStop(1, '#0c0a09');
            ctx.fillStyle = grad;
            ctx.fillRect(0, 0, canvas.width, canvas.height);

            // 2. Gold Border
            ctx.strokeStyle = '#f59e0b';
            ctx.lineWidth = 14;
            ctx.strokeRect(20, 20, canvas.width - 40, canvas.height - 40);

            ctx.strokeStyle = 'rgba(251, 191, 36, 0.35)';
            ctx.lineWidth = 2;
            ctx.strokeRect(34, 34, canvas.width - 68, canvas.height - 68);

            // 3. Header Texts
            ctx.textAlign = 'center';
            ctx.fillStyle = '#fbbf24';
            ctx.font = 'bold 22px monospace';
            ctx.fillText('VIRTUAL PHOTO BOOTH', 400, 110);

            ctx.fillStyle = '#ffffff';
            ctx.font = 'bold 44px serif';
            ctx.fillText('{{ addslashes($couple->bride_nickname ?? $couple->bride_name) }} & {{ addslashes($couple->groom_nickname ?? $couple->groom_name) }}', 400, 175);

            ctx.strokeStyle = '#f59e0b';
            ctx.lineWidth = 3;
            ctx.beginPath();
            ctx.moveTo(300, 210);
            ctx.lineTo(500, 210);
            ctx.stroke();

            // 4. White Card for QR Code
            ctx.fillStyle = '#ffffff';
            ctx.beginPath();
            ctx.roundRect(175, 260, 450, 450, 28);
            ctx.fill();

            const qrImg = new Image();
            qrImg.crossOrigin = 'anonymous';
            await new Promise((resolve) => {
                qrImg.onload = () => {
                    ctx.drawImage(qrImg, 200, 285, 400, 400);
                    resolve();
                };
                qrImg.onerror = () => resolve();
                qrImg.src = 'https://api.qrserver.com/v1/create-qr-code/?size=400x400&data={{ urlencode($studioUrl) }}&margin=4';
            });

            // 5. Instructions
            ctx.fillStyle = '#fde68a';
            ctx.font = 'bold 24px sans-serif';
            ctx.fillText('Scan untuk Berfoto & Twibbon Spesial!', 400, 780);

            ctx.fillStyle = '#a8a29e';
            ctx.font = '19px sans-serif';
            ctx.fillText('Buka kamera smartphone, scan QR Code di atas,', 400, 830);
            ctx.fillText('dan bagikan foto kenangan Anda!', 400, 865);

            ctx.fillStyle = '#78716c';
            ctx.font = '15px monospace';
            ctx.fillText('{{ config("app.name", "NikahYuk") }} • Digital Wedding Photobooth', 400, 970);

            canvas.toBlob((blob) => {
                if (!blob) return;
                const url = URL.createObjectURL(blob);
                const a = document.createElement('a');
                a.download = 'Standee-Photobooth-{{ $couple->slug }}.png';
                a.href = url;
                a.click();
                URL.revokeObjectURL(url);
            }, 'image/png');
        }
    </script>

    {{-- MODAL 3: Zoom Photo Preview --}}
    <div x-show="previewPhotoModalOpen"
         x-cloak
         @keydown.escape.window="previewPhotoModalOpen = false"
         class="fixed inset-0 z-50 overflow-y-auto flex items-center justify-center p-4 bg-stone-950/90 backdrop-blur-md"
         style="display: none;">
        
        <div x-show="previewPhotoModalOpen"
             @click.stop
             class="bg-white rounded-3xl border border-stone-200 shadow-2xl w-full max-w-lg overflow-hidden text-left p-6 space-y-4">
            
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="text-sm font-bold text-stone-900" x-text="selectedPhoto?.guest_name"></h3>
                    <p class="text-[11px] text-stone-500" x-text="selectedPhoto ? new Date(selectedPhoto.created_at).toLocaleString('id-ID') : ''"></p>
                </div>
                <button @click="previewPhotoModalOpen = false" type="button" class="text-stone-400 hover:text-stone-700 p-1">✕</button>
            </div>

            <template x-if="selectedPhoto">
                <div class="space-y-3">
                    <div class="w-full aspect-square bg-stone-100 rounded-2xl overflow-hidden border border-stone-200">
                        <img :src="selectedPhoto.photo_url || (selectedPhoto.photo_path ? '/storage/' + selectedPhoto.photo_path : '')" class="w-full h-full object-contain">
                    </div>

                    <template x-if="selectedPhoto.caption">
                        <p class="text-xs text-stone-700 italic bg-stone-50 p-3 rounded-xl border border-stone-200" x-text="'“' + selectedPhoto.caption + '”'"></p>
                    </template>
                </div>
            </template>
        </div>
    </div>

</div>

@endsection
