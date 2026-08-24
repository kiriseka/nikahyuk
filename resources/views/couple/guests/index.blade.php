@extends('couple.layouts.dashboard')
@section('title', 'Daftar Tamu & RSVP')

@section('dashboard-content')

@php
    $canAdd = $couple->canAddGuest(1);
    $canBlast = $couple->canUseWhatsappBlaster();
    $limit = $couple->guests_limit;
    $totalGuests = $stats['total'];
    $usagePercent = $limit ? min(100, round(($totalGuests / $limit) * 100)) : 0;
@endphp

{{-- Header & Primary Actions --}}
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-4">
    <div>
        <h1 class="text-2xl sm:text-3xl font-light text-stone-900" style="font-family: 'Cormorant Garamond', serif; font-weight: 600;">
            Daftar Tamu & RSVP
        </h1>
        <p class="text-xs sm:text-sm text-stone-500 mt-0.5">
            Total {{ $stats['total'] }} tamu · {{ $stats['attending'] }} konfirmasi hadir ({{ $stats['headcount'] }} pax) · {{ $stats['whatsapp_sent'] }} terkirim WA
        </p>
    </div>

    {{-- Action Buttons --}}
    <div class="flex flex-wrap items-center gap-2">
        <button type="button"
                @click="$dispatch('open-custom-link-modal')"
                class="px-3.5 py-2.5 bg-amber-500 hover:bg-amber-600 text-white rounded-xl text-xs font-semibold transition-all flex items-center gap-1.5 shadow-xs cursor-pointer"
                title="Buat link undangan bertuliskan nama tamu secara instan tanpa menambah ke database tamu">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/>
            </svg>
            <span>+ Buat Link Custom</span>
        </button>

        @if($canBlast)
        <a href="{{ route('couple.whatsapp-blaster.index', $couple) }}"
           class="px-3.5 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-xs font-semibold transition-colors flex items-center gap-1.5 shadow-xs"
           title="Buka antrean broadcast WhatsApp Blaster">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/>
            </svg>
            <span>🚀 WA Blaster</span>
        </a>
        @else
        <button type="button"
                @click="$dispatch('open-upsell', {
                    title: '📱 WhatsApp Broadcast Blaster',
                    message: 'Fitur kirim undangan WhatsApp massal dengan antrean otomatis dan template kustom tersedia mulai dari <strong>Paket Silver (Rp 99.000)</strong> dan <strong>Gold VIP</strong>.',
                    icon: '📱',
                    plan: 'silver'
                })"
                class="px-3.5 py-2.5 bg-emerald-700/80 hover:bg-emerald-800 text-white rounded-xl text-xs font-semibold transition-colors flex items-center gap-1.5 shadow-xs cursor-pointer">
            <span>🔒 WA Blaster</span>
        </button>
        @endif

        @if($canAdd)
        <a href="{{ route('couple.guests.create', $couple) }}"
           class="flex-1 sm:flex-none justify-center px-4 py-2.5 bg-stone-900 text-white rounded-xl text-xs font-semibold hover:bg-stone-800 transition-colors flex items-center gap-1.5 shadow-xs">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            <span>+ Tambah Tamu</span>
        </a>

        <a href="{{ route('couple.guests.import', $couple) }}"
           class="px-3 py-2.5 bg-white border border-stone-200 text-stone-700 rounded-xl text-xs font-medium hover:bg-stone-50 transition-colors flex items-center gap-1.5 shadow-xs">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-stone-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l4-4m0 0l4 4m-4-4v12"/>
            </svg>
            <span>Impor Excel</span>
        </a>
        @else
        <button type="button"
                @click="$dispatch('open-upsell', {
                    title: '👥 Kuota Tamu Telah Penuh',
                    message: 'Paket akun Anda saat ini (<strong>{{ $couple->plan_label }}</strong>) telah mencapai batas maksimal <strong>{{ $limit }} tamu</strong>.<br><br>Upgrade ke <strong>Paket Bronze (100 Tamu)</strong>, <strong>Silver (350 Tamu)</strong>, atau <strong>Gold VIP (Unlimited Tamu)</strong> untuk menambah undangan tanpa batas!',
                    icon: '👥'
                })"
                class="flex-1 sm:flex-none justify-center px-4 py-2.5 bg-gradient-to-r from-amber-600 to-yellow-600 text-stone-950 font-bold rounded-xl text-xs hover:from-amber-700 hover:to-yellow-700 transition-all flex items-center gap-1.5 shadow-xs cursor-pointer">
            <span>🔒 Tambah Tamu (Kuota Penuh)</span>
        </button>
        @endif

        <a href="{{ route('couple.whatsapp.edit', $couple) }}"
           class="px-3 py-2.5 bg-white border border-stone-200 text-stone-700 rounded-xl text-xs font-medium hover:bg-stone-50 transition-colors flex items-center gap-1.5 shadow-xs"
           title="Atur format kata-kata pesan WhatsApp">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
            </svg>
            <span>Format Pesan WA</span>
        </a>

        <a href="{{ route('couple.guests.export', $couple) }}"
           class="px-3 py-2.5 bg-emerald-50 border border-emerald-300/80 text-emerald-800 rounded-xl text-xs font-semibold hover:bg-emerald-100 transition-colors flex items-center gap-1.5 shadow-xs"
           title="Download data tamu dalam file Excel">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
            </svg>
            <span>Export (.xlsx)</span>
        </a>
    </div>
