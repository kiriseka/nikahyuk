@extends('couple.layouts.dashboard')
@section('title', isset($guest) ? 'Edit Tamu' : 'Tambah Tamu')

@section('dashboard-content')

<div class="mb-6">
    <a href="{{ route('couple.guests.index', $couple) }}" class="text-xs text-stone-400 hover:text-stone-700 transition-colors">← Kembali ke Daftar Tamu</a>
    <h1 class="text-2xl sm:text-3xl font-light text-stone-900 mt-2" style="font-family: 'Cormorant Garamond', serif; font-weight: 600;">
        {{ isset($guest) ? 'Edit Data Tamu' : 'Tambah Tamu Baru' }}
    </h1>
</div>

<div class="bg-white border border-stone-200/80 rounded-2xl p-6 sm:p-8 max-w-xl shadow-xs">
    <form method="POST"
          action="{{ isset($guest) ? route('couple.guests.update', [$couple, $guest]) : route('couple.guests.store', $couple) }}"
          class="space-y-5">
        @csrf
        @if(isset($guest))
            @method('PUT')
        @endif

        <div>
            <label class="block text-xs font-semibold uppercase tracking-wider text-stone-600 mb-2">Nama Tamu / Undangan *</label>
            <input type="text" name="name" id="guest-name" value="{{ old('name', $guest->name ?? '') }}" required
                   placeholder="Contoh: Budi Santoso & Pasangan"
                   class="w-full text-xs sm:text-sm bg-stone-50 border border-stone-200 rounded-xl px-3.5 py-2.5 focus:outline-none focus:border-stone-500 transition-colors">
            @error('name') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="block text-xs font-semibold uppercase tracking-wider text-stone-600 mb-2">Nomor WhatsApp (Opsional)</label>
            <input type="text" name="phone" id="guest-phone" value="{{ old('phone', $guest->phone ?? '') }}"
                   placeholder="Contoh: 6281234567890"
                   class="w-full text-xs sm:text-sm bg-stone-50 border border-stone-200 rounded-xl px-3.5 py-2.5 focus:outline-none focus:border-stone-500 transition-colors font-mono">
            <p class="text-[11px] text-stone-400 mt-1">Gunakan kode negara untuk langsung bisa dihubungi via tombol WA (misal: 628...)</p>
            @error('phone') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <div class="flex items-center justify-between mb-2">
                    <label class="block text-xs font-semibold uppercase tracking-wider text-stone-600">Kategori Tamu *</label>
                    @if(!$couple->canUseSegmentation())
                    <span class="text-[10px] text-amber-700 bg-amber-50 border border-amber-200 px-1.5 py-0.5 rounded font-semibold cursor-pointer"
                          @click="$dispatch('open-upsell', { title: '🏷️ Segmentasi Tamu (VIP / Keluarga)', message: 'Fitur pengaturan kategori VIP dan Meja khusus aktif mulai dari <strong>Paket Silver</strong> dan <strong>Gold VIP</strong>.', icon: '🏷️' })">
                        🔒 Silver & Gold
                    </span>
                    @endif
                </div>
                <select name="category" id="guest-category" required
                        class="w-full text-xs sm:text-sm bg-stone-50 border border-stone-200 rounded-xl px-3.5 py-2.5 focus:outline-none focus:border-stone-500 transition-colors">
                    <option value="regular" {{ old('category', $guest->category ?? 'regular') === 'regular' ? 'selected' : '' }}>Tamu Reguler (Umum)</option>
                    <option value="vip" {{ old('category', $guest->category ?? '') === 'vip' ? 'selected' : '' }}>⭐ Tamu VIP / VVIP</option>
                    <option value="family" {{ old('category', $guest->category ?? '') === 'family' ? 'selected' : '' }}>🏡 Keluarga Besar</option>
                    <option value="close_friends" {{ old('category', $guest->category ?? '') === 'close_friends' ? 'selected' : '' }}>✨ Sahabat Dekat / Bestie</option>
                </select>
                @error('category') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
            </div>
            <div>
                <div class="flex items-center justify-between mb-2">
                    <label class="block text-xs font-semibold uppercase tracking-wider text-stone-600">Nomor / Nama Meja (Opsional)</label>
                    @if(!$couple->canUseSegmentation())
                    <span class="text-[10px] text-amber-700 bg-amber-50 border border-amber-200 px-1.5 py-0.5 rounded font-semibold cursor-pointer"
                          @click="$dispatch('open-upsell', { title: '🪑 Manajemen Nomor Meja', message: 'Fitur pengaturan nomor meja tamu aktif mulai dari <strong>Paket Silver</strong> dan <strong>Gold VIP</strong>.', icon: '🪑' })">
                        🔒 Silver & Gold
                    </span>
                    @endif
                </div>
                <input type="text" name="table_number" id="guest-table-number" value="{{ old('table_number', $guest->table_number ?? '') }}"
                       placeholder="Contoh: Meja 04 / VIP-A"
                       class="w-full text-xs sm:text-sm bg-stone-50 border border-stone-200 rounded-xl px-3.5 py-2.5 focus:outline-none focus:border-stone-500 transition-colors">
                @error('table_number') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-stone-600 mb-2">Jumlah Undangan (Pax) *</label>
                <input type="number" name="party_size" id="guest-party-size" value="{{ old('party_size', $guest->party_size ?? 1) }}" required min="1" max="20"
                       class="w-full text-xs sm:text-sm bg-stone-50 border border-stone-200 rounded-xl px-3.5 py-2.5 focus:outline-none focus:border-stone-500 transition-colors">
                @error('party_size') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-stone-600 mb-2">Status Konfirmasi RSVP *</label>
                <select name="rsvp_status" id="guest-rsvp-status"
                        class="w-full text-xs sm:text-sm bg-stone-50 border border-stone-200 rounded-xl px-3.5 py-2.5 focus:outline-none focus:border-stone-500 transition-colors">
                    <option value="pending" {{ old('rsvp_status', $guest->rsvp_status ?? 'pending') === 'pending' ? 'selected' : '' }}>Menunggu Konfirmasi</option>
                    <option value="attending" {{ old('rsvp_status', $guest->rsvp_status ?? '') === 'attending' ? 'selected' : '' }}>Hadir</option>
                    <option value="declined" {{ old('rsvp_status', $guest->rsvp_status ?? '') === 'declined' ? 'selected' : '' }}>Tidak Hadir</option>
                </select>
                @error('rsvp_status') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
            </div>
        </div>

        <div>
            <label class="block text-xs font-semibold uppercase tracking-wider text-stone-600 mb-2">Catatan Makanan / Khusus</label>
            <textarea name="dietary_notes" id="guest-dietary" rows="2"
                      placeholder="Contoh: Vegetarian, Alergi kacang..."
                      class="w-full text-xs sm:text-sm bg-stone-50 border border-stone-200 rounded-xl px-3.5 py-2.5 focus:outline-none focus:border-stone-500 transition-colors resize-none">{{ old('dietary_notes', $guest->dietary_notes ?? '') }}</textarea>
            @error('dietary_notes') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="block text-xs font-semibold uppercase tracking-wider text-stone-600 mb-2">Salam / Catatan Personal (Opsional)</label>
            <textarea name="custom_greeting" id="guest-custom-greeting" rows="2"
                      placeholder="Catatan personal khusus untuk tamu ini saat membuka undangan..."
                      class="w-full text-xs sm:text-sm bg-stone-50 border border-stone-200 rounded-xl px-3.5 py-2.5 focus:outline-none focus:border-stone-500 transition-colors resize-none">{{ old('custom_greeting', $guest->custom_greeting ?? '') }}</textarea>
            @error('custom_greeting') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
        </div>

        <button type="submit" id="save-guest"
                class="w-full py-3 bg-stone-900 text-white rounded-xl text-xs font-semibold uppercase tracking-wider hover:bg-stone-800 transition-colors shadow-xs">
            {{ isset($guest) ? 'Perbarui Data Tamu' : 'Simpan Data Tamu' }}
        </button>
    </form>
</div>

@endsection
