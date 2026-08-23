@extends('couple.layouts.dashboard')

@section('title', 'Denah & Penataan Meja Tamu - ' . ($couple->bride_nickname ?? 'Wedding'))

@section('dashboard-content')
<div x-data="{
    createTableModalOpen: false,
    editTableModalOpen: false,
    assignGuestsModalOpen: false,
    selectedTable: null,
    editingTable: { id: null, name: '', capacity: 8, shape: 'round', location_zone: '', notes: '' },
    openEditModal(table) {
        this.editingTable = {
            id: table.id,
            name: table.name,
            capacity: table.capacity,
            shape: table.shape,
            location_zone: table.location_zone || '',
            notes: table.notes || ''
        };
        this.editTableModalOpen = true;
    },
    openAssignModal(table) {
        this.selectedTable = table;
        this.assignGuestsModalOpen = true;
    }
}" class="space-y-6">

    {{-- Page Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-xl sm:text-2xl font-bold text-stone-900 flex items-center gap-2">
                <span>🪑</span> Penataan Meja &amp; Seating Chart
            </h1>
            <p class="text-xs sm:text-sm text-stone-500 mt-1">
                Atur tata letak meja tamu resepsi, pantau kapasitas kursi, dan tempatkan tamu VIP &amp; keluarga.
            </p>
        </div>

        <div class="flex items-center gap-2">
            @if($canUse)
                <a href="{{ route('couple.seating.export-csv', $couple) }}"
                   class="px-3.5 py-2 rounded-xl bg-white border border-stone-300 hover:bg-stone-50 text-stone-700 text-xs font-semibold flex items-center gap-1.5 transition-colors shadow-2xs">
                    <span>📄</span>
                    <span>Ekspor CSV (Usher)</span>
                </a>

                @if($canAddTable)
                    <button @click="createTableModalOpen = true"
                            type="button"
                            class="px-4 py-2 rounded-xl bg-stone-900 hover:bg-stone-800 text-white text-xs font-bold uppercase tracking-wider flex items-center gap-1.5 transition-colors shadow-2xs cursor-pointer">
                        <span>➕</span>
                        <span>Tambah Meja</span>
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

    {{-- UPSELL BANNER (If Tier cannot use Seating Chart) --}}
    @if(! $canUse)
        <div class="p-6 rounded-3xl bg-gradient-to-br from-amber-500/10 via-amber-500/5 to-transparent border border-amber-300/80 shadow-sm space-y-4">
            <div class="flex items-start gap-4">
                <div class="w-12 h-12 rounded-2xl bg-amber-500 text-white flex items-center justify-center text-2xl shrink-0 shadow-md">
                    🪑
                </div>
                <div class="space-y-1">
                    <h3 class="text-base font-bold text-stone-900">
                        Fitur Eksklusif Silver &amp; Gold VIP
                    </h3>
                    <p class="text-xs text-stone-600 leading-relaxed max-w-2xl">
                        Atur denah meja makan, kelompokkan tamu VIP &amp; keluarga besar, serta berikan info nomor meja otomatis di undangan tamu Anda.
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
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 sm:gap-4">
            <div class="bg-white rounded-2xl border border-stone-200/80 p-4 shadow-2xs">
                <div class="flex items-center justify-between text-stone-500 text-xs mb-1">
                    <span>Total Meja</span>
                    <span>🪑</span>
                </div>
                <div class="text-xl sm:text-2xl font-bold text-stone-900">
                    {{ $totalTables }}
                    <span class="text-xs font-normal text-stone-400">/ {{ $tablesLimit ?? '∞' }}</span>
                </div>
            </div>

            <div class="bg-white rounded-2xl border border-stone-200/80 p-4 shadow-2xs">
                <div class="flex items-center justify-between text-stone-500 text-xs mb-1">
                    <span>Total Kapasitas Kursi</span>
                    <span>👥</span>
                </div>
                <div class="text-xl sm:text-2xl font-bold text-stone-900">
                    {{ $totalCapacity }} <span class="text-xs font-normal text-stone-500">Kursi</span>
                </div>
            </div>

            <div class="bg-white rounded-2xl border border-stone-200/80 p-4 shadow-2xs">
                <div class="flex items-center justify-between text-stone-500 text-xs mb-1">
                    <span>Tamu Ditempatkan</span>
                    <span>✅</span>
                </div>
                <div class="text-xl sm:text-2xl font-bold text-emerald-700">
                    {{ $totalAssignedPax }} <span class="text-xs font-normal text-stone-500">Pax</span>
                </div>
            </div>

            <div class="bg-white rounded-2xl border border-stone-200/80 p-4 shadow-2xs">
                <div class="flex items-center justify-between text-stone-500 text-xs mb-1">
                    <span>Belum Ada Meja</span>
                    <span>⏳</span>
                </div>
                <div class="text-xl sm:text-2xl font-bold text-amber-600">
                    {{ $unassignedGuests->count() }} <span class="text-xs font-normal text-stone-500">Tamu</span>
                </div>
            </div>
        </div>

        {{-- TABLES GRID --}}
        @if($tables->isEmpty())
            <div class="p-12 text-center bg-white rounded-3xl border border-stone-200 shadow-2xs space-y-4">
                <div class="w-16 h-16 rounded-full bg-stone-100 flex items-center justify-center text-3xl mx-auto">
                    🪑
                </div>
                <div class="space-y-1 max-w-sm mx-auto">
                    <h3 class="text-sm font-bold text-stone-900">Belum Ada Meja yang Dibuat</h3>
                    <p class="text-xs text-stone-500 leading-relaxed">
                        Mulai rancang denah meja resepsi Anda, misalnya: Meja VIP 1, Keluarga Mempelai, atau Sahabat Kuliah.
                    </p>
                </div>
                <button @click="createTableModalOpen = true"
                        type="button"
                        class="px-5 py-2.5 bg-stone-900 hover:bg-stone-800 text-white text-xs font-bold uppercase tracking-wider rounded-xl transition-colors cursor-pointer shadow-2xs">
                    + Buat Meja Pertama
                </button>
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                @foreach($tables as $table)
                    @php
                        $occupied = $table->occupied_seats_count;
                        $capacity = $table->capacity;
                        $pct = $capacity > 0 ? min(100, round(($occupied / $capacity) * 100)) : 0;
                        $isOver = $occupied > $capacity;
                    @endphp
                    <div class="bg-white rounded-3xl border border-stone-200/90 shadow-2xs p-5 flex flex-col justify-between space-y-4 transition-all hover:border-stone-400">
                        
                        {{-- Table Header --}}
                        <div class="flex items-start justify-between gap-2">
                            <div>
                                <div class="flex items-center gap-1.5">
                                    <span class="text-lg">
                                        @if($table->shape === 'vip') ⭐ @elseif($table->shape === 'rectangular') 🔲 @else ⚪ @endif
                                    </span>
                                    <h3 class="text-sm font-bold text-stone-900">{{ $table->name }}</h3>
                                </div>
                                @if($table->location_zone)
                                    <span class="inline-block text-[10px] font-semibold text-stone-500 bg-stone-100 px-2 py-0.5 rounded-full mt-1">
                                        📍 {{ $table->location_zone }}
                                    </span>
                                @endif
                            </div>

                            <div class="flex items-center gap-1">
                                <button @click="openEditModal({{ json_encode($table) }})"
                                        type="button"
                                        class="text-stone-400 hover:text-stone-700 p-1 text-xs"
                                        title="Edit Meja">
                                    ✏️
                                </button>
                                <form method="POST" action="{{ route('couple.seating.destroy', [$couple, $table]) }}"
                                      onsubmit="return confirm('Hapus meja {{ $table->name }}? Tamu akan dikembalikan ke daftar belum memiliki meja.')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-stone-400 hover:text-rose-600 p-1 text-xs cursor-pointer" title="Hapus Meja">
                                        🗑️
                                    </button>
                                </form>
                            </div>
                        </div>

                        {{-- Capacity Progress Bar --}}
                        <div class="space-y-1.5">
                            <div class="flex justify-between text-xs font-semibold">
                                <span class="{{ $isOver ? 'text-rose-600' : ($occupied == $capacity ? 'text-emerald-700' : 'text-stone-600') }}">
                                    {{ $occupied }} / {{ $capacity }} Kursi Terisi
                                </span>
                                <span class="text-[11px] text-stone-400">{{ $pct }}%</span>
                            </div>
                            <div class="w-full bg-stone-100 rounded-full h-2 overflow-hidden">
                                <div class="h-2 rounded-full transition-all {{ $isOver ? 'bg-rose-500' : ($occupied == $capacity ? 'bg-emerald-500' : 'bg-amber-500') }}"
                                     style="width: {{ $pct }}%"></div>
                            </div>
                        </div>

                        {{-- Guests in Table --}}
                        <div class="flex-1 space-y-2">
                            <span class="text-[10px] uppercase font-bold tracking-wider text-stone-400 block">Daftar Tamu di Meja Ini:</span>
                            
                            @if($table->guests->isEmpty())
                                <p class="text-xs italic text-stone-400 py-2 text-center bg-stone-50 rounded-xl">
                                    Belum ada tamu di meja ini
                                </p>
                            @else
                                <div class="max-h-36 overflow-y-auto space-y-1.5 pr-1 no-scrollbar">
                                    @foreach($table->guests as $guest)
                                        <div class="flex items-center justify-between p-2 rounded-xl bg-stone-50 text-xs border border-stone-100">
                                            <div class="truncate">
                                                <span class="font-semibold text-stone-800 truncate block">{{ $guest->name }}</span>
                                                <span class="text-[10px] text-stone-500">
                                                    {{ $guest->party_size }} Pax • {{ $guest->category_label }}
                                                </span>
                                            </div>
                                            <form method="POST" action="{{ route('couple.seating.unassign', [$couple, $guest]) }}">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                        class="text-stone-400 hover:text-rose-600 p-1 text-xs cursor-pointer"
                                                        title="Keluarkan Tamu dari Meja Ini">
                                                    ✕
                                                </button>
                                            </form>
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                        </div>

                        {{-- Add Guest Button --}}
                        <div class="pt-2 border-t border-stone-100">
                            <button @click="openAssignModal({{ json_encode($table) }})"
                                    type="button"
                                    class="w-full py-2 bg-stone-100 hover:bg-stone-200 text-stone-800 rounded-xl text-xs font-semibold flex items-center justify-center gap-1.5 transition-colors cursor-pointer">
                                <span>➕</span>
                                <span>Tempatkan Tamu</span>
                            </button>
                        </div>

                    </div>
                @endforeach
            </div>
        @endif

    @endif

    {{-- MODAL 1: Create Table --}}
    <div x-show="createTableModalOpen"
         x-cloak
         @keydown.escape.window="createTableModalOpen = false"
         class="fixed inset-0 z-50 overflow-y-auto flex items-center justify-center p-4 bg-stone-950/80 backdrop-blur-sm"
         style="display: none;">
        
        <div x-show="createTableModalOpen"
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
                    <span>🪑</span> Tambah Meja Baru
                </h3>
                <button @click="createTableModalOpen = false" type="button" class="text-stone-400 hover:text-stone-700 p-1">✕</button>
            </div>

            <form method="POST" action="{{ route('couple.seating.store', $couple) }}" class="space-y-3.5 text-xs">
                @csrf

                <div>
                    <label class="block font-semibold text-stone-700 mb-1">Nama Meja *</label>
                    <input type="text" name="name" required placeholder="Contoh: Meja VIP 1 / Keluarga Pria / Meja 08"
                           class="w-full text-xs bg-stone-50 border border-stone-200 rounded-xl px-3 py-2.5 focus:bg-white focus:outline-none focus:border-stone-900 transition-colors">
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block font-semibold text-stone-700 mb-1">Kapasitas Kursi *</label>
                        <input type="number" name="capacity" value="8" min="1" max="50" required
                               class="w-full text-xs bg-stone-50 border border-stone-200 rounded-xl px-3 py-2.5 focus:bg-white focus:outline-none focus:border-stone-900 transition-colors">
                    </div>

                    <div>
                        <label class="block font-semibold text-stone-700 mb-1">Bentuk Meja *</label>
                        <select name="shape" class="w-full text-xs bg-stone-50 border border-stone-200 rounded-xl px-3 py-2.5 focus:bg-white focus:outline-none focus:border-stone-900 transition-colors">
                            <option value="round">⚪ Bundar (Round Table)</option>
                            <option value="rectangular">🔲 Persegi Panjang</option>
                            <option value="vip">⭐ Meja VIP Utama</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block font-semibold text-stone-700 mb-1">Zona / Area Lokasi (Opsional)</label>
                    <input type="text" name="location_zone" placeholder="Contoh: Area Depan Panggung / Sayap Barat"
                           class="w-full text-xs bg-stone-50 border border-stone-200 rounded-xl px-3 py-2.5 focus:bg-white focus:outline-none focus:border-stone-900 transition-colors">
                </div>

                <div>
                    <label class="block font-semibold text-stone-700 mb-1">Catatan Tambahan (Opsional)</label>
                    <input type="text" name="notes" placeholder="Catatan khusus untuk usher..."
                           class="w-full text-xs bg-stone-50 border border-stone-200 rounded-xl px-3 py-2.5 focus:bg-white focus:outline-none focus:border-stone-900 transition-colors">
                </div>

                <div class="pt-2 flex items-center justify-end gap-2">
                    <button type="button" @click="createTableModalOpen = false" class="px-4 py-2.5 bg-stone-100 hover:bg-stone-200 text-stone-700 rounded-xl font-semibold transition-colors cursor-pointer">
                        Batal
                    </button>
                    <button type="submit" class="px-5 py-2.5 bg-stone-900 hover:bg-stone-800 text-white rounded-xl font-bold uppercase tracking-wider transition-colors cursor-pointer shadow-2xs">
                        Simpan Meja
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- MODAL 2: Edit Table --}}
    <div x-show="editTableModalOpen"
         x-cloak
         @keydown.escape.window="editTableModalOpen = false"
         class="fixed inset-0 z-50 overflow-y-auto flex items-center justify-center p-4 bg-stone-950/80 backdrop-blur-sm"
         style="display: none;">
        
        <div x-show="editTableModalOpen"
             @click.stop
             class="bg-white rounded-3xl border border-stone-200 shadow-2xl w-full max-w-md overflow-hidden text-left p-6 space-y-4">
            
            <div class="flex items-center justify-between">
                <h3 class="text-base font-bold text-stone-900 flex items-center gap-2">
                    <span>✏️</span> Edit Data Meja
                </h3>
                <button @click="editTableModalOpen = false" type="button" class="text-stone-400 hover:text-stone-700 p-1">✕</button>
            </div>

            <form method="POST" :action="'{{ url('couples/' . $couple->slug . '/seating/tables') }}/' + editingTable.id" class="space-y-3.5 text-xs">
                @csrf
                @method('PUT')

                <div>
                    <label class="block font-semibold text-stone-700 mb-1">Nama Meja *</label>
                    <input type="text" name="name" x-model="editingTable.name" required
                           class="w-full text-xs bg-stone-50 border border-stone-200 rounded-xl px-3 py-2.5 focus:bg-white focus:outline-none focus:border-stone-900 transition-colors">
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block font-semibold text-stone-700 mb-1">Kapasitas Kursi *</label>
                        <input type="number" name="capacity" x-model="editingTable.capacity" min="1" max="50" required
                               class="w-full text-xs bg-stone-50 border border-stone-200 rounded-xl px-3 py-2.5 focus:bg-white focus:outline-none focus:border-stone-900 transition-colors">
                    </div>

                    <div>
                        <label class="block font-semibold text-stone-700 mb-1">Bentuk Meja *</label>
                        <select name="shape" x-model="editingTable.shape" class="w-full text-xs bg-stone-50 border border-stone-200 rounded-xl px-3 py-2.5 focus:bg-white focus:outline-none focus:border-stone-900 transition-colors">
                            <option value="round">⚪ Bundar (Round Table)</option>
                            <option value="rectangular">🔲 Persegi Panjang</option>
                            <option value="vip">⭐ Meja VIP Utama</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block font-semibold text-stone-700 mb-1">Zona / Area Lokasi (Opsional)</label>
                    <input type="text" name="location_zone" x-model="editingTable.location_zone"
                           class="w-full text-xs bg-stone-50 border border-stone-200 rounded-xl px-3 py-2.5 focus:bg-white focus:outline-none focus:border-stone-900 transition-colors">
                </div>

                <div>
                    <label class="block font-semibold text-stone-700 mb-1">Catatan Tambahan (Opsional)</label>
                    <input type="text" name="notes" x-model="editingTable.notes"
                           class="w-full text-xs bg-stone-50 border border-stone-200 rounded-xl px-3 py-2.5 focus:bg-white focus:outline-none focus:border-stone-900 transition-colors">
                </div>

                <div class="pt-2 flex items-center justify-end gap-2">
                    <button type="button" @click="editTableModalOpen = false" class="px-4 py-2.5 bg-stone-100 hover:bg-stone-200 text-stone-700 rounded-xl font-semibold transition-colors cursor-pointer">
                        Batal
                    </button>
                    <button type="submit" class="px-5 py-2.5 bg-stone-900 hover:bg-stone-800 text-white rounded-xl font-bold uppercase tracking-wider transition-colors cursor-pointer shadow-2xs">
                        Perbarui Meja
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- MODAL 3: Assign Guests to Table --}}
    <div x-show="assignGuestsModalOpen"
         x-cloak
         @keydown.escape.window="assignGuestsModalOpen = false"
         class="fixed inset-0 z-50 overflow-y-auto flex items-center justify-center p-4 bg-stone-950/80 backdrop-blur-sm"
         style="display: none;">
        
        <div x-show="assignGuestsModalOpen"
             @click.stop
             class="bg-white rounded-3xl border border-stone-200 shadow-2xl w-full max-w-lg overflow-hidden text-left p-6 space-y-4">
            
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="text-base font-bold text-stone-900 flex items-center gap-2">
                        <span>👥</span> Tempatkan Tamu ke <span x-text="selectedTable?.name"></span>
                    </h3>
                    <p class="text-[11px] text-stone-500">Pilih tamu yang belum memiliki nomor meja untuk dimasukkan ke meja ini.</p>
                </div>
                <button @click="assignGuestsModalOpen = false" type="button" class="text-stone-400 hover:text-stone-700 p-1">✕</button>
            </div>

            @if($unassignedGuests->isEmpty())
                <div class="p-6 text-center bg-stone-50 rounded-2xl text-xs text-stone-500">
                    Semua tamu Anda sudah memiliki nomor meja.
                </div>
            @else
                <form method="POST" :action="'{{ url('couples/' . $couple->slug . '/seating/tables') }}/' + selectedTable?.id + '/assign-guests'" class="space-y-4 text-xs">
                    @csrf

                    <div class="max-h-60 overflow-y-auto border border-stone-200 rounded-2xl p-2 space-y-1.5 divide-y divide-stone-100">
                        @foreach($unassignedGuests as $guest)
                            <label class="flex items-center justify-between p-2 rounded-xl hover:bg-stone-50 cursor-pointer pt-2">
                                <div class="flex items-center gap-2.5">
                                    <input type="checkbox" name="guest_ids[]" value="{{ $guest->id }}" class="rounded text-stone-900 focus:ring-stone-900">
                                    <div>
                                        <span class="font-semibold text-stone-900 block">{{ $guest->name }}</span>
                                        <span class="text-[10px] text-stone-500">{{ $guest->category_label }}</span>
                                    </div>
                                </div>
                                <span class="text-[10px] font-bold px-2 py-0.5 bg-stone-100 text-stone-700 rounded-full">
                                    {{ $guest->party_size }} Pax
                                </span>
                            </label>
                        @endforeach
                    </div>

                    <div class="pt-2 flex items-center justify-end gap-2">
                        <button type="button" @click="assignGuestsModalOpen = false" class="px-4 py-2.5 bg-stone-100 hover:bg-stone-200 text-stone-700 rounded-xl font-semibold transition-colors cursor-pointer">
                            Batal
                        </button>
                        <button type="submit" class="px-5 py-2.5 bg-stone-900 hover:bg-stone-800 text-white rounded-xl font-bold uppercase tracking-wider transition-colors cursor-pointer shadow-2xs">
                            Tempatkan Tamu Terpilih
                        </button>
                    </div>
                </form>
            @endif
        </div>
    </div>

</div>
@endsection
