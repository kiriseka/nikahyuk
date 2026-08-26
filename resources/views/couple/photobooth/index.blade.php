@extends('couple.layouts.dashboard')
@section('title', 'Virtual Photobooth & Twibbon Studio')

@section('dashboard-content')

<div class="space-y-6" x-data="{
    uploadFrameModalOpen: false,
    qrStandeeModalOpen: false,
    previewPhotoModalOpen: false,
    testFrameModalOpen: false,
    selectedPhoto: null,
    selectedTestFrame: null,
    photoFilter: 'all',
    copiedLink: false,
    standeeTheme: 'luxury-gold',
    copyStudioLink() {
        navigator.clipboard.writeText('{{ $studioUrl }}');
        this.copiedLink = true;
        setTimeout(() => this.copiedLink = false, 2500);
    }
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
                Sediakan bingkai twibbon digital pernikahan agar tamu dapat berfoto selfie dengan filter &amp; rasio sempurna (1:1, 4:5, 9:16) di smartphone mereka.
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
                    <div class="flex items-center gap-2 mt-0.5">
                        <a href="{{ $studioUrl }}" target="_blank" class="text-xs font-bold text-amber-700 hover:underline flex items-center gap-1">
                            <span>/photobooth</span>
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                        </a>
                        <button type="button" @click="copyStudioLink()" class="px-2 py-0.5 rounded bg-stone-100 hover:bg-stone-200 text-stone-700 text-[10px] font-semibold transition-colors cursor-pointer">
                            <span x-text="copiedLink ? '✓ Disalin' : 'Salin'"></span>
                        </button>
                    </div>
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
                        Unggah gambar bingkai transparan format PNG dengan pilihan rasio 1:1 (Persegi), 4:5 (Portrait), atau 9:16 (Story).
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

            {{-- Aspect Ratio Guidelines Box --}}
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 p-3.5 bg-stone-50/70 rounded-2xl border border-stone-200/80 text-xs">
                <div class="flex items-start gap-2.5">
                    <span class="px-2 py-0.5 rounded-md bg-stone-900 text-white font-mono text-[10px] font-bold">1:1</span>
                    <div>
                        <strong class="text-stone-900 block text-[11px]">Square Feed (1080 x 1080)</strong>
                        <span class="text-[10px] text-stone-500">Standar umum, cocok untuk feed IG &amp; cetak square.</span>
                    </div>
                </div>
                <div class="flex items-start gap-2.5">
                    <span class="px-2 py-0.5 rounded-md bg-amber-500 text-stone-950 font-mono text-[10px] font-bold">4:5</span>
                    <div>
                        <strong class="text-stone-900 block text-[11px]">Portrait Feed (1080 x 1350)</strong>
                        <span class="text-[10px] text-stone-500">Tampilan vertikal ideal di feed Instagram &amp; photobooth strip.</span>
                    </div>
                </div>
                <div class="flex items-start gap-2.5">
                    <span class="px-2 py-0.5 rounded-md bg-rose-500 text-white font-mono text-[10px] font-bold">9:16</span>
                    <div>
                        <strong class="text-stone-900 block text-[11px]">Story Fullscreen (1080 x 1920)</strong>
                        <span class="text-[10px] text-stone-500">Pas penuh di layar smartphone &amp; Instagram Stories / TikTok.</span>
                    </div>
                </div>
            </div>

            @if($frames->isEmpty())
                <div class="py-10 text-center bg-stone-50/60 rounded-2xl border border-dashed border-stone-200 space-y-2">
                    <p class="text-xs font-semibold text-stone-700">Belum ada bingkai kustom yang diunggah.</p>
                    <p class="text-[11px] text-stone-500 max-w-sm mx-auto">
                        Studio photobooth tamu saat ini aktif dengan 3 preset template elegan (Gold Luxury, Modern Minimalist, dan Retro Polaroid).
                    </p>
                    <div class="pt-2">
                        <button type="button"
                                @click="uploadFrameModalOpen = true"
                                class="px-4 py-2 bg-stone-900 text-white rounded-xl text-xs font-bold hover:bg-stone-800 cursor-pointer shadow-2xs">
                            + Unggah Twibbon Kustom Pertama
                        </button>
                    </div>
                </div>
            @else
                <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-4">
                    @foreach($frames as $frame)
                        <div class="bg-white border border-stone-200 rounded-2xl p-3 flex flex-col items-center text-center space-y-2.5 relative group shadow-2xs hover:border-amber-400 transition-all">
                            
                            {{-- Dynamic Aspect Ratio Preview Box --}}
                            @php
                                $aspectClass = match($frame->aspect_ratio) {
                                    '4:5' => 'aspect-[4/5]',
                                    '9:16' => 'aspect-[9/16]',
                                    default => 'aspect-square'
                                };
                            @endphp
                            <div class="w-full {{ $aspectClass }} max-h-48 rounded-xl bg-stone-900/5 border border-stone-200 flex items-center justify-center p-2 relative overflow-hidden">
                                {{-- Checkered transparency pattern --}}
                                <div class="absolute inset-0 opacity-15 bg-[radial-gradient(#000_1px,transparent_1px)] [background-size:8px_8px]"></div>
                                <img src="{{ $frame->frame_url }}" alt="{{ $frame->name }}" class="w-full h-full object-contain relative z-10">
                                
                                @if(!$frame->is_active)
                                    <div class="absolute inset-0 bg-stone-950/60 z-20 flex items-center justify-center text-white text-[10px] font-bold uppercase tracking-wider">
                                        Nonaktif
                                    </div>
                                @endif
                            </div>

                            <div class="w-full text-left">
                                <div class="flex items-center justify-between gap-1">
                                    <h4 class="text-xs font-bold text-stone-900 truncate" title="{{ $frame->name }}">{{ $frame->name }}</h4>
                                    <span class="px-1.5 py-0.5 rounded text-[9px] font-mono font-bold shrink-0 {{ $frame->aspect_ratio === '9:16' ? 'bg-rose-100 text-rose-800' : ($frame->aspect_ratio === '4:5' ? 'bg-amber-100 text-amber-800' : 'bg-stone-100 text-stone-800') }}">
                                        {{ $frame->aspect_ratio }}
                                    </span>
                                </div>
                            </div>

                            {{-- Frame Actions Toolbar --}}
                            <div class="w-full pt-2 border-t border-stone-100 flex items-center justify-between text-xs gap-1">
                                <form method="POST" action="{{ route('couple.photobooth.frames.toggle', [$couple, $frame]) }}">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="text-[11px] font-semibold {{ $frame->is_active ? 'text-emerald-700 hover:text-emerald-800' : 'text-stone-400 hover:text-stone-600' }} cursor-pointer" title="{{ $frame->is_active ? 'Nonaktifkan frame' : 'Aktifkan frame' }}">
                                        {{ $frame->is_active ? '✓ Aktif' : 'Off' }}
                                    </button>
                                </form>

                                <button type="button"
                                        @click="selectedTestFrame = {{ $frame->toJson() }}; testFrameModalOpen = true"
                                        class="text-[11px] text-stone-600 hover:text-amber-700 font-semibold cursor-pointer" title="Uji Twibbon dengan Foto">
                                    🔍 Uji
                                </button>

                                <form method="POST" action="{{ route('couple.photobooth.frames.destroy', [$couple, $frame]) }}"
                                      onsubmit="return confirm('Hapus bingkai twibbon ini?')" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-[11px] text-rose-600 hover:text-rose-800 font-semibold cursor-pointer" title="Hapus Frame">
                                        🗑️
                                    </button>
                                </form>
                            </div>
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
                <div class="flex items-center gap-1.5 text-xs">
                    <button type="button" @click="photoFilter = 'all'"
                            :class="photoFilter === 'all' ? 'bg-stone-900 text-white font-bold' : 'bg-stone-100 text-stone-600 hover:bg-stone-200'"
                            class="px-2.5 py-1 rounded-lg transition-colors cursor-pointer">
                        Semua ({{ $photosCount }})
                    </button>
                    <button type="button" @click="photoFilter = 'approved'"
                            :class="photoFilter === 'approved' ? 'bg-emerald-700 text-white font-bold' : 'bg-stone-100 text-stone-600 hover:bg-stone-200'"
                            class="px-2.5 py-1 rounded-lg transition-colors cursor-pointer">
                        Tampil ({{ $photos->where('is_approved', true)->count() }})
                    </button>
                    <button type="button" @click="photoFilter = 'hidden'"
                            :class="photoFilter === 'hidden' ? 'bg-rose-700 text-white font-bold' : 'bg-stone-100 text-stone-600 hover:bg-stone-200'"
                            class="px-2.5 py-1 rounded-lg transition-colors cursor-pointer">
                        Disembunyikan ({{ $photos->where('is_approved', false)->count() }})
                    </button>
                </div>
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
                        <button type="button" @click="qrStandeeModalOpen = true" class="px-4 py-2 bg-stone-900 text-white rounded-xl text-xs font-bold hover:bg-stone-800 cursor-pointer shadow-2xs">
                            🖨️ Lihat &amp; Cetak QR Meja
                        </button>
                    </div>
                </div>
            @else
                <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-4">
                    @foreach($photos as $photo)
                        <div class="bg-white border border-stone-200/80 rounded-2xl overflow-hidden shadow-2xs flex flex-col group transition-all hover:border-stone-400"
                             x-show="photoFilter === 'all' || (photoFilter === 'approved' && {{ $photo->is_approved ? 'true' : 'false' }}) || (photoFilter === 'hidden' && !{{ $photo->is_approved ? 'true' : 'false' }})">
                            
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

    {{-- MODAL 1: Upload Custom Twibbon Frame with Live Simulator --}}
    <div x-show="uploadFrameModalOpen"
         x-cloak
         x-data="{
             previewDataUrl: null,
             detectedWidth: 0,
             detectedHeight: 0,
             detectedRatio: '',
             selectedRatio: '1:1',
             samplePhotoIndex: 0,
             samplePhotos: [
                 'https://images.unsplash.com/photo-1519741497674-611481863552?auto=format&fit=crop&w=800&q=80',
                 'https://images.unsplash.com/photo-1583939003579-730e3918a45a?auto=format&fit=crop&w=800&q=80',
                 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=800&q=80'
             ],
             handleFileChange(e) {
                 const file = e.target.files[0];
                 if (!file) return;
                 if (file.type !== 'image/png') {
                     alert('Mohon pilih file format PNG transparan.');
                     return;
                 }
                 const reader = new FileReader();
                 reader.onload = (event) => {
                     this.previewDataUrl = event.target.result;
                     const img = new Image();
                     img.onload = () => {
                         this.detectedWidth = img.naturalWidth;
                         this.detectedHeight = img.naturalHeight;
                         const aspect = img.naturalWidth / img.naturalHeight;
                         if (Math.abs(aspect - 1.0) < 0.08) {
                             this.detectedRatio = '1:1 (Square)';
                             this.selectedRatio = '1:1';
                         } else if (Math.abs(aspect - 0.8) < 0.08) {
                             this.detectedRatio = '4:5 (Portrait)';
                             this.selectedRatio = '4:5';
                         } else if (Math.abs(aspect - 0.5625) < 0.08) {
                             this.detectedRatio = '9:16 (Story)';
                             this.selectedRatio = '9:16';
                         } else {
                             this.detectedRatio = `${img.naturalWidth} x ${img.naturalHeight} px`;
                         }
                     };
                     img.src = event.target.result;
                 };
                 reader.readAsDataURL(file);
             }
         }"
         @keydown.escape.window="uploadFrameModalOpen = false"
         class="fixed inset-0 z-50 overflow-y-auto flex items-center justify-center p-3 sm:p-4 bg-stone-950/80 backdrop-blur-sm"
         style="display: none;">
        
        <div x-show="uploadFrameModalOpen"
             x-transition:enter="ease-out duration-300"
             x-transition:enter-start="opacity-0 scale-95"
             x-transition:enter-end="opacity-100 scale-100"
             x-transition:leave="ease-in duration-200"
             x-transition:leave-start="opacity-100 scale-100"
             x-transition:leave-end="opacity-0 scale-95"
             @click.stop
             class="bg-white rounded-3xl border border-stone-200 shadow-2xl w-full max-w-2xl overflow-hidden text-left p-5 sm:p-6 space-y-4">
            
            <div class="flex items-center justify-between border-b border-stone-100 pb-3">
                <div>
                    <h3 class="text-base font-bold text-stone-900 flex items-center gap-2">
                        <span>🖼️</span> Unggah Bingkai Twibbon Kustom
                    </h3>
                    <p class="text-[11px] text-stone-500">Uji pratinjau twibbon Anda secara live sebelum disimpan.</p>
                </div>
                <button @click="uploadFrameModalOpen = false" type="button" class="text-stone-400 hover:text-stone-700 p-1 text-lg">✕</button>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5 items-start">
                
                {{-- Left: Upload Form --}}
                <form method="POST" action="{{ route('couple.photobooth.frames.store', $couple) }}" enctype="multipart/form-data" class="space-y-3.5 text-xs">
                    @csrf

                    <div>
                        <label class="block font-semibold text-stone-700 mb-1">
                            Nama Bingkai Twibbon *
                        </label>
                        <input type="text"
                               name="name"
                               required
                               placeholder="Contoh: Gold Elegant / #BudiAni2026"
                               class="w-full text-xs bg-stone-50 border border-stone-200 rounded-xl px-3.5 py-2.5 focus:bg-white focus:outline-none focus:border-stone-900 transition-colors">
                    </div>

                    <div>
                        <label class="block font-semibold text-stone-700 mb-1">
                            Rasio Ukuran Frame *
                        </label>
                        <div class="grid grid-cols-3 gap-2">
                            <label class="flex flex-col items-center justify-center p-2 rounded-xl border cursor-pointer transition-all text-center"
                                   :class="selectedRatio === '1:1' ? 'border-amber-500 bg-amber-50/50 text-amber-900 font-bold' : 'border-stone-200 bg-stone-50 text-stone-600'">
                                <input type="radio" name="aspect_ratio" value="1:1" x-model="selectedRatio" class="hidden">
                                <span class="text-xs font-mono">1:1</span>
                                <span class="text-[9px] font-normal text-stone-500">Square</span>
                            </label>

                            <label class="flex flex-col items-center justify-center p-2 rounded-xl border cursor-pointer transition-all text-center"
                                   :class="selectedRatio === '4:5' ? 'border-amber-500 bg-amber-50/50 text-amber-900 font-bold' : 'border-stone-200 bg-stone-50 text-stone-600'">
                                <input type="radio" name="aspect_ratio" value="4:5" x-model="selectedRatio" class="hidden">
                                <span class="text-xs font-mono">4:5</span>
                                <span class="text-[9px] font-normal text-stone-500">Portrait</span>
                            </label>

                            <label class="flex flex-col items-center justify-center p-2 rounded-xl border cursor-pointer transition-all text-center"
                                   :class="selectedRatio === '9:16' ? 'border-amber-500 bg-amber-50/50 text-amber-900 font-bold' : 'border-stone-200 bg-stone-50 text-stone-600'">
                                <input type="radio" name="aspect_ratio" value="9:16" x-model="selectedRatio" class="hidden">
                                <span class="text-xs font-mono">9:16</span>
                                <span class="text-[9px] font-normal text-stone-500">Story</span>
                            </label>
                        </div>
                    </div>

                    <div>
                        <label class="block font-semibold text-stone-700 mb-1">
                            Pilih File PNG Transparan *
                        </label>
                        <input type="file"
                               name="frame"
                               accept="image/png"
                               required
                               @change="handleFileChange($event)"
                               class="w-full text-xs bg-stone-50 border border-stone-200 rounded-xl px-3 py-2 text-stone-600 focus:outline-none file:mr-2 file:py-1 file:px-2.5 file:rounded-lg file:border-0 file:text-[11px] file:font-semibold file:bg-stone-900 file:text-white hover:file:bg-stone-800">
                        
                        {{-- Auto-detection dimensions badge --}}
                        <div x-show="previewDataUrl" class="mt-2 p-2 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-800 text-[10px] space-y-0.5" style="display: none;">
                            <div class="font-bold flex items-center gap-1">
                                <span>✓ Terdeteksi:</span>
                                <span x-text="detectedWidth + ' × ' + detectedHeight + ' px'"></span>
                            </div>
                            <div class="text-emerald-700">
                                Rekomendasi Rasio: <strong x-text="detectedRatio"></strong>
                            </div>
                        </div>

                        <p class="text-[10px] text-stone-500 mt-1.5 leading-relaxed">
                            ⚠️ Gunakan format <strong>PNG transparan</strong> agar wajah tamu terlihat di lubang bingkai.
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

                {{-- Right: Live Simulator Preview --}}
                <div class="bg-stone-50 rounded-2xl p-3 border border-stone-200 flex flex-col items-center justify-center space-y-2">
                    <div class="w-full flex items-center justify-between text-[11px] font-semibold text-stone-600">
                        <span>Simulator Tampilan Tamu:</span>
                        <button type="button" @click="samplePhotoIndex = (samplePhotoIndex + 1) % samplePhotos.length" class="text-amber-700 hover:underline text-[10px] cursor-pointer">
                            🔄 Ganti Foto Contoh
                        </button>
                    </div>

                    <div class="w-full max-w-[210px] rounded-2xl overflow-hidden shadow-md border border-stone-300 relative bg-stone-900 flex items-center justify-center transition-all duration-300"
                         :style="'aspect-ratio: ' + (selectedRatio === '4:5' ? '4/5' : (selectedRatio === '9:16' ? '9/16' : '1/1'))">
                        
                        {{-- Sample Photo Background --}}
                        <img :src="samplePhotos[samplePhotoIndex]" alt="Sample Photo" class="absolute inset-0 w-full h-full object-cover">

                        {{-- Uploaded Twibbon Preview Overlay --}}
                        <template x-if="previewDataUrl">
                            <img :src="previewDataUrl" alt="Twibbon Preview" class="absolute inset-0 w-full h-full object-contain pointer-events-none z-10">
                        </template>

                        <template x-if="!previewDataUrl">
                            <div class="absolute inset-0 border-4 border-dashed border-white/60 rounded-2xl flex flex-col items-center justify-center p-3 text-center text-white bg-black/40 backdrop-blur-2xs pointer-events-none z-10">
                                <span class="text-2xl">🖼️</span>
                                <span class="text-[10px] font-bold mt-1">Pilih File PNG</span>
                                <span class="text-[8px] text-stone-300">Pratinjau otomatis tampil di sini</span>
                            </div>
                        </template>
                    </div>

                    <p class="text-[10px] text-stone-400 text-center font-mono" x-text="'Rasio Simulator: ' + selectedRatio"></p>
                </div>

            </div>

        </div>
    </div>

    {{-- MODAL 2: Test Frame Simulator Modal --}}
    <div x-show="testFrameModalOpen"
         x-cloak
         x-data="{
             sampleIdx: 0,
             sampleList: [
                 'https://images.unsplash.com/photo-1519741497674-611481863552?auto=format&fit=crop&w=800&q=80',
                 'https://images.unsplash.com/photo-1583939003579-730e3918a45a?auto=format&fit=crop&w=800&q=80',
                 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=800&q=80'
             ]
         }"
         @keydown.escape.window="testFrameModalOpen = false"
         class="fixed inset-0 z-50 overflow-y-auto flex items-center justify-center p-4 bg-stone-950/85 backdrop-blur-sm"
         style="display: none;">
        
        <div x-show="testFrameModalOpen"
             @click.stop
             class="bg-white rounded-3xl border border-stone-200 shadow-2xl w-full max-w-sm overflow-hidden text-center p-5 space-y-4">
            
            <div class="flex items-center justify-between border-b border-stone-100 pb-2.5">
                <div class="text-left">
                    <h3 class="text-xs font-bold text-stone-900 truncate" x-text="selectedTestFrame?.name"></h3>
                    <span class="text-[10px] text-stone-500 font-mono" x-text="'Rasio: ' + selectedTestFrame?.aspect_ratio"></span>
                </div>
                <button @click="testFrameModalOpen = false" type="button" class="text-stone-400 hover:text-stone-700 p-1">✕</button>
            </div>

            <template x-if="selectedTestFrame">
                <div class="space-y-3">
                    <div class="w-full max-w-[240px] mx-auto rounded-2xl overflow-hidden shadow-xl border border-stone-300 relative bg-stone-950 flex items-center justify-center transition-all duration-300"
                         :style="'aspect-ratio: ' + (selectedTestFrame.aspect_ratio === '4:5' ? '4/5' : (selectedTestFrame.aspect_ratio === '9:16' ? '9/16' : '1/1'))">
                        
                        <img :src="sampleList[sampleIdx]" alt="Sample Photo" class="absolute inset-0 w-full h-full object-cover">
                        <img :src="selectedTestFrame.frame_url || '/storage/' + selectedTestFrame.frame_path" alt="Frame" class="absolute inset-0 w-full h-full object-contain pointer-events-none z-10">
                    </div>

                    <button type="button" @click="sampleIdx = (sampleIdx + 1) % sampleList.length" class="text-xs font-semibold text-amber-800 hover:underline cursor-pointer">
                        🔄 Ganti Foto Contoh
                    </button>
                </div>
            </template>
        </div>
    </div>

    {{-- MODAL 3: QR Standee Card for Dinner Tables (Print-Ready & Customizable) --}}
    <div x-show="qrStandeeModalOpen"
         x-cloak
         @keydown.escape.window="qrStandeeModalOpen = false"
         class="fixed inset-0 z-50 overflow-y-auto flex items-center justify-center p-4 bg-stone-950/85 backdrop-blur-sm no-print"
         style="display: none;">
        
        <div x-show="qrStandeeModalOpen"
             x-transition:enter="ease-out duration-300"
             x-transition:enter-start="opacity-0 scale-95"
             x-transition:enter-end="opacity-100 scale-100"
             x-transition:leave="ease-in duration-200"
             x-transition:leave-start="opacity-100 scale-100"
             x-transition:leave-end="opacity-0 scale-95"
             @click.stop
             class="bg-white rounded-3xl border border-stone-200 shadow-2xl w-full max-w-sm overflow-hidden text-center p-5 space-y-3.5">
            
            <div class="flex items-center justify-between no-print border-b border-stone-100 pb-2">
                <div class="text-left">
                    <h3 class="text-sm font-bold text-stone-900">🖨️ QR Standee Meja Tamu</h3>
                    <p class="text-[10px] text-stone-500">Cetak &amp; letakkan di meja makan tamu</p>
                </div>
                <button @click="qrStandeeModalOpen = false" type="button" class="text-stone-400 hover:text-stone-700 p-1">✕</button>
            </div>

            {{-- Theme Selector Pills --}}
            <div class="flex items-center justify-center gap-1.5 no-print text-[10px]">
                <button type="button"
                        @click="standeeTheme = 'luxury-gold'"
                        :class="standeeTheme === 'luxury-gold' ? 'bg-stone-900 text-amber-300 font-bold shadow-xs' : 'bg-stone-100 text-stone-600'"
                        class="px-2.5 py-1 rounded-full transition-all cursor-pointer">
                    🌑 Dark Luxury
                </button>
                <button type="button"
                        @click="standeeTheme = 'minimal-white'"
                        :class="standeeTheme === 'minimal-white' ? 'bg-amber-500 text-stone-950 font-bold shadow-xs' : 'bg-stone-100 text-stone-600'"
                        class="px-2.5 py-1 rounded-full transition-all cursor-pointer">
                    ⚪ Clean White
                </button>
                <button type="button"
                        @click="standeeTheme = 'rose-gold'"
                        :class="standeeTheme === 'rose-gold' ? 'bg-rose-900 text-rose-200 font-bold shadow-xs' : 'bg-stone-100 text-stone-600'"
                        class="px-2.5 py-1 rounded-full transition-all cursor-pointer">
                    🌸 Rose Gold
                </button>
            </div>

            {{-- Printable Card Preview --}}
            <div id="printable-standee-container">
                
                {{-- Theme 1: Dark Luxury Gold --}}
                <div x-show="standeeTheme === 'luxury-gold'" id="printable-standee-dark" class="p-6 rounded-2xl bg-gradient-to-b from-stone-900 to-stone-950 text-white border border-stone-800 shadow-xl space-y-3">
                    <span class="text-xs uppercase tracking-[0.3em] text-amber-400 font-mono font-bold block">
                        Virtual Photo Booth
                    </span>
                    <h2 class="text-xl font-serif text-white font-semibold" style="font-family: 'Cormorant Garamond', serif;">
                        {{ $couple->bride_nickname ?? $couple->bride_name }} &amp; {{ $couple->groom_nickname ?? $couple->groom_name }}
                    </h2>
                    
                    <div class="w-44 h-44 bg-white rounded-2xl p-2.5 mx-auto shadow-md flex items-center justify-center">
                        <img src="https://api.qrserver.com/v1/create-qr-code/?size=300x300&data={{ urlencode($studioUrl) }}&margin=4"
                             alt="QR Code Photobooth"
                             class="w-full h-full object-contain">
                    </div>

                    <div class="space-y-0.5 pt-1">
                        <p class="text-xs font-semibold text-amber-300">
                            Scan untuk Berfoto &amp; Twibbon Spesial!
                        </p>
                        <p class="text-[10px] text-stone-400">
                            Buka kamera HP &amp; bagikan momen manis Anda
                        </p>
                    </div>
                </div>

                {{-- Theme 2: Minimalist Clean White --}}
                <div x-show="standeeTheme === 'minimal-white'" id="printable-standee-white" class="p-6 rounded-2xl bg-white text-stone-900 border-2 border-stone-900 shadow-xl space-y-3" style="display: none;">
                    <span class="text-xs uppercase tracking-[0.3em] text-stone-600 font-mono font-bold block">
                        • PHOTOBOOTH DIGITAL •
                    </span>
                    <h2 class="text-xl font-serif text-stone-900 font-bold" style="font-family: 'Cormorant Garamond', serif;">
                        {{ $couple->bride_nickname ?? $couple->bride_name }} &amp; {{ $couple->groom_nickname ?? $couple->groom_name }}
                    </h2>
                    
                    <div class="w-44 h-44 bg-stone-50 border border-stone-300 rounded-2xl p-2.5 mx-auto shadow-sm flex items-center justify-center">
                        <img src="https://api.qrserver.com/v1/create-qr-code/?size=300x300&data={{ urlencode($studioUrl) }}&margin=4"
                             alt="QR Code Photobooth"
                             class="w-full h-full object-contain">
                    </div>

                    <div class="space-y-0.5 pt-1">
                        <p class="text-xs font-bold text-stone-900">
                            Arahkan Kamera HP ke QR Code
                        </p>
                        <p class="text-[10px] text-stone-500">
                            Dapatkan bingkai twibbon pernikahan eksklusif
                        </p>
                    </div>
                </div>

                {{-- Theme 3: Romantic Rose Gold --}}
                <div x-show="standeeTheme === 'rose-gold'" id="printable-standee-rose" class="p-6 rounded-2xl bg-gradient-to-b from-stone-900 via-rose-950 to-stone-950 text-white border border-rose-800 shadow-xl space-y-3" style="display: none;">
                    <span class="text-xs uppercase tracking-[0.3em] text-rose-300 font-mono font-bold block">
                        ✨ Wedding Moments ✨
                    </span>
                    <h2 class="text-xl font-serif text-rose-100 font-semibold" style="font-family: 'Cormorant Garamond', serif;">
                        {{ $couple->bride_nickname ?? $couple->bride_name }} &amp; {{ $couple->groom_nickname ?? $couple->groom_name }}
                    </h2>
                    
                    <div class="w-44 h-44 bg-white rounded-2xl p-2.5 mx-auto shadow-md flex items-center justify-center">
                        <img src="https://api.qrserver.com/v1/create-qr-code/?size=300x300&data={{ urlencode($studioUrl) }}&margin=4"
                             alt="QR Code Photobooth"
                             class="w-full h-full object-contain">
                    </div>

                    <div class="space-y-0.5 pt-1">
                        <p class="text-xs font-semibold text-rose-300">
                            Foto Bersama &amp; Simpan Kenangan
                        </p>
                        <p class="text-[10px] text-rose-200/70">
                            Kirim ucapan manis ke pengantin
                        </p>
                    </div>
                </div>

            </div>

            {{-- Modal Action Buttons (hidden during print) --}}
            <div class="pt-1 grid grid-cols-2 gap-2 no-print">
                <button type="button"
                        onclick="downloadStandeePng()"
                        class="py-2.5 px-3 bg-white hover:bg-stone-50 text-stone-800 border border-stone-300 font-bold rounded-xl text-xs flex items-center justify-center gap-1.5 transition-colors cursor-pointer shadow-2xs">
                    <span>📥</span>
                    <span>Unduh PNG (300 DPI)</span>
                </button>

                <button type="button"
                        onclick="window.print()"
                        class="py-2.5 px-3 bg-stone-900 hover:bg-stone-800 text-white font-bold rounded-xl text-xs uppercase tracking-wider flex items-center justify-center gap-1.5 transition-colors cursor-pointer shadow-2xs">
                    <span>🖨️</span>
                    <span>Cetak Standee</span>
                </button>
            </div>
        </div>
    </div>

    {{-- MODAL 4: Zoom Photo Preview Lightbox --}}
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
                <button @click="previewPhotoModalOpen = false" type="button" class="text-stone-400 hover:text-stone-700 p-1 text-base">✕</button>
            </div>

            <template x-if="selectedPhoto">
                <div class="space-y-3">
                    <div class="w-full max-h-[60vh] bg-stone-950 rounded-2xl overflow-hidden border border-stone-200 flex items-center justify-center">
                        <img :src="selectedPhoto.photo_url || (selectedPhoto.photo_path ? '/storage/' + selectedPhoto.photo_path : '')" class="w-full h-full object-contain">
                    </div>

                    <template x-if="selectedPhoto.caption">
                        <p class="text-xs text-stone-700 italic bg-stone-50 p-3 rounded-xl border border-stone-200" x-text="'“' + selectedPhoto.caption + '”'"></p>
                    </template>

                    <div class="flex justify-end pt-1">
                        <a :href="selectedPhoto.photo_url || (selectedPhoto.photo_path ? '/storage/' + selectedPhoto.photo_path : '')"
                           download
                           class="px-4 py-2 bg-stone-900 hover:bg-stone-800 text-white rounded-xl text-xs font-bold transition-colors inline-flex items-center gap-1.5">
                            <span>📥 Unduh Foto Asli</span>
                        </a>
                    </div>
                </div>
            </template>
        </div>
    </div>

    {{-- PRINT STYLES & MULTI-THEME STAND-ALONE CANVAS DOWNLOAD SCRIPT --}}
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
                width: 380px !important;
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
            canvas.width = 900;
            canvas.height = 1200;

            const theme = Alpine.$data(document.querySelector('[x-data]')).standeeTheme || 'luxury-gold';

            if (theme === 'minimal-white') {
                // 1. Clean White Background
                ctx.fillStyle = '#ffffff';
                ctx.fillRect(0, 0, canvas.width, canvas.height);

                // Border
                ctx.strokeStyle = '#1c1917';
                ctx.lineWidth = 10;
                ctx.strokeRect(24, 24, canvas.width - 48, canvas.height - 48);

                ctx.textAlign = 'center';
                ctx.fillStyle = '#78716c';
                ctx.font = 'bold 22px monospace';
                ctx.fillText('• PHOTOBOOTH DIGITAL •', 450, 115);

                ctx.fillStyle = '#0c0a09';
                ctx.font = 'bold 48px serif';
                ctx.fillText('{{ addslashes($couple->bride_nickname ?? $couple->bride_name) }} & {{ addslashes($couple->groom_nickname ?? $couple->groom_name) }}', 450, 185);

                ctx.strokeStyle = '#0c0a09';
                ctx.lineWidth = 3;
                ctx.beginPath();
                ctx.moveTo(350, 220); ctx.lineTo(550, 220); ctx.stroke();

                // QR Container
                ctx.fillStyle = '#f5f5f4';
                ctx.beginPath();
                ctx.roundRect(200, 275, 500, 500, 32);
                ctx.fill();

                ctx.strokeStyle = '#e7e5e4';
                ctx.lineWidth = 3;
                ctx.stroke();

                const qrImg = new Image();
                qrImg.crossOrigin = 'anonymous';
                await new Promise((resolve) => {
                    qrImg.onload = () => {
                        ctx.drawImage(qrImg, 225, 300, 450, 450);
                        resolve();
                    };
                    qrImg.onerror = () => resolve();
                    qrImg.src = 'https://api.qrserver.com/v1/create-qr-code/?size=450x450&data={{ urlencode($studioUrl) }}&margin=4';
                });

                ctx.fillStyle = '#0c0a09';
                ctx.font = 'bold 26px sans-serif';
                ctx.fillText('Arahkan Kamera HP ke QR Code', 450, 855);

                ctx.fillStyle = '#78716c';
                ctx.font = '20px sans-serif';
                ctx.fillText('Ambil foto selfie & dapatkan twibbon spesial pernikahan!', 450, 905);

                ctx.fillStyle = '#a8a29e';
                ctx.font = '16px monospace';
                ctx.fillText('{{ config("app.name", "TemanHidup") }} • Digital Wedding Photobooth', 450, 1080);

            } else if (theme === 'rose-gold') {
                // 1. Romantic Rose Gradient
                const grad = ctx.createLinearGradient(0, 0, 0, canvas.height);
                grad.addColorStop(0, '#1c1917');
                grad.addColorStop(0.5, '#4c0519');
                grad.addColorStop(1, '#0c0a09');
                ctx.fillStyle = grad;
                ctx.fillRect(0, 0, canvas.width, canvas.height);

                ctx.strokeStyle = '#fda4af';
                ctx.lineWidth = 14;
                ctx.strokeRect(20, 20, canvas.width - 40, canvas.height - 40);

                ctx.textAlign = 'center';
                ctx.fillStyle = '#f43f5e';
                ctx.font = 'bold 22px monospace';
                ctx.fillText('✨ WEDDING MOMENTS ✨', 450, 115);

                ctx.fillStyle = '#ffffff';
                ctx.font = 'bold 48px serif';
                ctx.fillText('{{ addslashes($couple->bride_nickname ?? $couple->bride_name) }} & {{ addslashes($couple->groom_nickname ?? $couple->groom_name) }}', 450, 185);

                // White Card for QR Code
                ctx.fillStyle = '#ffffff';
                ctx.beginPath();
                ctx.roundRect(200, 275, 500, 500, 32);
                ctx.fill();

                const qrImg = new Image();
                qrImg.crossOrigin = 'anonymous';
                await new Promise((resolve) => {
                    qrImg.onload = () => {
                        ctx.drawImage(qrImg, 225, 300, 450, 450);
                        resolve();
                    };
                    qrImg.onerror = () => resolve();
                    qrImg.src = 'https://api.qrserver.com/v1/create-qr-code/?size=450x450&data={{ urlencode($studioUrl) }}&margin=4';
                });

                ctx.fillStyle = '#fecdd3';
                ctx.font = 'bold 26px sans-serif';
                ctx.fillText('Foto Bersama & Simpan Kenangan', 450, 855);

                ctx.fillStyle = '#fda4af';
                ctx.font = '20px sans-serif';
                ctx.fillText('Scan QR Code & bagikan foto ke pengantin!', 450, 905);

                ctx.fillStyle = '#9f1239';
                ctx.font = '16px monospace';
                ctx.fillText('{{ config("app.name", "TemanHidup") }} • Digital Wedding Photobooth', 450, 1080);

            } else {
                // Default: Dark Luxury Gold
                const grad = ctx.createLinearGradient(0, 0, 0, canvas.height);
                grad.addColorStop(0, '#1c1917');
                grad.addColorStop(1, '#0c0a09');
                ctx.fillStyle = grad;
                ctx.fillRect(0, 0, canvas.width, canvas.height);

                ctx.strokeStyle = '#f59e0b';
                ctx.lineWidth = 14;
                ctx.strokeRect(20, 20, canvas.width - 40, canvas.height - 40);

                ctx.strokeStyle = 'rgba(251, 191, 36, 0.35)';
                ctx.lineWidth = 2;
                ctx.strokeRect(36, 36, canvas.width - 72, canvas.height - 72);

                ctx.textAlign = 'center';
                ctx.fillStyle = '#fbbf24';
                ctx.font = 'bold 22px monospace';
                ctx.fillText('VIRTUAL PHOTO BOOTH', 450, 115);

                ctx.fillStyle = '#ffffff';
                ctx.font = 'bold 48px serif';
                ctx.fillText('{{ addslashes($couple->bride_nickname ?? $couple->bride_name) }} & {{ addslashes($couple->groom_nickname ?? $couple->groom_name) }}', 450, 185);

                ctx.strokeStyle = '#f59e0b';
                ctx.lineWidth = 3;
                ctx.beginPath();
                ctx.moveTo(330, 220); ctx.lineTo(570, 220); ctx.stroke();

                // White Card for QR Code
                ctx.fillStyle = '#ffffff';
                ctx.beginPath();
                ctx.roundRect(200, 275, 500, 500, 32);
                ctx.fill();

                const qrImg = new Image();
                qrImg.crossOrigin = 'anonymous';
                await new Promise((resolve) => {
                    qrImg.onload = () => {
                        ctx.drawImage(qrImg, 225, 300, 450, 450);
                        resolve();
                    };
                    qrImg.onerror = () => resolve();
                    qrImg.src = 'https://api.qrserver.com/v1/create-qr-code/?size=450x450&data={{ urlencode($studioUrl) }}&margin=4';
                });

                ctx.fillStyle = '#fde68a';
                ctx.font = 'bold 26px sans-serif';
                ctx.fillText('Scan untuk Berfoto & Twibbon Spesial!', 450, 855);

                ctx.fillStyle = '#a8a29e';
                ctx.font = '20px sans-serif';
                ctx.fillText('Buka kamera smartphone, scan QR Code di atas,', 450, 900);
                ctx.fillText('dan bagikan foto kenangan Anda!', 450, 935);

                ctx.fillStyle = '#78716c';
                ctx.font = '16px monospace';
                ctx.fillText('{{ config("app.name", "TemanHidup") }} • Digital Wedding Photobooth', 450, 1080);
            }

            canvas.toBlob((blob) => {
                if (!blob) return;
                const url = URL.createObjectURL(blob);
                const a = document.createElement('a');
                a.download = `Standee-Photobooth-${theme}-{{ $couple->slug }}.png`;
                a.href = url;
                a.click();
                URL.revokeObjectURL(url);
            }, 'image/png');
        }
    </script>

</div>

@endsection
