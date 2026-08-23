<section class="py-20 px-6">
    <div class="max-w-lg mx-auto text-center">
        <p class="font-sans text-xs tracking-[0.3em] uppercase mb-4 opacity-60" style="color: var(--c-accent);">Hadiah / Angpao</p>
        <div class="h-px w-12 mx-auto mb-4" style="background-color: var(--c-primary);"></div>
        <p class="font-invitation text-base italic mb-10 opacity-70" style="color: var(--c-accent);">
            Doa restu Anda adalah hadiah terbaik. Jika ingin memberikan tanda kasih, Anda dapat mengirimkan melalui rekening berikut.
        </p>

        <div class="space-y-6">
            @foreach($accounts as $account)
            <div class="border rounded-sm p-6 text-left" style="border-color: var(--c-primary); border-opacity: 0.3;">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <p class="font-sans text-xs tracking-widest uppercase mb-1 opacity-60" style="color: var(--c-accent);">
                            {{ $account->bank_name }}
                        </p>
                        <p class="font-invitation text-2xl" style="color: var(--c-charcoal, #333);">
                            {{ $account->account_number }}
                        </p>
                        <p class="font-sans text-sm mt-1 opacity-70" style="color: var(--c-accent);">
                            a.n. {{ $account->account_name }}
                        </p>
                    </div>
                    {{-- Copy button --}}
                    <button onclick="navigator.clipboard.writeText('{{ $account->account_number }}').then(() => { this.textContent = '✓'; setTimeout(() => this.textContent = 'Copy', 2000); })"
                            class="shrink-0 font-sans text-xs border rounded-full px-4 py-2 transition-colors"
                            style="border-color: var(--c-primary); color: var(--c-primary);">
                        Copy
                    </button>
                </div>

                @if($account->qr_code_url)
                <div class="mt-4 flex justify-center">
                    <img src="{{ $account->qr_code_url }}" alt="QR {{ $account->bank_name }}"
                         class="w-32 h-32 object-contain rounded">
                </div>
                @endif
            </div>
            @endforeach
        </div>
    </div>
</section>
