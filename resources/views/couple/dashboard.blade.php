@extends('couple.layouts.dashboard')
@section('title', 'Ringkasan Dashboard')

@section('dashboard-content')

@php
    $daysLeft = $couple->wedding_date ? (int) now()->startOfDay()->diffInDays($couple->wedding_date->startOfDay(), false) : null;
@endphp

{{-- 1. Hero Wedding Banner --}}
<div class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-stone-900 via-stone-800 to-stone-900 text-white p-6 sm:p-8 shadow-md mb-6 sm:mb-8">
    {{-- Decorative subtle glow --}}
    <div class="absolute -top-24 -right-24 w-64 h-64 rounded-full bg-amber-500/10 blur-3xl pointer-events-none"></div>
    <div class="absolute -bottom-24 -left-24 w-64 h-64 rounded-full bg-emerald-500/10 blur-3xl pointer-events-none"></div>

    <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-6">
        <div class="space-y-2">
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 backdrop-blur-md border border-white/15 text-[11px] font-medium text-amber-200">
                <span>💍</span>
                <span>Undangan Aktif · Tema {{ ucfirst($couple->template?->name ?? 'Elegant') }}</span>
            </div>

            <h1 class="text-3xl sm:text-4xl md:text-5xl font-light tracking-wide text-white" style="font-family: 'Cormorant Garamond', serif;">
                {{ $couple->bride_name }} & {{ $couple->groom_name }}
            </h1>

            <p class="text-xs sm:text-sm text-stone-300 font-light max-w-xl">
                @if($couple->wedding_date)
                    📅 {{ $couple->wedding_date->translatedFormat('l, d F Y') }}
                    @if($couple->venue_name)
                        · 📍 {{ $couple->venue_name }}
                    @endif
                @else
                    Tanggal pernikahan belum diatur.
                @endif
            </p>
        </div>

        {{-- Countdown / Action badge --}}
        <div class="shrink-0 flex items-center gap-3">
            @if($daysLeft !== null && $daysLeft >= 0)
            <div class="bg-white/10 backdrop-blur-md border border-white/15 rounded-xl p-3 sm:p-4 text-center min-w-[100px]">
                <p class="text-2xl sm:text-3xl font-bold text-amber-300">{{ $daysLeft }}</p>
                <p class="text-[10px] sm:text-xs text-stone-300 font-medium uppercase tracking-wider">Hari Lagi</p>
            </div>
            @endif

            <a href="{{ route('invite.show', $couple) }}" target="_blank"
               class="px-4 py-3 bg-white text-stone-900 rounded-xl text-xs font-semibold hover:bg-stone-100 transition-all flex items-center gap-2 shadow-sm">
                <span>Pratinjau</span>
                <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                </svg>
            </a>
        </div>
    </div>
</div>

