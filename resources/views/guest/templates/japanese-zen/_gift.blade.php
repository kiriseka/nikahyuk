{{-- ─── JAPANESE ZEN GIFT SECTION ────────────────────────── --}}
<section id="gift" class="relative text-center" data-aos="fade-up" x-data="{ copiedIndex: null }" data-builder-section="gift" class="@if(!empty($isBuilder) && !$couple->hasSection('gift')) builder-section-hidden @endif">
    <div class="mb-8">
        <p class="text-xs uppercase tracking-[0.3em] text-[#db7093] font-zen font-semibold mb-1">Tanda Kasih</p>
        <h2 class="font-zen text-2xl sm:text-3xl text-[#1e293b]">
            {{ $couple->getSectionTitle('gift', 'Hadiah & Angpao Digital') }}
        </h2>
        <div class="w-16 h-0.5 bg-[#db7093]/40 mx-auto mt-2"></div>
        <p class="text-xs sm:text-sm text-[#64748b] max-w-md mx-auto mt-3">
            Doa restu Anda merupakan karunia terindah bagi kami. Namun apabila Anda ingin memberikan tanda kasih secara digital, Anda dapat menggunakan rekening berikut:
        </p>
    </div>

    <div class="space-y-4 max-w-md mx-auto">
        @foreach($couple->giftAccounts as $index => $gift)
        <div class="jz-card rounded-2xl p-5 text-left relative overflow-hidden" data-aos="fade-up" data-aos-delay="{{ $loop->iteration * 100 }}">
            <div class="flex items-center justify-between mb-3">
                <span class="text-xs font-zen font-bold text-[#db7093] uppercase tracking-wider">
                    {{ $gift->bank_name }}
                </span>
                <span class="text-[10px] px-2 py-0.5 rounded bg-[#fdf2f4] text-[#db7093] font-sans border border-[#db7093]/20">
                    Digital Transfer
                </span>
            </div>

            <div class="flex items-center justify-between bg-white p-3 rounded-xl border border-[#db7093]/20 shadow-sm">
                <div>
                    <p class="text-[11px] text-[#64748b]">Nomor Rekening:</p>
                    <p class="font-mono text-base font-bold text-[#1e293b] tracking-wider select-all">
                        {{ $gift->account_number }}
                    </p>
                    <p class="text-xs text-[#db7093] mt-0.5 font-medium">a.n. {{ $gift->account_name }}</p>
                </div>

                <button type="button"
                        @click="navigator.clipboard.writeText('{{ $gift->account_number }}'); copiedIndex = {{ $index }}; setTimeout(() => copiedIndex = null, 2500)"
                        class="px-3.5 py-2 rounded-lg bg-[#db7093] hover:bg-[#c95d80] text-white font-sans font-bold text-xs transition-colors flex items-center gap-1.5 shadow">
                    <span x-show="copiedIndex !== {{ $index }}">Salin</span>
                    <span x-show="copiedIndex === {{ $index }}" class="text-white font-bold">Tersalin!</span>
                </button>
            </div>
        </div>
        @endforeach
    </div>
</section>
