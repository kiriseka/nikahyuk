<section class="py-20 px-6">
    <div class="max-w-lg mx-auto text-center">
        <p class="font-sans text-xs tracking-[0.3em] uppercase mb-4 opacity-60" style="color: var(--c-accent);">{{ $couple->getSectionTitle('gift', 'Hadiah / Angpao') }}</p>
        <div class="h-px w-12 mx-auto mb-4" style="background-color: var(--c-primary);"></div>
        <p class="font-invitation text-base italic mb-10 opacity-70" style="color: var(--c-accent);">
            Doa restu Anda adalah hadiah terbaik. Jika ingin memberikan tanda kasih, Anda dapat mengirimkan melalui pilihan berikut.
        </p>

        <div class="space-y-6">
            @foreach($accounts as $account)
            <div class="border rounded-sm p-6 text-left" style="border-color: var(--c-primary); border-opacity: 0.3; background-color: rgba(255,255,255,0.4);">
                
                {{-- 1. QRIS CARD --}}
                @if($account->isQris())
                <div class="text-center space-y-3">
                    <p class="font-sans text-xs tracking-widest uppercase opacity-70" style="color: var(--c-accent);">
                        📱 {{ $account->bank_name }}
                    </p>
                    @if($account->account_name)
                    <p class="font-sans text-xs opacity-60" style="color: var(--c-accent);">
                        a.n. {{ $account->account_name }}
                    </p>
                    @endif

                    @if($account->qr_code_url)
                    <div class="flex justify-center my-2">
                        <img src="{{ $account->qr_code_url }}" alt="QRIS {{ $account->bank_name }}"
                             class="w-40 h-40 object-contain rounded border p-1 bg-white" style="border-color: var(--c-primary);">
                    </div>
                    <a href="{{ $account->qr_code_url }}" download="QRIS-{{ Str::slug($account->bank_name) }}" target="_blank"
                       class="inline-block font-sans text-xs border rounded-full px-5 py-2 transition-colors hover:opacity-80"
                       style="border-color: var(--c-primary); color: var(--c-primary);">
                        Unduh QRIS ↗
                    </a>
                    @endif
                </div>

                {{-- 2. PHYSICAL DELIVERY ADDRESS CARD --}}
                @elseif($account->isAddress())
                <div class="flex items-start justify-between gap-4">
                    <div class="space-y-1">
                        <p class="font-sans text-xs tracking-widest uppercase opacity-60" style="color: var(--c-accent);">
                            📦 {{ $account->bank_name }}
                        </p>
                        <p class="font-invitation text-xl font-semibold" style="color: var(--c-charcoal, #333);">
                            {{ $account->account_name }}
                        </p>
                        @if($account->phone_number)
                        <p class="font-sans text-xs opacity-70" style="color: var(--c-accent);">
                            📞 {{ $account->phone_number }}
                        </p>
                        @endif
                        <p class="font-sans text-xs opacity-80 pt-2 border-t mt-2 leading-relaxed" style="border-color: var(--c-primary); border-opacity: 0.2; color: var(--c-charcoal, #444);">
                            📍 {{ $account->address }}
                        </p>
                    </div>
                    <button onclick="navigator.clipboard.writeText('{{ addslashes($account->account_name . "\n" . ($account->phone_number ? $account->phone_number . "\n" : '') . $account->address) }}').then(() => { this.textContent = '✓ Disalin'; setTimeout(() => this.textContent = 'Salin Alamat', 2000); })"
                            class="shrink-0 font-sans text-xs border rounded-full px-4 py-2 transition-colors cursor-pointer"
                            style="border-color: var(--c-primary); color: var(--c-primary);">
                        Salin Alamat
                    </button>
                </div>

                {{-- 3. BANK TRANSFER / E-WALLET CARD --}}
                @else
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <p class="font-sans text-xs tracking-widest uppercase mb-1 opacity-60" style="color: var(--c-accent);">
                            💳 {{ $account->bank_name }}
                        </p>
                        <p class="font-invitation text-2xl" style="color: var(--c-charcoal, #333);">
                            {{ $account->account_number }}
                        </p>
                        <p class="font-sans text-sm mt-1 opacity-70" style="color: var(--c-accent);">
                            a.n. {{ $account->account_name }}
                        </p>
                    </div>
                    <button onclick="navigator.clipboard.writeText('{{ $account->account_number }}').then(() => { this.textContent = '✓ Disalin'; setTimeout(() => this.textContent = 'Salin Rekening', 2000); })"
                            class="shrink-0 font-sans text-xs border rounded-full px-4 py-2 transition-colors cursor-pointer"
                            style="border-color: var(--c-primary); color: var(--c-primary);">
                        Salin Rekening
                    </button>
                </div>

                @if($account->qr_code_url)
                <div class="mt-4 flex justify-center">
                    <img src="{{ $account->qr_code_url }}" alt="QR {{ $account->bank_name }}"
                         class="w-32 h-32 object-contain rounded border p-1 bg-white">
                </div>
                @endif
                @endif

            </div>
            @endforeach
        </div>
    </div>
</section>
