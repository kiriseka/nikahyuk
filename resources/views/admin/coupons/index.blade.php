@extends('admin.layouts.app')
@section('title', 'Manajemen Kupon & Promo')

@section('content')
<div class="space-y-6">

    {{-- Page Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-stone-900 tracking-tight">Kupon &amp; Promo Diskon</h1>
            <p class="text-xs sm:text-sm text-stone-500 mt-1">Kelola voucher promo, diskon persentase/nominal, sasaran pengguna (WO, Vendor, Pasangan), dan batasan kuota.</p>
        </div>

        <a href="{{ route('admin.coupons.create') }}"
           class="inline-flex items-center gap-2 px-4 py-2.5 bg-amber-600 hover:bg-amber-700 text-white rounded-xl text-xs font-bold transition-all shadow-xs cursor-pointer">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
            <span>+ Buat Kupon Baru</span>
        </a>
    </div>

    {{-- Summary Metric Cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white p-5 rounded-2xl border border-stone-200 shadow-xs flex items-center justify-between">
            <div>
                <p class="text-xs text-stone-400 font-medium">Total Kupon</p>
                <p class="text-2xl font-extrabold text-stone-900 mt-1">{{ number_format($totalCoupons) }}</p>
            </div>
            <div class="w-11 h-11 rounded-xl bg-amber-50 text-amber-700 flex items-center justify-center text-xl">
                🏷️
            </div>
        </div>

        <div class="bg-white p-5 rounded-2xl border border-stone-200 shadow-xs flex items-center justify-between">
            <div>
                <p class="text-xs text-stone-400 font-medium">Kupon Aktif</p>
                <p class="text-2xl font-extrabold text-emerald-700 mt-1">{{ number_format($activeCoupons) }}</p>
            </div>
            <div class="w-11 h-11 rounded-xl bg-emerald-50 text-emerald-700 flex items-center justify-center text-xl">
                ✓
            </div>
        </div>

        <div class="bg-white p-5 rounded-2xl border border-stone-200 shadow-xs flex items-center justify-between">
            <div>
                <p class="text-xs text-stone-400 font-medium">Total Penggunaan</p>
                <p class="text-2xl font-extrabold text-blue-700 mt-1">{{ number_format($totalRedemptions) }}<span class="text-xs font-normal text-stone-400">x</span></p>
            </div>
            <div class="w-11 h-11 rounded-xl bg-blue-50 text-blue-700 flex items-center justify-center text-xl">
                🎟️
            </div>
        </div>

        <div class="bg-white p-5 rounded-2xl border border-stone-200 shadow-xs flex items-center justify-between">
            <div>
                <p class="text-xs text-stone-400 font-medium">Total Potongan Diberikan</p>
                <p class="text-xl font-extrabold text-amber-800 mt-1">Rp {{ number_format($totalDiscountGiven, 0, ',', '.') }}</p>
            </div>
            <div class="w-11 h-11 rounded-xl bg-amber-50 text-amber-700 flex items-center justify-center text-xl">
                💰
            </div>
        </div>
    </div>

    {{-- Filter & Search Toolbar --}}
    <div class="bg-white p-4 rounded-2xl border border-stone-200 shadow-xs flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-3 text-xs">
        <form method="GET" action="{{ route('admin.coupons.index') }}" class="flex flex-wrap items-center gap-2 flex-1">
            <div class="relative flex-1 min-w-[200px]">
                <input type="text" name="search" value="{{ request('search') }}"
                       placeholder="Cari kode kupon / nama promo..."
                       class="w-full pl-9 pr-3 py-2 bg-stone-50 border border-stone-200 rounded-xl text-xs text-stone-900 focus:bg-white focus:ring-amber-500 focus:border-amber-500">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 absolute left-3 top-2.5 text-stone-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
            </div>

            <select name="status" onchange="this.form.submit()"
                    class="px-3 py-2 bg-stone-50 border border-stone-200 rounded-xl text-xs text-stone-700 focus:ring-amber-500">
                <option value="all" {{ request('status') === 'all' ? 'selected' : '' }}>Semua Status</option>
                <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Aktif</option>
                <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Nonaktif</option>
                <option value="expired" {{ request('status') === 'expired' ? 'selected' : '' }}>Kedaluwarsa</option>
            </select>

            <select name="type" onchange="this.form.submit()"
                    class="px-3 py-2 bg-stone-50 border border-stone-200 rounded-xl text-xs text-stone-700 focus:ring-amber-500">
                <option value="">Semua Tipe Diskon</option>
                <option value="percentage" {{ request('type') === 'percentage' ? 'selected' : '' }}>Persentase (%)</option>
                <option value="fixed" {{ request('type') === 'fixed' ? 'selected' : '' }}>Nominal Tetap (Rp)</option>
            </select>

            <button type="submit" class="px-3.5 py-2 bg-stone-900 text-white rounded-xl font-semibold hover:bg-stone-800 transition-colors">
                Filter
            </button>

            @if(request()->hasAny(['search', 'status', 'type']))
            <a href="{{ route('admin.coupons.index') }}" class="px-3 py-2 bg-stone-100 text-stone-600 rounded-xl hover:bg-stone-200 transition-colors font-medium">
                Reset
            </a>
            @endif
        </form>
    </div>

    {{-- Coupons Table --}}
    <div class="bg-white border border-stone-200 rounded-2xl shadow-xs overflow-hidden">
        @if($coupons->isNotEmpty())
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead>
                    <tr class="border-b border-stone-200 bg-stone-50/70 text-stone-500 uppercase text-[10px] tracking-wider">
                        <th class="py-3 px-4 font-bold">Kode &amp; Nama Kupon</th>
                        <th class="py-3 px-4 font-bold">Nilai Diskon</th>
                        <th class="py-3 px-4 font-bold">Sasaran Pengguna &amp; Role</th>
                        <th class="py-3 px-4 font-bold">Penggunaan / Kuota</th>
                        <th class="py-3 px-4 font-bold">Masa Berlaku</th>
                        <th class="py-3 px-4 font-bold text-center">Status</th>
                        <th class="py-3 px-4 font-bold text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-100 text-stone-700">
                    @foreach($coupons as $coupon)
                    <tr class="hover:bg-stone-50/50 transition-colors">
                        <td class="py-3.5 px-4">
                            <div class="flex items-center gap-2">
                                <span class="font-mono font-extrabold text-stone-900 bg-stone-100 px-2 py-1 rounded-lg border border-stone-200 text-xs">
                                    {{ $coupon->code }}
                                </span>
                            </div>
                            <p class="font-bold text-stone-800 mt-1 text-xs">{{ $coupon->name }}</p>
                            @if($coupon->description)
                            <p class="text-[11px] text-stone-400 truncate max-w-xs">{{ $coupon->description }}</p>
                            @endif
                        </td>

                        <td class="py-3.5 px-4 font-semibold">
                            <span class="text-amber-800 font-bold">{{ $coupon->discount_label }}</span>
                            @if($coupon->min_order_amount > 0)
                            <p class="text-[10px] text-stone-400 mt-0.5">Min: {{ $coupon->min_order_formatted }}</p>
                            @endif
                        </td>

                        <td class="py-3.5 px-4 space-y-1">
                            <div class="flex flex-wrap gap-1">
                                {{-- User Type Badge --}}
                                @if($coupon->target_user_type === 'new_users_only')
                                <span class="px-2 py-0.5 rounded-md text-[10px] font-bold bg-blue-50 text-blue-800 border border-blue-200">
                                    🌟 User Baru
                                </span>
                                @elseif($coupon->target_user_type === 'old_users_only')
                                <span class="px-2 py-0.5 rounded-md text-[10px] font-bold bg-purple-50 text-purple-800 border border-purple-200">
                                    👥 User Lama
                                </span>
                                @else
                                <span class="px-2 py-0.5 rounded-md text-[10px] font-medium bg-stone-100 text-stone-600">
                                    Semua User
                                </span>
                                @endif

                                {{-- Role Target Badges --}}
                                @if(!empty($coupon->target_roles) && is_array($coupon->target_roles) && !in_array('all', $coupon->target_roles))
                                    @foreach($coupon->target_roles as $r)
                                    <span class="px-1.5 py-0.5 rounded text-[9px] font-bold uppercase tracking-wider bg-amber-50 text-amber-800 border border-amber-200">
                                        {{ $r === 'wo' ? '🏛️ WO' : ($r === 'vendor' ? '🤝 Vendor' : '💍 Couple') }}
                                    </span>
                                    @endforeach
                                @endif
                            </div>

                            {{-- Target Tier Badges --}}
                            @if(!empty($coupon->target_plan_tiers) && is_array($coupon->target_plan_tiers))
                            <p class="text-[10px] text-stone-400">
                                Paket: <strong class="text-stone-600 uppercase">{{ implode(', ', $coupon->target_plan_tiers) }}</strong>
                            </p>
                            @endif
                        </td>

                        <td class="py-3.5 px-4 font-mono">
                            <div class="flex items-center gap-1.5">
                                <span class="font-bold text-stone-900">{{ $coupon->used_count }}</span>
                                <span class="text-stone-400">/</span>
                                <span class="text-stone-500">{{ $coupon->max_uses_total ?: '∞' }}</span>
                            </div>
                            <span class="text-[10px] text-stone-400 block font-sans">Maks. {{ $coupon->max_uses_per_user }}x / user</span>
                        </td>

                        <td class="py-3.5 px-4 text-[11px]">
                            @if($coupon->expires_at)
                                <p class="{{ $coupon->isExpired() ? 'text-rose-600 font-bold' : 'text-stone-600' }}">
                                    Exp: {{ $coupon->expires_at->translatedFormat('d M Y, H:i') }}
                                </p>
                            @else
                                <span class="text-stone-400">Tanpa Batas Waktu</span>
                            @endif

                            @if($coupon->starts_at && $coupon->starts_at->isFuture())
                                <p class="text-amber-600 text-[10px]">Mulai: {{ $coupon->starts_at->translatedFormat('d M Y, H:i') }}</p>
                            @endif
                        </td>

                        <td class="py-3.5 px-4 text-center">
                            <form method="POST" action="{{ route('admin.coupons.toggle-active', $coupon) }}">
                                @csrf
                                <button type="submit"
                                        title="Klik untuk mengubah status aktif"
                                        class="px-2.5 py-1 rounded-full text-[10px] font-bold border transition-all cursor-pointer {{ $coupon->status_color }}">
                                    {{ $coupon->status_label }}
                                </button>
                            </form>
                        </td>

                        <td class="py-3.5 px-4 text-right">
                            <div class="flex items-center justify-end gap-1.5">
                                <a href="{{ route('admin.coupons.show', $coupon) }}"
                                   title="Riwayat Penggunaan"
                                   class="p-1.5 text-stone-500 hover:text-amber-700 hover:bg-stone-100 rounded-lg transition-colors">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                    </svg>
                                </a>

                                <a href="{{ route('admin.coupons.edit', $coupon) }}"
                                   title="Edit Kupon"
                                   class="p-1.5 text-stone-500 hover:text-stone-900 hover:bg-stone-100 rounded-lg transition-colors">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                    </svg>
                                </a>

                                <form method="POST" action="{{ route('admin.coupons.destroy', $coupon) }}"
                                      onsubmit="return confirm('Apakah Anda yakin ingin menghapus kupon {{ $coupon->code }}?');"
                                      class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            title="Hapus Kupon"
                                            class="p-1.5 text-stone-400 hover:text-rose-600 hover:bg-rose-50 rounded-lg transition-colors cursor-pointer">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                        </svg>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if($coupons->hasPages())
        <div class="p-4 border-t border-stone-200">
            {{ $coupons->links() }}
        </div>
        @endif
        @else
        <div class="p-12 text-center text-stone-400 space-y-3">
            <div class="text-4xl">🏷️</div>
            <p class="text-sm font-semibold text-stone-600">Belum ada kupon atau voucher promo.</p>
            <p class="text-xs">Klik tombol di atas untuk membuat kupon diskon baru.</p>
        </div>
        @endif
    </div>

</div>
@endsection
