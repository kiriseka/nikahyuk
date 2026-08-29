{{-- ─── EDITORIAL VOGUE GIFT SECTION ────────────────────────── --}}
<section id="gift" class="relative text-center" data-aos="fade-up" x-data="{ copiedIndex: null }" data-builder-section="gift" class="@if(!empty($isBuilder) && !$couple->hasSection('gift')) builder-section-hidden @endif">
    <div class="mb-8">
        <p class="text-xs uppercase tracking-[0.35em] text-[#e2d9cc] font-cinzel font-semibold mb-1">Gifts &amp; Registry</p>
        <h2 class="font-editorial text-3xl sm:text-4xl text-[#f4f4f5] tracking-wide">
            {{ $couple->getSectionTitle('gift', 'Digital Wedding Registry') }}
        </h2>
        <div class="w-16 h-px bg-[#e2d9cc]/40 mx-auto mt-2"></div>
        <p class="text-xs sm:text-sm text-[#a1a1aa] max-w-md mx-auto mt-3 font-sans">
            Your presence and warm prayers are the greatest gift. If you wish to honor us with a digital gesture, you may use the following accounts:
        </p>
    </div>

    <div class="space-y-4 max-w-md mx-auto">
        @foreach($couple->giftAccounts as $index => $gift)
        <div class="ev-card p-5 text-left relative overflow-hidden" data-aos="fade-up" data-aos-delay="{{ $loop->iteration * 100 }}">
            <div class="flex items-center justify-between mb-3">
                <span class="text-xs font-cinzel font-bold text-[#e2d9cc] uppercase tracking-[0.25em]">
                    {{ $gift->bank_name }}
                </span>
                <span class="text-[9px] px-2 py-0.5 border border-[#e2d9cc]/30 bg-[#0a0a0a] text-[#a1a1aa] font-cinzel tracking-widest uppercase">
                    Direct Transfer
                </span>
            </div>

            <div class="flex items-center justify-between bg-[#0a0a0a] p-3 border border-[#e2d9cc]/20">
                <div>
                    <p class="text-[10px] text-[#a1a1aa] font-cinzel uppercase tracking-wider">Account Number:</p>
                    <p class="font-mono text-base font-bold text-[#f4f4f5] tracking-wider select-all">
                        {{ $gift->account_number }}
                    </p>
                    <p class="text-xs text-[#e2d9cc] mt-0.5 font-cinzel tracking-wider">a.n. {{ $gift->account_name }}</p>
                </div>

                <button type="button"
                        @click="navigator.clipboard.writeText('{{ $gift->account_number }}'); copiedIndex = {{ $index }}; setTimeout(() => copiedIndex = null, 2500)"
                        class="px-4 py-2 bg-[#e2d9cc] hover:bg-white text-black font-cinzel font-bold text-xs transition-colors flex items-center gap-1.5 shadow">
                    <span x-show="copiedIndex !== {{ $index }}">COPY</span>
                    <span x-show="copiedIndex === {{ $index }}" class="text-black font-bold">COPIED!</span>
                </button>
            </div>
        </div>
        @endforeach
    </div>
</section>
