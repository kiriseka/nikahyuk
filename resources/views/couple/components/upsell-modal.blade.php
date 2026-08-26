{{-- Interactive Tier Upsell Modal Component --}}
<div x-data="upsellModalComponent()"
     x-init="initUpsell()"
     @open-upsell.window="openModal($event.detail)"
     @open-upsell-modal.window="openModal($event.detail)"
     @keydown.escape.window="closeModal()"
     x-show="isOpen"
     x-cloak
     class="fixed inset-0 z-50 overflow-y-auto"
     role="dialog"
     aria-modal="true">

    {{-- Background Backdrop (Click to close) --}}
    <div x-show="isOpen"
         x-transition:enter="ease-out duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="fixed inset-0 bg-stone-900/60 backdrop-blur-sm transition-opacity"
         @click="closeModal()"
         aria-hidden="true"></div>

    {{-- Center Content Wrapper --}}
    <div class="flex min-h-full items-center justify-center p-4 sm:p-6 text-center">
        
        {{-- Modal Panel (Click inside does not close) --}}
        <div x-show="isOpen"
             x-transition:enter="ease-out duration-300"
             x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
             x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
             x-transition:leave="ease-in duration-200"
             x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
             x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
             class="relative bg-white rounded-2xl sm:rounded-3xl border border-stone-200 shadow-2xl w-full max-w-lg overflow-hidden text-left z-10 flex flex-col max-h-[90vh] my-6"
             @click.stop>
            
            {{-- Modal Header --}}
            <div class="p-5 sm:p-6 border-b border-stone-100 flex items-center justify-between bg-stone-50/70 shrink-0">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-amber-500/10 border border-amber-500/20 text-amber-600 flex items-center justify-center text-xl shrink-0">
                        <span x-text="icon">👑</span>
                    </div>
                    <div>
                        <h3 class="text-base font-bold text-stone-900" x-text="title">
                            Tingkatkan Paket Anda
                        </h3>
                        <p class="text-xs text-stone-500 mt-0.5">
                            Paket Saat Ini: <span class="font-semibold text-stone-800">{{ $couple->plan_label }}</span>
                        </p>
                    </div>
                </div>

                <button type="button"
                        @click="closeModal()"
                        class="p-2 rounded-xl text-stone-400 hover:text-stone-700 hover:bg-stone-100 transition-colors cursor-pointer"
                        title="Tutup">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            {{-- Modal Body (Scrollable) --}}
            <div class="p-5 sm:p-6 space-y-4 overflow-y-auto flex-1">
                
                {{-- Reason / Context Box --}}
                <div class="p-4 rounded-xl bg-amber-50/70 border border-amber-200/80 text-xs text-stone-700 leading-relaxed flex items-start gap-2.5">
                    <span class="text-amber-600 font-bold shrink-0 text-sm mt-0.5">💡</span>
                    <div class="flex-1" x-html="cleanMessage"></div>
                </div>

                {{-- Interactive 3-Tier Selector --}}
                <div>
                    <label class="block text-xs font-bold text-stone-800 mb-2">
                        Pilih Paket Upgrade:
                    </label>

                    <div class="grid grid-cols-3 gap-2 sm:gap-2.5">
                        
                        {{-- 1. Bronze --}}
                        <button type="button"
                                @click="selectedPlan = 'bronze'"
                                class="p-3 rounded-xl border-2 transition-all flex flex-col items-center text-center relative cursor-pointer"
                                :class="selectedPlan === 'bronze'
                                    ? 'border-stone-900 bg-stone-900 text-white shadow-xs'
                                    : 'border-stone-200 bg-stone-50 hover:bg-stone-100 text-stone-700'">
                            <span class="text-xs font-bold">🥉 Bronze</span>
                            <span class="text-xs font-extrabold mt-1">Rp 25rb</span>
                            <span class="text-[10px] opacity-75 mt-0.5">100 Tamu</span>
                        </button>

                        {{-- 2. Silver --}}
                        <button type="button"
                                @click="selectedPlan = 'silver'"
                                class="p-3 rounded-xl border-2 transition-all flex flex-col items-center text-center relative cursor-pointer"
                                :class="selectedPlan === 'silver'
                                    ? 'border-stone-900 bg-stone-900 text-white shadow-xs'
                                    : 'border-stone-200 bg-stone-50 hover:bg-stone-100 text-stone-700'">
                            <span class="text-xs font-bold">🥈 Silver</span>
                            <span class="text-xs font-extrabold mt-1">Rp 99rb</span>
                            <span class="text-[10px] opacity-75 mt-0.5">350 Tamu+MP3</span>
                        </button>

                        {{-- 3. Gold VIP --}}
                        <button type="button"
                                @click="selectedPlan = 'gold'"
                                class="p-3 rounded-xl border-2 transition-all flex flex-col items-center text-center relative cursor-pointer"
                                :class="selectedPlan === 'gold'
                                    ? 'border-stone-900 bg-stone-900 text-white shadow-xs'
                                    : 'border-stone-200 bg-stone-50 hover:bg-stone-100 text-stone-700'">
                            <span class="text-xs font-bold">👑 Gold VIP</span>
                            <span class="text-xs font-extrabold mt-1">Rp 199rb</span>
                            <span class="text-[10px] opacity-75 mt-0.5">Unlimited</span>
                        </button>

                    </div>
                </div>

                {{-- Selected Plan Feature Card --}}
                <div class="p-4 rounded-xl bg-stone-50 border border-stone-200/80 space-y-2.5">
                    <div class="flex items-center justify-between border-b border-stone-200/70 pb-2">
                        <span class="text-xs font-bold text-stone-900" x-text="tierConfigs[selectedPlan].name"></span>
                        <span class="text-xs font-extrabold text-stone-900" x-text="tierConfigs[selectedPlan].priceFormatted"></span>
                    </div>

                    <ul class="space-y-1.5 text-xs text-stone-600">
                        <template x-for="(feat, idx) in tierConfigs[selectedPlan].features" :key="idx">
                            <li class="flex items-start gap-2">
                                <span class="text-emerald-600 font-bold shrink-0">✓</span>
                                <span x-html="feat"></span>
                            </li>
                        </template>
                    </ul>
                </div>

                {{-- Action Button --}}
                <form method="POST" action="{{ route('couple.upgrade.process', $couple) }}" class="pt-1">
                    @csrf
                    <input type="hidden" name="plan" :value="selectedPlan">
                    
                    <button type="submit"
                            class="w-full py-3 px-4 bg-stone-900 hover:bg-stone-800 text-white rounded-xl text-xs sm:text-sm font-semibold transition-colors flex items-center justify-center gap-2 shadow-xs cursor-pointer">
                        <span>Tingkatkan ke <span x-text="tierConfigs[selectedPlan].name"></span></span>
                        <span>•</span>
                        <span x-text="tierConfigs[selectedPlan].priceFormatted"></span>
                        <span>&rarr;</span>
                    </button>
                </form>

            </div>

            {{-- Modal Footer --}}
            <div class="p-4 sm:p-5 border-t border-stone-100 bg-stone-50/50 flex items-center justify-between shrink-0">
                <a href="{{ route('couple.upgrade.show', $couple) }}"
                   class="text-xs text-stone-600 hover:text-stone-900 font-medium underline">
                    Bandingkan 4 Paket Lengkap &rarr;
                </a>

                <button type="button"
                        @click="closeModal()"
                        class="px-4 py-2 bg-stone-200 hover:bg-stone-300 text-stone-700 text-xs font-semibold rounded-xl transition-colors cursor-pointer">
                    Selesai / Tutup
                </button>
            </div>

        </div>
    </div>
