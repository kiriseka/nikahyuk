<div>
    {{-- Post message form --}}
    <form wire:submit="postMessage" class="space-y-4 text-left mb-8">
        <div>
            <label class="block font-sans text-xs tracking-widest uppercase mb-1.5 opacity-70" style="color: var(--c-accent, inherit);">Nama Anda</label>
            <input wire:model="guestName" type="text" id="guestbook-name" placeholder="Tuliskan nama Anda..."
                   class="w-full border-b bg-transparent py-2 font-sans text-sm focus:outline-none transition-colors"
                   style="border-color: var(--c-primary, #d4af37); color: var(--c-charcoal, inherit);">
            @error('guestName') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="block font-sans text-xs tracking-widest uppercase mb-1.5 opacity-70" style="color: var(--c-accent, inherit);">Pesan &amp; Doa Restu</label>
            <textarea wire:model="message" id="guestbook-message" rows="3" placeholder="Tuliskan ucapan selamat dan doa restu untuk kedua mempelai..."
                      class="w-full border-b bg-transparent py-2 font-sans text-sm focus:outline-none resize-none transition-colors leading-relaxed"
                      style="border-color: var(--c-primary, #d4af37); color: var(--c-charcoal, inherit);"></textarea>
            @error('message') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
        </div>

        <button type="submit" id="guestbook-submit"
                class="w-full py-3 rounded-xl font-sans text-xs font-semibold tracking-widest uppercase transition-all shadow-xs hover:opacity-90 cursor-pointer flex items-center justify-center gap-2"
                style="background-color: var(--c-primary, #1c1917); color: white;"
                wire:loading.attr="disabled">
            <span wire:loading.remove class="flex items-center gap-1.5">
                <span>💌</span>
                <span>Kirim Ucapan &amp; Doa</span>
            </span>
            <span wire:loading class="flex items-center gap-1.5">
                <svg class="animate-spin h-3.5 w-3.5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path>
                </svg>
                <span>Mengirim...</span>
            </span>
        </button>

        @if($submitted)
        <div class="p-3 rounded-xl text-center text-xs font-medium bg-emerald-500/10 border border-emerald-500/20 text-emerald-700" wire:transition>
            ✓ Terima kasih! Ucapan dan doa restu Anda telah terkirim. 🙏
        </div>
        @endif
    </form>

    {{-- Messages header & counter --}}
    @if($messages->isNotEmpty())
    <div class="flex items-center justify-between pb-2.5 mb-3 border-b border-black/10 dark:border-white/10 text-xs">
        <span class="font-sans font-semibold uppercase tracking-wider opacity-75" style="color: var(--c-accent, inherit);">
            💬 {{ $messages->count() }} Ucapan &amp; Doa Restu
        </span>
        <span class="text-[11px] opacity-60 italic">
            Gulir untuk membaca ↓
        </span>
    </div>
    @endif

    {{-- Messages Capped & Scrollable Container --}}
    <div class="space-y-3 text-left scroll-smooth pr-1"
         style="max-height: 380px !important; overflow-y: auto !important; scrollbar-width: thin; -webkit-overflow-scrolling: touch;">
        @forelse($messages as $msg)
        <div class="p-3.5 sm:p-4 rounded-2xl border backdrop-blur-xs transition-all hover:bg-white/60"
             style="border-color: rgba(120, 120, 120, 0.15); background-color: rgba(255, 255, 255, 0.5);">
            <div class="flex items-center justify-between gap-2 mb-1.5">
                <div class="flex items-center gap-2 min-w-0">
                    <div class="w-7 h-7 rounded-full flex items-center justify-center text-xs font-bold shrink-0 shadow-2xs"
                         style="background-color: var(--c-primary, #d4af37); color: white;">
                        {{ strtoupper(mb_substr($msg->guest_name, 0, 1)) }}
                    </div>
                    <p class="font-sans font-bold text-xs sm:text-sm truncate" style="color: var(--c-accent, inherit);">
                        {{ $msg->guest_name }}
                    </p>
                </div>
                <span class="text-[10px] font-sans opacity-50 shrink-0 whitespace-nowrap">
                    {{ $msg->created_at ? $msg->created_at->diffForHumans() : 'Baru saja' }}
                </span>
            </div>

            <p class="text-xs sm:text-sm leading-relaxed break-words font-light mt-1 pl-9"
               style="color: var(--c-charcoal, inherit);">
                {{ $msg->message }}
            </p>
        </div>
        @empty
        <div class="py-8 text-center opacity-50 italic text-xs">
            Belum ada ucapan. Jadilah yang pertama memberikan doa restu! 💌
        </div>
        @endforelse
    </div>
</div>
