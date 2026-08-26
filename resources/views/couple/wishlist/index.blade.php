@extends('couple.layouts.dashboard')

@section('title', 'Kado Impian & Wedding Wishlist - ' . ($couple->bride_nickname ?? 'Wedding'))

@section('dashboard-content')
<div x-data="{
    createWishlistModalOpen: false,
    editWishlistModalOpen: false,
    editingItem: { id: null, title: '', description: '', price_estimate: '', product_url: '', is_cashless_crowdfunding: false, target_amount: '' },
    openEditModal(item) {
        this.editingItem = {
            id: item.id,
            title: item.title,
            description: item.description || '',
            price_estimate: item.price_estimate || '',
            product_url: item.product_url || '',
            is_cashless_crowdfunding: item.is_cashless_crowdfunding || false,
            target_amount: item.target_amount || ''
        };
        this.editWishlistModalOpen = true;
    }
}" class="space-y-6">

    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-xl sm:text-2xl font-bold text-stone-900 flex items-center gap-2">
                <span>🎁</span> Kado Impian &amp; Gift Registry
            </h1>
            <p class="text-xs sm:text-sm text-stone-500 mt-1">
                Susun daftar kado barang fisik yang Anda butuhkan agar tamu tidak memberikan kado yang dobel.
            </p>
        </div>

        <div class="flex items-center gap-2">
            @if($canUse)
                @if($canAddItem)
                    <button @click="createWishlistModalOpen = true"
                            type="button"
                            class="px-4 py-2 rounded-xl bg-stone-900 hover:bg-stone-800 text-white text-xs font-bold uppercase tracking-wider flex items-center gap-1.5 transition-colors shadow-2xs cursor-pointer">
                        <span>➕</span>
                        <span>Tambah Item Kado</span>
                    </button>
                @else
                    <button @click="$dispatch('open-upgrade-modal')"
                            type="button"
                            class="px-4 py-2 rounded-xl bg-amber-500 hover:bg-amber-600 text-stone-950 text-xs font-bold uppercase tracking-wider flex items-center gap-1.5 transition-colors shadow-2xs cursor-pointer">
                        <span>⭐</span>
                        <span>Kuota Penuh (Upgrade)</span>
                    </button>
                @endif
            @endif
        </div>
    </div>

    {{-- UPSELL BANNER (If Tier cannot use Gift Registry) --}}
    @if(! $canUse)
        <div class="p-6 rounded-3xl bg-gradient-to-br from-amber-500/10 via-amber-500/5 to-transparent border border-amber-300/80 shadow-sm space-y-4">
            <div class="flex items-start gap-4">
                <div class="w-12 h-12 rounded-2xl bg-amber-500 text-white flex items-center justify-center text-2xl shrink-0 shadow-md">
                    🎁
                </div>
                <div class="space-y-1">
                    <h3 class="text-base font-bold text-stone-900">
                        Fitur Eksklusif Silver &amp; Gold VIP
                    </h3>
                    <p class="text-xs text-stone-600 leading-relaxed max-w-2xl">
                        Tampilkan daftar barang kado impian di undangan digital Anda. Tamu dapat memilih dan mengklaim kado yang ingin dibelikan agar tidak ada kado yang kembar.
                    </p>
                </div>
            </div>
            <div class="pt-2">
                <a href="{{ route('couple.upgrade.show', $couple) }}"
                   class="inline-flex items-center gap-2 px-5 py-2.5 bg-amber-500 hover:bg-amber-600 text-stone-950 font-bold text-xs uppercase tracking-wider rounded-xl transition-all shadow-md">
                    <span>Upgrade ke Silver / Gold VIP Sekarang &rarr;</span>
                </a>
            </div>
        </div>
    @else

        {{-- METRICS SUMMARY CARDS --}}
        <div class="grid grid-cols-3 gap-3 sm:gap-4">
            <div class="bg-white rounded-2xl border border-stone-200/80 p-4 shadow-2xs">
                <div class="flex items-center justify-between text-stone-500 text-xs mb-1">
                    <span>Total Item Kado</span>
                    <span>📦</span>
                </div>
                <div class="text-xl sm:text-2xl font-bold text-stone-900">
                    {{ $totalItems }}
                    <span class="text-xs font-normal text-stone-400">/ {{ $itemsLimit ?? '∞' }}</span>
                </div>
            </div>

            <div class="bg-white rounded-2xl border border-stone-200/80 p-4 shadow-2xs">
                <div class="flex items-center justify-between text-stone-500 text-xs mb-1">
                    <span>Sudah Diklaim Tamu</span>
                    <span>🎉</span>
                </div>
                <div class="text-xl sm:text-2xl font-bold text-emerald-700">
                    {{ $totalClaimed }} <span class="text-xs font-normal text-stone-500">Item</span>
                </div>
            </div>

            <div class="bg-white rounded-2xl border border-stone-200/80 p-4 shadow-2xs">
                <div class="flex items-center justify-between text-stone-500 text-xs mb-1">
                    <span>Masih Tersedia</span>
                    <span>✨</span>
                </div>
                <div class="text-xl sm:text-2xl font-bold text-amber-600">
                    {{ $totalAvailable }} <span class="text-xs font-normal text-stone-500">Item</span>
                </div>
            </div>
        </div>

        {{-- WISHLIST ITEMS GRID --}}
        @if($items->isEmpty())
            <div class="p-12 text-center bg-white rounded-3xl border border-stone-200 shadow-2xs space-y-4">
                <div class="w-16 h-16 rounded-full bg-stone-100 flex items-center justify-center text-3xl mx-auto">
                    🎁
                </div>
                <div class="space-y-1 max-w-sm mx-auto">
                    <h3 class="text-sm font-bold text-stone-900">Belum Ada Item Kado Impian</h3>
                    <p class="text-xs text-stone-500 leading-relaxed">
                        Tambahkan barang-barang kebutuhan rumah tangga baru Anda, misalnya: Air Fryer, Vacuum Cleaner, Set Panci, atau Kasur.
                    </p>
                </div>
                <button @click="createWishlistModalOpen = true"
                        type="button"
                        class="px-5 py-2.5 bg-stone-900 hover:bg-stone-800 text-white text-xs font-bold uppercase tracking-wider rounded-xl transition-colors cursor-pointer shadow-2xs">
                    + Tambah Kado Pertama
                </button>
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                @foreach($items as $item)
                    <div class="bg-white rounded-3xl border border-stone-200/90 shadow-2xs overflow-hidden flex flex-col justify-between transition-all hover:border-stone-400">
                        
                        {{-- Image / Header --}}
                        <div class="relative h-44 bg-stone-100 border-b border-stone-100 flex items-center justify-center overflow-hidden">
                            @if($item->image_url)
                                <img src="{{ $item->image_url }}" alt="{{ $item->title }}" class="w-full h-full object-cover">
                            @else
                                <span class="text-5xl text-stone-300">🎁</span>
                            @endif

                            {{-- Claimed Status Badge --}}
                            <div class="absolute top-3 right-3">
                                @if($item->is_claimed)
                                    <span class="px-2.5 py-1 rounded-full bg-emerald-600 text-white text-[10px] font-bold uppercase tracking-wider shadow-md flex items-center gap-1">
                                        <span>✓</span> Sudah Diklaim
                                    </span>
                                @else
                                    <span class="px-2.5 py-1 rounded-full bg-amber-400 text-stone-950 text-[10px] font-bold uppercase tracking-wider shadow-md">
                                        ✨ Tersedia
                                    </span>
                                @endif
                            </div>
                        </div>

                        {{-- Card Body --}}
                        <div class="p-4 space-y-3 flex-1 flex flex-col justify-between">
                            <div class="space-y-1">
                                <h3 class="text-sm font-bold text-stone-900 line-clamp-1">{{ $item->title }}</h3>
                                
                                @if($item->price_estimate_formatted)
                                    <p class="text-xs font-semibold text-amber-700 font-mono">
                                        Estimasi: {{ $item->price_estimate_formatted }}
                                    </p>
                                @endif

                                @if($item->description)
                                    <p class="text-[11px] text-stone-500 line-clamp-2 leading-relaxed">
                                        {{ $item->description }}
                                    </p>
                                @endif

                                @if($item->product_url)
                                    <a href="{{ $item->product_url }}" target="_blank" class="inline-flex items-center gap-1 text-[11px] text-blue-600 hover:underline pt-1">
                                        <span>Lihat di Toko Online &rarr;</span>
                                    </a>
                                @endif
                            </div>

                            {{-- Claimed Details (if claimed) --}}
                            @if($item->is_claimed)
                                <div class="p-2.5 rounded-xl bg-emerald-50 border border-emerald-200 text-xs text-emerald-950 space-y-0.5">
                                    <span class="text-[10px] font-semibold text-emerald-700 uppercase tracking-wider block">Dibelikan Oleh:</span>
                                    <p class="font-bold">{{ $item->claimed_by_guest_name ?: 'Tamu TemanHidup' }}</p>
                                    @if($item->claimed_by_guest_phone)
                                        <p class="text-[10px] text-emerald-800">WA/Telp: {{ $item->claimed_by_guest_phone }}</p>
                                    @endif
                                </div>
                            @endif

                            {{-- Actions --}}
                            <div class="pt-2 border-t border-stone-100 flex items-center justify-between text-xs">
                                <form method="POST" action="{{ route('couple.wishlist.toggle-claim', [$couple, $item]) }}">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="text-[11px] font-semibold {{ $item->is_claimed ? 'text-stone-500 hover:text-stone-800' : 'text-emerald-600 hover:text-emerald-700' }} cursor-pointer">
                                        {{ $item->is_claimed ? 'Ubah ke Tersedia' : 'Tandai Sudah Dibeli' }}
                                    </button>
                                </form>

                                <div class="flex items-center gap-2">
                                    <button @click="openEditModal({{ json_encode($item) }})" type="button" class="text-stone-400 hover:text-stone-700 p-1 text-xs">
                                        ✏️
                                    </button>

                                    <form method="POST" action="{{ route('couple.wishlist.destroy', [$couple, $item]) }}"
                                          onsubmit="return confirm('Hapus item kado ini dari wishlist?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-stone-400 hover:text-rose-600 p-1 text-xs cursor-pointer">
                                            🗑️
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>

                    </div>
                @endforeach
            </div>
        @endif

    @endif

    {{-- MODAL 1: Create Wishlist Item --}}
    <div x-show="createWishlistModalOpen"
         x-cloak
         @keydown.escape.window="createWishlistModalOpen = false"
         class="fixed inset-0 z-50 overflow-y-auto flex items-center justify-center p-4 bg-stone-950/80 backdrop-blur-sm"
         style="display: none;">
        
        <div x-show="createWishlistModalOpen"
             x-transition:enter="ease-out duration-300"
             x-transition:enter-start="opacity-0 scale-95"
             x-transition:enter-end="opacity-100 scale-100"
             x-transition:leave="ease-in duration-200"
             x-transition:leave-start="opacity-100 scale-100"
             x-transition:leave-end="opacity-0 scale-95"
             @click.stop
             class="bg-white rounded-3xl border border-stone-200 shadow-2xl w-full max-w-md overflow-hidden text-left p-6 space-y-4">
            
            <div class="flex items-center justify-between">
                <h3 class="text-base font-bold text-stone-900 flex items-center gap-2">
                    <span>🎁</span> Tambah Item Kado Impian
                </h3>
                <button @click="createWishlistModalOpen = false" type="button" class="text-stone-400 hover:text-stone-700 p-1">✕</button>
            </div>

            <form method="POST" action="{{ route('couple.wishlist.store', $couple) }}" enctype="multipart/form-data" class="space-y-3.5 text-xs">
                @csrf

                <div>
                    <label class="block font-semibold text-stone-700 mb-1">Nama Barang / Kado *</label>
                    <input type="text" name="title" required placeholder="Contoh: Philips Digital Air Fryer HD9252"
                           class="w-full text-xs bg-stone-50 border border-stone-200 rounded-xl px-3 py-2.5 focus:bg-white focus:outline-none focus:border-stone-900 transition-colors">
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block font-semibold text-stone-700 mb-1">Estimasi Harga (IDR)</label>
                        <input type="number" name="price_estimate" placeholder="Contoh: 1200000"
                               class="w-full text-xs bg-stone-50 border border-stone-200 rounded-xl px-3 py-2.5 focus:bg-white focus:outline-none focus:border-stone-900 transition-colors">
                    </div>

                    <div>
                        <label class="block font-semibold text-stone-700 mb-1">Foto Produk (Opsional)</label>
                        <input type="file" name="image" accept="image/*"
                               class="w-full text-xs bg-stone-50 border border-stone-200 rounded-xl px-2 py-1.5 focus:outline-none">
                    </div>
                </div>

                <div>
                    <label class="block font-semibold text-stone-700 mb-1">Link Produk Toko Online (Opsional)</label>
                    <input type="url" name="product_url" placeholder="https://tokopedia.com/..."
                           class="w-full text-xs bg-stone-50 border border-stone-200 rounded-xl px-3 py-2.5 focus:bg-white focus:outline-none focus:border-stone-900 transition-colors">
                </div>

                <div>
                    <label class="block font-semibold text-stone-700 mb-1">Deskripsi / Catatan Khusus (Opsional)</label>
                    <textarea name="description" rows="2" placeholder="Contoh: Warna hitam atau abu-abu ya..."
                              class="w-full text-xs bg-stone-50 border border-stone-200 rounded-xl px-3 py-2.5 focus:bg-white focus:outline-none focus:border-stone-900 transition-colors"></textarea>
                </div>

                <div class="pt-2 flex items-center justify-end gap-2">
                    <button type="button" @click="createWishlistModalOpen = false" class="px-4 py-2.5 bg-stone-100 hover:bg-stone-200 text-stone-700 rounded-xl font-semibold transition-colors cursor-pointer">
                        Batal
                    </button>
                    <button type="submit" class="px-5 py-2.5 bg-stone-900 hover:bg-stone-800 text-white rounded-xl font-bold uppercase tracking-wider transition-colors cursor-pointer shadow-2xs">
                        Simpan ke Wishlist
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- MODAL 2: Edit Wishlist Item --}}
    <div x-show="editWishlistModalOpen"
         x-cloak
         @keydown.escape.window="editWishlistModalOpen = false"
         class="fixed inset-0 z-50 overflow-y-auto flex items-center justify-center p-4 bg-stone-950/80 backdrop-blur-sm"
         style="display: none;">
        
        <div x-show="editWishlistModalOpen"
             @click.stop
             class="bg-white rounded-3xl border border-stone-200 shadow-2xl w-full max-w-md overflow-hidden text-left p-6 space-y-4">
            
            <div class="flex items-center justify-between">
                <h3 class="text-base font-bold text-stone-900 flex items-center gap-2">
                    <span>✏️</span> Edit Item Kado
                </h3>
                <button @click="editWishlistModalOpen = false" type="button" class="text-stone-400 hover:text-stone-700 p-1">✕</button>
            </div>

            <form method="POST" :action="'{{ url('couples/' . $couple->slug . '/wishlist') }}/' + editingItem.id" enctype="multipart/form-data" class="space-y-3.5 text-xs">
                @csrf
                @method('PUT')

                <div>
                    <label class="block font-semibold text-stone-700 mb-1">Nama Barang / Kado *</label>
                    <input type="text" name="title" x-model="editingItem.title" required
                           class="w-full text-xs bg-stone-50 border border-stone-200 rounded-xl px-3 py-2.5 focus:bg-white focus:outline-none focus:border-stone-900 transition-colors">
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block font-semibold text-stone-700 mb-1">Estimasi Harga (IDR)</label>
                        <input type="number" name="price_estimate" x-model="editingItem.price_estimate"
                               class="w-full text-xs bg-stone-50 border border-stone-200 rounded-xl px-3 py-2.5 focus:bg-white focus:outline-none focus:border-stone-900 transition-colors">
                    </div>

                    <div>
                        <label class="block font-semibold text-stone-700 mb-1">Ganti Foto (Opsional)</label>
                        <input type="file" name="image" accept="image/*"
                               class="w-full text-xs bg-stone-50 border border-stone-200 rounded-xl px-2 py-1.5 focus:outline-none">
                    </div>
                </div>

                <div>
                    <label class="block font-semibold text-stone-700 mb-1">Link Toko Online (Opsional)</label>
                    <input type="url" name="product_url" x-model="editingItem.product_url"
                           class="w-full text-xs bg-stone-50 border border-stone-200 rounded-xl px-3 py-2.5 focus:bg-white focus:outline-none focus:border-stone-900 transition-colors">
                </div>

                <div>
                    <label class="block font-semibold text-stone-700 mb-1">Deskripsi / Catatan (Opsional)</label>
                    <textarea name="description" x-model="editingItem.description" rows="2"
                              class="w-full text-xs bg-stone-50 border border-stone-200 rounded-xl px-3 py-2.5 focus:bg-white focus:outline-none focus:border-stone-900 transition-colors"></textarea>
                </div>

                <div class="pt-2 flex items-center justify-end gap-2">
                    <button type="button" @click="editWishlistModalOpen = false" class="px-4 py-2.5 bg-stone-100 hover:bg-stone-200 text-stone-700 rounded-xl font-semibold transition-colors cursor-pointer">
                        Batal
                    </button>
                    <button type="submit" class="px-5 py-2.5 bg-stone-900 hover:bg-stone-800 text-white rounded-xl font-bold uppercase tracking-wider transition-colors cursor-pointer shadow-2xs">
                        Perbarui Item
                    </button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection
