@extends('couple.layouts.dashboard')
@section('title', 'Pengaturan Mempelai & Undangan')

@section('dashboard-content')

<div x-data="{ activeTab: 'couple' }" class="space-y-5 sm:space-y-6 pb-28 sm:pb-12 max-w-6xl mx-auto">

    {{-- ─── PAGE HEADER & QUICK ACTIONS ───────────────────────────────── --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 sm:gap-4 pb-3 sm:pb-4 border-b border-stone-200/80">
        <div>
            <div class="flex items-center gap-2">
                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider bg-stone-900 text-white">
                    Data Inti
                </span>
                <span class="text-xs text-stone-400">Pengaturan Undangan</span>
            </div>
            <h1 class="text-2xl sm:text-3xl font-light text-stone-900 mt-1" style="font-family: 'Cormorant Garamond', serif; font-weight: 600;">
                Pengaturan Mempelai &amp; Undangan
            </h1>
            <p class="text-xs sm:text-sm text-stone-500 mt-0.5 leading-relaxed">
                Kelola profil pengantin, jadwal &amp; lokasi acara, kutipan doa, serta musik latar undangan Anda.
            </p>
        </div>

        <div class="flex items-center gap-2 shrink-0 pt-1 sm:pt-0">
            <a href="{{ route('couple.builder.index', $couple) }}"
               class="flex-1 sm:flex-initial px-3.5 sm:px-4 py-2.5 bg-gradient-to-r from-amber-500 to-amber-600 hover:from-amber-400 hover:to-amber-500 text-stone-950 rounded-xl text-xs font-bold transition-all flex items-center justify-center gap-1.5 shadow-sm shadow-amber-500/20 active:scale-95 cursor-pointer">
                <span>🎨</span>
                <span>Visual Builder (Live)</span>
            </a>

            <a href="{{ route('invite.show', $couple) }}" target="_blank"
               class="px-3 py-2.5 bg-white border border-stone-200/90 hover:border-stone-300 text-stone-700 hover:text-stone-900 rounded-xl text-xs font-semibold transition-colors flex items-center gap-1 shadow-2xs">
                <span>Lihat</span>
                <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5 opacity-60" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                </svg>
            </a>
        </div>
    </div>

    {{-- Error Banner --}}
    @if ($errors->any())
    <div class="bg-rose-50 border border-rose-200 text-rose-800 px-4 py-3 rounded-2xl text-xs space-y-1 shadow-2xs">
        <p class="font-semibold flex items-center gap-1.5">
            <span>⚠️</span>
            <span>Mohon periksa kembali isian formulir berikut:</span>
        </p>
        <ul class="list-disc list-inside space-y-0.5 pl-4">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    {{-- Success Notification --}}
    @if (session('success'))
    <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-2xl text-xs font-semibold flex items-center gap-2 shadow-2xs">
        <span>✓</span>
        <span>{{ session('success') }}</span>
    </div>
    @endif

    {{-- ─── MAIN SETTINGS FORM ─────────────────────────────────────────── --}}
    <form method="POST" action="{{ route('couple.invitation-settings.update', $couple) }}" enctype="multipart/form-data" id="invitation-settings-form" class="space-y-5 sm:space-y-6">
        @csrf
        @method('PUT')

        {{-- ─── MOBILE-FRIENDLY SEGMENTED TABS ─────────────────────────── --}}
        <div class="bg-stone-200/70 p-1 sm:p-1.5 rounded-2xl flex items-center gap-1 overflow-x-auto select-none shadow-inner border border-stone-200/80 -mx-1 px-1 sm:mx-0 sm:px-1.5 scrollbar-none">
            <button type="button"
                    @click="activeTab = 'couple'"
                    :class="activeTab === 'couple' ? 'bg-white text-stone-950 font-bold shadow-xs' : 'text-stone-600 hover:text-stone-900 font-medium'"
                    class="flex-1 min-h-[42px] px-3 sm:px-4 py-2 rounded-xl text-xs flex items-center justify-center gap-1.5 sm:gap-2 transition-all whitespace-nowrap cursor-pointer">
                <span>💍</span>
                <span>Mempelai &amp; Foto</span>
            </button>

            <button type="button"
                    @click="activeTab = 'location'"
                    :class="activeTab === 'location' ? 'bg-white text-stone-950 font-bold shadow-xs' : 'text-stone-600 hover:text-stone-900 font-medium'"
                    class="flex-1 min-h-[42px] px-3 sm:px-4 py-2 rounded-xl text-xs flex items-center justify-center gap-1.5 sm:gap-2 transition-all whitespace-nowrap cursor-pointer">
                <span>📍</span>
                <span>Waktu &amp; Lokasi</span>
            </button>

            <button type="button"
                    @click="activeTab = 'quote'"
                    :class="activeTab === 'quote' ? 'bg-white text-stone-950 font-bold shadow-xs' : 'text-stone-600 hover:text-stone-900 font-medium'"
                    class="flex-1 min-h-[42px] px-3 sm:px-4 py-2 rounded-xl text-xs flex items-center justify-center gap-1.5 sm:gap-2 transition-all whitespace-nowrap cursor-pointer">
                <span>🕊️</span>
                <span>Kutipan &amp; Doa</span>
            </button>

            @if($couple->isSectionAllowed('music'))
            <button type="button"
                    @click="activeTab = 'music'"
                    :class="activeTab === 'music' ? 'bg-white text-stone-950 font-bold shadow-xs' : 'text-stone-600 hover:text-stone-900 font-medium'"
                    class="flex-1 min-h-[42px] px-3 sm:px-4 py-2 rounded-xl text-xs flex items-center justify-center gap-1.5 sm:gap-2 transition-all whitespace-nowrap cursor-pointer">
                <span>🎵</span>
                <span>Musik Latar</span>
            </button>
            @endif
        </div>

        {{-- ═══════════════════════════════════════════════════════════════ --}}
        {{-- TAB 1: 💍 BIODATA MEMPELAI & FOTO SAMPUL                         --}}
        {{-- ═══════════════════════════════════════════════════════════════ --}}
        <div x-show="activeTab === 'couple'" x-cloak class="space-y-5 sm:space-y-6">

            {{-- Bride & Groom Profiles --}}
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-5 sm:gap-6">

                {{-- ─── MEMPELAI WANITA (BRIDE) ───────────────────────── --}}
                <div class="bg-white rounded-2xl sm:rounded-3xl p-4 sm:p-6 border border-stone-200/80 shadow-xs space-y-4"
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
                    
                    <div class="flex items-center justify-between pb-3 border-b border-stone-100">
                        <div class="flex items-center gap-2.5">
                            <div class="w-8 h-8 rounded-full bg-rose-100 text-rose-700 flex items-center justify-center text-sm font-bold shrink-0">
                                👰
                            </div>
                            <div>
                                <h2 class="text-sm font-bold text-stone-900">Mempelai Wanita (Bride)</h2>
                                <p class="text-[11px] text-stone-400">Profil &amp; biodata pengantin wanita</p>
                            </div>
                        </div>
                        <span class="text-[10px] font-bold uppercase tracking-wider text-rose-700 bg-rose-50 px-2.5 py-1 rounded-full border border-rose-200">
                            Wanita
                        </span>
                    </div>

                    {{-- Mobile-friendly Photo Avatar Card --}}
                    <div class="flex items-center gap-3.5 p-3 rounded-2xl bg-stone-50/80 border border-stone-200/70">
                        <div class="relative w-18 h-22 sm:w-20 sm:h-24 rounded-xl overflow-hidden bg-stone-200 border border-stone-300 shrink-0 shadow-inner flex items-center justify-center">
                            <template x-if="photoPreview">
                                <img :src="photoPreview" alt="Foto Mempelai Wanita" class="w-full h-full object-cover">
                            </template>
                            <template x-if="!photoPreview">
                                <div class="text-stone-400 text-center p-1">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 mx-auto opacity-40" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                    </svg>
                                    <span class="text-[9px] block font-medium mt-0.5">Belum Ada</span>
                                </div>
                            </template>
                        </div>

                        <div class="space-y-1.5 flex-1 min-w-0">
                            <label class="block text-xs font-bold text-stone-800">Foto Profil Wanita</label>
                            <input type="file"
                                   name="bride_photo"
                                   x-ref="brideInput"
                                   @change="fileChosen($event)"
                                   accept="image/jpeg,image/png,image/webp"
                                   class="block w-full text-xs text-stone-500 file:mr-2 file:py-1.5 file:px-3 file:rounded-xl file:border-0 file:text-[11px] file:font-semibold file:bg-stone-900 file:text-white hover:file:bg-stone-800 cursor-pointer">
                            
                            <input type="hidden" name="remove_bride_photo" :value="removePhoto ? '1' : '0'">

                            <div class="flex items-center justify-between pt-0.5">
                                <span class="text-[10px] text-stone-400">JPG/PNG/WEBP (Maks 5MB)</span>
                                <template x-if="photoPreview">
                                    <button type="button" @click="clearPhoto()" class="text-[11px] text-rose-600 hover:text-rose-800 font-semibold cursor-pointer">
                                        ✕ Hapus
                                    </button>
                                </template>
                            </div>
                        </div>
                    </div>
                    @error('bride_photo')
                        <p class="text-xs text-rose-600">{{ $message }}</p>
                    @enderror

                    {{-- Bride Form Fields --}}
                    <div class="space-y-3">
                        <div>
                            <label class="block text-xs font-semibold text-stone-700 mb-1">Nama Lengkap &amp; Gelar *</label>
                            <input type="text"
                                   name="bride_name"
                                   value="{{ old('bride_name', $couple->bride_name) }}"
                                   required
                                   placeholder="Contoh: Siti Sarah Azhari, S.Kom"
                                   class="w-full text-sm sm:text-xs bg-stone-50/50 border border-stone-200 rounded-xl px-3.5 py-3 sm:py-2.5 focus:bg-white focus:border-stone-900 focus:outline-none transition-colors">
                            @error('bride_name')
                                <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div>
                                <label class="block text-xs font-semibold text-stone-700 mb-1">Nama Panggilan</label>
                                <input type="text"
                                       name="bride_nickname"
                                       value="{{ old('bride_nickname', $couple->bride_nickname) }}"
                                       placeholder="Contoh: Sarah"
                                       class="w-full text-sm sm:text-xs bg-stone-50/50 border border-stone-200 rounded-xl px-3.5 py-3 sm:py-2.5 focus:bg-white focus:border-stone-900 focus:outline-none transition-colors">
                                @error('bride_nickname')
                                    <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label class="block text-xs font-semibold text-stone-700 mb-1">Akun Instagram</label>
                                <div class="flex items-center">
                                    <span class="px-3 py-3 sm:py-2.5 text-xs bg-stone-100 border border-r-0 border-stone-200 rounded-l-xl text-stone-500 font-mono">@</span>
                                    <input type="text"
                                           name="bride_instagram"
                                           value="{{ old('bride_instagram', $couple->bride_instagram_clean) }}"
                                           placeholder="username_instagram"
                                           class="w-full text-sm sm:text-xs bg-stone-50/50 border border-stone-200 rounded-r-xl px-3.5 py-3 sm:py-2.5 focus:bg-white focus:border-stone-900 focus:outline-none font-mono transition-colors">
                                </div>
                                @error('bride_instagram')
                                    <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-stone-700 mb-1">Nama Orang Tua / Keterangan Keluarga</label>
                            <input type="text"
                                   name="bride_parents"
                                   value="{{ old('bride_parents', $couple->bride_parents) }}"
                                   placeholder="Contoh: Putri tercinta dari Bpk. Ir. H. Ahmad & Ibu Hj. Siti"
                                   class="w-full text-sm sm:text-xs bg-stone-50/50 border border-stone-200 rounded-xl px-3.5 py-3 sm:py-2.5 focus:bg-white focus:border-stone-900 focus:outline-none transition-colors">
                            @error('bride_parents')
                                <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                </div>

                {{-- ─── MEMPELAI PRIA (GROOM) ─────────────────────────── --}}
                <div class="bg-white rounded-2xl sm:rounded-3xl p-4 sm:p-6 border border-stone-200/80 shadow-xs space-y-4"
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
                    
                    <div class="flex items-center justify-between pb-3 border-b border-stone-100">
                        <div class="flex items-center gap-2.5">
                            <div class="w-8 h-8 rounded-full bg-blue-100 text-blue-700 flex items-center justify-center text-sm font-bold shrink-0">
                                🤵
                            </div>
                            <div>
                                <h2 class="text-sm font-bold text-stone-900">Mempelai Pria (Groom)</h2>
                                <p class="text-[11px] text-stone-400">Profil &amp; biodata pengantin pria</p>
                            </div>
                        </div>
                        <span class="text-[10px] font-bold uppercase tracking-wider text-blue-700 bg-blue-50 px-2.5 py-1 rounded-full border border-blue-200">
                            Pria
                        </span>
                    </div>

                    {{-- Mobile-friendly Photo Avatar Card --}}
                    <div class="flex items-center gap-3.5 p-3 rounded-2xl bg-stone-50/80 border border-stone-200/70">
                        <div class="relative w-18 h-22 sm:w-20 sm:h-24 rounded-xl overflow-hidden bg-stone-200 border border-stone-300 shrink-0 shadow-inner flex items-center justify-center">
                            <template x-if="photoPreview">
                                <img :src="photoPreview" alt="Foto Mempelai Pria" class="w-full h-full object-cover">
                            </template>
                            <template x-if="!photoPreview">
                                <div class="text-stone-400 text-center p-1">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 mx-auto opacity-40" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                    </svg>
                                    <span class="text-[9px] block font-medium mt-0.5">Belum Ada</span>
                                </div>
                            </template>
                        </div>

                        <div class="space-y-1.5 flex-1 min-w-0">
                            <label class="block text-xs font-bold text-stone-800">Foto Profil Pria</label>
                            <input type="file"
                                   name="groom_photo"
                                   x-ref="groomInput"
                                   @change="fileChosen($event)"
                                   accept="image/jpeg,image/png,image/webp"
                                   class="block w-full text-xs text-stone-500 file:mr-2 file:py-1.5 file:px-3 file:rounded-xl file:border-0 file:text-[11px] file:font-semibold file:bg-stone-900 file:text-white hover:file:bg-stone-800 cursor-pointer">
                            
                            <input type="hidden" name="remove_groom_photo" :value="removePhoto ? '1' : '0'">

                            <div class="flex items-center justify-between pt-0.5">
                                <span class="text-[10px] text-stone-400">JPG/PNG/WEBP (Maks 5MB)</span>
                                <template x-if="photoPreview">
                                    <button type="button" @click="clearPhoto()" class="text-[11px] text-rose-600 hover:text-rose-800 font-semibold cursor-pointer">
                                        ✕ Hapus
                                    </button>
                                </template>
                            </div>
                        </div>
                    </div>
                    @error('groom_photo')
                        <p class="text-xs text-rose-600">{{ $message }}</p>
                    @enderror

                    {{-- Groom Form Fields --}}
                    <div class="space-y-3">
                        <div>
                            <label class="block text-xs font-semibold text-stone-700 mb-1">Nama Lengkap &amp; Gelar *</label>
                            <input type="text"
                                   name="groom_name"
                                   value="{{ old('groom_name', $couple->groom_name) }}"
                                   required
                                   placeholder="Contoh: Muhammad Radityo Baskoro, S.T."
                                   class="w-full text-sm sm:text-xs bg-stone-50/50 border border-stone-200 rounded-xl px-3.5 py-3 sm:py-2.5 focus:bg-white focus:border-stone-900 focus:outline-none transition-colors">
                            @error('groom_name')
                                <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div>
                                <label class="block text-xs font-semibold text-stone-700 mb-1">Nama Panggilan</label>
                                <input type="text"
                                       name="groom_nickname"
                                       value="{{ old('groom_nickname', $couple->groom_nickname) }}"
                                       placeholder="Contoh: Radit"
                                       class="w-full text-sm sm:text-xs bg-stone-50/50 border border-stone-200 rounded-xl px-3.5 py-3 sm:py-2.5 focus:bg-white focus:border-stone-900 focus:outline-none transition-colors">
                                @error('groom_nickname')
                                    <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label class="block text-xs font-semibold text-stone-700 mb-1">Akun Instagram</label>
                                <div class="flex items-center">
                                    <span class="px-3 py-3 sm:py-2.5 text-xs bg-stone-100 border border-r-0 border-stone-200 rounded-l-xl text-stone-500 font-mono">@</span>
                                    <input type="text"
                                           name="groom_instagram"
                                           value="{{ old('groom_instagram', $couple->groom_instagram_clean) }}"
                                           placeholder="username_instagram"
                                           class="w-full text-sm sm:text-xs bg-stone-50/50 border border-stone-200 rounded-r-xl px-3.5 py-3 sm:py-2.5 focus:bg-white focus:border-stone-900 focus:outline-none font-mono transition-colors">
                                </div>
                                @error('groom_instagram')
                                    <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-stone-700 mb-1">Nama Orang Tua / Keterangan Keluarga</label>
                            <input type="text"
                                   name="groom_parents"
                                   value="{{ old('groom_parents', $couple->groom_parents) }}"
                                   placeholder="Contoh: Putra pertama dari Bpk. Bambang & Ibu Dewi"
                                   class="w-full text-sm sm:text-xs bg-stone-50/50 border border-stone-200 rounded-xl px-3.5 py-3 sm:py-2.5 focus:bg-white focus:border-stone-900 focus:outline-none transition-colors">
                            @error('groom_parents')
                                <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                </div>

            </div>

            {{-- ─── COUPLE / COVER PHOTO HERO CARD ─────────────────────── --}}
            <div class="bg-white rounded-2xl sm:rounded-3xl p-4 sm:p-6 border border-stone-200/80 shadow-xs"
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
                
                <div class="mb-4 pb-3 border-b border-stone-100 flex items-center justify-between">
                    <div>
                        <h2 class="text-sm font-bold text-stone-900">Foto Bersama &amp; Sampul Utama (Cover Hero)</h2>
                        <p class="text-[11px] text-stone-400">Digunakan pada amplop pembuka, banner hero, dan thumbnail share</p>
                    </div>
                    <span class="text-[10px] font-bold uppercase tracking-wider text-amber-800 bg-amber-50 px-2.5 py-1 rounded-full border border-amber-200">
                        Cover Hero
                    </span>
                </div>

                <div class="flex flex-col sm:flex-row items-center gap-4 sm:gap-5 p-3.5 sm:p-4 rounded-2xl bg-stone-50/80 border border-stone-200/70">
                    <div class="relative w-28 h-36 sm:w-32 sm:h-40 rounded-xl overflow-hidden bg-stone-200 border border-stone-300 shrink-0 shadow-inner flex items-center justify-center">
                        <template x-if="photoPreview">
                            <img :src="photoPreview" alt="Foto Pasangan Bersama" class="w-full h-full object-cover">
                        </template>
                        <template x-if="!photoPreview">
                            <div class="text-stone-400 text-center p-2">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 mx-auto opacity-40 mb-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                                <span class="text-[10px] block font-medium">Belum Ada</span>
                            </div>
                        </template>
                    </div>

                    <div class="space-y-2 flex-1 w-full text-center sm:text-left">
                        <div>
                            <label class="block text-xs font-bold text-stone-800 mb-0.5">Pilih Foto Berdua (Portrait)</label>
                            <p class="text-xs text-stone-500 mb-2">Disarankan foto portrait (3:4 atau 4:5). Sistem otomatis mengompresi ke WebP berkecepatan tinggi.</p>
                            <input type="file"
                                   name="couple_photo"
                                   x-ref="coupleInput"
                                   @change="fileChosen($event)"
                                   accept="image/jpeg,image/png,image/webp,image/jpg"
                                   class="block w-full text-xs text-stone-500 file:mr-2.5 file:py-1.5 file:px-3 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-stone-900 file:text-white hover:file:bg-stone-800 cursor-pointer">
                            
                            <input type="hidden" name="remove_couple_photo" :value="removePhoto ? '1' : '0'">
                        </div>

                        <div class="flex items-center justify-between pt-1">
                            <span class="text-[10px] text-stone-400">JPG, PNG, WEBP (Maks 10MB)</span>
                            <template x-if="photoPreview">
                                <button type="button" @click="clearPhoto()" class="text-xs text-rose-600 hover:text-rose-800 font-semibold cursor-pointer">
                                    ✕ Hapus Foto Bersama
                                </button>
                            </template>
                        </div>
                        @error('couple_photo')
                            <p class="text-xs text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

        </div>

        {{-- ═══════════════════════════════════════════════════════════════ --}}
        {{-- TAB 2: 📍 WAKTU & LOKASI ACARA                                    --}}
        {{-- ═══════════════════════════════════════════════════════════════ --}}
        <div x-show="activeTab === 'location'" x-cloak class="space-y-5 sm:space-y-6">

            <div class="bg-white rounded-2xl sm:rounded-3xl p-4 sm:p-6 border border-stone-200/80 shadow-xs space-y-5">
                <div class="pb-3 border-b border-stone-100 flex items-center justify-between">
                    <div>
                        <h2 class="text-sm font-bold text-stone-900">Waktu &amp; Tanggal Utama Acara</h2>
                        <p class="text-[11px] text-stone-400">Tanggal dan jam mulai untuk perhitungan hitung mundur (countdown)</p>
                    </div>
                    <span class="text-[10px] font-bold uppercase tracking-wider text-blue-700 bg-blue-50 px-2.5 py-1 rounded-full border border-blue-200">
                        Jadwal
                    </span>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3.5 sm:gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-stone-700 mb-1">Tanggal Pernikahan Utama</label>
                        <input type="date"
                               name="wedding_date"
                               value="{{ old('wedding_date', $couple->wedding_date?->format('Y-m-d')) }}"
                               class="w-full text-sm sm:text-xs bg-stone-50/50 border border-stone-200 rounded-xl px-3.5 py-3 sm:py-2.5 focus:bg-white focus:border-stone-900 focus:outline-none transition-colors">
                        @error('wedding_date')
                            <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-stone-700 mb-1">Jam Acara Mulai (Countdown)</label>
                        <input type="time"
                               name="wedding_time"
                               value="{{ old('wedding_time', $couple->wedding_time ?? '08:00') }}"
                               class="w-full text-sm sm:text-xs bg-stone-50/50 border border-stone-200 rounded-xl px-3.5 py-3 sm:py-2.5 focus:bg-white focus:border-stone-900 focus:outline-none transition-colors">
                        @error('wedding_time')
                            <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-stone-700 mb-1">Zona Waktu Acara</label>
                        <select name="timezone"
                                class="w-full text-sm sm:text-xs bg-stone-50/50 border border-stone-200 rounded-xl px-3.5 py-3 sm:py-2.5 focus:bg-white focus:border-stone-900 focus:outline-none transition-colors">
                            <option value="Asia/Jakarta" {{ old('timezone', $couple->timezone ?? 'Asia/Jakarta') === 'Asia/Jakarta' ? 'selected' : '' }}>WIB (UTC+7) — Jakarta, Jawa, Sumatera</option>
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
                </div>

                {{-- Venue Details & Google Maps --}}
                <div class="pt-4 border-t border-stone-100 space-y-4">
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3.5 sm:gap-4">
                        <div class="sm:col-span-1">
                            <label class="block text-xs font-semibold text-stone-700 mb-1">Nama Tempat / Gedung</label>
                            <input type="text"
                                   name="venue_name"
                                   value="{{ old('venue_name', $couple->venue_name) }}"
                                   placeholder="Contoh: Grand Ballroom Hotel Mulia"
                                   class="w-full text-sm sm:text-xs bg-stone-50/50 border border-stone-200 rounded-xl px-3.5 py-3 sm:py-2.5 focus:bg-white focus:border-stone-900 focus:outline-none transition-colors">
                            @error('venue_name')
                                <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="sm:col-span-2">
                            <label class="block text-xs font-semibold text-stone-700 mb-1">Alamat Lengkap</label>
                            <input type="text"
                                   name="venue_address"
                                   value="{{ old('venue_address', $couple->venue_address) }}"
                                   placeholder="Contoh: Jl. Asia Afrika Senayan No. 1, Gelora, Jakarta Pusat"
                                   class="w-full text-sm sm:text-xs bg-stone-50/50 border border-stone-200 rounded-xl px-3.5 py-3 sm:py-2.5 focus:bg-white focus:border-stone-900 focus:outline-none transition-colors">
                            @error('venue_address')
                                <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div>
                        <div class="flex items-center justify-between mb-1">
                            <label class="block text-xs font-semibold text-stone-700">Link Google Maps (Petunjuk Arah)</label>
                            <span class="text-[11px] text-stone-400">Contoh: https://maps.app.goo.gl/...</span>
                        </div>
                        <div class="relative">
                            <input type="url"
                                   name="venue_maps_url"
                                   id="venue_maps_url"
                                   value="{{ old('venue_maps_url', $couple->venue_maps_url) }}"
                                   placeholder="Tempel tautan Google Maps di sini (https://maps.app.goo.gl/...)"
                                   class="w-full text-sm sm:text-xs bg-stone-50/50 border border-stone-200 rounded-xl px-3.5 py-3 sm:py-2.5 focus:bg-white focus:border-stone-900 focus:outline-none pr-24 font-mono transition-colors">
                            
                            @if($couple->maps_url)
                            <a href="{{ $couple->maps_url }}" target="_blank" rel="noopener"
                               class="absolute right-2 top-1/2 -translate-y-1/2 px-2.5 py-1.5 bg-stone-100 hover:bg-stone-200 text-stone-700 rounded-lg text-xs font-semibold transition-colors flex items-center gap-1">
                                <span>Tes Link ↗</span>
                            </a>
                            @endif
                        </div>
                        <p class="text-[11px] text-stone-400 mt-1.5">
                            💡 Koordinat latitude &amp; longitude akan otomatis diekstrak dari link Google Maps untuk navigasi peta tamu.
                        </p>
                        @error('venue_maps_url')
                            <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

            </div>

        </div>

        {{-- ═══════════════════════════════════════════════════════════════ --}}
        {{-- TAB 3: 🕊️ KUTIPAN, AYAT SUCI & DOA                              --}}
        {{-- ═══════════════════════════════════════════════════════════════ --}}
        <div x-show="activeTab === 'quote'" x-cloak class="space-y-5 sm:space-y-6"
             x-data="{
                 presets: {
                     islam: {
                         arabic: 'وَمِنْ آيَاتِهِ أَنْ خَلَقَ لَكُم مِّنْ أَنفُسِكُمْ أَزْوَاجًا لِّتَسْكُنُوا إِلَيْهَا وَجَعَلَ بَيْنَكُم مَّوَدَّةً وَرَحْمَةً ۚ إِنَّ فِي ذَٰلِكَ لَآيَاتٍ لِّقَوْمٍ يَتَفَكَّرُونَ',
                         content: 'Dan di antara tanda-tanda (kebesaran)-Nya ialah Dia menciptakan pasangan-pasangan untukmu dari jenismu sendiri, agar kamu cenderung dan merasa tenteram kepadanya, dan Dia menjadikan di antaramu rasa kasih dan sayang. Sungguh, pada yang demikian itu benar-benar terdapat tanda-tanda bagi kaum yang berpikir.',
                         source: 'QS. Ar-Rum: 21'
                     },
                     kristen: {
                         arabic: '',
                         content: 'Kasih itu sabar; kasih itu murah hati; ia tidak cemburu. Ia tidak memegahkan diri dan tidak sombong. Ia tidak melakukan yang tidak sopan dan tidak mencari keuntungan diri sendiri. Ia tidak pemarah dan tidak menyimpan kesalahan orang lain.',
                         source: '1 Korintus 13:4-7'
                     },
                     katolik: {
                         arabic: '',
                         content: 'Demikianlah mereka bukan lagi dua, melainkan satu. Karena itu, apa yang telah dipersatukan Allah, tidak boleh diceraikan manusia.',
                         source: 'Matius 19:6'
                     },
                     hindu: {
                         arabic: 'इहैव स्तं मा वि यौष्टं विश्वमायुर्व्यश्नुतम् । क्रीळन्तौ पुत्रैर्नप्तृभिर्मोदमानौ स्वे गृहे ॥',
                         content: 'Tinggallah di sini bersama-sama, janganlah pernah berpisah; nikmatilah sepanjang hayat, bermain bersama anak dan cucu, bersukacitalah di rumahmu sendiri.',
                         source: 'Rg Veda X.85.42'
                     },
                     universal: {
                         arabic: '',
                         content: 'Aku mencintaimu bukan karena siapa dirimu, melainkan karena siapa aku saat bersamamu. Cinta sejati adalah dua jiwa yang bersatu dalam satu tujuan, saling menguatkan di setiap langkah perjalanan kehidupan.',
                         source: 'Kutipan Mutiara Cinta'
                     }
                 },
                 applyPreset(type) {
                     if (this.presets[type]) {
                         this.$refs.arabicInput.value = this.presets[type].arabic;
                         this.$refs.contentInput.value = this.presets[type].content;
                         this.$refs.sourceInput.value = this.presets[type].source;
                     }
                 }
             }">

            <div class="bg-white rounded-2xl sm:rounded-3xl p-4 sm:p-6 border border-stone-200/80 shadow-xs space-y-5">
                <div class="pb-3 border-b border-stone-100 flex items-center justify-between">
                    <div>
                        <h2 class="text-sm font-bold text-stone-900">Kutipan, Ayat Suci, &amp; Untaian Doa</h2>
                        <p class="text-[11px] text-stone-400">Pilih salah satu preset doa agama atau tulis kutipan cinta Anda sendiri</p>
                    </div>
                    <span class="text-[10px] font-bold uppercase tracking-wider text-emerald-700 bg-emerald-50 px-2.5 py-1 rounded-full border border-emerald-200">
                        Ayat &amp; Doa
                    </span>
                </div>

                {{-- Preset Quick Pills --}}
                <div>
                    <label class="block text-[11px] font-bold uppercase tracking-wider text-stone-400 mb-2">Pilihan Cepat Template Kutipan:</label>
                    <div class="flex flex-wrap gap-2">
                        <button type="button"
                                @click="applyPreset('islam')"
                                class="px-3 py-2 rounded-xl bg-stone-100 hover:bg-stone-200 text-stone-800 text-xs font-semibold transition-colors flex items-center gap-1.5 cursor-pointer active:scale-95">
                            <span>🕌</span>
                            <span>Islam (Ar-Rum: 21)</span>
                        </button>

                        <button type="button"
                                @click="applyPreset('kristen')"
                                class="px-3 py-2 rounded-xl bg-stone-100 hover:bg-stone-200 text-stone-800 text-xs font-semibold transition-colors flex items-center gap-1.5 cursor-pointer active:scale-95">
                            <span>✝️</span>
                            <span>Kristen (1 Korintus 13)</span>
                        </button>

                        <button type="button"
                                @click="applyPreset('katolik')"
                                class="px-3 py-2 rounded-xl bg-stone-100 hover:bg-stone-200 text-stone-800 text-xs font-semibold transition-colors flex items-center gap-1.5 cursor-pointer active:scale-95">
                            <span>⛪</span>
                            <span>Katolik (Matius 19:6)</span>
                        </button>

                        <button type="button"
                                @click="applyPreset('hindu')"
                                class="px-3 py-2 rounded-xl bg-stone-100 hover:bg-stone-200 text-stone-800 text-xs font-semibold transition-colors flex items-center gap-1.5 cursor-pointer active:scale-95">
                            <span>🕉️</span>
                            <span>Hindu (Rg Veda)</span>
                        </button>

                        <button type="button"
                                @click="applyPreset('universal')"
                                class="px-3 py-2 rounded-xl bg-stone-100 hover:bg-stone-200 text-stone-800 text-xs font-semibold transition-colors flex items-center gap-1.5 cursor-pointer active:scale-95">
                            <span>🌸</span>
                            <span>Universal / Romantis</span>
                        </button>
                    </div>
                </div>

                {{-- Quote Input Fields --}}
                <div class="space-y-3 pt-2">
                    <div>
                        <label class="block text-xs font-semibold text-stone-700 mb-1">Teks Bahasa Asli / Arab / Sansekerta (Opsional)</label>
                        <textarea name="quote_arabic"
                                  x-ref="arabicInput"
                                  rows="2"
                                  dir="rtl"
                                  placeholder="وَمِنْ آيَاتِهِ أَنْ خَلَقَ لَكُم مِّنْ أَنفُسِكُمْ أَزْوَاجًا..."
                                  class="w-full text-base font-serif bg-stone-50/50 border border-stone-200 rounded-xl px-3.5 py-3 sm:py-2.5 focus:bg-white focus:border-stone-900 focus:outline-none leading-relaxed transition-colors">{{ old('quote_arabic', $couple->quote_arabic) }}</textarea>
                        @error('quote_arabic')
                            <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-stone-700 mb-1">Terjemahan / Isi Pesan Doa</label>
                        <textarea name="quote_content"
                                  x-ref="contentInput"
                                  rows="3"
                                  placeholder="Tuliskan terjemahan ayat suci atau kutipan mutiara cinta..."
                                  class="w-full text-sm sm:text-xs bg-stone-50/50 border border-stone-200 rounded-xl px-3.5 py-3 sm:py-2.5 focus:bg-white focus:border-stone-900 focus:outline-none leading-relaxed transition-colors">{{ old('quote_content', $couple->quote_content) }}</textarea>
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
                               class="w-full text-sm sm:text-xs bg-stone-50/50 border border-stone-200 rounded-xl px-3.5 py-3 sm:py-2.5 focus:bg-white focus:border-stone-900 focus:outline-none transition-colors">
                        @error('quote_source')
                            <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                {{-- Hint for Visual Builder --}}
                <div class="p-3.5 bg-amber-500/10 border border-amber-500/20 rounded-xl text-amber-900 text-xs flex flex-col sm:flex-row sm:items-center justify-between gap-2.5">
                    <div class="flex items-center gap-2">
                        <span>💡</span>
                        <span>Anda juga dapat mengedit langsung teks kutipan ini secara visual di <strong>Visual Builder</strong>.</span>
                    </div>
                    <a href="{{ route('couple.builder.index', $couple) }}" class="text-xs font-bold text-amber-800 hover:text-amber-950 underline self-start sm:self-auto">
                        Buka Visual Builder &rarr;
                    </a>
                </div>
            </div>

        </div>

        {{-- ═══════════════════════════════════════════════════════════════ --}}
        {{-- TAB 4: 🎵 MUSIK LATAR UNDANGAN                                    --}}
        {{-- ═══════════════════════════════════════════════════════════════ --}}
        @if($couple->isSectionAllowed('music'))
        @php
            $currentMode = old('music_mode', $couple->music_file ? 'custom' : ($couple->music_track_id ? 'library' : 'library'));
        @endphp
        <div x-show="activeTab === 'music'" x-cloak class="space-y-5 sm:space-y-6"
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

            <div class="bg-white rounded-2xl sm:rounded-3xl p-4 sm:p-6 border border-stone-200/80 shadow-xs space-y-5">
                <div class="pb-3 border-b border-stone-100 flex items-center justify-between">
                    <div>
                        <h2 class="text-sm font-bold text-stone-900">Musik Latar Undangan (Background Music)</h2>
                        <p class="text-[11px] text-stone-400">Pilih dari Pustaka Musik TemanHidup atau unggah lagu pilihan Anda sendiri</p>
                    </div>
                    <span class="text-[10px] font-bold uppercase tracking-wider text-amber-700 bg-amber-50 px-2.5 py-1 rounded-full border border-amber-200">
                        Audio
                    </span>
                </div>

                {{-- Active Track Hero Banner --}}
                <div class="p-3.5 sm:p-4 rounded-2xl border flex flex-col sm:flex-row sm:items-center justify-between gap-3.5 transition-all"
                     :class="previewAudioUrl ? 'bg-amber-50/50 border-amber-200/80 text-amber-950' : 'bg-stone-50 border-stone-200 text-stone-600'">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-amber-500/10 border border-amber-500/20 text-amber-700 flex items-center justify-center shrink-0">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19V6l12-3v13M9 19c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zm12-3c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zM9 10l12-3"/>
                            </svg>
                        </div>
                        <div>
                            <span class="text-[10px] uppercase font-bold tracking-wider text-amber-700 block">Lagu Aktif:</span>
                            <p class="text-xs font-bold text-stone-900 mt-0.5">
                                {{ $couple->music_title ?: 'Belum ada lagu yang dipilih' }}
                            </p>
                        </div>
                    </div>

                    @if($couple->music_url)
                    <div class="flex items-center gap-2 w-full sm:w-auto">
                        <audio controls preload="none" class="h-8 w-full sm:w-56">
                            <source src="{{ $couple->music_url }}" type="audio/mpeg">
                        </audio>
                    </div>
                    @endif
                </div>

                {{-- Mode Selector Tabs --}}
                <div class="flex items-center gap-2 border-b border-stone-200">
                    <button type="button"
                            @click="mode = 'library'"
                            :class="mode === 'library' ? 'border-amber-600 text-amber-700 font-bold' : 'border-transparent text-stone-500 hover:text-stone-700 font-medium'"
                            class="pb-3 px-3 text-xs border-b-2 transition-all flex items-center gap-2 cursor-pointer">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"/>
                        </svg>
                        <span>Pilih dari Pustaka</span>
                    </button>

                    @if($couple->canUseCustomMusic())
                    <button type="button"
                            @click="mode = 'custom'"
                            :class="mode === 'custom' ? 'border-amber-600 text-amber-700 font-bold' : 'border-transparent text-stone-500 hover:text-stone-700 font-medium'"
                            class="pb-3 px-3 text-xs border-b-2 transition-all flex items-center gap-2 cursor-pointer">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/>
                        </svg>
                        <span>Unggah MP3 Sendiri</span>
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

                {{-- Mode 1: Library --}}
                <div x-show="mode === 'library'" class="space-y-4">
                    @if($musicTracks->isEmpty())
                    <div class="p-6 text-center rounded-2xl bg-stone-50 border border-stone-200 text-stone-500">
                        <p class="text-xs">Belum ada lagu di pustaka musik.</p>
                    </div>
                    @else
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-3 max-h-96 overflow-y-auto pr-1">
                        @foreach($musicTracks as $track)
                        <div class="p-3.5 rounded-2xl border transition-all cursor-pointer flex items-center justify-between gap-3"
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

                            {{-- Play Preview --}}
                            <button type="button"
                                    @click.stop="playTrackPreview('{{ $track->id }}', '{{ $track->audio_url }}')"
                                    class="p-2.5 rounded-xl bg-white border border-stone-200 text-stone-700 hover:bg-amber-50 hover:text-amber-700 hover:border-amber-300 transition-colors shrink-0 shadow-2xs cursor-pointer"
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

                {{-- Mode 2: Custom Upload --}}
                <div x-show="mode === 'custom'" class="space-y-4" style="display: none;">
                    <div class="p-4 sm:p-5 rounded-2xl bg-stone-50 border border-stone-200/80 space-y-3">
                        <div>
                            <label class="block text-xs font-semibold text-stone-800 mb-1">Unggah File Audio Lagu Anda Sendiri</label>
                            <p class="text-xs text-stone-500 mb-3">
                                Format: <strong>MP3, WAV, M4A, OGG, AAC</strong> (Maksimal 5MB).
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

        </div>
        @endif

        {{-- ─── QUICK CONTENT HUB SHORTCUT CARD ──────────────────────────── --}}
        <div class="p-4 sm:p-5 rounded-2xl sm:rounded-3xl bg-white border border-stone-200/80 shadow-xs space-y-3">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="text-xs font-bold text-stone-900 uppercase tracking-wider">Kelola Isi Modul Undangan</h3>
                    <p class="text-[11px] text-stone-500 mt-0.5">Tambah &amp; kelola detail konten setiap modul undangan Anda:</p>
                </div>
                <a href="{{ route('couple.builder.index', $couple) }}" class="text-xs font-bold text-amber-700 hover:text-amber-900 hidden sm:inline-flex items-center gap-1">
                    <span>Atur Tampilan di Visual Builder</span>
                    <span>&rarr;</span>
                </a>
            </div>

            <div class="grid grid-cols-2 sm:grid-cols-5 gap-2 pt-1">
                <a href="{{ route('couple.events.index', $couple) }}"
                   class="p-2.5 rounded-xl bg-stone-50 hover:bg-amber-50 hover:border-amber-200 border border-stone-200/70 text-center transition-all flex flex-col items-center gap-1">
                    <span class="text-base">📅</span>
                    <span class="text-[11px] font-bold text-stone-800">Acara &amp; Akad</span>
                </a>

                <a href="{{ route('couple.gallery.index', $couple) }}"
                   class="p-2.5 rounded-xl bg-stone-50 hover:bg-amber-50 hover:border-amber-200 border border-stone-200/70 text-center transition-all flex flex-col items-center gap-1">
                    <span class="text-base">📸</span>
                    <span class="text-[11px] font-bold text-stone-800">Galeri Foto</span>
                </a>

                <a href="{{ route('couple.gift-accounts.index', $couple) }}"
                   class="p-2.5 rounded-xl bg-stone-50 hover:bg-amber-50 hover:border-amber-200 border border-stone-200/70 text-center transition-all flex flex-col items-center gap-1">
                    <span class="text-base">💳</span>
                    <span class="text-[11px] font-bold text-stone-800">Amplop &amp; QRIS</span>
                </a>

                <a href="{{ route('couple.love-story.index', $couple) }}"
                   class="p-2.5 rounded-xl bg-stone-50 hover:bg-amber-50 hover:border-amber-200 border border-stone-200/70 text-center transition-all flex flex-col items-center gap-1">
                    <span class="text-base">📖</span>
                    <span class="text-[11px] font-bold text-stone-800">Kisah Cinta</span>
                </a>

                <a href="{{ route('couple.videos.index', $couple) }}"
                   class="col-span-2 sm:col-span-1 p-2.5 rounded-xl bg-stone-50 hover:bg-amber-50 hover:border-amber-200 border border-stone-200/70 text-center transition-all flex flex-col items-center gap-1">
                    <span class="text-base">🎬</span>
                    <span class="text-[11px] font-bold text-stone-800">Video Prewedding</span>
                </a>
            </div>
        </div>

        {{-- ─── STICKY BOTTOM SAVE ACTION BAR (POSITIONED ABOVE MOBILE BOTTOM NAV) ── --}}
        <div class="sticky bottom-[72px] sm:bottom-4 z-50 bg-stone-950/95 backdrop-blur-md text-white p-3 sm:p-4 rounded-2xl border border-stone-800 shadow-2xl flex items-center justify-between gap-3">
            <div class="flex items-center gap-2 text-xs min-w-0">
                <span class="w-2 h-2 rounded-full bg-amber-400 animate-pulse shrink-0"></span>
                <span class="text-stone-300 truncate hidden sm:inline">Perubahan siap disimpan</span>
                <span class="text-stone-300 truncate sm:hidden">Simpan perubahan</span>
            </div>

            <div class="flex items-center gap-2 shrink-0">
                <a href="{{ route('invite.show', $couple) }}" target="_blank"
                   class="px-3 py-2 bg-stone-800 hover:bg-stone-700 text-stone-300 hover:text-white text-xs font-semibold rounded-xl transition-colors hidden sm:inline-flex items-center gap-1">
                    <span>Lihat Hasil</span>
                    <span>↗</span>
                </a>

                <button type="submit" id="save-settings"
                        class="px-5 sm:px-6 py-2.5 bg-gradient-to-r from-amber-500 to-amber-600 hover:from-amber-400 hover:to-amber-500 text-stone-950 text-xs font-bold rounded-xl transition-all shadow-md shadow-amber-500/20 active:scale-95 cursor-pointer">
                    Simpan Pengaturan
                </button>
            </div>
        </div>

    </form>

</div>

@endsection