</div>

{{-- Quota Bar Pill --}}
<div class="mb-6 p-4 rounded-2xl border flex flex-col sm:flex-row sm:items-center justify-between gap-3 {{ !$canAdd ? 'bg-amber-50/70 border-amber-200 text-amber-900' : 'bg-stone-50 border-stone-200/80 text-stone-700' }}">
    <div class="flex items-center gap-2.5 text-xs">
        <span class="text-base">{{ !$canAdd ? '⚠️' : '📊' }}</span>
        <div>
            <span class="font-bold">Status Kuota Tamu:</span>
            <span>{{ $totalGuests }} dari {{ $limit ? $limit . ' Tamu' : 'Unlimited' }} terdaftar ({{ $limit ? $usagePercent . '%' : 'Unlimited' }} — Paket {{ $couple->plan_label }})</span>
        </div>
    </div>

    @if(!$canAdd)
    <a href="{{ route('couple.upgrade.show', $couple) }}"
       class="inline-flex items-center gap-1 text-xs font-bold text-amber-800 hover:text-amber-950 underline shrink-0">
        <span>Upgrade ke Kuota Tamu Lebih Besar</span> &rarr;
    </a>
    @endif
</div>

{{-- Quick Filter Pills (Category, RSVP & WhatsApp Status) --}}
<div class="space-y-2 mb-4">
    {{-- Category Pills --}}
    <div class="flex items-center gap-1.5 overflow-x-auto pb-1 scrollbar-none text-xs">
        <span class="text-[11px] font-semibold text-stone-400 uppercase tracking-wider mr-1">Kategori:</span>
        <a href="{{ route('couple.guests.index', ['couple' => $couple, 'status' => request('status'), 'wa_status' => request('wa_status'), 'search' => request('search')]) }}"
           class="px-3 py-1 rounded-full font-medium whitespace-nowrap transition-all {{ !request('category') ? 'bg-stone-900 text-white shadow-xs' : 'bg-white text-stone-600 border border-stone-200 hover:bg-stone-50' }}">
            Semua ({{ $stats['total'] }})
        </a>
        <a href="{{ route('couple.guests.index', ['couple' => $couple, 'category' => 'vip', 'status' => request('status'), 'wa_status' => request('wa_status'), 'search' => request('search')]) }}"
           class="px-3 py-1 rounded-full font-medium whitespace-nowrap transition-all {{ request('category') === 'vip' ? 'bg-amber-600 text-white shadow-xs' : 'bg-white text-amber-800 border border-amber-200 hover:bg-amber-50' }}">
            ⭐ VIP ({{ $stats['vip'] }})
        </a>
        <a href="{{ route('couple.guests.index', ['couple' => $couple, 'category' => 'family', 'status' => request('status'), 'wa_status' => request('wa_status'), 'search' => request('search')]) }}"
           class="px-3 py-1 rounded-full font-medium whitespace-nowrap transition-all {{ request('category') === 'family' ? 'bg-emerald-600 text-white shadow-xs' : 'bg-white text-emerald-800 border border-emerald-200 hover:bg-emerald-50' }}">
            🏡 Keluarga ({{ $stats['family'] }})
        </a>
        <a href="{{ route('couple.guests.index', ['couple' => $couple, 'category' => 'close_friends', 'status' => request('status'), 'wa_status' => request('wa_status'), 'search' => request('search')]) }}"
           class="px-3 py-1 rounded-full font-medium whitespace-nowrap transition-all {{ request('category') === 'close_friends' ? 'bg-sky-600 text-white shadow-xs' : 'bg-white text-sky-800 border border-sky-200 hover:bg-sky-50' }}">
            ✨ Sahabat ({{ $stats['close_friends'] }})
        </a>
        <a href="{{ route('couple.guests.index', ['couple' => $couple, 'category' => 'regular', 'status' => request('status'), 'wa_status' => request('wa_status'), 'search' => request('search')]) }}"
           class="px-3 py-1 rounded-full font-medium whitespace-nowrap transition-all {{ request('category') === 'regular' ? 'bg-stone-700 text-white shadow-xs' : 'bg-white text-stone-600 border border-stone-200 hover:bg-stone-50' }}">
            Reguler ({{ $stats['regular'] }})
        </a>
    </div>

    {{-- RSVP & WhatsApp Status Pills --}}
    <div class="flex items-center gap-1.5 overflow-x-auto pb-1 scrollbar-none text-xs">
        <span class="text-[11px] font-semibold text-stone-400 uppercase tracking-wider mr-1">RSVP:</span>
        <a href="{{ route('couple.guests.index', ['couple' => $couple, 'category' => request('category'), 'wa_status' => request('wa_status'), 'search' => request('search')]) }}"
           class="px-3 py-1 rounded-full font-medium whitespace-nowrap transition-all {{ !request('status') ? 'bg-stone-800 text-white shadow-xs' : 'bg-white text-stone-600 border border-stone-200 hover:bg-stone-50' }}">
            Semua
        </a>
        <a href="{{ route('couple.guests.index', ['couple' => $couple, 'status' => 'attending', 'category' => request('category'), 'wa_status' => request('wa_status'), 'search' => request('search')]) }}"
           class="px-3 py-1 rounded-full font-medium whitespace-nowrap transition-all {{ request('status') === 'attending' ? 'bg-emerald-600 text-white shadow-xs' : 'bg-white text-stone-600 border border-stone-200 hover:bg-stone-50' }}">
            Hadir ({{ $stats['attending'] }})
        </a>
        <a href="{{ route('couple.guests.index', ['couple' => $couple, 'status' => 'pending', 'category' => request('category'), 'wa_status' => request('wa_status'), 'search' => request('search')]) }}"
           class="px-3 py-1 rounded-full font-medium whitespace-nowrap transition-all {{ request('status') === 'pending' ? 'bg-amber-600 text-white shadow-xs' : 'bg-white text-stone-600 border border-stone-200 hover:bg-stone-50' }}">
            Menunggu ({{ $stats['pending'] }})
        </a>
        <a href="{{ route('couple.guests.index', ['couple' => $couple, 'status' => 'declined', 'category' => request('category'), 'wa_status' => request('wa_status'), 'search' => request('search')]) }}"
           class="px-3 py-1 rounded-full font-medium whitespace-nowrap transition-all {{ request('status') === 'declined' ? 'bg-red-600 text-white shadow-xs' : 'bg-white text-stone-600 border border-stone-200 hover:bg-stone-50' }}">
            Tidak Hadir ({{ $stats['declined'] }})
        </a>

        <span class="text-[11px] font-semibold text-stone-400 uppercase tracking-wider ml-3 mr-1">Status WA:</span>
        <a href="{{ route('couple.guests.index', ['couple' => $couple, 'category' => request('category'), 'status' => request('status'), 'wa_status' => 'unsent', 'search' => request('search')]) }}"
           class="px-3 py-1 rounded-full font-medium whitespace-nowrap transition-all {{ request('wa_status') === 'unsent' ? 'bg-amber-600 text-white shadow-xs' : 'bg-white text-amber-800 border border-amber-200 hover:bg-amber-50' }}">
            ⏳ Belum Dikirim ({{ $stats['whatsapp_unsent'] }})
        </a>
        <a href="{{ route('couple.guests.index', ['couple' => $couple, 'category' => request('category'), 'status' => request('status'), 'wa_status' => 'sent', 'search' => request('search')]) }}"
           class="px-3 py-1 rounded-full font-medium whitespace-nowrap transition-all {{ request('wa_status') === 'sent' ? 'bg-emerald-600 text-white shadow-xs' : 'bg-white text-emerald-800 border border-emerald-200 hover:bg-emerald-50' }}">
            ✓ Terkirim WA ({{ $stats['whatsapp_sent'] }})
        </a>
    </div>
