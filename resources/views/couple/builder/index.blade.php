<!DOCTYPE html>
<html lang="id" class="h-full bg-stone-900">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Visual Builder — {{ $couple->bride_name }} & {{ $couple->groom_name }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,600;1,400&family=Instrument+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    @livewireStyles
    <style>
        [x-cloak] { display: none !important; }
        /* Custom scrollbar for inspector */
        .custom-scroll::-webkit-scrollbar { width: 6px; }
        .custom-scroll::-webkit-scrollbar-track { background: rgba(28, 25, 23, 0.5); }
        .custom-scroll::-webkit-scrollbar-thumb { background: rgba(214, 211, 209, 0.2); border-radius: 4px; }
        .custom-scroll::-webkit-scrollbar-thumb:hover { background: rgba(214, 211, 209, 0.4); }
    </style>
</head>
<body class="h-full text-stone-100 antialiased overflow-hidden font-sans selection:bg-amber-500 selection:text-stone-950"
      style="font-family: 'Instrument Sans', sans-serif;"
      x-data="visualBuilder()">

    <div class="h-full flex flex-col">

        {{-- ─── TOP BUILDER NAVBAR ─────────────────────────────────────────── --}}
        <header class="h-14 bg-stone-950 border-b border-stone-800 px-4 flex items-center justify-between shrink-0 z-30">
            {{-- Left: Back to Dashboard & Couple Name --}}
            <div class="flex items-center gap-3">
                <a href="{{ route('couple.dashboard', $couple) }}"
                   class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-stone-900 hover:bg-stone-800 text-stone-300 hover:text-white text-xs font-medium border border-stone-800 transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                    <span>Dashboard</span>
                </a>

                <div class="h-4 w-px bg-stone-800 hidden sm:block"></div>

                <div class="hidden sm:flex items-center gap-2">
                    <span class="text-sm font-semibold text-white truncate" style="font-family: 'Cormorant Garamond', serif; font-size: 1.1rem;">
                        {{ $couple->bride_name }} & {{ $couple->groom_name }}
                    </span>
                    <span class="px-2 py-0.5 rounded-full text-[10px] font-semibold bg-stone-900 border border-stone-800 text-stone-400">
                        Tema: <strong class="text-amber-400">{{ $couple->template?->name ?? 'Elegant' }}</strong>
                    </span>
                </div>
            </div>

            {{-- Center: Viewport Switcher & Guest Simulator --}}
            <div class="flex items-center gap-2">
                {{-- Viewport Mode Toggle --}}
                <div class="flex items-center bg-stone-900 border border-stone-800 rounded-xl p-1 shadow-inner">
                    <button type="button"
                            @click="setViewport('mobile')"
                            :class="viewportMode === 'mobile' ? 'bg-amber-500 text-stone-950 font-bold shadow-xs' : 'text-stone-400 hover:text-white'"
                            class="px-2.5 py-1 rounded-lg text-xs flex items-center gap-1.5 transition-all cursor-pointer"
                            title="Tampilan HP Smartphone">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                        </svg>
                        <span class="hidden md:inline">Mobile (390px)</span>
                    </button>

                    <button type="button"
                            @click="setViewport('tablet')"
                            :class="viewportMode === 'tablet' ? 'bg-amber-500 text-stone-950 font-bold shadow-xs' : 'text-stone-400 hover:text-white'"
                            class="px-2.5 py-1 rounded-lg text-xs flex items-center gap-1.5 transition-all cursor-pointer"
                            title="Tampilan Tablet">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                        </svg>
                        <span class="hidden md:inline">Tablet (768px)</span>
                    </button>

                    <button type="button"
                            @click="setViewport('desktop')"
                            :class="viewportMode === 'desktop' ? 'bg-amber-500 text-stone-950 font-bold shadow-xs' : 'text-stone-400 hover:text-white'"
                            class="px-2.5 py-1 rounded-lg text-xs flex items-center gap-1.5 transition-all cursor-pointer"
                            title="Tampilan Layar Penuh">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                        </svg>
                        <span class="hidden md:inline">Desktop</span>
                    </button>
                </div>

                {{-- Guest View Simulator --}}
                <div class="hidden lg:flex items-center gap-1.5 bg-stone-900 border border-stone-800 rounded-xl px-2.5 py-1">
                    <span class="text-[11px] text-stone-400">Pratinjau Tamu:</span>
                    <select x-model="simulatedGuest"
                            @change="changeSimulatedGuest()"
                            class="text-xs bg-stone-950 text-stone-200 border-0 rounded px-2 py-0.5 focus:ring-1 focus:ring-amber-500 focus:outline-none">
                        <option value="">Tamu Umum</option>
                        @foreach($sampleGuests as $sg)
                            <option value="{{ $sg->name }}">{{ $sg->name }} ({{ $sg->category_label }})</option>
                        @endforeach
                    </select>
                </div>
            </div>

            {{-- Right: Save Status & Live Preview Link --}}
            <div class="flex items-center gap-3">
                {{-- Live Save Indicator --}}
                <div class="flex items-center gap-1.5 text-xs">
                    <template x-if="saveStatus === 'saving'">
                        <span class="flex items-center gap-1 text-amber-400">
                            <svg class="animate-spin h-3.5 w-3.5 text-amber-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path>
                            </svg>
                            <span class="text-[11px] hidden sm:inline">Menyimpan...</span>
                        </span>
                    </template>
                    <template x-if="saveStatus === 'saved'">
                        <span class="flex items-center gap-1 text-emerald-400">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                            <span class="text-[11px] hidden sm:inline">Tersimpan</span>
                        </span>
                    </template>
                    <template x-if="saveStatus === 'error'">
                        <span class="flex items-center gap-1 text-rose-400">
                            <span class="text-xs">⚠️</span>
                            <span class="text-[11px] hidden sm:inline">Gagal menyimpan</span>
                        </span>
                    </template>
                </div>

                {{-- Open Public Live Invitation --}}
                <a href="{{ route('invite.show', $couple) }}" target="_blank"
                   class="px-3.5 py-1.5 bg-amber-500 hover:bg-amber-400 text-stone-950 rounded-xl text-xs font-semibold flex items-center gap-1.5 transition-colors shadow-xs">
                    <span>Lihat Undangan Tamu</span>
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                    </svg>
                </a>
            </div>
        </header>

        {{-- ─── MAIN WORKSPACE: SPLIT SCREEN (INSPECTOR + LIVE CANVAS) ─────── --}}
        <div class="flex-1 flex overflow-hidden relative">

            {{-- ─── LEFT PANEL: ACCORDION QUICK-INSPECTOR ──────────────────── --}}
            <aside class="w-full sm:w-96 md:w-[420px] bg-stone-950 border-r border-stone-800 flex flex-col shrink-0 z-20 overflow-hidden"
                   :class="sidebarOpen ? 'block' : 'hidden sm:block'">
                
                {{-- Inspector Header --}}
                <div class="px-5 py-3 border-b border-stone-800/80 flex items-center justify-between bg-stone-900/50">
                    <div class="flex items-center gap-2">
                        <span class="text-amber-400">🎨</span>
                        <h2 class="text-xs font-bold uppercase tracking-wider text-stone-200">Panel Editor Konten</h2>
                    </div>
                    <span class="text-[10px] text-stone-400 italic">Perubahan langsung tampil live</span>
                </div>

                {{-- Accordion Sections List --}}
                <div class="flex-1 overflow-y-auto custom-scroll p-4 space-y-3">

                    {{-- 1. BIODATA MEMPELAI --}}
                    <div class="rounded-2xl border transition-all overflow-hidden"
                         :class="activeSection === 'profile' ? 'bg-stone-900 border-amber-500/60 shadow-lg' : 'bg-stone-900/40 border-stone-800 hover:border-stone-700'">
                        <button type="button"
                                @click="toggleSectionAccordion('profile')"
                                class="w-full px-4 py-3 flex items-center justify-between text-left cursor-pointer">
                            <div class="flex items-center gap-2.5">
                                <span class="p-1.5 rounded-lg bg-stone-800 text-stone-300 text-xs">💍</span>
                                <div>
                                    <h3 class="text-xs font-bold text-stone-100">Profil Pasangan Mempelai</h3>
                                    <p class="text-[10px] text-stone-400">Nama, gelar, nama orang tua, instagram & foto</p>
                                </div>
                            </div>
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-stone-400 transition-transform duration-200"
                                 :class="activeSection === 'profile' ? 'rotate-180 text-amber-400' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </button>

                        <div x-show="activeSection === 'profile'" x-cloak class="p-4 pt-1 space-y-4 border-t border-stone-800">
                            
                            {{-- Mempelai Wanita --}}
                            <div class="p-3.5 rounded-xl bg-stone-950/70 border border-stone-800 space-y-3">
                                <div class="flex items-center justify-between pb-2 border-b border-stone-800">
                                    <span class="text-xs font-bold text-rose-400">👰 Mempelai Wanita (Bride)</span>
                                </div>

                                {{-- Bride Photo --}}
                                <div class="flex items-center gap-3">
                                    <div class="w-14 h-18 rounded-xl overflow-hidden bg-stone-800 border border-stone-700 shrink-0 relative flex items-center justify-center">
                                        <template x-if="form.bride_photo_url">
                                            <img :src="form.bride_photo_url" alt="Bride" class="w-full h-full object-cover">
                                        </template>
                                        <template x-if="!form.bride_photo_url">
                                            <span class="text-stone-500 text-xs">Foto</span>
                                        </template>
                                    </div>
                                    <div class="space-y-1.5 flex-1">
                                        <label class="block text-[11px] font-semibold text-stone-300">Unggah Foto Wanita</label>
                                        <input type="file" @change="uploadPhoto('bride_photo', $event)" accept="image/*"
                                               class="block w-full text-[10px] text-stone-400 file:mr-2 file:py-1 file:px-2.5 file:rounded-lg file:border-0 file:text-[10px] file:font-semibold file:bg-stone-800 file:text-white hover:file:bg-stone-700 cursor-pointer">
                                        <template x-if="form.bride_photo_url">
                                            <button type="button" @click="removePhoto('bride_photo')" class="text-[10px] text-rose-400 hover:text-rose-300 underline">
                                                Hapus Foto
                                            </button>
                                        </template>
                                    </div>
                                </div>

                                <div>
                                    <label class="block text-[11px] font-medium text-stone-300 mb-1">Nama Lengkap & Gelar</label>
                                    <input type="text" x-model="form.bride_name" id="field_bride_name"
                                           @input.debounce.400ms="saveField('bride_name', form.bride_name)"
                                           class="w-full text-xs bg-stone-900 border border-stone-700 rounded-lg px-3 py-2 text-white focus:border-amber-500 focus:outline-none">
                                </div>

                                <div>
                                    <label class="block text-[11px] font-medium text-stone-300 mb-1">Nama Panggilan</label>
                                    <input type="text" x-model="form.bride_nickname" id="field_bride_nickname"
                                           @input.debounce.400ms="saveField('bride_nickname', form.bride_nickname)"
                                           class="w-full text-xs bg-stone-900 border border-stone-700 rounded-lg px-3 py-2 text-white focus:border-amber-500 focus:outline-none">
                                </div>

                                <div>
                                    <label class="block text-[11px] font-medium text-stone-300 mb-1">Nama Orang Tua / Keluarga</label>
                                    <input type="text" x-model="form.bride_parents" id="field_bride_parents"
                                           @input.debounce.400ms="saveField('bride_parents', form.bride_parents)"
                                           placeholder="Contoh: Putri tercinta dari Bpk. Ahmad & Ibu Siti"
                                           class="w-full text-xs bg-stone-900 border border-stone-700 rounded-lg px-3 py-2 text-white focus:border-amber-500 focus:outline-none">
                                </div>

                                <div>
                                    <label class="block text-[11px] font-medium text-stone-300 mb-1">Akun Instagram</label>
                                    <div class="flex items-center">
                                        <span class="px-2.5 py-2 text-xs bg-stone-800 border border-r-0 border-stone-700 rounded-l-lg text-stone-400">@</span>
                                        <input type="text" x-model="form.bride_instagram" id="field_bride_instagram"
                                               @input.debounce.400ms="saveField('bride_instagram', form.bride_instagram)"
                                               placeholder="username_instagram"
                                               class="w-full text-xs bg-stone-900 border border-stone-700 rounded-r-lg px-3 py-2 text-white focus:border-amber-500 focus:outline-none">
                                    </div>
                                </div>
                            </div>

                            {{-- Mempelai Pria --}}
                            <div class="p-3.5 rounded-xl bg-stone-950/70 border border-stone-800 space-y-3">
                                <div class="flex items-center justify-between pb-2 border-b border-stone-800">
                                    <span class="text-xs font-bold text-blue-400">🤵 Mempelai Pria (Groom)</span>
                                </div>

                                {{-- Groom Photo --}}
                                <div class="flex items-center gap-3">
                                    <div class="w-14 h-18 rounded-xl overflow-hidden bg-stone-800 border border-stone-700 shrink-0 relative flex items-center justify-center">
                                        <template x-if="form.groom_photo_url">
                                            <img :src="form.groom_photo_url" alt="Groom" class="w-full h-full object-cover">
                                        </template>
                                        <template x-if="!form.groom_photo_url">
                                            <span class="text-stone-500 text-xs">Foto</span>
                                        </template>
                                    </div>
                                    <div class="space-y-1.5 flex-1">
                                        <label class="block text-[11px] font-semibold text-stone-300">Unggah Foto Pria</label>
                                        <input type="file" @change="uploadPhoto('groom_photo', $event)" accept="image/*"
                                               class="block w-full text-[10px] text-stone-400 file:mr-2 file:py-1 file:px-2.5 file:rounded-lg file:border-0 file:text-[10px] file:font-semibold file:bg-stone-800 file:text-white hover:file:bg-stone-700 cursor-pointer">
                                        <template x-if="form.groom_photo_url">
                                            <button type="button" @click="removePhoto('groom_photo')" class="text-[10px] text-rose-400 hover:text-rose-300 underline">
                                                Hapus Foto
                                            </button>
                                        </template>
                                    </div>
                                </div>

                                <div>
                                    <label class="block text-[11px] font-medium text-stone-300 mb-1">Nama Lengkap & Gelar</label>
                                    <input type="text" x-model="form.groom_name" id="field_groom_name"
                                           @input.debounce.400ms="saveField('groom_name', form.groom_name)"
                                           class="w-full text-xs bg-stone-900 border border-stone-700 rounded-lg px-3 py-2 text-white focus:border-amber-500 focus:outline-none">
                                </div>

                                <div>
                                    <label class="block text-[11px] font-medium text-stone-300 mb-1">Nama Panggilan</label>
                                    <input type="text" x-model="form.groom_nickname" id="field_groom_nickname"
                                           @input.debounce.400ms="saveField('groom_nickname', form.groom_nickname)"
                                           class="w-full text-xs bg-stone-900 border border-stone-700 rounded-lg px-3 py-2 text-white focus:border-amber-500 focus:outline-none">
                                </div>

                                <div>
                                    <label class="block text-[11px] font-medium text-stone-300 mb-1">Nama Orang Tua / Keluarga</label>
                                    <input type="text" x-model="form.groom_parents" id="field_groom_parents"
                                           @input.debounce.400ms="saveField('groom_parents', form.groom_parents)"
                                           placeholder="Contoh: Putra pertama dari Bpk. Bambang & Ibu Dewi"
                                           class="w-full text-xs bg-stone-900 border border-stone-700 rounded-lg px-3 py-2 text-white focus:border-amber-500 focus:outline-none">
                                </div>

                                <div>
                                    <label class="block text-[11px] font-medium text-stone-300 mb-1">Akun Instagram</label>
                                    <div class="flex items-center">
                                        <span class="px-2.5 py-2 text-xs bg-stone-800 border border-r-0 border-stone-700 rounded-l-lg text-stone-400">@</span>
                                        <input type="text" x-model="form.groom_instagram" id="field_groom_instagram"
                                               @input.debounce.400ms="saveField('groom_instagram', form.groom_instagram)"
                                               placeholder="username_instagram"
                                               class="w-full text-xs bg-stone-900 border border-stone-700 rounded-r-lg px-3 py-2 text-white focus:border-amber-500 focus:outline-none">
                                    </div>
                                </div>
                            </div>

                            {{-- Foto Berdua / Cover Photo --}}
                            <div class="p-3.5 rounded-xl bg-stone-950/70 border border-stone-800 space-y-3">
                                <span class="text-xs font-bold text-amber-400">📸 Foto Berdua / Sampul Utama (Cover)</span>
                                <div class="flex items-center gap-3">
                                    <div class="w-16 h-20 rounded-xl overflow-hidden bg-stone-800 border border-stone-700 shrink-0 relative flex items-center justify-center">
                                        <template x-if="form.couple_photo_url">
                                            <img :src="form.couple_photo_url" alt="Couple" class="w-full h-full object-cover">
                                        </template>
                                        <template x-if="!form.couple_photo_url">
                                            <span class="text-stone-500 text-xs">Foto</span>
                                        </template>
                                    </div>
                                    <div class="space-y-1.5 flex-1">
                                        <label class="block text-[11px] font-semibold text-stone-300">Unggah Foto Berdua</label>
                                        <input type="file" @change="uploadPhoto('couple_photo', $event)" accept="image/*"
                                               class="block w-full text-[10px] text-stone-400 file:mr-2 file:py-1 file:px-2.5 file:rounded-lg file:border-0 file:text-[10px] file:font-semibold file:bg-stone-800 file:text-white hover:file:bg-stone-700 cursor-pointer">
                                        <template x-if="form.couple_photo_url">
                                            <button type="button" @click="removePhoto('couple_photo')" class="text-[10px] text-rose-400 hover:text-rose-300 underline">
                                                Hapus Foto
                                            </button>
                                        </template>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>

                    {{-- 2. COVER & GREETING BADGE --}}
                    <div class="rounded-2xl border transition-all overflow-hidden"
                         :class="activeSection === 'cover' ? 'bg-stone-900 border-amber-500/60 shadow-lg' : 'bg-stone-900/40 border-stone-800 hover:border-stone-700'">
                        <button type="button"
                                @click="toggleSectionAccordion('cover')"
                                class="w-full px-4 py-3 flex items-center justify-between text-left cursor-pointer">
                            <div class="flex items-center gap-2.5">
                                <span class="p-1.5 rounded-lg bg-stone-800 text-stone-300 text-xs">📜</span>
                                <div>
                                    <h3 class="text-xs font-bold text-stone-100">Cover &amp; Salam Pembuka</h3>
                                    <p class="text-[10px] text-stone-400">Subtitle cover pembuka &amp; badge hero</p>
                                </div>
                            </div>
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-stone-400 transition-transform duration-200"
                                 :class="activeSection === 'cover' ? 'rotate-180 text-amber-400' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </button>

                        <div x-show="activeSection === 'cover'" x-cloak class="p-4 pt-1 space-y-3 border-t border-stone-800">
                            <div>
                                <label class="block text-[11px] font-medium text-stone-300 mb-1">Label Subtitle Cover</label>
                                <input type="text" x-model="form.cover_title" id="field_cover_title"
                                       @input.debounce.400ms="saveField('cover_title', form.cover_title)"
                                       placeholder="Default: The Wedding Of (Contoh: Acara Lamaran)"
                                       class="w-full text-xs bg-stone-900 border border-stone-700 rounded-lg px-3 py-2 text-white focus:border-amber-500 focus:outline-none">
                            </div>

                            <div>
                                <label class="block text-[11px] font-medium text-stone-300 mb-1">Badge Salam / Pembuka Hero</label>
                                <input type="text" x-model="form.greeting_badge" id="field_greeting_badge"
                                       @input.debounce.400ms="saveField('greeting_badge', form.greeting_badge)"
                                       placeholder="Default: The Wedding Of (Contoh: Walimatul 'Ursy)"
                                       class="w-full text-xs bg-stone-900 border border-stone-700 rounded-lg px-3 py-2 text-white focus:border-amber-500 focus:outline-none">
                            </div>
                        </div>
                    </div>

                    {{-- 3. AYAT & KUTIPAN SUCI --}}
                    <div class="rounded-2xl border transition-all overflow-hidden"
                         :class="activeSection === 'quote' ? 'bg-stone-900 border-amber-500/60 shadow-lg' : 'bg-stone-900/40 border-stone-800 hover:border-stone-700'">
                        <button type="button"
                                @click="toggleSectionAccordion('quote')"
                                class="w-full px-4 py-3 flex items-center justify-between text-left cursor-pointer">
                            <div class="flex items-center gap-2.5">
                                <span class="p-1.5 rounded-lg bg-stone-800 text-stone-300 text-xs">🕊️</span>
                                <div>
                                    <h3 class="text-xs font-bold text-stone-100">Ayat Suci &amp; Untaian Doa</h3>
                                    <p class="text-[10px] text-stone-400">Pilihan ayat agama atau kutipan mutiara</p>
                                </div>
                            </div>
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-stone-400 transition-transform duration-200"
                                 :class="activeSection === 'quote' ? 'rotate-180 text-amber-400' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </button>

                        <div x-show="activeSection === 'quote'" x-cloak class="p-4 pt-1 space-y-3.5 border-t border-stone-800">
                            {{-- Quick Preset Buttons --}}
                            <div>
                                <label class="block text-[10px] font-semibold uppercase tracking-wider text-stone-400 mb-1.5">Preset Cepat:</label>
                                <div class="flex flex-wrap gap-1.5">
                                    <button type="button" @click="applyQuotePreset('islam')" class="px-2 py-1 bg-stone-800 hover:bg-stone-700 text-stone-200 text-[10px] rounded-lg cursor-pointer">🕌 Islam (Ar-Rum)</button>
                                    <button type="button" @click="applyQuotePreset('kristen')" class="px-2 py-1 bg-stone-800 hover:bg-stone-700 text-stone-200 text-[10px] rounded-lg cursor-pointer">✝️ Kristen (1 Korintus)</button>
                                    <button type="button" @click="applyQuotePreset('katolik')" class="px-2 py-1 bg-stone-800 hover:bg-stone-700 text-stone-200 text-[10px] rounded-lg cursor-pointer">⛪ Katolik (Matius)</button>
                                    <button type="button" @click="applyQuotePreset('hindu')" class="px-2 py-1 bg-stone-800 hover:bg-stone-700 text-stone-200 text-[10px] rounded-lg cursor-pointer">🕉️ Hindu (Rg Veda)</button>
                                    <button type="button" @click="applyQuotePreset('universal')" class="px-2 py-1 bg-stone-800 hover:bg-stone-700 text-stone-200 text-[10px] rounded-lg cursor-pointer">🌸 Romantis</button>
                                </div>
                            </div>

                            <div>
                                <label class="block text-[11px] font-medium text-stone-300 mb-1">Teks Bahasa Asli / Arab / Sansekerta</label>
                                <textarea x-model="form.quote_arabic" id="field_quote_arabic" rows="2" dir="rtl"
                                          @input.debounce.400ms="saveField('quote_arabic', form.quote_arabic)"
                                          class="w-full text-xs font-serif bg-stone-900 border border-stone-700 rounded-lg px-3 py-2 text-white focus:border-amber-500 focus:outline-none"></textarea>
                            </div>

                            <div>
                                <label class="block text-[11px] font-medium text-stone-300 mb-1">Isi Terjemahan / Kutipan</label>
                                <textarea x-model="form.quote_content" id="field_quote_content" rows="3"
                                          @input.debounce.400ms="saveField('quote_content', form.quote_content)"
                                          class="w-full text-xs bg-stone-900 border border-stone-700 rounded-lg px-3 py-2 text-white focus:border-amber-500 focus:outline-none"></textarea>
                            </div>

                            <div>
                                <label class="block text-[11px] font-medium text-stone-300 mb-1">Sumber / Rujukan Kutipan</label>
                                <input type="text" x-model="form.quote_source" id="field_quote_source"
                                       @input.debounce.400ms="saveField('quote_source', form.quote_source)"
                                       placeholder="Contoh: QS. Ar-Rum: 21"
                                       class="w-full text-xs bg-stone-900 border border-stone-700 rounded-lg px-3 py-2 text-white focus:border-amber-500 focus:outline-none">
                            </div>
                        </div>
                    </div>

                    {{-- 4. WAKTU & LOKASI PERNIKAHAN --}}
                    <div class="rounded-2xl border transition-all overflow-hidden"
                         :class="activeSection === 'location' ? 'bg-stone-900 border-amber-500/60 shadow-lg' : 'bg-stone-900/40 border-stone-800 hover:border-stone-700'">
                        <button type="button"
                                @click="toggleSectionAccordion('location')"
                                class="w-full px-4 py-3 flex items-center justify-between text-left cursor-pointer">
                            <div class="flex items-center gap-2.5">
                                <span class="p-1.5 rounded-lg bg-stone-800 text-stone-300 text-xs">📍</span>
                                <div>
                                    <h3 class="text-xs font-bold text-stone-100">Waktu &amp; Lokasi Utama</h3>
                                    <p class="text-[10px] text-stone-400">Tanggal pernikahan, gedung, dan peta</p>
                                </div>
                            </div>
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-stone-400 transition-transform duration-200"
                                 :class="activeSection === 'location' ? 'rotate-180 text-amber-400' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </button>

                        <div x-show="activeSection === 'location'" x-cloak class="p-4 pt-1 space-y-3 border-t border-stone-800">
                            <div class="grid grid-cols-2 gap-2">
                                <div>
                                    <label class="block text-[11px] font-medium text-stone-300 mb-1">Tanggal Utama</label>
                                    <input type="date" x-model="form.wedding_date" id="field_wedding_date"
                                           @input.debounce.400ms="saveField('wedding_date', form.wedding_date)"
                                           class="w-full text-xs bg-stone-900 border border-stone-700 rounded-lg px-3 py-2 text-white focus:border-amber-500 focus:outline-none">
                                </div>
                                <div>
                                    <label class="block text-[11px] font-medium text-stone-300 mb-1">Jam Mulai</label>
                                    <input type="time" x-model="form.wedding_time" id="field_wedding_time"
                                           @input.debounce.400ms="saveField('wedding_time', form.wedding_time)"
                                           class="w-full text-xs bg-stone-900 border border-stone-700 rounded-lg px-3 py-2 text-white focus:border-amber-500 focus:outline-none">
                                </div>
                            </div>

                            <div>
                                <label class="block text-[11px] font-medium text-stone-300 mb-1">Zona Waktu Acara</label>
                                <select x-model="form.timezone" id="field_timezone"
                                        @change="saveField('timezone', form.timezone)"
                                        class="w-full text-xs bg-stone-900 border border-stone-700 rounded-lg px-3 py-2 text-white focus:border-amber-500 focus:outline-none">
                                    <option value="Asia/Jakarta">WIB (UTC+7) — Jakarta, Sumatera, Jawa</option>
                                    <option value="Asia/Makassar">WITA (UTC+8) — Bali, Makassar</option>
                                    <option value="Asia/Jayapura">WIT (UTC+9) — Maluku, Papua</option>
                                    <option value="Asia/Singapore">SGT (UTC+8) — Singapore</option>
                                    <option value="Asia/Tokyo">JST (UTC+9) — Tokyo</option>
                                    <option value="Australia/Sydney">AEST (UTC+10) — Sydney</option>
                                    <option value="Europe/London">GMT/BST (UTC+0/+1) — London</option>
                                    <option value="America/New_York">EST/EDT (UTC-5) — New York</option>
                                    <option value="UTC">UTC</option>
                                </select>
                            </div>

                            <div>
                                <label class="block text-[11px] font-medium text-stone-300 mb-1">Nama Tempat / Gedung</label>
                                <input type="text" x-model="form.venue_name" id="field_venue_name"
                                       @input.debounce.400ms="saveField('venue_name', form.venue_name)"
                                       placeholder="Contoh: Grand Ballroom Hotel Mulia"
                                       class="w-full text-xs bg-stone-900 border border-stone-700 rounded-lg px-3 py-2 text-white focus:border-amber-500 focus:outline-none">
                            </div>

                            <div>
                                <label class="block text-[11px] font-medium text-stone-300 mb-1">Alamat Lengkap</label>
                                <textarea x-model="form.venue_address" id="field_venue_address" rows="2"
                                          @input.debounce.400ms="saveField('venue_address', form.venue_address)"
                                          placeholder="Jl. Asia Afrika Senayan..."
                                          class="w-full text-xs bg-stone-900 border border-stone-700 rounded-lg px-3 py-2 text-white focus:border-amber-500 focus:outline-none"></textarea>
                            </div>

                            <div>
                                <label class="block text-[11px] font-medium text-stone-300 mb-1">Link Google Maps</label>
                                <input type="url" x-model="form.venue_maps_url" id="field_venue_maps_url"
                                       @input.debounce.400ms="saveField('venue_maps_url', form.venue_maps_url)"
                                       placeholder="https://maps.app.goo.gl/..."
                                       class="w-full text-xs bg-stone-900 border border-stone-700 rounded-lg px-3 py-2 text-white focus:border-amber-500 focus:outline-none font-mono">
                            </div>

                            <div class="pt-2 border-t border-stone-800 flex items-center justify-between">
                                <span class="text-[11px] text-stone-400">Jadwal Akad/Resepsi Terpisah:</span>
                                <a href="{{ route('couple.events.index', $couple) }}" target="_blank"
                                   class="text-[11px] font-semibold text-amber-400 hover:text-amber-300 flex items-center gap-1">
                                    <span>Kelola Acara</span> ↗
                                </a>
                            </div>
                        </div>
                    </div>

                    {{-- 5. KISAH CINTA (STORY) --}}
                    <div class="rounded-2xl border transition-all overflow-hidden"
                         :class="activeSection === 'story' ? 'bg-stone-900 border-amber-500/60 shadow-lg' : 'bg-stone-900/40 border-stone-800 hover:border-stone-700'">
                        <button type="button"
                                @click="toggleSectionAccordion('story')"
                                class="w-full px-4 py-3 flex items-center justify-between text-left cursor-pointer">
                            <div class="flex items-center gap-2.5">
                                <span class="p-1.5 rounded-lg bg-stone-800 text-stone-300 text-xs">📖</span>
                                <div>
                                    <h3 class="text-xs font-bold text-stone-100">Kisah Cinta &amp; Cerita</h3>
                                    <p class="text-[10px] text-stone-400">Teks cerita perjalanan menuju pernikahan</p>
                                </div>
                            </div>
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-stone-400 transition-transform duration-200"
                                 :class="activeSection === 'story' ? 'rotate-180 text-amber-400' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </button>

                        <div x-show="activeSection === 'story'" x-cloak class="p-4 pt-1 space-y-3 border-t border-stone-800">
                            <div>
                                <label class="block text-[11px] font-medium text-stone-300 mb-1">Teks Narasi Kisah Cinta</label>
                                <textarea x-model="form.story" id="field_story" rows="5"
                                          @input.debounce.400ms="saveField('story', form.story)"
                                          placeholder="Tuliskan kisah awal mula bertemu hingga memutuskan menikah..."
                                          class="w-full text-xs bg-stone-900 border border-stone-700 rounded-lg px-3 py-2 text-white focus:border-amber-500 focus:outline-none"></textarea>
                            </div>

                            <div class="pt-2 border-t border-stone-800 flex items-center justify-between">
                                <span class="text-[11px] text-stone-400">Mode Babak/Timeline:</span>
                                <a href="{{ route('couple.love-story.index', $couple) }}" target="_blank"
                                   class="text-[11px] font-semibold text-amber-400 hover:text-amber-300 flex items-center gap-1">
                                    <span>Kelola Timeline Babak</span> ↗
                                </a>
                            </div>
                        </div>
                    </div>

                    {{-- 6. MODUL & JUDUL BAGIAN (SECTIONS) --}}
                    <div class="rounded-2xl border transition-all overflow-hidden"
                         :class="activeSection === 'modules' ? 'bg-stone-900 border-amber-500/60 shadow-lg' : 'bg-stone-900/40 border-stone-800 hover:border-stone-700'">
                        <button type="button"
                                @click="toggleSectionAccordion('modules')"
                                class="w-full px-4 py-3 flex items-center justify-between text-left cursor-pointer">
                            <div class="flex items-center gap-2.5">
                                <span class="p-1.5 rounded-lg bg-stone-800 text-stone-300 text-xs">🧩</span>
                                <div>
                                    <h3 class="text-xs font-bold text-stone-100">Modul &amp; Judul Bagian</h3>
                                    <p class="text-[10px] text-stone-400">Aktifkan/nonaktifkan dan ganti judul setiap modul</p>
                                </div>
                            </div>
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-stone-400 transition-transform duration-200"
                                 :class="activeSection === 'modules' ? 'rotate-180 text-amber-400' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </button>

                        <div x-show="activeSection === 'modules'" x-cloak class="p-4 pt-1 space-y-3 border-t border-stone-800">
                            @foreach($availableSections as $key => $section)
                            @php
                                $isAllowed = $currentSections[$key]['allowed'] ?? true;
                                if (!$isAllowed) continue;
                                $isEnabled = $currentSections[$key]['enabled'] ?? $section['enabled'];
                                $title = $currentSections[$key]['title'] ?? $section['title'];
                            @endphp
                            <div class="p-2.5 rounded-xl bg-stone-950/70 border border-stone-800 space-y-2">
                                <div class="flex items-center justify-between">
                                    <span class="text-xs font-semibold text-stone-200 uppercase tracking-wider text-[11px]">{{ $section['title'] }}</span>
                                    
                                    {{-- Toggle Switch --}}
                                    <label class="relative inline-flex items-center cursor-pointer">
                                        <input type="checkbox"
                                               x-model="sections['{{ $key }}'].enabled"
                                               @change="toggleSection('{{ $key }}')"
                                               class="sr-only peer">
                                        <div class="w-8 h-4 bg-stone-800 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:rounded-full after:h-3 after:w-3 after:transition-all peer-checked:bg-amber-500"></div>
                                    </label>
                                </div>

                                <div>
                                    <input type="text"
                                           x-model="sections['{{ $key }}'].title"
                                           @input.debounce.500ms="updateSectionTitle('{{ $key }}')"
                                           placeholder="{{ $section['title'] }}"
                                           class="w-full text-[11px] bg-stone-900 border border-stone-700 rounded-lg px-2.5 py-1 text-white focus:border-amber-500 focus:outline-none">
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>

                    {{-- 7. WARNA & FONT TEMA --}}
                    <div class="rounded-2xl border transition-all overflow-hidden"
                         :class="activeSection === 'theme' ? 'bg-stone-900 border-amber-500/60 shadow-lg' : 'bg-stone-900/40 border-stone-800 hover:border-stone-700'">
                        <button type="button"
                                @click="toggleSectionAccordion('theme')"
                                class="w-full px-4 py-3 flex items-center justify-between text-left cursor-pointer">
                            <div class="flex items-center gap-2.5">
                                <span class="p-1.5 rounded-lg bg-stone-800 text-stone-300 text-xs">🎨</span>
                                <div>
                                    <h3 class="text-xs font-bold text-stone-100">Warna &amp; Font Tipografi</h3>
                                    <p class="text-[10px] text-stone-400">Sesuaikan palet warna primer dan jenis font</p>
                                </div>
                            </div>
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-stone-400 transition-transform duration-200"
                                 :class="activeSection === 'theme' ? 'rotate-180 text-amber-400' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </button>

                        <div x-show="activeSection === 'theme'" x-cloak class="p-4 pt-1 space-y-3 border-t border-stone-800">
                            <div class="grid grid-cols-3 gap-2">
                                <div>
                                    <label class="block text-[10px] font-medium text-stone-400 mb-1">Warna Utama</label>
                                    <div class="flex items-center gap-1.5 bg-stone-900 border border-stone-700 rounded-lg p-1">
                                        <input type="color" x-model="theme.primary_color" @change="saveTheme()" class="w-6 h-6 rounded border-0 bg-transparent cursor-pointer">
                                        <input type="text" x-model="theme.primary_color" @input.debounce.500ms="saveTheme()" class="w-full text-[10px] bg-transparent text-white focus:outline-none font-mono">
                                    </div>
                                </div>

                                <div>
                                    <label class="block text-[10px] font-medium text-stone-400 mb-1">Warna Latar</label>
                                    <div class="flex items-center gap-1.5 bg-stone-900 border border-stone-700 rounded-lg p-1">
                                        <input type="color" x-model="theme.secondary_color" @change="saveTheme()" class="w-6 h-6 rounded border-0 bg-transparent cursor-pointer">
                                        <input type="text" x-model="theme.secondary_color" @input.debounce.500ms="saveTheme()" class="w-full text-[10px] bg-transparent text-white focus:outline-none font-mono">
                                    </div>
                                </div>

                                <div>
                                    <label class="block text-[10px] font-medium text-stone-400 mb-1">Aksen</label>
                                    <div class="flex items-center gap-1.5 bg-stone-900 border border-stone-700 rounded-lg p-1">
                                        <input type="color" x-model="theme.accent_color" @change="saveTheme()" class="w-6 h-6 rounded border-0 bg-transparent cursor-pointer">
                                        <input type="text" x-model="theme.accent_color" @input.debounce.500ms="saveTheme()" class="w-full text-[10px] bg-transparent text-white focus:outline-none font-mono">
                                    </div>
                                </div>
                            </div>

                            <div>
                                <label class="block text-[11px] font-medium text-stone-300 mb-1">Font Utama Undangan</label>
                                <select x-model="theme.font_family" @change="saveTheme()"
                                        class="w-full text-xs bg-stone-900 border border-stone-700 rounded-lg px-3 py-2 text-white focus:border-amber-500 focus:outline-none">
                                    <option value="Cormorant Garamond">Cormorant Garamond (Klasik Mewah)</option>
                                    <option value="Playfair Display">Playfair Display (Elegan Modern)</option>
                                    <option value="Cinzel">Cinzel (Royal &amp; Megah)</option>
                                    <option value="Great Vibes">Great Vibes (Kaligrafi Bersambung)</option>
                                    <option value="Alex Brush">Alex Brush (Romantis Halus)</option>
                                    <option value="Montserrat">Montserrat (Minimalis Kontemporer)</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    {{-- 8. MUSIK LATAR --}}
                    @if($couple->isSectionAllowed('music'))
                    <div class="rounded-2xl border transition-all overflow-hidden"
                         :class="activeSection === 'music' ? 'bg-stone-900 border-amber-500/60 shadow-lg' : 'bg-stone-900/40 border-stone-800 hover:border-stone-700'">
                        <button type="button"
                                @click="toggleSectionAccordion('music')"
                                class="w-full px-4 py-3 flex items-center justify-between text-left cursor-pointer">
                            <div class="flex items-center gap-2.5">
                                <span class="p-1.5 rounded-lg bg-stone-800 text-stone-300 text-xs">🎵</span>
                                <div>
                                    <h3 class="text-xs font-bold text-stone-100">Musik Latar Undangan</h3>
                                    <p class="text-[10px] text-stone-400">Pilih lagu latar romantis saat dibuka</p>
                                </div>
                            </div>
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-stone-400 transition-transform duration-200"
                                 :class="activeSection === 'music' ? 'rotate-180 text-amber-400' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </button>

                        <div x-show="activeSection === 'music'" x-cloak class="p-4 pt-1 space-y-3 border-t border-stone-800">
                            <div>
                                <label class="block text-[11px] font-medium text-stone-300 mb-1">Pilih dari Pustaka Musik:</label>
                                <select x-model="form.music_track_id" @change="saveField('music_track_id', form.music_track_id)"
                                        class="w-full text-xs bg-stone-900 border border-stone-700 rounded-lg px-3 py-2 text-white focus:border-amber-500 focus:outline-none">
                                    <option value="">-- Tanpa Lagu --</option>
                                    @foreach($musicTracks as $track)
                                        <option value="{{ $track->id }}">{{ $track->title }} ({{ $track->artist ?: 'TemanHidup' }})</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>
                    @endif

                </div>
            </aside>

            {{-- ─── RIGHT / CENTER: LIVE INTERACTIVE PREVIEW FRAME ─────────── --}}
            <main class="flex-1 bg-stone-900/90 flex flex-col items-center justify-center p-2 sm:p-4 overflow-hidden relative">

                {{-- Quick Floating Reload & Tools Overlay --}}
                <div class="absolute top-4 right-4 z-20 flex items-center gap-2">
                    <button type="button" @click="reloadPreview()"
                            class="p-2 rounded-xl bg-stone-950/80 backdrop-blur border border-stone-800 text-stone-300 hover:text-white hover:border-stone-700 transition-colors shadow-lg cursor-pointer"
                            title="Segarkan Pratinjau">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                        </svg>
                    </button>
                </div>

                {{-- Device Viewport Container --}}
                <div class="w-full h-full flex items-center justify-center">
                    
                    {{-- Interactive Iframe Wrapper --}}
                    <div class="transition-all duration-300 ease-in-out flex flex-col bg-white overflow-hidden"
                         :class="{
                             'w-[390px] h-[820px] max-h-[92vh] rounded-[40px] shadow-2xl border-[10px] border-stone-950 ring-1 ring-stone-800': viewportMode === 'mobile',
                             'w-[768px] h-[900px] max-h-[92vh] rounded-[28px] shadow-2xl border-[12px] border-stone-950 ring-1 ring-stone-800': viewportMode === 'tablet',
                             'w-full h-full rounded-none border-0 shadow-none': viewportMode === 'desktop'
                         }">
                        
                        {{-- Mobile Top Speaker Notch --}}
                        <template x-if="viewportMode === 'mobile'">
                            <div class="w-full h-5 bg-stone-950 shrink-0 flex items-center justify-center">
                                <div class="w-20 h-3 bg-stone-900 rounded-full"></div>
                            </div>
                        </template>

                        {{-- Iframe Element --}}
                        <iframe id="builder-preview-iframe"
                                :src="previewUrl"
                                class="w-full flex-1 border-0 bg-white"
                                title="Pratinjau Undangan Langsung">
                        </iframe>

                        {{-- Mobile Bottom Bar --}}
                        <template x-if="viewportMode === 'mobile'">
                            <div class="w-full h-3 bg-stone-950 shrink-0 flex items-center justify-center">
                                <div class="w-28 h-1 bg-stone-800 rounded-full"></div>
                            </div>
                        </template>
                    </div>

                </div>

            </main>

        </div>

    </div>

    {{-- ─── JAVASCRIPT STATE & BI-DIRECTIONAL EVENT SYSTEM ─────────────── --}}
    <script>
        function visualBuilder() {
            return {
                viewportMode: 'mobile',
                activeSection: 'profile',
                sidebarOpen: true,
                simulatedGuest: '',
                saveStatus: 'saved', // 'saved', 'saving', 'error'
                previewBaseUrl: "{{ route('couple.builder.preview', $couple) }}",
                previewUrl: "{{ route('couple.builder.preview', $couple) }}",

                form: {
                    bride_name: "{{ addslashes($couple->bride_name) }}",
                    bride_nickname: "{{ addslashes($couple->bride_nickname ?? '') }}",
                    bride_parents: "{{ addslashes($couple->bride_parents ?? '') }}",
                    bride_instagram: "{{ addslashes($couple->bride_instagram_clean ?? '') }}",
                    bride_photo_url: "{{ $couple->bride_photo ? Storage::disk('public')->url($couple->bride_photo) : '' }}",

                    groom_name: "{{ addslashes($couple->groom_name) }}",
                    groom_nickname: "{{ addslashes($couple->groom_nickname ?? '') }}",
                    groom_parents: "{{ addslashes($couple->groom_parents ?? '') }}",
                    groom_instagram: "{{ addslashes($couple->groom_instagram_clean ?? '') }}",
                    groom_photo_url: "{{ $couple->groom_photo ? Storage::disk('public')->url($couple->groom_photo) : '' }}",

                    couple_photo_url: "{{ $couple->couple_photo ? Storage::disk('public')->url($couple->couple_photo) : '' }}",

                    cover_title: "{{ addslashes($couple->cover_title ?? '') }}",
                    greeting_badge: "{{ addslashes($couple->greeting_badge ?? '') }}",

                    wedding_date: "{{ $couple->wedding_date?->format('Y-m-d') ?? '' }}",
                    wedding_time: "{{ $couple->wedding_time ?? '08:00' }}",
                    timezone: "{{ $couple->timezone ?? 'Asia/Jakarta' }}",
                    quote_arabic: "{{ addslashes($couple->quote_arabic ?? '') }}",
                    quote_content: "{{ addslashes($couple->quote_content ?? '') }}",
                    quote_source: "{{ addslashes($couple->quote_source ?? '') }}",

                    venue_name: "{{ addslashes($couple->venue_name ?? '') }}",
                    venue_address: "{{ addslashes($couple->venue_address ?? '') }}",
                    venue_maps_url: "{{ addslashes($couple->venue_maps_url ?? '') }}",

                    story: "{{ addslashes($couple->story ?? '') }}",
                    music_track_id: "{{ $couple->music_track_id ?? '' }}",
                },

                sections: {
                    @foreach($availableSections as $key => $sec)
                    '{{ $key }}': {
                        enabled: {{ ($currentSections[$key]['enabled'] ?? $sec['enabled']) ? 'true' : 'false' }},
                        title: "{{ addslashes($currentSections[$key]['title'] ?? $sec['title']) }}"
                    },
                    @endforeach
                },

                theme: {
                    primary_color: "{{ $couple->theme?->primary_color ?? '#c9a87c' }}",
                    secondary_color: "{{ $couple->theme?->secondary_color ?? '#f5f0ea' }}",
                    accent_color: "{{ $couple->theme?->accent_color ?? '#8b6f47' }}",
                    font_family: "{{ $couple->theme?->font_family ?? 'Cormorant Garamond' }}"
                },

                init() {
                    // Listen to messages from the preview iframe
                    window.addEventListener('message', (event) => {
                        if (!event.data) return;

                        if (event.data.type === 'builder_element_clicked') {
                            const { field, section } = event.data;
                            this.handleElementClicked(field, section);
                        }
                    });
                },

                setViewport(mode) {
                    this.viewportMode = mode;
                },

                toggleSectionAccordion(section) {
                    this.activeSection = this.activeSection === section ? null : section;
                },

                handleElementClicked(field, section) {
                    if (field) {
                        if (field.startsWith('bride_') || field.startsWith('groom_') || field === 'couple_photo') {
                            this.activeSection = 'profile';
                        } else if (field === 'cover_title' || field === 'greeting_badge') {
                            this.activeSection = 'cover';
                        } else if (field.startsWith('quote_')) {
                            this.activeSection = 'quote';
                        } else if (field.startsWith('venue_') || field === 'wedding_date') {
                            this.activeSection = 'location';
                        } else if (field === 'story') {
                            this.activeSection = 'story';
                        }

                        // Focus matching input field
                        this.$nextTick(() => {
                            const input = document.getElementById('field_' + field);
                            if (input) {
                                input.focus();
                                input.scrollIntoView({ behavior: 'smooth', block: 'center' });
                            }
                        });
                    }
                },

                changeSimulatedGuest() {
                    const guest = encodeURIComponent(this.simulatedGuest);
                    this.previewUrl = this.previewBaseUrl + (this.simulatedGuest ? `?to=${guest}` : '');
                },

                reloadPreview() {
                    const iframe = document.getElementById('builder-preview-iframe');
                    if (iframe) iframe.src = this.previewUrl;
                },

                sendLiveMessageToIframe(message) {
                    const iframe = document.getElementById('builder-preview-iframe');
                    if (iframe && iframe.contentWindow) {
                        iframe.contentWindow.postMessage(message, '*');
                    }
                },

                async saveField(field, value) {
                    this.saveStatus = 'saving';

                    // 1. Instant 0ms live message to iframe
                    this.sendLiveMessageToIframe({
                        type: 'update_field',
                        field: field,
                        value: value
                    });

                    // 2. Persist to server
                    try {
                        const response = await fetch("{{ route('couple.builder.update-field', $couple) }}", {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': "{{ csrf_token() }}",
                                'Accept': 'application/json'
                            },
                            body: JSON.stringify({ field: field, value: value })
                        });

                        const data = await response.json();
                        if (data.success) {
                            this.saveStatus = 'saved';
                        } else {
                            this.saveStatus = 'error';
                        }
                    } catch (e) {
                        console.error('Error saving field:', e);
                        this.saveStatus = 'error';
                    }
                },

                async uploadPhoto(type, event) {
                    const file = event.target.files[0];
                    if (!file) return;

                    this.saveStatus = 'saving';
                    const formData = new FormData();
                    formData.append('photo_type', type);
                    formData.append('photo', file);

                    try {
                        const response = await fetch("{{ route('couple.builder.upload-photo', $couple) }}", {
                            method: 'POST',
                            headers: {
                                'X-CSRF-TOKEN': "{{ csrf_token() }}",
                                'Accept': 'application/json'
                            },
                            body: formData
                        });

                        const data = await response.json();
                        if (data.success) {
                            this.form[type + '_url'] = data.url;
                            this.saveStatus = 'saved';
                            this.sendLiveMessageToIframe({
                                type: 'update_photo',
                                photo_type: type,
                                url: data.url
                            });
                        } else {
                            this.saveStatus = 'error';
                            alert(data.message || 'Gagal mengunggah foto.');
                        }
                    } catch (e) {
                        this.saveStatus = 'error';
                        console.error('Photo upload error:', e);
                    }
                },

                async removePhoto(type) {
                    if (!confirm('Hapus foto ini?')) return;

                    this.saveStatus = 'saving';
                    try {
                        const response = await fetch("{{ route('couple.builder.remove-photo', $couple) }}", {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': "{{ csrf_token() }}",
                                'Accept': 'application/json'
                            },
                            body: JSON.stringify({ photo_type: type })
                        });

                        const data = await response.json();
                        if (data.success) {
                            this.form[type + '_url'] = '';
                            this.saveStatus = 'saved';
                            this.reloadPreview();
                        }
                    } catch (e) {
                        this.saveStatus = 'error';
                    }
                },

                async toggleSection(key) {
                    this.saveStatus = 'saving';
                    try {
                        const response = await fetch("{{ route('couple.builder.toggle-section', $couple) }}", {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': "{{ csrf_token() }}",
                                'Accept': 'application/json'
                            },
                            body: JSON.stringify({
                                section_key: key,
                                enabled: this.sections[key].enabled ? 1 : 0
                            })
                        });

                        const data = await response.json();
                        if (data.success) {
                            this.saveStatus = 'saved';
                            this.reloadPreview();
                        }
                    } catch (e) {
                        this.saveStatus = 'error';
                    }
                },

                async updateSectionTitle(key) {
                    this.saveStatus = 'saving';
                    try {
                        const response = await fetch("{{ route('couple.builder.toggle-section', $couple) }}", {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': "{{ csrf_token() }}",
                                'Accept': 'application/json'
                            },
                            body: JSON.stringify({
                                section_key: key,
                                title: this.sections[key].title
                            })
                        });

                        const data = await response.json();
                        if (data.success) {
                            this.saveStatus = 'saved';
                            this.reloadPreview();
                        }
                    } catch (e) {
                        this.saveStatus = 'error';
                    }
                },

                async saveTheme() {
                    this.saveStatus = 'saving';
                    this.sendLiveMessageToIframe({
                        type: 'update_theme',
                        primary_color: this.theme.primary_color,
                        secondary_color: this.theme.secondary_color,
                        accent_color: this.theme.accent_color,
                        font_family: this.theme.font_family
                    });

                    try {
                        const response = await fetch("{{ route('couple.builder.update-theme', $couple) }}", {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': "{{ csrf_token() }}",
                                'Accept': 'application/json'
                            },
                            body: JSON.stringify(this.theme)
                        });

                        const data = await response.json();
                        if (data.success) {
                            this.saveStatus = 'saved';
                        }
                    } catch (e) {
                        this.saveStatus = 'error';
                    }
                },

                applyQuotePreset(type) {
                    const presets = {
                        islam: {
                            arabic: "وَمِنْ آيَاتِهِ أَنْ خَلَقَ لَكُم مِّنْ أَنفُسِكُمْ أَزْوَاجًا لِّتَسْكُنُوا إِلَيْهَا وَجَعَلَ بَيْنَكُم مَّوَدَّةً وَرَحْمَةً ۚ إِنَّ فِي ذَٰلِكَ لَآيَاتٍ لِّقَوْمٍ يَتَفَكَّرُونَ",
                            content: "Dan di antara tanda-tanda (kebesaran)-Nya ialah Dia menciptakan pasangan-pasangan untukmu dari jenismu sendiri, agar kamu cenderung dan merasa tenteram kepadanya, dan Dia menjadikan di antaramu rasa kasih dan sayang. Sungguh, pada yang demikian itu benar-benar terdapat tanda-tanda bagi kaum yang berpikir.",
                            source: "QS. Ar-Rum: 21"
                        },
                        kristen: {
                            arabic: "",
                            content: "Kasih itu sabar; kasih itu murah hati; ia tidak cemburu. Ia tidak memegahkan diri dan tidak sombong. Ia tidak melakukan yang tidak sopan dan tidak mencari keuntungan diri sendiri. Ia tidak pemarah dan tidak menyimpan kesalahan orang lain.",
                            source: "1 Korintus 13:4-7"
                        },
                        katolik: {
                            arabic: "",
                            content: "Demikianlah mereka bukan lagi dua, melainkan satu. Karena itu, apa yang telah dipersatukan Allah, tidak boleh diceraikan manusia.",
                            source: "Matius 19:6"
                        },
                        hindu: {
                            arabic: "इहैव स्तं मा वि यौष्टं विश्वमायुर्व्यश्नुतम् । क्रीळन्तौ पुत्रैर्नप्तृभिर्मोदमानौ स्वे गृहे ॥",
                            content: "Tinggallah di sini bersama-sama, janganlah pernah berpisah; nikmatilah sepanjang hayat, bermain bersama anak dan cucu, bersukacitalah di rumahmu sendiri.",
                            source: "Rg Veda X.85.42"
                        },
                        universal: {
                            arabic: "",
                            content: "Aku mencintaimu bukan karena siapa dirimu, melainkan karena siapa aku saat bersamamu. Cinta sejati adalah dua jiwa yang bersatu dalam satu tujuan, saling menguatkan di setiap langkah perjalanan kehidupan.",
                            source: "Untaian Mutiara Cinta"
                        }
                    };

                    const selected = presets[type];
                    if (selected) {
                        this.form.quote_arabic = selected.arabic;
                        this.form.quote_content = selected.content;
                        this.form.quote_source = selected.source;

                        this.saveField('quote_arabic', selected.arabic);
                        this.saveField('quote_content', selected.content);
                        this.saveField('quote_source', selected.source);
                    }
                }
            };
        }
    </script>
</body>
</html>
