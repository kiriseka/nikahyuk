@extends('couple.layouts.dashboard')
@section('title', 'Pengaturan Mempelai & Undangan')

@section('dashboard-content')

<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6 sm:mb-8">
    <div>
        <h1 class="text-2xl sm:text-3xl font-light text-stone-900" style="font-family: 'Cormorant Garamond', serif; font-weight: 600;">
            Pengaturan Mempelai &amp; Undangan
        </h1>
        <p class="text-xs sm:text-sm text-stone-500 mt-0.5">
            Kelola biodata mempelai, nama orang tua, media sosial, waktu &amp; lokasi pernikahan, serta fitur modul undangan Anda.
        </p>
    </div>

    <div class="flex items-center gap-2">
        <a href="{{ route('couple.builder.index', $couple) }}"
           class="px-4 py-2.5 bg-amber-500 text-stone-950 rounded-xl text-xs font-bold hover:bg-amber-400 transition-colors flex items-center gap-1.5 shadow-xs">
            <span>🎨 Visual Builder (Live)</span>
        </a>

        <a href="{{ route('invite.show', $couple) }}" target="_blank"
           class="px-4 py-2.5 bg-white border border-stone-200 text-stone-700 rounded-xl text-xs font-semibold hover:bg-stone-50 transition-colors flex items-center gap-1.5 shadow-xs">
            <span>Lihat Hasil Undangan</span>
            <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5 opacity-60" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
            </svg>
        </a>
    </div>
</div>

{{-- Visual Builder Promo Banner --}}
<div class="mb-6 p-4 rounded-2xl bg-gradient-to-r from-amber-500/10 via-amber-500/5 to-transparent border border-amber-500/30 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
    <div class="flex items-center gap-3">
        <div class="w-10 h-10 rounded-xl bg-amber-500/20 text-amber-800 flex items-center justify-center text-lg shrink-0">
            🎨
        </div>
        <div>
            <h4 class="text-xs font-bold text-stone-900">Ingin mengedit teks &amp; foto langsung sambil melihat tampilan undangan?</h4>
            <p class="text-[11px] text-stone-500 mt-0.5">Gunakan <strong>Visual Builder (Live In-Place Editor)</strong> untuk kemudahan edit dengan pratinjau instan di HP, Tablet, dan Desktop.</p>
        </div>
    </div>
    <a href="{{ route('couple.builder.index', $couple) }}"
       class="px-4 py-2 bg-stone-900 hover:bg-stone-800 text-white rounded-xl text-xs font-semibold self-start sm:self-auto shrink-0 shadow-xs flex items-center gap-1.5 transition-colors">
        <span>Buka Visual Builder</span>
        <span>&rarr;</span>
    </a>
</div>


