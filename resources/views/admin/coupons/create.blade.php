@extends('admin.layouts.app')
@section('title', 'Buat Kupon Baru')

@section('content')
<div class="max-w-4xl mx-auto space-y-6" x-data="{
    discountType: '{{ old('discount_type', 'percentage') }}',
    generateCode() {
        const chars = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
        let res = 'PROMO';
        for (let i = 0; i < 4; i++) {
            res += chars.charAt(Math.floor(Math.random() * chars.length));
        }
        document.getElementById('code-input').value = res;
    }
}">

    {{-- Header & Back Action --}}
    <div class="flex items-center justify-between">
        <div>
            <a href="{{ route('admin.coupons.index') }}"
               class="inline-flex items-center gap-1.5 text-xs font-semibold text-stone-500 hover:text-stone-900 transition-colors">
                <span>&larr;</span>
                <span>Kembali ke Daftar Kupon</span>
            </a>
            <h1 class="text-2xl font-bold text-stone-900 tracking-tight mt-1">Buat Kupon Diskon Baru</h1>
        </div>
    </div>

    {{-- Form Card --}}
    <form method="POST" action="{{ route('admin.coupons.store') }}" class="bg-white border border-stone-200 rounded-3xl p-6 sm:p-8 shadow-xs space-y-8">
        @csrf

        {{-- Section 1: Basic Information --}}
        <div class="space-y-4">
            <h2 class="text-sm font-bold text-stone-900 uppercase tracking-wider text-amber-900 border-b border-stone-100 pb-2 flex items-center gap-2">
                <span>🏷️</span>
                <span>1. Identitas &amp; Kode Kupon</span>
            </h2>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                {{-- Coupon Code --}}
                <div class="space-y-1.5">
                    <label class="text-xs font-bold text-stone-700 flex items-center justify-between">
                        <span>Kode Kupon (Wajib &amp; Unik) <span class="text-rose-500">*</span></span>
                        <button type="button" @click="generateCode()" class="text-[10px] text-amber-700 hover:underline font-bold">
                            🎲 Generate Kode Acak
                        </button>
                    </label>
                    <input type="text" name="code" id="code-input" value="{{ old('code') }}" required
                           placeholder="Contoh: HEMAT50 / LAUNCHINGVIP"
                           oninput="this.value = this.value.toUpperCase().replace(/[^A-Z0-9]/g, '')"
                           class="w-full px-3.5 py-2.5 bg-stone-50 border border-stone-200 rounded-xl text-sm font-mono font-bold text-stone-900 focus:bg-white focus:ring-amber-500 focus:border-amber-500 uppercase">
                    @error('code')
                        <p class="text-xs text-rose-500">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Coupon Name --}}
                <div class="space-y-1.5">
                    <label class="text-xs font-bold text-stone-700">Nama Promo / Judul <span class="text-rose-500">*</span></label>
                    <input type="text" name="name" value="{{ old('name') }}" required
                           placeholder="Contoh: Diskon Peluncuran Spesial 50%"
                           class="w-full px-3.5 py-2.5 bg-stone-50 border border-stone-200 rounded-xl text-sm text-stone-900 focus:bg-white focus:ring-amber-500 focus:border-amber-500">
                    @error('name')
                        <p class="text-xs text-rose-500">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            {{-- Description --}}
            <div class="space-y-1.5">
                <label class="text-xs font-bold text-stone-700">Deskripsi / Keterangan Promo (Opsional)</label>
                <textarea name="description" rows="2"
                          placeholder="Jelaskan syarat atau detail promo untuk catatan internal / ringkasan..."
                          class="w-full px-3.5 py-2.5 bg-stone-50 border border-stone-200 rounded-xl text-xs text-stone-900 focus:bg-white focus:ring-amber-500 focus:border-amber-500">{{ old('description') }}</textarea>
                @error('description')
                    <p class="text-xs text-rose-500">{{ $message }}</p>
                @enderror
            </div>
        </div>

        {{-- Section 2: Discount Value & Calculation --}}
        <div class="space-y-4">
            <h2 class="text-sm font-bold text-stone-900 uppercase tracking-wider text-amber-900 border-b border-stone-100 pb-2 flex items-center gap-2">
                <span>💰</span>
                <span>2. Nilai &amp; Tipe Potongan Harga</span>
            </h2>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                {{-- Discount Type --}}
                <div class="space-y-1.5">
                    <label class="text-xs font-bold text-stone-700">Tipe Potongan <span class="text-rose-500">*</span></label>
                    <select name="discount_type" x-model="discountType" required
                            class="w-full px-3.5 py-2.5 bg-stone-50 border border-stone-200 rounded-xl text-xs font-semibold text-stone-900 focus:ring-amber-500 focus:border-amber-500">
                        <option value="percentage">Persentase (%)</option>
                        <option value="fixed">Nominal Tetap (Rp)</option>
                    </select>
                </div>

                {{-- Discount Value --}}
                <div class="space-y-1.5">
                    <label class="text-xs font-bold text-stone-700">
                        <span x-show="discountType === 'percentage'">Besar Persen (%) <span class="text-rose-500">*</span></span>
                        <span x-show="discountType === 'fixed'">Nominal Potongan (Rp) <span class="text-rose-500">*</span></span>
                    </label>
                    <input type="number" name="discount_value" value="{{ old('discount_value', 20) }}" required min="1"
                           placeholder="Contoh: 50 untuk 50% atau 25000"
                           class="w-full px-3.5 py-2.5 bg-stone-50 border border-stone-200 rounded-xl text-sm font-bold text-stone-900 focus:bg-white focus:ring-amber-500 focus:border-amber-500">
                    @error('discount_value')
                        <p class="text-xs text-rose-500">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Max Discount Cap (Only for Percentage) --}}
                <div class="space-y-1.5" x-show="discountType === 'percentage'">
                    <label class="text-xs font-bold text-stone-700">Maksimal Potongan (Rp)</label>
                    <input type="number" name="max_discount_amount" value="{{ old('max_discount_amount') }}" min="1"
                           placeholder="Kosongkan jika tanpa batas maks"
                           class="w-full px-3.5 py-2.5 bg-stone-50 border border-stone-200 rounded-xl text-sm text-stone-900 focus:bg-white focus:ring-amber-500 focus:border-amber-500">
                    <p class="text-[10px] text-stone-400">Contoh: 100000 untuk batas potongan Rp 100.000</p>
                    @error('max_discount_amount')
                        <p class="text-xs text-rose-500">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Min Order Amount --}}
                <div class="space-y-1.5">
                    <label class="text-xs font-bold text-stone-700">Minimal Pembelian (Rp)</label>
                    <input type="number" name="min_order_amount" value="{{ old('min_order_amount', 0) }}" min="0"
                           placeholder="0 = Tanpa minimal pembelian"
                           class="w-full px-3.5 py-2.5 bg-stone-50 border border-stone-200 rounded-xl text-sm text-stone-900 focus:bg-white focus:ring-amber-500 focus:border-amber-500">
                    @error('min_order_amount')
                        <p class="text-xs text-rose-500">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>

        {{-- Section 3: User Targeting & Restrictions --}}
        <div class="space-y-4">
            <h2 class="text-sm font-bold text-stone-900 uppercase tracking-wider text-amber-900 border-b border-stone-100 pb-2 flex items-center gap-2">
                <span>🎯</span>
                <span>3. Sasaran Pengguna, Role, &amp; Paket</span>
            </h2>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                {{-- Target User Types --}}
                <div class="space-y-2">
                    <label class="text-xs font-bold text-stone-700 block">Kriteria Pengguna</label>
                    <div class="space-y-2">
                        <label class="flex items-center gap-2.5 p-3 rounded-xl border border-stone-200 bg-stone-50 hover:bg-white cursor-pointer text-xs transition-colors">
                            <input type="radio" name="target_user_type" value="all" {{ old('target_user_type', 'all') === 'all' ? 'checked' : '' }}
                                   class="text-amber-600 focus:ring-amber-500">
                            <div>
                                <span class="font-bold text-stone-900">Semua Pengguna</span>
                                <p class="text-[11px] text-stone-500">Dapat digunakan oleh user baru maupun lama.</p>
                            </div>
                        </label>

                        <label class="flex items-center gap-2.5 p-3 rounded-xl border border-stone-200 bg-stone-50 hover:bg-white cursor-pointer text-xs transition-colors">
                            <input type="radio" name="target_user_type" value="new_users_only" {{ old('target_user_type') === 'new_users_only' ? 'checked' : '' }}
                                   class="text-amber-600 focus:ring-amber-500">
                            <div>
                                <span class="font-bold text-stone-900">Khusus Pengguna Baru (First Upgrade)</span>
                                <p class="text-[11px] text-stone-500">Hanya untuk akun yang belum pernah upgrade / bayar paket.</p>
                            </div>
                        </label>

                        <label class="flex items-center gap-2.5 p-3 rounded-xl border border-stone-200 bg-stone-50 hover:bg-white cursor-pointer text-xs transition-colors">
                            <input type="radio" name="target_user_type" value="old_users_only" {{ old('target_user_type') === 'old_users_only' ? 'checked' : '' }}
                                   class="text-amber-600 focus:ring-amber-500">
                            <div>
                                <span class="font-bold text-stone-900">Khusus Pengguna Lama (Repeat / Existing)</span>
                                <p class="text-[11px] text-stone-500">Hanya untuk akun lama yang sudah terdaftar sebelumnya.</p>
                            </div>
                        </label>
                    </div>
                </div>

                {{-- Target Roles & Tier Restrictions --}}
                <div class="space-y-4">
                    {{-- Role Targeting --}}
                    <div class="space-y-2">
                        <label class="text-xs font-bold text-stone-700 block">Sasaran Role Pengguna (WO / Vendor / Pasangan)</label>
                        <div class="grid grid-cols-1 gap-1.5 text-xs">
                            @foreach($roles as $roleKey => $roleLabel)
                            <label class="flex items-center gap-2 p-2 rounded-lg bg-stone-50 border border-stone-200 hover:bg-white cursor-pointer">
                                <input type="checkbox" name="target_roles[]" value="{{ $roleKey }}"
                                       {{ in_array($roleKey, old('target_roles', ['couple'])) ? 'checked' : '' }}
                                       class="rounded text-amber-600 focus:ring-amber-500">
                                <span class="font-semibold text-stone-800">{{ $roleLabel }}</span>
                            </label>
                            @endforeach
                        </div>
                    </div>

                    {{-- Plan Tier Restrictions --}}
                    <div class="space-y-2">
                        <label class="text-xs font-bold text-stone-700 block">Batasan Paket (Opsional)</label>
                        <div class="grid grid-cols-3 gap-2 text-xs">
                            @foreach($planTiers as $pt)
                            <label class="flex items-center gap-1.5 p-2 rounded-lg bg-stone-50 border border-stone-200 hover:bg-white cursor-pointer">
                                <input type="checkbox" name="target_plan_tiers[]" value="{{ $pt->code }}"
                                       {{ in_array($pt->code, old('target_plan_tiers', [])) ? 'checked' : '' }}
                                       class="rounded text-amber-600 focus:ring-amber-500">
                                <span class="font-bold text-stone-800">{{ $pt->name }}</span>
                            </label>
                            @endforeach
                        </div>
                        <p class="text-[10px] text-stone-400">Kosongkan semua jika kupon berlaku untuk seluruh paket.</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- Section 4: Quotas & Validity Period --}}
        <div class="space-y-4">
            <h2 class="text-sm font-bold text-stone-900 uppercase tracking-wider text-amber-900 border-b border-stone-100 pb-2 flex items-center gap-2">
                <span>⏱️</span>
                <span>4. Kuota Penggunaan &amp; Masa Berlaku</span>
            </h2>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                {{-- Max Uses Total --}}
                <div class="space-y-1.5">
                    <label class="text-xs font-bold text-stone-700">Total Kuota Kupon</label>
                    <input type="number" name="max_uses_total" value="{{ old('max_uses_total') }}" min="1"
                           placeholder="Kosongkan jika unlimited"
                           class="w-full px-3.5 py-2.5 bg-stone-50 border border-stone-200 rounded-xl text-xs text-stone-900 focus:bg-white focus:ring-amber-500 focus:border-amber-500">
                    <p class="text-[10px] text-stone-400">Jumlah kuota penukaran global.</p>
                </div>

                {{-- Max Uses Per User --}}
                <div class="space-y-1.5">
                    <label class="text-xs font-bold text-stone-700">Maks. per Pengguna <span class="text-rose-500">*</span></label>
                    <input type="number" name="max_uses_per_user" value="{{ old('max_uses_per_user', 1) }}" min="1" required
                           class="w-full px-3.5 py-2.5 bg-stone-50 border border-stone-200 rounded-xl text-xs font-bold text-stone-900 focus:bg-white focus:ring-amber-500 focus:border-amber-500">
                    <p class="text-[10px] text-stone-400">Berapa kali 1 user bisa pakai kupon ini.</p>
                </div>

                {{-- Starts At --}}
                <div class="space-y-1.5">
                    <label class="text-xs font-bold text-stone-700">Mulai Berlaku (Opsional)</label>
                    <input type="datetime-local" name="starts_at" value="{{ old('starts_at') }}"
                           class="w-full px-3.5 py-2.5 bg-stone-50 border border-stone-200 rounded-xl text-xs text-stone-900 focus:bg-white focus:ring-amber-500 focus:border-amber-500">
                </div>

                {{-- Expires At --}}
                <div class="space-y-1.5">
                    <label class="text-xs font-bold text-stone-700">Kedaluwarsa (Opsional)</label>
                    <input type="datetime-local" name="expires_at" value="{{ old('expires_at') }}"
                           class="w-full px-3.5 py-2.5 bg-stone-50 border border-stone-200 rounded-xl text-xs text-stone-900 focus:bg-white focus:ring-amber-500 focus:border-amber-500">
                </div>
            </div>

            {{-- Active Status Switch --}}
            <div class="pt-2">
                <label class="flex items-center gap-3 cursor-pointer select-none">
                    <input type="checkbox" name="is_active" value="1" {{ old('is_active', true) ? 'checked' : '' }}
                           class="rounded text-amber-600 focus:ring-amber-500 h-5 w-5">
                    <div>
                        <span class="text-xs font-bold text-stone-900">Aktifkan Kupon Sekarang</span>
                        <p class="text-[11px] text-stone-500">Kupon dapat langsung digunakan oleh pengguna jika dicentang.</p>
                    </div>
                </label>
            </div>
        </div>

        {{-- Submit Actions --}}
        <div class="flex items-center justify-end gap-3 pt-4 border-t border-stone-100">
            <a href="{{ route('admin.coupons.index') }}"
               class="px-5 py-2.5 bg-stone-100 hover:bg-stone-200 text-stone-700 rounded-xl text-xs font-bold transition-colors">
                Batal
            </a>
            <button type="submit"
                    class="px-6 py-2.5 bg-amber-600 hover:bg-amber-700 text-white rounded-xl text-xs font-bold shadow-md transition-all cursor-pointer">
                Simpan &amp; Terbitkan Kupon
            </button>
        </div>

    </form>
</div>
@endsection
