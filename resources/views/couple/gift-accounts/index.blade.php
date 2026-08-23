@extends('couple.layouts.dashboard')
@section('title', 'Rekening & Hadiah')

@section('dashboard-content')

@php
    $canAdd = $couple->canAddGiftAccount();
    $limit = $couple->gift_accounts_limit;
    $count = $accounts->count();
@endphp

<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
    <div>
        <h1 class="text-2xl sm:text-3xl font-light text-stone-900" style="font-family: 'Cormorant Garamond', serif; font-weight: 600;">
            Rekening &amp; Hadiah Digital
        </h1>
        <p class="text-xs sm:text-sm text-stone-500 mt-0.5">Kelola informasi rekening bank, QRIS, dan alamat pengiriman kado fisik untuk mempermudah tamu mengirim tanda kasih.</p>
    </div>

    @if($canAdd)
    <a href="{{ route('couple.gift-accounts.create', $couple) }}"
       class="w-full sm:w-auto px-4 py-2.5 bg-stone-900 text-white rounded-xl text-xs font-semibold hover:bg-stone-800 transition-colors flex items-center justify-center gap-1.5 shadow-xs">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
        </svg>
        <span>+ Tambah Pilihan Hadiah</span>
    </a>
    @else
    <button type="button"
            @click="$dispatch('open-upsell', {
                title: '👑 Kuota Rekening Hadiah Penuh',
                message: 'Paket akun Anda saat ini (<strong>{{ $couple->plan_label }}</strong>) telah mencapai batas maksimal <strong>{{ $limit }} rekening</strong>.<br><br>Upgrade ke <strong>Paket Silver (4 Rekening)</strong> atau <strong>Gold VIP (Unlimited Rekening)</strong> untuk menambah rekening bank / QRIS tanpa batas!',
                icon: '🎁'
            })"
            class="w-full sm:w-auto px-4 py-2.5 bg-gradient-to-r from-amber-600 to-yellow-600 text-stone-950 font-bold rounded-xl text-xs hover:from-amber-700 hover:to-yellow-700 transition-all flex items-center justify-center gap-1.5 shadow-xs cursor-pointer">
        <span>🔒 Tambah Rekening (Kuota Penuh)</span>
    </button>
    @endif
</div>

{{-- Quota Usage Pill / Notice --}}
<div class="mb-6 p-4 rounded-2xl border flex flex-col sm:flex-row sm:items-center justify-between gap-3 {{ !$canAdd ? 'bg-amber-50/70 border-amber-200 text-amber-900' : 'bg-stone-50 border-stone-200/80 text-stone-700' }}">
    <div class="flex items-center gap-2.5 text-xs">
        <span class="text-base">{{ !$canAdd ? '⚠️' : '📊' }}</span>
        <div>
            <span class="font-bold">Status Kuota:</span>
            <span>{{ $count }} dari {{ $limit ? $limit . ' Rekening' : 'Unlimited' }} digunakan (Paket {{ $couple->plan_label }})</span>
        </div>
    </div>

    @if(!$canAdd)
    <a href="{{ route('couple.upgrade.show', $couple) }}"
       class="inline-flex items-center gap-1 text-xs font-bold text-amber-800 hover:text-amber-950 underline shrink-0">
        <span>Upgrade Paket Rekening Unlimited</span> &rarr;
    </a>
    @endif
</div>