{{-- 2. Stats Grid --}}
<div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4 mb-6 sm:mb-8">
    {{-- Total Tamu --}}
    <a href="{{ route('couple.guests.index', $couple) }}"
       class="bg-white p-4 sm:p-5 rounded-xl border border-stone-200/80 shadow-xs hover:border-stone-400 transition-all group">
        <div class="flex items-center justify-between text-stone-400 mb-2">
            <span class="text-[11px] sm:text-xs font-semibold uppercase tracking-wider text-stone-500">Total Tamu</span>
            <div class="p-2 rounded-lg bg-stone-100 text-stone-600 group-hover:bg-stone-900 group-hover:text-white transition-colors">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                </svg>
            </div>
        </div>
        <p class="text-2xl sm:text-3xl font-light text-stone-900" style="font-family: 'Cormorant Garamond', serif; font-weight: 600;">
            {{ $stats['totalGuests'] }}
        </p>
        <p class="text-[11px] text-stone-400 mt-1">Undangan terdaftar</p>
    </a>

    {{-- Hadir --}}
    <a href="{{ route('couple.guests.index', ['couple' => $couple, 'status' => 'attending']) }}"
       class="bg-white p-4 sm:p-5 rounded-xl border border-stone-200/80 shadow-xs hover:border-emerald-400 transition-all group">
        <div class="flex items-center justify-between text-stone-400 mb-2">
            <span class="text-[11px] sm:text-xs font-semibold uppercase tracking-wider text-emerald-700">Konfirmasi Hadir</span>
            <div class="p-2 rounded-lg bg-emerald-50 text-emerald-600 group-hover:bg-emerald-600 group-hover:text-white transition-colors">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                </svg>
            </div>
        </div>
        <p class="text-2xl sm:text-3xl font-light text-emerald-600" style="font-family: 'Cormorant Garamond', serif; font-weight: 600;">
            {{ $stats['attendingGuests'] }} <span class="text-xs sm:text-sm font-sans font-normal text-stone-500">pax</span>
        </p>
        <p class="text-[11px] text-emerald-700/80 mt-1">Siap hadir di acara</p>
    </a>

    {{-- Pending --}}
    <a href="{{ route('couple.guests.index', ['couple' => $couple, 'status' => 'pending']) }}"
       class="bg-white p-4 sm:p-5 rounded-xl border border-stone-200/80 shadow-xs hover:border-amber-400 transition-all group">
        <div class="flex items-center justify-between text-stone-400 mb-2">
            <span class="text-[11px] sm:text-xs font-semibold uppercase tracking-wider text-amber-700">Menunggu RSVP</span>
            <div class="p-2 rounded-lg bg-amber-50 text-amber-600 group-hover:bg-amber-600 group-hover:text-white transition-colors">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
        </div>
        <p class="text-2xl sm:text-3xl font-light text-amber-600" style="font-family: 'Cormorant Garamond', serif; font-weight: 600;">
            {{ $stats['pendingGuests'] }}
        </p>
        <p class="text-[11px] text-amber-700/80 mt-1">Belum memberi respon</p>
    </a>

    {{-- Ucapan & Doa --}}
    <a href="{{ route('couple.guestbook.index', $couple) }}"
       class="bg-white p-4 sm:p-5 rounded-xl border border-stone-200/80 shadow-xs hover:border-stone-400 transition-all group">
        <div class="flex items-center justify-between text-stone-400 mb-2">
            <span class="text-[11px] sm:text-xs font-semibold uppercase tracking-wider text-stone-500">Ucapan Masuk</span>
            <div class="p-2 rounded-lg bg-stone-100 text-stone-600 group-hover:bg-stone-900 group-hover:text-white transition-colors">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/>
                </svg>
            </div>
        </div>
        <p class="text-2xl sm:text-3xl font-light text-stone-900" style="font-family: 'Cormorant Garamond', serif; font-weight: 600;">
            {{ $stats['totalMessages'] }}
        </p>
        <p class="text-[11px] text-stone-400 mt-1">Doa restu di buku tamu</p>
    </a>
</div>

