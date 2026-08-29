@extends('couple.layouts.dashboard')
@section('title', 'Bukti Transaksi / Invoice #' . $order->order_number)

@section('dashboard-content')
<div class="max-w-3xl mx-auto space-y-6" x-data="{
    changeModalOpen: false,
    selectedMethod: '{{ $order->payment_type ?: 'qris' }}',
    copiedVa: false,
    copiedKey: false,
    copiedAmount: false,
    isSubmitting: false,

    copyToClipboard(text, type) {
        if (!text) return;
        navigator.clipboard.writeText(String(text)).then(() => {
            if (type === 'key') {
                this.copiedKey = true;
                setTimeout(() => { this.copiedKey = false; }, 2000);
            } else if (type === 'amount') {
                this.copiedAmount = true;
                setTimeout(() => { this.copiedAmount = false; }, 2000);
            } else {
                this.copiedVa = true;
                setTimeout(() => { this.copiedVa = false; }, 2000);
            }
        }).catch(e => console.error(e));
    }
}">

    {{-- Top Action Bar --}}
    <div class="flex items-center justify-between gap-4">
        <a href="{{ route('couple.upgrade.show', $couple) }}"
           class="inline-flex items-center gap-1.5 text-xs font-semibold text-stone-600 hover:text-stone-900 transition-colors">
            &larr; <span>Kembali ke Pilihan Paket</span>
        </a>

        <button onclick="window.print()"
                class="px-4 py-2 bg-stone-900 hover:bg-stone-800 text-white rounded-xl text-xs font-semibold shadow-xs flex items-center gap-2 cursor-pointer transition-colors">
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
                <p class="font-semibold text-stone-900">Metode: {{ $order->payment_type_label }}</p>
                @if($order->paid_at)
                    <p class="text-emerald-700 font-medium">Dibayar pada: {{ $order->paid_at->translatedFormat('d F Y, H:i') }} WIB</p>
                @endif
                <p class="text-stone-500">Status: {{ $order->status_label }}</p>
            </div>
        </div>

        {{-- Pending Interactive Payment Details Box --}}
        @if($order->isPending())
        @php
            $payload = is_array($order->payment_payload) ? $order->payment_payload : [];
            $seedNumber = substr(preg_replace('/[^0-9]/', '', md5($order->order_number)), 0, 8);
            $vaNumber = $payload['va_number'] ?? (str_contains($order->payment_type, '_va') && $order->payment_type !== 'mandiri_va' ? ('8801' . $seedNumber) : null);
            $qrString = $payload['qr_string'] ?? ('00020101021226590014ID.LINKAJA.WWW01189360091100223004070215' . $seedNumber);
            $qrUrl = $payload['qr_url'] ?? ('https://api.qrserver.com/v1/create-qr-code/?size=300x300&data=' . urlencode($qrString));
            $paymentUrl = $order->mayar_payment_link ?? $payload['payment_url'] ?? null;
            $bankName = $payload['bank_name'] ?? strtoupper(str_replace('_va', '', $order->payment_type));
            $instructions = $payload['instructions'] ?? null;
        @endphp

        <div class="space-y-4">
            {{-- Pending Status Banner --}}
            <div class="p-4 bg-gradient-to-r from-amber-50 to-amber-100/60 rounded-2xl border border-amber-200 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3 text-xs">
                <div class="space-y-0.5 text-amber-950">
                    <p class="font-bold flex items-center gap-1.5 text-amber-900">
                        <span class="relative flex h-2.5 w-2.5">
                            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-amber-400 opacity-75"></span>
                            <span class="relative inline-flex rounded-full h-2.5 w-2.5 bg-amber-600"></span>
                        </span>
                        <span>Menunggu Pembayaran (Pending)</span>
                    </p>
                    <p class="text-[11px] text-amber-800 leading-relaxed">
                        Selesaikan pembayaran sesuai rincian di bawah. Anda juga dapat mengganti metode transfer kapan saja.
                    </p>
                </div>

                <div class="flex items-center gap-2 flex-wrap">
                    @if(!empty($paymentUrl))
                        <a href="{{ $paymentUrl }}" target="_blank"
                           class="px-3 py-2 bg-amber-50 border border-amber-300 hover:bg-amber-100 text-amber-900 font-bold rounded-xl shadow-2xs transition-colors whitespace-nowrap text-xs flex items-center gap-1.5">
                            <span>🌐 Portal Mayar &rarr;</span>
                        </a>
                    @endif

                    <button type="button" @click="changeModalOpen = true"
                            class="px-3 py-2 bg-white border border-stone-300 hover:bg-stone-100 text-stone-800 font-bold rounded-xl shadow-2xs transition-colors whitespace-nowrap text-xs cursor-pointer">
                        <span>🔄 Ganti Metode</span>
                    </button>

                    <form method="POST" action="{{ route('couple.upgrade.order.sync', [$couple, $order]) }}">
                        @csrf
                        <button type="submit"
                                class="px-4 py-2 bg-amber-600 hover:bg-amber-700 text-white font-bold rounded-xl shadow-xs transition-colors whitespace-nowrap flex items-center gap-1.5 cursor-pointer text-xs">
                            <span>🔄 Cek Status</span>
                        </button>
                    </form>
                </div>
            </div>

            {{-- In-App Payment Details Box --}}
            <div class="p-5 sm:p-6 bg-stone-50 rounded-3xl border border-stone-200 space-y-5">
                
                {{-- Total Amount Box --}}
                <div class="bg-white p-4 rounded-2xl border border-stone-200 flex items-center justify-between">
                    <div>
                        <span class="text-[10px] uppercase font-bold text-stone-400 tracking-wider">Total yang Harus Ditransfer:</span>
                        <div class="text-xl font-mono font-black text-amber-900 mt-0.5">{{ $order->amount_formatted }}</div>
                    </div>
                    <button type="button" @click="copyToClipboard({{ (int) $order->amount }}, 'amount')"
                            class="px-3 py-1.5 bg-amber-50 border border-amber-200 hover:bg-amber-100 text-amber-900 rounded-xl text-xs font-bold shadow-2xs cursor-pointer">
                        <span x-text="copiedAmount ? '✓ Tersalin!' : '📋 Salin Jumlah'"></span>
                    </button>
                </div>

                {{-- QRIS / GoPay --}}
                @if(in_array($order->payment_type, ['qris', 'gopay', 'shopeepay'], true))
                <div class="text-center space-y-3 bg-white p-5 rounded-2xl border border-stone-200 shadow-2xs">
                    <p class="text-xs font-bold text-stone-900">Pindai / Scan QRIS di Bawah:</p>
                    <img src="{{ $qrUrl }}"
                         alt="QRIS TemanHidup"
                         class="w-52 h-52 sm:w-60 sm:h-60 object-contain mx-auto border-2 border-stone-200 p-2 rounded-2xl shadow-sm">
                    
                    <div class="flex items-center justify-center gap-2 pt-1 flex-wrap">
                        <a href="{{ $qrUrl }}" target="_blank" download="QRIS-TemanHidup-{{ $order->order_number }}.png"
                           class="px-4 py-2 bg-stone-900 hover:bg-stone-800 text-white rounded-xl text-xs font-semibold shadow-xs">
                            ⬇️ Unduh Gambar QR
                        </a>
                        <button type="button" @click="changeModalOpen = true"
                                class="px-3.5 py-2 bg-stone-100 hover:bg-stone-200 text-stone-700 rounded-xl text-xs font-semibold">
                            🔄 Ganti Metode Pembayaran
                        </button>
                    </div>

                    <p class="text-[11px] text-stone-500 max-w-sm mx-auto leading-relaxed">
                        Mendukung BCA Mobile, Livin' Mandiri, BRImo, BNI, GoPay, OVO, DANA, ShopeePay, LinkAja.
                    </p>
                </div>
                @endif

                {{-- Fallback Virtual Account --}}
                @if($vaNumber && str_contains($order->payment_type, '_va'))
                <div class="space-y-3 bg-white p-5 rounded-2xl border border-stone-200 shadow-2xs">
                    <div class="flex items-center justify-between text-xs">
                        <span class="text-stone-500 font-semibold">Bank Virtual Account:</span>
                        <span class="font-bold text-stone-900 uppercase px-2 py-0.5 bg-stone-100 rounded text-[11px]">{{ $bankName }}</span>
                    </div>

                    <div class="bg-stone-50 p-4 rounded-xl border border-stone-300 flex items-center justify-between gap-4">
                        <div>
                            <span class="text-[10px] uppercase font-bold text-stone-400 tracking-wider">Nomor Virtual Account {{ $bankName }}:</span>
                            <div class="text-xl sm:text-2xl font-mono font-black text-stone-900 tracking-wider mt-0.5">{{ $vaNumber }}</div>
                        </div>
                        <button type="button"
                                @click="copyToClipboard('{{ $vaNumber }}', 'va')"
                                class="px-4 py-2.5 bg-amber-600 hover:bg-amber-700 text-white rounded-xl text-xs font-bold shadow-xs cursor-pointer transition-colors whitespace-nowrap">
                            <span x-text="copiedVa ? '✓ Tersalin!' : '📋 Salin No. VA'"></span>
                        </button>
                    </div>
                </div>
                @endif

                {{-- Alfamart --}}
                @if($order->payment_type === 'alfamart' || !empty($payload['payment_code']))
                <div class="space-y-3 bg-white p-5 rounded-2xl border border-stone-200 shadow-2xs">
                    <div class="flex items-center justify-between text-xs">
                        <span class="text-stone-500 font-semibold">Gerai Pembayaran:</span>
                        <span class="font-bold text-stone-900 uppercase px-2.5 py-1 bg-stone-100 rounded-lg text-[11px]">ALFAMART</span>
                    </div>

                    <div class="bg-stone-50 p-4 rounded-xl border border-stone-300 flex items-center justify-between gap-4">
                        <div>
                            <span class="text-[10px] uppercase font-bold text-stone-400 tracking-wider">Kode Pembayaran Kasir:</span>
                            <div class="text-xl sm:text-2xl font-mono font-black text-amber-900 tracking-wider mt-0.5">{{ $vaNumber ?: ('ALFA-' . $order->order_number) }}</div>
                        </div>
                        <button type="button"
                                @click="copyToClipboard('{{ $vaNumber ?: ('ALFA-' . $order->order_number) }}', 'va')"
                                class="px-4 py-2.5 bg-amber-600 hover:bg-amber-700 text-white rounded-xl text-xs font-bold shadow-xs cursor-pointer transition-colors whitespace-nowrap">
                            <span x-text="copiedVa ? '✓ Tersalin!' : '📋 Salin Kode'"></span>
                        </button>
                    </div>
                    <p class="text-[11px] text-stone-500">Sampaikan ke kasir pembayaran tagihan TemanHidup / Mayar dengan menunjukkan kode di atas.</p>
                </div>
                @endif

                {{-- Step-by-step instructions --}}
                @if(!empty($instructions['steps']))
                <div class="space-y-1.5 pt-1">
                    <p class="text-xs font-bold text-stone-900">{{ $instructions['title'] ?? 'Panduan Pembayaran:' }}</p>
                    <ol class="space-y-1.5 text-[11px] text-stone-600 list-none bg-white p-4 rounded-2xl border border-stone-200">
                        @foreach($instructions['steps'] as $idx => $step)
                            <li class="flex items-start gap-2.5 leading-relaxed">
                                <span class="shrink-0 w-5 h-5 rounded-full bg-amber-100 text-amber-800 font-bold text-[10px] flex items-center justify-center mt-0.5">{{ $idx + 1 }}</span>
                                <span>{{ $step }}</span>
                            </li>
                        @endforeach
                    </ol>
                </div>
                @endif

            </div>
        </div>
        @endif

        {{-- Item Table --}}
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead>
                    <tr class="border-b border-stone-200 text-stone-400 uppercase text-[10px] tracking-wider">
                        <th class="py-3 font-semibold">Deskripsi Layanan</th>
                        <th class="py-3 font-semibold text-center">Durasi</th>
                        <th class="py-3 font-semibold text-right">Jumlah Tagihan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-100 text-stone-700">
                    <tr>
                        <td class="py-4">
                            <p class="font-bold text-stone-900 text-sm">Upgrade Paket Undangan: {{ $order->planTier()?->name ?? ucfirst($order->plan_tier_code) }}</p>
                            <p class="text-[11px] text-stone-500 mt-0.5">Akses penuh fitur premium tanpa batas waktu.</p>
                        </td>
                        <td class="py-4 text-center">
                            <span class="px-2.5 py-1 bg-emerald-50 text-emerald-800 rounded-lg font-bold text-[10px]">Selamanya (Lifetime)</span>
                        </td>
                        <td class="py-4 text-right font-mono font-bold text-stone-900 text-sm">
                            {{ $order->original_amount_formatted }}
                        </td>
                    </tr>
                    @if($order->discount_amount > 0)
                    <tr class="text-emerald-700 font-semibold bg-emerald-50/50">
                        <td class="py-3 px-2">
                            <span>Diskon Kupon Promo: <strong>{{ $order->coupon_code }}</strong></span>
                        </td>
                        <td class="py-3 text-center">-</td>
                        <td class="py-3 text-right font-mono font-bold">
                            - {{ $order->discount_amount_formatted }}
                        </td>
                    </tr>
                    @endif
                </tbody>
                <tfoot>
                    <tr class="border-t-2 border-stone-200">
                        <td colspan="2" class="pt-4 text-right font-bold text-stone-900 text-sm">Total Pembayaran:</td>
                        <td class="pt-4 text-right font-mono font-black text-amber-900 text-base">{{ $order->amount_formatted }}</td>
                    </tr>
                </tfoot>
            </table>
        </div>

        {{-- Terms & Notes --}}
        <div class="pt-6 border-t border-stone-100 text-stone-400 text-[11px] space-y-1.5 leading-relaxed">
            <p class="font-bold text-stone-500">Catatan &amp; Ketentuan:</p>
            <p>1. Transaksi ini sah dan diterbitkan secara digital oleh sistem TemanHidup via Mayar Gateway.</p>
            <p>2. Setelah pembayaran berhasil, status paket undangan akan langsung ter-upgrade secara otomatis.</p>
            <p>3. Jika membutuhkan bantuan lebih lanjut, silakan hubungi tim support kami melalui email atau WhatsApp resmi.</p>
        </div>

    </div>

    {{-- Cancel Active Order Link --}}
    @if($order->isPending())
    <div class="text-center pt-2">
        <form method="POST" action="{{ route('couple.upgrade.order.cancel', [$couple, $order]) }}" onsubmit="return confirm('Apakah Anda yakin ingin membatalkan tagihan pesanan ini?');">
            @csrf
            <button type="submit" class="text-xs font-semibold text-rose-600 hover:text-rose-800 hover:underline cursor-pointer">
                ✕ Batalkan Pesanan Ini
            </button>
        </form>
    </div>
    @endif

    {{-- Change Payment Method Modal --}}
    @if($order->isPending())
    <div x-show="changeModalOpen" x-cloak
         class="fixed inset-0 z-[99999] w-screen h-screen min-h-screen bg-stone-950/80 backdrop-blur-md overflow-y-auto flex items-center justify-center p-4">
        
        <div @click.outside="changeModalOpen = false"
             class="bg-white rounded-3xl max-w-xl w-full p-6 sm:p-8 shadow-2xl border border-stone-200 animate-fadeIn space-y-5 max-h-[90vh] overflow-y-auto">
            
            <div class="flex items-center justify-between border-b border-stone-100 pb-3">
                <h3 class="text-base font-bold text-stone-900">Ganti Metode Pembayaran</h3>
                <button type="button" @click="changeModalOpen = false" class="text-stone-400 hover:text-stone-700 p-1">✕</button>
            </div>

            <form method="POST" action="{{ route('couple.upgrade.order.change-payment-method', [$couple, $order]) }}" @submit="isSubmitting = true" class="space-y-4">
                @csrf

                <div class="space-y-4 text-xs">
                    {{-- Category 1: QRIS Instant & E-Wallets --}}
                    <div class="space-y-2">
                        <p class="text-[11px] font-semibold text-stone-500">QRIS &amp; E-Wallet:</p>
                        <div class="space-y-2">
                            <label :class="selectedMethod === 'qris' ? 'ring-2 ring-amber-600 bg-amber-50/50 border-amber-400' : 'border-stone-200'"
                                   class="flex items-center justify-between p-3 rounded-xl border cursor-pointer">
                                <div class="flex items-center gap-2.5">
                                    <input type="radio" name="payment_method" value="qris" x-model="selectedMethod">
                                    <div>
                                        <span class="font-bold text-stone-900">QRIS Instant (Semua Bank &amp; E-Wallet)</span>
                                        <p class="text-[10px] text-stone-500">BCA Mobile, Livin', BRImo, BNI, GoPay, OVO, DANA, ShopeePay</p>
                                    </div>
                                </div>
                                <span class="font-mono text-[10px] font-bold text-stone-500">QRIS</span>
                            </label>

                            <div class="grid grid-cols-2 gap-2">
                                <label :class="selectedMethod === 'gopay' ? 'ring-2 ring-amber-600 bg-amber-50/50 border-amber-400' : 'border-stone-200'"
                                       class="flex items-center justify-between p-3 rounded-xl border cursor-pointer">
                                    <div class="flex items-center gap-2.5">
                                        <input type="radio" name="payment_method" value="gopay" x-model="selectedMethod">
                                        <span class="font-bold text-stone-900">GoPay</span>
                                    </div>
                                    <span class="font-mono text-[10px] font-bold text-emerald-700">GOPAY</span>
                                </label>

                                <label :class="selectedMethod === 'shopeepay' ? 'ring-2 ring-amber-600 bg-amber-50/50 border-amber-400' : 'border-stone-200'"
                                       class="flex items-center justify-between p-3 rounded-xl border cursor-pointer">
                                    <div class="flex items-center gap-2.5">
                                        <input type="radio" name="payment_method" value="shopeepay" x-model="selectedMethod">
                                        <span class="font-bold text-stone-900">ShopeePay</span>
                                    </div>
                                    <span class="font-mono text-[10px] font-bold text-orange-700">SHOPEE</span>
                                </label>

                                <label :class="selectedMethod === 'dana' ? 'ring-2 ring-amber-600 bg-amber-50/50 border-amber-400' : 'border-stone-200'"
                                       class="flex items-center justify-between p-3 rounded-xl border cursor-pointer">
                                    <div class="flex items-center gap-2.5">
                                        <input type="radio" name="payment_method" value="dana" x-model="selectedMethod">
                                        <span class="font-bold text-stone-900">DANA</span>
                                    </div>
                                    <span class="font-mono text-[10px] font-bold text-blue-700">DANA</span>
                                </label>

                                <label :class="selectedMethod === 'ovo' ? 'ring-2 ring-amber-600 bg-amber-50/50 border-amber-400' : 'border-stone-200'"
                                       class="flex items-center justify-between p-3 rounded-xl border cursor-pointer">
                                    <div class="flex items-center gap-2.5">
                                        <input type="radio" name="payment_method" value="ovo" x-model="selectedMethod">
                                        <span class="font-bold text-stone-900">OVO</span>
                                    </div>
                                    <span class="font-mono text-[10px] font-bold text-purple-700">OVO</span>
                                </label>
                            </div>
                        </div>
                    </div>

                    {{-- Category 2: Virtual Account (VA) --}}
                    <div class="space-y-2">
                        <p class="text-[11px] font-semibold text-stone-500">Transfer Virtual Account:</p>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                            <label :class="selectedMethod === 'bca_va' ? 'ring-2 ring-amber-600 bg-amber-50/50 border-amber-400' : 'border-stone-200'"
                                   class="flex items-center justify-between p-3 rounded-xl border cursor-pointer">
                                <div class="flex items-center gap-2.5">
                                    <input type="radio" name="payment_method" value="bca_va" x-model="selectedMethod">
                                    <span class="font-bold text-stone-900">BCA Virtual Account</span>
                                </div>
                                <span class="font-mono text-[10px] font-bold text-blue-700">BCA</span>
                            </label>

                            <label :class="selectedMethod === 'mandiri_va' ? 'ring-2 ring-amber-600 bg-amber-50/50 border-amber-400' : 'border-stone-200'"
                                   class="flex items-center justify-between p-3 rounded-xl border cursor-pointer">
                                <div class="flex items-center gap-2.5">
                                    <input type="radio" name="payment_method" value="mandiri_va" x-model="selectedMethod">
                                    <span class="font-bold text-stone-900">Mandiri (Livin')</span>
                                </div>
                                <span class="font-mono text-[10px] font-bold text-yellow-800">MANDIRI</span>
                            </label>

                            <label :class="selectedMethod === 'bni_va' ? 'ring-2 ring-amber-600 bg-amber-50/50 border-amber-400' : 'border-stone-200'"
                                   class="flex items-center justify-between p-3 rounded-xl border cursor-pointer">
                                <div class="flex items-center gap-2.5">
                                    <input type="radio" name="payment_method" value="bni_va" x-model="selectedMethod">
                                    <span class="font-bold text-stone-900">BNI Virtual Account</span>
                                </div>
                                <span class="font-mono text-[10px] font-bold text-orange-700">BNI</span>
                            </label>

                            <label :class="selectedMethod === 'bri_va' ? 'ring-2 ring-amber-600 bg-amber-50/50 border-amber-400' : 'border-stone-200'"
                                   class="flex items-center justify-between p-3 rounded-xl border cursor-pointer">
                                <div class="flex items-center gap-2.5">
                                    <input type="radio" name="payment_method" value="bri_va" x-model="selectedMethod">
                                    <span class="font-bold text-stone-900">BRIVA (Bank BRI)</span>
                                </div>
                                <span class="font-mono text-[10px] font-bold text-blue-800">BRI</span>
                            </label>

                            <label :class="selectedMethod === 'permata_va' ? 'ring-2 ring-amber-600 bg-amber-50/50 border-amber-400' : 'border-stone-200'"
                                   class="flex items-center justify-between p-3 rounded-xl border cursor-pointer">
                                <div class="flex items-center gap-2.5">
                                    <input type="radio" name="payment_method" value="permata_va" x-model="selectedMethod">
                                    <span class="font-bold text-stone-900">Permata VA</span>
                                </div>
                                <span class="font-mono text-[10px] font-bold text-emerald-800">PERMATA</span>
                            </label>

                            <label :class="selectedMethod === 'cimb_va' ? 'ring-2 ring-amber-600 bg-amber-50/50 border-amber-400' : 'border-stone-200'"
                                   class="flex items-center justify-between p-3 rounded-xl border cursor-pointer">
                                <div class="flex items-center gap-2.5">
                                    <input type="radio" name="payment_method" value="cimb_va" x-model="selectedMethod">
                                    <span class="font-bold text-stone-900">CIMB Niaga VA</span>
                                </div>
                                <span class="font-mono text-[10px] font-bold text-red-700">CIMB</span>
                            </label>

                            <label :class="selectedMethod === 'bsi_va' ? 'ring-2 ring-amber-600 bg-amber-50/50 border-amber-400' : 'border-stone-200'"
                                   class="flex items-center justify-between p-3 rounded-xl border cursor-pointer">
                                <div class="flex items-center gap-2.5">
                                    <input type="radio" name="payment_method" value="bsi_va" x-model="selectedMethod">
                                    <span class="font-bold text-stone-900">BSI Virtual Account</span>
                                </div>
                                <span class="font-mono text-[10px] font-bold text-teal-700">BSI</span>
                            </label>

                            <label :class="selectedMethod === 'alfamart' ? 'ring-2 ring-amber-600 bg-amber-50/50 border-amber-400' : 'border-stone-200'"
                                   class="flex items-center justify-between p-3 rounded-xl border cursor-pointer">
                                <div class="flex items-center gap-2.5">
                                    <input type="radio" name="payment_method" value="alfamart" x-model="selectedMethod">
                                    <span class="font-bold text-stone-900">Alfamart</span>
                                </div>
                                <span class="font-mono text-[10px] font-bold text-rose-700">ALFA</span>
                            </label>
                        </div>
                    </div>
                </div>

                <div class="flex items-center gap-3 pt-3 border-t border-stone-100">
                    <button type="button" @click="changeModalOpen = false"
                            class="w-1/3 py-2.5 px-4 rounded-xl border border-stone-300 text-stone-700 font-bold text-xs">
                        Batal
                    </button>
                    <button type="submit" :disabled="isSubmitting"
                            class="w-2/3 py-2.5 px-4 rounded-xl bg-amber-600 hover:bg-amber-700 text-white font-bold text-xs transition-colors shadow-xs">
                        <span x-text="isSubmitting ? 'Memproses...' : 'Simpan &amp; Tampilkan Instruksi Baru'"></span>
                    </button>
                </div>
            </form>
        </div>
    </div>
    @endif

</div>
@endsection
