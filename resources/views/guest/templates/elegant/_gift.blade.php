{{-- ─── ELEGANT GIFT SECTION ───────────────────────────────────── --}}
<section id="gift" data-builder-section="gift" class="relative py-20 px-6 text-center @if(!empty($isBuilder) && !$couple->hasSection('gift')) builder-section-hidden @endif" data-aos="fade-up" x-data="{ copiedIndex: null }">
    <div class="max-w-xl mx-auto">
        <p data-builder-section="gift" data-builder-part="subtitle" class="text-xs uppercase tracking-[0.3em] text-[#8b6f47] font-semibold mb-2">
            {{ $couple->getSectionSubtitle('gift', 'Tanda Kasih') }}
        </p>
        <h2 data-builder-section="gift" data-builder-part="title" class="font-serif text-3xl sm:text-4xl text-[#2d2d2d] mb-3">
            {{ $couple->getSectionTitle('gift', 'Hadiah & Angpao Digital') }}
        </h2>
        <div class="w-16 h-0.5 bg-[#c9a87c] mx-auto mb-4"></div>
        <p data-builder-section="gift" data-builder-part="content" data-multiline="true" class="text-xs sm:text-sm text-[#8b6f47] max-w-md mx-auto mb-10 leading-relaxed">
            {{ $couple->getSectionContent('gift', 'Doa restu Anda merupakan karunia terindah bagi kami. Namun apabila Anda ingin memberikan tanda kasih secara digital, Anda dapat menggunakan rekening berikut:') }}
        </p>

        <div class="space-y-4">
            @foreach($couple->giftAccounts as $index => $gift)
            <div class="bg-white/90 backdrop-blur-md rounded-2xl p-5 border border-[#c9a87c]/30 shadow-md text-left relative overflow-hidden" data-aos="fade-up" data-aos-delay="{{ $loop->iteration * 100 }}">
                <div class="flex items-center justify-between mb-3">
                    <span class="text-xs font-serif font-bold text-[#c9a87c] uppercase tracking-wider">
                        {{ $gift->bank_name }}
                    </span>
                    <span class="text-[10px] px-2 py-0.5 rounded-full bg-[#fdfbf7] text-[#8b6f47] border border-[#c9a87c]/30">
                        Digital Transfer
                    </span>
                </div>

                <div class="flex items-center justify-between bg-[#fdfbf7] p-3.5 rounded-xl border border-[#c9a87c]/20">
                    <div>
                        <p class="text-[11px] text-[#8b6f47]">Nomor Rekening:</p>
                        <p class="font-mono text-base font-bold text-[#2d2d2d] tracking-wider select-all">
                            {{ $gift->account_number }}
                        </p>
                        <p class="text-xs text-[#c9a87c] mt-0.5 font-medium">a.n. {{ $gift->account_name }}</p>
                    </div>

                    <button type="button"
                            @click="navigator.clipboard.writeText('{{ $gift->account_number }}'); copiedIndex = {{ $index }}; setTimeout(() => copiedIndex = null, 2500)"
                            class="px-4 py-2 rounded-xl bg-[#c9a87c] hover:bg-[#8b6f47] text-white font-semibold text-xs transition-colors flex items-center gap-1.5 shadow-xs">
                        <span x-show="copiedIndex !== {{ $index }}">Salin</span>
                        <span x-show="copiedIndex === {{ $index }}" class="text-white font-bold">Tersalin!</span>
                    </button>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
