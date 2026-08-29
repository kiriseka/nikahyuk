{{-- ─── TANDA KASIH / DIGITAL GIFTS ────────────────────────── --}}
<section id="pay" class="relative py-20 px-6 overflow-hidden bg-gradient-to-b from-[#526f84] via-[#466377] to-[#526f84] text-white"
         x-data="{
             copiedKey: null,
             copyToClipboard(text, key) {
                 navigator.clipboard.writeText(text).then(() = data-builder-section="gift" class="@if(!empty($isBuilder) && !$couple->hasSection('gift')) builder-section-hidden @endif"> {
                     this.copiedKey = key;
                     setTimeout(() => { this.copiedKey = null; }, 2500);
                 });
             }
         }">

    {{-- Background Megamendung Clouds for 3D Depth --}}
    <div class="absolute top-8 -left-10 w-44 sm:w-56 pointer-events-none z-0 opacity-75 animation-megamendung-left">
        <img src="{{ asset('assets/templates/sunda-blue/megamendung_cloud.png') }}" 
             alt="Megamendung" 
             class="w-full filter drop-shadow-lg">
    </div>
    <div class="absolute top-12 -right-10 w-44 sm:w-56 pointer-events-none z-0 opacity-75 animation-megamendung-right">
        <img src="{{ asset('assets/templates/sunda-blue/megamendung_cloud.png') }}" 
             alt="Megamendung" 
             class="w-full filter drop-shadow-lg">
    </div>

    <div class="relative z-10 max-w-xl mx-auto text-center">
        
        {{-- Section Subtitle & Title --}}
        <p class="text-xs uppercase tracking-[0.3em] text-[#f5e6a3] font-serif-royal font-semibold mb-2"
           data-aos="fade-up">
            Tanda Kasih
        </p>
        <h2 class="font-title text-4xl sm:text-5xl text-[#fbf7f4] mb-4 drop-shadow-md"
           data-aos="fade-up" data-aos-delay="100">
            {{ $couple->getSectionTitle('gift', 'Hadiah & Tanda Kasih') }}
        </h2>
        <p class="font-content text-xs sm:text-sm text-white/90 max-w-md mx-auto mb-10 leading-relaxed"
           data-aos="fade-up" data-aos-delay="150">
            Doa restu Anda merupakan karunia yang sangat berarti bagi kami. Namun jika ingin memberikan tanda kasih, dapat melalui pilihan berikut:
        </p>

        {{-- Gift Cards Wrapper with 3D Overlapping Layers --}}
        <div class="relative">
            {{-- Floral Stem Behind Left --}}
            <img src="{{ asset('assets/templates/sunda-blue/flower_pink_stem.png') }}" 
                 alt="Flower Stem" 
                 class="absolute -top-16 -left-6 sm:-left-10 w-20 sm:w-28 pointer-events-none z-0 opacity-90 animation-stem-sway-left filter drop-shadow-md">
            
            {{-- Floral Stem Behind Right --}}
            <img src="{{ asset('assets/templates/sunda-blue/flower_pink_stem.png') }}" 
                 alt="Flower Stem" 
                 class="absolute -top-16 -right-6 sm:-right-10 w-20 sm:w-28 pointer-events-none z-0 opacity-90 animation-stem-sway-right filter drop-shadow-md">

            {{-- Gift Cards List with 3D Scroll Parallax & AOS --}}
            <div class="space-y-5 relative z-10">
                @foreach($couple->giftAccounts as $index => $account)
                <div data-parallax-3d="card"
                     data-tilt-3d
                     data-aos="fade-up"
                     data-aos-delay="{{ 200 + ($index * 100) }}"
                     class="parallax-3d-card p-6 sm:p-7 rounded-[28px] bg-[#fbf7f4] text-[#37474f] shadow-2xl border-2 border-[#d4af37]/40 relative text-left group hover:shadow-[0_20px_45px_rgba(34,50,61,0.45)] transition-all">
                
                {{-- 1. QRIS CARD --}}
                @if($account->isQris())
                <div class="flex flex-col items-center text-center space-y-3">
                    <span class="inline-block px-4 py-1 rounded-full bg-gradient-to-r from-[#354a59] to-[#22323d] text-[#f5e6a3] font-serif-royal font-bold text-xs uppercase tracking-wider shadow-sm border border-[#d4af37]/30">
                        📱 {{ $account->bank_name }}
                    </span>
                    @if($account->account_name)
                    <p class="font-content text-xs text-[#526f84]">
                        a.n. <strong class="text-[#22323d] font-semibold">{{ $account->account_name }}</strong>
                    </p>
                    @endif

                    @if($account->qr_code_url)
                    <div class="p-3 bg-white rounded-2xl border-2 border-[#d4af37]/40 shadow-md inline-block my-2 transition-transform duration-500 group-hover:scale-105">
                        <img src="{{ $account->qr_code_url }}" alt="QRIS {{ $account->bank_name }}"
                             class="w-48 h-48 sm:w-56 sm:h-56 object-contain rounded-xl">
                    </div>
                    <a href="{{ $account->qr_code_url }}" download="QRIS-{{ Str::slug($account->bank_name) }}" target="_blank"
                       class="px-5 py-2 rounded-xl bg-[#354a59] hover:bg-[#22323d] text-[#f5e6a3] text-xs font-content font-bold transition-all transform hover:scale-105 flex items-center justify-center gap-1.5 shadow-md border border-[#d4af37]/30">
                        <svg class="w-4 h-4 text-[#f5e6a3]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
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
                        <span class="inline-block px-3.5 py-1 rounded-full bg-gradient-to-r from-[#354a59] to-[#22323d] text-[#f5e6a3] font-serif-royal font-bold text-[11px] uppercase tracking-wider mb-1 shadow-sm border border-[#d4af37]/30">
                            📦 {{ $account->bank_name }}
                        </span>
                        <p class="font-content font-bold text-base text-[#22323d]">
                            Penerima: {{ $account->account_name }}
                        </p>
                        @if($account->phone_number)
                        <p class="font-content text-xs text-[#526f84] font-mono">
                            📞 {{ $account->phone_number }}
                        </p>
                        @endif
                        <p class="font-content text-xs sm:text-sm text-[#37474f] leading-relaxed pt-1.5 border-t border-[#d4af37]/20">
                            📍 {{ $account->address }}
                        </p>
                    </div>

                    <button type="button"
                            @click="copyToClipboard('{{ addslashes($account->account_name . "\n" . ($account->phone_number ? $account->phone_number . "\n" : '') . $account->address) }}', 'addr-{{ $index }}')"
                            class="px-5 py-2.5 rounded-xl bg-[#354a59] hover:bg-[#22323d] text-[#f5e6a3] text-xs font-content font-bold transition-all transform hover:scale-105 flex items-center justify-center gap-1.5 shadow-md cursor-pointer shrink-0 border border-[#d4af37]/30 self-start">
                        <template x-if="copiedKey === 'addr-{{ $index }}'">
                            <span class="flex items-center gap-1.5 text-emerald-300 font-semibold">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                </svg>
                                Tersalin!
                            </span>
                        </template>
                        <template x-if="copiedKey !== 'addr-{{ $index }}'">
                            <span class="flex items-center gap-1.5">
                                <svg class="w-4 h-4 text-[#f5e6a3]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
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
                             class="w-14 h-14 object-contain rounded-xl border border-[#d4af37]/40 p-1 bg-white shrink-0 shadow-xs">
                        @endif
                        <div>
                            <span class="inline-block px-3.5 py-1 rounded-full bg-gradient-to-r from-[#354a59] to-[#22323d] text-[#f5e6a3] font-serif-royal font-bold text-[11px] uppercase tracking-wider mb-1 shadow-sm border border-[#d4af37]/30">
                                💳 {{ $account->bank_name }}
                            </span>
                            <p class="font-content font-extrabold text-xl sm:text-2xl text-[#22323d] font-mono tracking-wider">
                                {{ $account->account_number }}
                            </p>
                            <p class="font-content text-xs text-[#526f84] mt-0.5">
                                a.n. <strong class="text-[#22323d] font-semibold">{{ $account->account_name }}</strong>
                            </p>
                        </div>
                    </div>

                    <button type="button"
                            @click="copyToClipboard('{{ $account->account_number }}', 'acc-{{ $index }}')"
                            class="px-5 py-2.5 rounded-xl bg-[#354a59] hover:bg-[#22323d] text-[#f5e6a3] text-xs font-content font-bold transition-all transform hover:scale-105 flex items-center justify-center gap-1.5 shadow-md cursor-pointer shrink-0 border border-[#d4af37]/30">
                        <template x-if="copiedKey === 'acc-{{ $index }}'">
                            <span class="flex items-center gap-1.5 text-emerald-300 font-semibold">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                </svg>
                                Tersalin!
                            </span>
                        </template>
                        <template x-if="copiedKey !== 'acc-{{ $index }}'">
                            <span class="flex items-center gap-1.5">
                                <svg class="w-4 h-4 text-[#f5e6a3]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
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

        {{-- 3D Foreground Overlapping Botanical Bushes at Bottom Corners --}}
        <img src="{{ asset('assets/templates/sunda-blue/bush_white_rose.png') }}" 
             alt="Botanical Bush" 
             class="absolute -bottom-8 -left-6 sm:-left-10 w-32 sm:w-44 pointer-events-none z-20 opacity-95 animation-flora-sway-left filter drop-shadow-2xl">
        <img src="{{ asset('assets/templates/sunda-blue/bush_white_rose.png') }}" 
             alt="Botanical Bush" 
             class="absolute -bottom-8 -right-6 sm:-right-10 w-32 sm:w-44 pointer-events-none z-20 opacity-95 animation-flora-sway-right filter drop-shadow-2xl">
    </div>
</div>
</section>
