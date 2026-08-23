@extends('couple.layouts.dashboard')
@section('title', isset($giftAccount) ? 'Edit Tanda Kasih / Rekening' : 'Tambah Tanda Kasih / Rekening')

@section('dashboard-content')

<div class="mb-6">
    <a href="{{ route('couple.gift-accounts.index', $couple) }}" class="text-xs text-stone-400 hover:text-stone-700 transition-colors">← Kembali ke Daftar Rekening &amp; Hadiah</a>
    <h1 class="text-2xl sm:text-3xl font-light text-stone-900 mt-2" style="font-family: 'Cormorant Garamond', serif; font-weight: 600;">
        {{ isset($giftAccount) ? 'Edit Data Tanda Kasih' : 'Tambah Pilihan Tanda Kasih' }}
    </h1>
    <p class="text-xs sm:text-sm text-stone-500 mt-0.5">Pilih jenis hadiah: transfer rekening bank/e-wallet, QRIS gambar, atau alamat pengiriman kado fisik.</p>
</div>

<div class="bg-white border border-stone-200/80 rounded-2xl p-6 sm:p-8 max-w-2xl shadow-xs"
     x-data="{
        type: @js(old('type', $giftAccount->type ?? 'bank_transfer')),
        qrisLabel: @js(old('bank_name', isset($giftAccount) && $giftAccount->isQris() ? $giftAccount->bank_name : 'QRIS')),
        addressLabel: @js(old('bank_name', isset($giftAccount) && $giftAccount->isAddress() ? $giftAccount->bank_name : 'Alamat Pengiriman Kado')),
        previewUrl: null,

        handleFilePreview(event) {
            const file = event.target.files[0];
            if (file) {
                this.previewUrl = URL.createObjectURL(file);
            }
        }
     }">

    @if ($errors->any())
    <div class="p-4 rounded-xl bg-rose-50 border border-rose-200 text-xs text-rose-700 space-y-1 mb-6">
        <p class="font-bold flex items-center gap-1.5">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
            </svg>
            <span>Mohon periksa isian formulir:</span>
        </p>
        <ul class="list-disc list-inside space-y-0.5 text-[11px] pl-1">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <form method="POST"
          action="{{ isset($giftAccount) ? route('couple.gift-accounts.update', [$couple, $giftAccount]) : route('couple.gift-accounts.store', $couple) }}"
          enctype="multipart/form-data" class="space-y-6">
        @csrf
        @if(isset($giftAccount)) @method('PUT') @endif

        {{-- Type Selection Tabs --}}
        <div>
            <label class="block text-xs font-semibold uppercase tracking-wider text-stone-700 mb-2">Pilih Jenis Tanda Kasih *</label>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-2.5">
                {{-- 1. Bank Transfer --}}
                <label class="p-3.5 rounded-xl border-2 cursor-pointer transition-all flex flex-col justify-between"
                       :class="type === 'bank_transfer' ? 'border-stone-900 bg-stone-900 text-white shadow-xs' : 'border-stone-200 bg-stone-50 hover:bg-stone-100 text-stone-700'">
                    <input type="radio" name="type" value="bank_transfer" x-model="type" class="sr-only">
                    <div class="flex items-center justify-between mb-2">
                        <span class="text-xl">💳</span>
                        <template x-if="type === 'bank_transfer'">
                            <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
                        </template>
                    </div>
                    <div>
                        <p class="font-bold text-xs">Transfer Bank</p>
                        <p class="text-[11px] opacity-75 mt-0.5 leading-snug">BCA, Mandiri, GoPay, OVO, dll.</p>
                    </div>
                </label>

                {{-- 2. QRIS --}}
                <label class="p-3.5 rounded-xl border-2 cursor-pointer transition-all flex flex-col justify-between"
                       :class="type === 'qris' ? 'border-stone-900 bg-stone-900 text-white shadow-xs' : 'border-stone-200 bg-stone-50 hover:bg-stone-100 text-stone-700'">
                    <input type="radio" name="type" value="qris" x-model="type" class="sr-only">
                    <div class="flex items-center justify-between mb-2">
                        <span class="text-xl">📱</span>
                        <template x-if="type === 'qris'">
                            <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
                        </template>
                    </div>
                    <div>
                        <p class="font-bold text-xs">QRIS (Gambar)</p>
                        <p class="text-[11px] opacity-75 mt-0.5 leading-snug">Hanya upload gambar barcode QRIS.</p>
                    </div>
                </label>

                {{-- 3. Physical Address --}}
                <label class="p-3.5 rounded-xl border-2 cursor-pointer transition-all flex flex-col justify-between"
                       :class="type === 'address' ? 'border-stone-900 bg-stone-900 text-white shadow-xs' : 'border-stone-200 bg-stone-50 hover:bg-stone-100 text-stone-700'">
                    <input type="radio" name="type" value="address" x-model="type" class="sr-only">
                    <div class="flex items-center justify-between mb-2">
                        <span class="text-xl">📦</span>
                        <template x-if="type === 'address'">
                            <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
                        </template>
                    </div>
                    <div>
                        <p class="font-bold text-xs">Kirim Kado Fisik</p>
                        <p class="text-[11px] opacity-75 mt-0.5 leading-snug">Alamat pengiriman paket kado.</p>
                    </div>
                </label>
            </div>
        </div>

        <div class="border-t border-stone-100 pt-5 space-y-4">

            {{-- ──────────────── SECTION 1: BANK TRANSFER / E-WALLET ──────────────── --}}
            <template x-if="type === 'bank_transfer'">
                <div class="space-y-4">
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-stone-700 mb-1.5">Nama Bank / Dompet Digital *</label>
                        <input type="text" name="bank_name" id="gift-bank-name"
                               value="{{ old('bank_name', isset($giftAccount) && $giftAccount->isBankTransfer() ? $giftAccount->bank_name : '') }}"
                               placeholder="Contoh: BCA, Mandiri, BRI, GoPay, OVO, ShopeePay"
                               class="w-full text-xs sm:text-sm bg-stone-50 border border-stone-200 rounded-xl px-3.5 py-2.5 focus:bg-white focus:outline-none focus:border-stone-900 transition-colors">
                        @error('bank_name') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-stone-700 mb-1.5">Nomor Rekening / No HP Akun *</label>
                        <input type="text" name="account_number" id="gift-account-number"
                               value="{{ old('account_number', isset($giftAccount) && $giftAccount->isBankTransfer() ? $giftAccount->account_number : '') }}"
                               placeholder="Contoh: 1234567890 atau 08123456789"
                               class="w-full text-xs sm:text-sm bg-stone-50 border border-stone-200 rounded-xl px-3.5 py-2.5 focus:bg-white focus:outline-none focus:border-stone-900 transition-colors font-mono">
                        @error('account_number') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-stone-700 mb-1.5">Nama Pemilik Rekening *</label>
                        <input type="text" name="account_name" id="gift-account-name"
                               value="{{ old('account_name', isset($giftAccount) && $giftAccount->isBankTransfer() ? $giftAccount->account_name : '') }}"
                               placeholder="Contoh: {{ $couple->groom_name }} / {{ $couple->bride_name }}"
                               class="w-full text-xs sm:text-sm bg-stone-50 border border-stone-200 rounded-xl px-3.5 py-2.5 focus:bg-white focus:outline-none focus:border-stone-900 transition-colors">
                        @error('account_name') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-stone-700 mb-1.5">Gambar QR Code Rekening (Opsional)</label>
                        <input type="file" name="qr_code" id="gift-qr-code" accept="image/*"
                               @change="handleFilePreview"
                               class="w-full text-xs text-stone-500 file:mr-4 file:py-2.5 file:px-4 file:border-0 file:text-xs file:bg-stone-100 file:text-stone-700 file:rounded-lg hover:file:bg-stone-200 cursor-pointer">
                        @error('qr_code') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror

                        <div class="mt-3 flex items-center gap-3">
                            <template x-if="previewUrl">
                                <img :src="previewUrl" alt="Preview QR" class="w-16 h-16 object-contain rounded-lg border border-stone-200 bg-white p-1">
                            </template>
                            @if(isset($giftAccount) && $giftAccount->qr_code_url)
                            <template x-if="!previewUrl">
                                <div class="flex items-center gap-3">
                                    <img src="{{ $giftAccount->qr_code_url }}" alt="QR saat ini" class="w-16 h-16 object-contain rounded-lg border border-stone-200 bg-white p-1">
                                    <span class="text-xs text-stone-400">QR tersimpan saat ini</span>
                                </div>
                            </template>
                            @endif
                        </div>
                    </div>
                </div>
            </template>

            {{-- ──────────────── SECTION 2: QRIS (IMAGE ONLY) ──────────────── --}}
            <template x-if="type === 'qris'">
                <div class="space-y-4">
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-stone-700 mb-1.5">Nama / Label QRIS *</label>
                        <input type="text" name="bank_name" id="qris-bank-name"
                               x-model="qrisLabel"
                               placeholder="Contoh: QRIS All Payment / QRIS BCA"
                               class="w-full text-xs sm:text-sm bg-stone-50 border border-stone-200 rounded-xl px-3.5 py-2.5 focus:bg-white focus:outline-none focus:border-stone-900 transition-colors">
                        @error('bank_name') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-stone-700 mb-1.5">Nama Pemilik / Merchant (Opsional)</label>
                        <input type="text" name="account_name" id="qris-account-name"
                               value="{{ old('account_name', isset($giftAccount) && $giftAccount->isQris() ? $giftAccount->account_name : ($couple->bride_name . ' & ' . $couple->groom_name)) }}"
                               placeholder="Contoh: {{ $couple->bride_name }} &amp; {{ $couple->groom_name }}"
                               class="w-full text-xs sm:text-sm bg-stone-50 border border-stone-200 rounded-xl px-3.5 py-2.5 focus:bg-white focus:outline-none focus:border-stone-900 transition-colors">
                        @error('account_name') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-stone-700 mb-1.5">Unggah Gambar QRIS Barcode *</label>
                        <input type="file" name="qr_code" id="qris-file" accept="image/*"
                               @change="handleFilePreview"
                               class="w-full text-xs text-stone-500 file:mr-4 file:py-2.5 file:px-4 file:border-0 file:text-xs file:bg-stone-100 file:text-stone-700 file:rounded-lg hover:file:bg-stone-200 cursor-pointer">
                        <p class="text-[11px] text-stone-400 mt-1">Format: JPG, PNG, WEBP (Maksimal 3MB). Tamu dapat langsung scan atau simpan gambar QRIS ini.</p>
                        @error('qr_code') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror

                        <div class="mt-3 flex items-center gap-3">
                            <template x-if="previewUrl">
                                <div class="flex items-center gap-3">
                                    <img :src="previewUrl" alt="Preview QRIS" class="w-24 h-24 object-contain rounded-xl border border-stone-200 bg-white p-1 shadow-xs">
                                    <span class="text-xs text-emerald-600 font-medium">✓ Gambar QRIS siap disimpan</span>
                                </div>
                            </template>
                            @if(isset($giftAccount) && $giftAccount->qr_code_url)
                            <template x-if="!previewUrl">
                                <div class="flex items-center gap-3">
                                    <img src="{{ $giftAccount->qr_code_url }}" alt="QRIS saat ini" class="w-24 h-24 object-contain rounded-xl border border-stone-200 bg-white p-1 shadow-xs">
                                    <span class="text-xs text-stone-400">QRIS aktif saat ini</span>
                                </div>
                            </template>
                            @endif
                        </div>
                    </div>
                </div>
            </template>

            {{-- ──────────────── SECTION 3: PHYSICAL GIFT ADDRESS ──────────────── --}}
            <template x-if="type === 'address'">
                <div class="space-y-4">
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-stone-700 mb-1.5">Label / Nama Lokasi *</label>
                        <input type="text" name="bank_name" id="address-bank-name"
                               x-model="addressLabel"
                               placeholder="Contoh: Alamat Rumah Mempelai Wanita / Rumah Bersama"
                               class="w-full text-xs sm:text-sm bg-stone-50 border border-stone-200 rounded-xl px-3.5 py-2.5 focus:bg-white focus:outline-none focus:border-stone-900 transition-colors">
                        @error('bank_name') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wider text-stone-700 mb-1.5">Nama Penerima Paket *</label>
                            <input type="text" name="account_name" id="address-recipient-name"
                                   value="{{ old('account_name', isset($giftAccount) && $giftAccount->isAddress() ? $giftAccount->account_name : ($couple->bride_name ?: $couple->groom_name)) }}"
                                   placeholder="Contoh: {{ $couple->bride_name }}"
                                   class="w-full text-xs sm:text-sm bg-stone-50 border border-stone-200 rounded-xl px-3.5 py-2.5 focus:bg-white focus:outline-none focus:border-stone-900 transition-colors">
                            @error('account_name') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wider text-stone-700 mb-1.5">No. Telepon / WhatsApp Penerima</label>
                            <input type="text" name="phone_number" id="address-phone"
                                   value="{{ old('phone_number', isset($giftAccount) && $giftAccount->isAddress() ? $giftAccount->phone_number : '') }}"
                                   placeholder="Contoh: 081234567890"
                                   class="w-full text-xs sm:text-sm bg-stone-50 border border-stone-200 rounded-xl px-3.5 py-2.5 focus:bg-white focus:outline-none focus:border-stone-900 transition-colors font-mono">
                            @error('phone_number') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-stone-700 mb-1.5">Alamat Lengkap Pengiriman *</label>
                        <textarea name="address" id="address-content" rows="3"
                                  placeholder="Contoh: Jl. Anggrek No. 12, RT 02/RW 05, Kel. Kebon Jeruk, Kec. Kebon Jeruk, Jakarta Barat, 11530"
                                  class="w-full text-xs sm:text-sm bg-stone-50 border border-stone-200 rounded-xl px-3.5 py-2.5 focus:bg-white focus:outline-none focus:border-stone-900 transition-colors leading-relaxed resize-none">{{ old('address', isset($giftAccount) && $giftAccount->isAddress() ? $giftAccount->address : '') }}</textarea>
                        <p class="text-[11px] text-stone-400 mt-1">Tamu undangan akan disediakan tombol "Salin Alamat" untuk mempermudah pemesanan kurir / ekspedisi.</p>
                        @error('address') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>
                </div>
            </template>

        </div>

        <button type="submit" id="save-gift-account"
                class="w-full py-3 bg-stone-900 text-white rounded-xl text-xs font-semibold uppercase tracking-wider hover:bg-stone-800 transition-colors shadow-xs cursor-pointer">
            {{ isset($giftAccount) ? 'Perbarui Pilihan Tanda Kasih' : 'Simpan Pilihan Tanda Kasih' }}
        </button>
    </form>
</div>

@endsection
