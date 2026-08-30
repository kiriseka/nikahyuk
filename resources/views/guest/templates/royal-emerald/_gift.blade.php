{{-- ─── ROYAL EMERALD WEDDING GIFT / DIGITAL ENVELOPE SECTION ────────────────────────── --}}
<section id="gift" data-builder-section="gift" class="re-manga-page w-full py-8 sm:py-12 flex flex-col justify-center items-center @if(!empty($isBuilder) && !$couple->hasSection('gift')) builder-section-hidden @endif">

    <div class="w-full max-w-md mx-auto space-y-6">

        {{-- Section Header --}}
        <div class="text-center">
            <h2 class="font-garamond text-2xl sm:text-4xl text-[#f9f6f0] font-normal"
                data-builder-section="gift" data-builder-part="title">
                {{ $couple->getSectionTitle('gift', 'Tanda Kasih') }}
            </h2>
            <p class="text-xs uppercase tracking-[0.25em] text-[#d4af37] font-garamond mt-1"
               data-builder-section="gift" data-builder-part="subtitle">
                {{ $couple->getSectionSubtitle('gift', 'Wedding Gift') }}
            </p>
            <div class="flex items-center justify-center gap-2 mt-2">
                <span class="h-px w-8 bg-[#d4af37]/60"></span>
                <span class="text-[#d4af37] text-xs">✦</span>
                <span class="h-px w-8 bg-[#d4af37]/60"></span>
            </div>
            <p class="text-xs text-[#8fa39e] font-garamond mt-3 max-w-xs mx-auto leading-relaxed"
               data-builder-section="gift" data-builder-part="content" data-multiline="true">
                {{ $couple->getSectionContent('gift', 'Doa restu Anda merupakan karunia terindah bagi kami. Namun jika Anda bermaksud memberi tanda kasih, dapat melalui:') }}
            </p>
        </div>

        {{-- Bank Accounts List --}}
        <div class="space-y-4">
            @if($couple->giftAccounts && $couple->giftAccounts->isNotEmpty())
                @foreach($couple->giftAccounts as $gift)
                <div class="re-card rounded-[2.5rem] p-6 text-center relative overflow-hidden">
                    
                    {{-- Bank / QRIS Badge --}}
                    <div class="inline-flex items-center gap-2 px-4 py-1 rounded-full border border-[#d4af37]/40 bg-[#021511]/80 text-xs font-garamond font-bold text-[#d4af37] mb-3">
                        <span>{{ strtoupper($gift->bank_name) }}</span>
                    </div>

                    {{-- Account Number --}}
                    <div class="my-2">
                        <p class="font-garamond text-2xl sm:text-3xl text-[#fef08a] tracking-wider select-all font-bold">
                            {{ $gift->account_number }}
                        </p>
                        <p class="text-xs sm:text-sm text-[#8fa39e] font-garamond mt-1">
                            a.n. <span class="text-[#f9f6f0] font-semibold">{{ $gift->account_name ?? $gift->account_holder }}</span>
                        </p>
                    </div>

                    {{-- QRIS Image if available --}}
                    @if($gift->qris_image_path)
                    <div class="my-4 flex justify-center">
                        <div class="p-2 rounded-2xl bg-white shadow-lg cursor-pointer max-w-[160px]"
                             @click="openLightbox('{{ Storage::url($gift->qris_image_path) }}')">
                            <img src="{{ Storage::url($gift->qris_image_path) }}" alt="QRIS {{ $gift->bank_name }}" class="w-full h-auto rounded-xl">
                            <p class="text-[10px] text-gray-700 font-sans mt-1">Klik untuk memperbesar</p>
                        </div>
                    </div>
                    @endif

                    {{-- Copy Button --}}
                    <div class="mt-4">
                        <button type="button"
                                @click="copyToClipboard('{{ $gift->account_number }}', 'gift-{{ $gift->id }}')"
                                class="inline-flex items-center gap-2 px-5 py-2 rounded-full border border-[#d4af37]/50 bg-[#021511]/90 text-xs text-[#d4af37] hover:bg-[#d4af37] hover:text-[#021511] font-garamond font-semibold shadow-md transition-all cursor-pointer">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                            <span x-text="copiedAccount === 'gift-{{ $gift->id }}' ? '✓ Tersalin' : 'Salin Nomor Rekening'"></span>
                        </button>
                    </div>

                </div>
                @endforeach
            @else
                <div class="re-card rounded-[2.5rem] p-8 text-center bg-[#021511]/60">
                    <span class="text-3xl block mb-2">🎁</span>
                    <p class="text-xs text-[#8fa39e] font-garamond">Nomor rekening atau QRIS tanda kasih akan tampil di sini.</p>
                </div>
            @endif
        </div>

    </div>

</section>
