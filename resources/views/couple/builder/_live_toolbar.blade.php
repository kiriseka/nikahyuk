{{-- ─── IN-PLACE LIVE VISUAL BUILDER OVERLAY & TOOLBAR ───────────────── --}}
<div id="nikahyuk-live-builder" x-data="liveVisualBuilder()" x-cloak style="position: static !important; z-index: 2147483647 !important;">

    {{-- ─── TOP STICKY FLOATING GLASS TOOLBAR (MOBILE-FIRST) ────────────── --}}
    <header class="fixed top-0 left-0 right-0 h-14 bg-stone-950/95 backdrop-blur-md border-b border-stone-800 px-3 sm:px-5 flex items-center justify-between text-white shadow-2xl transition-all select-none"
            style="z-index: 2147483647 !important; position: fixed !important; top: 0 !important; left: 0 !important; right: 0 !important; isolation: isolate !important;">
        
        {{-- Left: Back & Mode Toggle --}}
        <div class="flex items-center gap-2 sm:gap-3">
            <a href="{{ route('couple.dashboard', $couple) }}"
               class="p-2 rounded-xl bg-stone-900/90 hover:bg-stone-800 text-stone-300 hover:text-white border border-stone-700/60 transition-colors flex items-center gap-1 text-xs font-semibold"
               title="Kembali ke Dashboard">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
                <span class="hidden sm:inline">Dashboard</span>
            </a>

            {{-- Mode Switcher: Edit vs Guest Preview --}}
            <div class="flex items-center bg-stone-900 border border-stone-800 rounded-xl p-1 shadow-inner">
                <button type="button"
                        @click="setMode('edit')"
                        :class="mode === 'edit' ? 'bg-amber-500 text-stone-950 font-bold shadow-xs' : 'text-stone-400 hover:text-white'"
                        class="px-2.5 py-1 rounded-lg text-xs flex items-center gap-1.5 transition-all cursor-pointer">
                    <span>✏️</span>
                    <span class="font-medium text-[11px] sm:text-xs">Mode Edit</span>
                </button>
                <button type="button"
                        @click="setMode('preview')"
                        :class="mode === 'preview' ? 'bg-amber-500 text-stone-950 font-bold shadow-xs' : 'text-stone-400 hover:text-white'"
                        class="px-2.5 py-1 rounded-lg text-xs flex items-center gap-1.5 transition-all cursor-pointer">
                    <span>👁️</span>
                    <span class="font-medium text-[11px] sm:text-xs">Pratinjau Tamu</span>
                </button>
            </div>
        </div>

        {{-- Center: Live Autosave Indicator --}}
        <div class="flex items-center gap-1.5 text-xs">
            <template x-if="saveStatus === 'saving'">
                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-amber-500/10 border border-amber-500/30 text-amber-400">
                    <svg class="animate-spin h-3.5 w-3.5 text-amber-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path>
                    </svg>
                    <span class="text-[11px] font-medium hidden sm:inline">Menyimpan...</span>
                </span>
            </template>
            <template x-if="saveStatus === 'saved'">
                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-emerald-500/10 border border-emerald-500/30 text-emerald-400">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                    </svg>
                    <span class="text-[11px] font-medium hidden sm:inline">Tersimpan</span>
                </span>
            </template>
            <template x-if="saveStatus === 'error'">
                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-rose-500/10 border border-rose-500/30 text-rose-400">
                    <span>⚠️</span>
                    <span class="text-[11px] font-medium">Gagal menyimpan</span>
                </span>
            </template>
        </div>

        {{-- Right: Theme Customizer & View Public --}}
        <div class="flex items-center gap-2">
            {{-- Theme Drawer Trigger --}}
            <button type="button"
                    @click="themeDrawerOpen = true"
                    class="px-2.5 py-1.5 rounded-xl bg-stone-900 hover:bg-stone-800 text-stone-200 hover:text-white border border-stone-700/60 text-xs font-semibold flex items-center gap-1.5 transition-colors cursor-pointer"
                    title="Ubah Warna & Font">
                <span>🎨</span>
                <span class="hidden md:inline">Tema &amp; Font</span>
            </button>

            {{-- View Public Live URL --}}
            <a href="{{ route('invite.show', $couple) }}" target="_blank"
               class="px-3 py-1.5 bg-amber-500 hover:bg-amber-400 text-stone-950 rounded-xl text-xs font-bold flex items-center gap-1 transition-colors shadow-xs">
                <span class="hidden sm:inline">Lihat Tamu</span>
                <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                </svg>
            </a>
        </div>
    </header>

    {{-- Spacer beneath fixed header --}}
    <div class="h-14"></div>

    {{-- ─── THEME CUSTOMIZER DRAWER (SOLID SLIDE-OVER MODAL) --}}
    <div x-show="themeDrawerOpen" x-cloak
         class="fixed inset-0 flex justify-end transition-all duration-300"
         style="position: fixed !important; inset: 0 !important; z-index: 2147483647 !important; isolation: isolate !important; background-color: rgba(0, 0, 0, 0.75); backdrop-filter: blur(8px); -webkit-backdrop-filter: blur(8px);"
         @click="themeDrawerOpen = false">
        
        <div @click.stop
             class="w-full max-w-sm sm:max-w-md p-6 flex flex-col justify-between text-white shadow-2xl h-full overflow-y-auto"
             style="background-color: #0c0a09 !important; border-left: 1px solid #292524; z-index: 2147483647; position: relative;">
            
            <div class="space-y-5">
                <div class="flex items-center justify-between pb-3 border-b border-stone-800">
                    <div class="flex items-center gap-2.5">
                        <div class="w-8 h-8 rounded-xl bg-amber-500/20 text-amber-400 flex items-center justify-center text-base">🎨</div>
                        <div>
                            <h3 class="text-sm font-bold text-stone-100">Kustomisasi Tema &amp; Font</h3>
                            <p class="text-[11px] text-stone-400">Pilih palet atau atur roda warna sendiri</p>
                        </div>
                    </div>
                    <button type="button" @click="themeDrawerOpen = false" class="text-stone-400 hover:text-white p-2 rounded-xl bg-stone-900 border border-stone-800 hover:bg-stone-800 cursor-pointer transition-colors">✕</button>
                </div>

                {{-- 1. Target Color Slot Selector (Utama, Latar, Aksen) --}}
                <div>
                    <label class="block text-xs font-semibold text-stone-300 mb-1.5">Pilih Bagian Warna yang Diedit:</label>
                    <div class="grid grid-cols-3 gap-1.5 p-1 bg-stone-900/90 rounded-2xl border border-stone-800">
                        <button type="button"
                                @click="setActiveSlot('primary_color')"
                                :class="activeColorSlot === 'primary_color' ? 'bg-amber-500 text-stone-950 font-bold shadow-md' : 'text-stone-300 hover:text-white'"
                                class="py-2 px-1 rounded-xl text-[11px] flex flex-col items-center gap-1 transition-all cursor-pointer">
                            <span class="w-4 h-4 rounded-full border border-black/20 shadow-xs" :style="`background-color: ${theme.primary_color}`"></span>
                            <span>Warna Utama</span>
                        </button>
                        <button type="button"
                                @click="setActiveSlot('secondary_color')"
                                :class="activeColorSlot === 'secondary_color' ? 'bg-amber-500 text-stone-950 font-bold shadow-md' : 'text-stone-300 hover:text-white'"
                                class="py-2 px-1 rounded-xl text-[11px] flex flex-col items-center gap-1 transition-all cursor-pointer">
                            <span class="w-4 h-4 rounded-full border border-black/20 shadow-xs" :style="`background-color: ${theme.secondary_color}`"></span>
                            <span>Warna Latar</span>
                        </button>
                        <button type="button"
                                @click="setActiveSlot('accent_color')"
                                :class="activeColorSlot === 'accent_color' ? 'bg-amber-500 text-stone-950 font-bold shadow-md' : 'text-stone-300 hover:text-white'"
                                class="py-2 px-1 rounded-xl text-[11px] flex flex-col items-center gap-1 transition-all cursor-pointer">
                            <span class="w-4 h-4 rounded-full border border-black/20 shadow-xs" :style="`background-color: ${theme.accent_color}`"></span>
                            <span>Warna Aksen</span>
                        </button>
                    </div>
                </div>

                {{-- 2. Interactive Color Wheel Box with Integrated Quick Swatches --}}
                <div class="bg-stone-900/80 border border-stone-800 rounded-2xl p-3.5 flex flex-col items-center text-center">
                    <div class="relative mb-2.5 flex items-center justify-center">
                        <canvas id="builder-color-wheel-canvas" width="130" height="130" class="rounded-full shadow-xl cursor-crosshair touch-none"></canvas>
                    </div>

                    {{-- Brightness / Lightness Track --}}
                    <div class="w-full space-y-1 mb-2.5">
                        <div class="flex justify-between text-[10px] text-stone-400 font-medium">
                            <span>🌙 Gelap</span>
                            <span class="text-stone-200">Kecerahan Warna</span>
                            <span>☀️ Terang</span>
                        </div>
                        <input type="range" min="10" max="92" x-model="activeLightness" @input="handleLightnessChange()"
                               class="w-full h-2 rounded-lg bg-gradient-to-r from-black via-stone-500 to-white cursor-pointer appearance-none">
                    </div>

                    {{-- Hex Text & Live Preview Box --}}
                    <div class="w-full flex items-center gap-2 bg-stone-950 border border-stone-800 rounded-xl px-3 py-1.5 focus-within:border-amber-500 transition-colors mb-3">
                        <span class="w-5 h-5 rounded-md border border-stone-700 shrink-0 shadow-xs" :style="`background-color: ${theme[activeColorSlot]}`"></span>
                        <div class="flex items-center w-full">
                            <span class="text-stone-400 text-xs font-mono select-none">#</span>
                            <input type="text"
                                   :value="theme[activeColorSlot]?.replace(/^#/, '')"
                                   @input="handleHexInput($event.target.value)"
                                   placeholder="D87A88"
                                   class="w-full text-xs bg-transparent text-white font-mono uppercase focus:outline-none pl-1">
                        </div>
                    </div>

                    {{-- Integrated Quick Swatches in Flex Wrap --}}
                    <div class="w-full pt-2.5 border-t border-stone-800/80">
                        <div class="flex items-center justify-between mb-1.5">
                            <span class="text-[11px] font-semibold text-stone-300">Warna Cepat (1-Tap):</span>
                            <span class="text-[10px] text-stone-500 font-mono">Pilihan Populer</span>
                        </div>
                        <div style="display: flex; flex-wrap: wrap; gap: 6px; justify-content: center;">
                            <template x-for="hex in swatchColors" :key="hex">
                                <button type="button"
                                        @click="selectSwatch(hex)"
                                        class="w-7 h-7 rounded-full border border-stone-700 hover:scale-115 active:scale-95 transition-transform cursor-pointer flex items-center justify-center relative shadow-xs"
                                        :style="`background-color: ${hex}`"
                                        :title="hex">
                                    <span x-show="theme[activeColorSlot]?.toUpperCase() === hex.toUpperCase()" class="w-2 h-2 rounded-full bg-white shadow-md ring-1 ring-black/50"></span>
                                </button>
                            </template>
                        </div>
                    </div>
                </div>

                {{-- 3. Font Tipografi Utama --}}
                <div>
                    <label class="block text-xs font-semibold text-stone-300 mb-1.5">Font Tipografi Utama</label>
                    <select x-model="theme.font_family" @change="applyThemePreview(); saveTheme();"
                            class="w-full text-xs bg-stone-900 border border-stone-800 rounded-xl px-3 py-2.5 text-white focus:border-amber-500 focus:outline-none">
                        <option value="Great Vibes">Great Vibes (Kaligrafi Bersambung)</option>
                        <option value="Playfair Display">Playfair Display (Elegan Anggun)</option>
                        <option value="Cormorant Garamond">Cormorant Garamond (Klasik Mewah)</option>
                        <option value="Alex Brush">Alex Brush (Romantis Halus)</option>
                        <option value="Parisienne">Parisienne (Vintage Chic)</option>
                        <option value="Cinzel">Cinzel (Megah Kerajaan)</option>
                        <option value="Plus Jakarta Sans">Plus Jakarta Sans (Modern Minimalis)</option>
                        <option value="Montserrat">Montserrat (Kontemporer Bersih)</option>
                    </select>
                </div>

                {{-- 4. Preset Palettes --}}
                <div>
                    <label class="block text-xs font-semibold text-stone-300 mb-2">Palet Lengkap Siap Pakai</label>
                    <div class="grid grid-cols-2 gap-2">
                        <button type="button"
                                @click="applyThemePreset('#d87a88', '#fdf2f5', '#537a99')"
                                class="flex items-center gap-2 p-2.5 rounded-xl bg-stone-900/90 border border-stone-800 hover:border-pink-400/60 hover:bg-stone-800/80 transition-all text-left group cursor-pointer">
                            <div class="flex -space-x-1.5 shrink-0">
                                <span class="w-4 h-4 rounded-full border border-stone-800" style="background-color: #d87a88;"></span>
                                <span class="w-4 h-4 rounded-full border border-stone-800" style="background-color: #fdf2f5;"></span>
                                <span class="w-4 h-4 rounded-full border border-stone-800" style="background-color: #537a99;"></span>
                            </div>
                            <span class="text-[11px] font-medium text-stone-200 group-hover:text-pink-300 transition-colors truncate">Serenity Rose</span>
                        </button>

                        <button type="button"
                                @click="applyThemePreset('#15803d', '#f0fdf4', '#047857')"
                                class="flex items-center gap-2 p-2.5 rounded-xl bg-stone-900/90 border border-stone-800 hover:border-emerald-400/60 hover:bg-stone-800/80 transition-all text-left group cursor-pointer">
                            <div class="flex -space-x-1.5 shrink-0">
                                <span class="w-4 h-4 rounded-full border border-stone-800" style="background-color: #15803d;"></span>
                                <span class="w-4 h-4 rounded-full border border-stone-800" style="background-color: #f0fdf4;"></span>
                                <span class="w-4 h-4 rounded-full border border-stone-800" style="background-color: #047857;"></span>
                            </div>
                            <span class="text-[11px] font-medium text-stone-200 group-hover:text-emerald-300 transition-colors truncate">Emerald Botanical</span>
                        </button>

                        <button type="button"
                                @click="applyThemePreset('#0284c7', '#f0f9ff', '#0369a1')"
                                class="flex items-center gap-2 p-2.5 rounded-xl bg-stone-900/90 border border-stone-800 hover:border-sky-400/60 hover:bg-stone-800/80 transition-all text-left group cursor-pointer">
                            <div class="flex -space-x-1.5 shrink-0">
                                <span class="w-4 h-4 rounded-full border border-stone-800" style="background-color: #0284c7;"></span>
                                <span class="w-4 h-4 rounded-full border border-stone-800" style="background-color: #f0f9ff;"></span>
                                <span class="w-4 h-4 rounded-full border border-stone-800" style="background-color: #0369a1;"></span>
                            </div>
                            <span class="text-[11px] font-medium text-stone-200 group-hover:text-sky-300 transition-colors truncate">Ocean Glamour</span>
                        </button>

                        <button type="button"
                                @click="applyThemePreset('#c2410c', '#fff7ed', '#9a3412')"
                                class="flex items-center gap-2 p-2.5 rounded-xl bg-stone-900/90 border border-stone-800 hover:border-amber-400/60 hover:bg-stone-800/80 transition-all text-left group cursor-pointer">
                            <div class="flex -space-x-1.5 shrink-0">
                                <span class="w-4 h-4 rounded-full border border-stone-800" style="background-color: #c2410c;"></span>
                                <span class="w-4 h-4 rounded-full border border-stone-800" style="background-color: #fff7ed;"></span>
                                <span class="w-4 h-4 rounded-full border border-stone-800" style="background-color: #9a3412;"></span>
                            </div>
                            <span class="text-[11px] font-medium text-stone-200 group-hover:text-amber-300 transition-colors truncate">Warm Terracotta</span>
                        </button>

                        <button type="button"
                                @click="applyThemePreset('#b45309', '#fefce8', '#78350f')"
                                class="flex items-center gap-2 p-2.5 rounded-xl bg-stone-900/90 border border-stone-800 hover:border-yellow-400/60 hover:bg-stone-800/80 transition-all text-left group cursor-pointer">
                            <div class="flex -space-x-1.5 shrink-0">
                                <span class="w-4 h-4 rounded-full border border-stone-800" style="background-color: #b45309;"></span>
                                <span class="w-4 h-4 rounded-full border border-stone-800" style="background-color: #fefce8;"></span>
                                <span class="w-4 h-4 rounded-full border border-stone-800" style="background-color: #78350f;"></span>
                            </div>
                            <span class="text-[11px] font-medium text-stone-200 group-hover:text-yellow-300 transition-colors truncate">Royal Gold</span>
                        </button>

                        <button type="button"
                                @click="applyThemePreset('#7e22ce', '#faf5ff', '#6b21a8')"
                                class="flex items-center gap-2 p-2.5 rounded-xl bg-stone-900/90 border border-stone-800 hover:border-purple-400/60 hover:bg-stone-800/80 transition-all text-left group cursor-pointer">
                            <div class="flex -space-x-1.5 shrink-0">
                                <span class="w-4 h-4 rounded-full border border-stone-800" style="background-color: #7e22ce;"></span>
                                <span class="w-4 h-4 rounded-full border border-stone-800" style="background-color: #faf5ff;"></span>
                                <span class="w-4 h-4 rounded-full border border-stone-800" style="background-color: #6b21a8;"></span>
                            </div>
                            <span class="text-[11px] font-medium text-stone-200 group-hover:text-purple-300 transition-colors truncate">Lavish Lavender</span>
                        </button>
                    </div>
                </div>
            </div>

            <div class="pt-5 border-t border-stone-800">
                <button type="button" @click="themeDrawerOpen = false" class="w-full py-3 bg-amber-500 hover:bg-amber-400 text-stone-950 text-xs font-bold rounded-xl transition-colors cursor-pointer shadow-lg shadow-amber-500/20">
                    Selesai &amp; Simpan
                </button>
            </div>

        </div>
    </div>

    {{-- Hidden File Input for Direct In-Place Photo Replacing --}}
    <input type="file" id="builder-direct-photo-input" accept="image/jpeg,image/png,image/webp,image/jpg" class="hidden" @change="handlePhotoFileSelected($event)">

