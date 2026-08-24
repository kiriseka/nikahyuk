@extends('admin.layouts.app')

@section('title', 'Manajemen Pasangan & Akun')
@section('page-title', 'Pasangan & Akun')

@section('content')
<div class="space-y-6">

    {{-- Header & Stats Summary --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl sm:text-3xl font-light text-stone-900 tracking-wide" style="font-family: 'Cormorant Garamond', serif;">
                Daftar Pasangan & Undangan
            </h1>
            <p class="text-xs text-stone-500 mt-1">
                Kelola akun pasangan, aktivasi undangan, masa berlaku langganan, dan akses langsung ke portal pasangan.
            </p>
        </div>

        <a href="{{ route('admin.couples.create') }}"
           class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-amber-600 hover:bg-amber-700 text-white text-xs font-semibold shadow-sm hover:shadow transition-all">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            <span>Tambah Pasangan Baru</span>
        </a>
    </div>

    {{-- Filters & Search Bar --}}
    <div class="bg-white border border-stone-200/80 rounded-2xl p-4 shadow-xs">
        <form method="GET" action="{{ route('admin.couples.index') }}" class="grid grid-cols-1 sm:grid-cols-12 gap-3">
            {{-- Search --}}
            <div class="sm:col-span-6 relative">
                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-stone-400">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                </div>
                <input type="text"
                       name="search"
                       value="{{ $search }}"
                       placeholder="Cari nama mempelai, email, atau slug..."
                       class="w-full pl-10 pr-4 py-2 text-xs rounded-xl bg-stone-50 border border-stone-200 text-stone-800 placeholder-stone-400 focus:outline-none focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500">
            </div>

            {{-- Status Filter --}}
            <div class="sm:col-span-3">
                <select name="status"
                        onchange="this.form.submit()"
                        class="w-full px-3 py-2 text-xs rounded-xl bg-stone-50 border border-stone-200 text-stone-700 focus:outline-none focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500">
                    <option value="">Semua Status Akun</option>
                    <option value="active" {{ $status === 'active' ? 'selected' : '' }}>Aktif</option>
                    <option value="inactive" {{ $status === 'inactive' ? 'selected' : '' }}>Nonaktif / Suspended</option>
                    <option value="expired" {{ $status === 'expired' ? 'selected' : '' }}>Kedaluwarsa (Expired)</option>
                </select>
            </div>

            {{-- Plan Filter --}}
            <div class="sm:col-span-2">
                <select name="plan"
                        onchange="this.form.submit()"
                        class="w-full px-3 py-2 text-xs rounded-xl bg-stone-50 border border-stone-200 text-stone-700 focus:outline-none focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500">
                    <option value="">Semua Paket</option>
                    <option value="free" {{ $plan === 'free' ? 'selected' : '' }}>Free</option>
                    <option value="premium" {{ $plan === 'premium' ? 'selected' : '' }}>Premium</option>
                </select>
            </div>

            {{-- Submit & Clear --}}
            <div class="sm:col-span-1 flex items-center gap-1">
                <button type="submit" class="w-full h-full py-2 bg-stone-800 hover:bg-stone-900 text-white rounded-xl text-xs font-semibold transition-colors flex items-center justify-center">
                    Cari
                </button>
                @if($search || $status || $plan)
                <a href="{{ route('admin.couples.index') }}" title="Reset Filter" class="p-2 text-stone-400 hover:text-stone-700 rounded-xl hover:bg-stone-100 transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </a>
                @endif
            </div>
        </form>
    </div>

    {{-- Couples List Container (Mobile Cards + Desktop Table) --}}
    @if($couples->isNotEmpty())

        {{-- 1. Mobile Cards View (< md) --}}
        <div class="md:hidden space-y-3">
            @foreach($couples as $couple)
            <div class="bg-white rounded-2xl border border-stone-200/80 p-4 shadow-xs space-y-3" x-data="{ extendOpen: false }">
                {{-- Header: Couple Name & Plan --}}
                <div class="flex items-start justify-between gap-2">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-amber-500/10 border border-amber-500/20 text-amber-700 font-bold text-xs flex items-center justify-center shrink-0">
                            {{ strtoupper(substr($couple->bride_name, 0, 1) . substr($couple->groom_name, 0, 1)) }}
                        </div>
                        <div>
                            <h2 class="text-sm font-bold text-stone-900 leading-snug">
                                {{ $couple->bride_name }} & {{ $couple->groom_name }}
                            </h2>
                            <p class="text-[11px] text-stone-400 mt-0.5 truncate max-w-[180px]">
                                {{ $couple->user?->email ?? '-' }}
                            </p>
                        </div>
                    </div>

                    {{-- Plan Badge --}}
                    <span class="px-2.5 py-0.5 text-[10px] font-bold uppercase tracking-wider rounded-full shrink-0 {{ $couple->plan === 'premium' || $couple->plan === 'gold' ? 'bg-amber-100 text-amber-800 border border-amber-300' : 'bg-stone-100 text-stone-700 border border-stone-200' }}">
                        {{ $couple->plan_label ?? ucfirst($couple->plan) }}
                    </span>
                </div>

                {{-- Meta Info: Wedding Date, Guests, Messages --}}
                <div class="grid grid-cols-2 gap-2 text-xs bg-stone-50 p-2.5 rounded-xl border border-stone-100 text-stone-600">
                    <div>
                        <span class="text-[10px] text-stone-400 uppercase block font-semibold">Tanggal Acara</span>
                        <span class="font-medium text-stone-800">{{ $couple->wedding_date ? $couple->wedding_date->translatedFormat('d M Y') : 'Belum diatur' }}</span>
                    </div>
                    <div>
                        <span class="text-[10px] text-stone-400 uppercase block font-semibold">Tamu & Ucapan</span>
                        <span class="font-medium text-stone-800">{{ $couple->guests_count }} Tamu · {{ $couple->guestbook_messages_count }} Doa</span>
                    </div>
                </div>

                {{-- Link Undangan & Tema --}}
                <div class="flex items-center justify-between gap-2 text-xs">
                    <div class="flex items-center gap-1.5 min-w-0">
                        <span class="bg-stone-100 text-stone-700 px-2 py-1 rounded-lg font-mono text-[11px] truncate max-w-[150px]">
                            /{{ $couple->slug }}
                        </span>
                        <a href="{{ route('invite.show', $couple) }}" target="_blank" title="Buka Undangan" class="p-1.5 text-stone-500 hover:text-amber-600 rounded-lg hover:bg-stone-100 transition-colors">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                            </svg>
                        </a>
                    </div>
                    <span class="text-[11px] text-stone-500 font-medium truncate">
                        Tema: <strong class="text-stone-700">{{ $couple->template?->name ?? 'Default' }}</strong>
                    </span>
                </div>

                {{-- Status & Masa Aktif Section --}}
                <div class="pt-2 border-t border-stone-100 flex items-center justify-between gap-2">
                    {{-- Status Toggle Form --}}
                    <form method="POST" action="{{ route('admin.couples.toggle-active', $couple) }}">
                        @csrf
                        <button type="submit"
                                title="Klik untuk ubah status"
                                class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-medium transition-colors {{ $couple->is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-rose-100 text-rose-800' }}">
                            <span class="w-1.5 h-1.5 rounded-full {{ $couple->is_active ? 'bg-emerald-600' : 'bg-rose-600' }}"></span>
                            <span>{{ $couple->is_active ? 'Aktif' : 'Nonaktif' }}</span>
                        </button>
                    </form>

                    {{-- Masa Aktif + Extend Button --}}
                    <div class="relative">
                        @if($couple->subscription_expires_at === null)
                            <span class="text-[11px] font-medium text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded border border-emerald-200">
                                Lifetime
                            </span>
                        @elseif($couple->isExpired())
                            <span class="text-[11px] font-semibold text-rose-700 bg-rose-50 px-2 py-0.5 rounded border border-rose-200">
                                Expired
                            </span>
                        @else
                            <span class="text-[11px] font-medium text-stone-700">
                                {{ $couple->daysRemaining() }} hari lagi
                            </span>
                        @endif

                        <button @click="extendOpen = !extendOpen" type="button" class="ml-1 text-[11px] text-amber-600 hover:text-amber-800 font-bold underline cursor-pointer">
                            + Durasi
                        </button>

                        {{-- Mobile Popover --}}
                        <div x-show="extendOpen"
                             @click.away="extendOpen = false"
                             x-transition
                             class="absolute right-0 bottom-full mb-1 z-30 w-44 bg-white border border-stone-200 rounded-xl shadow-xl p-2 space-y-1 text-[11px]"
                             style="display: none;">
                            <p class="font-semibold text-stone-800 px-2 py-1">Perpanjang Durasi:</p>
                            @foreach([
                                '30_days' => '+30 Hari',
                                '6_months' => '+6 Bulan',
                                '1_year' => '+1 Tahun',
                                'lifetime' => 'Lifetime',
                            ] as $val => $lbl)
                            <form method="POST" action="{{ route('admin.couples.extend-subscription', $couple) }}">
                                @csrf
                                <input type="hidden" name="duration" value="{{ $val }}">
                                <button type="submit" class="w-full text-left px-2 py-1.5 rounded-lg hover:bg-amber-50 hover:text-amber-800 transition-colors">
                                    {{ $lbl }}
                                </button>
                            </form>
                            @endforeach
                        </div>
                    </div>
                </div>

                {{-- Action Buttons Row --}}
                <div class="pt-2.5 border-t border-stone-100 flex items-center justify-between gap-2">
                    <form method="POST" action="{{ route('admin.couples.impersonate', $couple) }}" class="flex-1">
                        @csrf
                        <button type="submit"
                                class="w-full py-2 px-3 text-xs font-semibold rounded-xl bg-amber-50 hover:bg-amber-100 text-amber-900 border border-amber-200 transition-colors flex items-center justify-center gap-1.5">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5 text-amber-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/>
                            </svg>
                            <span>Masuk Portal</span>
                        </button>
                    </form>

                    <a href="{{ route('admin.couples.edit', $couple) }}"
                       class="py-2 px-3 text-xs font-semibold rounded-xl bg-stone-100 hover:bg-stone-200 text-stone-700 transition-colors flex items-center gap-1">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5 text-stone-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/>
                        </svg>
                        <span>Edit</span>
                    </a>

                    <form method="POST" action="{{ route('admin.couples.destroy', $couple) }}" onsubmit="return confirm('Apakah Anda yakin ingin menghapus akun pasangan {{ addslashes($couple->bride_name) }} & {{ addslashes($couple->groom_name) }}?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                                title="Hapus Akun"
                                class="p-2 text-stone-400 hover:text-rose-600 bg-stone-100 hover:bg-rose-50 rounded-xl transition-colors">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                            </svg>
                        </button>
                    </form>
                </div>
            </div>
            @endforeach
        </div>

        {{-- 2. Desktop Table View (>= md) --}}
        <div class="hidden md:block bg-white border border-stone-200/80 rounded-2xl overflow-hidden shadow-xs">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs text-stone-600">
                    <thead class="bg-stone-50/80 border-b border-stone-200/80 text-[11px] uppercase tracking-wider text-stone-500 font-semibold">
                        <tr>
                            <th class="px-6 py-4">Pasangan & Kontak</th>
                            <th class="px-4 py-4">Link Undangan</th>
                            <th class="px-4 py-4">Paket & Template</th>
                            <th class="px-4 py-4">Masa Aktif Langganan</th>
                            <th class="px-4 py-4">Status</th>
                            <th class="px-6 py-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-100">
                        @foreach($couples as $couple)
                        <tr class="hover:bg-stone-50/60 transition-colors" x-data="{ extendOpen: false }">
                            {{-- Pasangan & Kontak --}}
                            <td class="px-6 py-4">
                                <div class="font-medium text-stone-900 text-sm">
                                    {{ $couple->bride_name }} & {{ $couple->groom_name }}
                                </div>
                                <div class="text-stone-400 text-[11px] flex items-center gap-2 mt-0.5">
                                    <span>{{ $couple->user?->email ?? '-' }}</span>
                                    @if($couple->wedding_date)
                                    <span>•</span>
                                    <span>{{ $couple->wedding_date->translatedFormat('d M Y') }}</span>
                                    @endif
                                </div>
                                <div class="flex items-center gap-3 text-[11px] text-stone-500 mt-1">
                                    <span>{{ $couple->guests_count }} Tamu</span>
                                    <span>•</span>
                                    <span>{{ $couple->guestbook_messages_count }} Doa</span>
                                </div>
                            </td>

                            {{-- Link Undangan --}}
                            <td class="px-4 py-4 font-mono text-[11px]">
                                <div class="flex items-center gap-1.5">
                                    <span class="bg-stone-100 text-stone-700 px-2 py-1 rounded-md max-w-[140px] truncate">
                                        /{{ $couple->slug }}
                                    </span>
                                    <a href="{{ route('invite.show', $couple) }}" target="_blank" title="Buka Undangan" class="text-stone-400 hover:text-amber-600 p-1">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                                        </svg>
                                    </a>
                                </div>
                            </td>

                            {{-- Paket & Template --}}
                            <td class="px-4 py-4">
                                <div class="flex flex-col gap-1 items-start">
                                    <span class="px-2 py-0.5 text-[10px] font-semibold rounded-full uppercase tracking-wider {{ $couple->plan === 'premium' || $couple->plan === 'gold' ? 'bg-amber-100 text-amber-800 border border-amber-200' : 'bg-stone-100 text-stone-600 border border-stone-200' }}">
                                        {{ $couple->plan_label ?? ucfirst($couple->plan) }}
                                    </span>
                                    <span class="text-[11px] text-stone-500">
                                        Tema: <span class="font-medium text-stone-700">{{ $couple->template?->name ?? 'Default' }}</span>
                                    </span>
                                </div>
                            </td>

                            {{-- Masa Aktif Langganan --}}
                            <td class="px-4 py-4">
                                @if($couple->subscription_expires_at === null)
                                    <span class="inline-flex items-center gap-1 text-[11px] font-medium text-emerald-700 bg-emerald-50 px-2 py-1 rounded-md border border-emerald-200">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                        </svg>
                                        Lifetime (Selamanya)
                                    </span>
                                @elseif($couple->isExpired())
                                    <div class="text-[11px]">
                                        <span class="inline-flex items-center gap-1 font-semibold text-rose-700 bg-rose-50 px-2 py-0.5 rounded border border-rose-200">
                                            Expired
                                        </span>
                                        <p class="text-[10px] text-stone-400 mt-0.5">{{ $couple->subscription_expires_at->translatedFormat('d M Y') }}</p>
                                    </div>
                                @else
                                    <div class="text-[11px]">
                                        <span class="font-medium text-stone-800">{{ $couple->daysRemaining() }} hari lagi</span>
                                        <p class="text-[10px] text-stone-400 mt-0.5">Hingga {{ $couple->subscription_expires_at->translatedFormat('d M Y') }}</p>
                                    </div>
                                @endif

                                {{-- Quick Extend Trigger --}}
                                <div class="mt-1 relative">
                                    <button @click="extendOpen = !extendOpen" type="button" class="text-[10px] text-amber-600 hover:text-amber-700 font-semibold underline cursor-pointer">
                                        + Perpanjang
                                    </button>

                                    {{-- Extend Dropdown Popover --}}
                                    <div x-show="extendOpen"
                                         @click.away="extendOpen = false"
                                         x-transition
                                         class="absolute left-0 top-full mt-1 z-30 w-44 bg-white border border-stone-200 rounded-xl shadow-lg p-2 space-y-1 text-[11px]"
                                         style="display: none;">
                                        <p class="font-semibold text-stone-800 px-2 py-1">Perpanjang Masa:</p>
                                        @foreach([
                                            '30_days' => '+30 Hari',
                                            '6_months' => '+6 Bulan',
                                            '1_year' => '+1 Tahun',
                                            'lifetime' => 'Lifetime',
                                        ] as $val => $lbl)
                                        <form method="POST" action="{{ route('admin.couples.extend-subscription', $couple) }}">
                                            @csrf
                                            <input type="hidden" name="duration" value="{{ $val }}">
                                            <button type="submit" class="w-full text-left px-2 py-1.5 rounded-lg hover:bg-amber-50 hover:text-amber-800 transition-colors">
                                                {{ $lbl }}
                                            </button>
                                        </form>
                                        @endforeach
                                    </div>
                                </div>
                            </td>

                            {{-- Status Aktivasi --}}
                            <td class="px-4 py-4">
                                <form method="POST" action="{{ route('admin.couples.toggle-active', $couple) }}">
                                    @csrf
                                    <button type="submit"
                                            title="Klik untuk ubah status"
                                            class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-medium transition-colors cursor-pointer {{ $couple->is_active ? 'bg-emerald-100 text-emerald-800 hover:bg-emerald-200/80' : 'bg-rose-100 text-rose-800 hover:bg-rose-200/80' }}">
                                        <span class="w-1.5 h-1.5 rounded-full {{ $couple->is_active ? 'bg-emerald-600' : 'bg-rose-600' }}"></span>
                                        <span>{{ $couple->is_active ? 'Aktif' : 'Nonaktif' }}</span>
                                    </button>
                                </form>
                            </td>

                            {{-- Aksi --}}
                            <td class="px-6 py-4 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    {{-- Impersonate (Login as couple) --}}
                                    <form method="POST" action="{{ route('admin.couples.impersonate', $couple) }}">
                                        @csrf
                                        <button type="submit"
                                                title="Masuk sebagai Pasangan (Impersonate)"
                                                class="p-2 text-stone-600 hover:text-amber-600 bg-stone-100 hover:bg-amber-50 rounded-lg transition-colors cursor-pointer">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/>
                                            </svg>
                                        </button>
                                    </form>

                                    {{-- Edit --}}
                                    <a href="{{ route('admin.couples.edit', $couple) }}"
                                       title="Edit Data Pasangan"
                                       class="p-2 text-stone-600 hover:text-stone-900 bg-stone-100 hover:bg-stone-200 rounded-lg transition-colors">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/>
                                        </svg>
                                    </a>

                                    {{-- Delete --}}
                                    <form method="POST" action="{{ route('admin.couples.destroy', $couple) }}" onsubmit="return confirm('Apakah Anda yakin ingin menghapus akun pasangan {{ addslashes($couple->bride_name) }} & {{ addslashes($couple->groom_name) }}? Tindakan ini tidak dapat dibatalkan.')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                title="Hapus Akun"
                                                class="p-2 text-stone-400 hover:text-rose-600 bg-stone-100 hover:bg-rose-50 rounded-lg transition-colors cursor-pointer">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                            </svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Pagination --}}
        @if($couples->hasPages())
        <div class="mt-4">
            {{ $couples->links() }}
        </div>
        @endif

    @else
        {{-- Empty State --}}
        <div class="bg-white rounded-2xl border border-stone-200/80 p-8 sm:p-12 text-center text-stone-500 shadow-xs">
            <div class="w-12 h-12 rounded-full bg-stone-100 text-stone-400 flex items-center justify-center mx-auto mb-3 text-xl">
                💍
            </div>
            <h3 class="text-base font-semibold text-stone-800">Tidak Ada Data Pasangan</h3>
            <p class="text-xs text-stone-400 max-w-sm mx-auto mt-1 mb-6">
                Tidak ada pasangan yang sesuai dengan filter atau kata kunci pencarian Anda.
            </p>
            <div class="flex items-center justify-center gap-3">
                <a href="{{ route('admin.couples.create') }}"
                   class="px-5 py-2.5 bg-amber-600 text-white rounded-xl text-xs font-semibold hover:bg-amber-700 transition-colors shadow-xs">
                    + Tambah Pasangan Baru
                </a>
            </div>
        </div>
    @endif

</div>
@endsection
