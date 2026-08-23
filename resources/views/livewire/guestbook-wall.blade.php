<div>
    {{-- Post message form --}}
    <form wire:submit="postMessage" class="space-y-4 text-left mb-10">
        <div>
            <label class="block font-sans text-xs tracking-widest uppercase mb-2 opacity-60" style="color: var(--c-accent);">Nama</label>
            <input wire:model="guestName" type="text" id="guestbook-name" placeholder="Nama Anda"
                   class="w-full border-b bg-transparent py-2 font-sans text-sm focus:outline-none"
                   style="border-color: var(--c-primary); color: var(--c-charcoal, #333);">
            @error('guestName') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="block font-sans text-xs tracking-widest uppercase mb-2 opacity-60" style="color: var(--c-accent);">Pesan / Doa</label>
            <textarea wire:model="message" id="guestbook-message" rows="3" placeholder="Tulis ucapan dan doa untuk pengantin..."
                      class="w-full border-b bg-transparent py-2 font-sans text-sm focus:outline-none resize-none"
                      style="border-color: var(--c-primary); color: var(--c-charcoal, #333);"></textarea>
            @error('message') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
        </div>

        <button type="submit" id="guestbook-submit"
                class="w-full py-3 font-sans text-sm tracking-widest uppercase transition-opacity hover:opacity-80"
                style="background-color: var(--c-primary); color: white;"
                wire:loading.attr="disabled">
            <span wire:loading.remove>Kirim Ucapan</span>
            <span wire:loading>Mengirim...</span>
        </button>

        @if($submitted)
        <p class="text-center text-sm opacity-60" style="color: var(--c-accent);" wire:transition>
            ✓ Ucapan terkirim. Terima kasih! 🙏
        </p>
        @endif
    </form>

    {{-- Messages list --}}
    <div class="space-y-4">
        @forelse($messages as $msg)
        <div class="text-left p-4 rounded-sm border" style="border-color: var(--c-primary); border-opacity: 0.2; background-color: rgba(255,255,255,0.4);">
            <p class="font-sans font-semibold text-sm mb-1" style="color: var(--c-accent);">
                {{ $msg->guest_name }}
            </p>
            <p class="font-invitation text-base leading-relaxed" style="color: var(--c-charcoal, #444);">
                {{ $msg->message }}
            </p>
            <p class="font-sans text-xs mt-2 opacity-40" style="color: var(--c-accent);">
                {{ $msg->created_at->diffForHumans() }}
            </p>
        </div>
        @empty
        <p class="text-center text-sm opacity-40 font-invitation italic" style="color: var(--c-accent);">
            Belum ada ucapan. Jadilah yang pertama! 💌
        </p>
        @endforelse
    </div>
</div>