</div>

<script>
function upsellModalComponent() {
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
            // Parse decoded html entities if present
            let txt = this.rawMessage;
            let temp = document.createElement('div');
            temp.innerHTML = txt;
            return temp.innerHTML || txt;
        },
        initUpsell() {
            @if(session('show_upsell'))
                @php
                    $upsellData = session('show_upsell');
                @endphp
                this.openModal({
                    title: '{{ addslashes($upsellData['title'] ?? 'Batas Kuota Tercapai') }}',
                    message: {!! json_encode($upsellData['message'] ?? '') !!},
                    icon: '{{ addslashes($upsellData['icon'] ?? '👑') }}',
                    plan: '{{ addslashes($upsellData['plan'] ?? 'silver') }}'
                });
            @endif
        },
        openModal(detail = {}) {
            this.title = detail.title || (detail.featureName ? 'Fitur Eksklusif: ' + detail.featureName : 'Tingkatkan Paket Anda');
            this.rawMessage = detail.message || (detail.featureName ? 'Fitur <strong>' + detail.featureName + '</strong> memerlukan paket yang lebih tinggi.' : '');
            this.icon = detail.icon || '👑';
            
            let reqTier = (detail.plan || detail.requiredTier || '').toLowerCase();
            if (reqTier.includes('gold') || this.title.includes('Tema') || this.title.includes('Watermark') || this.title.includes('VIP')) {
                this.selectedPlan = 'gold';
            } else if (reqTier.includes('bronze')) {
                this.selectedPlan = 'bronze';
            } else {
                this.selectedPlan = 'silver';
            }

            this.isOpen = true;
        },
        closeModal() {
            this.isOpen = false;
        }
    };
}
</script>
