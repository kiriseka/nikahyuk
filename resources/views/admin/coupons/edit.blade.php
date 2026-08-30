@extends('admin.layouts.app')
@section('title', 'Edit Kupon ' . $coupon->code)

@section('content')
<div class="max-w-4xl mx-auto space-y-6" x-data="{
    discountType: '{{ old('discount_type', $coupon->discount_type) }}'
}">

    {{-- Header & Back Action --}}
    <div class="flex items-center justify-between">
        <div>
            <a href="{{ route('admin.coupons.index') }}"
               class="inline-flex items-center gap-1.5 text-xs font-semibold text-stone-500 hover:text-stone-900 transition-colors">
                <span>&larr;</span>
                <span>Kembali ke Daftar Kupon</span>
            </a>
            <h1 class="text-2xl font-bold text-stone-900 tracking-tight mt-1">Edit Kupon: {{ $coupon->code }}</h1>
        </div>

        <a href="{{ route('admin.coupons.show', $coupon) }}"
           class="px-4 py-2 bg-stone-100 hover:bg-stone-200 text-stone-800 rounded-xl text-xs font-bold transition-colors">
            Riwayat Penggunaan ({{ $coupon->used_count }}x) &rarr;
        </a>
    </div>

    {{-- Form Card --}}
    <form method="POST" action="{{ route('admin.coupons.update', $coupon) }}" class="bg-white border border-stone-200 rounded-3xl p-6 sm:p-8 shadow-xs space-y-8">
        @csrf
        @method('PUT')

        {{-- Section 1: Basic Information --}}
        <div class="space-y-4">
            <h2 class="text-sm font-bold text-stone-900 uppercase tracking-wider text-amber-900 border-b border-stone-100 pb-2 flex items-center gap-2">
                <span>🏷️</span>
                <span>1. Identitas &amp; Kode Kupon</span>
            </h2>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                {{-- Coupon Code --}}
                <div class="space-y-1.5">
                    <label class="text-xs font-bold text-stone-700">Kode Kupon <span class="text-rose-500">*</span></label>
                    <input type="text" name="code" value="{{ old('code', $coupon->code) }}" required
                           oninput="this.value = this.value.toUpperCase().replace(/[^A-Z0-9]/g, '')"
                           class="w-full px-3.5 py-2.5 bg-stone-50 border border-stone-200 rounded-xl text-sm font-mono font-bold text-stone-900 focus:bg-white focus:ring-amber-500 focus:border-amber-500 uppercase">
                    @error('code')
                        <p class="text-xs text-rose-500">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Coupon Name --}}
                <div class="space-y-1.5">
                    <label class="text-xs font-bold text-stone-700">Nama Promo / Judul <span class="text-rose-500">*</span></label>
                    <input type="text" name="name" value="{{ old('name', $coupon->name) }}" required
                           class="w-full px-3.5 py-2.5 bg-stone-50 border border-stone-200 rounded-xl text-sm text-stone-900 focus:bg-white focus:ring-amber-500 focus:border-amber-500">
                    @error('name')
                        <p class="text-xs text-rose-500">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            {{-- Description --}}
            <div class="space-y-1.5">
                <label class="text-xs font-bold text-stone-700">Deskripsi / Keterangan Promo</label>
                <textarea name="description" rows="2"
                          class="w-full px-3.5 py-2.5 bg-stone-50 border border-stone-200 rounded-xl text-xs text-stone-900 focus:bg-white focus:ring-amber-500 focus:border-amber-500">{{ old('description', $coupon->description) }}</textarea>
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
                    <input type="number" name="discount_value" value="{{ old('discount_value', $coupon->discount_value) }}" required min="1"
                           class="w-full px-3.5 py-2.5 bg-stone-50 border border-stone-200 rounded-xl text-sm font-bold text-stone-900 focus:bg-white focus:ring-amber-500 focus:border-amber-500">
                    @error('discount_value')
                        <p class="text-xs text-rose-500">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Max Discount Cap (Only for Percentage) --}}
                <div class="space-y-1.5" x-show="discountType === 'percentage'">
                    <label class="text-xs font-bold text-stone-700">Maksimal Potongan (Rp)</label>
                    <input type="number" name="max_discount_amount" value="{{ old('max_discount_amount', $coupon->max_discount_amount) }}" min="1"
                           placeholder="Kosongkan jika tanpa batas maks"
                           class="w-full px-3.5 py-2.5 bg-stone-50 border border-stone-200 rounded-xl text-sm text-stone-900 focus:bg-white focus:ring-amber-500 focus:border-amber-500">
                    @error('max_discount_amount')
                        <p class="text-xs text-rose-500">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Min Order Amount --}}
                <div class="space-y-1.5">
                    <label class="text-xs font-bold text-stone-700">Minimal Pembelian (Rp)</label>
                    <input type="number" name="min_order_amount" value="{{ old('min_order_amount', $coupon->min_order_amount) }}" min="0"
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
                            <input type="radio" name="target_user_type" value="all" {{ old('target_user_type', $coupon->target_user_type) === 'all' ? 'checked' : '' }}
                                   class="text-amber-600 focus:ring-amber-500">
                            <div>
                                <span class="font-bold text-stone-900">Semua Pengguna</span>
                                <p class="text-[11px] text-stone-500">Dapat digunakan oleh user baru maupun lama.</p>
                            </div>
                        </label>

                        <label class="flex items-center gap-2.5 p-3 rounded-xl border border-stone-200 bg-stone-50 hover:bg-white cursor-pointer text-xs transition-colors">
                            <input type="radio" name="target_user_type" value="new_users_only" {{ old('target_user_type', $coupon->target_user_type) === 'new_users_only' ? 'checked' : '' }}
                                   class="text-amber-600 focus:ring-amber-500">
                            <div>
                                <span class="font-bold text-stone-900">Khusus Pengguna Baru (First Upgrade)</span>
                                <p class="text-[11px] text-stone-500">Hanya untuk akun yang belum pernah upgrade / bayar paket.</p>
                            </div>
                        </label>

                        <label class="flex items-center gap-2.5 p-3 rounded-xl border border-stone-200 bg-stone-50 hover:bg-white cursor-pointer text-xs transition-colors">
                            <input type="radio" name="target_user_type" value="old_users_only" {{ old('target_user_type', $coupon->target_user_type) === 'old_users_only' ? 'checked' : '' }}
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
                        @php
                            $savedRoles = $coupon->target_roles ?? ['couple'];
                        @endphp
                        <div class="grid grid-cols-1 gap-1.5 text-xs">
                            @foreach($roles as $roleKey => $roleLabel)
                            <label class="flex items-center gap-2 p-2 rounded-lg bg-stone-50 border border-stone-200 hover:bg-white cursor-pointer">
                                <input type="checkbox" name="target_roles[]" value="{{ $roleKey }}"
                                       {{ in_array($roleKey, old('target_roles', $savedRoles)) ? 'checked' : '' }}
                                       class="rounded text-amber-600 focus:ring-amber-500">
                                <span class="font-semibold text-stone-800">{{ $roleLabel }}</span>
                            </label>
                            @endforeach
                        </div>
                    </div>

                    {{-- Plan Tier Restrictions --}}
                    <div class="space-y-2">
                        <label class="text-xs font-bold text-stone-700 block">Batasan Paket</label>
                        @php
                            $savedTiers = $coupon->target_plan_tiers ?? [];
                        @endphp
                        <div class="grid grid-cols-3 gap-2 text-xs">
                            @foreach($planTiers as $pt)
                            <label class="flex items-center gap-1.5 p-2 rounded-lg bg-stone-50 border border-stone-200 hover:bg-white cursor-pointer">
                                <input type="checkbox" name="target_plan_tiers[]" value="{{ $pt->code }}"
                                       {{ in_array($pt->code, old('target_plan_tiers', $savedTiers)) ? 'checked' : '' }}
                                       class="rounded text-amber-600 focus:ring-amber-500">
                                <span class="font-bold text-stone-800">{{ $pt->name }}</span>
                            </label>
                            @endforeach
                        </div>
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
                    <input type="number" name="max_uses_total" value="{{ old('max_uses_total', $coupon->max_uses_total) }}" min="1"
                           placeholder="Kosongkan jika unlimited"
                           class="w-full px-3.5 py-2.5 bg-stone-50 border border-stone-200 rounded-xl text-xs text-stone-900 focus:bg-white focus:ring-amber-500 focus:border-amber-500">
                </div>

                {{-- Max Uses Per User --}}
                <div class="space-y-1.5">
                    <label class="text-xs font-bold text-stone-700">Maks. per Pengguna <span class="text-rose-500">*</span></label>
                    <input type="number" name="max_uses_per_user" value="{{ old('max_uses_per_user', $coupon->max_uses_per_user) }}" min="1" required
                           class="w-full px-3.5 py-2.5 bg-stone-50 border border-stone-200 rounded-xl text-xs font-bold text-stone-900 focus:bg-white focus:ring-amber-500 focus:border-amber-500">
                </div>

                {{-- Starts At --}}
                <div class="space-y-1.5">
                    <label class="text-xs font-bold text-stone-700">Mulai Berlaku</label>
                    <input type="datetime-local" name="starts_at"
                           value="{{ old('starts_at', $coupon->starts_at?->format('Y-m-d\TH:i')) }}"
                           class="w-full px-3.5 py-2.5 bg-stone-50 border border-stone-200 rounded-xl text-xs text-stone-900 focus:bg-white focus:ring-amber-500 focus:border-amber-500">
                </div>

                {{-- Expires At --}}
                <div class="space-y-1.5">
                    <label class="text-xs font-bold text-stone-700">Kedaluwarsa</label>
                    <input type="datetime-local" name="expires_at"
                           value="{{ old('expires_at', $coupon->expires_at?->format('Y-m-d\TH:i')) }}"
                           class="w-full px-3.5 py-2.5 bg-stone-50 border border-stone-200 rounded-xl text-xs text-stone-900 focus:bg-white focus:ring-amber-500 focus:border-amber-500">
                </div>
            </div>

            {{-- Active Status Switch --}}
            <div class="pt-2">
                <label class="flex items-center gap-3 cursor-pointer select-none">
                    <input type="checkbox" name="is_active" value="1" {{ old('is_active', $coupon->is_active) ? 'checked' : '' }}
                           class="rounded text-amber-600 focus:ring-amber-500 h-5 w-5">
                    <div>
                        <span class="text-xs font-bold text-stone-900">Kupon Aktif</span>
                        <p class="text-[11px] text-stone-500">Kupon dapat digunakan oleh pengguna selama dicentang.</p>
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
                Simpan Perubahan
            </button>
        </div>

    </form>
</div>
@endsection