@if ($errors->any())
<div class="mb-6 bg-rose-50 border border-rose-200 text-rose-800 px-4 py-3 rounded-2xl text-xs space-y-1">
    <p class="font-semibold">Mohon perbaiki beberapa isian formulir berikut:</p>
    <ul class="list-disc list-inside space-y-0.5">
        @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<form method="POST" action="{{ route('couple.invitation-settings.update', $couple) }}" enctype="multipart/form-data" class="space-y-6">
    @csrf
    @method('PUT')

    {{-- 2. Biodata & Profil Mempelai (Bride & Groom) --}}
    <div class="bg-white rounded-2xl p-5 sm:p-6 border border-stone-200/80 shadow-xs">
        <div class="mb-5 pb-4 border-b border-stone-100 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
            <div>
                <h2 class="text-base font-semibold text-stone-900">Profil Pasangan Pengantin (Mempelai)</h2>
                <p class="text-xs text-stone-500 mt-0.5">
                    Informasi ini akan ditampilkan pada profil pengantin di undangan online tamu.
                </p>
            </div>
            <span class="text-xs font-medium text-amber-800 bg-amber-50 border border-amber-200 px-3 py-1 rounded-full self-start sm:self-auto">
                💍 Data Mempelai
            </span>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

            {{-- ─── MEMPELAI WANITA (BRIDE) ───────────────────────── --}}
            <div class="p-5 rounded-2xl bg-stone-50/70 border border-stone-200/80 space-y-4"
                 x-data="{
                     photoPreview: '{{ $couple->bride_photo ? Storage::disk('public')->url($couple->bride_photo) : '' }}',
                     removePhoto: false,
                     fileChosen(event) {
                         let file = event.target.files[0];
                         if (file) {
                             let reader = new FileReader();
                             reader.onload = (e) => { this.photoPreview = e.target.result; this.removePhoto = false; };
                             reader.readAsDataURL(file);
                         }
                     },
                     clearPhoto() {
                         this.photoPreview = '';
                         this.removePhoto = true;
                         $refs.brideInput.value = '';
                     }
                 }">
                
                <div class="flex items-center justify-between pb-3 border-b border-stone-200/60">
                    <div class="flex items-center gap-2">
                        <div class="w-7 h-7 rounded-full bg-rose-100 text-rose-700 flex items-center justify-center text-xs font-bold">
                            👰
                        </div>
                        <h3 class="text-sm font-semibold text-stone-900">Mempelai Wanita (Bride)</h3>
                    </div>
                    <span class="text-[10px] font-semibold uppercase tracking-wider text-rose-700 bg-rose-50 px-2 py-0.5 rounded-md border border-rose-200">
                        Wanita
                    </span>
                </div>

                {{-- Bride Photo Upload --}}
                <div>
                    <label class="block text-xs font-semibold text-stone-700 mb-2">Foto Profil Mempelai Wanita</label>
                    <div class="flex items-center gap-4">
                        <div class="relative w-20 h-24 rounded-2xl overflow-hidden bg-stone-200 border-2 border-stone-300 shrink-0 shadow-inner flex items-center justify-center">
                            <template x-if="photoPreview">
                                <img :src="photoPreview" alt="Pratinjau Foto Mempelai Wanita" class="w-full h-full object-cover">
                            </template>
                            <template x-if="!photoPreview">
                                <div class="text-stone-400 text-center p-1">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 mx-auto opacity-50" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                    </svg>
                                    <span class="text-[9px] block mt-0.5">Belum Ada</span>
                                </div>
                            </template>
                        </div>

                        <div class="space-y-2 flex-1">
                            <input type="file"
                                   name="bride_photo"
                                   x-ref="brideInput"
                                   @change="fileChosen($event)"
                                   accept="image/jpeg,image/png,image/webp"
                                   class="block w-full text-xs text-stone-500 file:mr-3 file:py-1.5 file:px-3 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-stone-900 file:text-white hover:file:bg-stone-800 cursor-pointer">
                            
                            <input type="hidden" name="remove_bride_photo" :value="removePhoto ? '1' : '0'">

                            <div class="flex items-center gap-2">
                                <template x-if="photoPreview">
                                    <button type="button" @click="clearPhoto()" class="text-[11px] text-rose-600 hover:text-rose-800 font-medium">
                                        ✕ Hapus Foto
                                    </button>
                                </template>
                                <span class="text-[10px] text-stone-400">Format: JPG, PNG, WEBP (Maks 5MB)</span>
                            </div>
                        </div>
                    </div>
                    @error('bride_photo')
                        <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Bride Name & Nickname --}}
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                    <div class="sm:col-span-2">
                        <label class="block text-xs font-semibold text-stone-700 mb-1">Nama Lengkap &amp; Gelar *</label>
                        <input type="text"
                               name="bride_name"
                               value="{{ old('bride_name', $couple->bride_name) }}"
                               required
                               placeholder="Contoh: Siti Sarah Azhari, S.Kom"
                               class="w-full text-xs bg-white border border-stone-200 rounded-xl px-3.5 py-2.5 focus:border-stone-900 focus:outline-none">
                        @error('bride_name')
                            <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-stone-700 mb-1">Nama Panggilan</label>
                        <input type="text"
                               name="bride_nickname"
                               value="{{ old('bride_nickname', $couple->bride_nickname) }}"
                               placeholder="Contoh: Sarah"
                               class="w-full text-xs bg-white border border-stone-200 rounded-xl px-3.5 py-2.5 focus:border-stone-900 focus:outline-none">
                        @error('bride_nickname')
                            <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                {{-- Bride Parents --}}
                <div>
                    <label class="block text-xs font-semibold text-stone-700 mb-1">
                        Nama Orang Tua / Keterangan Keluarga
                    </label>
                    <input type="text"
                           name="bride_parents"
                           value="{{ old('bride_parents', $couple->bride_parents) }}"
                           placeholder="Contoh: Putri tercinta dari Bpk. Ir. H. Ahmad Dahlan & Ibu Hj. Siti Aminah"
                           class="w-full text-xs bg-white border border-stone-200 rounded-xl px-3.5 py-2.5 focus:border-stone-900 focus:outline-none">
                    <p class="text-[10px] text-stone-400 mt-1">Ditampilkan di bawah nama mempelai pada undangan digital.</p>
                    @error('bride_parents')
                        <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Bride Instagram --}}
                <div>
                    <label class="block text-xs font-semibold text-stone-700 mb-1">Akun Instagram</label>
                    <div class="flex items-center">
                        <span class="px-3 py-2.5 text-xs bg-stone-100 border border-r-0 border-stone-200 rounded-l-xl text-stone-500 font-mono">
                            @
                        </span>
                        <input type="text"
                               name="bride_instagram"
                               value="{{ old('bride_instagram', $couple->bride_instagram_clean) }}"
                               placeholder="username_instagram"
                               class="w-full text-xs bg-white border border-stone-200 rounded-r-xl px-3.5 py-2.5 focus:border-stone-900 focus:outline-none font-mono">
                    </div>
                    @error('bride_instagram')
                        <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

            </div>

            {{-- ─── MEMPELAI PRIA (GROOM) ─────────────────────────── --}}
            <div class="p-5 rounded-2xl bg-stone-50/70 border border-stone-200/80 space-y-4"
                 x-data="{
                     photoPreview: '{{ $couple->groom_photo ? Storage::disk('public')->url($couple->groom_photo) : '' }}',
                     removePhoto: false,
                     fileChosen(event) {
                         let file = event.target.files[0];
                         if (file) {
                             let reader = new FileReader();
                             reader.onload = (e) => { this.photoPreview = e.target.result; this.removePhoto = false; };
                             reader.readAsDataURL(file);
                         }
                     },
                     clearPhoto() {
                         this.photoPreview = '';
                         this.removePhoto = true;
                         $refs.groomInput.value = '';
                     }
                 }">
                
                <div class="flex items-center justify-between pb-3 border-b border-stone-200/60">
                    <div class="flex items-center gap-2">
                        <div class="w-7 h-7 rounded-full bg-blue-100 text-blue-700 flex items-center justify-center text-xs font-bold">
                            🤵
                        </div>
                        <h3 class="text-sm font-semibold text-stone-900">Mempelai Pria (Groom)</h3>
                    </div>
                    <span class="text-[10px] font-semibold uppercase tracking-wider text-blue-700 bg-blue-50 px-2 py-0.5 rounded-md border border-blue-200">
                        Pria
                    </span>
                </div>

                {{-- Groom Photo Upload --}}
                <div>
                    <label class="block text-xs font-semibold text-stone-700 mb-2">Foto Profil Mempelai Pria</label>
                    <div class="flex items-center gap-4">
                        <div class="relative w-20 h-24 rounded-2xl overflow-hidden bg-stone-200 border-2 border-stone-300 shrink-0 shadow-inner flex items-center justify-center">
                            <template x-if="photoPreview">
                                <img :src="photoPreview" alt="Pratinjau Foto Mempelai Pria" class="w-full h-full object-cover">
                            </template>
                            <template x-if="!photoPreview">
                                <div class="text-stone-400 text-center p-1">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 mx-auto opacity-50" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                    </svg>
                                    <span class="text-[9px] block mt-0.5">Belum Ada</span>
                                </div>
                            </template>
                        </div>

                        <div class="space-y-2 flex-1">
                            <input type="file"
                                   name="groom_photo"
                                   x-ref="groomInput"
                                   @change="fileChosen($event)"
                                   accept="image/jpeg,image/png,image/webp"
                                   class="block w-full text-xs text-stone-500 file:mr-3 file:py-1.5 file:px-3 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-stone-900 file:text-white hover:file:bg-stone-800 cursor-pointer">
                            
                            <input type="hidden" name="remove_groom_photo" :value="removePhoto ? '1' : '0'">

                            <div class="flex items-center gap-2">
                                <template x-if="photoPreview">
                                    <button type="button" @click="clearPhoto()" class="text-[11px] text-rose-600 hover:text-rose-800 font-medium">
                                        ✕ Hapus Foto
                                    </button>
                                </template>
                                <span class="text-[10px] text-stone-400">Format: JPG, PNG, WEBP (Maks 5MB)</span>
                            </div>
                        </div>
                    </div>
                    @error('groom_photo')
                        <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Groom Name & Nickname --}}
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                    <div class="sm:col-span-2">
                        <label class="block text-xs font-semibold text-stone-700 mb-1">Nama Lengkap &amp; Gelar *</label>
                        <input type="text"
                               name="groom_name"
                               value="{{ old('groom_name', $couple->groom_name) }}"
                               required
                               placeholder="Contoh: Muhammad Radityo Baskoro, S.T."
                               class="w-full text-xs bg-white border border-stone-200 rounded-xl px-3.5 py-2.5 focus:border-stone-900 focus:outline-none">
                        @error('groom_name')
                            <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-stone-700 mb-1">Nama Panggilan</label>
                        <input type="text"
                               name="groom_nickname"
                               value="{{ old('groom_nickname', $couple->groom_nickname) }}"
                               placeholder="Contoh: Radit"
                               class="w-full text-xs bg-white border border-stone-200 rounded-xl px-3.5 py-2.5 focus:border-stone-900 focus:outline-none">
                        @error('groom_nickname')
                            <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                {{-- Groom Parents --}}
                <div>
                    <label class="block text-xs font-semibold text-stone-700 mb-1">
                        Nama Orang Tua / Keterangan Keluarga
                    </label>
                    <input type="text"
                           name="groom_parents"
                           value="{{ old('groom_parents', $couple->groom_parents) }}"
                           placeholder="Contoh: Putra pertama dari Bpk. Bambang Pamungkas & Ibu Dewi Sartika"
                           class="w-full text-xs bg-white border border-stone-200 rounded-xl px-3.5 py-2.5 focus:border-stone-900 focus:outline-none">
                    <p class="text-[10px] text-stone-400 mt-1">Ditampilkan di bawah nama mempelai pada undangan digital.</p>
                    @error('groom_parents')
                        <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Groom Instagram --}}
                <div>
                    <label class="block text-xs font-semibold text-stone-700 mb-1">Akun Instagram</label>
                    <div class="flex items-center">
                        <span class="px-3 py-2.5 text-xs bg-stone-100 border border-r-0 border-stone-200 rounded-l-xl text-stone-500 font-mono">
                            @
                        </span>
                        <input type="text"
                               name="groom_instagram"
                               value="{{ old('groom_instagram', $couple->groom_instagram_clean) }}"
                               placeholder="username_instagram"
                               class="w-full text-xs bg-white border border-stone-200 rounded-r-xl px-3.5 py-2.5 focus:border-stone-900 focus:outline-none font-mono">
                    </div>
                    @error('groom_instagram')
                        <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

            </div>

        </div>
    </div>

    {{-- 2. Foto Pasangan Bersama & Sampul Utama (Couple & Cover Photo) --}}
    <div class="bg-white rounded-2xl p-5 sm:p-6 border border-stone-200/80 shadow-xs"
         x-data="{
             photoPreview: '{{ $couple->couple_photo ? Storage::disk('public')->url($couple->couple_photo) : '' }}',
             removePhoto: false,
             fileChosen(event) {
                 const file = event.target.files[0];
                 if (!file) return;
                 this.removePhoto = false;
                 const reader = new FileReader();
                 reader.onload = (e) => { this.photoPreview = e.target.result; };
                 reader.readAsDataURL(file);
             },
             clearPhoto() {
                 this.photoPreview = '';
                 this.removePhoto = true;
                 this.$refs.coupleInput.value = '';
             }
         }">
        <div class="mb-5 pb-4 border-b border-stone-100 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
            <div>
                <h2 class="text-base font-semibold text-stone-900">Foto Bersama &amp; Sampul Utama (Couple / Cover Photo)</h2>
                <p class="text-xs text-stone-500 mt-0.5">
                    Foto berdua pasangan mempelai untuk cover pembuka undangan, banner hero utama, dan thumbnail share.
                </p>
            </div>
            <span class="text-xs font-medium text-amber-700 bg-amber-50 border border-amber-200 px-3 py-1 rounded-full self-start sm:self-auto">
                📸 Foto Berdua / Cover
            </span>
        </div>

        <div class="flex flex-col sm:flex-row items-center gap-6 p-4 rounded-xl bg-stone-50 border border-stone-200/60">
            <div class="relative w-32 h-40 sm:w-40 sm:h-48 rounded-2xl overflow-hidden bg-stone-200 border-2 border-stone-300 shrink-0 shadow-md flex items-center justify-center">
                <template x-if="photoPreview">
                    <img :src="photoPreview" alt="Pratinjau Foto Pasangan Bersama" class="w-full h-full object-cover">
                </template>
                <template x-if="!photoPreview">
                    <div class="text-stone-400 text-center p-3">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 mx-auto opacity-40 mb-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                        <span class="text-xs block font-medium">Belum Ada Foto</span>
                        <span class="text-[10px] block opacity-75">Gunakan foto berdua portrait</span>
                    </div>
                </template>
            </div>

            <div class="space-y-3 flex-1 w-full text-center sm:text-left">
                <div>
                    <label class="block text-xs font-semibold text-stone-800 mb-1">Unggah Foto Bersama (Couple Photo)</label>
                    <p class="text-xs text-stone-500 mb-3">
                        Disarankan foto format portrait (3:4 atau 4:5) dengan resolusi tinggi. Foto akan dikompresi otomatis ke format WebP berkecepatan tinggi.
                    </p>
                    <input type="file"
                           name="couple_photo"
                           x-ref="coupleInput"
                           @change="fileChosen($event)"
                           accept="image/jpeg,image/png,image/webp,image/jpg"
                           class="block w-full text-xs text-stone-500 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-stone-900 file:text-white hover:file:bg-stone-800 cursor-pointer">
                    
                    <input type="hidden" name="remove_couple_photo" :value="removePhoto ? '1' : '0'">
                </div>

                <div class="flex items-center justify-center sm:justify-start gap-3 pt-1">
                    <template x-if="photoPreview">
                        <button type="button" @click="clearPhoto()" class="text-xs text-rose-600 hover:text-rose-800 font-semibold flex items-center gap-1 cursor-pointer">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                            </svg>
                            Hapus Foto Bersama
                        </button>
                    </template>
                    <span class="text-[11px] text-stone-400">Format: JPG, PNG, WEBP (Maks 10MB)</span>
                </div>
                @error('couple_photo')
                    <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                @enderror
            </div>
        </div>
    </div>

    {{-- 3. Waktu & Lokasi Utama Pernikahan --}}
    <div class="bg-white rounded-2xl p-5 sm:p-6 border border-stone-200/80 shadow-xs">
        <div class="mb-5 pb-4 border-b border-stone-100 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
            <div>
                <h2 class="text-base font-semibold text-stone-900">Waktu &amp; Lokasi Utama Acara</h2>
                <p class="text-xs text-stone-500 mt-0.5">
                    Tanggal utama pernikahan, alamat gedung, dan koordinat peta Google Maps.
                </p>
            </div>
            <span class="text-xs font-medium text-blue-700 bg-blue-50 border border-blue-200 px-3 py-1 rounded-full self-start sm:self-auto">
                📍 Info Lokasi
            </span>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4">
            <div>
                <label class="block text-xs font-semibold text-stone-700 mb-1">Tanggal Pernikahan Utama</label>
                <input type="date"
                       name="wedding_date"
                       value="{{ old('wedding_date', $couple->wedding_date?->format('Y-m-d')) }}"
                       class="w-full text-xs bg-stone-50/50 border border-stone-200 rounded-xl px-3.5 py-2.5 focus:bg-white focus:border-stone-900 focus:outline-none">
                @error('wedding_date')
                    <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-xs font-semibold text-stone-700 mb-1">Jam Acara Mulai (Countdown)</label>
                <input type="time"
                       name="wedding_time"
                       value="{{ old('wedding_time', $couple->wedding_time ?? '08:00') }}"
                       class="w-full text-xs bg-stone-50/50 border border-stone-200 rounded-xl px-3.5 py-2.5 focus:bg-white focus:border-stone-900 focus:outline-none">
                @error('wedding_time')
                    <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-xs font-semibold text-stone-700 mb-1">Zona Waktu Acara</label>
                <select name="timezone"
                        class="w-full text-xs bg-stone-50/50 border border-stone-200 rounded-xl px-3.5 py-2.5 focus:bg-white focus:border-stone-900 focus:outline-none">
                    <option value="Asia/Jakarta" {{ old('timezone', $couple->timezone ?? 'Asia/Jakarta') === 'Asia/Jakarta' ? 'selected' : '' }}>WIB (UTC+7) — Jakarta, Sumatera, Jawa</option>
                    <option value="Asia/Makassar" {{ old('timezone', $couple->timezone ?? 'Asia/Jakarta') === 'Asia/Makassar' ? 'selected' : '' }}>WITA (UTC+8) — Bali, Makassar, Balikpapan</option>
                    <option value="Asia/Jayapura" {{ old('timezone', $couple->timezone ?? 'Asia/Jakarta') === 'Asia/Jayapura' ? 'selected' : '' }}>WIT (UTC+9) — Maluku, Papua</option>
                    <option value="Asia/Singapore" {{ old('timezone', $couple->timezone ?? 'Asia/Jakarta') === 'Asia/Singapore' ? 'selected' : '' }}>SGT (UTC+8) — Singapore / Malaysia</option>
                    <option value="Asia/Tokyo" {{ old('timezone', $couple->timezone ?? 'Asia/Jakarta') === 'Asia/Tokyo' ? 'selected' : '' }}>JST (UTC+9) — Tokyo / Japan</option>
                    <option value="Australia/Sydney" {{ old('timezone', $couple->timezone ?? 'Asia/Jakarta') === 'Australia/Sydney' ? 'selected' : '' }}>AEST (UTC+10) — Sydney / Australia</option>
                    <option value="Europe/London" {{ old('timezone', $couple->timezone ?? 'Asia/Jakarta') === 'Europe/London' ? 'selected' : '' }}>GMT/BST (UTC+0/+1) — London</option>
                    <option value="America/New_York" {{ old('timezone', $couple->timezone ?? 'Asia/Jakarta') === 'America/New_York' ? 'selected' : '' }}>EST/EDT (UTC-5) — New York</option>
                    <option value="UTC" {{ old('timezone', $couple->timezone ?? 'Asia/Jakarta') === 'UTC' ? 'selected' : '' }}>UTC</option>
                </select>
                @error('timezone')
                    <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="sm:col-span-2 md:col-span-3">
                <label class="block text-xs font-semibold text-stone-700 mb-1">Nama Tempat / Gedung</label>
                <input type="text"
                       name="venue_name"
                       value="{{ old('venue_name', $couple->venue_name) }}"
                       placeholder="Contoh: Grand Ballroom Hotel Mulia"
                       class="w-full text-xs bg-stone-50/50 border border-stone-200 rounded-xl px-3.5 py-2.5 focus:bg-white focus:border-stone-900 focus:outline-none">
                @error('venue_name')
                    <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="md:col-span-2">
                <label class="block text-xs font-semibold text-stone-700 mb-1">Alamat Lengkap</label>
                <input type="text"
                       name="venue_address"
                       value="{{ old('venue_address', $couple->venue_address) }}"
                       placeholder="Contoh: Jl. Asia Afrika Senayan No. 1, Gelora, Tanah Abang, Jakarta Pusat"
                       class="w-full text-xs bg-stone-50/50 border border-stone-200 rounded-xl px-3.5 py-2.5 focus:bg-white focus:border-stone-900 focus:outline-none">
                @error('venue_address')
                    <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="md:col-span-2">
                <div class="flex items-center justify-between mb-1">
                    <label class="block text-xs font-semibold text-stone-700">Link Google Maps (Petunjuk Arah)</label>
                    <span class="text-[11px] text-stone-400">Contoh: https://maps.app.goo.gl/...</span>
                </div>
                <div class="relative">
                    <input type="url"
                           name="venue_maps_url"
                           id="venue_maps_url"
                           value="{{ old('venue_maps_url', $couple->venue_maps_url) }}"
                           placeholder="Tempel / paste link Google Maps di sini (https://maps.app.goo.gl/...)"
                           class="w-full text-xs bg-stone-50/50 border border-stone-200 rounded-xl px-3.5 py-2.5 focus:bg-white focus:border-stone-900 focus:outline-none transition-colors pr-24 font-sans">
                    
                    @if($couple->maps_url)
                    <a href="{{ $couple->maps_url }}" target="_blank" rel="noopener"
                       class="absolute right-2 top-1/2 -translate-y-1/2 px-2.5 py-1 bg-stone-100 hover:bg-stone-200 text-stone-700 rounded-lg text-[11px] font-medium transition-colors flex items-center gap-1">
                        <span>Tes Link ↗</span>
                    </a>
                    @endif
                </div>
                <p class="text-[11px] text-stone-400 mt-1.5 flex items-center gap-1">
                    <span>💡</span>
                    <span><strong>Cara dapat link:</strong> Buka Google Maps di HP / browser &gt; Cari lokasi acara &gt; Klik tombol <strong>"Bagikan" / "Share"</strong> &gt; Salin tautan dan tempel di sini.</span>
                </p>
                @error('venue_maps_url')
                    <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                @enderror
            </div>
        </div>
    </div>

    {{-- 4. Cover & Greeting Customization --}}
    <div class="bg-white rounded-2xl p-5 sm:p-6 border border-stone-200/80 shadow-xs">
        <div class="mb-5 pb-4 border-b border-stone-100 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
            <div>
                <h2 class="text-base font-semibold text-stone-900">Label Cover &amp; Salam Pembuka Acara</h2>
                <p class="text-xs text-stone-500 mt-0.5">
                    Sesuaikan judul jenis acara (Pernikahan, Lamaran/Pertunangan, Syukuran) dan teks salam pada cover serta beranda.
                </p>
            </div>
            <span class="text-xs font-medium text-purple-700 bg-purple-50 border border-purple-200 px-3 py-1 rounded-full self-start sm:self-auto">
                ✨ Teks Fleksibel
            </span>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-semibold text-stone-700 mb-1">Label Subtitle Cover</label>
                <input type="text"
                       name="cover_title"
                       value="{{ old('cover_title', $couple->cover_title) }}"
                       placeholder="Default: The Wedding Of (Contoh: The Engagement Of, Acara Lamaran)"
                       class="w-full text-xs bg-stone-50/50 border border-stone-200 rounded-xl px-3.5 py-2.5 focus:bg-white focus:border-stone-900 focus:outline-none">
                <p class="text-[11px] text-stone-400 mt-1">Teks judul di atas nama pengantin pada layar cover pembuka.</p>
                @error('cover_title')
                    <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-xs font-semibold text-stone-700 mb-1">Badge Salam / Pembuka Hero</label>
                <input type="text"
                       name="greeting_badge"
                       value="{{ old('greeting_badge', $couple->greeting_badge) }}"
                       placeholder="Default: The Wedding Of (Contoh: Walimatul 'Ursy, Holy Matrimony, Om Swastyastu)"
                       class="w-full text-xs bg-stone-50/50 border border-stone-200 rounded-xl px-3.5 py-2.5 focus:bg-white focus:border-stone-900 focus:outline-none">
                <p class="text-[11px] text-stone-400 mt-1">Badge teks di bagian atas halaman utama setelah cover dibuka.</p>
                @error('greeting_badge')
                    <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                @enderror
            </div>
        </div>
    </div>

    {{-- 5. Quotes & Holy Scripture Section --}}
    <div class="bg-white rounded-2xl p-5 sm:p-6 border border-stone-200/80 shadow-xs"
         x-data="{
             setPreset(arabic, content, source) {
                 this.$refs.arabicInput.value = arabic;
                 this.$refs.contentInput.value = content;
                 this.$refs.sourceInput.value = source;
             }
         }">
        <div class="mb-5 pb-4 border-b border-stone-100 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
            <div>
                <h2 class="text-base font-semibold text-stone-900">Kutipan, Ayat Suci, &amp; Untaian Doa</h2>
                <p class="text-xs text-stone-500 mt-0.5">
                    Tampilkan ayat suci agama, petikan kitab suci, atau kata-kata mutiara romantis yang bermakna bagi Anda.
                </p>
            </div>
            <span class="text-xs font-medium text-emerald-700 bg-emerald-50 border border-emerald-200 px-3 py-1 rounded-full self-start sm:self-auto">
                🕊️ Ayat &amp; Doa
            </span>
        </div>

        {{-- Quick Preset Buttons --}}
        <div class="mb-4">
            <label class="block text-[11px] font-semibold text-stone-600 mb-2">Pilihan Cepat Template Kutipan:</label>
            <div class="flex flex-wrap gap-2">
                <button type="button"
                        @click='setPreset(\"وَمِنْ آيَاتِهِ أَنْ خَلَقَ لَكُم مِّنْ أَنفُسِكُمْ أَزْوَاجًا لِّتَسْكُنُوا إِلَيْهَا وَجَعَلَ بَيْنَكُم مَّوَدَّةً وَرَحْمَةً ۚ إِنَّ فِي ذَٰلِكَ لَآيَاتٍ لِّقَوْمٍ يَتَفَكَّرُونَ\", \"Dan di antara tanda-tanda (kebesaran)-Nya ialah Dia menciptakan pasangan-pasangan untukmu dari jenismu sendiri, agar kamu cenderung dan merasa tenteram kepadanya, dan Dia menjadikan di antaramu rasa kasih dan sayang. Sungguh, pada yang demikian itu benar-benar terdapat tanda-tanda bagi kaum yang berpikir.\", \"QS. Ar-Rum: 21\")'
                        class="px-3 py-1.5 rounded-lg bg-stone-100 hover:bg-stone-200 text-stone-800 text-xs font-medium transition-colors flex items-center gap-1.5 cursor-pointer">
                    <span>🕌</span>
                    <span>Islam (Ar-Rum 21)</span>
                </button>

                <button type="button"
                        @click='setPreset(\"\", \"Kasih itu sabar; kasih itu murah hati; ia tidak cemburu. Ia tidak memegahkan diri dan tidak sombong. Ia tidak melakukan yang tidak sopan dan tidak mencari keuntungan diri sendiri. Ia tidak pemarah dan tidak menyimpan kesalahan orang lain.\", \"1 Korintus 13:4-7\")'
                        class="px-3 py-1.5 rounded-lg bg-stone-100 hover:bg-stone-200 text-stone-800 text-xs font-medium transition-colors flex items-center gap-1.5 cursor-pointer">
                    <span>✝️</span>
                    <span>Kristen (1 Korintus 13)</span>
                </button>

                <button type="button"
                        @click='setPreset(\"\", \"Demikianlah mereka bukan lagi dua, melainkan satu. Karena itu, apa yang telah dipersatukan Allah, tidak boleh diceraikan manusia.\", \"Matius 19:6\")'
                        class="px-3 py-1.5 rounded-lg bg-stone-100 hover:bg-stone-200 text-stone-800 text-xs font-medium transition-colors flex items-center gap-1.5 cursor-pointer">
                    <span>⛪</span>
                    <span>Katolik (Matius 19:6)</span>
                </button>

                <button type="button"
                        @click='setPreset(\"इहैव स्तं मा वि यौष्टं विश्वमायुर्व्यश्नुतम् । क्रीळन्तौ पुत्रैर्नप्तृभिर्मोदमानौ स्वे गृहे ॥\", \"Tinggallah di sini bersama-sama, janganlah pernah berpisah; nikmatilah sepanjang hayat, bermain bersama anak dan cucu, bersukacitalah di rumahmu sendiri.\", \"Rg Veda X.85.42\")'
                        class="px-3 py-1.5 rounded-lg bg-stone-100 hover:bg-stone-200 text-stone-800 text-xs font-medium transition-colors flex items-center gap-1.5 cursor-pointer">
                    <span>🕉️</span>
                    <span>Hindu (Rg Veda)</span>
                </button>

                <button type="button"
                        @click='setPreset(\"\", \"Aku mencintaimu bukan karena siapa dirimu, melainkan karena siapa aku saat bersamamu. Cinta sejati adalah dua jiwa yang bersatu dalam satu tujuan, saling menguatkan di setiap langkah perjalanan kehidupan.\", \"Kutipan Mutiara Cinta\")'
                        class="px-3 py-1.5 rounded-lg bg-stone-100 hover:bg-stone-200 text-stone-800 text-xs font-medium transition-colors flex items-center gap-1.5 cursor-pointer">
                    <span>🌸</span>
                    <span>Universal / Romantis</span>
                </button>
            </div>
        </div>

        <div class="space-y-4">
            <div>
                <label class="block text-xs font-semibold text-stone-700 mb-1">Teks Bahasa Asli / Arab / Sansekerta (Opsional)</label>
                <textarea name="quote_arabic"
                          x-ref="arabicInput"
                          rows="2"
                          dir="rtl"
                          placeholder="وَمِنْ آيَاتِهِ أَنْ خَلَقَ لَكُم مِّنْ أَنفُسِكُمْ أَزْوَاجًا..."
                          class="w-full text-sm font-serif bg-stone-50/50 border border-stone-200 rounded-xl px-3.5 py-2.5 focus:bg-white focus:border-stone-900 focus:outline-none">{{ old('quote_arabic', $couple->quote_arabic) }}</textarea>
                @error('quote_arabic')
                    <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-xs font-semibold text-stone-700 mb-1">Isi Kutipan / Terjemahan Ayat</label>
                <textarea name="quote_content"
                          x-ref="contentInput"
                          rows="3"
                          placeholder="Tuliskan terjemahan ayat suci atau kutipan cinta..."
                          class="w-full text-xs bg-stone-50/50 border border-stone-200 rounded-xl px-3.5 py-2.5 focus:bg-white focus:border-stone-900 focus:outline-none">{{ old('quote_content', $couple->quote_content) }}</textarea>
                @error('quote_content')
                    <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-xs font-semibold text-stone-700 mb-1">Sumber / Rujukan Kutipan</label>
                <input type="text"
                       name="quote_source"
                       x-ref="sourceInput"
                       value="{{ old('quote_source', $couple->quote_source) }}"
                       placeholder="Contoh: QS. Ar-Rum: 21 / 1 Korintus 13:4-7 / Kahlil Gibran"
                       class="w-full text-xs bg-stone-50/50 border border-stone-200 rounded-xl px-3.5 py-2.5 focus:bg-white focus:border-stone-900 focus:outline-none">
                @error('quote_source')
                    <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                @enderror
            </div>
        </div>
    </div>

    {{-- 4. Modular Sections Configuration --}}
    <div class="bg-white rounded-2xl p-5 sm:p-6 border border-stone-200/80 shadow-xs">
        <div class="mb-5 pb-4 border-b border-stone-100 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
            <div>
                <h2 class="text-base font-semibold text-stone-900">Bagian &amp; Fitur Undangan (Modul)</h2>
                <p class="text-xs text-stone-500 mt-0.5">
                    Aktifkan atau nonaktifkan bagian yang ingin ditampilkan pada halaman undangan tamu.
                </p>
            </div>
            <span class="text-xs font-medium text-emerald-700 bg-emerald-50 border border-emerald-200 px-3 py-1 rounded-full self-start sm:self-auto">
                ✓ Modul Fleksibel
            </span>
        </div>

        @php
            $sectionMeta = [
                'quote' => [
                    'icon' => 'M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253',
                    'desc' => 'Ayat suci, petikan kitab suci, atau ungkapan doa restu.',
                ],
                'story' => [
                    'icon' => 'M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z',
                    'desc' => 'Tampilkan kisah cinta dan perjalanan menuju pernikahan.',
                ],
                'countdown' => [
                    'icon' => 'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z',
                    'desc' => 'Hitung mundur hari bahagia menuju waktu akad / resepsi.',
                ],
                'events' => [
                    'icon' => 'M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z',
                    'desc' => 'Jadwal akad nikah, resepsi, dan acara lainnya.',
                ],
                'location' => [
                    'icon' => 'M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z',
                    'desc' => 'Peta interaktif dan tombol penunjuk arah Google Maps.',
                ],
                'gallery' => [
                    'icon' => 'M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z',
                    'desc' => 'Koleksi foto prewedding atau momen kenangan.',
                ],
                'gift' => [
                    'icon' => 'M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z',
                    'desc' => 'Nomor rekening dan amplop digital untuk tanda kasih.',
                ],
                'rsvp' => [
                    'icon' => 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z',
                    'desc' => 'Formulir konfirmasi kehadiran tamu secara langsung.',
                ],
                'guestbook' => [
                    'icon' => 'M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z',
                    'desc' => 'Kolom ucapan selamat dan doa restu dari tamu undangan.',
                ],
                'music' => [
                    'icon' => 'M9 19V6l12-3v13M9 19c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zm12-3c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zM9 10l12-3',
                    'desc' => 'Pemutar lagu latar otomatis saat undangan dibuka.',
                ],
            ];
        @endphp

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            @foreach($availableSections as $key => $section)
            @php
                $isAllowed = $currentConfig[$key]['allowed'] ?? true;
                if (!$isAllowed) {
                    continue;
                }
                $isEnabled = $currentConfig[$key]['enabled'] ?? $section['enabled'];
                $title = $currentConfig[$key]['title'] ?? $section['title'];
                $meta = $sectionMeta[$key] ?? ['icon' => 'M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z', 'desc' => 'Bagian modul undangan.'];
            @endphp
            <div class="p-4 rounded-xl border border-stone-200/80 bg-stone-50/50 hover:bg-white hover:border-stone-300 transition-all flex flex-col justify-between"
                 x-data="{ enabled: {{ $isEnabled ? 'true' : 'false' }} }">
                
                <div>
                    <div class="flex items-center justify-between gap-3 mb-2">
                        <div class="flex items-center gap-2.5">
                            <div class="p-2 rounded-lg bg-stone-100 text-stone-700">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="{{ $meta['icon'] }}"/>
                                </svg>
                            </div>
                            <span class="text-xs font-bold text-stone-800 uppercase tracking-wide block">{{ $section['title'] }}</span>
                        </div>

                        {{-- Toggle Switch --}}
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input type="hidden" name="sections[{{ $key }}]" value="0">
                            <input type="checkbox" name="sections[{{ $key }}]" value="1"
                                   x-model="enabled"
                                   class="sr-only peer">
                            <div class="w-9 h-5 bg-stone-300 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-stone-300 after:border after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-stone-900"></div>
                        </label>
                    </div>

                    <p class="text-[11px] text-stone-500 leading-relaxed mb-3">
                        {{ $meta['desc'] }}
                    </p>
                </div>

                <div class="pt-2 border-t border-stone-200/60">
                    <label class="block text-[10px] uppercase font-semibold text-stone-400 mb-1">Judul Bagian:</label>
                    <input type="text" name="section_titles[{{ $key }}]"
                           value="{{ old('section_titles.'.$key, $title) }}"
                           placeholder="{{ $section['title'] }}"
                           class="w-full text-xs bg-white border border-stone-200 rounded-lg px-2.5 py-1.5 focus:border-stone-900 focus:outline-none">
                    @if($key === 'story')
                        <div class="mt-2 pt-2 border-t border-stone-200/40 flex items-center justify-between">
                            <span class="text-[10px] text-stone-400">Kelola teks/babak:</span>
                            <a href="{{ route('couple.love-story.index', $couple) }}"
                               class="text-[11px] font-semibold text-amber-700 hover:text-amber-900 flex items-center gap-1">
                                <span>Kisah Cinta &amp; Timeline</span>
                                <span>&rarr;</span>
                            </a>
                        </div>
                    @endif
                </div>
            </div>
            @endforeach
        </div>
    </div>

    {{-- 6. Background Music --}}
    @if($couple->isSectionAllowed('music'))
    @php
        $currentMode = old('music_mode', $couple->music_file ? 'custom' : ($couple->music_track_id ? 'library' : 'library'));
    @endphp
    <div class="bg-white rounded-2xl p-5 sm:p-6 border border-stone-200/80 shadow-xs"
         x-data="{
             mode: '{{ $currentMode }}',
             selectedTrackId: '{{ old('music_track_id', $couple->music_track_id ?? '') }}',
             previewAudioUrl: '{{ $couple->music_url ?? '' }}',
             currentPreviewId: null,
             playingPreview: false,
             audioEl: null,
             init() {
                 this.audioEl = document.getElementById('setting-music-preview');
             },
             playTrackPreview(id, url) {
                 if (this.currentPreviewId === id && this.playingPreview) {
                     this.audioEl.pause();
                     this.playingPreview = false;
                 } else {
                     this.audioEl.src = url;
                     this.audioEl.play();
                     this.currentPreviewId = id;
                     this.playingPreview = true;
                     this.audioEl.onended = () => { this.playingPreview = false; };
                 }
             },
             selectTrack(id, url) {
                 this.selectedTrackId = id;
                 this.mode = 'library';
                 this.previewAudioUrl = url;
             }
         }">
        
        <audio id="setting-music-preview" class="hidden"></audio>

        <div class="mb-5 pb-4 border-b border-stone-100 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
            <div>
                <h2 class="text-base font-semibold text-stone-900">Musik Latar Undangan (Background Music)</h2>
                <p class="text-xs text-stone-500 mt-0.5">
                    Pilih lagu dari Pustaka Musik TemanHidup atau unggah file audio lagu pilihan Anda sendiri.
                </p>
            </div>
            <span class="text-xs font-medium text-amber-700 bg-amber-50 border border-amber-200 px-3 py-1 rounded-full self-start sm:self-auto">
                🎵 Pemutar Musik
            </span>
        </div>

        {{-- Current Active Track Banner --}}
        <div class="mb-5 p-4 rounded-xl border flex flex-col sm:flex-row sm:items-center justify-between gap-4 transition-all"
             :class="previewAudioUrl ? 'bg-amber-50/50 border-amber-200/80 text-amber-950' : 'bg-stone-50 border-stone-200 text-stone-600'">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-amber-500/10 border border-amber-500/20 text-amber-600 flex items-center justify-center shrink-0">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19V6l12-3v13M9 19c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zm12-3c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zM9 10l12-3"/>
                    </svg>
                </div>
                <div>
                    <span class="text-[10px] uppercase font-bold tracking-wider text-amber-700 block">Lagu Aktif Saat Ini:</span>
                    <p class="text-xs font-bold text-stone-900 mt-0.5">
                        {{ $couple->music_title ?: 'Belum ada lagu yang dipilih' }}
                    </p>
                </div>
            </div>

            @if($couple->music_url)
            <div class="flex items-center gap-2">
                <audio controls preload="none" class="h-8 max-w-[220px]">
                    <source src="{{ $couple->music_url }}" type="audio/mpeg">
                </audio>
            </div>
            @endif
        </div>

        {{-- Mode Selector Tabs --}}
        <div class="flex items-center gap-2 border-b border-stone-200 mb-5">
            <button type="button"
                    @click="mode = 'library'"
                    :class="mode === 'library' ? 'border-amber-600 text-amber-700 font-bold' : 'border-transparent text-stone-500 hover:text-stone-700 font-medium'"
                    class="pb-3 px-3 text-xs border-b-2 transition-all flex items-center gap-2 cursor-pointer">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"/>
                </svg>
                <span>Pilih dari Pustaka Musik</span>
            </button>

            @if($couple->canUseCustomMusic())
            <button type="button"
                    @click="mode = 'custom'"
                    :class="mode === 'custom' ? 'border-amber-600 text-amber-700 font-bold' : 'border-transparent text-stone-500 hover:text-stone-700 font-medium'"
                    class="pb-3 px-3 text-xs border-b-2 transition-all flex items-center gap-2 cursor-pointer">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/>
                </svg>
                <span>Unggah File Lagu Sendiri</span>
            </button>
            @else
            <button type="button"
                    @click="$dispatch('open-upsell', {
                        title: '🎵 Upload Lagu MP3 Sendiri',
                        message: 'Fitur mengunggah lagu MP3 custom sendiri tersedia mulai dari <strong>Paket Silver (Rp 99.000)</strong> dan <strong>Gold VIP</strong>.<br><br>Pada paket <strong>{{ $couple->plan_label }}</strong>, Anda dapat bebas memilih lagu dari <strong>Pustaka Musik Lengkap</strong> bawaan TemanHidup!',
                        icon: '🎵'
                    })"
                    class="pb-3 px-3 text-xs border-b-2 border-transparent text-stone-400 hover:text-amber-800 font-medium transition-all flex items-center gap-1.5 cursor-pointer">
                <span>🔒 Unggah MP3 Sendiri</span>
                <span class="text-[9px] bg-amber-100 text-amber-900 border border-amber-300 font-bold px-1.5 py-0.5 rounded-full">Silver & Gold</span>
            </button>
            @endif
        </div>

        <input type="hidden" name="music_mode" :value="mode">

        {{-- Option 1: Music Library --}}
        <div x-show="mode === 'library'" class="space-y-4">
            <p class="text-xs text-stone-500">
                Pilih salah satu lagu romantis berkualitas tinggi di bawah ini. Anda dapat mendengarkan cuplikannya terlebih dahulu.
            </p>

            @if($musicTracks->isEmpty())
            <div class="p-6 text-center rounded-xl bg-stone-50 border border-stone-200 text-stone-500">
                <p class="text-xs">Belum ada lagu di pustaka musik. Anda dapat mengunggah file musik sendiri melalui tab di atas.</p>
            </div>
            @else
            <div class="grid grid-cols-1 md:grid-cols-2 gap-3 max-h-96 overflow-y-auto pr-1">
                @foreach($musicTracks as $track)
                <div class="p-3.5 rounded-xl border transition-all cursor-pointer flex items-center justify-between gap-3"
                     :class="selectedTrackId == '{{ $track->id }}' ? 'bg-amber-50/80 border-amber-500 shadow-xs ring-1 ring-amber-400' : 'bg-stone-50/70 border-stone-200/80 hover:bg-white hover:border-stone-300'"
                     @click="selectTrack('{{ $track->id }}', '{{ $track->audio_url }}')">
                    
                    <div class="flex items-center gap-3 min-w-0">
                        <input type="radio"
                               name="music_track_id"
                               value="{{ $track->id }}"
                               x-model="selectedTrackId"
                               class="text-amber-600 focus:ring-amber-500 h-4 w-4 border-stone-300">
                        
                        <div class="min-w-0">
                            <p class="text-xs font-bold text-stone-900 truncate">{{ $track->title }}</p>
                            <div class="flex items-center gap-2 mt-0.5">
                                <span class="text-[11px] text-stone-500 truncate">{{ $track->artist ?: 'TemanHidup Collection' }}</span>
                                <span class="text-[9px] px-2 py-0.5 rounded-full bg-stone-200/80 text-stone-600 font-semibold shrink-0">
                                    {{ $track->category ?: 'Romantis' }}
                                </span>
                            </div>
                        </div>
                    </div>

                    {{-- Play / Pause Preview Button --}}
                    <button type="button"
                            @click.stop="playTrackPreview('{{ $track->id }}', '{{ $track->audio_url }}')"
                            class="p-2 rounded-lg bg-white border border-stone-200 text-stone-700 hover:bg-amber-50 hover:text-amber-700 hover:border-amber-300 transition-colors shrink-0 shadow-2xs cursor-pointer"
                            title="Putar Cuplikan">
                        <template x-if="currentPreviewId === '{{ $track->id }}' && playingPreview">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-amber-600 animate-pulse" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 9v6m4-6v6m7-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </template>
                        <template x-if="!(currentPreviewId === '{{ $track->id }}' && playingPreview)">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-stone-600" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M8 5v14l11-7z"/>
                            </svg>
                        </template>
                    </button>
                </div>
                @endforeach
            </div>
            @endif
        </div>

        {{-- Option 2: Custom Upload --}}
        <div x-show="mode === 'custom'" class="space-y-4" style="display: none;">
            <div class="p-5 rounded-xl bg-stone-50 border border-stone-200/80 space-y-3">
                <div>
                    <label class="block text-xs font-semibold text-stone-800 mb-1">Unggah File Audio Lagu Anda Sendiri</label>
                    <p class="text-xs text-stone-500 mb-3">
                        Format didukung: <strong>MP3, WAV, M4A, OGG, AAC</strong>.
                        Maksimal ukuran file: <strong>5 MB</strong> (dibatasi demi menghemat penyimpanan &amp; kenyamanan kuota tamu).
                    </p>
                    <input type="file"
                           name="music_file"
                           accept="audio/mpeg,audio/mp3,audio/wav,audio/ogg,audio/m4a,audio/aac"
                           class="block w-full text-xs text-stone-500 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-stone-900 file:text-white hover:file:bg-stone-800 cursor-pointer">
                    @error('music_file')
                        <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                @if($couple->music_file)
                <div class="pt-3 border-t border-stone-200 flex items-center justify-between gap-2">
                    <span class="text-xs text-emerald-700 font-medium">✓ File audio kustom saat ini tersimpan</span>
                    <label class="flex items-center gap-1.5 text-xs text-rose-600 cursor-pointer">
                        <input type="checkbox" name="remove_music" value="1" class="rounded text-rose-600">
                        <span>Hapus File Audio Kustom</span>
                    </label>
                </div>
                @endif
            </div>
        </div>

    </div>
    @endif

    {{-- Submit Actions --}}
    <div class="pt-4 flex flex-col sm:flex-row items-center justify-between gap-4">
        <a href="{{ route('invite.show', $couple) }}" target="_blank"
           class="text-xs text-stone-600 hover:text-stone-900 underline font-medium order-2 sm:order-1">
            Lihat hasil tampilan undangan saat ini ↗
        </a>

        <button type="submit" id="save-settings"
                class="w-full sm:w-auto px-8 py-3 bg-stone-900 text-white text-xs font-semibold uppercase tracking-wider rounded-xl hover:bg-stone-800 transition-colors shadow-xs order-1 sm:order-2">
            Simpan Pengaturan Undangan
        </button>
    </div>
</form>

@endsection
