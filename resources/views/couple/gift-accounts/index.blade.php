@extends('couple.layouts.dashboard')
@section('title', 'Rekening & Hadiah')

@section('dashboard-content')

<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
    <div>
        <h1 class="text-2xl sm:text-3xl font-light text-stone-900" style="font-family: 'Cormorant Garamond', serif; font-weight: 600;">
            Rekening & Hadiah Digital
        </h1>
        <p class="text-xs sm:text-sm text-stone-500 mt-0.5">Informasi nomor rekening bank atau dompet digital (e-wallet) untuk mempermudah tamu mengirim tanda kasih.</p>
    </div>
    <a href="{{ route('couple.gift-accounts.create', $couple) }}"
       class="w-full sm:w-auto px-4 py-2.5 bg-stone-900 text-white rounded-xl text-xs font-semibold hover:bg-stone-800 transition-colors flex items-center justify-center gap-1.5 shadow-xs">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
        </svg>
        <span>+ Tambah Rekening</span>
    </a>
</div>

@if($accounts->isNotEmpty())
<div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
    @foreach($accounts as $account)
    <div class="bg-white border border-stone-200/80 rounded-2xl p-5 sm:p-6 shadow-xs flex flex-col justify-between space-y-4">
        <div class="flex items-start gap-4">
            @if($account->qr_code_url)
            <img src="{{ $account->qr_code_url }}" alt="QR {{ $account->bank_name }}"
                 class="w-16 h-16 sm:w-20 sm:h-20 object-contain rounded-xl border border-stone-200 p-1 bg-white shrink-0">
            @else
            <div class="w-12 h-12 rounded-xl bg-stone-100 text-stone-500 flex items-center justify-center font-bold text-sm shrink-0">
                💳
            </div>
            @endif

            <div class="min-w-0 flex-1">
                <span class="inline-block px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider bg-stone-100 text-stone-600 mb-1">
                    {{ $account->bank_name }}
                </span>
                <p class="font-mono text-base sm:text-lg font-bold text-stone-900 truncate">
                    {{ $account->account_number }}
                </p>
                <p class="text-xs text-stone-500 mt-0.5 truncate">
                    a.n. {{ $account->account_name }}
                </p>
            </div>
        </div>

        <div class="flex items-center justify-between pt-3 border-t border-stone-100">
            <button onclick="navigator.clipboard.writeText('{{ $account->account_number }}').then(() => { this.textContent = '✓ Disalin'; setTimeout(() => this.textContent = 'Salin Nomor', 2000); })"
                    class="text-xs font-medium px-3 py-1.5 rounded-lg bg-stone-100 text-stone-700 hover:bg-stone-200 transition-colors">
                Salin Nomor
            </button>

            <div class="flex items-center gap-3">
                <a href="{{ route('couple.gift-accounts.edit', [$couple, $account]) }}"
                   class="text-xs font-medium text-stone-500 hover:text-stone-900">
                    Edit
                </a>
                <form method="POST" action="{{ route('couple.gift-accounts.destroy', [$couple, $account]) }}"
                      onsubmit="return confirm('Hapus rekening {{ addslashes($account->bank_name) }}?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="text-xs font-medium text-red-500 hover:text-red-700">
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
    <h3 class="text-base font-semibold text-stone-800">Belum Ada Rekening Ditambahkan</h3>
    <p class="text-xs text-stone-400 max-w-sm mx-auto mt-1 mb-6">
        Tambahkan rekening bank atau e-wallet (BCA, Mandiri, BRI, QRIS, GoPay, OVO) untuk menerima tanda kasih dari tamu undangan.
    </p>
    <a href="{{ route('couple.gift-accounts.create', $couple) }}"
       class="inline-block px-5 py-2.5 bg-stone-900 text-white rounded-xl text-xs font-semibold hover:bg-stone-800 transition-colors">
        + Tambah Rekening Pertama
    </a>
</div>
@endif

@endsection
