<div x-data="{
        open: false,
        guestName: '',
        phoneNumber: '',
        copiedLink: false,
        copiedWa: false,
        baseUrl: @js(route('invite.show', ['couple' => $couple->slug])),
        bride: @js($couple->bride_name),
        groom: @js($couple->groom_name),
        date: @js($couple->wedding_date ? $couple->wedding_date->translatedFormat('l, d F Y') : '-'),
        venue: @js($couple->venue_name ?? $couple->venue_address ?? '-'),
        templateText: @js($couple->whatsapp_template ?: \App\Models\Couple::getDefaultWhatsappTemplate()),

        get generatedLink() {
            if (!this.guestName || this.guestName.trim() === '') {
                return this.baseUrl;
            }
            return this.baseUrl + '?to=' + encodeURIComponent(this.guestName.trim());
        },

        get generatedWaMessage() {
            const name = this.guestName && this.guestName.trim() !== '' ? this.guestName.trim() : 'Bapak/Ibu/Saudara/i';
            let msg = this.templateText;
            msg = msg.replaceAll('{guest-name}', name);
            msg = msg.replaceAll('{nama-tamu}', name);
            msg = msg.replaceAll('{bride-name}', this.bride);
            msg = msg.replaceAll('{groom-name}', this.groom);
            msg = msg.replaceAll('{couple-name}', this.bride + ' & ' + this.groom);
            msg = msg.replaceAll('{date}', this.date);
            msg = msg.replaceAll('{tanggal}', this.date);
            msg = msg.replaceAll('{venue}', this.venue);
            msg = msg.replaceAll('{lokasi}', this.venue);
            msg = msg.replaceAll('{link}', this.generatedLink);
            return msg;
        },

        get waDirectUrl() {
            let phone = this.phoneNumber ? this.phoneNumber.replace(/\D/g, '') : '';
            if (phone.startsWith('0')) {
                phone = '62' + phone.substring(1);
            }
            const encodedText = encodeURIComponent(this.generatedWaMessage);
            if (phone) {
                return 'https://api.whatsapp.com/send?phone=' + phone + '&text=' + encodedText;
            }
            return 'https://api.whatsapp.com/send?text=' + encodedText;
        },

        copyLink() {
            navigator.clipboard.writeText(this.generatedLink).then(() => {
                this.copiedLink = true;
                setTimeout(() => { this.copiedLink = false; }, 2000);
            });
        },

        copyWaMessage() {
            navigator.clipboard.writeText(this.generatedWaMessage).then(() => {
                this.copiedWa = true;
                setTimeout(() => { this.copiedWa = false; }, 2000);
            });
        },

        openGeneratedLink() {
            window.open(this.generatedLink, '_blank');
        },

        sendWhatsApp() {
            window.open(this.waDirectUrl, '_blank');
        },

        resetForm() {
            this.guestName = '';
            this.phoneNumber = '';
            this.copiedLink = false;
            this.copiedWa = false;
        }
     }"
     @open-custom-link-modal.window="open = true; resetForm();"
     @keydown.escape.window="open = false"
     x-cloak>

    {{-- Main Modal Container --}}
    <div x-show="open"
         class="fixed inset-0 z-50 overflow-y-auto"
         role="dialog"
         aria-modal="true"
         style="display: none;">
        
        {{-- Background Backdrop (Clicking backdrop closes modal) --}}
        <div x-show="open"
             x-transition:enter="ease-out duration-300"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="ease-in duration-200"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             class="fixed inset-0 bg-stone-900/60 backdrop-blur-xs transition-opacity"
             @click="open = false"
             aria-hidden="true"></div>

        {{-- Center Content Wrapper --}}
        <div class="flex min-h-full items-center justify-center p-4 sm:p-6 text-center">
            
            {{-- Modal Panel (Clicking panel stops propagation so it NEVER closes accidentally) --}}
            <div x-show="open"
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
                        <div class="w-10 h-10 rounded-xl bg-amber-500/10 border border-amber-500/20 text-amber-600 flex items-center justify-center shrink-0">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/>
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-base font-bold text-stone-900">Buat Link Undangan Khusus</h3>
                            <p class="text-xs text-stone-500 mt-0.5">Instan tanpa perlu menambahkan ke buku daftar tamu.</p>
                        </div>
                    </div>

                    <button type="button"
                            @click="open = false"
                            class="p-2 rounded-xl text-stone-400 hover:text-stone-700 hover:bg-stone-100 transition-colors cursor-pointer"
                            title="Tutup">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>

                {{-- Modal Body (Scrollable) --}}
                <div class="p-5 sm:p-6 space-y-5 overflow-y-auto flex-1">
                    {{-- Input Guest Name --}}
                    <div>
                        <label class="block text-xs font-bold text-stone-800 mb-1">
                            Nama Tamu / Penerima Undangan *
                        </label>
                        <div class="relative">
                            <input type="text"
                                   x-model="guestName"
                                   placeholder="Ketik nama, misal: Bpk. Bambang & Rekan Kantor"
                                   class="w-full text-xs sm:text-sm bg-stone-50 border border-stone-200 rounded-xl px-3.5 py-2.5 focus:bg-white focus:border-stone-900 focus:outline-none transition-colors">
                            <template x-if="guestName">
                                <button type="button"
                                        @click="guestName = ''"
                                        class="absolute right-3 top-1/2 -translate-y-1/2 text-stone-400 hover:text-stone-600 text-xs">
                                    ✕
                                </button>
                            </template>
                        </div>
                        <p class="text-[11px] text-stone-400 mt-1">
                            Nama ini otomatis tercantum di sampul depan dan pembuka undangan tamu.
                        </p>
                    </div>

                    {{-- Optional Phone Number --}}
                    <div>
                        <label class="block text-xs font-semibold text-stone-700 mb-1">
                            Nomor WhatsApp Tujuan (Opsional)
                        </label>
                        <input type="text"
                               x-model="phoneNumber"
                               placeholder="Contoh: 08123456789 (opsional)"
                               class="w-full text-xs bg-stone-50 border border-stone-200 rounded-xl px-3.5 py-2 focus:bg-white focus:border-stone-900 focus:outline-none font-mono">
                        <p class="text-[11px] text-stone-400 mt-1">
                            Jika diisi, tombol WhatsApp akan langsung membuka chat ke nomor tersebut.
                        </p>
                    </div>

                    {{-- Generated Result Box --}}
                    <div class="space-y-4 pt-2">
                        {{-- 1. Link Section --}}
                        <div class="p-4 rounded-xl bg-amber-50/60 border border-amber-200/70 space-y-2.5">
                            <div class="flex items-center justify-between">
                                <span class="text-[10px] uppercase font-bold tracking-wider text-amber-800">
                                    🔗 Link Undangan Digital
                                </span>
                                <span class="text-[10px] text-amber-700/80 font-medium">Siap dibagikan</span>
                            </div>

                            <div class="p-2.5 bg-white rounded-lg border border-amber-200/80 font-mono text-xs text-stone-800 break-all select-all"
                                 x-text="generatedLink">
                            </div>

                            <div class="flex items-center gap-2 pt-1">
                                <button type="button"
                                        @click="copyLink()"
                                        class="flex-1 py-2 px-3 bg-stone-900 text-white rounded-lg text-xs font-semibold hover:bg-stone-800 transition-colors flex items-center justify-center gap-1.5 shadow-2xs cursor-pointer">
                                    <template x-if="copiedLink">
                                        <span class="text-emerald-300 font-bold">✓ Berhasil Disalin!</span>
                                    </template>
                                    <template x-if="!copiedLink">
                                        <span class="flex items-center gap-1.5">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/>
                                            </svg>
                                            Salin Link
                                        </span>
                                    </template>
                                </button>

                                <button type="button"
                                        @click="openGeneratedLink()"
                                        class="py-2 px-3 bg-white border border-stone-200 text-stone-700 rounded-lg text-xs font-semibold hover:bg-stone-50 transition-colors flex items-center gap-1 cursor-pointer"
                                        title="Pratinjau link undangan ini">
                                    <span>Buka</span>
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5 text-stone-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                                    </svg>
                                </button>
                            </div>
                        </div>

                        {{-- 2. WhatsApp Text Section --}}
                        <div class="p-4 rounded-xl bg-stone-50 border border-stone-200/80 space-y-2.5">
                            <div class="flex items-center justify-between">
                                <span class="text-[10px] uppercase font-bold tracking-wider text-emerald-800 flex items-center gap-1">
                                    <span>💬</span>
                                    <span>Format Pesan WhatsApp</span>
                                </span>
                                <button type="button"
                                        @click="copyWaMessage()"
                                        class="text-[11px] font-semibold text-emerald-700 hover:text-emerald-800 underline cursor-pointer">
                                    <span x-text="copiedWa ? '✓ Pesan Disalin!' : 'Salin Teks Pesan'"></span>
                                </button>
                            </div>

                            <div class="p-3 bg-white rounded-lg border border-stone-200/70 text-xs text-stone-700 font-normal whitespace-pre-wrap max-h-36 overflow-y-auto leading-relaxed"
                                 x-text="generatedWaMessage">
                            </div>

                            <div class="pt-1">
                                <button type="button"
                                        @click="sendWhatsApp()"
                                        class="w-full py-2.5 px-4 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-xs font-semibold transition-all flex items-center justify-center gap-2 shadow-xs cursor-pointer">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.711 2.598 2.664-.698c.969.54 1.861.855 2.796.855 3.18 0 5.767-2.587 5.768-5.766 0-3.18-2.587-5.766-5.768-5.766zm9.969 5.766c0 5.485-4.464 9.949-9.969 9.949-1.748 0-3.38-.454-4.802-1.246l-5.229 1.359 1.385-5.097c-.895-1.488-1.354-3.197-1.354-4.965 0-5.485 4.464-9.949 9.969-9.949 5.505 0 10 4.464 10 9.949z"/>
                                    </svg>
                                    <span>Kirim via WhatsApp</span>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Modal Footer --}}
                <div class="p-4 sm:p-5 border-t border-stone-100 bg-stone-50/50 flex items-center justify-end shrink-0">
                    <button type="button"
                            @click="open = false"
                            class="px-4 py-2 bg-stone-200 hover:bg-stone-300 text-stone-700 text-xs font-semibold rounded-xl transition-colors cursor-pointer">
                        Selesai / Tutup
                    </button>
                </div>

            </div>
        </div>
    </div>
</div>
