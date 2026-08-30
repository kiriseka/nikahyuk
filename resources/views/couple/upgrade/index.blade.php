@extends('couple.layouts.dashboard')
@section('title', 'Pilihan Paket & Upgrade Akun')

@section('dashboard-content')
<div class="space-y-8" x-data="{
    checkoutModalOpen: false,
    step: 'select', // 'select' | 'instructions'
    selectedPlan: null,
    selectedPlanName: '',
    selectedPlanPrice: 0,
    selectedPlanPriceFormatted: '',
    originalPlanPrice: 0,
    originalPlanPriceFormatted: '',
    selectedPaymentMethod: '',
    selectedPaymentMethodName: '',
    selectedCategory: 'all',
    termsAccepted: false,
    isProcessing: false,
    isLoadingMethods: false,
    isSyncing: false,
    isPaidSuccess: false,
    copiedVa: false,
    copiedAmount: false,
    activeAccordion: 0,
    showComparison: false,
    pollingInterval: null,
    activeMethods: {{ Js::from($activePaymentMethods) }},
    
    // Coupon State
    couponInput: '',
    appliedCoupon: null,
    isCheckingCoupon: false,
    couponError: '',
    couponSuccess: '',

    checkoutData: {
        order_id: null,
        order_number: '',
        amount: 0,
        amount_formatted: '',
        original_amount: 0,
        original_amount_formatted: '',
        discount_amount: 0,
        discount_amount_formatted: '',
        coupon_code: null,
        plan_name: '',
        reference: '',
        va_number: null,
        qr_string: null,
        payment_url: '',
        payment_method: '',
        payment_name: '',
        payment_image: '',
        expiry_formatted: '',
        expiry_timestamp: 0,
        instructions: []
    },

    openCheckout(code, name, price, priceFormatted) {
        this.selectedPlan = code;
        this.selectedPlanName = name;
        this.originalPlanPrice = price;
        this.originalPlanPriceFormatted = priceFormatted;
        this.selectedPlanPrice = price;
        this.selectedPlanPriceFormatted = priceFormatted;
        this.termsAccepted = false;
        this.selectedCategory = 'all';
        this.step = 'select';
        this.isPaidSuccess = false;
        this.couponInput = '';
        this.appliedCoupon = null;
        this.couponError = '';
        this.couponSuccess = '';
        this.isLoadingMethods = true;
        this.checkoutModalOpen = true;
        this.stopPolling();

        // Fetch live active payment methods from Duitku in realtime
        this.fetchPaymentMethods(price);
    },

    fetchPaymentMethods(amount) {
        this.isLoadingMethods = true;
        fetch('{{ route('couple.upgrade.payment-methods', $couple) }}?amount=' + amount)
            .then(res => res.json())
            .then(data => {
                this.isLoadingMethods = false;
                if (data.status === 'success' && Array.isArray(data.methods)) {
                    this.activeMethods = data.methods;
                    if (this.activeMethods.length > 0) {
                        this.selectedPaymentMethod = this.activeMethods[0].paymentMethod;
                        this.selectedPaymentMethodName = this.activeMethods[0].paymentName;
                    } else {
                        this.selectedPaymentMethod = '';
                        this.selectedPaymentMethodName = '';
                    }
                }
            })
            .catch(err => {
                this.isLoadingMethods = false;
                console.error('Error fetching realtime Duitku payment methods:', err);
                if (this.activeMethods.length > 0) {
                    this.selectedPaymentMethod = this.activeMethods[0].paymentMethod;
                    this.selectedPaymentMethodName = this.activeMethods[0].paymentName;
                }
            });
    },

    applyCoupon() {
        if (!this.couponInput.trim()) {
            this.couponError = 'Silakan masukkan kode kupon.';
            return;
        }

        this.isCheckingCoupon = true;
        this.couponError = '';
        this.couponSuccess = '';

        fetch('{{ route('couple.upgrade.validate-coupon', $couple) }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json'
            },
            body: JSON.stringify({
                code: this.couponInput.trim(),
                plan: this.selectedPlan
            })
        })
        .then(res => res.json().then(data => ({ ok: res.ok, data })))
        .then(({ ok, data }) => {
            this.isCheckingCoupon = false;
            if (ok && data.valid) {
                this.appliedCoupon = data;
                this.couponSuccess = data.message;
                this.couponError = '';
                this.selectedPlanPrice = data.final_amount;
                this.selectedPlanPriceFormatted = data.final_amount_formatted;

                if (data.final_amount > 0) {
                    this.fetchPaymentMethods(data.final_amount);
                }
            } else {
                this.couponError = data.message || 'Kode kupon tidak valid atau tidak dapat digunakan.';
                this.couponSuccess = '';
            }
        })
        .catch(err => {
            this.isCheckingCoupon = false;
            this.couponError = 'Gagal memeriksa kupon. Silakan coba lagi.';
        });
    },

    removeCoupon() {
        this.appliedCoupon = null;
        this.couponInput = '';
        this.couponError = '';
        this.couponSuccess = '';
        this.selectedPlanPrice = this.originalPlanPrice;
        this.selectedPlanPriceFormatted = this.originalPlanPriceFormatted;
        this.fetchPaymentMethods(this.originalPlanPrice);
    },

    selectMethod(method) {
        this.selectedPaymentMethod = method.paymentMethod;
        this.selectedPaymentMethodName = method.paymentName;
    },

    get filteredMethods() {
        if (this.selectedCategory === 'all') {
            return this.activeMethods;
        }
        return this.activeMethods.filter(m => m.category === this.selectedCategory);
    },

    get availableCategories() {
        const cats = new Set();
        this.activeMethods.forEach(m => {
            if (m.category) cats.add(m.category);
        });
        return Array.from(cats);
    },

    countInCategory(cat) {
        if (cat === 'all') return this.activeMethods.length;
        return this.activeMethods.filter(m => m.category === cat).length;
    },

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
    },

    submitCheckout() {
        // If not free, require payment method
        const isFree = this.appliedCoupon ? this.appliedCoupon.is_free : (this.selectedPlanPrice <= 0);

        if (!isFree && !this.selectedPaymentMethod) {
            alert('Silakan pilih salah satu saluran metode pembayaran yang tersedia terlebih dahulu.');
            return;
        }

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
                payment_method: this.selectedPaymentMethod,
                coupon_code: this.appliedCoupon ? this.appliedCoupon.coupon_code : null,
                terms_accepted: 1
            })
        })
        .then(res => res.json())
        .then(data => {
            this.isProcessing = false;
            if (data.status === 'free_activated') {
                alert(data.message || 'Paket berhasil diaktifkan!');
                window.location.reload();
                return;
            }

            if (data.status === 'success') {
                // Switch seamlessly to 100% Native Custom Payment UI
                this.checkoutData = data;
                this.step = 'instructions';
                this.activeAccordion = 0;

                // Start automatic background polling for payment completion
                this.startPolling(data.order_id);
            } else {
                alert(data.message || 'Terjadi kesalahan saat memproses order.');
            }
        })
        .catch(err => {
            this.isProcessing = false;
            console.error(err);
            alert('Gagal memproses transaksi. Silakan coba kembali.');
        });
    },

    startPolling(orderId) {
        this.stopPolling();
        const syncUrl = '{{ url('/') }}/{{ $couple->slug }}/upgrade/orders/' + orderId + '/sync';

        this.pollingInterval = setInterval(() => {
            fetch(syncUrl, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                }
            })
            .then(res => res.json())
            .then(resData => {
                if (resData.is_paid) {
                    this.stopPolling();
                    this.isPaidSuccess = true;
                    setTimeout(() => {
                        window.location.reload();
                    }, 2000);
                }
            })
            .catch(() => {});
        }, 7000);
    },

    stopPolling() {
        if (this.pollingInterval) {
            clearInterval(this.pollingInterval);
            this.pollingInterval = null;
        }
    },

    manualCheckStatus() {
        if (!this.checkoutData.order_id || this.isSyncing) return;
        this.isSyncing = true;
        const syncUrl = '{{ url('/') }}/{{ $couple->slug }}/upgrade/orders/' + this.checkoutData.order_id + '/sync';

        fetch(syncUrl, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json'
            }
        })
        .then(res => res.json())
        .then(resData => {
            this.isSyncing = false;
            if (resData.is_paid) {
                this.isPaidSuccess = true;
                this.stopPolling();
                setTimeout(() => {
                    window.location.reload();
                }, 1500);
            } else {
                alert('Status Pembayaran: ' + (resData.status_label || 'Menunggu Pembayaran') + '. Jika Anda sudah mentransfer, mohon tunggu beberapa saat agar jaringan bank memproses verifikasi.');
            }
        })
        .catch(err => {
            this.isSyncing = false;
            alert('Gagal memeriksa status. Silakan coba sesaat lagi.');
        });
    }
}">

    {{-- Header Banner --}}
    @if($couple->isHighestTier())
    <div class="bg-gradient-to-r from-amber-500/15 via-yellow-500/10 to-amber-500/15 border border-amber-300 rounded-3xl p-5 sm:p-7 shadow-xs flex flex-col sm:flex-row items-start sm:items-center justify-between gap-5">
        <div class="flex items-center gap-4">
            <div class="w-12 h-12 sm:w-14 sm:h-14 rounded-2xl bg-gradient-to-br from-amber-500 to-amber-600 text-white flex items-center justify-center text-2xl sm:text-3xl shrink-0 shadow-sm ring-4 ring-amber-100">
                👑
            </div>
            <div class="space-y-1">
                <div class="flex items-center gap-2 flex-wrap">
                    <h2 class="text-base sm:text-lg font-bold text-stone-900">Paket Tertinggi Aktif: {{ $currentTier->name }}</h2>
                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-amber-200 text-amber-900 uppercase tracking-wider">Maksimal</span>
                </div>
                <p class="text-xs sm:text-sm text-stone-600 leading-relaxed">
                    Selamat! Akun Anda telah memiliki akses lengkap {{ $brandSetting->brand_name ?? 'TemanHidup' }} mencakup 16+ tema adat 3D tanpa batas, upload custom musik, kuota tamu unlimited, dan white-label bebas watermark.
                </p>
            </div>
        </div>
        <span class="px-4 py-2 rounded-xl bg-white/90 border border-amber-300 text-amber-900 font-bold text-xs shrink-0 whitespace-nowrap shadow-2xs flex items-center gap-1.5 self-stretch sm:self-auto justify-center">
            <span class="text-emerald-600 font-extrabold">✓</span> Semua Fitur Terbuka
        </span>
    </div>
    @else
    <div class="bg-white border border-stone-200/80 rounded-3xl p-5 sm:p-8 shadow-xs relative overflow-hidden">
        <div class="relative z-10 max-w-2xl">
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold {{ $currentTier->code === 'silver' ? 'bg-slate-100 text-slate-900 border border-slate-300' : ($currentTier->code === 'bronze' ? 'bg-amber-100 text-amber-900 border border-amber-300' : 'bg-stone-100 text-stone-700 border border-stone-200') }} mb-3.5">
                <span>Paket Aktif: <strong>{{ $currentTier->name }}</strong></span>
            </span>

            <h1 class="text-2xl sm:text-3xl font-light text-stone-900" style="font-family: 'Cormorant Garamond', serif; font-weight: 600;">
                Pilih Paket Sesuai Kebutuhan Hari Bahagia Anda
            </h1>
            <p class="text-xs sm:text-sm text-stone-500 mt-2 leading-relaxed">
                Tingkatkan kuota tamu, buka seluruh tema adat mewah beranimasi 3D, upload lagu pilihan Anda sendiri, dan nikmati kemudahan pembayaran resmi terenkripsi via Duitku Payment Gateway.
            </p>
        </div>

        <div class="absolute -right-8 -bottom-8 opacity-10 pointer-events-none text-8xl sm:text-9xl select-none">
            💍
        </div>
    </div>
    @endif

    {{-- Pricing Cards Grid --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-5 sm:gap-6">
        @foreach($tiers as $tier)
        @php
            $isCurrent = $couple->plan === $tier->code || ($couple->plan === 'premium' && $tier->code === 'gold');
            $isPopular = $tier->code === 'silver';
            $isGold = $tier->code === 'gold';
            $isFree = $tier->price <= 0;
            $canUpgrade = $couple->canUpgradeTo($tier);
        @endphp

        <div class="bg-white rounded-3xl border transition-all duration-200 flex flex-col justify-between relative shadow-xs hover:shadow-md {{ $isCurrent ? 'ring-2 ring-stone-900 border-stone-900' : ($isPopular ? 'border-amber-400 ring-2 ring-amber-400/20' : ($isGold ? 'border-amber-600 ring-2 ring-amber-600/30 bg-gradient-to-b from-amber-50/40 via-white to-white' : 'border-stone-200/80')) }}">
            
            {{-- Popular / Best Value Ribbon --}}
            @if($isPopular)
            <div class="absolute -top-3 left-1/2 -translate-x-1/2 bg-amber-500 text-white font-bold text-[10px] tracking-wider uppercase px-3.5 py-0.5 rounded-full shadow-xs whitespace-nowrap">
                ⭐ Paling Populer
            </div>
            @elseif($isGold)
            <div class="absolute -top-3 left-1/2 -translate-x-1/2 bg-amber-600 text-white font-bold text-[10px] tracking-wider uppercase px-3.5 py-0.5 rounded-full shadow-xs whitespace-nowrap">
                👑 Flagship VIP
            </div>
            @endif

            <div class="p-5 sm:p-6">
                {{-- Header --}}
                <div class="mb-4">
                    <div class="flex items-center justify-between gap-2">
                        <h3 class="text-lg font-bold text-stone-900">{{ $tier->name }}</h3>
                        @if($isCurrent)
                        <span class="px-2.5 py-0.5 bg-stone-900 text-white text-[10px] font-semibold rounded-md">
                            Aktif
                        </span>
                        @endif
                    </div>
                    <p class="text-xs text-stone-500 mt-1 min-h-[32px] leading-relaxed">{{ $tier->description }}</p>
                </div>

                {{-- Price Tag --}}
                <div class="my-4 pb-4 border-b border-stone-100">
                    <div class="flex items-baseline gap-1">
                        <span class="text-2xl sm:text-3xl font-extrabold text-stone-900">{{ $tier->price_formatted }}</span>
                    </div>
                    <span class="text-[11px] text-stone-400 font-medium">Bayar 1x / Selamanya</span>
                </div>

                {{-- Features Checklist --}}
                <ul class="space-y-3 text-xs text-stone-600">
                    <li class="flex items-start gap-2.5">
                        <span class="text-emerald-500 font-bold shrink-0">✓</span>
                        <span><strong>{{ $tier->max_guests ? $tier->max_guests . ' Tamu' : 'Unlimited Tamu' }}</strong></span>
                    </li>
                    <li class="flex items-start gap-2.5">
                        <span class="text-emerald-500 font-bold shrink-0">✓</span>
                        <span><strong>{{ $tier->max_gallery_photos ? $tier->max_gallery_photos . ' Foto Prewedding' : 'Unlimited Foto Galeri' }}</strong></span>
                    </li>
                    <li class="flex items-start gap-2.5">
                        <span class="text-emerald-500 font-bold shrink-0">✓</span>
                        <span><strong>{{ $tier->max_events ? $tier->max_events . ' Sesi Acara' : 'Unlimited Sesi Acara' }}</strong></span>
                    </li>
                    <li class="flex items-start gap-2.5">
                        <span class="text-emerald-500 font-bold shrink-0">✓</span>
                        <span>{{ $tier->max_gift_accounts ? $tier->max_gift_accounts . ' Rekening Hadiah' : 'Unlimited Rekening & QRIS' }}</span>
                    </li>

                    {{-- Theme access --}}
                    <li class="flex items-start gap-2.5">
                        <span class="text-emerald-500 font-bold shrink-0">✓</span>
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
                    <li class="flex items-start gap-2.5">
                        @if($tier->can_custom_music)
                            <span class="text-emerald-500 font-bold shrink-0">✓</span>
                            <span>Upload MP3 Sendiri + Katalog</span>
                        @else
                            <span class="text-stone-300 font-bold shrink-0">✕</span>
                            <span class="text-stone-400">Hanya Musik Bawaan</span>
                        @endif
                    </li>

                    {{-- Watermark Branding --}}
                    <li class="flex items-start gap-2.5">
                        @if($tier->can_remove_watermark)
                            <span class="text-emerald-600 font-bold shrink-0">✓</span>
                            <span class="text-emerald-800 font-semibold">100% Bebas Hapus Watermark</span>
                        @else
                            <span class="text-stone-400 font-medium shrink-0">ℹ</span>
                            <span class="text-stone-500">Watermark {{ $brandSetting->brand_name ?? 'TemanHidup' }}</span>
                        @endif
                    </li>
                </ul>
            </div>

            {{-- Action Button --}}
            <div class="p-5 sm:p-6 pt-0 mt-2">
                @if($isCurrent)
                <button type="button" disabled
                        class="w-full min-h-[44px] py-2.5 px-4 bg-stone-100 text-stone-600 rounded-2xl text-xs font-bold border border-stone-200 cursor-not-allowed flex items-center justify-center gap-1.5">
                    <span>✓ Paket Sedang Aktif</span>
                </button>
                @elseif($couple->isHighestTier())
                <button type="button" disabled
                        class="w-full min-h-[44px] py-2.5 px-4 bg-stone-50 text-stone-400 rounded-2xl text-xs font-medium border border-stone-200/60 cursor-not-allowed text-center">
                    Termasuk di Paket Anda
                </button>
                @elseif(! $canUpgrade)
                <button type="button" disabled
                        class="w-full min-h-[44px] py-2.5 px-4 bg-stone-50 text-stone-400 rounded-2xl text-xs font-medium border border-stone-200/60 cursor-not-allowed text-center">
                    Paket Lebih Rendah
                </button>
                @else
                <button type="button"
                        @click="openCheckout('{{ $tier->code }}', '{{ $tier->name }}', {{ $tier->price }}, '{{ $tier->price_formatted }}')"
                        class="w-full min-h-[44px] py-2.5 px-4 rounded-2xl text-xs font-bold transition-all shadow-xs cursor-pointer flex items-center justify-center gap-1.5 {{ $isGold ? 'bg-amber-600 hover:bg-amber-700 text-white shadow-amber-600/20' : ($isPopular ? 'bg-amber-600 hover:bg-amber-700 text-white shadow-amber-600/20' : 'bg-stone-900 hover:bg-stone-800 text-white') }}">
                    <span>Upgrade ke {{ $tier->name }}</span>
                    <span>&rarr;</span>
                </button>
                @endif
            </div>

        </div>
        @endforeach
    </div>

    {{-- Collapsible Full Feature Comparison Matrix --}}
    <div class="bg-white border border-stone-200/80 rounded-3xl overflow-hidden shadow-xs">
        <button type="button" @click="showComparison = !showComparison"
                class="w-full p-5 sm:p-6 flex items-center justify-between text-left hover:bg-stone-50/70 transition-colors cursor-pointer">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-2xl bg-amber-50 text-amber-700 border border-amber-200 flex items-center justify-center text-lg shrink-0">
                    📊
                </div>
                <div>
                    <h3 class="text-sm sm:text-base font-bold text-stone-900">Bandingkan Fitur Seluruh Paket</h3>
                    <p class="text-xs text-stone-500">Lihat rincian batasan kuota dan kelengkapan fitur dari setiap tier</p>
                </div>
            </div>
            <div class="flex items-center gap-2">
                <span class="text-xs font-semibold text-stone-500 hidden sm:inline" x-text="showComparison ? 'Sembunyikan' : 'Tampilkan Matriks'"></span>
                <span class="w-8 h-8 rounded-full bg-stone-100 flex items-center justify-center text-stone-600 font-mono text-xs transition-transform duration-200"
                      :class="showComparison ? 'rotate-180' : ''">
                    ▼
                </span>
            </div>
        </button>

        <div x-show="showComparison" x-cloak class="border-t border-stone-100 p-4 sm:p-6 overflow-x-auto">
            <table class="w-full text-xs text-left min-w-[600px]">
                <thead>
                    <tr class="border-b border-stone-200 text-stone-400 uppercase text-[10px] tracking-wider">
                        <th class="py-3 px-3 font-semibold text-stone-700">Fitur &amp; Kemampuan</th>
                        <th class="py-3 px-3 text-center font-bold text-stone-900">Free</th>
                        <th class="py-3 px-3 text-center font-bold text-amber-800">Bronze</th>
                        <th class="py-3 px-3 text-center font-bold text-amber-600">Silver</th>
                        <th class="py-3 px-3 text-center font-bold text-amber-700">Gold VIP</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-100 text-stone-600">
                    <tr>
                        <td class="py-3 px-3 font-semibold text-stone-900">Masa Aktif Undangan</td>
                        <td class="py-3 px-3 text-center font-medium">Selamanya</td>
                        <td class="py-3 px-3 text-center font-medium">Selamanya</td>
                        <td class="py-3 px-3 text-center font-bold text-emerald-700">Selamanya</td>
                        <td class="py-3 px-3 text-center font-bold text-emerald-700">Selamanya</td>
                    </tr>
                    <tr>
                        <td class="py-3 px-3 font-semibold text-stone-900">Batas Kuota Tamu</td>
                        <td class="py-3 px-3 text-center">30 Tamu</td>
                        <td class="py-3 px-3 text-center">100 Tamu</td>
                        <td class="py-3 px-3 text-center font-bold">350 Tamu</td>
                        <td class="py-3 px-3 text-center font-bold text-amber-700">Unlimited</td>
                    </tr>
                    <tr>
                        <td class="py-3 px-3 font-semibold text-stone-900">Pilihan Tema Undangan</td>
                        <td class="py-3 px-3 text-center">3 Tema Dasar</td>
                        <td class="py-3 px-3 text-center">6 Tema</td>
                        <td class="py-3 px-3 text-center">10+ Tema Modern</td>
                        <td class="py-3 px-3 text-center font-bold text-amber-700">Semua 16+ Tema Adat 3D</td>
                    </tr>
                    <tr>
                        <td class="py-3 px-3 font-semibold text-stone-900">Foto Galeri Prewedding</td>
                        <td class="py-3 px-3 text-center">3 Foto</td>
                        <td class="py-3 px-3 text-center">8 Foto</td>
                        <td class="py-3 px-3 text-center">15 Foto</td>
                        <td class="py-3 px-3 text-center font-bold text-amber-700">Unlimited</td>
                    </tr>
                    <tr>
                        <td class="py-3 px-3 font-semibold text-stone-900">Upload Lagu MP3 Sendiri</td>
                        <td class="py-3 px-3 text-center text-stone-300">✕</td>
                        <td class="py-3 px-3 text-center text-stone-300">✕</td>
                        <td class="py-3 px-3 text-center text-emerald-600 font-bold">✓</td>
                        <td class="py-3 px-3 text-center text-emerald-600 font-bold">✓</td>
                    </tr>
                    <tr>
                        <td class="py-3 px-3 font-semibold text-stone-900">Bebas Hapus Watermark (White-Label)</td>
                        <td class="py-3 px-3 text-center text-stone-300">✕</td>
                        <td class="py-3 px-3 text-center text-stone-300">✕</td>
                        <td class="py-3 px-3 text-center text-stone-300">✕</td>
                        <td class="py-3 px-3 text-center text-emerald-600 font-bold">✓ 100% Bebas Hapus</td>
                    </tr>
                    <tr>
                        <td class="py-3 px-3 font-semibold text-stone-900">Buku Tamu Digital &amp; QR Check-in</td>
                        <td class="py-3 px-3 text-center text-stone-300">✕</td>
                        <td class="py-3 px-3 text-center text-stone-300">✕</td>
                        <td class="py-3 px-3 text-center text-emerald-600 font-bold">✓</td>
                        <td class="py-3 px-3 text-center text-emerald-600 font-bold">✓</td>
                    </tr>
                    <tr>
                        <td class="py-3 px-3 font-semibold text-stone-900">WhatsApp Broadcast Blaster</td>
                        <td class="py-3 px-3 text-center text-stone-300">✕</td>
                        <td class="py-3 px-3 text-center text-stone-300">✕</td>
                        <td class="py-3 px-3 text-center text-emerald-600 font-bold">✓</td>
                        <td class="py-3 px-3 text-center text-emerald-600 font-bold">✓</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    {{-- Watermark Setting Card (Only for Gold / VIP Tier) --}}
    @if($couple->canRemoveWatermark())
    <div class="bg-white border border-stone-200/80 rounded-3xl p-5 sm:p-7 shadow-xs">
        <div class="flex items-center justify-between flex-wrap gap-4">
            <div class="max-w-xl">
                <span class="px-2.5 py-0.5 bg-amber-100 text-amber-800 font-bold text-[10px] rounded-full uppercase tracking-wider">Fitur Eksklusif Gold VIP</span>
                <h3 class="text-base font-bold text-stone-900 mt-1.5">Pengaturan Watermark {{ $brandSetting->brand_name ?? 'TemanHidup' }} (White-Label)</h3>
                <p class="text-xs text-stone-500 mt-1 leading-relaxed">Sebagai pemegang paket Gold VIP, Anda memiliki kebebasan untuk menampilkan atau menyembunyikan branding {{ $brandSetting->brand_name ?? 'TemanHidup' }} di footer undangan digital.</p>
            </div>

            <form method="POST" action="{{ route('couple.upgrade.process', $couple) }}" class="flex items-center gap-3">
                @csrf
                <input type="hidden" name="plan" value="{{ $couple->plan }}">
                <label class="flex items-center gap-2.5 text-xs font-semibold text-stone-800 cursor-pointer bg-stone-50 border border-stone-200 px-4 py-2.5 rounded-2xl hover:bg-stone-100 transition-colors select-none">
                    <input type="checkbox" name="show_watermark" value="1" {{ $couple->show_watermark ? 'checked' : '' }}
                           onchange="this.form.submit()"
                           class="rounded text-stone-900 focus:ring-stone-500 h-4 w-4">
                    <span>Tampilkan Watermark {{ $brandSetting->brand_name ?? 'TemanHidup' }}</span>
                </label>
            </form>
        </div>
    </div>
    @endif

    {{-- Riwayat Transaksi & Tagihan (Duitku Invoices) --}}
    <div class="bg-white border border-stone-200/80 rounded-3xl p-5 sm:p-7 shadow-xs space-y-5">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
            <div>
                <h3 class="text-base font-bold text-stone-900">Riwayat Transaksi &amp; Tagihan</h3>
                <p class="text-xs text-stone-500">Daftar transaksi pembayaran upgrade paket undangan pernikahan Anda.</p>
            </div>
            <div class="flex items-center gap-1.5 text-[11px] text-stone-500 font-medium">
                <span>🔒 Powered by Duitku Payment Gateway</span>
            </div>
        </div>

        @if($orders->isNotEmpty())
        {{-- Desktop Table View --}}
        <div class="hidden md:block overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead>
                    <tr class="border-b border-stone-200 text-stone-400 uppercase text-[10px] tracking-wider">
                        <th class="py-3 font-semibold">No. Faktur</th>
                        <th class="py-3 font-semibold">Paket</th>
                        <th class="py-3 font-semibold">Total Tagihan</th>
                        <th class="py-3 font-semibold">Kupon</th>
                        <th class="py-3 font-semibold">Metode</th>
                        <th class="py-3 font-semibold">Status</th>
                        <th class="py-3 font-semibold">Tanggal</th>
                        <th class="py-3 font-semibold text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-100 text-stone-700">
                    @foreach($orders as $order)
                    <tr>
                        <td class="py-3.5 font-mono font-bold text-stone-900">#{{ $order->order_number }}</td>
                        <td class="py-3.5 font-semibold">{{ $order->planTier()?->name ?? ucfirst($order->plan_tier_code) }}</td>
                        <td class="py-3.5 font-bold text-amber-800">
                            {{ $order->amount_formatted }}
                            @if($order->hasDiscount())
                            <span class="text-[10px] font-normal block line-through text-stone-400">{{ $order->original_amount_formatted }}</span>
                            @endif
                        </td>
                        <td class="py-3.5">
                            @if($order->coupon_code)
                            <span class="px-2 py-0.5 rounded-md text-[10px] font-mono font-bold bg-amber-50 text-amber-800 border border-amber-200">
                                {{ $order->coupon_code }} (-{{ $order->discount_amount_formatted }})
                            </span>
                            @else
                            <span class="text-stone-300">-</span>
                            @endif
                        </td>
                        <td class="py-3.5 uppercase text-[11px] text-stone-500">{{ $order->payment_type ?: 'Duitku Gateway' }}</td>
                        <td class="py-3.5">
                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold border {{ $order->status_badge_color }}">
                                {{ $order->status_label }}
                            </span>
                        </td>
                        <td class="py-3.5 text-[11px] text-stone-500">{{ $order->created_at->format('d/m/Y H:i') }}</td>
                        <td class="py-3.5 text-right">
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

        {{-- Mobile Card List View --}}
        <div class="md:hidden space-y-3">
            @foreach($orders as $order)
            <div class="p-4 bg-stone-50/70 border border-stone-200/80 rounded-2xl space-y-3">
                <div class="flex items-center justify-between">
                    <div>
                        <span class="font-mono font-bold text-stone-900 text-xs">#{{ $order->order_number }}</span>
                        <p class="text-[10px] text-stone-400 mt-0.5">{{ $order->created_at->format('d/m/Y H:i') }}</p>
                    </div>
                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold border {{ $order->status_badge_color }}">
                        {{ $order->status_label }}
                    </span>
                </div>

                <div class="flex items-center justify-between text-xs pt-2 border-t border-stone-200/60">
                    <span class="text-stone-500">Paket {{ $order->planTier()?->name ?? ucfirst($order->plan_tier_code) }}</span>
                    <div class="text-right">
                        <span class="font-mono font-bold text-amber-800">{{ $order->amount_formatted }}</span>
                        @if($order->hasDiscount())
                        <span class="text-[10px] line-through text-stone-400 block">{{ $order->original_amount_formatted }}</span>
                        @endif
                    </div>
                </div>

                @if($order->coupon_code)
                <div class="flex items-center justify-between text-[11px] bg-amber-50/60 px-2.5 py-1 rounded-lg border border-amber-200/60">
                    <span class="text-amber-900 font-medium">🏷️ Kupon {{ $order->coupon_code }}</span>
                    <span class="font-mono text-emerald-700 font-semibold">-{{ $order->discount_amount_formatted }}</span>
                </div>
                @endif

                <div class="pt-2 border-t border-stone-200/60 flex items-center justify-between">
                    <span class="text-[11px] uppercase text-stone-500 font-medium">{{ $order->payment_type ?: 'Duitku Gateway' }}</span>
                    <a href="{{ route('couple.upgrade.order', [$couple, $order]) }}"
                       class="inline-flex items-center gap-1 text-xs font-bold text-stone-900 hover:text-amber-700 underline">
                        <span>Lihat Invoice</span> &rarr;
                    </a>
                </div>
            </div>
            @endforeach
        </div>
        @else
        <div class="p-8 text-center bg-stone-50 rounded-2xl border border-dashed border-stone-200 text-xs text-stone-400">
            Belum ada riwayat transaksi pembayaran.
        </div>
        @endif
    </div>

    {{-- REDESIGNED MOBILE-FIRST CUSTOM MODAL / BOTTOM SHEET --}}
    <template x-teleport="body">
        <div x-show="checkoutModalOpen" x-cloak
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             class="fixed inset-0 z-[99999] flex items-end sm:items-center justify-center bg-stone-950/80 backdrop-blur-sm p-0 sm:p-4 overflow-y-auto"
             style="margin: 0;">
            
            <div @click.outside="if(!isPaidSuccess) { checkoutModalOpen = false; stopPolling(); }"
                 x-transition:enter="transition ease-out duration-300"
                 x-transition:enter-start="translate-y-full sm:translate-y-0 sm:scale-95 sm:opacity-0"
                 x-transition:enter-end="translate-y-0 sm:scale-100 sm:opacity-100"
                 x-transition:leave="transition ease-in duration-200"
                 x-transition:leave-start="translate-y-0 sm:scale-100 sm:opacity-100"
                 x-transition:leave-end="translate-y-full sm:translate-y-0 sm:scale-95 sm:opacity-0"
                 class="bg-white w-full sm:max-w-xl rounded-t-3xl sm:rounded-3xl shadow-2xl border border-stone-200 flex flex-col max-h-[92vh] sm:max-h-[88vh] overflow-hidden">
                
                {{-- Mobile Drag / Grab Handle --}}
                <div class="sm:hidden pt-3 pb-1 flex justify-center shrink-0">
                    <div class="w-10 h-1.5 bg-stone-200 rounded-full"></div>
                </div>

                {{-- STEP 1: PAYMENT METHOD SELECTOR & COUPON INPUT --}}
                <div x-show="step === 'select'" class="flex flex-col h-full min-h-0">
                    
                    {{-- Modal Header --}}
                    <div class="flex items-center justify-between px-5 sm:px-6 py-3.5 border-b border-stone-100 shrink-0">
                        <div class="flex items-center gap-3">
                            <img src="{{ asset('assets/brand/logo.png') }}" alt="{{ $brandSetting->brand_name ?? 'TemanHidup' }}" class="h-7 w-auto object-contain">
                            <div>
                                <h3 class="text-sm sm:text-base font-bold text-stone-900 leading-tight">Pembayaran Upgrade</h3>
                                <p class="text-[11px] text-stone-400">Pilih saluran pembayaran resmi</p>
                            </div>
                        </div>
                        <button @click="checkoutModalOpen = false; stopPolling();" type="button"
                                class="w-8 h-8 flex items-center justify-center text-stone-400 hover:text-stone-700 rounded-xl hover:bg-stone-100 transition-colors cursor-pointer text-base"
                                aria-label="Tutup modal">
                            ✕
                        </button>
                    </div>

                    {{-- Scrollable Content Body --}}
                    <div class="flex-1 overflow-y-auto overscroll-contain min-h-0 px-5 sm:px-6 py-4 space-y-4">

                        {{-- Order Summary Details Box with Coupon Breakdown --}}
                        <div class="bg-stone-50 p-4 rounded-2xl border border-stone-200/80 text-xs space-y-2">
                            <div class="flex items-center justify-between text-stone-600">
                                <span>Item Pesanan:</span>
                                <span class="font-bold text-stone-900 text-xs sm:text-sm" x-text="'Upgrade Paket ' + selectedPlanName"></span>
                            </div>
                            <div class="flex items-center justify-between text-stone-600">
                                <span>Masa Aktif:</span>
                                <span class="font-bold text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded-md border border-emerald-200 text-[11px]">Aktif Selamanya (Lifetime)</span>
                            </div>

                            <template x-if="appliedCoupon">
                                <div class="space-y-1.5 pt-2 border-t border-stone-200/60">
                                    <div class="flex items-center justify-between text-stone-500">
                                        <span>Harga Normal:</span>
                                        <span class="line-through font-mono" x-text="originalPlanPriceFormatted"></span>
                                    </div>
                                    <div class="flex items-center justify-between text-emerald-700 font-semibold">
                                        <span class="flex items-center gap-1">
                                            <span>🏷️ Diskon Kupon (</span><span x-text="appliedCoupon.coupon_code"></span><span>):</span>
                                        </span>
                                        <span class="font-mono font-bold" x-text="'-' + appliedCoupon.discount_amount_formatted"></span>
                                    </div>
                                </div>
                            </template>

                            <div class="pt-2.5 border-t border-stone-200 flex items-center justify-between">
                                <span class="text-xs font-bold text-stone-900">Total Tagihan:</span>
                                <span class="text-base sm:text-lg font-black text-amber-800 font-mono" x-text="selectedPlanPriceFormatted"></span>
                            </div>
                        </div>

                        {{-- COUPON / PROMO CODE FORM SECTION --}}
                        <div class="p-3.5 bg-gradient-to-r from-amber-50/50 via-white to-amber-50/50 rounded-2xl border border-amber-200/70 space-y-2.5">
                            <div class="flex items-center justify-between">
                                <label class="text-xs font-bold text-stone-900 flex items-center gap-1.5">
                                    <span>🎟️</span>
                                    <span>Punya Kode Kupon / Promo?</span>
                                </label>
                            </div>

                            {{-- Coupon Input Form (If not applied) --}}
                            <template x-if="!appliedCoupon">
                                <div class="space-y-2">
                                    <div class="flex items-center gap-2">
                                        <input type="text" x-model="couponInput"
                                               @keydown.enter.prevent="applyCoupon()"
                                               placeholder="Masukkan kode promo (cth: PROMO50)"
                                               class="flex-1 px-3.5 py-2.5 bg-white border border-stone-200 rounded-xl text-xs font-semibold text-stone-900 placeholder:text-stone-400 focus:ring-2 focus:ring-amber-500 focus:border-amber-500 uppercase font-mono"
                                               oninput="this.value = this.value.toUpperCase().replace(/[^A-Z0-9]/g, '')">
                                        
                                        <button type="button" @click="applyCoupon()"
                                                :disabled="isCheckingCoupon || !couponInput.trim()"
                                                class="px-4 py-2.5 bg-stone-900 hover:bg-stone-800 disabled:bg-stone-300 text-white rounded-xl text-xs font-bold transition-all shadow-xs shrink-0 cursor-pointer min-h-[40px] flex items-center justify-center">
                                            <span x-show="!isCheckingCoupon">Terapkan</span>
                                            <span x-show="isCheckingCoupon" class="flex items-center gap-1">
                                                <svg class="animate-spin h-3.5 w-3.5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                                </svg>
                                                <span>Cek...</span>
                                            </span>
                                        </button>
                                    </div>

                                    <template x-if="couponError">
                                        <p class="text-[11px] text-rose-600 font-medium flex items-center gap-1" x-text="'⚠️ ' + couponError"></p>
                                    </template>
                                </div>
                            </template>

                            {{-- Applied Coupon Success Badge (If applied) --}}
                            <template x-if="appliedCoupon">
                                <div class="flex items-center justify-between bg-emerald-50 border border-emerald-300 p-2.5 rounded-xl text-xs">
                                    <div class="flex items-center gap-2">
                                        <span class="text-emerald-700 text-base">✓</span>
                                        <div>
                                            <p class="font-bold text-emerald-900" x-text="'Kupon ' + appliedCoupon.coupon_code + ' Aktif'"></p>
                                            <p class="text-[10px] text-emerald-700" x-text="'Potongan ' + appliedCoupon.discount_label"></p>
                                        </div>
                                    </div>

                                    <button type="button" @click="removeCoupon()"
                                            class="text-[11px] text-rose-600 hover:text-rose-800 font-bold underline cursor-pointer p-1">
                                        ✕ Hapus
                                    </button>
                                </div>
                            </template>
                        </div>

                        {{-- Payment Method Selection Section (Only if final amount > 0) --}}
                        <template x-if="!appliedCoupon || !appliedCoupon.is_free">
                            <div class="space-y-3">
                                <div class="flex items-center justify-between">
                                    <label class="text-xs font-bold text-stone-900 flex items-center gap-1.5">
                                        <span>💳</span>
                                        <span>Pilih Saluran Pembayaran</span>
                                    </label>
                                    <span x-show="!isLoadingMethods" class="text-[10px] font-semibold text-stone-500 bg-stone-100 px-2 py-0.5 rounded-full" x-text="activeMethods.length + ' Saluran Aktif'"></span>
                                </div>

                                {{-- Realtime Loading Shimmer / Spinner --}}
                                <div x-show="isLoadingMethods" class="py-8 px-4 text-center bg-stone-50 rounded-2xl border border-stone-200/80 space-y-2">
                                    <svg class="animate-spin h-5 w-5 text-amber-600 mx-auto" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                    </svg>
                                    <p class="text-xs text-stone-500 font-medium">Memeriksa saluran pembayaran aktif...</p>
                                </div>

                                {{-- Category Filter Tabs --}}
                                <div x-show="!isLoadingMethods && activeMethods.length > 0" class="flex items-center gap-1.5 overflow-x-auto pb-1 text-[11px] scrollbar-none">
                                    <button type="button"
                                            @click="selectedCategory = 'all'"
                                            :class="selectedCategory === 'all' ? 'bg-amber-600 text-white font-bold shadow-2xs' : 'bg-stone-100 text-stone-600 hover:bg-stone-200'"
                                            class="px-3 py-1 rounded-xl transition-colors whitespace-nowrap cursor-pointer">
                                        Semua (<span x-text="countInCategory('all')"></span>)
                                    </button>
                                    <template x-for="cat in availableCategories" :key="cat">
                                        <button type="button"
                                                @click="selectedCategory = cat"
                                                :class="selectedCategory === cat ? 'bg-amber-600 text-white font-bold shadow-2xs' : 'bg-stone-100 text-stone-600 hover:bg-stone-200'"
                                                class="px-3 py-1 rounded-xl transition-colors whitespace-nowrap cursor-pointer">
                                            <span x-text="cat"></span> (<span x-text="countInCategory(cat)"></span>)
                                        </button>
                                    </template>
                                </div>

                                {{-- Payment Methods Grid (No nested scroll trap) --}}
                                <div x-show="!isLoadingMethods && activeMethods.length > 0" class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                                    <template x-for="method in filteredMethods" :key="method.paymentMethod">
                                        <div @click="selectMethod(method)"
                                             :class="selectedPaymentMethod === method.paymentMethod 
                                                ? 'border-amber-500 bg-amber-50/70 ring-2 ring-amber-500/40 shadow-xs' 
                                                : 'border-stone-200 bg-white hover:border-amber-300 hover:bg-stone-50/50'"
                                             class="p-2.5 rounded-2xl border transition-all cursor-pointer flex items-center justify-between gap-2.5 text-left group">
                                            
                                            <div class="flex items-center gap-2.5 min-w-0">
                                                <div class="w-12 h-9 rounded-xl bg-white border border-stone-200/80 p-1 flex items-center justify-center shrink-0 shadow-2xs">
                                                    <template x-if="method.paymentImage">
                                                        <img :src="method.paymentImage" :alt="method.paymentName" class="max-h-7 max-w-full object-contain">
                                                    </template>
                                                    <template x-if="!method.paymentImage">
                                                        <span class="text-[10px] font-bold text-stone-500" x-text="method.paymentMethod"></span>
                                                    </template>
                                                </div>

                                                <div class="min-w-0">
                                                    <p class="text-xs font-bold text-stone-900 truncate group-hover:text-amber-900" x-text="method.paymentName"></p>
                                                    <div class="flex items-center gap-1 mt-0.5">
                                                        <span class="text-[9px] font-semibold text-emerald-700 bg-emerald-50 px-1.5 py-0.2 rounded border border-emerald-200/60" x-text="method.feeFormatted || 'Bebas Biaya'"></span>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="shrink-0 pr-1">
                                                <div :class="selectedPaymentMethod === method.paymentMethod ? 'border-amber-600 bg-amber-600 text-white' : 'border-stone-300 bg-white'"
                                                     class="w-4 h-4 rounded-full border flex items-center justify-center transition-colors">
                                                    <span x-show="selectedPaymentMethod === method.paymentMethod" class="text-[9px] font-bold">✓</span>
                                                </div>
                                            </div>

                                        </div>
                                    </template>
                                </div>
                            </div>
                        </template>

                        {{-- 100% Free Coupon Notice (If is_free) --}}
                        <template x-if="appliedCoupon && appliedCoupon.is_free">
                            <div class="p-4 bg-emerald-50 rounded-2xl border-2 border-emerald-300 text-center space-y-1.5">
                                <span class="text-2xl">🎉</span>
                                <h4 class="text-xs font-bold text-emerald-900">Potongan 100% Gratis!</h4>
                                <p class="text-[11px] text-emerald-700">Kupon ini membebaskan seluruh biaya. Paket akan langsung aktif secara instan tanpa perlu pembayaran.</p>
                            </div>
                        </template>

                        {{-- Terms & Privacy Consent Checkbox --}}
                        <div class="pt-2 pb-1">
                            <label class="flex items-start gap-2.5 text-[11px] sm:text-xs text-stone-700 cursor-pointer select-none">
                                <input type="checkbox" x-model="termsAccepted"
                                       class="rounded text-amber-600 focus:ring-amber-500 mt-0.5 h-4 w-4 shrink-0">
                                <span class="leading-relaxed">
                                    Saya telah membaca &amp; menyetujui <a href="{{ route('pages.terms') }}" target="_blank" class="text-amber-800 underline font-bold hover:text-amber-900">Syarat &amp; Ketentuan</a>, <a href="{{ route('pages.privacy') }}" target="_blank" class="text-amber-800 underline font-bold hover:text-amber-900">Kebijakan Privasi</a>, serta <a href="{{ route('pages.refund') }}" target="_blank" class="text-amber-800 underline font-bold hover:text-amber-900">Kebijakan Refund</a>.
                                </span>
                            </label>
                        </div>

                    </div>

                    {{-- Sticky Action Footer --}}
                    <div class="shrink-0 border-t border-stone-100 bg-stone-50/90 backdrop-blur-md px-5 sm:px-6 py-3.5 space-y-2.5 shadow-[0_-4px_16px_rgba(0,0,0,0.04)]">
                        
                        {{-- Active Method Summary Bar --}}
                        <div x-show="selectedPaymentMethod && (!appliedCoupon || !appliedCoupon.is_free)" class="p-2 bg-amber-50/90 rounded-xl border border-amber-200/80 flex items-center justify-between text-xs text-amber-950">
                            <div class="flex items-center gap-1.5 min-w-0">
                                <span class="text-sm shrink-0">🔒</span>
                                <span class="text-[11px] font-medium text-stone-600 shrink-0">Saluran:</span>
                                <strong class="text-[11px] text-amber-900 font-bold truncate" x-text="selectedPaymentMethodName || 'Belum dipilih'"></strong>
                            </div>
                            <span class="text-[10px] font-bold uppercase tracking-wider text-amber-800 bg-white px-2 py-0.5 rounded-md border border-amber-300/80 shrink-0">Instan 24/7</span>
                        </div>

                        {{-- Action Buttons --}}
                        <div class="flex items-center gap-3">
                            <button type="button" @click="checkoutModalOpen = false; stopPolling();"
                                    class="w-1/3 min-h-[44px] py-2.5 px-4 rounded-xl border border-stone-300 bg-white hover:bg-stone-100 text-stone-700 font-bold text-xs transition-colors text-center cursor-pointer shadow-xs">
                                Batal
                            </button>
                            
                            <button type="button"
                                    @click="submitCheckout()"
                                    :disabled="!termsAccepted || (!selectedPaymentMethod && (!appliedCoupon || !appliedCoupon.is_free)) || isProcessing || (isLoadingMethods && (!appliedCoupon || !appliedCoupon.is_free))"
                                    :class="(!termsAccepted || (!selectedPaymentMethod && (!appliedCoupon || !appliedCoupon.is_free)) || isProcessing || (isLoadingMethods && (!appliedCoupon || !appliedCoupon.is_free))) 
                                        ? 'bg-stone-200 text-stone-400 border border-stone-300 cursor-not-allowed' 
                                        : 'bg-amber-600 hover:bg-amber-700 text-white shadow-md hover:shadow-lg ring-2 ring-amber-600/30 cursor-pointer'"
                                    class="w-2/3 min-h-[44px] py-2.5 px-5 rounded-xl font-bold text-xs transition-all text-center flex items-center justify-center gap-2">
                                <span x-show="!isProcessing" class="inline-flex items-center gap-1.5">
                                    <span x-text="(appliedCoupon && appliedCoupon.is_free) ? 'Aktifkan Paket Sekarang' : 'Bayar Sekarang'"></span>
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

                {{-- STEP 2: 100% NATIVE DIRECT PAYMENT DETAILS & INSTRUCTIONS UI --}}
                <div x-show="step === 'instructions'" class="flex flex-col h-full min-h-0 animate-fadeIn">
                    
                    {{-- Modal Header --}}
                    <div class="flex items-center justify-between px-5 sm:px-6 py-3.5 border-b border-stone-100 shrink-0">
                        <div class="flex items-center gap-3">
                            <img src="{{ asset('assets/brand/logo.png') }}" alt="{{ $brandSetting->brand_name ?? 'TemanHidup' }}" class="h-7 w-auto object-contain">
                            <div>
                                <h3 class="text-sm sm:text-base font-bold text-stone-900 leading-tight">Menunggu Pembayaran</h3>
                                <p class="text-[11px] font-mono text-stone-500" x-text="'#' + checkoutData.order_number"></p>
                            </div>
                        </div>

                        <div class="flex items-center gap-2">
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-bold bg-amber-100 text-amber-900 border border-amber-300">
                                <span class="w-1.5 h-1.5 rounded-full bg-amber-500 animate-pulse"></span>
                                <span>Menunggu Transfer</span>
                            </span>
                            <button @click="checkoutModalOpen = false; stopPolling(); window.location.reload();" type="button"
                                    class="w-8 h-8 flex items-center justify-center text-stone-400 hover:text-stone-700 rounded-xl hover:bg-stone-100 transition-colors cursor-pointer text-base"
                                    aria-label="Tutup modal">
                                ✕
                            </button>
                        </div>
                    </div>

                    {{-- Success Notification Overlay --}}
                    <div x-show="isPaidSuccess" class="p-6 bg-emerald-50 border-2 border-emerald-500 rounded-3xl m-5 text-center space-y-3 animate-fadeIn">
                        <div class="w-12 h-12 rounded-full bg-emerald-500 text-white text-2xl flex items-center justify-center mx-auto shadow-md">
                            ✓
                        </div>
                        <h4 class="text-base font-bold text-emerald-900">Pembayaran Berhasil Diterima!</h4>
                        <p class="text-xs text-emerald-700">Paket akun Anda telah aktif otomatis. Mengalihkan halaman...</p>
                    </div>

                    {{-- Scrollable Details & Instructions (When not yet paid) --}}
                    <div x-show="!isPaidSuccess" class="flex-1 overflow-y-auto overscroll-contain min-h-0 px-5 sm:px-6 py-4 space-y-4">

                        {{-- Payment Method Header Card --}}
                        <div class="flex items-center justify-between p-3.5 bg-stone-50 rounded-2xl border border-stone-200">
                            <div class="flex items-center gap-3">
                                <div class="w-11 h-8 rounded-xl bg-white border border-stone-200 p-1 flex items-center justify-center shrink-0">
                                    <template x-if="checkoutData.payment_image">
                                        <img :src="checkoutData.payment_image" :alt="checkoutData.payment_name" class="max-h-6 max-w-full object-contain">
                                    </template>
                                    <template x-if="!checkoutData.payment_image">
                                        <span class="text-xs font-bold text-stone-600" x-text="checkoutData.payment_method"></span>
                                    </template>
                                </div>
                                <div>
                                    <p class="text-xs font-bold text-stone-900" x-text="checkoutData.payment_name"></p>
                                    <p class="text-[10px] text-stone-500">Verifikasi Otomatis 24 Jam</p>
                                </div>
                            </div>
                            <span class="text-[10px] font-bold text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded-md border border-emerald-200">Online</span>
                        </div>

                        {{-- Virtual Account Number Box (If VA exists) --}}
                        <template x-if="checkoutData.va_number">
                            <div class="p-4 bg-gradient-to-br from-amber-50 via-white to-amber-50/50 rounded-2xl border-2 border-amber-300 shadow-xs space-y-2">
                                <div class="flex items-center justify-between">
                                    <span class="text-[10px] font-bold uppercase tracking-wider text-amber-900">Nomor Akun Virtual (VA)</span>
                                    <span class="text-[10px] text-stone-400 font-medium">Bebas Biaya Transfer</span>
                                </div>
                                <div class="flex items-center justify-between gap-3 bg-white p-3 rounded-xl border border-amber-200">
                                    <span class="font-mono text-base sm:text-xl font-extrabold text-stone-900 tracking-wider select-all" x-text="checkoutData.va_number"></span>
                                    <button type="button" @click="copyToClipboard(checkoutData.va_number, 'va')"
                                            class="px-3.5 py-1.5 bg-amber-600 hover:bg-amber-700 text-white rounded-xl text-xs font-bold transition-all shadow-xs shrink-0 flex items-center gap-1 cursor-pointer">
                                        <span x-show="!copiedVa">📋 Salin VA</span>
                                        <span x-show="copiedVa">✓ Tersalin!</span>
                                    </button>
                                </div>
                            </div>
                        </template>

                        {{-- QRIS Code Box (If QRIS or qr_string exists) --}}
                        <template x-if="checkoutData.qr_string || ['SP', 'NQ', 'GQ', 'SQ'].includes(checkoutData.payment_method)">
                            <div class="p-4 bg-white rounded-2xl border-2 border-stone-200 text-center space-y-3 shadow-xs">
                                <span class="text-xs font-bold text-stone-900 block">Scan QRIS untuk Membayar</span>
                                <div class="w-48 h-48 mx-auto p-2 bg-white rounded-xl border border-stone-200 shadow-sm flex items-center justify-center">
                                    <img :src="'https://api.qrserver.com/v1/create-qr-code/?size=220x220&margin=4&data=' + encodeURIComponent(checkoutData.qr_string || checkoutData.payment_url)"
                                         alt="QRIS Code" class="w-full h-full object-contain">
                                </div>
                                <p class="text-[11px] text-stone-500 leading-relaxed max-w-xs mx-auto">
                                    Buka aplikasi BCA, BRImo, Livin' Mandiri, GoPay, OVO, DANA, atau ShopeePay lalu scan kode QR di atas.
                                </p>
                            </div>
                        </template>

                        {{-- Direct E-Wallet Redirect (If E-Wallet without direct VA) --}}
                        <template x-if="!checkoutData.va_number && !checkoutData.qr_string && checkoutData.payment_url">
                            <div class="p-4 bg-amber-50 rounded-2xl border border-amber-200 text-center space-y-2">
                                <p class="text-xs text-amber-950 font-bold">Lanjutkan Pembayaran di Aplikasi E-Wallet</p>
                                <a :href="checkoutData.payment_url" target="_blank"
                                   class="inline-flex items-center gap-2 px-5 py-2.5 bg-amber-600 hover:bg-amber-700 text-white rounded-xl text-xs font-bold shadow-md transition-all">
                                    <span>Buka Halaman Pembayaran</span> &rarr;
                                </a>
                            </div>
                        </template>

                        {{-- Total Amount & Expiry Date Strip --}}
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 text-xs">
                            <div class="p-3 bg-stone-50 rounded-xl border border-stone-200 space-y-1">
                                <span class="text-[10px] text-stone-400 uppercase font-semibold">Total Tagihan:</span>
                                <div class="flex items-center justify-between">
                                    <span class="font-bold text-sm sm:text-base text-amber-800 font-mono" x-text="checkoutData.amount_formatted"></span>
                                    <button type="button" @click="copyToClipboard(checkoutData.amount, 'amount')"
                                            class="text-[10px] text-stone-600 hover:text-stone-900 font-bold underline cursor-pointer p-1">
                                        <span x-show="!copiedAmount">Salin</span>
                                        <span x-show="copiedAmount" class="text-emerald-600 font-bold">✓ Tersalin</span>
                                    </button>
                                </div>
                            </div>

                            <div class="p-3 bg-stone-50 rounded-xl border border-stone-200 space-y-1">
                                <span class="text-[10px] text-stone-400 uppercase font-semibold">Batas Waktu Pembayaran:</span>
                                <p class="font-bold text-[11px] text-stone-800 truncate" x-text="checkoutData.expiry_formatted || '24 Jam dari sekarang'"></p>
                            </div>
                        </div>

                        {{-- Step-by-Step Payment Instructions (Accordion) --}}
                        <div class="space-y-2 pt-1">
                            <h4 class="text-xs font-bold text-stone-900 flex items-center gap-1.5">
                                <span>📖</span>
                                <span>Cara Pembayaran</span>
                            </h4>

                            <div class="space-y-2">
                                <template x-for="(guide, gIdx) in checkoutData.instructions" :key="gIdx">
                                    <div class="border border-stone-200 rounded-xl overflow-hidden bg-white text-xs">
                                        <button type="button" @click="activeAccordion = (activeAccordion === gIdx ? -1 : gIdx)"
                                                class="w-full p-3 text-left font-bold text-stone-800 bg-stone-50 hover:bg-stone-100 flex items-center justify-between transition-colors cursor-pointer">
                                            <span x-text="guide.title"></span>
                                            <span class="text-stone-400 font-mono" x-text="activeAccordion === gIdx ? '▲' : '▼'"></span>
                                        </button>
                                        <div x-show="activeAccordion === gIdx" class="p-3.5 space-y-2 bg-white text-stone-600 text-[11px]">
                                            <ol class="space-y-1.5 list-decimal list-inside leading-relaxed">
                                                <template x-for="(stepText, sIdx) in guide.steps" :key="sIdx">
                                                    <li x-text="stepText"></li>
                                                </template>
                                            </ol>
                                        </div>
                                    </div>
                                </template>
                            </div>
                        </div>

                    </div>

                    {{-- Sticky Action Footer (When not yet paid) --}}
                    <div x-show="!isPaidSuccess" class="shrink-0 border-t border-stone-100 bg-stone-50/90 backdrop-blur-md px-5 sm:px-6 py-3.5 flex items-center gap-3 shadow-[0_-4px_16px_rgba(0,0,0,0.04)]">
                        <button type="button" @click="checkoutModalOpen = false; stopPolling(); window.location.reload();"
                                class="w-1/3 min-h-[44px] py-2.5 px-4 rounded-xl border border-stone-300 bg-white hover:bg-stone-100 text-stone-700 font-bold text-xs transition-colors text-center cursor-pointer shadow-xs">
                            Tutup
                        </button>
                        
                        <button type="button" @click="manualCheckStatus()" :disabled="isSyncing"
                                class="w-2/3 min-h-[44px] py-2.5 px-5 rounded-xl bg-amber-600 hover:bg-amber-700 text-white font-bold text-xs transition-all shadow-md flex items-center justify-center gap-2 cursor-pointer">
                            <svg :class="isSyncing ? 'animate-spin' : ''" class="h-4 w-4 text-current" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                            </svg>
                            <span x-show="!isSyncing">Cek Status Pembayaran</span>
                            <span x-show="isSyncing">Memeriksa Status...</span>
                        </button>
                    </div>

                </div>

            </div>
        </div>
    </template>

</div>
@endsection
