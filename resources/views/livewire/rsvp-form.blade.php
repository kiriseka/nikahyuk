<div>
    @if($submitted)
        <div class="text-center py-8">
            <div class="text-4xl mb-4">💍</div>
            <p class="font-invitation text-xl mb-2" style="color: var(--c-primary);">
                @if($rsvpStatus === 'attending')
                    Terima kasih, {{ $guestName }}!
                @else
                    Terima kasih atas responnya.
                @endif
            </p>
            <p class="font-sans text-sm opacity-60" style="color: var(--c-accent);">
                @if($rsvpStatus === 'attending')
                    Kami sangat senang Anda bisa hadir. Sampai jumpa di hari bahagia kami! 🎉
                @else
                    Kami mengerti. Terima kasih sudah menyempatkan diri untuk mengabari kami.
                @endif
            </p>
        </div>
    @else
        <form wire:submit="submit" class="space-y-5 text-left">
            {{-- Name --}}
            <div>
                <label class="block font-sans text-xs tracking-widest uppercase mb-2 opacity-60" style="color: var(--c-accent);">
                    Nama
                </label>
                <input wire:model="guestName" type="text" id="rsvp-name" placeholder="Nama lengkap Anda"
                       class="w-full border-b bg-transparent py-2 font-sans text-sm focus:outline-none transition-colors"
                       style="border-color: var(--c-primary); color: var(--c-charcoal, #333);">
                @error('guestName')
                    <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                @enderror
            </div>

            {{-- Attendance --}}
            <div>
                <label class="block font-sans text-xs tracking-widest uppercase mb-3 opacity-60" style="color: var(--c-accent);">
                    Kehadiran
                </label>
                <div class="flex gap-4">
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input wire:model="rsvpStatus" type="radio" value="attending" id="rsvp-attending" class="accent-primary">
                        <span class="font-sans text-sm" style="color: var(--c-charcoal, #333);">Hadir 🎉</span>
                    </label>
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input wire:model="rsvpStatus" type="radio" value="declined" id="rsvp-declined" class="accent-primary">
                        <span class="font-sans text-sm" style="color: var(--c-charcoal, #333);">Tidak Hadir</span>
                    </label>
                </div>
                @error('rsvpStatus')
                    <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                @enderror
            </div>

            {{-- Party size (only if attending) --}}
            @if($rsvpStatus === 'attending')
            <div wire:transition>
                <label class="block font-sans text-xs tracking-widest uppercase mb-2 opacity-60" style="color: var(--c-accent);">
                    Jumlah Tamu
                </label>
                <select wire:model="partySize" id="rsvp-party-size"
                        class="w-full border-b bg-transparent py-2 font-sans text-sm focus:outline-none"
                        style="border-color: var(--c-primary); color: var(--c-charcoal, #333);">
                    @for($i = 1; $i <= 10; $i++)
                        <option value="{{ $i }}">{{ $i }} orang</option>
                    @endfor
                </select>
            </div>

            {{-- Dietary notes --}}
            <div wire:transition>
                <label class="block font-sans text-xs tracking-widest uppercase mb-2 opacity-60" style="color: var(--c-accent);">
                    Catatan Makanan (opsional)
                </label>
                <input wire:model="dietaryNotes" type="text" id="rsvp-dietary" placeholder="e.g. vegetarian, alergi kacang"
                       class="w-full border-b bg-transparent py-2 font-sans text-sm focus:outline-none"
                       style="border-color: var(--c-primary); color: var(--c-charcoal, #333);">
            </div>
            @endif

            {{-- Submit --}}
            <button type="submit" id="rsvp-submit"
                    class="w-full mt-6 py-3 font-sans text-sm tracking-widest uppercase transition-opacity hover:opacity-80"
                    style="background-color: var(--c-primary); color: white;"
                    wire:loading.attr="disabled">
                <span wire:loading.remove>Kirim Konfirmasi</span>
                <span wire:loading>Mengirim...</span>
            </button>
        </form>
    @endif
</div>
