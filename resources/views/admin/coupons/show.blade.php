@extends('admin.layouts.app')
@section('title', 'Riwayat Penggunaan Kupon ' . $coupon->code)

@section('content')
<div class="space-y-6">

    {{-- Header & Back Action --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <a href="{{ route('admin.coupons.index') }}"
               class="inline-flex items-center gap-1.5 text-xs font-semibold text-stone-500 hover:text-stone-900 transition-colors">
                <span>&larr;</span>
                <span>Kembali ke Daftar Kupon</span>
            </a>
            <div class="flex items-center gap-3 mt-1">
                <h1 class="text-2xl font-bold text-stone-900 tracking-tight font-mono">{{ $coupon->code }}</h1>
                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold border {{ $coupon->status_color }}">
                    {{ $coupon->status_label }}
                </span>
            </div>
            <p class="text-xs text-stone-500 mt-0.5">{{ $coupon->name }}</p>
        </div>

        <div class="flex items-center gap-2">
            <a href="{{ route('admin.coupons.edit', $coupon) }}"
               class="px-4 py-2 bg-amber-600 hover:bg-amber-700 text-white rounded-xl text-xs font-bold transition-all shadow-xs">
                Edit Konfigurasi Kupon
            </a>
        </div>
    </div>

    {{-- Details Grid --}}
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
        <div class="bg-white p-4 rounded-2xl border border-stone-200 shadow-xs space-y-1">
            <span class="text-[10px] text-stone-400 font-bold uppercase tracking-wider">Potongan Harga</span>
            <p class="text-lg font-bold text-amber-800">{{ $coupon->discount_label }}</p>
            <p class="text-[11px] text-stone-500">Tipe: {{ $coupon->discount_type === 'percentage' ? 'Persentase' : 'Nominal Tetap' }}</p>
        </div>

        <div class="bg-white p-4 rounded-2xl border border-stone-200 shadow-xs space-y-1">
            <span class="text-[10px] text-stone-400 font-bold uppercase tracking-wider">Penggunaan / Kuota</span>
            <p class="text-lg font-bold text-stone-900 font-mono">{{ $coupon->used_count }} <span class="text-xs font-normal text-stone-400">/ {{ $coupon->max_uses_total ?: '∞' }} Kuota</span></p>
            <p class="text-[11px] text-stone-500">Maks: {{ $coupon->max_uses_per_user }}x per pengguna</p>
        </div>

        <div class="bg-white p-4 rounded-2xl border border-stone-200 shadow-xs space-y-1">
            <span class="text-[10px] text-stone-400 font-bold uppercase tracking-wider">Sasaran Pengguna</span>
            <p class="text-xs font-bold text-stone-800">
                @if($coupon->target_user_type === 'new_users_only')
                    Khusus User Baru
                @elseif($coupon->target_user_type === 'old_users_only')
                    Khusus User Lama
                @else
                    Semua Pengguna
                @endif
            </p>
            <p class="text-[11px] text-stone-500">
                Role: {{ !empty($coupon->target_roles) ? implode(', ', $coupon->target_roles) : 'Semua Role' }}
            </p>
        </div>

        <div class="bg-white p-4 rounded-2xl border border-stone-200 shadow-xs space-y-1">
            <span class="text-[10px] text-stone-400 font-bold uppercase tracking-wider">Masa Berlaku</span>
            <p class="text-xs font-bold {{ $coupon->isExpired() ? 'text-rose-600' : 'text-stone-800' }}">
                {{ $coupon->expires_at ? $coupon->expires_at->translatedFormat('d M Y, H:i') : 'Tanpa Batas' }}
            </p>
            <p class="text-[11px] text-stone-500">Min. Beli: {{ $coupon->min_order_formatted }}</p>
        </div>
    </div>

    {{-- Usages History Table --}}
    <div class="bg-white border border-stone-200 rounded-2xl shadow-xs overflow-hidden space-y-4 p-5">
        <div class="flex items-center justify-between border-b border-stone-100 pb-3">
            <div>
                <h3 class="text-sm font-bold text-stone-900">Riwayat Penukaran &amp; Transaksi ({{ $coupon->usages_count }}x Digunakan)</h3>
                <p class="text-xs text-stone-500">Daftar pasangan dan nomor pesanan yang memanfaatkan kupon ini.</p>
            </div>
        </div>

        @if($usages->isNotEmpty())
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead>
                    <tr class="border-b border-stone-200 text-stone-400 uppercase text-[10px] tracking-wider">
                        <th class="py-2.5 font-bold">No. Faktur Order</th>
                        <th class="py-2.5 font-bold">Pasangan / Pengguna</th>
                        <th class="py-2.5 font-bold">Paket</th>
                        <th class="py-2.5 font-bold">Potongan Diskon</th>
                        <th class="py-2.5 font-bold">Total Akhir Bayar</th>
                        <th class="py-2.5 font-bold">Waktu Penukaran</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-100 text-stone-700">
                    @foreach($usages as $usage)
                    <tr>
                        <td class="py-3 font-mono font-bold text-stone-900">
                            @if($usage->order)
                                <a href="{{ route('couple.upgrade.order', [$usage->couple, $usage->order]) }}" target="_blank" class="hover:text-amber-700 underline">
                                    #{{ $usage->order->order_number }}
                                </a>
                            @else
                                -
                            @endif
                        </td>
                        <td class="py-3">
                            <p class="font-bold text-stone-900">{{ $usage->couple?->bride_name }} &amp; {{ $usage->couple?->groom_name }}</p>
                            <p class="text-[11px] text-stone-400">{{ $usage->user?->email ?? $usage->couple?->user?->email }}</p>
                        </td>
                        <td class="py-3 font-semibold uppercase text-[11px] text-stone-600">
                            {{ $usage->order?->planTier()?->name ?? $usage->order?->plan_tier_code ?? '-' }}
                        </td>
                        <td class="py-3 font-bold text-emerald-700">
                            -Rp {{ number_format($usage->discount_amount, 0, ',', '.') }}
                        </td>
                        <td class="py-3 font-bold text-stone-900 font-mono">
                            Rp {{ number_format($usage->final_amount, 0, ',', '.') }}
                        </td>
                        <td class="py-3 text-[11px] text-stone-500">
                            {{ $usage->used_at ? $usage->used_at->translatedFormat('d M Y, H:i') : $usage->created_at->translatedFormat('d M Y, H:i') }}
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        @if($usages->hasPages())
        <div class="pt-4 border-t border-stone-100">
            {{ $usages->links() }}
        </div>
        @endif
        @else
        <div class="p-8 text-center bg-stone-50 rounded-xl border border-dashed border-stone-200 text-xs text-stone-400">
            Kupon ini belum pernah digunakan pada transaksi pesanan apapun.
        </div>
        @endif
    </div>

</div>
@endsection
