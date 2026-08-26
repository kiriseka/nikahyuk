@extends('couple.layouts.dashboard')
@section('title', 'Pilihan Paket & Upgrade Akun')

@section('dashboard-content')
<div class="space-y-8">

    {{-- Header Banner --}}
    <div class="bg-white border border-stone-200/80 rounded-2xl p-6 sm:p-8 shadow-xs relative overflow-hidden">
        <div class="relative z-10 max-w-2xl">
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold {{ $currentTier->code === 'gold' ? 'bg-yellow-100 text-yellow-900 border border-yellow-300' : ($currentTier->code === 'silver' ? 'bg-slate-100 text-slate-900 border border-slate-300' : ($currentTier->code === 'bronze' ? 'bg-amber-100 text-amber-900 border border-amber-300' : 'bg-stone-100 text-stone-700 border border-stone-200')) }} mb-3">
                <span>Paket Aktif: <strong>{{ $currentTier->name }}</strong></span>
            </span>

            <h1 class="text-2xl sm:text-3xl font-light text-stone-900" style="font-family: 'Cormorant Garamond', serif; font-weight: 600;">
                Pilih Paket Sesuai Kebutuhan Hari Bahagia Anda
            </h1>
            <p class="text-xs sm:text-sm text-stone-500 mt-2 leading-relaxed">
                Tingkatkan kuota tamu, buka seluruh tema adat mewah beranimasi 3D, upload lagu pilihan Anda sendiri, dan nikmati kemudahan fitur undangan online tanpa batas.
            </p>
        </div>

        <div class="absolute -right-8 -bottom-8 opacity-10 pointer-events-none text-9xl">
            💍
        </div>
    </div>

    {{-- Pricing Cards Grid --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-5">
        @foreach($tiers as $tier)
        @php
            $isCurrent = $couple->plan === $tier->code || ($couple->plan === 'premium' && $tier->code === 'gold');
            $isPopular = $tier->code === 'silver';
            $isGold = $tier->code === 'gold';
        @endphp

        <div class="bg-white rounded-2xl border transition-all duration-200 flex flex-col justify-between relative shadow-xs hover:shadow-md {{ $isCurrent ? 'ring-2 ring-stone-900 border-stone-900' : ($isPopular ? 'border-amber-400' : 'border-stone-200/80') }}">
            
            {{-- Popular / Best Value Ribbon --}}
            @if($isPopular)
            <div class="absolute -top-3 left-1/2 -translate-x-1/2 bg-amber-500 text-white font-bold text-[10px] tracking-wider uppercase px-3 py-0.5 rounded-full shadow-xs">
                ⭐ Paling Populer
            </div>
            @elseif($isGold)
            <div class="absolute -top-3 left-1/2 -translate-x-1/2 bg-gradient-to-r from-amber-500 to-yellow-400 text-stone-950 font-bold text-[10px] tracking-wider uppercase px-3 py-0.5 rounded-full shadow-xs">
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

                    {{-- Calendar Sync --}}
                    <li class="flex items-start gap-2">
                        @if($tier->can_calendar_sync)
                            <span class="text-emerald-500 font-bold">✓</span>
                            <span>Calendar Sync (.ics & Google)</span>
                        @else
                            <span class="text-stone-300">✕</span>
                            <span class="text-stone-400">Calendar Sync</span>
                        @endif
                    </li>

                    {{-- Guest Segmentation & Seating --}}
                    <li class="flex items-start gap-2">
                        @if($tier->can_guest_segmentation)
                            <span class="text-emerald-500 font-bold">✓</span>
                            <span>Tag VIP / Keluarga / Nomor Meja</span>
                        @else
                            <span class="text-stone-300">✕</span>
                            <span class="text-stone-400">Tag VIP & Nomor Meja</span>
                        @endif
                    </li>

                    {{-- Watermark Branding --}}
                    <li class="flex items-start gap-2">
                        @if($tier->can_remove_watermark)
                            <span class="text-emerald-600 font-bold">✓</span>
                            <span class="text-emerald-800 font-semibold">100% Bebas Hapus Watermark</span>
                        @else
                            <span class="text-stone-400 font-medium">ℹ</span>
                            <span class="text-stone-500">Watermark TemanHidup Ditampilkan</span>
                        @endif
                    </li>
                </ul>
            </div>

            {{-- Action Button --}}
            <div class="p-6 pt-0 mt-4">
                @if($isCurrent)
                <button type="button" disabled
                        class="w-full py-2.5 px-4 bg-stone-100 text-stone-400 rounded-xl text-xs font-semibold cursor-not-allowed">
                    Paket Sedang Aktif
                </button>
                @else
                <form method="POST" action="{{ route('couple.upgrade.process', $couple) }}" onsubmit="return confirm('Aktifkan paket {{ $tier->name }} untuk undangan Anda?')">
                    @csrf
                    <input type="hidden" name="plan" value="{{ $tier->code }}">
                    <button type="submit"
                            class="w-full py-2.5 px-4 rounded-xl text-xs font-semibold transition-all shadow-xs {{ $isGold ? 'bg-gradient-to-r from-amber-500 to-yellow-500 hover:from-amber-600 hover:to-yellow-600 text-stone-950' : ($isPopular ? 'bg-amber-600 hover:bg-amber-700 text-white' : 'bg-stone-900 hover:bg-stone-800 text-white') }}">
                        Pilih {{ $tier->name }} &rarr;
                    </button>
                </form>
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
                <h3 class="text-base font-bold text-stone-900 mt-1">Pengaturan Watermark TemanHidup (White-Label)</h3>
                <p class="text-xs text-stone-500 mt-0.5">Sebagai pemegang paket Gold VIP, Anda memiliki kebebasan untuk menampilkan atau menyembunyikan branding TemanHidup di footer undangan digital.</p>
            </div>

            <form method="POST" action="{{ route('couple.upgrade.process', $couple) }}" class="flex items-center gap-3">
                @csrf
                <input type="hidden" name="plan" value="{{ $couple->plan }}">
                <label class="flex items-center gap-2 text-xs font-semibold text-stone-700 cursor-pointer">
                    <input type="checkbox" name="show_watermark" value="1" {{ $couple->show_watermark ? 'checked' : '' }}
                           onchange="this.form.submit()"
                           class="rounded text-stone-900 focus:ring-stone-500">
                    <span>Tampilkan Watermark TemanHidup</span>
                </label>
            </form>
        </div>
    </div>
    @endif

</div>
@endsection
