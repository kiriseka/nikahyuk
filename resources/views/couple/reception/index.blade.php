@extends('couple.layouts.dashboard')
@section('title', 'Buku Tamu Digital & QR Check-in')

@section('dashboard-content')

<div class="space-y-6">

    {{-- Page Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2">
                <h1 class="text-2xl sm:text-3xl font-light text-stone-900" style="font-family: 'Cormorant Garamond', serif; font-weight: 600;">
                    Buku Tamu Digital &amp; QR Check-in
                </h1>
                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-extrabold uppercase tracking-wider bg-emerald-100 text-emerald-800 border border-emerald-300">
                    Live Hari-H
                </span>
            </div>
            <p class="text-xs sm:text-sm text-stone-500 mt-0.5">
                Pantau kedatangan tamu secara real-time, bagikan link scanner meja penerima tamu, dan kelola distribusi souvenir.
            </p>
        </div>

        <div class="flex items-center gap-2">
            <a href="{{ route('couple.reception.export', $couple) }}"
               class="px-4 py-2.5 bg-white border border-stone-300 text-stone-700 hover:bg-stone-50 rounded-xl text-xs font-semibold flex items-center gap-1.5 transition-colors shadow-2xs">
                <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
                <span>Unduh Rekap CSV / Excel</span>
            </a>

            <a href="{{ route('reception.scanner', $couple) }}"
               target="_blank"
               class="px-5 py-2.5 bg-stone-900 hover:bg-stone-800 text-white rounded-xl text-xs font-bold uppercase tracking-wider flex items-center gap-2 transition-colors shadow-xs">
                <span>📱 Buka Scanner Meja</span>
                <span>&rarr;</span>
            </a>
        </div>
    </div>

    {{-- Live Analytics Stat Grid --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        
        {{-- Card 1: Total Hadir --}}
        <div class="bg-white rounded-2xl p-4 sm:p-5 border border-stone-200/80 shadow-2xs space-y-2">
            <div class="flex items-center justify-between text-xs text-stone-500">
                <span class="font-medium">Tamu Hadir</span>
                <span class="w-2.5 h-2.5 rounded-full bg-emerald-500"></span>
            </div>
            <div class="flex items-baseline gap-2">
                <span class="text-2xl sm:text-3xl font-extrabold text-stone-900">{{ $checkedInCount }}</span>
                <span class="text-xs text-stone-400">/ {{ $totalGuests }} Undangan</span>
            </div>
            <div class="w-full bg-stone-100 rounded-full h-1.5 overflow-hidden">
                <div class="bg-emerald-500 h-1.5 rounded-full transition-all duration-500"
                     style="width: {{ $totalGuests > 0 ? round(($checkedInCount / $totalGuests) * 100) : 0 }}%"></div>
            </div>
            <p class="text-[11px] text-stone-400">
                Persentase Kehadiran: <strong class="text-stone-700">{{ $totalGuests > 0 ? round(($checkedInCount / $totalGuests) * 100) : 0 }}%</strong>
            </p>
        </div>

        {{-- Card 2: Actual Pax --}}
        <div class="bg-white rounded-2xl p-4 sm:p-5 border border-stone-200/80 shadow-2xs space-y-2">
            <div class="flex items-center justify-between text-xs text-stone-500">
                <span class="font-medium">Total Orang di Lokasi</span>
                <span class="text-stone-400">👥</span>
            </div>
            <div class="flex items-baseline gap-2">
                <span class="text-2xl sm:text-3xl font-extrabold text-stone-900">{{ $actualPaxCount }}</span>
                <span class="text-xs text-stone-400">Pax Aktual</span>
            </div>
            <p class="text-[11px] text-stone-400 pt-3">
                Dihitung dari jumlah rombongan tamu saat check-in.
            </p>
        </div>

        {{-- Card 3: VIP Attendance --}}
        <div class="bg-white rounded-2xl p-4 sm:p-5 border border-stone-200/80 shadow-2xs space-y-2">
            <div class="flex items-center justify-between text-xs text-stone-500">
                <span class="font-medium">Tamu Kehormatan VIP</span>
                <span class="text-amber-500 font-bold">⭐</span>
            </div>
            <div class="flex items-baseline gap-2">
                <span class="text-2xl sm:text-3xl font-extrabold text-amber-600">{{ $vipCheckedInCount }}</span>
                <span class="text-xs text-stone-400">/ {{ $vipCount }} VIP</span>
            </div>
            <div class="w-full bg-stone-100 rounded-full h-1.5 overflow-hidden">
                <div class="bg-amber-500 h-1.5 rounded-full transition-all duration-500"
                     style="width: {{ $vipCount > 0 ? round(($vipCheckedInCount / $vipCount) * 100) : 0 }}%"></div>
            </div>
            <p class="text-[11px] text-stone-400">
                {{ $vipCount - $vipCheckedInCount }} Tamu VIP belum tiba.
            </p>
        </div>

        {{-- Card 4: Souvenirs --}}
        <div class="bg-white rounded-2xl p-4 sm:p-5 border border-stone-200/80 shadow-2xs space-y-2">
            <div class="flex items-center justify-between text-xs text-stone-500">
                <span class="font-medium">Distribusi Souvenir</span>
                <span class="text-stone-400">🎁</span>
            </div>
            <div class="flex items-baseline gap-2">
                <span class="text-2xl sm:text-3xl font-extrabold text-stone-900">{{ $souvenirsGiven }}</span>
                <span class="text-xs text-stone-400">Tersalurkan</span>
            </div>
            <p class="text-[11px] text-stone-400 pt-3">
                Sisa Stok: <strong class="text-amber-800 font-bold">{{ $remainingSouvenirs }} pcs</strong> (dari {{ $couple->total_souvenirs_stocked }} stok).
            </p>
        </div>

    </div>

    {{-- Receptionist Sharing & Quick Settings Box --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        
        {{-- Left: Link Scanner & PIN Box (Col 7) --}}
        <div class="lg:col-span-7 bg-gradient-to-br from-stone-900 via-stone-950 to-stone-900 text-white rounded-3xl p-5 sm:p-6 shadow-md border border-stone-800 flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between gap-3 mb-3">
                    <div class="flex items-center gap-2">
                        <span class="text-amber-400 text-base">📲</span>
                        <h2 class="text-sm font-bold uppercase tracking-wider text-amber-200">
                            Akses Meja Penerima Tamu / WO
                        </h2>
                    </div>
                    <span class="text-[10px] px-2.5 py-0.5 rounded-full bg-white/10 text-stone-300">
                        Tanpa Install Aplikasi
                    </span>
                </div>

                <p class="text-xs text-stone-300 leading-relaxed mb-4">
                    Bagikan tautan ini ke tim penerima tamu atau Wedding Organizer untuk membuka scanner kamera HP di meja registrasi.
                </p>

                <div class="p-3 bg-black/40 rounded-2xl border border-stone-800 space-y-2 mb-4">
                    <div class="flex items-center justify-between text-xs">
                        <span class="text-stone-400">Link Scanner:</span>
                        <span class="font-mono text-amber-300 text-[11px] select-all truncate max-w-[200px] sm:max-w-xs">
                            {{ route('reception.auth', $couple) }}
                        </span>
                    </div>
                    <div class="flex items-center justify-between text-xs">
                        <span class="text-stone-400">PIN Resepsionis:</span>
                        <span class="font-mono font-bold text-amber-300 text-sm tracking-widest bg-amber-400/10 px-2 py-0.5 rounded border border-amber-400/20">
                            {{ $couple->reception_pin ?: 'Tanpa PIN' }}
                        </span>
                    </div>
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-2 pt-2">
                <button type="button"
                        onclick="navigator.clipboard.writeText('{{ route('reception.auth', $couple) }}'); alert('Link Scanner berhasil disalin!');"
                        class="px-4 py-2 bg-white/10 hover:bg-white/20 text-white rounded-xl text-xs font-semibold transition-colors cursor-pointer">
                    Salin Link
                </button>

                @php
                    $waText = urlencode("Halo Tim Resepsionis / WO,\nBerikut link Scanner Buku Tamu Digital untuk pernikahan {$couple->bride_name} & {$couple->groom_name}:\n\n🔗 Link: ".route('reception.auth', $couple)."\n🔐 PIN: ".($couple->reception_pin ?: '-')."\n\nBuka link di browser HP saat acara berlangsung.");
                @endphp
                <a href="https://api.whatsapp.com/send?text={{ $waText }}"
                   target="_blank"
                   class="px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-xs font-semibold transition-colors flex items-center gap-1.5 cursor-pointer">
                    <span>Kirim ke WhatsApp WO</span>
                    <span>&rarr;</span>
                </a>
            </div>
        </div>

        {{-- Right: Settings Form (Col 5) --}}
        <div class="lg:col-span-5 bg-white rounded-3xl p-5 sm:p-6 border border-stone-200/80 shadow-2xs">
            <h3 class="text-sm font-bold text-stone-900 mb-3 flex items-center gap-2">
                <span>⚙️</span> Pengaturan Meja Resepsionis
            </h3>

            <form method="POST" action="{{ route('couple.reception.settings.update', $couple) }}" class="space-y-3.5">
                @csrf
                @method('PUT')

                <div>
                    <label class="block text-xs font-semibold text-stone-700 mb-1">
                        PIN Akses Resepsionis (4 - 10 Angka)
                    </label>
                    <input type="text"
                           name="reception_pin"
                           value="{{ old('reception_pin', $couple->reception_pin) }}"
                           placeholder="Contoh: 123456"
                           class="w-full text-xs font-mono bg-stone-50 border border-stone-200 rounded-xl px-3 py-2 focus:bg-white focus:border-stone-900 focus:outline-none transition-colors">
                    <p class="text-[11px] text-stone-400 mt-1">Kosongkan jika tidak ingin menggunakan PIN.</p>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-stone-700 mb-1">
                        Total Stok Souvenir Fisik
                    </label>
                    <input type="number"
                           name="total_souvenirs_stocked"
                           value="{{ old('total_souvenirs_stocked', $couple->total_souvenirs_stocked) }}"
                           min="0"
                           class="w-full text-xs bg-stone-50 border border-stone-200 rounded-xl px-3 py-2 focus:bg-white focus:border-stone-900 focus:outline-none transition-colors">
                </div>

                <div class="space-y-2 pt-1">
                    <label class="flex items-center gap-2 text-xs text-stone-700 cursor-pointer">
                        <input type="checkbox" name="enable_souvenir_tracking" value="1" {{ $couple->enable_souvenir_tracking ? 'checked' : '' }}
                               class="rounded text-stone-900 focus:ring-stone-900">
                        <span>Aktifkan Pelacak Pengambilan Souvenir</span>
                    </label>

                    <label class="flex items-center gap-2 text-xs text-stone-700 cursor-pointer">
                        <input type="checkbox" name="enable_physical_gift_tracking" value="1" {{ $couple->enable_physical_gift_tracking ? 'checked' : '' }}
                               class="rounded text-stone-900 focus:ring-stone-900">
                        <span>Aktifkan Pelacak Amplop / Kado Fisik</span>
                    </label>
                </div>

                <button type="submit"
                        class="w-full py-2.5 bg-stone-900 hover:bg-stone-800 text-white rounded-xl text-xs font-bold uppercase tracking-wider transition-colors shadow-2xs cursor-pointer mt-2">
                    Simpan Pengaturan
                </button>
            </form>
        </div>

    </div>

    {{-- Attendance Log & Guest Table --}}
    <div class="bg-white border border-stone-200/80 rounded-3xl p-5 sm:p-6 shadow-2xs space-y-4">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <h3 class="text-base font-bold text-stone-900">Buku Tamu &amp; Log Kehadiran</h3>
                <p class="text-xs text-stone-500">Daftar kehadiran tamu undangan pada hari acara.</p>
            </div>

            {{-- Filter Form --}}
            <form method="GET" action="{{ route('couple.reception.index', $couple) }}" class="flex flex-wrap items-center gap-2">
                <input type="text"
                       name="search"
                       value="{{ request('search') }}"
                       placeholder="Cari nama / meja..."
                       class="text-xs bg-stone-50 border border-stone-200 rounded-xl px-3 py-2 focus:bg-white focus:outline-none">

                <select name="status" class="text-xs bg-stone-50 border border-stone-200 rounded-xl px-3 py-2 focus:bg-white focus:outline-none">
                    <option value="">Semua Status</option>
                    <option value="checked_in" {{ request('status') === 'checked_in' ? 'selected' : '' }}>Hadir</option>
                    <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Belum Hadir</option>
                </select>

                <select name="category" class="text-xs bg-stone-50 border border-stone-200 rounded-xl px-3 py-2 focus:bg-white focus:outline-none">
                    <option value="">Semua Kategori</option>
                    <option value="vip" {{ request('category') === 'vip' ? 'selected' : '' }}>VIP</option>
                    <option value="family" {{ request('category') === 'family' ? 'selected' : '' }}>Keluarga</option>
                    <option value="close_friends" {{ request('category') === 'close_friends' ? 'selected' : '' }}>Sahabat</option>
                    <option value="regular" {{ request('category') === 'regular' ? 'selected' : '' }}>Reguler</option>
                </select>

                <button type="submit" class="px-3 py-2 bg-stone-900 text-white rounded-xl text-xs font-semibold">
                    Filter
                </button>
            </form>
        </div>

        {{-- Table --}}
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-stone-600">
                <thead class="bg-stone-50 text-[11px] uppercase font-bold text-stone-400 border-y border-stone-100">
                    <tr>
                        <th class="py-3 px-4">Nama Tamu</th>
                        <th class="py-3 px-3">Kategori</th>
                        <th class="py-3 px-3">Meja</th>
                        <th class="py-3 px-3">Undangan</th>
                        <th class="py-3 px-3">Status Hadir</th>
                        <th class="py-3 px-3">Waktu Check-in</th>
                        <th class="py-3 px-3">Pax Aktual</th>
                        <th class="py-3 px-3">Souvenir</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-100">
                    @forelse($guests as $guest)
                        <tr class="hover:bg-stone-50/60 transition-colors">
                            <td class="py-3.5 px-4 font-semibold text-stone-900">
                                {{ $guest->name }}
                                @if($guest->phone)
                                    <span class="block text-[11px] font-mono text-stone-400 font-normal">{{ $guest->phone }}</span>
                                @endif
                            </td>
                            <td class="py-3.5 px-3">
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold border {{ $guest->category_badge_class }}">
                                    {{ $guest->category_label }}
                                </span>
                            </td>
                            <td class="py-3.5 px-3 font-medium text-stone-700">
                                {{ $guest->table_number ?: '-' }}
                            </td>
                            <td class="py-3.5 px-3 text-stone-700">
                                {{ $guest->party_size }} Pax
                            </td>
                            <td class="py-3.5 px-3">
                                @if($guest->isCheckedIn())
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800 border border-emerald-300">
                                        <span>✓</span> Hadir
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[10px] font-medium bg-stone-100 text-stone-500">
                                        Belum Hadir
                                    </span>
                                @endif
                            </td>
                            <td class="py-3.5 px-3 font-mono text-[11px] text-stone-500">
                                {{ $guest->checked_in_at ? $guest->checked_in_at->translatedFormat('d M H:i') : '-' }}
                            </td>
                            <td class="py-3.5 px-3 font-semibold text-stone-800">
                                {{ $guest->actual_pax ?? ($guest->isCheckedIn() ? $guest->party_size : '-') }}
                            </td>
                            <td class="py-3.5 px-3">
                                @if($guest->souvenir_claimed)
                                    <span class="text-emerald-600 font-bold">✓ Sudah</span>
                                @else
                                    <span class="text-stone-400">-</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-8 text-stone-400 text-xs">
                                Tidak ada data tamu yang sesuai dengan filter.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        <div class="pt-3">
            {{ $guests->links() }}
        </div>
    </div>

</div>

@endsection
