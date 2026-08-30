@extends('couple.layouts.dashboard')
@section('title', 'Faktur Tagihan #' . $order->order_number)

@section('dashboard-content')
<div class="max-w-3xl mx-auto space-y-6" x-data="{
    copiedVa: false,
    copiedAmount: false,
    activeAccordion: 0,
    copyToClipboard(text, type) {
        if (!text) return;
        navigator.clipboard.writeText(text).then(() => {
            if (type === 'va') {
                this.copiedVa = true;
                setTimeout(() => { this.copiedVa = false; }, 2500);
            } else if (type === 'amount') {
                this.copiedAmount = true;
                setTimeout(() => { this.copiedAmount = false; }, 2500);
            }
        });
    }
}">

    {{-- Breadcrumb & Back Action --}}
    <div class="flex items-center justify-between">
        <a href="{{ route('couple.upgrade.show', $couple) }}"
           class="inline-flex items-center gap-1.5 text-xs font-semibold text-stone-500 hover:text-stone-900 transition-colors">
            <span>&larr;</span>
            <span>Kembali ke Pilihan Paket</span>
        </a>

        <div class="flex items-center gap-2">
            <button type="button" onclick="window.print()"
                    class="px-3 py-1.5 bg-white border border-stone-200 hover:bg-stone-50 text-stone-700 text-xs font-medium rounded-xl shadow-2xs transition-colors cursor-pointer">
                🖨️ Cetak Faktur
            </button>
        </div>
    </div>

    {{-- Main Invoice Box --}}
    <div class="bg-white border border-stone-200 rounded-3xl p-6 sm:p-10 shadow-xs space-y-8">
        
        {{-- Invoice Header --}}
        <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 border-b border-stone-100 pb-6">
            <div class="space-y-1">
                <div class="flex items-center gap-2.5">
                    <img src="{{ asset('assets/brand/logo.png') }}" alt="{{ $brandSetting->brand_name ?? 'TemanHidup' }}" class="h-8 w-auto object-contain">
                    <span class="text-xs font-bold text-stone-400">FAKTUR ELEKTRONIK</span>
                </div>
                <h1 class="text-xl sm:text-2xl font-bold text-stone-900 font-mono">
                    #{{ $order->order_number }}
                </h1>
            </div>

            <div class="sm:text-right space-y-1">
                <span class="px-3 py-1 rounded-full text-xs font-bold border {{ $order->status_badge_color }}">
                    {{ $order->status_label }}
                </span>
                <p class="text-[11px] text-stone-400">Dibuat: {{ $order->created_at->translatedFormat('d F Y, H:i') }} WIB</p>
            </div>
        </div>

        {{-- Billed To & Payment Meta --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 text-xs text-stone-600">
            <div class="space-y-1.5">
                <p class="font-bold text-stone-400 uppercase tracking-wider text-[10px]">Diterbitkan Untuk:</p>
                <p class="font-bold text-stone-900 text-sm">{{ $couple->bride_name }} &amp; {{ $couple->groom_name ?: 'Pasangan' }}</p>
                <p>{{ $order->user?->email ?? 'couple@temanhidup.my.id' }}</p>
                <p>{{ $order->user?->phone ?? '08123456789' }}</p>
            </div>

            <div class="space-y-1.5 sm:text-right">
                <p class="font-bold text-stone-400 uppercase tracking-wider text-[10px]">Informasi Saluran Pembayaran:</p>
                <p class="font-semibold text-stone-900">{{ $methodMeta['name'] ?? strtoupper($order->payment_type ?: 'Duitku Payment Gateway') }}</p>
                @if($order->reference)
                    <p class="text-[11px] font-mono text-stone-500">Ref: {{ $order->reference }}</p>
                @endif
                @if($order->paid_at)
                    <p class="text-emerald-700 font-medium">Dibayar pada: {{ $order->paid_at->translatedFormat('d F Y, H:i') }} WIB</p>
                @endif
                <p class="text-stone-500">Status: {{ $order->status_label }}</p>
            </div>
        </div>

        {{-- PENDING PAYMENT INSTRUCTIONS BOX (100% NATIVE UI) --}}
        @if($order->isPending())
        <div class="p-5 sm:p-6 bg-gradient-to-br from-amber-50/80 via-white to-amber-50/50 rounded-2xl border-2 border-amber-300 shadow-xs space-y-5">
            
            <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3 border-b border-amber-200/80 pb-4">
                <div class="flex items-center gap-3">
                    @if(!empty($methodMeta['icon']))
                    <div class="w-12 h-9 rounded-lg bg-white border border-amber-200 p-1 flex items-center justify-center shrink-0 shadow-2xs">
                        <img src="{{ $methodMeta['icon'] }}" alt="{{ $methodMeta['name'] ?? '' }}" class="max-h-7 max-w-full object-contain">
                    </div>
                    @endif
                    <div>
                        <h3 class="text-sm sm:text-base font-bold text-stone-900">{{ $methodMeta['name'] ?? 'Instruksi Pembayaran' }}</h3>
                        <p class="text-xs text-amber-900 font-medium">Selesaikan sebelum: <strong>{{ $expiryFormatted }}</strong></p>
                    </div>
                </div>

                <form method="POST" action="{{ route('couple.upgrade.order.sync', [$couple, $order]) }}" class="shrink-0">
                    @csrf
                    <button type="submit"
                            class="px-4 py-2 bg-amber-600 hover:bg-amber-700 text-white font-bold text-xs rounded-xl shadow-xs transition-all flex items-center gap-1.5 cursor-pointer">
                        <span>🔄 Cek Status Pembayaran</span>
                    </button>
                </form>
            </div>

            {{-- Virtual Account Box --}}
            @if($order->va_number)
            <div class="bg-white p-4 rounded-xl border border-amber-200 space-y-2">
                <div class="flex items-center justify-between text-xs">
                    <span class="font-bold text-stone-500 uppercase text-[10px]">Nomor Akun Virtual (VA)</span>
                    <span class="text-emerald-700 font-semibold bg-emerald-50 px-2 py-0.5 rounded text-[10px]">Otomatis Terverifikasi</span>
                </div>
                <div class="flex items-center justify-between gap-3">
                    <span class="font-mono text-lg sm:text-2xl font-extrabold text-stone-900 tracking-wider select-all">{{ $order->va_number }}</span>
                    <button type="button" @click="copyToClipboard('{{ $order->va_number }}', 'va')"
                            class="px-3.5 py-2 bg-amber-600 hover:bg-amber-700 text-white rounded-lg text-xs font-bold transition-all shadow-xs shrink-0 flex items-center gap-1 cursor-pointer">
                        <span x-show="!copiedVa">📋 Salin Nomor VA</span>
                        <span x-show="copiedVa">✓ Tersalin!</span>
                    </button>
                </div>
            </div>
            @endif

            {{-- QRIS Box --}}
            @if($order->qr_string || in_array($order->payment_type, ['SP', 'NQ', 'GQ', 'SQ']))
            <div class="p-4 bg-white rounded-xl border border-amber-200 text-center space-y-3">
                <span class="text-xs font-bold text-stone-900 block">Scan QRIS untuk Membayar</span>
                <div class="w-48 h-48 mx-auto p-2 bg-white rounded-xl border border-stone-200 shadow-sm flex items-center justify-center">
                    <img src="https://api.qrserver.com/v1/create-qr-code/?size=220x220&margin=4&data={{ urlencode($order->qr_string ?: $order->payment_url) }}"
                         alt="QRIS Code" class="w-full h-full object-contain">
                </div>
                <p class="text-[11px] text-stone-500 leading-relaxed max-w-xs mx-auto">
                    Buka aplikasi BCA, BRImo, Livin, GoPay, OVO, DANA, atau ShopeePay lalu scan kode QR di atas.
                </p>
            </div>
            @endif

            {{-- Amount Summary --}}
            <div class="flex items-center justify-between p-3.5 bg-white rounded-xl border border-amber-200 text-xs">
                <span class="text-stone-600 font-medium">Total Nominal Transfer:</span>
                <div class="flex items-center gap-2">
                    <span class="font-mono font-extrabold text-base text-amber-800">{{ $order->amount_formatted }}</span>
                    <button type="button" @click="copyToClipboard('{{ (int)$order->amount }}', 'amount')"
                            class="text-[10px] text-stone-600 hover:text-stone-900 font-bold underline cursor-pointer">
                        <span x-show="!copiedAmount">Salin</span>
                        <span x-show="copiedAmount" class="text-emerald-600">✓ Tersalin</span>
                    </button>
                </div>
            </div>

            {{-- Step-by-Step Payment Instructions (Accordion) --}}
            @if(!empty($instructions))
            <div class="space-y-2 pt-1">
                <h4 class="text-xs font-bold text-stone-900 flex items-center gap-1.5">
                    <span>📖</span>
                    <span>Cara Pembayaran</span>
                </h4>

                <div class="space-y-2">
                    @foreach($instructions as $gIdx => $guide)
                    <div class="border border-stone-200 rounded-xl overflow-hidden bg-white text-xs">
                        <button type="button" @click="activeAccordion = (activeAccordion === {{ $gIdx }} ? -1 : {{ $gIdx }})"
                                class="w-full p-3 text-left font-bold text-stone-800 bg-stone-50 hover:bg-stone-100 flex items-center justify-between transition-colors cursor-pointer">
                            <span>{{ $guide['title'] }}</span>
                            <span class="text-stone-400 font-mono" x-text="activeAccordion === {{ $gIdx }} ? '▲' : '▼'"></span>
                        </button>
                        <div x-show="activeAccordion === {{ $gIdx }}" class="p-3.5 space-y-2 bg-white text-stone-600 text-[11px]">
                            <ol class="space-y-1.5 list-decimal list-inside leading-relaxed">
                                @foreach($guide['steps'] as $stepText)
                                <li>{{ $stepText }}</li>
                                @endforeach
                            </ol>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif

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
                        <td class="py-4 text-right font-semibold text-stone-900">{{ $order->original_amount_formatted }}</td>
                    </tr>
                    @if($order->hasDiscount())
                    <tr class="bg-emerald-50/50 text-emerald-800">
                        <td class="py-3">
                            <p class="font-bold flex items-center gap-1.5">
                                <span>🏷️</span>
                                <span>Potongan Kupon Promo ({{ $order->coupon_code }})</span>
                            </p>
                        </td>
                        <td class="py-3 text-center">-</td>
                        <td class="py-3 text-right font-bold font-mono">-{{ $order->discount_amount_formatted }}</td>
                    </tr>
                    @endif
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
