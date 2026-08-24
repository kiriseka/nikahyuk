@extends('couple.layouts.dashboard')
@section('title', 'Galeri Foto Pre-Wedding')

@section('dashboard-content')

@php
    $canAdd = $couple->canAddGalleryPhoto();
    $limit = $couple->gallery_limit;
    $count = $photos->count();
@endphp

<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-4">
    <div>
        <h1 class="text-2xl sm:text-3xl font-light text-stone-900" style="font-family: 'Cormorant Garamond', serif; font-weight: 600;">
            Galeri Foto Pre-Wedding
        </h1>
        <p class="text-xs sm:text-sm text-stone-500 mt-0.5">
            Unggah dan kelola foto kenangan terbaik Anda. Foto dikompresi otomatis ke format WebP berkualitas tinggi agar halaman undangan cepat dimuat oleh tamu.
        </p>
    </div>

    <div class="flex items-center gap-2">
        <span class="px-3 py-1 bg-stone-100 border border-stone-200 rounded-full text-xs font-semibold text-stone-700">
            📸 {{ $count }} / {{ $limit ? $limit . ' Foto' : 'Unlimited' }}
        </span>

        @if($count > 0)
            @if($couple->canBulkDownloadAlbum())
                <a href="{{ route('couple.archive.gallery-zip', $couple) }}"
                   class="px-3 py-1.5 bg-amber-500 hover:bg-amber-600 text-white rounded-xl text-xs font-bold flex items-center gap-1.5 transition-colors shadow-2xs">
                    <span>📥 Unduh ZIP {{ $couple->bulk_download_photos_limit ? "({$couple->bulk_download_photos_limit})" : '' }}</span>
                </a>
            @else
                <button type="button"
                        onclick="window.dispatchEvent(new CustomEvent('open-upsell-modal', { detail: { featureName: 'Unduh Massal Galeri ZIP', requiredTier: 'Silver / Gold VIP' } }))"
                        class="px-3 py-1.5 bg-stone-100 hover:bg-stone-200 text-stone-600 border border-stone-200 rounded-xl text-xs font-bold flex items-center gap-1.5 transition-colors cursor-pointer">
                    <span>🔒 Unduh ZIP</span>
                </button>
            @endif
        @endif
    </div>
</div>

{{-- Quota Usage Pill --}}
<div class="mb-6 p-4 rounded-2xl border flex flex-col sm:flex-row sm:items-center justify-between gap-3 {{ !$canAdd ? 'bg-amber-50/70 border-amber-200 text-amber-900' : 'bg-stone-50 border-stone-200/80 text-stone-700' }}">
    <div class="flex items-center gap-2.5 text-xs">
        <span class="text-base">{{ !$canAdd ? '⚠️' : '📊' }}</span>
        <div>
            <span class="font-bold">Status Kuota Galeri:</span>
            <span>{{ $count }} dari {{ $limit ? $limit . ' Foto Prewedding' : 'Unlimited' }} terunggah (Paket {{ $couple->plan_label }})</span>
        </div>
    </div>

    @if(!$canAdd)
    <a href="{{ route('couple.upgrade.show', $couple) }}"
       class="inline-flex items-center gap-1 text-xs font-bold text-amber-800 hover:text-amber-950 underline shrink-0">
        <span>Upgrade ke Kuota Galeri Unlimited</span> &rarr;
    </a>
    @endif
</div>

@if(!$canAdd)
<div class="bg-amber-50/80 border-2 border-dashed border-amber-300 rounded-2xl p-6 sm:p-8 mb-8 text-center shadow-xs">
    <div class="w-12 h-12 rounded-2xl bg-amber-100 text-amber-700 flex items-center justify-center mx-auto mb-3 text-2xl shadow-inner">
        🔒
    </div>
    <h3 class="text-base font-bold text-stone-900">Batas Kuota Galeri Tercapai</h3>
    <p class="text-xs text-stone-600 max-w-md mx-auto mt-1 mb-5">
        Paket <strong>{{ $couple->plan_label }}</strong> Anda memiliki batas maksimal <strong>{{ $limit }} foto</strong>. Tingkatkan paket Anda untuk mengunggah hingga 20 foto atau Unlimited!
    </p>
    <button type="button"
            @click="$dispatch('open-upsell', {
                title: '📸 Kuota Galeri Foto Penuh',
                message: 'Paket akun Anda saat ini (<strong>{{ $couple->plan_label }}</strong>) telah mencapai batas maksimal <strong>{{ $limit }} foto</strong>.<br><br>Upgrade ke <strong>Paket Bronze (8 Foto)</strong>, <strong>Silver (20 Foto)</strong>, atau <strong>Gold VIP (Unlimited Foto)</strong> untuk mengunggah lebih banyak foto kenangan!',
                icon: '📸'
            })"
            class="px-6 py-2.5 bg-stone-900 text-white rounded-xl text-xs font-bold hover:bg-stone-800 transition-all shadow-xs cursor-pointer">
        Lihat Pilihan Upgrade Galeri ↗
    </button>
