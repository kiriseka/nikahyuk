{{-- ─── MINANG PADANG GIFT SECTION ────────────────────────── --}}
<section id="gift" class="mp-section" data-aos="fade-up" x-data="{ copiedIndex: null }" data-builder-section="gift" class="@if(!empty($isBuilder) && !$couple->hasSection('gift')) builder-section-hidden @endif">
    <div class="mp-section-header">
        <p class="text-xs uppercase tracking-[0.3em] text-[#d4af37] font-cinzel font-semibold mb-1">Tanda Kasih</p>
        <h2 class="font-minang text-2xl sm:text-3xl text-[#fbf8f2]">
            {{ $couple->getSectionTitle('gift', 'Kado & Angpao Digital') }}
        </h2>
        <div class="w-16 h-0.5 bg-[#d4af37]/50 mx-auto mt-2"></div>
        <p class="text-xs sm:text-sm text-[#e2d1c3] max-w-md mx-auto mt-3 font-sans">
            Doa restu Anda merupakan karunia terindah bagi kami. Namun apabila Anda ingin memberikan tanda kasih secara digital, Anda dapat menggunakan rekening berikut:
        </p>
    </div>

    <div class="space-y-6 max-w-md mx-auto">
        @foreach($couple->giftAccounts as $index => $gift)
        <div class="mp-card rounded-2xl p-5 text-left relative overflow-hidden" data-aos="fade-up" data-aos-delay="{{ $loop->iteration * 100 }}">
            <div class="flex items-center justify-between mb-3">
                <span class="text-xs font-cinzel font-bold text-[#d4af37] uppercase tracking-wider">
                    {{ $gift->bank_name }}
                </span>
                <span class="text-[10px] px-2 py-0.5 rounded bg-[#200408] text-[#e2d1c3] font-cinzel border border-[#d4af37]/30">
                    Digital Transfer
                </span>
            </div>

            <div class="flex items-center justify-between bg-[#200408]/80 p-3 rounded-xl border border-[#d4af37]/20">
                <div>
                    <p class="text-[11px] text-[#e2d1c3] font-cinzel">Nomor Rekening:</p>
                    <p class="font-mono text-base font-bold text-[#fbf8f2] tracking-wider select-all">
                        {{ $gift->account_number }}
                    </p>
                    <p class="text-xs text-[#d4af37] mt-0.5">a.n. {{ $gift->account_name }}</p>
                </div>

                <button type="button"
                        @click="navigator.clipboard.writeText('{{ $gift->account_number }}'); copiedIndex = {{ $index }}; setTimeout(() => copiedIndex = null, 2500)"
                        class="px-3.5 py-2 rounded-lg bg-[#d4af37] hover:bg-[#fef08a] text-[#2d080e] font-cinzel font-bold text-xs transition-colors flex items-center gap-1.5 shadow">
                    <span x-show="copiedIndex !== {{ $index }}">Salin</span>
                    <span x-show="copiedIndex === {{ $index }}" class="text-emerald-950">Tersalin!</span>
                </button>
            </div>
        </div>
        @endforeach
    </div>
</section>
