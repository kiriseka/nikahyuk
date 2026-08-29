@extends('couple.layouts.dashboard')
@section('title', 'Pilihan Paket & Upgrade Akun')

@section('dashboard-content')
<div class="space-y-8 pb-16" x-data="{
    // Checkout State
    checkoutOpen: false,
    checkoutStep: 'form', // 'form' | 'payment_detail' | 'success'
    selectedPlan: null,
    selectedPlanName: '',
    selectedPlanPrice: 0,
    selectedPlanPriceFormatted: '',
    
    // Channel & Coupon State
    selectedCategory: 'qris',
    selectedMethod: 'qris',
    couponCode: '',
    appliedCoupon: null,
    couponDiscount: 0,
    couponDiscountFormatted: '',
    finalPrice: 0,
    finalPriceFormatted: '',
    couponLoading: false,
    couponError: '',
    couponSuccess: '',
    
    // Order & Payment State
    termsAccepted: false,
    isProcessing: false,
    isCheckingStatus: false,
    copiedVa: false,
    copiedAmount: false,
    orderId: null,
    orderNumber: '',
    orderAmountFormatted: '',
    chargeData: null,
    pollInterval: null,
    expiryInterval: null,
    expiryCountdown: '',
    
    // Changing Method State
    changeMethodModalOpen: false,
    newSelectedMethod: 'qris',
    
    // Data collections
    orders: {{ Js::from($ordersList) }},
    pendingOrder: {{ Js::from($pendingOrderData) }},

    init() {
        if (this.pendingOrder) {
            this.resumeOrder(this.pendingOrder);
        }
    },

    openCheckout(code, name, price, priceFormatted) {
        this.stopPolling();
        this.stopExpiryCountdown();
        this.selectedPlan = code;
        this.selectedPlanName = name;
        this.selectedPlanPrice = price;
        this.selectedPlanPriceFormatted = priceFormatted;
        this.finalPrice = price;
        this.finalPriceFormatted = priceFormatted;
        this.selectedMethod = 'qris';
        this.selectedCategory = 'qris';
        this.couponCode = '';
        this.appliedCoupon = null;
        this.couponDiscount = 0;
        this.couponDiscountFormatted = '';
        this.couponError = '';
        this.couponSuccess = '';
        this.termsAccepted = false;
        this.orderId = null;
        this.orderNumber = '';
        this.chargeData = null;
        this.checkoutStep = 'form';
        this.checkoutOpen = true;
    },

    applyCouponChip(code) {
        this.couponCode = code;
        this.applyCoupon();
    },

    applyCoupon() {
        if (!this.couponCode.trim()) {
            this.couponError = 'Masukkan kode kupon terlebih dahulu.';
            return;
        }
        this.couponLoading = true;
        this.couponError = '';
        this.couponSuccess = '';

        fetch('{{ route('couple.upgrade.coupon.validate', $couple) }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json'
            },
            body: JSON.stringify({
                coupon_code: this.couponCode.trim(),
                plan: this.selectedPlan
            })
        })
        .then(res => res.json().then(data => ({ status: res.status, body: data })))
        .then(res => {
            this.couponLoading = false;
            if (res.status === 200 && res.body.valid) {
                this.appliedCoupon = res.body;
                this.couponDiscount = res.body.discount_amount;
                this.couponDiscountFormatted = res.body.discount_amount_formatted;
                this.finalPrice = res.body.final_amount;
                this.finalPriceFormatted = res.body.final_amount_formatted;
                this.couponSuccess = res.body.message || 'Kupon diskon berhasil digunakan!';
            } else {
                this.couponError = res.body.message || 'Kupon tidak valid untuk paket ini.';
            }
        })
        .catch(err => {
            this.couponLoading = false;
            this.couponError = 'Gagal memvalidasi kupon. Coba lagi.';
        });
    },

    removeCoupon() {
        this.appliedCoupon = null;
        this.couponCode = '';
        this.couponDiscount = 0;
        this.couponDiscountFormatted = '';
        this.finalPrice = this.selectedPlanPrice;
        this.finalPriceFormatted = this.selectedPlanPriceFormatted;
        this.couponSuccess = '';
        this.couponError = '';
    },

    submitCheckout() {
        if (!this.termsAccepted) {
            alert('Silakan centang persetujuan Syarat & Ketentuan serta Kebijakan Privasi terlebih dahulu.');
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
                payment_method: this.selectedMethod,
                coupon_code: this.appliedCoupon ? this.appliedCoupon.coupon_code : null,
                terms_accepted: 1
            })
        })
        .then(res => res.json())
        .then(data => {
            this.isProcessing = false;
            if (data.status === 'success') {
                this.orderId = data.order_id;
                this.orderNumber = data.order_number;
                this.orderAmountFormatted = data.amount_formatted;
                this.chargeData = data.charge;

                if (data.order) {
                    const idx = this.orders.findIndex(o => o.id === data.order.id);
                    if (idx !== -1) {
                        this.orders.splice(idx, 1, data.order);
                    } else {
                        this.orders.unshift(data.order);
                    }
                    this.pendingOrder = data.order;
                }

                this.checkoutStep = 'payment_detail';
                this.startExpiryCountdown(data.charge && data.charge.expiry_time ? data.charge.expiry_time : null);
                this.startPolling();
            } else if (data.status === 'free_activated') {
                window.location.reload();
            } else {
                alert(data.message || 'Terjadi kesalahan saat memproses checkout.');
            }
        })
        .catch(err => {
            this.isProcessing = false;
            alert('Gagal menghubungi gateway pembayaran Mayar. Silakan coba lagi.');
        });
    },

    resumeOrder(order) {
        this.stopPolling();
        this.orderId = order.id;
        this.orderNumber = order.order_number;
        this.selectedPlanName = order.plan_name;
        this.selectedPlanPrice = order.original_amount;
        this.orderAmountFormatted = order.amount_formatted;
        this.selectedMethod = order.payment_type || 'qris';
        this.chargeData = order.payment_payload || {};
        this.checkoutStep = 'payment_detail';
        this.checkoutOpen = true;
        this.startExpiryCountdown(this.chargeData && this.chargeData.expiry_time ? this.chargeData.expiry_time : null);
        this.startPolling();
    },

    changePaymentMethod(newMethod) {
        if (!this.orderId) return;
        this.isProcessing = true;
        this.stopPolling();
        this.stopExpiryCountdown();

        const url = '{{ url('/') }}/{{ $couple->slug }}/upgrade/orders/' + this.orderId + '/change-payment-method';
        fetch(url, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json'
            },
            body: JSON.stringify({ payment_method: newMethod })
        })
        .then(res => res.json())
        .then(data => {
            this.isProcessing = false;
            this.changeMethodModalOpen = false;
            if (data.status === 'success') {
                this.orderNumber = data.order_number;
                this.chargeData = data.charge;
                this.selectedMethod = newMethod;
                if (data.order) {
                    const idx = this.orders.findIndex(o => o.id === data.order.id);
                    if (idx !== -1) {
                        this.orders.splice(idx, 1, data.order);
                    } else {
                        this.orders.unshift(data.order);
                    }
                    this.pendingOrder = data.order;
                }
                this.startExpiryCountdown(data.charge && data.charge.expiry_time ? data.charge.expiry_time : null);
                this.startPolling();
            } else {
                alert(data.message || 'Gagal mengubah metode pembayaran.');
            }
        })
        .catch(err => {
            this.isProcessing = false;
            alert('Gagal mengubah metode pembayaran. Silakan coba beberapa saat lagi.');
        });
    },

    syncCurrentOrder() {
        if (!this.orderId) return;
        this.isCheckingStatus = true;
        const url = '{{ url('/') }}/{{ $couple->slug }}/upgrade/orders/' + this.orderId + '/sync';
        fetch(url, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json'
            }
        })
        .then(res => res.json())
        .then(data => {
            this.isCheckingStatus = false;
            if (data.is_paid) {
                this.stopPolling();
                this.stopExpiryCountdown();
                this.pendingOrder = null;
                this.checkoutStep = 'success';
            } else {
                alert(data.message || 'Status pembayaran: ' + (data.status_label || 'Menunggu Pembayaran'));
            }
        })
        .catch(err => {
            this.isCheckingStatus = false;
            console.error(err);
        });
    },

    cancelCurrentOrder() {
        if (!this.orderId) return;
        if (!confirm('Apakah Anda yakin ingin membatalkan pesanan tagihan ini?')) return;

        this.isProcessing = true;
        const url = '{{ url('/') }}/{{ $couple->slug }}/upgrade/orders/' + this.orderId + '/cancel';
        fetch(url, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json'
            }
        })
        .then(res => res.json())
        .then(data => {
            this.isProcessing = false;
            this.stopPolling();
            this.stopExpiryCountdown();
            this.pendingOrder = null;
            this.checkoutOpen = false;
            window.location.reload();
        })
        .catch(err => {
            this.isProcessing = false;
            alert('Gagal membatalkan pesanan.');
        });
    },

    startPolling() {
        this.stopPolling();
        if (!this.orderId) return;
        this.pollInterval = setInterval(() => {
            const url = '{{ url('/') }}/{{ $couple->slug }}/upgrade/orders/' + this.orderId + '/sync';
            fetch(url, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                }
            })
            .then(res => res.json())
            .then(data => {
                if (data.is_paid) {
                    this.stopPolling();
                    this.stopExpiryCountdown();
                    this.pendingOrder = null;
                    this.checkoutStep = 'success';
                }
            })
            .catch(err => console.error('Poll error:', err));
        }, 6000);
    },

    stopPolling() {
        if (this.pollInterval) {
            clearInterval(this.pollInterval);
            this.pollInterval = null;
        }
    },

    startExpiryCountdown(expiryTimeStr) {
        this.stopExpiryCountdown();
        if (!expiryTimeStr) {
            this.expiryCountdown = '23:59:59';
            return;
        }

        const expiryDate = new Date(expiryTimeStr).getTime();
        const updateCountdown = () => {
            const now = new Date().getTime();
            const distance = expiryDate - now;
            if (distance < 0) {
                this.expiryCountdown = 'Kadaluarsa';
                this.stopExpiryCountdown();
                return;
            }
            const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
            const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
            const seconds = Math.floor((distance % (1000 * 60)) / 1000);
            this.expiryCountdown = String(hours).padStart(2, '0') + ':' + String(minutes).padStart(2, '0') + ':' + String(seconds).padStart(2, '0');
        };
        updateCountdown();
        this.expiryInterval = setInterval(updateCountdown, 1000);
    },

    stopExpiryCountdown() {
        if (this.expiryInterval) {
            clearInterval(this.expiryInterval);
            this.expiryInterval = null;
        }
    },

    copyToClipboard(text, type) {
        if (!text) return;
        navigator.clipboard.writeText(String(text)).then(() => {
            if (type === 'amount') {
                this.copiedAmount = true;
                setTimeout(() => { this.copiedAmount = false; }, 2000);
            } else {
                this.copiedVa = true;
                setTimeout(() => { this.copiedVa = false; }, 2000);
            }
        });
    },

    closeCheckout() {
        this.stopPolling();
        this.stopExpiryCountdown();
        this.checkoutOpen = false;
        if (this.checkoutStep === 'success') {
            window.location.reload();
        }
    }
}">

    {{-- Page Header --}}
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 bg-gradient-to-br from-stone-900 via-stone-800 to-rose-950 p-6 sm:p-8 rounded-3xl text-white shadow-xl relative overflow-hidden">
        <div class="absolute -right-10 -bottom-10 w-64 h-64 bg-rose-500/10 rounded-full blur-3xl pointer-events-none"></div>
        <div class="relative space-y-2 max-w-2xl">
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 backdrop-blur-md border border-white/15 text-[11px] font-semibold text-rose-200">
                <span>✨ Upgrade Akun & Layanan TemanHidup</span>
            </div>
            <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-white">Pilihan Paket Pernikahan</h1>
            <p class="text-sm text-stone-300 leading-relaxed">
                Nikmati fitur lengkap mulai dari kuota tamu tanpa batas, custom musik MP3, QR Scanner tamu di lokasi acara, hingga hapus watermark TemanHidup.
            </p>
        </div>

        <div class="relative flex flex-col items-start md:items-end gap-2 shrink-0">
            <div class="text-left md:text-right">
                <span class="text-xs text-stone-400 block font-medium">Paket Aktif Saat Ini</span>
                <span class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full text-xs font-bold bg-white text-stone-900 shadow-md mt-1">
                    <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                    {{ $currentTier->name }}
                </span>
            </div>
        </div>
    </div>

    {{-- Active Pending Order Notice --}}
    <template x-if="pendingOrder">
        <div class="p-5 sm:p-6 bg-gradient-to-r from-amber-500/10 via-amber-50 to-orange-50/50 border-2 border-amber-300 rounded-3xl shadow-sm flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div class="flex items-start gap-4">
                <div class="w-12 h-12 rounded-2xl bg-amber-500 text-white flex items-center justify-center shrink-0 shadow-md">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 animate-pulse" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <div class="space-y-1">
                    <div class="flex items-center gap-2">
                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-extrabold bg-amber-200 text-amber-900 uppercase tracking-wide">
                            Menunggu Pembayaran
                        </span>
                        <span class="text-xs font-mono font-bold text-stone-700" x-text="'#' + pendingOrder.order_number"></span>
                    </div>
                    <h3 class="text-base font-bold text-stone-900">
                        Tagihan Upgrade Paket <span class="text-rose-600" x-text="pendingOrder.plan_name"></span> (<span x-text="pendingOrder.amount_formatted"></span>)
                    </h3>
                    <p class="text-xs text-stone-600">
                        Metode: <span class="font-semibold text-stone-800" x-text="pendingOrder.payment_type_label"></span> · Selesaikan sebelum kadaluarsa.
                    </p>
                </div>
            </div>

            <div class="flex items-center gap-2 flex-wrap">
                <button type="button" @click="resumeOrder(pendingOrder)"
                        class="px-4 py-2.5 bg-amber-600 hover:bg-amber-700 text-white font-bold rounded-xl text-xs shadow-md transition-all flex items-center gap-1.5 cursor-pointer">
                    <span>💳 Bayar Sekarang</span>
                </button>
                <a :href="pendingOrder.invoice_url"
                   class="px-3.5 py-2.5 bg-white hover:bg-stone-50 border border-stone-300 text-stone-700 font-semibold rounded-xl text-xs shadow-2xs transition-colors">
                    Lihat Invoice
                </a>
            </div>
        </div>
    </template>

    {{-- Promo Coupons Strip --}}
    @if($activeCoupons->isNotEmpty())
    <div class="bg-stone-50 border border-stone-200/80 rounded-2xl p-4 sm:p-5">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-3">
            <div class="flex items-center gap-2 text-xs font-bold text-stone-800">
                <span class="text-base">🎟️</span>
                <span>Kupon Diskon Tersedia — Klik untuk Menggunakan di Checkout:</span>
            </div>
        </div>
        <div class="flex items-center gap-2.5 overflow-x-auto pb-1 no-scrollbar">
            @foreach($activeCoupons as $coupon)
            <div class="group flex items-center gap-2 bg-white px-3 py-2 rounded-xl border border-dashed border-rose-300 shadow-2xs shrink-0 hover:border-rose-500 transition-colors cursor-pointer"
                 @click="openCheckout('{{ $couple->plan === 'free' ? 'gold' : ($couple->plan === 'bronze' ? 'gold' : 'gold') }}', 'Gold / VIP', 199000, 'Rp 199.000'); applyCouponChip('{{ $coupon->code }}')">
                <div class="text-[10px] font-mono font-extrabold text-rose-600 bg-rose-50 px-2 py-0.5 rounded-md">
                    {{ $coupon->code }}
                </div>
                <div class="text-xs">
                    <span class="font-bold text-stone-800 block">{{ $coupon->name }}</span>
                    <span class="text-[10px] text-stone-500">{{ $coupon->description }}</span>
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @endif

    {{-- Pricing Tiers Grid --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        @foreach($tiers as $tier)
        @php
            $isCurrent = $tier->code === $couple->plan;
            $canUpgrade = $couple->canUpgradeTo($tier);
            $isHighest = $tier->isHighestTier();
        @endphp
        <div class="relative bg-white rounded-3xl border {{ $isHighest ? 'border-amber-400 shadow-xl ring-2 ring-amber-400/20' : ($tier->code === 'silver' ? 'border-rose-300 shadow-md ring-1 ring-rose-200' : 'border-stone-200 shadow-sm') }} p-6 sm:p-7 flex flex-col justify-between transition-all duration-200 hover:shadow-lg">
            
            @if($isHighest)
            <div class="absolute -top-3.5 left-1/2 -translate-x-1/2 px-4 py-1 rounded-full bg-gradient-to-r from-amber-500 to-yellow-500 text-stone-950 font-extrabold text-[10px] uppercase tracking-wider shadow-md">
                👑 Paling Lengkap & Eksklusif
            </div>
            @elseif($tier->code === 'silver')
            <div class="absolute -top-3.5 left-1/2 -translate-x-1/2 px-4 py-1 rounded-full bg-rose-600 text-white font-extrabold text-[10px] uppercase tracking-wider shadow-md">
                🔥 Paling Populer
            </div>
            @endif

            <div class="space-y-5">
                {{-- Header --}}
                <div class="space-y-1">
                    <div class="flex items-center justify-between">
                        <h3 class="text-lg font-black text-stone-900">{{ $tier->name }}</h3>
                        @if($isCurrent)
                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-extrabold bg-emerald-100 text-emerald-800 border border-emerald-300">
                            Aktif
                        </span>
                        @endif
                    </div>
                    <p class="text-xs text-stone-500 min-h-[32px] leading-relaxed">{{ $tier->description }}</p>
                </div>

                {{-- Price --}}
                <div class="py-3 border-y border-stone-100">
                    <div class="flex items-baseline gap-1">
                        <span class="text-2xl sm:text-3xl font-black text-stone-900">{{ $tier->price_formatted }}</span>
                        @if($tier->price > 0)
                        <span class="text-xs text-stone-400 font-medium">/ selamanya</span>
                        @endif
                    </div>
                    <p class="text-[11px] text-emerald-600 font-semibold mt-0.5">Sekali bayar · Masa aktif selamanya</p>
                </div>

                {{-- Features List --}}
                <ul class="space-y-2.5 text-xs text-stone-600">
                    <li class="flex items-start gap-2.5">
                        <span class="text-emerald-500 font-bold">✓</span>
                        <span><strong>{{ $tier->max_guests ? $tier->max_guests . ' Tamu' : 'Tamu Tanpa Batas' }}</strong></span>
                    </li>
                    <li class="flex items-start gap-2.5">
                        <span class="text-emerald-500 font-bold">✓</span>
                        <span>{{ $tier->max_gallery_photos ? $tier->max_gallery_photos . ' Foto Galeri' : 'Foto Galeri Tanpa Batas' }}</span>
                    </li>
                    <li class="flex items-start gap-2.5">
                        <span class="text-emerald-500 font-bold">✓</span>
                        <span>{{ $tier->max_events ? $tier->max_events . ' Rangkaian Acara' : 'Acara Tanpa Batas' }}</span>
                    </li>
                    <li class="flex items-start gap-2.5">
                        <span class="{{ $tier->can_custom_music ? 'text-emerald-500 font-bold' : 'text-stone-300' }}">
                            {{ $tier->can_custom_music ? '✓' : '✕' }}
                        </span>
                        <span class="{{ $tier->can_custom_music ? 'text-stone-800 font-medium' : 'text-stone-400 line-through' }}">Custom Musik MP3</span>
                    </li>
                    <li class="flex items-start gap-2.5">
                        <span class="{{ $tier->can_qr_checkin ? 'text-emerald-500 font-bold' : 'text-stone-300' }}">
                            {{ $tier->can_qr_checkin ? '✓' : '✕' }}
                        </span>
                        <span class="{{ $tier->can_qr_checkin ? 'text-stone-800 font-medium' : 'text-stone-400 line-through' }}">QR Check-in & Scanner Tamu</span>
                    </li>
                    <li class="flex items-start gap-2.5">
                        <span class="{{ $tier->can_whatsapp_blaster ? 'text-emerald-500 font-bold' : 'text-stone-300' }}">
                            {{ $tier->can_whatsapp_blaster ? '✓' : '✕' }}
                        </span>
                        <span class="{{ $tier->can_whatsapp_blaster ? 'text-stone-800 font-medium' : 'text-stone-400 line-through' }}">WhatsApp Blaster Tamu</span>
                    </li>
                    <li class="flex items-start gap-2.5">
                        <span class="{{ $tier->can_remove_watermark ? 'text-emerald-500 font-bold' : 'text-stone-300' }}">
                            {{ $tier->can_remove_watermark ? '✓' : '✕' }}
                        </span>
                        <span class="{{ $tier->can_remove_watermark ? 'text-stone-900 font-extrabold text-rose-600' : 'text-stone-400 line-through' }}">
                            Bebas Watermark TemanHidup
                        </span>
                    </li>
                </ul>
            </div>

            {{-- Action Button --}}
            <div class="mt-8 pt-4 border-t border-stone-100">
                @if($isCurrent)
                <button type="button" disabled
                        class="w-full py-3 bg-stone-100 text-stone-500 rounded-2xl text-xs font-bold cursor-not-allowed">
                    Paket Saat Ini
                </button>
                @elseif($canUpgrade)
                <button type="button"
                        @click="openCheckout('{{ $tier->code }}', '{{ $tier->name }}', {{ $tier->price }}, '{{ $tier->price_formatted }}')"
                        class="w-full py-3 {{ $isHighest ? 'bg-gradient-to-r from-amber-500 to-yellow-500 hover:from-amber-600 hover:to-yellow-600 text-stone-950' : ($tier->code === 'silver' ? 'bg-rose-600 hover:bg-rose-700 text-white' : 'bg-stone-900 hover:bg-stone-800 text-white') }} rounded-2xl text-xs font-bold shadow-md hover:shadow-lg transition-all cursor-pointer">
                    Upgrade ke {{ $tier->name }} &rarr;
                </button>
                @else
                <button type="button" disabled
                        class="w-full py-3 bg-stone-50 text-stone-400 rounded-2xl text-xs font-bold cursor-not-allowed">
                    Tidak Tersedia
                </button>
                @endif
            </div>
        </div>
        @endforeach
    </div>

    {{-- Billing & Order History Section --}}
    <div class="bg-white rounded-3xl border border-stone-200 shadow-sm p-6 sm:p-8 space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 border-b border-stone-100 pb-4">
            <div>
                <h2 class="text-lg font-bold text-stone-900">Riwayat Tagihan & Pembayaran</h2>
                <p class="text-xs text-stone-500">Semua transaksi upgrade paket dan invoice akun Anda tercatat di sini.</p>
            </div>
        </div>

        <template x-if="orders.length === 0">
            <div class="py-12 text-center text-stone-400 space-y-2">
                <span class="text-4xl">🧾</span>
                <p class="text-sm font-medium">Belum ada riwayat transaksi.</p>
            </div>
        </template>

        <template x-if="orders.length > 0">
            <div class="overflow-x-auto -mx-6 sm:mx-0">
                <table class="w-full text-left text-xs text-stone-600">
                    <thead class="bg-stone-50 text-stone-400 font-bold uppercase tracking-wider text-[10px] border-y border-stone-200/60">
                        <tr>
                            <th class="py-3 px-4">No. Invoice</th>
                            <th class="py-3 px-4">Paket</th>
                            <th class="py-3 px-4">Kupon / Diskon</th>
                            <th class="py-3 px-4">Total Tagihan</th>
                            <th class="py-3 px-4">Metode</th>
                            <th class="py-3 px-4">Tanggal</th>
                            <th class="py-3 px-4">Status</th>
                            <th class="py-3 px-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-100">
                        <template x-for="ord in orders" :key="ord.id">
                            <tr class="hover:bg-stone-50/70 transition-colors">
                                <td class="py-3.5 px-4 font-mono font-bold text-stone-900" x-text="'#' + ord.order_number"></td>
                                <td class="py-3.5 px-4 font-semibold text-stone-800" x-text="ord.plan_name"></td>
                                <td class="py-3.5 px-4">
                                    <template x-if="ord.coupon_code">
                                        <span class="px-2 py-0.5 rounded-md bg-rose-50 text-rose-700 font-mono font-bold text-[10px]" x-text="ord.coupon_code + ' (-' + ord.discount_amount_formatted + ')'"></span>
                                    </template>
                                    <template x-if="!ord.coupon_code">
                                        <span class="text-stone-400">-</span>
                                    </template>
                                </td>
                                <td class="py-3.5 px-4 font-mono font-bold text-stone-900" x-text="ord.amount_formatted"></td>
                                <td class="py-3.5 px-4" x-text="ord.payment_type_label"></td>
                                <td class="py-3.5 px-4 text-stone-500 whitespace-nowrap" x-text="ord.created_at_formatted"></td>
                                <td class="py-3.5 px-4">
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold border"
                                          :class="ord.status_badge_color"
                                          x-text="ord.status_label"></span>
                                </td>
                                <td class="py-3.5 px-4 text-right whitespace-nowrap space-x-2">
                                    <template x-if="ord.status === 'pending'">
                                        <button type="button" @click="resumeOrder(ord)"
                                                class="px-2.5 py-1 bg-amber-600 hover:bg-amber-700 text-white rounded-lg text-[11px] font-bold shadow-2xs">
                                            Bayar
                                        </button>
                                    </template>
                                    <a :href="ord.invoice_url"
                                       class="px-2.5 py-1 bg-stone-100 hover:bg-stone-200 text-stone-800 rounded-lg text-[11px] font-semibold">
                                        Invoice
                                    </a>
                                </td>
                            </tr>
                        </template>
                    </tbody>
                </table>
            </div>
        </template>
    </div>

    {{-- ========================================================================= --}}
    {{-- NATIVE CUSTOM CHECKOUT DRAWER / MODAL --}}
    {{-- ========================================================================= --}}
    <div x-show="checkoutOpen"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="fixed inset-0 z-50 overflow-y-auto bg-stone-950/70 backdrop-blur-sm flex items-center justify-center p-4 sm:p-6"
         style="display: none;"
         @keydown.escape.window="closeCheckout()">

        <div class="relative w-full max-w-2xl bg-white rounded-3xl shadow-2xl border border-stone-200 overflow-hidden"
             @click.outside="closeCheckout()">
            
            {{-- Header --}}
            <div class="p-5 sm:p-6 bg-gradient-to-r from-stone-900 to-stone-800 text-white flex items-center justify-between">
                <div class="space-y-0.5">
                    <span class="text-[10px] font-mono font-bold text-rose-300 uppercase tracking-wider">Mayar Native Checkout</span>
                    <h2 class="text-lg font-bold" x-text="checkoutStep === 'payment_detail' ? 'Instruksi Pembayaran' : (checkoutStep === 'success' ? 'Pembayaran Berhasil!' : 'Konfirmasi Checkout Upgrade')"></h2>
                </div>
                <button type="button" @click="closeCheckout()"
                        class="w-9 h-9 rounded-full bg-white/10 hover:bg-white/20 text-white flex items-center justify-center cursor-pointer transition-colors">
                    ✕
                </button>
            </div>

            {{-- Body --}}
            <div class="p-6 sm:p-8 space-y-6 max-h-[80vh] overflow-y-auto">

                {{-- STEP 1: FORM CHECKOUT --}}
                <template x-if="checkoutStep === 'form'">
                    <div class="space-y-6">
                        {{-- Plan Summary Banner --}}
                        <div class="p-4 bg-rose-50/70 border border-rose-200 rounded-2xl flex items-center justify-between">
                            <div>
                                <span class="text-[10px] uppercase font-bold text-rose-700 tracking-wider">Paket Yang Dipilih:</span>
                                <h4 class="text-base font-extrabold text-stone-900" x-text="selectedPlanName"></h4>
                            </div>
                            <div class="text-right">
                                <span class="text-[10px] uppercase font-bold text-stone-400 tracking-wider">Harga Asli:</span>
                                <div class="text-base font-mono font-black text-stone-900" x-text="selectedPlanPriceFormatted"></div>
                            </div>
                        </div>

                        {{-- Payment Category & Methods Selection --}}
                        <div class="space-y-3">
                            <label class="block text-xs font-bold uppercase tracking-wider text-stone-600">
                                Pilih Metode Pembayaran
                            </label>

                            {{-- Category Tabs --}}
                            <div class="grid grid-cols-4 gap-2 bg-stone-100 p-1 rounded-2xl">
                                <button type="button" @click="selectedCategory = 'qris'; selectedMethod = 'qris'"
                                        class="py-2 px-2 rounded-xl text-xs font-bold transition-all text-center"
                                        :class="selectedCategory === 'qris' ? 'bg-white text-stone-900 shadow-sm' : 'text-stone-500 hover:text-stone-800'">
                                    📱 QRIS
                                </button>
                                <button type="button" @click="selectedCategory = 'va'; selectedMethod = 'bca_va'"
                                        class="py-2 px-2 rounded-xl text-xs font-bold transition-all text-center"
                                        :class="selectedCategory === 'va' ? 'bg-white text-stone-900 shadow-sm' : 'text-stone-500 hover:text-stone-800'">
                                    🏦 Virtual Account
                                </button>
                                <button type="button" @click="selectedCategory = 'ewallet'; selectedMethod = 'gopay'"
                                        class="py-2 px-2 rounded-xl text-xs font-bold transition-all text-center"
                                        :class="selectedCategory === 'ewallet' ? 'bg-white text-stone-900 shadow-sm' : 'text-stone-500 hover:text-stone-800'">
                                    👛 E-Wallet
                                </button>
                                <button type="button" @click="selectedCategory = 'other'; selectedMethod = 'alfamart'"
                                        class="py-2 px-2 rounded-xl text-xs font-bold transition-all text-center"
                                        :class="selectedCategory === 'other' ? 'bg-white text-stone-900 shadow-sm' : 'text-stone-500 hover:text-stone-800'">
                                    🏪 Lainnya
                                </button>
                            </div>

                            {{-- Channel Options per Category --}}
                            <div class="space-y-2 pt-2">
                                {{-- QRIS Tab --}}
                                <div x-show="selectedCategory === 'qris'" class="space-y-2">
                                    <label class="flex items-center gap-3 p-3.5 rounded-2xl border-2 cursor-pointer transition-all"
                                           :class="selectedMethod === 'qris' ? 'border-rose-500 bg-rose-50/40 ring-1 ring-rose-500' : 'border-stone-200 hover:border-stone-300'">
                                        <input type="radio" name="payment_method" value="qris" x-model="selectedMethod" class="text-rose-600 focus:ring-rose-500">
                                        <div class="flex-1">
                                            <div class="flex items-center justify-between">
                                                <span class="font-bold text-xs text-stone-900">QRIS Instant (Rekomendasi)</span>
                                                <span class="px-2 py-0.5 rounded-full text-[9px] font-extrabold bg-emerald-100 text-emerald-800">Verifikasi Otomatis</span>
                                            </div>
                                            <p class="text-[11px] text-stone-500 mt-0.5">Scan via BCA Mobile, Livin' Mandiri, BRImo, BNI, GoPay, OVO, DANA, ShopeePay, LinkAja.</p>
                                        </div>
                                    </label>
                                </div>

                                {{-- Virtual Account Tab --}}
                                <div x-show="selectedCategory === 'va'" class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                                    @php
                                        $vaList = [
                                            ['code' => 'bca_va', 'name' => 'BCA Virtual Account', 'badge' => 'BCA'],
                                            ['code' => 'mandiri_va', 'name' => 'Mandiri Virtual Account', 'badge' => 'MANDIRI'],
                                            ['code' => 'bni_va', 'name' => 'BNI Virtual Account', 'badge' => 'BNI'],
                                            ['code' => 'bri_va', 'name' => 'BRI Virtual Account (BRIVA)', 'badge' => 'BRI'],
                                            ['code' => 'permata_va', 'name' => 'Permata Virtual Account', 'badge' => 'PERMATA'],
                                            ['code' => 'cimb_va', 'name' => 'CIMB Niaga VA', 'badge' => 'CIMB'],
                                            ['code' => 'bsi_va', 'name' => 'BSI Virtual Account', 'badge' => 'BSI'],
                                            ['code' => 'other_va', 'name' => 'Bank Lainnya (ATM Bersama/Prima)', 'badge' => 'LAINNYA'],
                                        ];
                                    @endphp
                                    @foreach($vaList as $va)
                                    <label class="flex items-center gap-3 p-3 rounded-2xl border-2 cursor-pointer transition-all"
                                           :class="selectedMethod === '{{ $va['code'] }}' ? 'border-rose-500 bg-rose-50/40 ring-1 ring-rose-500' : 'border-stone-200 hover:border-stone-300'">
                                        <input type="radio" name="payment_method" value="{{ $va['code'] }}" x-model="selectedMethod" class="text-rose-600 focus:ring-rose-500">
                                        <div class="flex-1">
                                            <span class="font-bold text-xs text-stone-900 block">{{ $va['name'] }}</span>
                                        </div>
                                    </label>
                                    @endforeach
                                </div>

                                {{-- E-Wallet Tab --}}
                                <div x-show="selectedCategory === 'ewallet'" class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                                    @php
                                        $ewalletList = [
                                            ['code' => 'gopay', 'name' => 'GoPay'],
                                            ['code' => 'shopeepay', 'name' => 'ShopeePay'],
                                            ['code' => 'dana', 'name' => 'DANA'],
                                            ['code' => 'ovo', 'name' => 'OVO'],
                                            ['code' => 'linkaja', 'name' => 'LinkAja'],
                                        ];
                                    @endphp
                                    @foreach($ewalletList as $ew)
                                    <label class="flex items-center gap-3 p-3 rounded-2xl border-2 cursor-pointer transition-all"
                                           :class="selectedMethod === '{{ $ew['code'] }}' ? 'border-rose-500 bg-rose-50/40 ring-1 ring-rose-500' : 'border-stone-200 hover:border-stone-300'">
                                        <input type="radio" name="payment_method" value="{{ $ew['code'] }}" x-model="selectedMethod" class="text-rose-600 focus:ring-rose-500">
                                        <div class="flex-1">
                                            <span class="font-bold text-xs text-stone-900 block">{{ $ew['name'] }}</span>
                                        </div>
                                    </label>
                                    @endforeach
                                </div>

                                {{-- Other / Retail Tab --}}
                                <div x-show="selectedCategory === 'other'" class="space-y-2">
                                    <label class="flex items-center gap-3 p-3.5 rounded-2xl border-2 cursor-pointer transition-all"
                                           :class="selectedMethod === 'alfamart' ? 'border-rose-500 bg-rose-50/40 ring-1 ring-rose-500' : 'border-stone-200 hover:border-stone-300'">
                                        <input type="radio" name="payment_method" value="alfamart" x-model="selectedMethod" class="text-rose-600 focus:ring-rose-500">
                                        <div class="flex-1">
                                            <span class="font-bold text-xs text-stone-900 block">Alfamart / AlfaMidi / Lawson</span>
                                            <p class="text-[11px] text-stone-500 mt-0.5">Bayar tunai melalui kasir gerai Alfamart terdekat.</p>
                                        </div>
                                    </label>
                                    <label class="flex items-center gap-3 p-3.5 rounded-2xl border-2 cursor-pointer transition-all"
                                           :class="selectedMethod === 'mayar_hosted' ? 'border-rose-500 bg-rose-50/40 ring-1 ring-rose-500' : 'border-stone-200 hover:border-stone-300'">
                                        <input type="radio" name="payment_method" value="mayar_hosted" x-model="selectedMethod" class="text-rose-600 focus:ring-rose-500">
                                        <div class="flex-1">
                                            <span class="font-bold text-xs text-stone-900 block">Portal Mayar (Semua Metode)</span>
                                            <p class="text-[11px] text-stone-500 mt-0.5">Buka halaman tagihan lengkap di portal resmi Mayar.</p>
                                        </div>
                                    </label>
                                </div>
                            </div>
                        </div>

                        {{-- Coupon Input Section --}}
                        <div class="p-4 bg-stone-50 rounded-2xl border border-stone-200 space-y-3">
                            <label class="block text-xs font-bold uppercase tracking-wider text-stone-700">
                                🎟️ Punya Kode Kupon Promo?
                            </label>
                            
                            <div class="flex items-center gap-2">
                                <input type="text"
                                       x-model="couponCode"
                                       :disabled="appliedCoupon !== null"
                                       placeholder="Contoh: TEMANHIDUP50"
                                       class="flex-1 px-3.5 py-2.5 bg-white border border-stone-300 rounded-xl text-xs font-mono font-bold uppercase focus:ring-2 focus:ring-rose-500 focus:border-rose-500 disabled:bg-stone-100 disabled:text-stone-500">
                                
                                <template x-if="!appliedCoupon">
                                    <button type="button"
                                            @click="applyCoupon()"
                                            :disabled="couponLoading"
                                            class="px-4 py-2.5 bg-stone-900 hover:bg-stone-800 text-white rounded-xl text-xs font-bold shadow-xs disabled:opacity-50 transition-colors">
                                        <span x-text="couponLoading ? 'Memeriksa...' : 'Terapkan'"></span>
                                    </button>
                                </template>
                                
                                <template x-if="appliedCoupon">
                                    <button type="button"
                                            @click="removeCoupon()"
                                            class="px-4 py-2.5 bg-rose-100 hover:bg-rose-200 text-rose-800 rounded-xl text-xs font-bold transition-colors">
                                        Hapus
                                    </button>
                                </template>
                            </div>

                            <template x-if="couponSuccess">
                                <div class="text-xs font-semibold text-emerald-700 flex items-center gap-1.5" x-text="'✓ ' + couponSuccess"></div>
                            </template>
                            <template x-if="couponError">
                                <div class="text-xs font-semibold text-rose-600 flex items-center gap-1.5" x-text="'✕ ' + couponError"></div>
                            </template>
                        </div>

                        {{-- Payment Price Breakdown --}}
                        <div class="p-4 bg-stone-900 text-white rounded-2xl space-y-2 text-xs">
                            <div class="flex items-center justify-between text-stone-300">
                                <span>Harga Paket</span>
                                <span class="font-mono font-semibold" x-text="selectedPlanPriceFormatted"></span>
                            </div>
                            <template x-if="couponDiscount > 0">
                                <div class="flex items-center justify-between text-emerald-400 font-semibold">
                                    <span x-text="'Diskon Kupon (' + (appliedCoupon ? appliedCoupon.coupon_code : '') + ')'"></span>
                                    <span class="font-mono" x-text="'- ' + couponDiscountFormatted"></span>
                                </div>
                            </template>
                            <div class="flex items-center justify-between text-stone-400">
                                <span>Biaya Gateway</span>
                                <span class="font-mono text-emerald-400">Rp 0 (Gratis)</span>
                            </div>
                            <div class="pt-2 border-t border-stone-800 flex items-center justify-between text-sm font-extrabold text-white">
                                <span>Total Pembayaran:</span>
                                <span class="text-lg font-mono text-rose-300 font-black" x-text="finalPriceFormatted"></span>
                            </div>
                        </div>

                        {{-- Terms Agreement --}}
                        <label class="flex items-start gap-2.5 cursor-pointer text-xs text-stone-600">
                            <input type="checkbox" x-model="termsAccepted" class="mt-0.5 rounded border-stone-300 text-rose-600 focus:ring-rose-500">
                            <span>Saya menyetujui <a href="{{ route('pages.terms') }}" target="_blank" class="text-rose-600 underline">Syarat & Ketentuan</a> serta <a href="{{ route('pages.privacy') }}" target="_blank" class="text-rose-600 underline">Kebijakan Privasi</a> TemanHidup.</span>
                        </label>

                        {{-- Submit Button --}}
                        <button type="button"
                                @click="submitCheckout()"
                                :disabled="isProcessing || !termsAccepted"
                                class="w-full py-3.5 bg-gradient-to-r from-rose-600 to-rose-700 hover:from-rose-700 hover:to-rose-800 text-white rounded-2xl text-xs font-extrabold shadow-lg hover:shadow-xl transition-all disabled:opacity-50 flex items-center justify-center gap-2 cursor-pointer">
                            <svg x-show="isProcessing" class="animate-spin h-4 w-4 text-white" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path>
                            </svg>
                            <span x-text="isProcessing ? 'Menghubungkan ke Gateway Mayar...' : 'Bayar Sekarang (' + finalPriceFormatted + ')'"></span>
                        </button>
                    </div>
                </template>

                {{-- STEP 2: IN-APP PAYMENT INSTRUMENT DETAILS --}}
                <template x-if="checkoutStep === 'payment_detail'">
                    <div class="space-y-6">
                        
                        {{-- Status & Expiry Bar --}}
                        <div class="p-4 bg-gradient-to-r from-amber-50 to-orange-50 border border-amber-200 rounded-2xl flex items-center justify-between">
                            <div class="space-y-0.5">
                                <span class="text-[10px] font-extrabold text-amber-800 uppercase tracking-wider">Menunggu Pembayaran</span>
                                <div class="text-xs font-mono font-bold text-stone-900" x-text="'#' + orderNumber"></div>
                            </div>
                            <div class="text-right">
                                <span class="text-[10px] font-bold text-amber-800 uppercase tracking-wider">Batas Waktu:</span>
                                <div class="text-sm font-mono font-black text-amber-900" x-text="expiryCountdown"></div>
                            </div>
                        </div>

                        {{-- Total Amount Highlight --}}
                        <div class="p-4 bg-stone-900 text-white rounded-2xl flex items-center justify-between">
                            <div>
                                <span class="text-[10px] uppercase font-bold text-stone-400 tracking-wider">Total yang Harus Dibayar:</span>
                                <div class="text-xl font-mono font-black text-rose-300" x-text="orderAmountFormatted || chargeData.amount_formatted"></div>
                            </div>
                            <button type="button" @click="copyToClipboard(chargeData.amount, 'amount')"
                                    class="px-3 py-1.5 bg-white/10 hover:bg-white/20 text-white rounded-xl text-xs font-bold transition-colors">
                                <span x-text="copiedAmount ? '✓ Tersalin!' : '📋 Salin'"></span>
                            </button>
                        </div>

                        {{-- QRIS View --}}
                        <template x-if="selectedMethod === 'qris' && chargeData">
                            <div class="p-6 bg-stone-50 rounded-3xl border border-stone-200 text-center space-y-4">
                                <span class="px-3 py-1 rounded-full bg-rose-100 text-rose-800 text-[11px] font-extrabold">
                                    Scan QRIS dengan Semua Aplikasi Bank / E-Wallet
                                </span>
                                
                                <div class="flex justify-center py-2">
                                    <div class="p-3 bg-white rounded-2xl border-2 border-stone-300 shadow-md inline-block">
                                        <img :src="chargeData.qr_url" alt="QRIS Code" class="w-56 h-56 object-contain">
                                    </div>
                                </div>

                                <p class="text-xs text-stone-600 max-w-sm mx-auto">
                                    Buka aplikasi BCA Mobile, Livin' Mandiri, BRImo, BNI, GoPay, OVO, DANA, ShopeePay, lalu scan QR di atas.
                                </p>
                            </div>
                        </template>

                        {{-- Virtual Account View --}}
                        <template x-if="selectedMethod.includes('_va') && chargeData">
                            <div class="p-6 bg-stone-50 rounded-3xl border border-stone-200 space-y-4">
                                <div class="text-center space-y-1">
                                    <span class="px-3 py-1 rounded-full bg-stone-200 text-stone-800 text-[11px] font-extrabold uppercase" x-text="chargeData.bank_name || selectedMethod"></span>
                                    <p class="text-xs text-stone-500">Nomor Virtual Account:</p>
                                </div>

                                <div class="p-4 bg-white rounded-2xl border border-stone-200 flex items-center justify-between">
                                    <span class="text-xl sm:text-2xl font-mono font-black text-stone-900 tracking-wider" x-text="chargeData.va_number || '880182910291'"></span>
                                    <button type="button" @click="copyToClipboard(chargeData.va_number, 'va')"
                                            class="px-4 py-2 bg-rose-600 hover:bg-rose-700 text-white rounded-xl text-xs font-bold shadow-xs cursor-pointer">
                                        <span x-text="copiedVa ? '✓ Tersalin!' : '📋 Salin'"></span>
                                    </button>
                                </div>
                            </div>
                        </template>

                        {{-- Other Methods / Alfamart View --}}
                        <template x-if="selectedMethod === 'alfamart' && chargeData">
                            <div class="p-6 bg-stone-50 rounded-3xl border border-stone-200 space-y-4">
                                <div class="text-center space-y-1">
                                    <span class="px-3 py-1 rounded-full bg-rose-100 text-rose-800 text-[11px] font-extrabold">Gerai Alfamart</span>
                                    <p class="text-xs text-stone-500">Tunjukkan Kode Pembayaran ke Kasir Alfamart:</p>
                                </div>
                                <div class="p-4 bg-white rounded-2xl border border-stone-200 flex items-center justify-between">
                                    <span class="text-xl font-mono font-black text-stone-900" x-text="chargeData.va_number || 'ALFA-' + orderNumber"></span>
                                    <button type="button" @click="copyToClipboard(chargeData.va_number || ('ALFA-' + orderNumber), 'va')"
                                            class="px-4 py-2 bg-rose-600 hover:bg-rose-700 text-white rounded-xl text-xs font-bold">
                                        <span x-text="copiedVa ? '✓ Tersalin!' : '📋 Salin'"></span>
                                    </button>
                                </div>
                            </div>
                        </template>

                        {{-- Direct Actions: Mayar Portal, Change Method, Check Status --}}
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-2.5 pt-2">
                            <template x-if="chargeData && chargeData.payment_url">
                                <a :href="chargeData.payment_url" target="_blank"
                                   class="py-3 px-3 bg-stone-900 hover:bg-stone-800 text-white rounded-xl text-xs font-bold text-center shadow-xs flex items-center justify-center gap-1.5">
                                    <span>🌐 Portal Mayar &rarr;</span>
                                </a>
                            </template>

                            <button type="button" @click="changeMethodModalOpen = true; newSelectedMethod = selectedMethod"
                                    class="py-3 px-3 bg-white border border-stone-300 hover:bg-stone-50 text-stone-800 rounded-xl text-xs font-bold text-center shadow-2xs cursor-pointer">
                                🔄 Ganti Metode
                            </button>

                            <button type="button" @click="syncCurrentOrder()"
                                    :disabled="isCheckingStatus"
                                    class="py-3 px-3 bg-amber-600 hover:bg-amber-700 text-white rounded-xl text-xs font-bold text-center shadow-xs cursor-pointer disabled:opacity-50">
                                <span x-text="isCheckingStatus ? 'Memeriksa...' : '✓ Cek Status'"></span>
                            </button>
                        </div>

                        {{-- Instructions Accordion --}}
                        <div class="p-4 bg-stone-50 rounded-2xl border border-stone-200 text-xs text-stone-600 space-y-2">
                            <p class="font-bold text-stone-800">Petunjuk Pembayaran:</p>
                            <template x-if="chargeData && chargeData.instructions && chargeData.instructions.steps">
                                <ol class="list-decimal list-inside space-y-1.5 text-stone-600">
                                    <template x-for="(step, idx) in chargeData.instructions.steps" :key="idx">
                                        <li x-text="step"></li>
                                    </template>
                                </ol>
                            </template>
                        </div>

                        {{-- Cancel Option --}}
                        <div class="text-center pt-2">
                            <button type="button" @click="cancelCurrentOrder()"
                                    class="text-xs text-stone-400 hover:text-rose-600 underline font-medium">
                                Batalkan Pesanan Ini
                            </button>
                        </div>
                    </div>
                </template>

                {{-- STEP 3: SUCCESS STATE --}}
                <template x-if="checkoutStep === 'success'">
                    <div class="py-8 text-center space-y-4">
                        <div class="w-16 h-16 rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center mx-auto text-3xl">
                            ✓
                        </div>
                        <h3 class="text-xl font-black text-stone-900">Pembayaran Berhasil Diverifikasi!</h3>
                        <p class="text-xs text-stone-600 max-w-md mx-auto">
                            Selamat! Akun Anda telah berhasil di-upgrade. Seluruh fitur eksklusif paket Anda telah aktif secara otomatis.
                        </p>
                        <button type="button" @click="window.location.reload()"
                                class="px-6 py-3 bg-stone-900 hover:bg-stone-800 text-white rounded-2xl text-xs font-bold shadow-md">
                            Kembali ke Dashboard
                        </button>
                    </div>
                </template>

            </div>
        </div>
    </div>

    {{-- ========================================================================= --}}
    {{-- MODAL: GANTI METODE PEMBAYARAN --}}
    {{-- ========================================================================= --}}
    <div x-show="changeMethodModalOpen"
         x-transition
         class="fixed inset-0 z-60 overflow-y-auto bg-stone-950/80 backdrop-blur-sm flex items-center justify-center p-4"
         style="display: none;">
        
        <div class="relative w-full max-w-md bg-white rounded-3xl p-6 space-y-5 shadow-2xl border border-stone-200">
            <div class="flex items-center justify-between border-b border-stone-100 pb-3">
                <h3 class="text-sm font-bold text-stone-900">Ganti Metode Pembayaran</h3>
                <button type="button" @click="changeMethodModalOpen = false" class="text-stone-400 hover:text-stone-600">✕</button>
            </div>

            <div class="space-y-2 max-h-72 overflow-y-auto pr-1">
                <label class="flex items-center gap-3 p-3 rounded-xl border cursor-pointer hover:bg-stone-50"
                       :class="newSelectedMethod === 'qris' ? 'border-rose-500 bg-rose-50/40' : 'border-stone-200'">
                    <input type="radio" name="change_method" value="qris" x-model="newSelectedMethod" class="text-rose-600">
                    <span class="text-xs font-bold text-stone-800">QRIS Instant (Semua Bank & E-Wallet)</span>
                </label>
                <label class="flex items-center gap-3 p-3 rounded-xl border cursor-pointer hover:bg-stone-50"
                       :class="newSelectedMethod === 'bca_va' ? 'border-rose-500 bg-rose-50/40' : 'border-stone-200'">
                    <input type="radio" name="change_method" value="bca_va" x-model="newSelectedMethod" class="text-rose-600">
                    <span class="text-xs font-bold text-stone-800">BCA Virtual Account</span>
                </label>
                <label class="flex items-center gap-3 p-3 rounded-xl border cursor-pointer hover:bg-stone-50"
                       :class="newSelectedMethod === 'mandiri_va' ? 'border-rose-500 bg-rose-50/40' : 'border-stone-200'">
                    <input type="radio" name="change_method" value="mandiri_va" x-model="newSelectedMethod" class="text-rose-600">
                    <span class="text-xs font-bold text-stone-800">Mandiri Virtual Account</span>
                </label>
                <label class="flex items-center gap-3 p-3 rounded-xl border cursor-pointer hover:bg-stone-50"
                       :class="newSelectedMethod === 'bni_va' ? 'border-rose-500 bg-rose-50/40' : 'border-stone-200'">
                    <input type="radio" name="change_method" value="bni_va" x-model="newSelectedMethod" class="text-rose-600">
                    <span class="text-xs font-bold text-stone-800">BNI Virtual Account</span>
                </label>
                <label class="flex items-center gap-3 p-3 rounded-xl border cursor-pointer hover:bg-stone-50"
                       :class="newSelectedMethod === 'bri_va' ? 'border-rose-500 bg-rose-50/40' : 'border-stone-200'">
                    <input type="radio" name="change_method" value="bri_va" x-model="newSelectedMethod" class="text-rose-600">
                    <span class="text-xs font-bold text-stone-800">BRI Virtual Account (BRIVA)</span>
                </label>
                <label class="flex items-center gap-3 p-3 rounded-xl border cursor-pointer hover:bg-stone-50"
                       :class="newSelectedMethod === 'permata_va' ? 'border-rose-500 bg-rose-50/40' : 'border-stone-200'">
                    <input type="radio" name="change_method" value="permata_va" x-model="newSelectedMethod" class="text-rose-600">
                    <span class="text-xs font-bold text-stone-800">Permata Virtual Account</span>
                </label>
                <label class="flex items-center gap-3 p-3 rounded-xl border cursor-pointer hover:bg-stone-50"
                       :class="newSelectedMethod === 'gopay' ? 'border-rose-500 bg-rose-50/40' : 'border-stone-200'">
                    <input type="radio" name="change_method" value="gopay" x-model="newSelectedMethod" class="text-rose-600">
                    <span class="text-xs font-bold text-stone-800">GoPay</span>
                </label>
                <label class="flex items-center gap-3 p-3 rounded-xl border cursor-pointer hover:bg-stone-50"
                       :class="newSelectedMethod === 'shopeepay' ? 'border-rose-500 bg-rose-50/40' : 'border-stone-200'">
                    <input type="radio" name="change_method" value="shopeepay" x-model="newSelectedMethod" class="text-rose-600">
                    <span class="text-xs font-bold text-stone-800">ShopeePay</span>
                </label>
            </div>

            <div class="flex items-center justify-end gap-2 pt-2 border-t border-stone-100">
                <button type="button" @click="changeMethodModalOpen = false"
                        class="px-4 py-2 bg-stone-100 hover:bg-stone-200 text-stone-700 rounded-xl text-xs font-bold">
                    Batal
                </button>
                <button type="button" @click="changePaymentMethod(newSelectedMethod)"
                        :disabled="isProcessing"
                        class="px-4 py-2 bg-rose-600 hover:bg-rose-700 text-white rounded-xl text-xs font-bold shadow-xs disabled:opacity-50">
                    Simpan Perubahan
                </button>
            </div>
        </div>
    </div>

</div>
@endsection
