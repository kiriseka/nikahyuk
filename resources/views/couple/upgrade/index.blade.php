@extends('couple.layouts.dashboard')
@section('title', 'Pilihan Paket & Upgrade Akun')

@section('dashboard-content')
<div class="space-y-8" x-data="{
    checkoutModalOpen: false,
    selectedPlan: null,
    selectedPlanName: '',
    selectedPlanPrice: 0,
    selectedPlanPriceFormatted: '',
    selectedPaymentMethod: '',
    selectedPaymentMethodName: '',
    selectedCategory: 'all',
    termsAccepted: false,
    isProcessing: false,
    isLoadingMethods: false,
    activeMethods: {{ Js::from($activePaymentMethods) }},

    openCheckout(code, name, price, priceFormatted) {
        this.selectedPlan = code;
        this.selectedPlanName = name;
        this.selectedPlanPrice = price;
        this.selectedPlanPriceFormatted = priceFormatted;
        this.termsAccepted = false;
        this.selectedCategory = 'all';
        this.isLoadingMethods = true;
        this.checkoutModalOpen = true;

        // Fetch live active payment methods from Duitku in realtime
        fetch('{{ route('couple.upgrade.payment-methods', $couple) }}?amount=' + price)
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

    submitCheckout() {
        if (!this.selectedPaymentMethod) {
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

            if (data.status === 'success' && (data.reference || data.payment_url)) {
                const orderId = data.order_id;
                const syncUrl = '{{ url('/') }}/{{ $couple->slug }}/upgrade/orders/' + orderId + '/sync';

                if (window.checkout && typeof window.checkout.process === 'function' && data.reference) {
                    window.checkout.process(data.reference, {
                        successEvent: function(result) {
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
                        pendingEvent: function(result) {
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
                        errorEvent: function(result) {
                            alert('Pembayaran gagal atau dibatalkan. Silakan coba kembali.');
                            window.location.reload();
                        },
                        closeEvent: function(result) {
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
                } else if (data.payment_url) {
                    // Direct payment gateway link fallback
                    window.location.href = data.payment_url;
                } else {
                    alert('Order #' + data.order_number + ' berhasil dibuat. Mengalihkan ke invoice pesanan...');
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
                    Selamat! Anda telah memiliki paket terlengkap {{ $brandSetting->brand_name ?? 'TemanHidup' }} dengan akses seluruh 16+ tema adat 3D tanpa batas, upload custom musik, kuota tamu unlimited, dan white-label bebas watermark.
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
                Tingkatkan kuota tamu, buka seluruh tema adat mewah beranimasi 3D, upload lagu pilihan Anda sendiri, dan nikmati kemudahan pembayaran resmi terenkripsi via Duitku Payment Gateway.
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

    {{-- Riwayat Transaksi & Tagihan (Duitku Invoices) --}}
    <div class="bg-white border border-stone-200/80 rounded-2xl p-6 shadow-xs space-y-4">
        <div class="flex items-center justify-between">
            <div>
                <h3 class="text-base font-bold text-stone-900">Riwayat Transaksi &amp; Tagihan</h3>
                <p class="text-xs text-stone-500">Daftar transaksi pembayaran upgrade paket undangan pernikahan Anda.</p>
            </div>
            <div class="flex items-center gap-1 text-[11px] text-stone-400">
                <span>🔒 Powered by Duitku Payment Gateway</span>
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
                        <td class="py-3 uppercase text-[11px] text-stone-500">{{ $order->payment_type ?: 'Duitku Gateway' }}</td>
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

    {{-- Interactive Checkout Modal with Realtime Duitku Payment Method Selector (Teleported to Body) --}}
    <template x-teleport="body">
        <div x-show="checkoutModalOpen" x-cloak
             class="fixed inset-0 z-[99999] w-screen h-screen min-h-screen bg-stone-950/80 backdrop-blur-md overflow-y-auto flex items-center justify-center p-3 sm:p-6"
             style="margin: 0;">
            
            <div @click.outside="checkoutModalOpen = false"
                 class="bg-white rounded-3xl max-w-xl w-full p-5 sm:p-7 shadow-2xl border border-stone-200 space-y-5 animate-fadeIn relative my-auto max-h-[92vh] flex flex-col justify-between">
                
                {{-- Modal Header --}}
                <div class="flex items-center justify-between border-b border-stone-100 pb-3.5 shrink-0">
                    <div class="flex items-center gap-2.5">
                        <img src="{{ asset('assets/brand/logo.png') }}" alt="{{ $brandSetting->brand_name ?? 'TemanHidup' }}" class="h-7 w-auto object-contain">
                        <div>
                            <h3 class="text-sm sm:text-base font-bold text-stone-900">Pembayaran Upgrade Paket</h3>
                            <p class="text-[11px] text-stone-400">Selesaikan transaksi via Duitku Gateway</p>
                        </div>
                    </div>
                    <button @click="checkoutModalOpen = false" type="button" class="text-stone-400 hover:text-stone-700 p-1.5 rounded-lg hover:bg-stone-100 transition-colors cursor-pointer text-base">
                        ✕
                    </button>
                </div>

                {{-- Modal Body (Scrollable) --}}
                <div class="overflow-y-auto space-y-4 pr-1 scrollbar-thin">

                    {{-- Order Summary Details Box --}}
                    <div class="bg-stone-50 p-3.5 sm:p-4 rounded-2xl border border-stone-200/80 text-xs space-y-2">
                        <div class="flex items-center justify-between text-stone-600">
                            <span>Item Pesanan:</span>
                            <span class="font-bold text-stone-900 text-xs sm:text-sm" x-text="'Upgrade Paket ' + selectedPlanName"></span>
                        </div>
                        <div class="flex items-center justify-between text-stone-600">
                            <span>Masa Aktif:</span>
                            <span class="font-bold text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded-md border border-emerald-200 text-[11px]">Aktif Selamanya (Lifetime)</span>
                        </div>
                        <div class="pt-2 border-t border-stone-200 flex items-center justify-between">
                            <span class="text-xs font-bold text-stone-900">Total Tagihan:</span>
                            <span class="text-base sm:text-lg font-black text-amber-800 font-mono" x-text="selectedPlanPriceFormatted"></span>
                        </div>
                    </div>

                    {{-- Payment Method Selection Section --}}
                    <div class="space-y-3">
                        <div class="flex items-center justify-between">
                            <label class="text-xs font-bold text-stone-900 flex items-center gap-1.5">
                                <span>💳</span>
                                <span>Pilih Saluran Pembayaran (Realtime dari Akun Duitku)</span>
                            </label>
                            <span x-show="!isLoadingMethods" class="text-[10px] font-semibold text-stone-500 bg-stone-100 px-2 py-0.5 rounded-full" x-text="activeMethods.length + ' Saluran Aktif'"></span>
                        </div>

                        {{-- Realtime Loading Shimmer / Spinner --}}
                        <div x-show="isLoadingMethods" class="py-8 px-4 text-center bg-stone-50 rounded-2xl border border-stone-200/80 space-y-2">
                            <svg class="animate-spin h-5 w-5 text-amber-600 mx-auto" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                            <p class="text-xs text-stone-500 font-medium">Memeriksa metode pembayaran aktif di akun Duitku Anda...</p>
                        </div>

                        {{-- Category Filter Tabs (Only shown when not loading) --}}
                        <div x-show="!isLoadingMethods && activeMethods.length > 0" class="flex items-center gap-1.5 overflow-x-auto pb-1 text-[11px]">
                            <button type="button"
                                    @click="selectedCategory = 'all'"
                                    :class="selectedCategory === 'all' ? 'bg-amber-600 text-white font-bold shadow-2xs' : 'bg-stone-100 text-stone-600 hover:bg-stone-200'"
                                    class="px-2.5 py-1 rounded-lg transition-colors whitespace-nowrap cursor-pointer">
                                Semua (<span x-text="countInCategory('all')"></span>)
                            </button>
                            <template x-for="cat in availableCategories" :key="cat">
                                <button type="button"
                                        @click="selectedCategory = cat"
                                        :class="selectedCategory === cat ? 'bg-amber-600 text-white font-bold shadow-2xs' : 'bg-stone-100 text-stone-600 hover:bg-stone-200'"
                                        class="px-2.5 py-1 rounded-lg transition-colors whitespace-nowrap cursor-pointer">
                                    <span x-text="cat"></span> (<span x-text="countInCategory(cat)"></span>)
                                </button>
                            </template>
                        </div>

                        {{-- Payment Methods Grid (ONLY Active Methods from Duitku API in Realtime) --}}
                        <div x-show="!isLoadingMethods && activeMethods.length > 0" class="grid grid-cols-1 sm:grid-cols-2 gap-2 max-h-[220px] overflow-y-auto p-0.5">
                            <template x-for="method in filteredMethods" :key="method.paymentMethod">
                                <div @click="selectMethod(method)"
                                     :class="selectedPaymentMethod === method.paymentMethod 
                                        ? 'border-amber-500 bg-amber-50/70 ring-2 ring-amber-500/40 shadow-xs' 
                                        : 'border-stone-200 bg-white hover:border-amber-300 hover:bg-stone-50/50'"
                                     class="p-2.5 rounded-xl border transition-all cursor-pointer flex items-center justify-between gap-2.5 text-left group">
                                    
                                    <div class="flex items-center gap-2.5 min-w-0">
                                        {{-- Payment Method Logo --}}
                                        <div class="w-11 h-8 rounded-lg bg-white border border-stone-200/80 p-1 flex items-center justify-center shrink-0 shadow-2xs">
                                            <template x-if="method.paymentImage">
                                                <img :src="method.paymentImage" :alt="method.paymentName" class="max-h-6 max-w-full object-contain">
                                            </template>
                                            <template x-if="!method.paymentImage">
                                                <span class="text-[10px] font-bold text-stone-500" x-text="method.paymentMethod"></span>
                                            </template>
                                        </div>

                                        {{-- Payment Method Title & Fee --}}
                                        <div class="min-w-0">
                                            <p class="text-xs font-bold text-stone-900 truncate group-hover:text-amber-900" x-text="method.paymentName"></p>
                                            <div class="flex items-center gap-1 mt-0.5">
                                                <span class="text-[9px] font-semibold text-emerald-700 bg-emerald-50 px-1 py-0.2 rounded border border-emerald-200/60" x-text="method.feeFormatted || 'Bebas Biaya'"></span>
                                            </div>
                                        </div>
                                    </div>

                                    {{-- Radio Select Indicator --}}
                                    <div class="shrink-0">
                                        <div :class="selectedPaymentMethod === method.paymentMethod ? 'border-amber-600 bg-amber-600 text-white' : 'border-stone-300 bg-white'"
                                             class="w-4 h-4 rounded-full border flex items-center justify-center transition-colors">
                                            <span x-show="selectedPaymentMethod === method.paymentMethod" class="text-[9px] font-bold">✓</span>
                                        </div>
                                    </div>

                                </div>
                            </template>
                        </div>

                        {{-- Empty State (If merchant disabled all channels) --}}
                        <div x-show="!isLoadingMethods && activeMethods.length === 0" class="p-5 text-center bg-amber-50 rounded-2xl border border-amber-200 text-xs text-amber-900 space-y-1">
                            <p class="font-bold">⚠️ Tidak Ada Saluran Pembayaran Aktif</p>
                            <p class="text-[11px] text-amber-800">Saat ini tidak ada metode pembayaran yang diaktifkan di dashboard Duitku Anda. Silakan aktifkan minimal satu saluran pembayaran.</p>
                        </div>

                        {{-- Active Method Selected Summary Bar --}}
                        <div x-show="selectedPaymentMethod" class="p-2.5 bg-amber-50/80 rounded-xl border border-amber-200/80 flex items-center justify-between text-xs text-amber-950">
                            <div class="flex items-center gap-1.5">
                                <span class="text-sm">🔒</span>
                                <span class="text-[11px] font-medium">Saluran Dipilih:</span>
                                <strong class="text-[11px] text-amber-900 font-bold" x-text="selectedPaymentMethodName || 'Belum dipilih'"></strong>
                            </div>
                            <span class="text-[10px] font-bold uppercase tracking-wider text-amber-800 bg-white px-2 py-0.5 rounded-md border border-amber-300/80">Instan 24/7</span>
                        </div>
                    </div>

                    {{-- Terms & Privacy Consent Checkbox --}}
                    <div class="pt-1">
                        <label class="flex items-start gap-2.5 text-[11px] sm:text-xs text-stone-700 cursor-pointer select-none">
                            <input type="checkbox" x-model="termsAccepted"
                                   class="rounded text-amber-600 focus:ring-amber-500 mt-0.5 h-4 w-4 shrink-0">
                            <span class="leading-relaxed">
                                Saya telah membaca &amp; menyetujui <a href="{{ route('pages.terms') }}" target="_blank" class="text-amber-800 underline font-bold hover:text-amber-900">Syarat &amp; Ketentuan</a>, <a href="{{ route('pages.privacy') }}" target="_blank" class="text-amber-800 underline font-bold hover:text-amber-900">Kebijakan Privasi</a>, serta <a href="{{ route('pages.refund') }}" target="_blank" class="text-amber-800 underline font-bold hover:text-amber-900">Kebijakan Refund</a>.
                            </span>
                        </label>
                    </div>

                </div>

                {{-- Action Buttons --}}
                <div class="flex items-center gap-3 pt-3 border-t border-stone-100 shrink-0">
                    <button type="button" @click="checkoutModalOpen = false"
                            class="w-1/3 py-3 px-4 rounded-xl border border-stone-300 bg-white hover:bg-stone-100 text-stone-700 font-bold text-xs transition-colors text-center cursor-pointer shadow-xs">
                        Batal
                    </button>
                    
                    <button type="button"
                            @click="submitCheckout()"
                            :disabled="!termsAccepted || !selectedPaymentMethod || isProcessing || isLoadingMethods"
                            :class="(!termsAccepted || !selectedPaymentMethod || isProcessing || isLoadingMethods) 
                                ? 'bg-stone-200 text-stone-400 border border-stone-300 cursor-not-allowed' 
                                : 'bg-amber-600 hover:bg-amber-700 text-white shadow-md hover:shadow-lg ring-2 ring-amber-600/30 cursor-pointer'"
                            class="w-2/3 py-3 px-5 rounded-xl font-bold text-xs transition-all text-center flex items-center justify-center gap-2">
                        <span x-show="!isProcessing" class="inline-flex items-center gap-1.5">
                            <span>Bayar Sekarang</span>
                            <span>&rarr;</span>
                        </span>
                        <span x-show="isProcessing" class="inline-flex items-center gap-1.5">
                            <svg class="animate-spin h-4 w-4 text-current" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                            <span>Memproses Duitku...</span>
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
        <input type="hidden" name="payment_method" :value="selectedPaymentMethod">
        <input type="hidden" name="terms_accepted" value="1">
    </form>

</div>

@push('scripts')
{{-- Duitku Pop Modal Script --}}
<script src="{{ $duitkuPopUrl }}"></script>
@endpush

@endsection
