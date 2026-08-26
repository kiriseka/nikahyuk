@extends('admin.layouts.app')

@section('title', 'Overview Dashboard')
@section('page-title', 'Overview Dashboard')

@section('content')
<div class="space-y-8">

    {{-- Welcome Hero & Quick Actions --}}
    <div class="bg-linear-to-r from-stone-900 via-stone-850 to-stone-900 rounded-3xl p-6 sm:p-8 text-white relative overflow-hidden shadow-md border border-stone-800">
        <div class="absolute -right-12 -bottom-12 w-64 h-64 bg-amber-500/10 rounded-full blur-3xl pointer-events-none"></div>
        
        <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div class="space-y-2">
                <span class="text-[11px] uppercase tracking-widest text-amber-400 font-semibold bg-amber-500/10 px-3 py-1 rounded-full border border-amber-500/20">
                    Platform Control Center
                </span>
                <h1 class="text-3xl sm:text-4xl font-light tracking-wide text-stone-100" style="font-family: 'Cormorant Garamond', serif;">
                    Selamat Datang di Admin TemanHidup
                </h1>
                <p class="text-xs text-stone-400 max-w-xl leading-relaxed">
                    Pantau metrik pertumbuhan platform SaaS, kelola akun mempelai, atur durasi langganan, serta moderasi ucapan tamu secara terpusat.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-3">
                <a href="{{ route('admin.couples.create') }}"
                   class="px-4 py-2.5 bg-amber-600 hover:bg-amber-700 text-white rounded-xl text-xs font-semibold shadow-sm hover:shadow transition-all flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                    </svg>
                    <span>Buat Akun Pasangan</span>
                </a>

                <a href="{{ route('admin.templates.create') }}"
                   class="px-4 py-2.5 bg-stone-800 hover:bg-stone-700 text-stone-200 hover:text-white rounded-xl text-xs font-semibold border border-stone-700 transition-all flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 5a1 1 0 011-1h14a1 1 0 011 1v2a1 1 0 01-1 1H5a1 1 0 01-1-1V5zM4 13a1 1 0 011-1h6a1 1 0 011 1v6a1 1 0 01-1 1H5a1 1 0 01-1-1v-6zM16 13a1 1 0 011-1h2a1 1 0 011 1v6a1 1 0 01-1 1h-2a1 1 0 01-1-1v-6z"/>
                    </svg>
                    <span>Tambah Template</span>
                </a>
            </div>
        </div>
    </div>

    {{-- Metric Stat Cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6">
        
        {{-- Total Undangan --}}
        <div class="bg-white border border-stone-200/80 rounded-2xl p-5 shadow-xs flex flex-col justify-between">
            <div class="flex items-center justify-between">
                <span class="text-[11px] font-semibold tracking-wider uppercase text-stone-400">Total Pasangan</span>
                <span class="p-2 rounded-xl bg-amber-50 text-amber-600">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                    </svg>
                </span>
            </div>
            <div class="mt-4">
                <p class="text-3xl font-light text-stone-900" style="font-family: 'Cormorant Garamond', serif;">
                    {{ $stats['totalCouples'] }}
                </p>
                <div class="flex items-center gap-2 mt-1 text-[11px]">
                    <span class="text-emerald-700 font-semibold">{{ $stats['activeCouples'] }} Aktif</span>
                    <span class="text-stone-300">•</span>
                    <span class="text-rose-600 font-medium">{{ $stats['expiredCouples'] }} Expired</span>
                </div>
            </div>
        </div>

        {{-- Paket Premium --}}
        <div class="bg-white border border-stone-200/80 rounded-2xl p-5 shadow-xs flex flex-col justify-between">
            <div class="flex items-center justify-between">
                <span class="text-[11px] font-semibold tracking-wider uppercase text-stone-400">Akun Premium</span>
                <span class="p-2 rounded-xl bg-amber-50 text-amber-600">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </span>
            </div>
            <div class="mt-4">
                <p class="text-3xl font-light text-stone-900" style="font-family: 'Cormorant Garamond', serif;">
                    {{ $stats['premiumCouples'] }}
                </p>
                <p class="text-[11px] text-stone-500 mt-1">
                    {{ $stats['totalCouples'] > 0 ? round(($stats['premiumCouples'] / $stats['totalCouples']) * 100) : 0 }}% dari seluruh pengguna
                </p>
            </div>
        </div>

        {{-- Total Tamu & RSVP --}}
        <div class="bg-white border border-stone-200/80 rounded-2xl p-5 shadow-xs flex flex-col justify-between">
            <div class="flex items-center justify-between">
                <span class="text-[11px] font-semibold tracking-wider uppercase text-stone-400">Tamu Terdaftar</span>
                <span class="p-2 rounded-xl bg-emerald-50 text-emerald-600">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </span>
            </div>
            <div class="mt-4">
                <p class="text-3xl font-light text-stone-900" style="font-family: 'Cormorant Garamond', serif;">
                    {{ $stats['totalGuests'] }}
                </p>
                <p class="text-[11px] text-emerald-700 font-medium mt-1">
                    {{ $stats['attendingGuests'] }} Konfirmasi Hadir
                </p>
            </div>
        </div>

        {{-- Total Doa & Ucapan --}}
        <div class="bg-white border border-stone-200/80 rounded-2xl p-5 shadow-xs flex flex-col justify-between">
            <div class="flex items-center justify-between">
                <span class="text-[11px] font-semibold tracking-wider uppercase text-stone-400">Doa & Ucapan</span>
                <span class="p-2 rounded-xl bg-stone-100 text-stone-700">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/>
                    </svg>
                </span>
            </div>
            <div class="mt-4">
                <p class="text-3xl font-light text-stone-900" style="font-family: 'Cormorant Garamond', serif;">
                    {{ $stats['totalMessages'] }}
                </p>
                <p class="text-[11px] text-stone-500 mt-1">
                    {{ $stats['pendingMessages'] }} Menunggu Moderasi
                </p>
            </div>
        </div>

    </div>

    {{-- Main Grid: Recent Couples & Sidebar Insights --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
        
        {{-- Left: Recent Couples Table (8 cols) --}}
        <div class="lg:col-span-8 bg-white border border-stone-200/80 rounded-2xl overflow-hidden shadow-xs">
            <div class="px-6 py-4 border-b border-stone-100 flex items-center justify-between">
                <div>
                    <h2 class="text-base font-semibold text-stone-900">Undangan Terbaru</h2>
                    <p class="text-xs text-stone-500">Pasangan yang baru bergabung</p>
                </div>
                <a href="{{ route('admin.couples.index') }}" class="text-xs text-amber-600 hover:text-amber-700 font-semibold">
                    Lihat Semua &rarr;
                </a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs text-stone-600">
                    <thead class="bg-stone-50/80 text-[11px] uppercase tracking-wider text-stone-500 font-semibold border-b border-stone-100">
                        <tr>
                            <th class="px-6 py-3">Pasangan</th>
                            <th class="px-4 py-3">Paket</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-6 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-100">
                        @forelse($recentCouples as $couple)
                        <tr class="hover:bg-stone-50/60 transition-colors">
                            <td class="px-6 py-3.5">
                                <div class="font-medium text-stone-900">{{ $couple->bride_name }} & {{ $couple->groom_name }}</div>
                                <div class="text-[11px] text-stone-400 font-mono">/{{ $couple->slug }}</div>
                            </td>
                            <td class="px-4 py-3.5">
                                <span class="px-2 py-0.5 text-[10px] font-semibold rounded-full uppercase tracking-wider {{ $couple->plan === 'premium' ? 'bg-amber-100 text-amber-800' : 'bg-stone-100 text-stone-600' }}">
                                    {{ $couple->plan }}
                                </span>
                            </td>
                            <td class="px-4 py-3.5">
                                @if($couple->isExpired())
                                    <span class="text-xs text-rose-600 font-semibold">Expired</span>
                                @elseif($couple->is_active)
                                    <span class="text-xs text-emerald-700 font-medium flex items-center gap-1">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Aktif
                                    </span>
                                @else
                                    <span class="text-xs text-stone-400">Nonaktif</span>
                                @endif
                            </td>
                            <td class="px-6 py-3.5 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <form method="POST" action="{{ route('admin.couples.impersonate', $couple) }}">
                                        @csrf
                                        <button type="submit" title="Masuk sebagai Pasangan" class="p-1.5 text-stone-500 hover:text-amber-600 bg-stone-100 hover:bg-amber-50 rounded-lg transition-colors">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/>
                                            </svg>
                                        </button>
                                    </form>
                                    <a href="{{ route('admin.couples.edit', $couple) }}" title="Edit" class="p-1.5 text-stone-500 hover:text-stone-900 bg-stone-100 hover:bg-stone-200 rounded-lg transition-colors">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/>
                                        </svg>
                                    </a>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="px-6 py-6 text-center text-stone-400 text-xs">Belum ada pasangan terdaftar.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Right: Template Popularity & Upcoming Events (4 cols) --}}
        <div class="lg:col-span-4 space-y-6">
            
            {{-- Template Popularity --}}
            <div class="bg-white border border-stone-200/80 rounded-2xl p-5 shadow-xs">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-sm font-semibold text-stone-900">Popularitas Tema</h3>
                    <a href="{{ route('admin.templates.index') }}" class="text-[11px] text-amber-600 hover:underline">Katalog</a>
                </div>
                <div class="space-y-3">
                    @foreach($templates as $tmpl)
                    <div>
                        <div class="flex items-center justify-between text-xs mb-1">
                            <span class="font-medium text-stone-700">{{ $tmpl->name }}</span>
                            <span class="text-stone-500">{{ $tmpl->couples_count }} Pasangan</span>
                        </div>
                        @php
                            $percentage = $stats['totalCouples'] > 0 ? ($tmpl->couples_count / $stats['totalCouples']) * 100 : 0;
                        @endphp
                        <div class="w-full bg-stone-100 rounded-full h-1.5 overflow-hidden">
                            <div class="bg-amber-500 h-1.5 rounded-full" style="width: {{ $percentage }}%"></div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>

            {{-- Upcoming Weddings --}}
            <div class="bg-white border border-stone-200/80 rounded-2xl p-5 shadow-xs">
                <h3 class="text-sm font-semibold text-stone-900 mb-3">Pernikahan Mendatang</h3>
                <div class="space-y-3">
                    @forelse($upcomingWeddings as $uw)
                    <div class="flex items-center justify-between text-xs border-b border-stone-50 pb-2">
                        <div>
                            <p class="font-medium text-stone-800">{{ $uw->bride_name }} & {{ $uw->groom_name }}</p>
                            <p class="text-[10px] text-stone-400">{{ $uw->venue_name ?: 'Lokasi belum diatur' }}</p>
                        </div>
                        <span class="text-[11px] font-semibold text-amber-700 bg-amber-50 px-2 py-1 rounded-md border border-amber-200/60">
                            {{ $uw->wedding_date->translatedFormat('d M Y') }}
                        </span>
                    </div>
                    @empty
                    <p class="text-xs text-stone-400">Tidak ada jadwal pernikahan dalam waktu dekat.</p>
                    @endforelse
                </div>
            </div>

        </div>

    </div>

</div>
@endsection