</div>

{{-- ─── INLINE STYLES FOR BUILDER EDIT MODE ──────────────────────────── --}}
<style>
    /* In Visual Builder: ensure all AOS elements are immediately visible */
    [data-aos] {
        opacity: 1 !important;
        transform: none !important;
        visibility: visible !important;
        transition-property: none !important;
    }

    /* In Edit Mode: highlight editable elements */
    body.builder-mode-edit [data-builder-field],
    body.builder-mode-edit [data-builder-part] {
        outline: 1.5px dashed rgba(245, 158, 11, 0.4);
        outline-offset: 3px;
        cursor: text;
        border-radius: 4px;
        transition: outline 0.15s ease, background-color 0.15s ease;
    }
    body.builder-mode-edit [data-builder-field]:hover,
    body.builder-mode-edit [data-builder-part]:hover {
        outline: 2px dashed #f59e0b;
        background-color: rgba(245, 158, 11, 0.08);
    }
    body.builder-mode-edit [data-builder-field]:focus,
    body.builder-mode-edit [data-builder-part]:focus {
        outline: 2.5px solid #f59e0b !important;
        background-color: rgba(245, 158, 11, 0.12) !important;
        outline-offset: 4px;
    }

    /* Section Floating Action Pill */
    .builder-section-wrapper {
        position: relative !important;
    }
    .builder-section-toolbar {
        display: none;
        width: 100%;
        justify-content: center;
        align-items: center;
        margin-bottom: 14px;
        position: relative;
        z-index: 40;
        pointer-events: auto;
    }
    body.builder-mode-edit .builder-section-toolbar {
        display: flex !important;
    }
    body.builder-mode-preview .builder-section-toolbar {
        display: none !important;
    }

    /* Hidden Section Appearance in Edit Mode */
    body.builder-mode-edit .builder-section-hidden {
        opacity: 0.38 !important;
        filter: grayscale(40%) !important;
        position: relative !important;
    }
    body.builder-mode-edit .builder-section-hidden::after {
        content: "🚫 Bagian ini disembunyikan dari tamu";
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        background: #1c1917;
        color: #fca5a5;
        font-size: 11px;
        font-weight: 700;
        padding: 6px 16px;
        border-radius: 9999px;
        border: 1px solid #7f1d1d;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.4);
        pointer-events: none;
        z-index: 998;
    }

    /* In Guest Preview Mode: completely hide disabled sections */
    body.builder-mode-preview .builder-section-hidden {
        display: none !important;
    }

    /* Photo Upload Button Overlay */
    .builder-photo-container {
        position: relative !important;
    }
    .builder-photo-btn {
        position: absolute;
        bottom: 8px;
        right: 8px;
        z-index: 999;
        display: none;
        align-items: center;
        gap: 4px;
        background: #1c1917;
        color: #ffffff;
        font-size: 11px;
        font-weight: 600;
        padding: 4px 10px;
        border-radius: 9999px;
        border: 1px solid #44403c;
        cursor: pointer;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.3);
        transition: transform 0.15s ease;
    }
    .builder-photo-btn:hover {
        transform: scale(1.05);
        background: #292524;
    }
    body.builder-mode-edit .builder-photo-container:hover .builder-photo-btn {
        display: flex;
    }
