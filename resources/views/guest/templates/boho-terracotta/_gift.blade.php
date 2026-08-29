{{-- ─── BOHO TERRACOTTA GIFT SECTION ────────────────────────── --}}
<section id="gift" class="relative text-center" data-aos="fade-up" x-data="{ copiedIndex: null }" data-builder-section="gift" class="@if(!empty($isBuilder) && !$couple->hasSection('gift')) builder-section-hidden @endif">
    <div class="mb-8">
        <p class="text-xs uppercase tracking-[0.3em] text-[#c2410c] font-boho font-semibold mb-1">Tanda Kasih</p>
        <h2 class="font-boho text-2xl sm:text-3xl text-[#291a15]">
            {{ $couple->getSectionTitle('gift', 'Hadiah & Angpao Digital') }}
        </h2>
        <div class="w-16 h-0.5 bg-[#c2410c]/40 mx-auto mt-2"></div>
        <p class="text-xs sm:text-sm text-[#785848] max-w-md mx-auto mt-3">
            Doa restu Anda merupakan karunia terindah bagi kami. Namun apabila Anda ingin memberikan tanda kasih secara digital, Anda dapat menggunakan rekening berikut:
        </p>
    </div>

    <div class="space-y-4 max-w-md mx-auto">
        @foreach($couple->giftAccounts as $index => $gift)
        <div class="bt-card rounded-2xl p-5 text-left relative overflow-hidden" data-aos="fade-up" data-aos-delay="{{ $loop->iteration * 100 }}">
            <div class="flex items-center justify-between mb-3">
                <span class="text-xs font-boho font-bold text-[#c2410c] uppercase tracking-wider">
                    {{ $gift->bank_name }}
                </span>
                <span class="text-[10px] px-2 py-0.5 rounded bg-[#fdf0e6] text-[#c2410c] font-sans border border-[#c2410c]/20">
                    Digital Transfer
                </span>
            </div>

            <div class="flex items-center justify-between bg-white p-3 rounded-xl border border-[#c2410c]/20 shadow-sm">
                <div>
                    <p class="text-[11px] text-[#785848]">Nomor Rekening:</p>
                    <p class="font-mono text-base font-bold text-[#291a15] tracking-wider select-all">
                        {{ $gift->account_number }}
                    </p>
                    <p class="text-xs text-[#c2410c] mt-0.5 font-medium">a.n. {{ $gift->account_name }}</p>
                </div>

                <button type="button"
                        @click="navigator.clipboard.writeText('{{ $gift->account_number }}'); copiedIndex = {{ $index }}; setTimeout(() => copiedIndex = null, 2500)"
                        class="px-3.5 py-2 rounded-lg bg-[#c2410c] hover:bg-[#9a3412] text-white font-sans font-bold text-xs transition-colors flex items-center gap-1.5 shadow">
                    <span x-show="copiedIndex !== {{ $index }}">Salin</span>
                    <span x-show="copiedIndex === {{ $index }}" class="text-white font-bold">Tersalin!</span>
                </button>
            </div>
        </div>
        @endforeach
    </div>
</section>