</div>

{{-- Search Input --}}
<div class="bg-white p-3 sm:p-4 rounded-xl border border-stone-200/80 shadow-xs mb-5">
    <form method="GET" action="{{ route('couple.guests.index', $couple) }}" class="flex items-center gap-2">
        @if(request('status'))
            <input type="hidden" name="status" value="{{ request('status') }}">
        @endif
        @if(request('category'))
            <input type="hidden" name="category" value="{{ request('category') }}">
        @endif
        @if(request('wa_status'))
            <input type="hidden" name="wa_status" value="{{ request('wa_status') }}">
        @endif
        <div class="relative flex-1">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 absolute left-3.5 top-1/2 -translate-y-1/2 text-stone-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
            </svg>
            <input type="text" name="search" value="{{ request('search') }}"
                   placeholder="Cari nama tamu, nomor HP, atau meja..."
                   class="w-full text-xs sm:text-sm bg-stone-50 border border-stone-200/90 rounded-lg pl-9 pr-3 py-2 focus:outline-none focus:border-stone-500 transition-colors">
        </div>
        <button type="submit" class="px-4 py-2 bg-stone-800 text-white rounded-lg text-xs font-medium hover:bg-stone-700 transition-colors">
            Cari
        </button>
        @if(request('search') || request('status') || request('category') || request('wa_status'))
        <a href="{{ route('couple.guests.index', $couple) }}" class="px-2 py-2 text-stone-400 hover:text-stone-700 text-xs">
            Reset
        </a>
        @endif
    </form>
