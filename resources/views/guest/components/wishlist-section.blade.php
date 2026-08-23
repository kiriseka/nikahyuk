{{-- Guest Wedding Wishlist & Gift Registry Section Component --}}
@if($couple->canUseGiftRegistry() && $couple->giftRegistries->isNotEmpty())
<div x-data="{
    claimModalOpen: false,
    selectedGift: null,
    guestName: '{{ $guestName ?? ($guest ? $guest->name : '') }}',
    guestPhone: '{{ $guest ? $guest->phone : '' }}',
    openClaimModal(gift) {
        this.selectedGift = gift;
        this.claimModalOpen = true;
    }
}" class="py-8 space-y-6">

    <div class="text-center space-y-1">
        <span class="text-xs uppercase tracking-[0.25em] text-amber-500 font-mono font-bold">
            Wishlist &amp; Kado Impian
        </span>
        <h3 class="text-xl sm:text-2xl font-serif text-stone-900 font-bold">
            Daftar Kado Pernikahan
        </h3>
        <p class="text-xs text-stone-500 max-w-md mx-auto leading-relaxed">
            Bagi keluarga &amp; sahabat yang ingin memberikan kado barang fisik, berikut adalah beberapa barang yang kami butuhkan untuk mengisi rumah baru kami:
        </p>
    </div>

    {{-- Gift Cards Grid --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
        @foreach($couple->giftRegistries as $gift)
            <div class="bg-white rounded-3xl border border-stone-200 shadow-sm overflow-hidden flex flex-col justify-between transition-all hover:border-amber-400 text-left">
                
                {{-- Product Image --}}
                <div class="relative h-44 bg-stone-100 flex items-center justify-center overflow-hidden">
                    @if($gift->image_url)
                        <img src="{{ $gift->image_url }}" alt="{{ $gift->title }}" class="w-full h-full object-cover">
                    @else
                        <span class="text-4xl text-stone-300">🎁</span>
                    @endif

                    <div class="absolute top-3 right-3">
                        @if($gift->is_claimed)
                            <span class="px-2.5 py-1 rounded-full bg-stone-900/90 backdrop-blur-md text-white text-[10px] font-bold uppercase tracking-wider shadow-md">
                                ✓ Sudah Dibelikan
                            </span>
                        @else
                            <span class="px-2.5 py-1 rounded-full bg-amber-400 text-stone-950 text-[10px] font-bold uppercase tracking-wider shadow-md">
                                ✨ Tersedia
                            </span>
                        @endif
                    </div>
                </div>

                {{-- Product Info --}}
                <div class="p-4 space-y-3 flex-1 flex flex-col justify-between">
                    <div class="space-y-1">
                        <h4 class="text-sm font-bold text-stone-900 line-clamp-1">{{ $gift->title }}</h4>
                        
                        @if($gift->price_estimate_formatted)
                            <p class="text-xs font-semibold text-amber-700 font-mono">
                                Estimasi: {{ $gift->price_estimate_formatted }}
                            </p>
                        @endif

                        @if($gift->description)
                            <p class="text-[11px] text-stone-500 line-clamp-2 leading-relaxed">
                                {{ $gift->description }}
                            </p>
                        @endif
                    </div>

                    {{-- Actions --}}
                    <div class="pt-2 border-t border-stone-100 flex items-center justify-between gap-2">
                        @if($gift->product_url)
                            <a href="{{ $gift->product_url }}" target="_blank" class="text-[11px] text-stone-500 hover:text-stone-900 font-semibold underline">
                                Buka Toko
                            </a>
                        @else
                            <span></span>
                        @endif

                        @if($gift->is_claimed)
                            <span class="text-[11px] font-semibold text-stone-400 italic">
                                Dibelikan oleh: {{ $gift->claimed_by_guest_name ?: 'Tamu Lain' }}
                            </span>
                        @else
                            <button @click="openClaimModal({{ json_encode($gift) }})"
                                    type="button"
                                    class="py-1.5 px-3 bg-amber-500 hover:bg-amber-600 text-stone-950 rounded-xl text-xs font-bold transition-colors cursor-pointer shadow-2xs">
                                🎁 Saya Mau Beli Ini
                            </button>
                        @endif
                    </div>
                </div>

            </div>
        @endforeach
    </div>

    {{-- MODAL: Guest Claim Confirmation --}}
    <div x-show="claimModalOpen"
         x-cloak
         @keydown.escape.window="claimModalOpen = false"
         class="fixed inset-0 z-50 overflow-y-auto flex items-center justify-center p-4 bg-stone-950/80 backdrop-blur-sm"
         style="display: none;">
        
        <div x-show="claimModalOpen"
             @click.stop
             class="bg-white rounded-3xl border border-stone-200 shadow-2xl w-full max-w-sm overflow-hidden text-left p-6 space-y-4">
            
            <div class="flex items-center justify-between">
                <h3 class="text-sm font-bold text-stone-900 flex items-center gap-2">
                    <span>🎁</span> Konfirmasi Klaim Kado
                </h3>
                <button @click="claimModalOpen = false" type="button" class="text-stone-400 hover:text-stone-700 p-1">✕</button>
            </div>

            <div class="space-y-1 p-3 rounded-2xl bg-amber-50 border border-amber-200 text-xs">
                <span class="text-[10px] text-amber-800 uppercase font-bold tracking-wider">Barang yang Dipilih:</span>
                <p class="font-bold text-stone-900" x-text="selectedGift?.title"></p>
                <p class="text-[11px] text-stone-600">Dengan mengonfirmasi, barang ini akan ditandai agar tamu lain tidak membelikan barang yang sama.</p>
            </div>

            <form method="POST" :action="'{{ url($couple->slug . '/wishlist') }}/' + selectedGift?.id + '/claim'" class="space-y-3 text-xs">
                @csrf

                <div>
                    <label class="block font-semibold text-stone-700 mb-1">Nama Anda *</label>
                    <input type="text" name="guest_name" x-model="guestName" required placeholder="Nama Anda / Pasangan..."
                           class="w-full text-xs bg-stone-50 border border-stone-200 rounded-xl px-3 py-2.5 focus:bg-white focus:outline-none focus:border-stone-900 transition-colors">
                </div>

                <div>
                    <label class="block font-semibold text-stone-700 mb-1">Nomor WhatsApp (Opsional)</label>
                    <input type="text" name="guest_phone" x-model="guestPhone" placeholder="08123456789"
                           class="w-full text-xs bg-stone-50 border border-stone-200 rounded-xl px-3 py-2.5 focus:bg-white focus:outline-none focus:border-stone-900 transition-colors">
                </div>

                <div class="pt-2 flex items-center justify-end gap-2">
                    <button type="button" @click="claimModalOpen = false" class="px-4 py-2 bg-stone-100 hover:bg-stone-200 text-stone-700 rounded-xl font-semibold transition-colors cursor-pointer">
                        Batal
                    </button>
                    <button type="submit" class="px-5 py-2 bg-stone-900 hover:bg-stone-800 text-white rounded-xl font-bold uppercase tracking-wider transition-colors cursor-pointer shadow-2xs">
                        Konfirmasi Kado
                    </button>
                </div>
            </form>
        </div>
    </div>

</div>
@endif
