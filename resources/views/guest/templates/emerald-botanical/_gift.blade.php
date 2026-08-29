{{-- ─── EMERALD BOTANICAL GIFT SECTION ────────────────────────── --}}
<section id="gift" class="relative text-center" data-aos="fade-up" x-data="{ copiedIndex: null }" data-builder-section="gift" class="@if(!empty($isBuilder) && !$couple->hasSection('gift')) builder-section-hidden @endif">
    <div class="mb-8">
        <p class="text-xs uppercase tracking-[0.3em] text-[#d4af37] font-serif font-semibold mb-1">Tanda Kasih</p>
        <h2 class="font-serif text-2xl sm:text-3xl text-[#f8fafc]">
            {{ $couple->getSectionTitle('gift', 'Hadiah & Angpao Digital') }}
        </h2>
        <div class="w-16 h-0.5 bg-[#d4af37]/50 mx-auto mt-2"></div>
        <p class="text-xs sm:text-sm text-[#cbd5e1] max-w-md mx-auto mt-3">
            Doa restu Anda merupakan karunia terindah bagi kami. Namun apabila Anda ingin memberikan tanda kasih secara digital, Anda dapat menggunakan rekening berikut:
        </p>
    </div>

    <div class="space-y-4 max-w-md mx-auto">
        @foreach($couple->giftAccounts as $index => $gift)
        <div class="eb-card rounded-2xl p-5 text-left relative overflow-hidden" data-aos="fade-up" data-aos-delay="{{ $loop->iteration * 100 }}">
            <div class="flex items-center justify-between mb-3">
                <span class="text-xs font-serif font-bold text-[#d4af37] uppercase tracking-wider">
                    {{ $gift->bank_name }}
                </span>
                <span class="text-[10px] px-2 py-0.5 rounded bg-[#011a14] text-[#cbd5e1] font-serif border border-[#d4af37]/30">
                    Digital Transfer
                </span>
            </div>

            <div class="flex items-center justify-between bg-[#011a14]/80 p-3 rounded-xl border border-[#d4af37]/20">
                <div>
                    <p class="text-[11px] text-[#cbd5e1] font-serif">Nomor Rekening:</p>
                    <p class="font-mono text-base font-bold text-[#f8fafc] tracking-wider select-all">
                        {{ $gift->account_number }}
                    </p>
                    <p class="text-xs text-[#d4af37] mt-0.5">a.n. {{ $gift->account_name }}</p>
                </div>

                <button type="button"
                        @click="navigator.clipboard.writeText('{{ $gift->account_number }}'); copiedIndex = {{ $index }}; setTimeout(() => copiedIndex = null, 2500)"
                        class="px-3.5 py-2 rounded-lg bg-[#d4af37] hover:bg-[#fef08a] text-[#022c22] font-serif font-bold text-xs transition-colors flex items-center gap-1.5 shadow">
                    <span x-show="copiedIndex !== {{ $index }}">Salin</span>
                    <span x-show="copiedIndex === {{ $index }}" class="text-emerald-950">Tersalin!</span>
                </button>
            </div>
        </div>
        @endforeach
    </div>
</section>