</div>

{{-- Guests Container with Alpine Multi-Select and Bulk Actions --}}
<div x-data="guestTableApp(@js($guests->pluck('id')->toArray()))">

    @if($guests->isNotEmpty())

        {{-- 1. Mobile Cards View (< md) --}}
        <div class="md:hidden space-y-3">
            @foreach($guests as $guest)
            @php
                $guestInviteUrl = route('invite.show', ['couple' => $couple->slug, 't' => $guest->unique_token, 'to' => $guest->name]);
            @endphp
            <div class="bg-white rounded-xl border border-stone-200/80 p-4 shadow-xs space-y-3 transition-colors"
                 :class="selectedIds.includes({{ $guest->id }}) ? 'bg-amber-50/40 border-amber-300' : ''">
                <div class="flex items-start justify-between gap-2">
                    <div class="flex items-start gap-2.5">
                        <input type="checkbox"
                               value="{{ $guest->id }}"
                               x-model="selectedIds"
                               class="mt-1 rounded text-stone-900 focus:ring-stone-800 cursor-pointer">
                        <div>
                            <div class="flex items-center gap-1.5 flex-wrap">
                                <h2 class="text-sm font-semibold text-stone-900">{{ $guest->name }}</h2>
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-semibold border {{ $guest->category_badge_class }}">
                                    {{ $guest->category_label }}
                                </span>
                                @if($guest->table_number)
                                <span class="text-[10px] text-stone-600 font-medium bg-stone-100 px-1.5 py-0.5 rounded-md border border-stone-200">
                                    🪑 {{ $guest->table_number }}
                                </span>
                                @endif
                            </div>
                            <p class="text-xs text-stone-400 mt-0.5 font-mono">
                                {{ $guest->phone ? $guest->phone : 'Tanpa nomor HP' }}
                            </p>
                        </div>
                    </div>

                    {{-- Status Badges --}}
                    <div class="flex flex-col items-end gap-1">
                        @if($guest->rsvp_status === 'attending')
                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800 border border-emerald-200">
                                ✓ Hadir ({{ $guest->party_size }} pax)
                            </span>
                        @elseif($guest->rsvp_status === 'declined')
                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold bg-red-100 text-red-800 border border-red-200">
                                ✕ Tidak Hadir
                            </span>
                        @else
                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-100 text-amber-800 border border-amber-200">
                                ⏳ Menunggu
                            </span>
                        @endif

                        {{-- WhatsApp Send Status Pill --}}
                        <button type="button"
                                @click="toggleWhatsappStatus({{ $guest->id }}, $el)"
                                class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-semibold border transition-colors cursor-pointer {{ $guest->whatsapp_status_badge_class }}"
                                title="Klik untuk mengubah status pengiriman WhatsApp">
                            <span>{{ $guest->isWhatsappSent() ? '✓ WA Terkirim' : '⏳ Belum WA' }}</span>
                        </button>
                    </div>
                </div>

                @if($guest->dietary_notes)
                <div class="text-[11px] text-stone-600 bg-stone-50 px-2.5 py-1.5 rounded-lg border border-stone-100">
                    🍽 {{ $guest->dietary_notes }}
                </div>
                @endif

                {{-- Mobile Action Buttons Bar --}}
                <div class="pt-2 border-t border-stone-100 flex items-center justify-between gap-2">
                    <div class="flex items-center gap-1.5">
                        {{-- Copy Link --}}
                        <button onclick="navigator.clipboard.writeText('{{ $guestInviteUrl }}').then(() => { this.textContent = '✓ Disalin'; setTimeout(() => this.textContent = 'Salin Link', 2000); })"
                                class="px-2.5 py-1.5 text-[11px] font-medium bg-stone-100 text-stone-700 rounded-lg hover:bg-stone-200 transition-colors">
                            Salin Link
                        </button>

                        {{-- WhatsApp --}}
                        @if($guest->phone)
                        <a href="{{ $guest->whatsapp_link }}" target="_blank" rel="noopener"
                           class="px-3 py-1.5 text-[11px] font-semibold bg-emerald-600 text-white rounded-lg hover:bg-emerald-700 transition-colors flex items-center gap-1">
                            <span>WA</span>
                        </a>
                        @else
                        @php
                            $waShareGeneric = "https://api.whatsapp.com/send?text=" . urlencode("Halo {$guest->name}, kami mengundang Anda ke pernikahan kami 💍\n{$guestInviteUrl}");
                        @endphp
                        <a href="{{ $waShareGeneric }}" target="_blank" rel="noopener"
                           class="px-2.5 py-1.5 text-[11px] font-medium border border-emerald-300 text-emerald-700 rounded-lg hover:bg-emerald-50 transition-colors">
                            Kirim WA
                        </a>
                        @endif
                    </div>

                    {{-- Edit & Delete --}}
                    <div class="flex items-center gap-3">
                        <a href="{{ route('couple.guests.edit', [$couple, $guest]) }}"
                           class="text-xs text-stone-500 hover:text-stone-900 font-medium">
                            Edit
                        </a>
                        <form method="POST" action="{{ route('couple.guests.destroy', [$couple, $guest]) }}"
                              onsubmit="return confirm('Hapus tamu {{ addslashes($guest->name) }}?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-xs text-red-500 hover:text-red-700 font-medium">
                                Hapus
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        {{-- 2. Desktop Table View (>= md) --}}
        <div class="hidden md:block bg-white rounded-2xl border border-stone-200/80 overflow-hidden shadow-xs">
            <table class="w-full text-xs text-left">
                <thead>
                    <tr class="border-b border-stone-200/80 bg-stone-50/70 text-stone-500 uppercase tracking-wider font-medium">
                        <th class="px-4 py-3.5 w-10 text-center">
                            <input type="checkbox"
                                   @change="toggleSelectAll()"
                                   :checked="selectAll"
                                   class="rounded text-stone-900 focus:ring-stone-800 cursor-pointer">
                        </th>
                        <th class="px-5 py-3.5">Nama Tamu & Kategori</th>
                        <th class="px-5 py-3.5">Meja</th>
                        <th class="px-5 py-3.5">Status RSVP</th>
                        <th class="px-5 py-3.5">Status WA</th>
                        <th class="px-5 py-3.5">Pax</th>
                        <th class="px-5 py-3.5">Link Undangan & WA</th>
                        <th class="px-5 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-100">
                    @foreach($guests as $guest)
                    @php
                        $guestInviteUrl = route('invite.show', ['couple' => $couple->slug, 't' => $guest->unique_token, 'to' => $guest->name]);
                    @endphp
                    <tr class="hover:bg-stone-50/60 transition-colors"
                        :class="selectedIds.includes({{ $guest->id }}) ? 'bg-amber-50/30' : ''">
                        <td class="px-4 py-4 text-center">
                            <input type="checkbox"
                                   value="{{ $guest->id }}"
                                   x-model="selectedIds"
                                   class="rounded text-stone-900 focus:ring-stone-800 cursor-pointer">
                        </td>
                        <td class="px-5 py-4">
                            <div class="flex items-center gap-2 flex-wrap">
                                <p class="font-semibold text-stone-900 text-sm">{{ $guest->name }}</p>
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-semibold border {{ $guest->category_badge_class }}">
                                    {{ $guest->category_label }}
                                </span>
                            </div>
                            @if($guest->phone)
                            <p class="text-stone-400 mt-0.5 font-mono text-[11px]">{{ $guest->phone }}</p>
                            @endif
                            @if($guest->dietary_notes)
                            <p class="text-stone-500 mt-1 italic text-[11px]">🍽 {{ $guest->dietary_notes }}</p>
                            @endif
                        </td>
                        <td class="px-5 py-4">
                            @if($guest->table_number)
                                <span class="inline-flex items-center px-2 py-1 rounded-md text-[11px] font-semibold bg-stone-100 text-stone-800 border border-stone-200">
                                    🪑 {{ $guest->table_number }}
                                </span>
                            @else
                                <span class="text-stone-400 italic text-[11px]">-</span>
                            @endif
                        </td>
                        <td class="px-5 py-4">
                            @if($guest->rsvp_status === 'attending')
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-semibold bg-emerald-50 text-emerald-800 border border-emerald-200">
                                    ✓ Hadir ({{ $guest->party_size }} pax)
                                </span>
                            @elseif($guest->rsvp_status === 'declined')
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-semibold bg-red-50 text-red-700 border border-red-200">
                                    ✕ Tidak Hadir
                                </span>
                            @else
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-semibold bg-amber-50 text-amber-800 border border-amber-200">
                                    ⏳ Menunggu
                                </span>
                            @endif
                        </td>
                        <td class="px-5 py-4">
                            <button type="button"
                                    @click="toggleWhatsappStatus({{ $guest->id }}, $el)"
                                    class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[11px] font-semibold border transition-all cursor-pointer {{ $guest->whatsapp_status_badge_class }}"
                                    title="Klik untuk mengubah status kirim WhatsApp">
                                <span>{{ $guest->isWhatsappSent() ? '✓ Terkirim' : '⏳ Belum' }}</span>
                            </button>
                        </td>
                        <td class="px-5 py-4 font-semibold text-stone-700">
                            {{ $guest->party_size }}
                        </td>
                        <td class="px-5 py-4">
                            <div class="flex items-center gap-2">
                                <button onclick="navigator.clipboard.writeText('{{ $guestInviteUrl }}').then(() => { this.textContent = '✓ Disalin'; setTimeout(() => this.textContent = 'Salin Link', 2000); })"
                                        class="px-2.5 py-1 text-[11px] font-medium border border-stone-200 text-stone-700 rounded-lg hover:bg-stone-100 transition-colors">
                                    Salin Link
                                </button>

                                @if($guest->phone)
                                <a href="{{ $guest->whatsapp_link }}" target="_blank" rel="noopener"
                                   class="px-2.5 py-1 text-[11px] font-semibold bg-emerald-600 text-white rounded-lg hover:bg-emerald-700 transition-colors flex items-center gap-1">
                                    <span>WA</span>
                                </a>
                                @else
                                @php
                                    $waShareGeneric = "https://api.whatsapp.com/send?text=" . urlencode("Halo {$guest->name}, kami mengundang Anda ke pernikahan kami 💍\n{$guestInviteUrl}");
                                @endphp
                                <a href="{{ $waShareGeneric }}" target="_blank" rel="noopener"
                                   class="px-2.5 py-1 text-[11px] font-medium border border-emerald-300 text-emerald-700 rounded-lg hover:bg-emerald-50 transition-colors"
                                   title="Bagikan via WhatsApp">
                                    Share WA
                                </a>
                                @endif
                            </div>
                        </td>
                        <td class="px-5 py-4 text-right">
                            <div class="flex items-center justify-end gap-3">
                                <a href="{{ route('couple.guests.edit', [$couple, $guest]) }}"
                                   class="text-stone-500 hover:text-stone-900 font-medium">
                                    Edit
                                </a>
                                <form method="POST" action="{{ route('couple.guests.destroy', [$couple, $guest]) }}"
                                      onsubmit="return confirm('Hapus tamu {{ addslashes($guest->name) }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-500 hover:text-red-700 font-medium">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if($guests->hasPages())
        <div class="mt-4">
            {{ $guests->links() }}
        </div>
        @endif

    @else
        {{-- Empty State --}}
        <div class="bg-white rounded-2xl border border-stone-200/80 p-8 sm:p-12 text-center text-stone-500 shadow-xs">
            <div class="w-12 h-12 rounded-full bg-stone-100 text-stone-400 flex items-center justify-center mx-auto mb-3 text-xl">
                👥
            </div>
            <h3 class="text-base font-semibold text-stone-800">Belum Ada Tamu Terdaftar</h3>
            <p class="text-xs text-stone-400 max-w-sm mx-auto mt-1 mb-6">
                Mulai tambahkan tamu undangan atau impor dari file Excel untuk membagikan link undangan digital Anda.
            </p>
            <div class="flex flex-col sm:flex-row items-center justify-center gap-3">
                <button type="button"
                        @click="$dispatch('open-custom-link-modal')"
                        class="w-full sm:w-auto px-5 py-2.5 bg-amber-500 hover:bg-amber-600 text-white rounded-xl text-xs font-semibold transition-all shadow-xs cursor-pointer">
                    ✨ Buat Link Custom (Instan)
                </button>
                <a href="{{ route('couple.guests.create', $couple) }}"
                   class="w-full sm:w-auto px-5 py-2.5 bg-stone-900 text-white rounded-xl text-xs font-semibold hover:bg-stone-800 transition-colors">
                    + Tambah Tamu
                </a>
                <a href="{{ route('couple.guests.import', $couple) }}"
                   class="w-full sm:w-auto px-5 py-2.5 bg-white border border-stone-200 text-stone-700 rounded-xl text-xs font-medium hover:bg-stone-50 transition-colors">
                    Impor Masal (.xlsx)
                </a>
            </div>
        </div>
    @endif

    {{-- Floating Bulk Action Toolbar --}}
    <div x-show="selectedIds.length > 0"
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0 translate-y-4"
         x-transition:enter-end="opacity-100 translate-y-0"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100 translate-y-0"
         x-transition:leave-end="opacity-0 translate-y-4"
         class="fixed bottom-6 inset-x-0 z-40 max-w-2xl mx-auto px-4 pointer-events-none"
         style="display: none;">
        <div class="bg-stone-900 text-white rounded-2xl p-3 sm:p-4 shadow-2xl border border-stone-700/80 flex flex-wrap items-center justify-between gap-3 pointer-events-auto">
            <div class="flex items-center gap-2">
                <span class="px-2 py-0.5 rounded-md bg-stone-800 text-amber-400 font-mono font-bold text-xs" x-text="selectedIds.length"></span>
                <span class="text-xs font-semibold">Tamu Dipilih</span>
            </div>

            <div class="flex items-center gap-2 flex-wrap">
                {{-- Open in WhatsApp Blaster --}}
                <button type="button"
                        @click="openSelectedInBlaster()"
                        class="px-3 py-1.5 bg-emerald-600 hover:bg-emerald-700 text-white font-bold rounded-xl text-xs transition-colors flex items-center gap-1.5 shadow-xs cursor-pointer">
                    <span>🚀 Kirim WA Blaster</span>
                </button>

                {{-- Mark Sent --}}
                <button type="button"
                        @click="bulkAction('mark_sent')"
                        class="px-2.5 py-1.5 bg-stone-800 hover:bg-stone-700 text-stone-200 rounded-xl text-xs font-medium transition-colors cursor-pointer">
                    ✓ Tandai Terkirim
                </button>

                {{-- Mark Unsent --}}
                <button type="button"
                        @click="bulkAction('mark_unsent')"
                        class="px-2.5 py-1.5 bg-stone-800 hover:bg-stone-700 text-stone-200 rounded-xl text-xs font-medium transition-colors cursor-pointer">
                    🔄 Reset WA
                </button>

                {{-- Delete --}}
                <button type="button"
                        @click="bulkAction('delete')"
                        class="px-2.5 py-1.5 bg-red-950/80 hover:bg-red-900 text-red-300 border border-red-800/80 rounded-xl text-xs font-medium transition-colors cursor-pointer">
                    🗑️ Hapus
                </button>

                {{-- Deselect All --}}
                <button type="button"
                        @click="selectedIds = []"
                        class="p-1.5 text-stone-400 hover:text-white rounded-lg transition-colors cursor-pointer"
                        title="Batal pilih">
                    ✕
                </button>
            </div>
        </div>
    </div>

