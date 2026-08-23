{{-- ─── TANDA KASIH / DIGITAL GIFTS ────────────────────────── --}}
<section id="pay" class="relative py-20 px-6 overflow-hidden bg-[#637f94] text-white"
         x-data="{
             copiedKey: null,
             copyToClipboard(text, key) {
                 navigator.clipboard.writeText(text).then(() => {
                     this.copiedKey = key;
                     setTimeout(() => { this.copiedKey = null; }, 2500);
                 });
             }
         }">

    <div class="relative z-10 max-w-xl mx-auto text-center">
        <p class="text-xs uppercase tracking-[0.25em] text-[#f2e8e8]/80 font-medium font-content mb-2">
            Tanda Kasih
        </p>
        <h2 class="font-title text-4xl sm:text-5xl text-[#f2e8e8] mb-4 drop-shadow-md">
            {{ $couple->getSectionTitle('gift', 'Hadiah Digital') }}
        </h2>
        <p class="font-content text-xs sm:text-sm text-[#f2e8e8]/90 max-w-md mx-auto mb-10 leading-relaxed">
            Doa restu Anda merupakan karunia yang sangat berarti bagi kami. Namun jika ingin memberikan tanda kasih, dapat melalui rekening berikut:
        </p>

        {{-- Bank Account Cards --}}
        <div class="space-y-4">
            @foreach($couple->giftAccounts as $index => $account)
            <div class="p-6 rounded-3xl bg-[#f2e8e8] text-[#414e53] shadow-2xl border-2 border-[#414e53]/20 relative text-left flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <span class="inline-block px-3 py-0.5 rounded-full bg-[#637f94] text-white font-content font-bold text-[11px] uppercase tracking-wider mb-2">
                        {{ $account->bank_name }}
                    </span>
                    <p class="font-content font-bold text-xl sm:text-2xl text-[#414e53] font-mono tracking-wider">
                        {{ $account->account_number }}
                    </p>
                    <p class="font-content text-xs text-[#45535e] mt-0.5">
                        a.n. <strong class="text-[#414e53]">{{ $account->account_name }}</strong>
                    </p>
                </div>

                <button type="button"
                        @click="copyToClipboard('{{ $account->account_number }}', 'acc-{{ $index }}')"
                        class="px-5 py-2.5 rounded-xl bg-[#414e53] hover:bg-[#2d3748] text-white text-xs font-content font-semibold transition-all flex items-center justify-center gap-1.5 shadow-md cursor-pointer shrink-0">
                    <template x-if="copiedKey === 'acc-{{ $index }}'">
                        <span class="flex items-center gap-1 text-emerald-300">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                            Tersalin!
                        </span>
                    </template>
                    <template x-if="copiedKey !== 'acc-{{ $index }}'">
                        <span class="flex items-center gap-1">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 5H6a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2v-1M8 5a2 2 0 002 2h2a2 2 0 002-2M8 5a2 2 0 012-2h2a2 2 0 012 2m0 0h2a2 2 0 012 2v3m2 4H10m0 0l3-3m-3 3l3 3"/>
                            </svg>
                            Salin Rekening
                        </span>
                    </template>
                </button>
            </div>
            @endforeach
        </div>
    </div>
</section>
