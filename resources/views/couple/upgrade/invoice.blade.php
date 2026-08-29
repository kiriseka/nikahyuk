@extends('couple.layouts.dashboard')
@section('title', 'Bukti Transaksi / Invoice #' . $order->order_number)

@section('dashboard-content')
<div class="max-w-3xl mx-auto space-y-6">

    {{-- Top Action Bar --}}
    <div class="flex items-center justify-between gap-4">
        <a href="{{ route('couple.upgrade.show', $couple) }}"
           class="inline-flex items-center gap-1.5 text-xs font-semibold text-stone-600 hover:text-stone-900">
            &larr; <span>Kembali ke Pilihan Paket</span>
        </a>

        <button onclick="window.print()"
                class="px-4 py-2 bg-stone-900 hover:bg-stone-800 text-white rounded-xl text-xs font-semibold shadow-xs flex items-center gap-2">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
            </svg>
            <span>Cetak / Simpan PDF</span>
        </button>
    </div>

    {{-- Invoice Card --}}
    <div class="bg-white border border-stone-200/90 rounded-3xl p-6 sm:p-10 shadow-xs space-y-8 print:border-none print:shadow-none">
        
        {{-- Invoice Header --}}
        <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-6 pb-6 border-b border-stone-200">
            <div class="space-y-1">
                <img src="{{ asset('assets/brand/logo.png') }}" alt="{{ $brandSetting->brand_name ?? 'TemanHidup' }}" class="h-9 w-auto object-contain">
                <p class="text-[11px] text-stone-500">{{ $brandSetting->tagline ?? 'Platform Undangan Digital & Manajemen Tamu #1 di Indonesia' }}</p>
                <p class="text-[11px] text-stone-400">{{ $brandSetting->email ?? 'support@temanhidup.id' }} · {{ parse_url($brandSetting->website_url ?? 'https://temanhidup.my.id', PHP_URL_HOST) ?? 'temanhidup.my.id' }}</p>
            </div>

            <div class="text-left sm:text-right space-y-1">
                <span class="px-3 py-1 rounded-full text-xs font-bold border {{ $order->status_badge_color }}">
                    {{ $order->status_label }}
                </span>
                <h2 class="text-sm font-mono font-bold text-stone-900 mt-2">#{{ $order->order_number }}</h2>
                <p class="text-[11px] text-stone-500">Tanggal: {{ $order->created_at->translatedFormat('d F Y, H:i') }} WIB</p>
            </div>
        </div>

        {{-- Billed To & Payment Info --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 text-xs">
            <div class="space-y-1.5">
                <p class="font-bold text-stone-400 uppercase tracking-wider text-[10px]">Diterbitkan Untuk:</p>
                <p class="font-bold text-sm text-stone-900">{{ $couple->bride_name }} &amp; {{ $couple->groom_name }}</p>
                <p class="text-stone-600">Email Akun: {{ $order->user?->email ?: '-' }}</p>
                <p class="text-stone-600">Link Undangan: temanhidup.my.id/{{ $couple->slug }}</p>
            </div>

            <div class="space-y-1.5 sm:text-right">
                <p class="font-bold text-stone-400 uppercase tracking-wider text-[10px]">Informasi Pembayaran:</p>
                <p class="font-semibold text-stone-900">Metode: {{ strtoupper($order->payment_type ?: 'Duitku Payment Gateway') }}</p>
                @if($order->reference)
                    <p class="text-[11px] font-mono text-stone-500">Ref: {{ $order->reference }}</p>
                @endif
                @if($order->paid_at)
                    <p class="text-emerald-700 font-medium">Dibayar pada: {{ $order->paid_at->translatedFormat('d F Y, H:i') }} WIB</p>
                @endif
                <p class="text-stone-500">Status: {{ $order->status_label }}</p>
            </div>
        </div>

        {{-- Pending Sync Banner --}}
        @if($order->isPending())
        <div class="p-4 bg-amber-50 rounded-2xl border border-amber-200 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3 text-xs">
            <div class="space-y-0.5 text-amber-900">
                <p class="font-bold flex items-center gap-1.5">
                    <span>⏳</span>
                    <span>Status Menunggu Pembayaran</span>
                </p>
                <p class="text-[11px] text-amber-800">
                    Jika Anda sudah menyelesaikan pembayaran di Duitku, klik tombol di samping untuk menyinkronkan status secara instan.
                </p>
            </div>
            <form method="POST" action="{{ route('couple.upgrade.order.sync', [$couple, $order]) }}">
                @csrf
                <button type="submit"
                        class="px-4 py-2 bg-amber-600 hover:bg-amber-700 text-white font-bold rounded-xl shadow-xs transition-colors whitespace-nowrap flex items-center gap-1.5 cursor-pointer">
                    <span>🔄 Cek Status Duitku</span>
                </button>
            </form>
        </div>
        @endif

        {{-- Item Table --}}
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead>
                    <tr class="border-b border-stone-200 text-stone-400 uppercase text-[10px] tracking-wider">
                        <th class="py-3 font-semibold">Deskripsi Layanan</th>
                        <th class="py-3 font-semibold text-center">Durasi</th>
                        <th class="py-3 font-semibold text-right">Subtotal</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-100 text-stone-700">
                    <tr>
                        <td class="py-4">
                            <p class="font-bold text-stone-900">Upgrade Lisensi Akun: {{ $order->planTier()?->name ?? ucfirst($order->plan_tier_code) }}</p>
                            <p class="text-[11px] text-stone-500 mt-0.5">
                                {{ $order->planTier()?->description ?? 'Aktivasi seluruh fitur eksklusif paket undangan pernikahan digital.' }}
                            </p>
                        </td>
                        <td class="py-4 text-center text-stone-600">Aktif Selamanya</td>
                        <td class="py-4 text-right font-semibold text-stone-900">{{ $order->amount_formatted }}</td>
                    </tr>
                </tbody>
                <tfoot>
                    <tr class="border-t-2 border-stone-900 text-stone-900 font-bold">
                        <td colspan="2" class="py-4 text-right text-xs">Total Pembayaran:</td>
                        <td class="py-4 text-right text-base text-amber-700">{{ $order->amount_formatted }}</td>
                    </tr>
                </tfoot>
            </table>
        </div>

        {{-- Legal Disclaimer Note --}}
        <div class="p-4 bg-stone-50 rounded-2xl border border-stone-200 text-[11px] text-stone-500 space-y-1">
            <p class="font-bold text-stone-700">Catatan &amp; Keamanan Transaksi:</p>
            <p>
                Bukti transaksi ini diterbitkan secara elektronik oleh sistem {{ $brandSetting->brand_name ?? 'TemanHidup' }} dan sah tanpa tanda tangan basah. Pembayaran Anda diproses secara aman oleh <strong>PT Duitku Cyber Global</strong> dengan lisensi Bank Indonesia.
            </p>
            <p>
                Butuh bantuan seputar faktur ini? Hubungi CS kami di <a href="mailto:{{ $brandSetting->email ?? 'support@temanhidup.id' }}" class="text-amber-700 underline">{{ $brandSetting->email ?? 'support@temanhidup.id' }}</a> dengan mencantumkan nomor order di atas.
            </p>
        </div>

    </div>

</div>
@endsection