{{-- 3. Share Link & Quick Actions Grid --}}
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

    {{-- Link Sharing Card --}}
    <div class="lg:col-span-1 bg-white p-5 sm:p-6 rounded-2xl border border-stone-200/80 shadow-xs flex flex-col justify-between space-y-4">
        <div>
            <div class="flex items-center justify-between mb-3">
                <h2 class="text-sm font-semibold text-stone-800">Link Undangan Umum</h2>
                <span class="text-[10px] font-bold px-2 py-0.5 rounded bg-emerald-100 text-emerald-800">Siap Bagikan</span>
            </div>
            <p class="text-xs text-stone-500 leading-relaxed mb-4">
                Bagikan link publik ini ke media sosial atau broadcast chat.
            </p>

            <div class="space-y-2">
                <input type="text" readonly
                       value="{{ $couple->invitation_url }}"
                       id="invitation-link"
                       class="w-full text-xs font-mono text-stone-600 bg-stone-50 border border-stone-200 rounded-xl px-3 py-2.5 focus:outline-none select-all">
                
                <div class="flex gap-2">
                    <button onclick="navigator.clipboard.writeText('{{ $couple->invitation_url }}').then(() => { this.textContent = '✓ Berhasil Disalin'; setTimeout(() => this.textContent = 'Salin Link', 2000); })"
                            class="flex-1 py-2.5 px-3 bg-stone-900 text-white text-xs font-semibold rounded-xl hover:bg-stone-800 transition-colors text-center">
                        Salin Link
                    </button>
                    @php
                        $waGeneral = "https://api.whatsapp.com/send?text=" . urlencode("Halo! Kami mengundang Anda ke pernikahan kami 💍\n{$couple->invitation_url}");
                    @endphp
                    <a href="{{ $waGeneral }}" target="_blank" rel="noopener"
                       class="py-2.5 px-4 bg-emerald-600 text-white text-xs font-semibold rounded-xl hover:bg-emerald-700 transition-colors flex items-center gap-1.5"
                       title="Bagikan via WhatsApp">
                        <span>WA</span>
                    </a>
                </div>

                <div class="pt-2">
                    <button type="button"
                            @click="$dispatch('open-custom-link-modal')"
                            class="w-full py-2.5 px-3 bg-amber-50 hover:bg-amber-100 border border-amber-300/80 text-amber-900 text-xs font-bold rounded-xl transition-all flex items-center justify-center gap-1.5 shadow-2xs cursor-pointer">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-amber-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/>
                        </svg>
                        <span>✨ Buat Link Khusus Nama Tamu (Instan)</span>
                    </button>
                </div>
            </div>
        </div>

        <div class="p-3 bg-stone-50 rounded-xl border border-stone-200/70 text-xs text-stone-500">
            <p class="font-semibold text-stone-700 mb-1">💡 Tips Personalisasi:</p>
            <p class="text-[11px]">Anda dapat membuat link bertuliskan nama tamu secara langsung dengan tombol di atas atau melalui menu <strong>Daftar Tamu</strong>.</p>
        </div>
    </div>

    {{-- Quick Menu Grid --}}
    <div class="lg:col-span-2 bg-white p-5 sm:p-6 rounded-2xl border border-stone-200/80 shadow-xs">
        <h2 class="text-sm font-semibold text-stone-800 mb-4">Pengaturan & Pengelolaan</h2>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
            {{-- Tamu --}}
            <a href="{{ route('couple.guests.index', $couple) }}"
               class="p-4 rounded-xl border border-stone-200/70 hover:border-stone-400 hover:bg-stone-50/50 transition-all flex items-start gap-3 group">
                <div class="p-2.5 rounded-xl bg-stone-100 text-stone-700 group-hover:bg-stone-900 group-hover:text-white transition-colors shrink-0">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                    </svg>
                </div>
                <div>
                    <h3 class="text-xs font-semibold text-stone-800 group-hover:text-stone-900">Kelola Daftar Tamu</h3>
                    <p class="text-[11px] text-stone-400 mt-0.5">Tambah tamu, impor Excel, dan pantau RSVP.</p>
                </div>
            </a>

            {{-- Acara --}}
            <a href="{{ route('couple.events.index', $couple) }}"
               class="p-4 rounded-xl border border-stone-200/70 hover:border-stone-400 hover:bg-stone-50/50 transition-all flex items-start gap-3 group">
                <div class="p-2.5 rounded-xl bg-stone-100 text-stone-700 group-hover:bg-stone-900 group-hover:text-white transition-colors shrink-0">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                </div>
                <div>
                    <h3 class="text-xs font-semibold text-stone-800 group-hover:text-stone-900">Jadwal & Lokasi Acara</h3>
                    <p class="text-[11px] text-stone-400 mt-0.5">Atur akad, resepsi, dan peta lokasi.</p>
                </div>
            </a>

            {{-- Galeri --}}
            <a href="{{ route('couple.gallery.index', $couple) }}"
               class="p-4 rounded-xl border border-stone-200/70 hover:border-stone-400 hover:bg-stone-50/50 transition-all flex items-start gap-3 group">
                <div class="p-2.5 rounded-xl bg-stone-100 text-stone-700 group-hover:bg-stone-900 group-hover:text-white transition-colors shrink-0">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                </div>
                <div>
                    <h3 class="text-xs font-semibold text-stone-800 group-hover:text-stone-900">Galeri Foto</h3>
                    <p class="text-[11px] text-stone-400 mt-0.5">Upload & kompres foto pre-wedding otomatis.</p>
                </div>
            </a>

            {{-- Undangan Publik --}}
            <a href="{{ route('invite.show', $couple) }}" target="_blank"
               class="p-4 rounded-xl border border-stone-200/70 hover:border-stone-400 hover:bg-stone-50/50 transition-all flex items-start gap-3 group">
                <div class="p-2.5 rounded-xl bg-amber-50 text-amber-700 group-hover:bg-stone-900 group-hover:text-white transition-colors shrink-0">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                    </svg>
                </div>
                <div>
                    <h3 class="text-xs font-semibold text-stone-800 group-hover:text-stone-900">Lihat Undangan Tamu</h3>
                    <p class="text-[11px] text-stone-400 mt-0.5">Tema: <span class="font-medium text-amber-700">{{ $couple->template?->name ?? 'Default' }}</span></p>
                </div>
            </a>
        </div>
    </div>

</div>

{{-- Custom Link Generator Modal --}}
@include('couple.partials.custom-link-modal')

@endsection
