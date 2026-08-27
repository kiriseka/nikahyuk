@extends('couple.layouts.dashboard')
@section('title', 'Pilihan Paket & Upgrade Akun')

@section('dashboard-content')
<div class="space-y-8" x-data="{
    checkoutModalOpen: false,
    selectedPlan: null,
    selectedPlanName: '',
    selectedPlanPrice: '',
    selectedPlanPriceFormatted: '',
    termsAccepted: false,
    isProcessing: false,
    clientKey: '{{ $midtransClientKey }}',

    openCheckout(code, name, price, priceFormatted) {
        this.selectedPlan = code;
        this.selectedPlanName = name;
        this.selectedPlanPrice = price;
        this.selectedPlanPriceFormatted = priceFormatted;
        this.termsAccepted = false;
        this.checkoutModalOpen = true;
    },

    submitCheckout() {
        if (!this.termsAccepted) {
            alert('Silakan centang persetujuan Syarat & Ketentuan dan Kebijakan Privasi terlebih dahulu.');
            return;
        }

        this.isProcessing = true;

        fetch('{{ route('couple.upgrade.checkout', $couple) }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json'
            },
            body: JSON.stringify({
                plan: this.selectedPlan,
                terms_accepted: 1
            })
        })
        .then(res => res.json())
        .then(data => {
            this.isProcessing = false;
            if (data.status === 'success' && data.snap_token) {
                if (window.snap && typeof window.snap.pay === 'function') {
                    const orderId = data.order_id;
                    const syncUrl = '{{ url('/') }}/{{ $couple->slug }}/upgrade/orders/' + orderId + '/sync';

                    window.snap.pay(data.snap_token, {
                        onSuccess: function(result) {
                            fetch(syncUrl, {
                                method: 'POST',
                                headers: {
                                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                    'Accept': 'application/json'
                                }
                            }).finally(() => {
                                window.location.reload();
                            });
                        },
                        onPending: function(result) {
                            fetch(syncUrl, {
                                method: 'POST',
                                headers: {
                                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                    'Accept': 'application/json'
                                }
                            }).finally(() => {
                                window.location.reload();
                            });
                        },
                        onError: function(result) {
                            alert('Pembayaran gagal atau dibatalkan. Silakan coba kembali.');
                            window.location.reload();
                        },
                        onClose: function() {
                            if (orderId) {
                                fetch(syncUrl, {
                                    method: 'POST',
                                    headers: {
                                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                        'Accept': 'application/json'
                                    }
                                }).finally(() => {
                                    window.location.reload();
                                });
                            } else {
                                window.location.reload();
                            }
                        }
                    });
                } else {
                    alert('Order #' + data.order_number + ' berhasil dibuat. Mengalihkan ke status pesanan...');
                    window.location.reload();
                }
            } else {
                alert(data.message || 'Terjadi kesalahan saat memproses order.');
            }
        })
        .catch(err => {
            this.isProcessing = false;
            console.error(err);
            document.getElementById('checkout-fallback-form').submit();
        });
    }
}">

    {{-- Header Banner --}}
    @if($couple->isHighestTier())
    <div class="bg-gradient-to-r from-amber-500/15 via-yellow-500/10 to-amber-500/15 border border-amber-300 rounded-2xl p-5 sm:p-6 shadow-xs flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
        <div class="flex items-center gap-4">
            <div class="w-12 h-12 rounded-2xl bg-amber-500 text-white flex items-center justify-center text-2xl shrink-0 shadow-sm">
                👑
            </div>
            <div class="space-y-1">
                <div class="flex items-center gap-2">
                    <h2 class="text-base font-bold text-stone-900">Paket Tertinggi Aktif: {{ $currentTier->name }}</h2>
                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-200 text-amber-900 uppercase tracking-wider">Maksimal</span>
                </div>
                <p class="text-xs text-stone-600 leading-relaxed">
                    Selamat! Anda telah memiliki paket terlengkap TemanHidup dengan akses seluruh 16+ tema adat 3D tanpa batas, upload custom musik, kuota tamu unlimited, dan white-label bebas watermark.
                </p>
            </div>
        </div>
        <span class="px-3.5 py-1.5 rounded-xl bg-white/90 border border-amber-300 text-amber-900 font-bold text-xs shrink-0 whitespace-nowrap shadow-2xs">
            ✓ Semua Fitur Terbuka
        </span>
    </div>
    @else
    <div class="bg-white border border-stone-200/80 rounded-2xl p-6 sm:p-8 shadow-xs relative overflow-hidden">
        <div class="relative z-10 max-w-2xl">
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold {{ $currentTier->code === 'silver' ? 'bg-slate-100 text-slate-900 border border-slate-300' : ($currentTier->code === 'bronze' ? 'bg-amber-100 text-amber-900 border border-amber-300' : 'bg-stone-100 text-stone-700 border border-stone-200') }} mb-3">
                <span>Paket Aktif: <strong>{{ $currentTier->name }}</strong></span>
            </span>

            <h1 class="text-2xl sm:text-3xl font-light text-stone-900" style="font-family: 'Cormorant Garamond', serif; font-weight: 600;">
                Pilih Paket Sesuai Kebutuhan Hari Bahagia Anda
            </h1>
            <p class="text-xs sm:text-sm text-stone-500 mt-2 leading-relaxed">
                Tingkatkan kuota tamu, buka seluruh tema adat mewah beranimasi 3D, upload lagu pilihan Anda sendiri, dan nikmati kemudahan pembayaran resmi terenkripsi via Midtrans.
            </p>
        </div>

        <div class="absolute -right-8 -bottom-8 opacity-10 pointer-events-none text-9xl">
            💍
        </div>
    </div>
    @endif

    {{-- Pricing Cards Grid --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-5">
        @foreach($tiers as $tier)
        @php
            $isCurrent = $couple->plan === $tier->code || ($couple->plan === 'premium' && $tier->code === 'gold');
            $isPopular = $tier->code === 'silver';
            $isGold = $tier->code === 'gold';
            $isFree = $tier->price <= 0;
            $canUpgrade = $couple->canUpgradeTo($tier);
        @endphp

        <div class="bg-white rounded-2xl border transition-all duration-200 flex flex-col justify-between relative shadow-xs hover:shadow-md {{ $isCurrent ? 'ring-2 ring-stone-900 border-stone-900' : ($isPopular ? 'border-amber-400' : 'border-stone-200/80') }}">
            
            {{-- Popular / Best Value Ribbon --}}
            @if($isPopular)
            <div class="absolute -top-3 left-1/2 -translate-x-1/2 bg-amber-500 text-white font-bold text-[10px] tracking-wider uppercase px-3 py-0.5 rounded-full shadow-xs">
                ⭐ Paling Populer
            </div>
            @elseif($isGold)
            <div class="absolute -top-3 left-1/2 -translate-x-1/2 bg-amber-600 text-white font-bold text-[10px] tracking-wider uppercase px-3 py-0.5 rounded-full shadow-xs">
                👑 Flagship VIP
            </div>
            @endif

            <div class="p-6">
                {{-- Header --}}
                <div class="mb-4">
                    <div class="flex items-center justify-between gap-2">
                        <h3 class="text-lg font-bold text-stone-900">{{ $tier->name }}</h3>
                        @if($isCurrent)
                        <span class="px-2 py-0.5 bg-stone-900 text-white text-[10px] font-semibold rounded-md">
                            Aktif
                        </span>
                        @endif
                    </div>
                    <p class="text-xs text-stone-400 mt-1 min-h-[32px]">{{ $tier->description }}</p>
                </div>

                {{-- Price Tag --}}
                <div class="my-5 pb-5 border-b border-stone-100">
                    <div class="flex items-baseline gap-1">
                        <span class="text-2xl sm:text-3xl font-extrabold text-stone-900">{{ $tier->price_formatted }}</span>
                    </div>
                    <span class="text-[11px] text-stone-400">Bayar sekali / selamanya</span>
                </div>

                {{-- Features Checklist --}}
                <ul class="space-y-3 text-xs text-stone-600">
                    <li class="flex items-start gap-2">
                        <span class="text-emerald-500 font-bold">✓</span>
                        <span><strong>{{ $tier->max_guests ? $tier->max_guests . ' Tamu' : 'Unlimited Tamu' }}</strong></span>
                    </li>
                    <li class="flex items-start gap-2">
                        <span class="text-emerald-500 font-bold">✓</span>
                        <span><strong>{{ $tier->max_gallery_photos ? $tier->max_gallery_photos . ' Foto Prewedding' : 'Unlimited Foto Galeri' }}</strong></span>
                    </li>
                    <li class="flex items-start gap-2">
                        <span class="text-emerald-500 font-bold">✓</span>
                        <span><strong>{{ $tier->max_events ? $tier->max_events . ' Sesi Acara' : 'Unlimited Rangkaian Acara' }}</strong></span>
                    </li>
                    <li class="flex items-start gap-2">
                        <span class="text-emerald-500 font-bold">✓</span>
                        <span>{{ $tier->max_gift_accounts ? $tier->max_gift_accounts . ' Rekening Hadiah' : 'Unlimited Rekening & QRIS' }}</span>
                    </li>

                    {{-- Theme access --}}
                    <li class="flex items-start gap-2">
                        <span class="text-emerald-500 font-bold">✓</span>
                        <span>
                            @if(in_array('gold', $tier->allowed_template_tiers ?? []))
                                <strong>Semua 16+ Tema</strong> (Adat, Modern, Animasi 3D)
                            @elseif(in_array('silver', $tier->allowed_template_tiers ?? []))
                                <strong>10+ Tema</strong> Modern Populer
                            @elseif(in_array('bronze', $tier->allowed_template_tiers ?? []))
                                <strong>6 Tema</strong> Pilihan
                            @else
                                <strong>3 Tema</strong> Standar (Elegant, Modern, Rustic)
                            @endif
                        </span>
                    </li>

                    {{-- Music Upload --}}
                    <li class="flex items-start gap-2">
                        @if($tier->can_custom_music)
                            <span class="text-emerald-500 font-bold">✓</span>
                            <span>Upload MP3 Sendiri + Katalog</span>
                        @else
                            <span class="text-stone-300">✕</span>
                            <span class="text-stone-400">Hanya Musik Bawaan</span>
                        @endif
                    </li>

                    {{-- Watermark Branding --}}
                    <li class="flex items-start gap-2">
                        @if($tier->can_remove_watermark)
                            <span class="text-emerald-600 font-bold">✓</span>
                            <span class="text-emerald-800 font-semibold">100% Bebas Hapus Watermark</span>
                        @else
                            <span class="text-stone-400 font-medium">ℹ</span>
                            <span class="text-stone-500">Watermark {{ $brandSetting->brand_name ?? 'TemanHidup' }} Ditampilkan</span>
                        @endif
                    </li>
                </ul>
            </div>

            {{-- Action Button --}}
            <div class="p-6 pt-0 mt-4">
                @if($isCurrent)
                <button type="button" disabled
                        class="w-full py-2.5 px-4 bg-stone-100 text-stone-600 rounded-xl text-xs font-bold border border-stone-200 cursor-not-allowed flex items-center justify-center gap-1.5">
                    <span>✓ Paket Sedang Aktif</span>
                </button>
                @elseif($couple->isHighestTier())
                <button type="button" disabled
                        class="w-full py-2.5 px-4 bg-stone-50 text-stone-400 rounded-xl text-xs font-medium border border-stone-200/60 cursor-not-allowed text-center">
                    Termasuk di Paket Anda
                </button>
                @elseif(! $canUpgrade)
                <button type="button" disabled
                        class="w-full py-2.5 px-4 bg-stone-50 text-stone-400 rounded-xl text-xs font-medium border border-stone-200/60 cursor-not-allowed text-center">
                    Paket Lebih Rendah
                </button>
                @else
                <button type="button"
                        @click="openCheckout('{{ $tier->code }}', '{{ $tier->name }}', {{ $tier->price }}, '{{ $tier->price_formatted }}')"
                        class="w-full py-2.5 px-4 rounded-xl text-xs font-bold transition-all shadow-xs cursor-pointer {{ $isGold ? 'bg-amber-600 hover:bg-amber-700 text-white' : ($isPopular ? 'bg-amber-600 hover:bg-amber-700 text-white' : 'bg-stone-900 hover:bg-stone-800 text-white') }}">
                    Upgrade ke {{ $tier->name }} &rarr;
                </button>
                @endif
            </div>

        </div>
        @endforeach
    </div>

    {{-- Watermark Setting Card (Only for Gold / VIP Tier) --}}
    @if($couple->canRemoveWatermark())
    <div class="bg-white border border-stone-200/80 rounded-2xl p-6 shadow-xs">
        <div class="flex items-center justify-between flex-wrap gap-4">
            <div>
                <span class="px-2 py-0.5 bg-yellow-100 text-yellow-800 font-bold text-[10px] rounded uppercase tracking-wider">Fitur Eksklusif Gold VIP</span>
                <h3 class="text-base font-bold text-stone-900 mt-1">Pengaturan Watermark {{ $brandSetting->brand_name ?? 'TemanHidup' }} (White-Label)</h3>
                <p class="text-xs text-stone-500 mt-0.5">Sebagai pemegang paket Gold VIP, Anda memiliki kebebasan untuk menampilkan atau menyembunyikan branding {{ $brandSetting->brand_name ?? 'TemanHidup' }} di footer undangan digital.</p>
            </div>

            <form method="POST" action="{{ route('couple.upgrade.process', $couple) }}" class="flex items-center gap-3">
                @csrf
                <input type="hidden" name="plan" value="{{ $couple->plan }}">
                <label class="flex items-center gap-2 text-xs font-semibold text-stone-700 cursor-pointer">
                    <input type="checkbox" name="show_watermark" value="1" {{ $couple->show_watermark ? 'checked' : '' }}
                           onchange="this.form.submit()"
                           class="rounded text-stone-900 focus:ring-stone-500">
                    <span>Tampilkan Watermark {{ $brandSetting->brand_name ?? 'TemanHidup' }}</span>
                </label>
            </form>
        </div>
    </div>
    @endif

    {{-- Riwayat Transaksi & Tagihan (Midtrans Invoices) --}}
    <div class="bg-white border border-stone-200/80 rounded-2xl p-6 shadow-xs space-y-4">
        <div class="flex items-center justify-between">
            <div>
                <h3 class="text-base font-bold text-stone-900">Riwayat Transaksi &amp; Tagihan</h3>
                <p class="text-xs text-stone-500">Daftar transaksi pembayaran upgrade paket undangan pernikahan Anda.</p>
            </div>
            <div class="flex items-center gap-1 text-[11px] text-stone-400">
                <span>🔒 Powered by Midtrans</span>
            </div>
        </div>

        @if($orders->isNotEmpty())
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead>
                    <tr class="border-b border-stone-200 text-stone-400 uppercase text-[10px] tracking-wider">
                        <th class="py-2.5 font-semibold">No. Faktur</th>
                        <th class="py-2.5 font-semibold">Paket</th>
                        <th class="py-2.5 font-semibold">Total Tagihan</th>
                        <th class="py-2.5 font-semibold">Metode</th>
                        <th class="py-2.5 font-semibold">Status</th>
                        <th class="py-2.5 font-semibold">Tanggal</th>
                        <th class="py-2.5 font-semibold text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-100 text-stone-700">
                    @foreach($orders as $order)
                    <tr>
                        <td class="py-3 font-mono font-bold text-stone-900">#{{ $order->order_number }}</td>
                        <td class="py-3 font-semibold">{{ $order->planTier()?->name ?? ucfirst($order->plan_tier_code) }}</td>
                        <td class="py-3 font-bold text-amber-800">{{ $order->amount_formatted }}</td>
                        <td class="py-3 uppercase text-[11px] text-stone-500">{{ $order->payment_type ?: 'Midtrans Gateway' }}</td>
                        <td class="py-3">
                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold border {{ $order->status_badge_color }}">
                                {{ $order->status_label }}
                            </span>
                        </td>
                        <td class="py-3 text-[11px] text-stone-500">{{ $order->created_at->format('d/m/Y H:i') }}</td>
                        <td class="py-3 text-right">
                            <a href="{{ route('couple.upgrade.order', [$couple, $order]) }}"
                               class="inline-flex items-center gap-1 text-xs font-bold text-stone-900 hover:text-amber-700 underline">
                                <span>Lihat Invoice</span> &rarr;
                            </a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @else
        <div class="p-8 text-center bg-stone-50 rounded-xl border border-dashed border-stone-200 text-xs text-stone-400">
            Belum ada riwayat transaksi pembayaran.
        </div>
        @endif
    </div>

    {{-- Interactive Checkout Modal / Order Summary (Teleported to Body for 100% Fullscreen Overlay & High Contrast UI) --}}
    <template x-teleport="body">
        <div x-show="checkoutModalOpen" x-cloak
             class="fixed inset-0 z-[99999] w-screen h-screen min-h-screen bg-stone-950/80 backdrop-blur-md overflow-y-auto flex items-center justify-center p-4 sm:p-6"
             style="margin: 0; padding: 1rem;">
            
            <div @click.outside="checkoutModalOpen = false"
                 class="bg-white rounded-3xl max-w-lg w-full p-6 sm:p-8 shadow-2xl border border-stone-200 space-y-6 animate-fadeIn relative my-auto">
                
                {{-- Modal Header --}}
                <div class="flex items-center justify-between border-b border-stone-100 pb-4">
                    <div class="flex items-center gap-2.5">
                        <img src="{{ asset('assets/brand/logo.png') }}" alt="{{ $brandSetting->brand_name ?? 'TemanHidup' }}" class="h-8 w-auto object-contain">
                        <h3 class="text-base font-bold text-stone-900">Ringkasan Pesanan (Order Summary)</h3>
                    </div>
                    <button @click="checkoutModalOpen = false" type="button" class="text-stone-400 hover:text-stone-700 p-1.5 rounded-lg hover:bg-stone-100 transition-colors cursor-pointer text-base">
                        ✕
                    </button>
                </div>

                {{-- Order Summary Details --}}
                <div class="space-y-3 bg-stone-50 p-4 sm:p-5 rounded-2xl border border-stone-200/80 text-xs">
                    <div class="flex items-center justify-between text-stone-600">
                        <span>Item / Produk:</span>
                        <span class="font-bold text-stone-900 text-sm" x-text="'Upgrade Paket ' + selectedPlanName"></span>
                    </div>
                    <div class="flex items-center justify-between text-stone-600">
                        <span>Masa Aktif:</span>
                        <span class="font-bold text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded-md border border-emerald-200">Aktif Selamanya (Lifetime)</span>
                    </div>
                    <div class="flex items-center justify-between text-stone-600">
                        <span>Pemesan:</span>
                        <span class="font-medium text-stone-800">{{ $couple->bride_name }} &amp; {{ $couple->groom_name }}</span>
                    </div>
                    <div class="pt-3 border-t border-stone-200 flex items-center justify-between">
                        <span class="text-sm font-bold text-stone-900">Total Pembayaran:</span>
                        <span class="text-lg font-black text-amber-800 font-mono" x-text="selectedPlanPriceFormatted"></span>
                    </div>
                </div>

                {{-- Midtrans Secure Notice --}}
                <div class="p-3.5 bg-amber-50 rounded-2xl border border-amber-200/80 text-[11px] text-amber-950 flex items-start gap-2.5">
                    <span class="text-base shrink-0">🔒</span>
                    <p class="leading-relaxed">
                        Pembayaran diproses secara terenkripsi 256-bit oleh <strong>Midtrans Payment Gateway</strong> (Mendukung QRIS, GoPay, ShopeePay, Virtual Account BCA/Mandiri/BRI/BNI, dan Kartu Kredit).
                    </p>
                </div>

                {{-- Mandatory Terms & Privacy Consent Checkbox --}}
                <div class="space-y-2 pt-1">
                    <label class="flex items-start gap-2.5 text-xs text-stone-800 cursor-pointer select-none">
                        <input type="checkbox" x-model="termsAccepted"
                               class="rounded text-amber-600 focus:ring-amber-500 mt-0.5 h-4 w-4 shrink-0">
                        <span class="leading-normal">
                            Saya telah membaca dan menyetujui <a href="{{ route('pages.terms') }}" target="_blank" class="text-amber-800 underline font-bold hover:text-amber-900">Syarat &amp; Ketentuan</a>, <a href="{{ route('pages.privacy') }}" target="_blank" class="text-amber-800 underline font-bold hover:text-amber-900">Kebijakan Privasi</a>, serta <a href="{{ route('pages.refund') }}" target="_blank" class="text-amber-800 underline font-bold hover:text-amber-900">Kebijakan Refund</a> {{ $brandSetting->brand_name ?? 'TemanHidup' }}.
                        </span>
                    </label>
                </div>

                {{-- Action Buttons with High-Contrast Legible Styling --}}
                <div class="flex items-center gap-3 pt-2">
                    <button type="button" @click="checkoutModalOpen = false"
                            class="w-1/3 py-3.5 px-4 rounded-xl border border-stone-300 bg-white hover:bg-stone-100 text-stone-700 font-bold text-xs transition-colors text-center cursor-pointer shadow-xs">
                        Batal
                    </button>
                    
                    <button type="button"
                            @click="submitCheckout()"
                            :disabled="!termsAccepted || isProcessing"
                            :class="(!termsAccepted || isProcessing) 
                                ? 'bg-stone-200 text-stone-400 border border-stone-300 cursor-not-allowed' 
                                : 'bg-amber-600 hover:bg-amber-700 text-white shadow-md hover:shadow-lg ring-2 ring-amber-600/30 cursor-pointer'"
                            class="w-2/3 py-3.5 px-5 rounded-xl font-bold text-xs transition-all text-center flex items-center justify-center gap-2">
                        <span x-show="!isProcessing" class="inline-flex items-center gap-1.5">
                            <span>Lanjut ke Pembayaran</span>
                            <span>&rarr;</span>
                        </span>
                        <span x-show="isProcessing" class="inline-flex items-center gap-1.5">
                            <svg class="animate-spin h-4 w-4 text-current" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                            <span>Memproses...</span>
                        </span>
                    </button>
                </div>

            </div>
        </div>
    </template>

    {{-- Fallback Non-AJAX Form --}}
    <form id="checkout-fallback-form" method="POST" action="{{ route('couple.upgrade.checkout', $couple) }}" class="hidden">
        @csrf
        <input type="hidden" name="plan" :value="selectedPlan">
        <input type="hidden" name="terms_accepted" value="1">
    </form>

</div>

@push('scripts')
{{-- Midtrans Snap Script --}}
<script src="{{ $midtransSnapUrl }}" data-client-key="{{ $midtransClientKey }}"></script>
@endpush

@endsection
