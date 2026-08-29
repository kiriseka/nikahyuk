{{-- ─── RUSTIC GIFT SECTION ────────────────────────────────────── --}}
<section id="gift" data-builder-section="gift" class="relative py-20 px-6 text-center @if(!empty($isBuilder) && !$couple->hasSection('gift')) builder-section-hidden @endif" data-aos="fade-up" x-data="{ copiedIndex: null }">
    <div class="max-w-xl mx-auto">
        <p data-builder-section="gift" data-builder-part="subtitle" class="text-xs uppercase tracking-[0.3em] text-[#7c6043] font-semibold mb-2">
            {{ $couple->getSectionSubtitle('gift', 'Tanda Kasih') }}
        </p>
        <h2 data-builder-section="gift" data-builder-part="title" class="font-serif text-3xl sm:text-4xl text-[#5c4a35] italic mb-3">
            {{ $couple->getSectionTitle('gift', 'Hadiah & Angpao Digital') }}
        </h2>
        <div class="w-16 h-0.5 bg-[#7c6043]/50 mx-auto mb-4"></div>
        <p data-builder-section="gift" data-builder-part="content" data-multiline="true" class="text-xs sm:text-sm text-[#5c4a35] opacity-80 max-w-md mx-auto mb-10 leading-relaxed">
            {{ $couple->getSectionContent('gift', 'Doa restu Anda merupakan karunia terindah bagi kami. Namun apabila Anda ingin memberikan tanda kasih secara digital, Anda dapat menggunakan rekening berikut:') }}
        </p>

        <div class="space-y-4">
            @foreach($couple->giftAccounts as $index => $gift)
            <div class="bg-[#fdfbf7] rounded-2xl p-5 border-2 border-dashed border-[#7c6043]/30 shadow-md text-left relative overflow-hidden" data-aos="fade-up" data-aos-delay="{{ $loop->iteration * 100 }}">
                <div class="flex items-center justify-between mb-3">
                    <span class="text-xs font-serif font-bold text-[#7c6043] uppercase tracking-wider">
                        {{ $gift->bank_name }}
                    </span>
                    <span class="text-[10px] px-2 py-0.5 rounded-full bg-[#f0e9dc] text-[#5c4a35] border border-[#7c6043]/30">
                        Digital Transfer
                    </span>
                </div>

                <div class="flex items-center justify-between bg-[#f0e9dc] p-3.5 rounded-xl border border-[#7c6043]/20">
                    <div>
                        <p class="text-[11px] text-[#5c4a35]">Nomor Rekening:</p>
                        <p class="font-mono text-base font-bold text-[#7c6043] tracking-wider select-all">
                            {{ $gift->account_number }}
                        </p>
                        <p class="text-xs text-[#5c4a35] mt-0.5 font-medium">a.n. {{ $gift->account_name }}</p>
                    </div>

                    <button type="button"
                            @click="navigator.clipboard.writeText('{{ $gift->account_number }}'); copiedIndex = {{ $index }}; setTimeout(() => copiedIndex = null, 2500)"
                            class="px-4 py-2 rounded-xl bg-[#7c6043] hover:bg-[#5c4a35] text-white font-semibold text-xs transition-colors flex items-center gap-1.5 shadow-xs">
                        <span x-show="copiedIndex !== {{ $index }}">Salin</span>
                        <span x-show="copiedIndex === {{ $index }}" class="text-white font-bold">Tersalin!</span>
                    </button>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