@if($accounts->isNotEmpty())
<div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
    @foreach($accounts as $account)
    <div class="bg-white border border-stone-200/80 rounded-2xl p-5 sm:p-6 shadow-xs flex flex-col justify-between space-y-4">
        
        {{-- Card Header & Body --}}
        <div>
            <div class="flex items-start justify-between gap-3 mb-3">
                <div class="flex items-center gap-2">
                    <span class="text-base">{{ $account->type_icon }}</span>
                    <span class="inline-block px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider bg-stone-100 text-stone-700">
                        {{ $account->type_label }}
                    </span>
                </div>
                <span class="text-xs font-semibold text-stone-900">{{ $account->bank_name }}</span>
            </div>

            {{-- 1. QRIS Display --}}
            @if($account->isQris())
            <div class="flex items-center gap-4 bg-stone-50 p-3.5 rounded-xl border border-stone-100">
                @if($account->qr_code_url)
                <img src="{{ $account->qr_code_url }}" alt="QRIS {{ $account->bank_name }}"
                     class="w-20 h-20 sm:w-24 sm:h-24 object-contain rounded-xl border border-stone-200 p-1 bg-white shrink-0 shadow-2xs">
                @endif
                <div class="min-w-0 flex-1">
                    <p class="text-xs font-bold text-stone-800">{{ $account->bank_name }}</p>
                    @if($account->account_name)
                    <p class="text-[11px] text-stone-500 mt-0.5">a.n. {{ $account->account_name }}</p>
                    @endif
                    <p class="text-[11px] text-emerald-600 mt-2 font-medium">✓ Siap di-scan oleh tamu</p>
                </div>
            </div>

            {{-- 2. Physical Gift Address Display --}}
            @elseif($account->isAddress())
            <div class="bg-stone-50 p-3.5 rounded-xl border border-stone-100 space-y-1.5">
                <p class="text-xs font-bold text-stone-800 flex items-center gap-1.5">
                    <span>Penerima:</span>
                    <span>{{ $account->account_name }}</span>
                </p>
                @if($account->phone_number)
                <p class="text-[11px] text-stone-500 font-mono">
                    📞 {{ $account->phone_number }}
                </p>
                @endif
                <p class="text-xs text-stone-600 leading-relaxed pt-1 border-t border-stone-200/60 break-words">
                    📍 {{ $account->address }}
                </p>
            </div>

            {{-- 3. Bank Transfer Display --}}
            @else
            <div class="flex items-start gap-3.5 bg-stone-50 p-3.5 rounded-xl border border-stone-100">
                @if($account->qr_code_url)
                <img src="{{ $account->qr_code_url }}" alt="QR {{ $account->bank_name }}"
                     class="w-14 h-14 object-contain rounded-lg border border-stone-200 p-1 bg-white shrink-0 shadow-2xs">
                @endif
                <div class="min-w-0 flex-1">
                    <p class="font-mono text-base font-bold text-stone-900 tracking-wide select-all">
                        {{ $account->account_number }}
                    </p>
                    <p class="text-xs text-stone-500 mt-0.5 truncate">
                        a.n. <strong class="text-stone-800 font-medium">{{ $account->account_name }}</strong>
                    </p>
                </div>
            </div>
            @endif
        </div>

        {{-- Card Footer & Actions --}}
        <div class="flex items-center justify-between pt-3 border-t border-stone-100">
            @if($account->isAddress())
            <button onclick="navigator.clipboard.writeText('{{ addslashes($account->account_name . "\n" . ($account->phone_number ? $account->phone_number . "\n" : '') . $account->address) }}').then(() => { this.textContent = '✓ Alamat Disalin'; setTimeout(() => this.textContent = 'Salin Alamat', 2000); })"
                    class="text-xs font-semibold px-3 py-1.5 rounded-lg bg-stone-100 text-stone-700 hover:bg-stone-200 transition-colors cursor-pointer">
                Salin Alamat
            </button>
            @elseif($account->isQris())
            <a href="{{ $account->qr_code_url }}" target="_blank"
               class="text-xs font-semibold px-3 py-1.5 rounded-lg bg-stone-100 text-stone-700 hover:bg-stone-200 transition-colors">
                Buka Gambar QRIS ↗
            </a>
            @else
            <button onclick="navigator.clipboard.writeText('{{ $account->account_number }}').then(() => { this.textContent = '✓ Disalin'; setTimeout(() => this.textContent = 'Salin Nomor', 2000); })"
                    class="text-xs font-semibold px-3 py-1.5 rounded-lg bg-stone-100 text-stone-700 hover:bg-stone-200 transition-colors cursor-pointer">
                Salin Nomor Rekening
            </button>
            @endif

            <div class="flex items-center gap-3">
                <a href="{{ route('couple.gift-accounts.edit', [$couple, $account]) }}"
                   class="text-xs font-medium text-stone-500 hover:text-stone-900">
                    Edit
                </a>
                <form method="POST" action="{{ route('couple.gift-accounts.destroy', [$couple, $account]) }}"
                      onsubmit="return confirm('Hapus {{ addslashes($account->bank_name) }}?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="text-xs font-medium text-red-500 hover:text-red-700 cursor-pointer">
                        Hapus
                    </button>
                </form>
            </div>
        </div>
    </div>
    @endforeach
</div>
@else
<div class="bg-white rounded-2xl border border-stone-200/80 p-8 sm:p-12 text-center text-stone-500 shadow-xs">
    <div class="w-12 h-12 rounded-full bg-stone-100 text-stone-400 flex items-center justify-center mx-auto mb-3 text-xl">
        🎁
    </div>
    <h3 class="text-base font-semibold text-stone-800">Belum Ada Rekening atau Hadiah</h3>
    <p class="text-xs text-stone-400 max-w-sm mx-auto mt-1 mb-6">
        Tambahkan rekening bank (BCA, Mandiri), QRIS gambar, atau alamat pengiriman kado fisik agar tamu dapat mengirimkan tanda kasih.
    </p>
    <a href="{{ route('couple.gift-accounts.create', $couple) }}"
       class="inline-block px-5 py-2.5 bg-stone-900 text-white rounded-xl text-xs font-semibold hover:bg-stone-800 transition-colors shadow-xs">
        + Tambah Pilihan Hadiah
    </a>
</div>
@endif

@endsection