</div>

{{-- Custom Link Generator Modal --}}
@include('couple.partials.custom-link-modal')

@push('scripts')
<script>
function guestTableApp(pageGuestIds) {
    return {
        selectedIds: [],
        allIds: pageGuestIds || [],

        get selectAll() {
            return this.allIds.length > 0 && this.allIds.every(id => this.selectedIds.includes(id));
        },

        toggleSelectAll() {
            if (this.selectAll) {
                this.selectedIds = [];
            } else {
                this.selectedIds = [...this.allIds];
            }
        },

        openSelectedInBlaster() {
            if (this.selectedIds.length === 0) return;
            const url = `{{ route('couple.whatsapp-blaster.index', $couple) }}?selected=${this.selectedIds.join(',')}&wa_status=all`;
            window.location.href = url;
        },

        async toggleWhatsappStatus(guestId, btnEl) {
            const isCurrentlySent = btnEl.textContent.includes('Terkirim');
            const endpoint = isCurrentlySent
                ? `{{ route('couple.whatsapp-blaster.mark-unsent', ['couple' => $couple, 'guest' => ':guest_id']) }}`.replace(':guest_id', guestId)
                : `{{ route('couple.whatsapp-blaster.mark-sent', ['couple' => $couple, 'guest' => ':guest_id']) }}`.replace(':guest_id', guestId);

            try {
                const res = await fetch(endpoint, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    }
                });

                if (res.ok) {
                    if (isCurrentlySent) {
                        btnEl.className = 'inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[11px] font-semibold border transition-all cursor-pointer bg-stone-100 text-stone-600 border-stone-200';
                        btnEl.innerHTML = '<span>⏳ Belum</span>';
                    } else {
                        btnEl.className = 'inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[11px] font-semibold border transition-all cursor-pointer bg-emerald-100 text-emerald-800 border-emerald-300';
                        btnEl.innerHTML = '<span>✓ Terkirim</span>';
                    }
                }
            } catch (err) {
                console.error('Failed to toggle status:', err);
            }
        },

        async bulkAction(actionType) {
            if (this.selectedIds.length === 0) return;

            if (actionType === 'delete') {
                if (!confirm(`Hapus ${this.selectedIds.length} tamu terpilih secara permanen?`)) {
                    return;
                }
            }

            try {
                const res = await fetch(`{{ route('couple.whatsapp-blaster.bulk-action', $couple) }}`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({
                        action: actionType,
                        guest_ids: this.selectedIds
                    })
                });

                if (res.ok) {
                    window.location.reload();
                }
            } catch (err) {
                console.error('Bulk action error:', err);
            }
        }
    };
}
</script>
@endpush

@endsection