</style>

{{-- ─── CLIENT-SIDE IN-PLACE EDITING ENGINE ──────────────────────────── --}}
<script>
function liveVisualBuilder() {
    return {
        mode: 'edit', // 'edit' or 'preview'
        saveStatus: 'saved', // 'saved', 'saving', 'error'
        themeDrawerOpen: false,
        activePhotoTarget: null,
        activeColorSlot: 'primary_color',
        activeLightness: 50,
        _themeDebounce: null,

        swatchColors: [
            '#D87A88', '#E11D48', '#F43F5E', '#EC4899', '#8B5CF6', '#6366F1', '#0284C7', '#0EA5E9',
            '#0D9488', '#10B981', '#15803D', '#CA8A04', '#D97706', '#EA580C', '#C2410C', '#537A99',
            '#FDF2F5', '#EDF4F9', '#F8FAFC', '#18181B', '#FFFFFF', '#E2E8F0', '#78350F', '#4C1D95'
        ],

        sections: {
            @foreach($availableSections as $key => $sec)
            '{{ $key }}': {
                enabled: {{ ($currentSections[$key]['enabled'] ?? $sec['enabled']) ? 'true' : 'false' }},
                title: "{{ addslashes($currentSections[$key]['title'] ?? $sec['title']) }}",
                subtitle: "{{ addslashes($currentSections[$key]['subtitle'] ?? ($sec['subtitle'] ?? '')) }}",
                content: "{{ addslashes($currentSections[$key]['content'] ?? ($sec['content'] ?? '')) }}"
            },
            @endforeach
        },

        theme: {
            primary_color: "{{ $couple->theme?->primary_color ?? '#d87a88' }}",
            secondary_color: "{{ $couple->theme?->secondary_color ?? '#fdf2f5' }}",
            accent_color: "{{ $couple->theme?->accent_color ?? '#537a99' }}",
            font_family: "{{ $couple->theme?->font_family ?? 'Playfair Display' }}"
        },

        init() {
            document.body.classList.add('builder-mode-edit');

            // Sync initial lightness
            const initialHex = this.theme[this.activeColorSlot] || '#d87a88';
            this.activeLightness = this.hexToHsl(initialHex).l;

            this.applyThemePreview();
            this.setupInlineEditableElements();
            this.setupSectionToolbars();
            this.setupPhotoButtons();

            this.$nextTick(() => {
                this.initColorWheel();
            });

            this.$watch('themeDrawerOpen', (isOpen) => {
                if (isOpen) {
                    this.$nextTick(() => {
                        this.redrawColorWheel();
                    });
                }
            });
        },

        initColorWheel() {
            const canvas = document.getElementById('builder-color-wheel-canvas');
            if (!canvas) return;
            const self = this;
            let isDragging = false;

            const handlePointer = (e) => {
                const rect = canvas.getBoundingClientRect();
                const clientX = e.touches ? e.touches[0].clientX : e.clientX;
                const clientY = e.touches ? e.touches[0].clientY : e.clientY;
                const x = clientX - rect.left;
                const y = clientY - rect.top;

                const cx = rect.width / 2;
                const cy = rect.height / 2;
                const dx = x - cx;
                const dy = y - cy;
                const dist = Math.hypot(dx, dy);
                const maxR = (rect.width / 2) - 4;

                let angle = Math.atan2(dy, dx) * (180 / Math.PI);
                if (angle < 0) angle += 360;
                const sat = Math.min(100, Math.max(0, Math.round((Math.min(dist, maxR) / maxR) * 100)));
                const hex = self.hslToHex(angle, sat, self.activeLightness);

                self.theme[self.activeColorSlot] = hex;
                self.applyThemePreview();
                self.redrawColorWheel();
                self.debouncedSaveTheme();
            };

            canvas.addEventListener('mousedown', (e) => {
                isDragging = true;
                handlePointer(e);
            });
            window.addEventListener('mousemove', (e) => {
                if (isDragging) handlePointer(e);
            });
            window.addEventListener('mouseup', () => {
                if (isDragging) {
                    isDragging = false;
                    self.saveTheme();
                }
            });

            canvas.addEventListener('touchstart', (e) => {
                isDragging = true;
                e.preventDefault();
                handlePointer(e);
            }, { passive: false });
            canvas.addEventListener('touchmove', (e) => {
                if (isDragging) {
                    e.preventDefault();
                    handlePointer(e);
                }
            }, { passive: false });
            canvas.addEventListener('touchend', () => {
                if (isDragging) {
                    isDragging = false;
                    self.saveTheme();
                }
            });

            this.redrawColorWheel();
        },

        redrawColorWheel() {
            const canvas = document.getElementById('builder-color-wheel-canvas');
            if (!canvas) return;
            const ctx = canvas.getContext('2d');
            const w = canvas.width;
            const h = canvas.height;
            const cx = w / 2;
            const cy = h / 2;
            const radius = cx - 4;

            ctx.clearRect(0, 0, w, h);

            // Draw Wheel
            for (let angle = 0; angle < 360; angle += 1) {
                const startAngle = (angle - 1.5) * Math.PI / 180;
                const endAngle = (angle + 1.5) * Math.PI / 180;
                ctx.beginPath();
                ctx.moveTo(cx, cy);
                ctx.arc(cx, cy, radius, startAngle, endAngle);
                ctx.closePath();

                const grad = ctx.createRadialGradient(cx, cy, 0, cx, cy, radius);
                grad.addColorStop(0, '#ffffff');
                grad.addColorStop(1, `hsl(${angle}, 100%, 50%)`);
                ctx.fillStyle = grad;
                ctx.fill();
            }

            // Draw active color indicator pointer
            const currentHex = this.theme[this.activeColorSlot] || '#d87a88';
            const hsl = this.hexToHsl(currentHex);
            const rad = hsl.h * Math.PI / 180;
            const dist = (hsl.s / 100) * radius;
            const ix = cx + dist * Math.cos(rad);
            const iy = cy + dist * Math.sin(rad);

            ctx.beginPath();
            ctx.arc(ix, iy, 7, 0, Math.PI * 2);
            ctx.strokeStyle = '#ffffff';
            ctx.lineWidth = 2.5;
            ctx.stroke();

            ctx.beginPath();
            ctx.arc(ix, iy, 8.5, 0, Math.PI * 2);
            ctx.strokeStyle = 'rgba(0,0,0,0.85)';
            ctx.lineWidth = 1.5;
            ctx.stroke();
        },

        setActiveSlot(slot) {
            this.activeColorSlot = slot;
            const hex = this.theme[slot] || '#d87a88';
            const hsl = this.hexToHsl(hex);
            this.activeLightness = hsl.l;
            this.$nextTick(() => {
                this.redrawColorWheel();
            });
        },

        handleLightnessChange() {
            const currentHex = this.theme[this.activeColorSlot] || '#d87a88';
            const hsl = this.hexToHsl(currentHex);
            const newHex = this.hslToHex(hsl.h, hsl.s, parseInt(this.activeLightness));
            this.theme[this.activeColorSlot] = newHex;
            this.applyThemePreview();
            this.redrawColorWheel();
            this.debouncedSaveTheme();
        },

        handleHexInput(val) {
            let clean = val.trim();
            if (!clean.startsWith('#')) clean = '#' + clean;
            if (/^#[0-9A-Fa-f]{6}$/.test(clean)) {
                this.theme[this.activeColorSlot] = clean.toUpperCase();
                const hsl = this.hexToHsl(clean);
                this.activeLightness = hsl.l;
                this.applyThemePreview();
                this.redrawColorWheel();
                this.debouncedSaveTheme();
            }
        },

        selectSwatch(hex) {
            this.theme[this.activeColorSlot] = hex.toUpperCase();
            const hsl = this.hexToHsl(hex);
            this.activeLightness = hsl.l;
            this.applyThemePreview();
            this.redrawColorWheel();
            this.saveTheme();
        },

        debouncedSaveTheme() {
            clearTimeout(this._themeDebounce);
            this._themeDebounce = setTimeout(() => {
                this.saveTheme();
            }, 400);
        },

        hslToHex(h, s, l) {
            s /= 100;
            l /= 100;
            const a = s * Math.min(l, 1 - l);
            const f = n => {
                const k = (n + h / 30) % 12;
                const color = l - a * Math.max(Math.min(k - 3, 9 - k, 1), -1);
                return Math.round(255 * color).toString(16).padStart(2, '0');
            };
            return `#${f(0)}${f(8)}${f(4)}`.toUpperCase();
        },

        hexToHsl(hex) {
            if (!hex) return { h: 0, s: 100, l: 50 };
            let c = hex.replace(/^#/, '');
            if (c.length === 3) c = c.split('').map(x => x + x).join('');
            if (c.length !== 6) return { h: 0, s: 100, l: 50 };
            const r = parseInt(c.substring(0, 2), 16) / 255;
            const g = parseInt(c.substring(2, 4), 16) / 255;
            const b = parseInt(c.substring(4, 6), 16) / 255;
            const max = Math.max(r, g, b), min = Math.min(r, g, b);
            let h, s, l = (max + min) / 2;
            if (max === min) {
                h = s = 0;
            } else {
                const d = max - min;
                s = l > 0.5 ? d / (2 - max - min) : d / (max + min);
                switch (max) {
                    case r: h = ((g - b) / d + (g < b ? 6 : 0)); break;
                    case g: h = ((b - r) / d + 2); break;
                    case b: h = ((r - g) / d + 4); break;
                }
                h = Math.round(h * 60);
            }
            return { h: h || 0, s: Math.round(s * 100), l: Math.round(l * 100) };
        },

        applyThemePreview() {
            const root = document.documentElement;
            if (this.theme.primary_color) {
                root.style.setProperty('--c-rose', this.theme.primary_color);
                root.style.setProperty('--c-primary', this.theme.primary_color);
            }
            if (this.theme.secondary_color) {
                root.style.setProperty('--c-bg-pink', this.theme.secondary_color);
                root.style.setProperty('--c-secondary', this.theme.secondary_color);
            }
            if (this.theme.accent_color) {
                root.style.setProperty('--c-blue', this.theme.accent_color);
                root.style.setProperty('--c-accent', this.theme.accent_color);
            }
            if (this.theme.font_family) {
                root.style.setProperty('--font-script', `'${this.theme.font_family}', cursive`);
                root.style.setProperty('--font-serif', `'${this.theme.font_family}', serif`);
                root.style.setProperty('--font-invitation', `'${this.theme.font_family}', serif`);
            }
        },

        applyThemePreset(primary, secondary, accent, font = null) {
            this.theme.primary_color = primary;
            this.theme.secondary_color = secondary;
            this.theme.accent_color = accent;
            if (font) this.theme.font_family = font;

            const currentHex = this.theme[this.activeColorSlot] || primary;
            this.activeLightness = this.hexToHsl(currentHex).l;

            this.applyThemePreview();
            this.redrawColorWheel();
            this.saveTheme();
        },

        setMode(newMode) {
            this.mode = newMode;
            if (newMode === 'edit') {
                document.body.classList.remove('builder-mode-preview');
                document.body.classList.add('builder-mode-edit');
                document.querySelectorAll('[data-builder-field], [data-builder-part]').forEach(el => {
                    el.setAttribute('contenteditable', 'true');
                });
            } else {
                document.body.classList.remove('builder-mode-edit');
                document.body.classList.add('builder-mode-preview');
                document.querySelectorAll('[data-builder-field], [data-builder-part]').forEach(el => {
                    el.removeAttribute('contenteditable');
                });
            }
        },

        setupInlineEditableElements() {
            const self = this;
            const elements = document.querySelectorAll('[data-builder-field], [data-builder-part]');

            elements.forEach(el => {
                el.setAttribute('contenteditable', 'true');
                el.setAttribute('spellcheck', 'false');

                // If editable element is nested inside a link, prevent navigation when typing in Edit Mode
                const parentLink = el.closest('a');
                if (parentLink) {
                    parentLink.addEventListener('click', function(e) {
                        if (self.mode === 'edit' && (e.target === el || el.contains(e.target))) {
                            // User clicked text to edit, don't follow link
                            e.preventDefault();
                        }
                    });
                }

                // Clean paste (text only)
                el.addEventListener('paste', function(e) {
                    e.preventDefault();
                    const text = (e.clipboardData || window.clipboardData).getData('text/plain');
                    document.execCommand('insertText', false, text);
                });

                // Submit on Enter for single-line titles
                el.addEventListener('keydown', function(e) {
                    if (e.key === 'Enter' && !el.dataset.multiline) {
                        e.preventDefault();
                        el.blur();
                    }
                });

                // Debounced Autosave
                let debounceTimeout = null;
                el.addEventListener('input', function() {
                    self.saveStatus = 'saving';
                    clearTimeout(debounceTimeout);
                    debounceTimeout = setTimeout(() => {
                        self.saveInlineElement(el);
                    }, 400);
                });

                el.addEventListener('blur', function() {
                    clearTimeout(debounceTimeout);
                    self.saveInlineElement(el);
                });
            });
        },

        async saveInlineElement(el) {
            this.saveStatus = 'saving';
            const value = el.innerText.trim();

            let payload = {};
            if (el.dataset.builderField) {
                payload = {
                    field: el.dataset.builderField,
                    value: value
                };
            } else if (el.dataset.builderSection && el.dataset.builderPart) {
                payload = {
                    section_key: el.dataset.builderSection,
                    part: el.dataset.builderPart,
                    value: value
                };
            }

            try {
                const response = await fetch("{{ route('couple.builder.update-field', $couple) }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': "{{ csrf_token() }}",
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify(payload)
                });

                const data = await response.json();
                if (data.success) {
                    this.saveStatus = 'saved';
                    // Dynamically update Instagram link targets in the DOM
                    if (el.dataset.builderField === 'bride_instagram') {
                        const clean = value.replace(/^https?:\/\/(www\.)?instagram\.com\/?/i, '').replace(/^@+/, '').trim();
                        const link = document.getElementById('bride-instagram-link');
                        if (link) link.href = clean ? 'https://instagram.com/' + clean : 'https://instagram.com';
                    } else if (el.dataset.builderField === 'groom_instagram') {
                        const clean = value.replace(/^https?:\/\/(www\.)?instagram\.com\/?/i, '').replace(/^@+/, '').trim();
                        const link = document.getElementById('groom-instagram-link');
                        if (link) link.href = clean ? 'https://instagram.com/' + clean : 'https://instagram.com';
                    }
                } else {
                    this.saveStatus = 'error';
                }
            } catch (e) {
                console.error('Error saving inline field:', e);
                this.saveStatus = 'error';
            }
        },

        setupSectionToolbars() {
            const self = this;
            // Target only root section containers, never inner title/subtitle parts
            document.querySelectorAll('[data-builder-section]:not([data-builder-part])').forEach(sectionEl => {
                const sectionKey = sectionEl.dataset.builderSection;
                if (!sectionKey || sectionEl.querySelector('.builder-section-toolbar')) return;

                sectionEl.classList.add('builder-section-wrapper');

                const titleMap = {
                    'profile': 'Profil Mempelai',
                    'quote': 'Ayat & Kutipan Suci',
                    'countdown': 'Hitung Mundur Waktu',
                    'events': 'Rangkaian Acara',
                    'location': 'Lokasi & Peta',
                    'story': 'Cerita Cinta',
                    'gallery': 'Galeri Foto',
                    'video': 'Video Pernikahan',
                    'gift': 'Tanda Kasih & Hadiah',
                    'rsvp': 'Konfirmasi RSVP',
                    'guestbook': 'Buku Tamu & Doa',
                    'footer': 'Penutup & Terima Kasih'
                };
                const sectionName = titleMap[sectionKey] || sectionKey.toUpperCase();

                // Create sleek pill placed above section contents
                const toolbar = document.createElement('div');
                toolbar.className = 'builder-section-toolbar';
                toolbar.innerHTML = `
                    <div class="inline-flex items-center gap-2.5 px-3.5 py-1.5 bg-stone-950/90 backdrop-blur-md text-white rounded-full border border-stone-700/80 shadow-xl text-xs select-none">
                        <span class="text-[11px] font-bold text-amber-400">🏷️ ${sectionName}</span>
                        <span class="text-stone-600">|</span>
                        <button type="button" class="btn-toggle-visibility text-[11px] font-semibold px-2.5 py-0.5 rounded-full ${self.sections[sectionKey]?.enabled ? 'bg-stone-800 text-stone-200 hover:text-white' : 'bg-rose-950 text-rose-300 border border-rose-800'} transition-all cursor-pointer">
                            ${self.sections[sectionKey]?.enabled ? '👁️ Sembunyikan' : '🚫 Tampilkan'}
                        </button>
                    </div>
                `;

                const toggleBtn = toolbar.querySelector('.btn-toggle-visibility');
                toggleBtn.addEventListener('click', (e) => {
                    e.stopPropagation();
                    self.toggleSectionVisibility(sectionKey, sectionEl, toggleBtn);
                });

                // Prepend so it sits cleanly above the cards and text
                sectionEl.prepend(toolbar);
            });
        },

        async toggleSectionVisibility(sectionKey, sectionEl, toggleBtn) {
            this.saveStatus = 'saving';
            const currentEnabled = this.sections[sectionKey]?.enabled ?? true;
            const newEnabled = !currentEnabled;

            this.sections[sectionKey].enabled = newEnabled;

            if (newEnabled) {
                sectionEl.classList.remove('builder-section-hidden');
                toggleBtn.className = 'btn-toggle-visibility text-[11px] font-semibold px-2.5 py-0.5 rounded-full bg-stone-800 text-stone-200 hover:text-white cursor-pointer';
                toggleBtn.innerHTML = '👁️ Sembunyikan';
            } else {
                sectionEl.classList.add('builder-section-hidden');
                toggleBtn.className = 'btn-toggle-visibility text-[11px] font-semibold px-2.5 py-0.5 rounded-full bg-rose-950 text-rose-300 border border-rose-800 cursor-pointer';
                toggleBtn.innerHTML = '🚫 Tampilkan';
            }

            try {
                const response = await fetch("{{ route('couple.builder.toggle-section', $couple) }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': "{{ csrf_token() }}",
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({
                        section_key: sectionKey,
                        enabled: newEnabled ? 1 : 0
                    })
                });

                const data = await response.json();
                if (data.success) {
                    this.saveStatus = 'saved';
                } else {
                    this.saveStatus = 'error';
                }
            } catch (e) {
                this.saveStatus = 'error';
            }
        },

        setupPhotoButtons() {
            const self = this;
            document.querySelectorAll('[data-builder-photo]').forEach(photoContainer => {
                const photoType = photoContainer.dataset.builderPhoto;
                if (!photoType || photoContainer.querySelector('.builder-photo-btn')) return;

                photoContainer.classList.add('builder-photo-container');

                const btn = document.createElement('button');
                btn.type = 'button';
                btn.className = 'builder-photo-btn';
                btn.innerHTML = '<span>📸</span><span>Ganti Foto</span>';
                btn.addEventListener('click', (e) => {
                    e.preventDefault();
                    e.stopPropagation();
                    self.triggerPhotoUpload(photoType, photoContainer);
                });

                photoContainer.appendChild(btn);
            });
        },

        triggerPhotoUpload(photoType, containerEl) {
            this.activePhotoTarget = {
                type: photoType,
                container: containerEl
            };
            const input = document.getElementById('builder-direct-photo-input');
            if (input) {
                input.value = '';
                input.click();
            }
        },

        async handlePhotoFileSelected(event) {
            const file = event.target.files[0];
            if (!file || !this.activePhotoTarget) return;

            this.saveStatus = 'saving';
            const formData = new FormData();
            formData.append('photo_type', this.activePhotoTarget.type);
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
                    this.saveStatus = 'saved';
                    const img = this.activePhotoTarget.container.querySelector('img');
                    if (img) {
                        img.src = data.url;
                    }
                } else {
                    this.saveStatus = 'error';
                    alert(data.message || 'Gagal mengunggah foto.');
                }
            } catch (e) {
                this.saveStatus = 'error';
                console.error('Error uploading photo:', e);
            }
        },

        async saveTheme() {
            this.saveStatus = 'saving';
            this.applyThemePreview();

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
        }
    };
}
</script>