</div>
@else
{{-- Upload Zone Component --}}
<div class="bg-white border border-stone-200/80 rounded-2xl p-5 sm:p-8 mb-8 shadow-xs"
     x-data="{
         isDragging: false,
         isUploading: false,
         previews: [],
         handleFiles(files) {
             if (!files || files.length === 0) return;
             this.previews = [];
             for (let i = 0; i < files.length; i++) {
                 const file = files[i];
                 if (file.type.startsWith('image/')) {
                     this.previews.push({
                         name: file.name,
                         size: (file.size / (1024 * 1024)).toFixed(2) + ' MB',
                         url: URL.createObjectURL(file)
                     });
                 }
             }
         },
         handleDrop(e) {
             this.isDragging = false;
             const files = e.dataTransfer.files;
             if (files && files.length > 0) {
                 this.$refs.fileInput.files = files;
                 this.handleFiles(files);
             }
         },
         resetFiles() {
             this.previews = [];
             this.$refs.fileInput.value = '';
         }
     }">

    <form method="POST"
          action="{{ route('couple.gallery.store', $couple) }}"
          enctype="multipart/form-data"
          @submit="isUploading = true"
          id="gallery-upload-form">
        @csrf

        {{-- Drop Area / File Picker Label --}}
        <label for="gallery-photos-input"
               @dragover.prevent="isDragging = true"
               @dragleave.prevent="isDragging = false"
               @drop.prevent="handleDrop($event)"
               :class="isDragging ? 'border-amber-500 bg-amber-50/40 ring-4 ring-amber-500/10' : 'border-stone-300 hover:border-stone-500 bg-stone-50/50 hover:bg-stone-100/60'"
               class="relative border-2 border-dashed rounded-2xl p-8 sm:p-12 text-center transition-all duration-200 cursor-pointer block group">

            <input type="file"
                   name="photos[]"
                   id="gallery-photos-input"
                   x-ref="fileInput"
                   multiple
                   accept="image/jpeg,image/png,image/webp,image/jpg"
                   class="sr-only"
                   @change="handleFiles($event.target.files)">

            <div class="w-14 h-14 rounded-2xl bg-white border border-stone-200/80 text-stone-600 group-hover:text-stone-900 group-hover:border-stone-400 group-hover:scale-105 transition-all flex items-center justify-center mx-auto mb-4 shadow-xs">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
            </div>

            <h3 class="text-base font-semibold text-stone-800 mb-1">
                Klik untuk Memilih Foto atau Seret ke Sini
            </h3>
            <p class="text-xs text-stone-500 max-w-sm mx-auto mb-3 leading-relaxed">
                Mendukung format JPG, PNG, JPEG, dan WebP (maksimal 10MB per foto, hingga 20 foto sekaligus).
            </p>

            <span class="inline-flex items-center gap-1.5 px-4 py-2 bg-stone-900 text-white rounded-xl text-xs font-semibold shadow-xs group-hover:bg-stone-800 transition-colors">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                <span>Pilih Foto dari Galeri HP / Komputer</span>
            </span>
        </label>

        {{-- Previews Grid Before Upload --}}
        <template x-if="previews.length > 0">
            <div class="mt-6 pt-6 border-t border-stone-200/80">
                <div class="flex items-center justify-between gap-2 mb-4">
                    <div class="flex items-center gap-2">
                        <span class="w-2.5 h-2.5 rounded-full bg-amber-500 animate-pulse"></span>
                        <h4 class="text-xs font-bold uppercase tracking-wider text-stone-800"
                            x-text="previews.length + ' Foto Siap Diunggah'"></h4>
                    </div>
                    <button type="button"
                            @click="resetFiles()"
                            class="text-xs text-rose-600 hover:text-rose-800 font-medium transition-colors">
                        Batal / Pilih Ulang
                    </button>
                </div>

                {{-- Preview Thumbnails --}}
                <div class="grid grid-cols-2 sm:grid-cols-4 md:grid-cols-6 gap-3 mb-6">
                    <template x-for="(item, idx) in previews" :key="idx">
                        <div class="relative aspect-square rounded-xl overflow-hidden bg-stone-100 border border-stone-200 shadow-xs group">
                            <img :src="item.url" :alt="item.name" class="w-full h-full object-cover">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity p-2 flex flex-col justify-end">
                                <p class="text-[10px] text-white font-mono truncate" x-text="item.name"></p>
                                <p class="text-[9px] text-stone-300" x-text="item.size"></p>
                            </div>
                        </div>
                    </template>
                </div>

                {{-- Action Submit Button --}}
                <div class="flex flex-col sm:flex-row items-center justify-between gap-3 pt-4 border-t border-stone-100">
                    <p class="text-xs text-stone-500">
                        Foto akan otomatis dioptimasi dan disimpan ke galeri undangan.
                    </p>
                    <button type="submit"
                            :disabled="isUploading"
                            class="w-full sm:w-auto px-8 py-3 bg-stone-900 hover:bg-stone-800 disabled:bg-stone-400 text-white text-xs font-semibold uppercase tracking-wider rounded-xl transition-colors shadow-xs flex items-center justify-center gap-2 cursor-pointer">
                        <template x-if="!isUploading">
                            <span class="flex items-center gap-2">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/>
                                </svg>
                                <span x-text="'Unggah ' + previews.length + ' Foto Sekarang'"></span>
                            </span>
                        </template>
                        <template x-if="isUploading">
                            <span class="flex items-center gap-2">
                                <svg class="animate-spin h-4 w-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                </svg>
                                <span>Mengompresi &amp; Menyimpan...</span>
                            </span>
                        </template>
                    </button>
                </div>
            </div>
        </template>
    </form>
