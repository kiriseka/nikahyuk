@extends('couple.layouts.dashboard')
@section('title', isset($giftAccount) ? 'Edit Rekening' : 'Tambah Rekening')

@section('dashboard-content')

<div class="mb-6">
    <a href="{{ route('couple.gift-accounts.index', $couple) }}" class="text-xs text-stone-400 hover:text-stone-700 transition-colors">← Kembali ke Daftar Rekening</a>
    <h1 class="text-2xl sm:text-3xl font-light text-stone-900 mt-2" style="font-family: 'Cormorant Garamond', serif; font-weight: 600;">
        {{ isset($giftAccount) ? 'Edit Data Rekening' : 'Tambah Rekening Baru' }}
    </h1>
</div>

<div class="bg-white border border-stone-200/80 rounded-2xl p-6 sm:p-8 max-w-xl shadow-xs">
    <form method="POST"
          action="{{ isset($giftAccount) ? route('couple.gift-accounts.update', [$couple, $giftAccount]) : route('couple.gift-accounts.store', $couple) }}"
          enctype="multipart/form-data" class="space-y-5">
        @csrf
        @if(isset($giftAccount)) @method('PUT') @endif

        <div>
            <label class="block text-xs font-semibold uppercase tracking-wider text-stone-600 mb-2">Nama Bank / Dompet Digital *</label>
            <input type="text" name="bank_name" id="gift-bank-name" value="{{ old('bank_name', $giftAccount->bank_name ?? '') }}" required
                   placeholder="Contoh: BCA, Mandiri, BRI, QRIS, GoPay, OVO"
                   class="w-full text-xs sm:text-sm bg-stone-50 border border-stone-200 rounded-xl px-3.5 py-2.5 focus:outline-none focus:border-stone-500 transition-colors">
            @error('bank_name') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="block text-xs font-semibold uppercase tracking-wider text-stone-600 mb-2">Nomor Rekening / No HP Akun *</label>
            <input type="text" name="account_number" id="gift-account-number" value="{{ old('account_number', $giftAccount->account_number ?? '') }}" required
                   placeholder="Contoh: 1234567890 atau 08123456789"
                   class="w-full text-xs sm:text-sm bg-stone-50 border border-stone-200 rounded-xl px-3.5 py-2.5 focus:outline-none focus:border-stone-500 transition-colors font-mono">
            @error('account_number') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="block text-xs font-semibold uppercase tracking-wider text-stone-600 mb-2">Nama Pemilik Rekening *</label>
            <input type="text" name="account_name" id="gift-account-name" value="{{ old('account_name', $giftAccount->account_name ?? '') }}" required
                   placeholder="Contoh: Budi Santoso"
                   class="w-full text-xs sm:text-sm bg-stone-50 border border-stone-200 rounded-xl px-3.5 py-2.5 focus:outline-none focus:border-stone-500 transition-colors">
            @error('account_name') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="block text-xs font-semibold uppercase tracking-wider text-stone-600 mb-2">Gambar QR Code / QRIS (Opsional)</label>
            <input type="file" name="qr_code" id="gift-qr-code" accept="image/*"
                   class="w-full text-xs text-stone-500 file:mr-4 file:py-2.5 file:px-4 file:border-0 file:text-xs file:bg-stone-100 file:text-stone-700 file:rounded-lg hover:file:bg-stone-200 cursor-pointer">
            @if(isset($giftAccount) && $giftAccount->qr_code_url)
            <div class="mt-3 flex items-center gap-3">
                <img src="{{ $giftAccount->qr_code_url }}" alt="QR saat ini" class="w-16 h-16 object-contain rounded-lg border border-stone-200 bg-white p-1">
                <span class="text-xs text-stone-400">QR saat ini</span>
            </div>
            @endif
        </div>

        <button type="submit" id="save-gift-account"
                class="w-full py-3 bg-stone-900 text-white rounded-xl text-xs font-semibold uppercase tracking-wider hover:bg-stone-800 transition-colors shadow-xs">
            {{ isset($giftAccount) ? 'Perbarui Rekening' : 'Simpan Rekening' }}
        </button>
    </form>
</div>

@endsection
