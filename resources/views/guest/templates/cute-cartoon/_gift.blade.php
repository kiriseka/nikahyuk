{{-- ─── CUTE CARTOON GIFT SECTION ────────────────────────── --}}
<section id="gift" class="relative text-center" data-aos="fade-up" x-data="{ copiedIndex: null }" data-builder-section="gift" class="@if(!empty($isBuilder) && !$couple->hasSection('gift')) builder-section-hidden @endif">
    <div class="mb-8">
        <p class="text-xs uppercase tracking-wider text-[#f472b6] font-fredoka font-bold mb-1">Tanda Kasih</p>
        <h2 class="font-pacifico text-2xl sm:text-3xl text-[#1e293b]">
            {{ $couple->getSectionTitle('gift', 'Kado & Angpao Online') }}
        </h2>
        <div class="w-16 h-1 bg-[#f472b6]/40 rounded-full mx-auto mt-2"></div>
        <p class="text-xs sm:text-sm text-[#64748b] max-w-md mx-auto mt-3 font-fredoka">
            Doa restu dari teman-teman dan keluarga adalah hadiah terindah. Tapi kalau mau kirim kado digital, bisa melalui rekening di bawah ini ya:
        </p>
    </div>

    <div class="space-y-4 max-w-md mx-auto">
        @foreach($couple->giftAccounts as $index => $gift)
        <div class="cc-card p-5 text-left relative overflow-hidden" data-aos="fade-up" data-aos-delay="{{ $loop->iteration * 100 }}">
            <div class="flex items-center justify-between mb-3">
                <span class="text-xs font-fredoka font-bold text-[#f472b6] uppercase tracking-wider">
                    💳 {{ $gift->bank_name }}
                </span>
                <span class="text-[10px] px-2 py-0.5 rounded-full bg-[#fdf2f8] text-[#f472b6] font-fredoka font-semibold border border-[#f472b6]/30">
                    Online Transfer
                </span>
            </div>

            <div class="flex items-center justify-between bg-[#fdf4ff] p-3 rounded-2xl border border-[#f472b6]/20">
                <div>
                    <p class="text-[11px] text-[#64748b] font-fredoka">Nomor Rekening:</p>
                    <p class="font-mono text-base font-bold text-[#1e293b] tracking-wider select-all">
                        {{ $gift->account_number }}
                    </p>
                    <p class="text-xs text-[#f472b6] mt-0.5 font-fredoka font-medium">a.n. {{ $gift->account_name }}</p>
                </div>

                <button type="button"
                        @click="navigator.clipboard.writeText('{{ $gift->account_number }}'); copiedIndex = {{ $index }}; setTimeout(() => copiedIndex = null, 2500)"
                        class="px-3.5 py-2 rounded-xl bg-[#f472b6] hover:bg-[#ec4899] text-white font-fredoka font-bold text-xs transition-colors flex items-center gap-1.5 shadow">
                    <span x-show="copiedIndex !== {{ $index }}">Salin Rek</span>
                    <span x-show="copiedIndex === {{ $index }}" class="text-white font-bold">Tersalin! ✨</span>
                </button>
            </div>
        </div>
        @endforeach
    </div>
</section>