</div>
@endif

{{-- Existing Photo Grid --}}
<div class="bg-white border border-stone-200/80 rounded-2xl p-5 sm:p-8 shadow-xs"
     x-data="{
         lightboxOpen: false,
         currentPhotoUrl: '',
         openLightbox(url) {
             this.currentPhotoUrl = url;
             this.lightboxOpen = true;
         }
     }">

    <div class="flex items-center justify-between mb-5 pb-4 border-b border-stone-100">
        <div>
            <h2 class="text-base font-semibold text-stone-900">Koleksi Foto Pre-Wedding</h2>
            <p class="text-xs text-stone-500 mt-0.5">
                Foto-foto berikut akan tampil secara elegan pada bagian galeri undangan online tamu.
            </p>
        </div>
    </div>

    @if($photos->isNotEmpty())
    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-3 sm:gap-5">
        @foreach($photos as $index => $photo)
        <div class="group relative aspect-4/3 overflow-hidden rounded-2xl bg-stone-100 border border-stone-200/80 shadow-xs hover:shadow-md transition-all">
            <img src="{{ $photo->url }}"
                 alt="Foto Pre-Wedding {{ $index + 1 }}"
                 loading="lazy"
                 @click="openLightbox('{{ $photo->url }}')"
                 class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105 cursor-pointer">

            {{-- Hover Overlay with Number & Zoom --}}
            <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-transparent to-black/30 opacity-0 group-hover:opacity-100 transition-opacity pointer-events-none p-3 flex flex-col justify-between">
                <span class="text-[10px] font-mono text-white/90 bg-black/40 px-2 py-0.5 rounded-md backdrop-blur-sm self-start">
                    #{{ $index + 1 }}
                </span>
                <span class="text-[11px] text-white flex items-center gap-1 self-center mb-4">
                    🔍 Klik untuk perbesar
                </span>
            </div>

            {{-- Delete Button --}}
            <div class="absolute top-2.5 right-2.5 z-10">
                <form method="POST"
                      action="{{ route('couple.gallery.destroy', [$couple, $photo]) }}"
                      onsubmit="return confirm('Apakah Anda yakin ingin menghapus foto ini dari galeri?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                            class="p-2 rounded-xl bg-black/60 hover:bg-red-600 text-white backdrop-blur-md transition-colors shadow-sm cursor-pointer"
                            title="Hapus Foto">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                        </svg>
                    </button>
                </form>
            </div>
        </div>
        @endforeach
    </div>
    @else
    <div class="p-8 sm:p-12 text-center text-stone-500">
        <div class="w-14 h-14 rounded-2xl bg-stone-100 border border-stone-200/80 text-stone-400 flex items-center justify-center mx-auto mb-3 text-2xl">
            🖼️
        </div>
        <h3 class="text-sm font-semibold text-stone-800">Belum Ada Foto Pre-Wedding</h3>
        <p class="text-xs text-stone-400 max-w-sm mx-auto mt-1 leading-relaxed">
            Gunakan area unggah di atas untuk menambahkan foto pre-wedding Anda ke undangan digital.
        </p>
    </div>
    @endif

    {{-- Lightbox Zoom Modal --}}
    <div x-show="lightboxOpen"
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         @click.self="lightboxOpen = false"
         @keydown.escape.window="lightboxOpen = false"
         class="fixed inset-0 z-50 bg-black/90 backdrop-blur-md flex items-center justify-center p-4"
         style="display: none;">
        
        <button type="button"
                @click="lightboxOpen = false"
                class="absolute top-4 right-4 text-white/80 hover:text-white p-2 rounded-full bg-white/10 hover:bg-white/20 transition-colors">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
            </svg>
        </button>

        <img :src="currentPhotoUrl"
             alt="Foto Pre-Wedding Zoom"
             class="max-w-full max-h-[85vh] rounded-xl object-contain shadow-2xl">
    </div>

</div>

@endsection
