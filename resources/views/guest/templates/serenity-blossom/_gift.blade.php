{{-- ─── GIFT / DIGITAL ANGPAO SECTION ───────────────────────── --}}
<section id="gift" data-builder-section="gift" class="relative py-20 px-6 overflow-hidden @if(!empty($isBuilder) && !$couple->hasSection('gift')) builder-section-hidden @endif"
         x-data="{
             copiedKey: null,
             copyToClipboard(text, key) {
                 navigator.clipboard.writeText(text).then(() => {
                     this.copiedKey = key;
                     setTimeout(() => { this.copiedKey = null; }, 2500);
                 });
             }
         }">

    <div class="max-w-xl mx-auto text-center relative z-10">
        
        {{-- Section Subtitle & Title --}}
        <div data-aos="fade-down" data-aos-duration="1000">
            <p data-builder-section="gift" data-builder-part="subtitle" class="text-xs uppercase tracking-[0.3em] text-[#d87a88] font-semibold mb-2">
                {{ $couple->getSectionSubtitle('gift', 'Tanda Kasih') }}
            </p>
            <h2 data-builder-section="gift" data-builder-part="title" class="font-script text-4xl sm:text-5xl text-[#223547] mb-4">
                {{ $couple->getSectionTitle('gift', 'Hadiah & Tanda Kasih') }}
            </h2>
            <p data-builder-section="gift" data-builder-part="content" class="text-xs sm:text-sm text-[#537a99] max-w-md mx-auto mb-10 leading-relaxed">
                {{ $couple->getSectionContent('gift', 'Doa restu Anda merupakan karunia terindah bagi kami. Namun jika ingin memberikan tanda kasih, dapat melalui pilihan berikut:') }}
            </p>
        </div>

        {{-- Gift Cards List --}}
        <div class="space-y-5">
            @foreach($couple->giftAccounts as $index => $account)
            <div data-aos="fade-up" data-aos-delay="{{ $index * 150 }}"
                 class="p-6 sm:p-7 rounded-[32px] bg-white/85 backdrop-blur-xl border border-pink-100/90 shadow-xl shadow-pink-900/5 text-left relative">
                
                {{-- 1. QRIS CARD --}}
                @if($account->isQris())
                <div class="flex flex-col items-center text-center space-y-3">
                    <span class="inline-block px-4 py-1 rounded-full bg-gradient-to-r from-[#d87a88] to-[#537a99] text-white text-[11px] font-semibold uppercase tracking-wider shadow-2xs">
                        📱 {{ $account->bank_name }}
                    </span>
                    @if($account->account_name)
                    <p class="text-xs text-[#537a99]">
                        a.n. <strong class="text-[#223547] font-semibold">{{ $account->account_name }}</strong>
                    </p>
                    @endif

                    @if($account->qr_code_url)
                    <div class="p-3 bg-white rounded-2xl border border-pink-100 shadow-md inline-block my-2">
                        <img src="{{ $account->qr_code_url }}" alt="QRIS {{ $account->bank_name }}"
                             class="w-48 h-48 sm:w-56 sm:h-56 object-contain rounded-xl">
                    </div>
                    <a href="{{ $account->qr_code_url }}" download="QRIS-{{ Str::slug($account->bank_name) }}" target="_blank"
                       class="px-5 py-2 rounded-xl bg-[#537a99] hover:bg-[#36536b] text-white text-xs font-semibold transition-all transform hover:scale-105 flex items-center justify-center gap-1.5 shadow-md">
                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                        </svg>
                        <span>Unduh / Buka QRIS</span>
                    </a>
                    @endif
                </div>

                {{-- 2. PHYSICAL DELIVERY ADDRESS CARD --}}
                @elseif($account->isAddress())
                <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-4">
                    <div class="space-y-1.5 flex-1">
                        <span class="inline-block px-3.5 py-1 rounded-full bg-[#fdf2f5] text-[#d87a88] text-[11px] font-bold uppercase tracking-wider mb-1">
                            📦 {{ $account->bank_name }}
                        </span>
                        <p class="font-serif font-bold text-base text-[#223547]">
                            Penerima: {{ $account->account_name }}
                        </p>
                        @if($account->phone_number)
                        <p class="text-xs text-[#537a99] font-mono">
                            📞 {{ $account->phone_number }}
                        </p>
                        @endif
                        <p class="text-xs sm:text-sm text-[#455a64] leading-relaxed pt-1.5 border-t border-pink-100">
                            📍 {{ $account->address }}
                        </p>
                    </div>

                    <button type="button"
                            @click="copyToClipboard('{{ addslashes($account->account_name . "\n" . ($account->phone_number ? $account->phone_number . "\n" : '') . $account->address) }}', 'addr-{{ $index }}')"
                            class="px-5 py-2.5 rounded-xl bg-[#537a99] hover:bg-[#36536b] text-white text-xs font-semibold transition-all transform hover:scale-105 flex items-center justify-center gap-1.5 shadow-md cursor-pointer shrink-0 self-start">
                        <template x-if="copiedKey === 'addr-{{ $index }}'">
                            <span class="flex items-center gap-1.5 text-pink-200 font-semibold">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                </svg>
                                Tersalin!
                            </span>
                        </template>
                        <template x-if="copiedKey !== 'addr-{{ $index }}'">
                            <span class="flex items-center gap-1.5">
                                <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 5H6a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2v-1M8 5a2 2 0 002 2h2a2 2 0 002-2M8 5a2 2 0 012-2h2a2 2 0 012 2m0 0h2a2 2 0 012 2v3m2 4H10m0 0l3-3m-3 3l3 3"/>
                                </svg>
                                Salin Alamat
                            </span>
                        </template>
                    </button>
                </div>

                {{-- 3. BANK TRANSFER / E-WALLET CARD --}}
                @else
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div class="flex items-start gap-4">
                        @if($account->qr_code_url)
                        <img src="{{ $account->qr_code_url }}" alt="QR {{ $account->bank_name }}"
                             class="w-14 h-14 object-contain rounded-xl border border-pink-100 p-1 bg-white shrink-0 shadow-2xs">
                        @endif
                        <div>
                            <span class="inline-block px-3.5 py-1 rounded-full bg-[#fdf2f5] text-[#d87a88] text-[11px] font-bold uppercase tracking-wider mb-1">
                                💳 {{ $account->bank_name }}
                            </span>
                            <p class="font-mono font-extrabold text-xl sm:text-2xl text-[#223547] tracking-wider">
                                {{ $account->account_number }}
                            </p>
                            <p class="text-xs text-[#537a99] mt-0.5">
                                a.n. <strong class="text-[#223547] font-semibold">{{ $account->account_name }}</strong>
                            </p>
                        </div>
                    </div>

                    <button type="button"
                            @click="copyToClipboard('{{ $account->account_number }}', 'acc-{{ $index }}')"
                            class="px-5 py-2.5 rounded-xl bg-gradient-to-r from-[#d87a88] to-[#537a99] hover:opacity-95 text-white text-xs font-semibold transition-all transform hover:scale-105 flex items-center justify-center gap-1.5 shadow-md cursor-pointer shrink-0">
                        <template x-if="copiedKey === 'acc-{{ $index }}'">
                            <span class="flex items-center gap-1.5 text-pink-200 font-semibold">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                </svg>
                                Tersalin!
                            </span>
                        </template>
                        <template x-if="copiedKey !== 'acc-{{ $index }}'">
                            <span class="flex items-center gap-1.5">
                                <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 5H6a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2v-1M8 5a2 2 0 002 2h2a2 2 0 002-2M8 5a2 2 0 012-2h2a2 2 0 012 2m0 0h2a2 2 0 012 2v3m2 4H10m0 0l3-3m-3 3l3 3"/>
                                </svg>
                                Salin Rekening
                            </span>
                        </template>
                    </button>
                </div>
                @endif

            </div>
            @endforeach
        </div>

    </div>
</section>
