@extends('couple.layouts.dashboard')
@section('title', 'Ringkasan Dashboard')

@section('dashboard-content')

@php
    $daysLeft = $couple->wedding_date ? (int) now()->startOfDay()->diffInDays($couple->wedding_date->startOfDay(), false) : null;
@endphp

<div class="space-y-6 sm:space-y-8">

    {{-- 1. Hero Wedding Banner --}}
    <div class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-stone-900 via-stone-800 to-stone-900 text-white p-6 sm:p-8 shadow-md">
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
                    {{ $couple->bride_name }} &amp; {{ $couple->groom_name }}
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
                <div class="bg-white/10 backdrop-blur-md border border-white/15 rounded-2xl p-3 sm:p-4 text-center min-w-[100px]">
                    <p class="text-2xl sm:text-3xl font-bold text-amber-300">{{ $daysLeft }}</p>
                    <p class="text-[10px] sm:text-xs text-stone-300 font-medium uppercase tracking-wider">Hari Lagi</p>
                </div>
                @endif

                <a href="{{ route('invite.show', $couple) }}" target="_blank"
                   class="px-5 py-3.5 bg-white text-stone-900 rounded-2xl text-xs font-bold hover:bg-stone-100 transition-all flex items-center gap-2 shadow-sm">
                    <span>Pratinjau Undangan</span>
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                    </svg>
                </a>
            </div>
        </div>
    </div>

    {{-- 2. First-Timer Step-by-Step Setup Guide / Checklist --}}
    <div x-data="{ openGuide: true }" class="bg-white rounded-3xl border border-stone-200/80 p-5 sm:p-6 shadow-xs space-y-4">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center text-xl shrink-0 border border-amber-100">
                    🚀
                </div>
                <div>
                    <h2 class="text-sm sm:text-base font-bold text-stone-900 flex items-center gap-2">
                        Panduan Langkah Awal Menyiapkan Undangan
                    </h2>
                    <p class="text-xs text-stone-500 mt-0.5">
                        Ikuti 5 langkah mudah berikut untuk melengkapi undangan digital Anda.
                    </p>
                </div>
            </div>

            <div class="flex items-center gap-3 self-end sm:self-auto">
                <span class="text-xs font-semibold text-stone-600 bg-stone-100 px-3 py-1 rounded-full border border-stone-200/60">
                    {{ $completedStepsCount }}/{{ $totalStepsCount }} Selesai ({{ $completionPercentage }}%)
                </span>
                <button type="button" @click="openGuide = !openGuide" class="p-1.5 text-stone-400 hover:text-stone-700 rounded-lg hover:bg-stone-100 transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 transition-transform duration-200" :class="openGuide ? 'rotate-180' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                    </svg>
                </button>
            </div>
        </div>

        {{-- Progress bar --}}
        <div class="w-full bg-stone-100 h-2.5 rounded-full overflow-hidden">
            <div class="bg-gradient-to-r from-amber-500 to-emerald-500 h-full rounded-full transition-all duration-500" style="width: {{ $completionPercentage }}%;"></div>
        </div>

        {{-- Steps List --}}
        <div x-show="openGuide" class="grid grid-cols-1 md:grid-cols-5 gap-3 pt-1">
            @foreach($setupSteps as $step)
            <div class="rounded-2xl border p-3.5 flex flex-col justify-between transition-all {{ $step['is_completed'] ? 'bg-stone-50/70 border-stone-200/70 text-stone-600' : 'bg-amber-50/40 border-amber-200/70 text-stone-900 shadow-2xs' }}">
                <div class="space-y-1.5 mb-3">
                    <div class="flex items-center justify-between">
                        <span class="text-lg">{{ $step['icon'] }}</span>
                        @if($step['is_completed'])
                        <span class="inline-flex items-center gap-1 text-[10px] font-bold text-emerald-700 bg-emerald-100/80 px-2 py-0.5 rounded-full">
                            ✓ Selesai
                        </span>
                        @else
                        <span class="inline-flex items-center gap-1 text-[10px] font-bold text-amber-800 bg-amber-100/80 px-2 py-0.5 rounded-full">
                            Langkah {{ $step['step_number'] }}
                        </span>
                        @endif
                    </div>
                    <h3 class="text-xs font-bold leading-tight">{{ $step['title'] }}</h3>
                    <p class="text-[11px] text-stone-500 leading-snug">{{ $step['desc'] }}</p>
                </div>

                <a href="{{ $step['route'] }}"
                   class="w-full py-1.5 px-2 text-center text-xs font-semibold rounded-xl transition-all {{ $step['is_completed'] ? 'bg-stone-200/80 hover:bg-stone-300/80 text-stone-700' : 'bg-stone-900 hover:bg-stone-800 text-white shadow-2xs' }}">
                    {{ $step['is_completed'] ? 'Ubah ' . $step['action_label'] : $step['action_label'] . ' →' }}
                </a>
            </div>
            @endforeach
        </div>
    </div>

    {{-- 3. Stats Grid --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4">
        {{-- Total Tamu --}}
        <a href="{{ route('couple.guests.index', $couple) }}"
           class="bg-white p-4 sm:p-5 rounded-2xl border border-stone-200/80 shadow-xs hover:border-stone-400 transition-all group">
            <div class="flex items-center justify-between text-stone-400 mb-2">
                <span class="text-[11px] sm:text-xs font-semibold uppercase tracking-wider text-stone-500">Total Tamu</span>
                <div class="p-2 rounded-xl bg-stone-100 text-stone-600 group-hover:bg-stone-900 group-hover:text-white transition-colors">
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
           class="bg-white p-4 sm:p-5 rounded-2xl border border-stone-200/80 shadow-xs hover:border-emerald-400 transition-all group">
            <div class="flex items-center justify-between text-stone-400 mb-2">
                <span class="text-[11px] sm:text-xs font-semibold uppercase tracking-wider text-emerald-700">Konfirmasi Hadir</span>
                <div class="p-2 rounded-xl bg-emerald-50 text-emerald-600 group-hover:bg-emerald-600 group-hover:text-white transition-colors">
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
           class="bg-white p-4 sm:p-5 rounded-2xl border border-stone-200/80 shadow-xs hover:border-amber-400 transition-all group">
            <div class="flex items-center justify-between text-stone-400 mb-2">
                <span class="text-[11px] sm:text-xs font-semibold uppercase tracking-wider text-amber-700">Menunggu RSVP</span>
                <div class="p-2 rounded-xl bg-amber-50 text-amber-600 group-hover:bg-amber-600 group-hover:text-white transition-colors">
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
           class="bg-white p-4 sm:p-5 rounded-2xl border border-stone-200/80 shadow-xs hover:border-stone-400 transition-all group">
            <div class="flex items-center justify-between text-stone-400 mb-2">
                <span class="text-[11px] sm:text-xs font-semibold uppercase tracking-wider text-stone-500">Ucapan Masuk</span>
                <div class="p-2 rounded-xl bg-stone-100 text-stone-600 group-hover:bg-stone-900 group-hover:text-white transition-colors">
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

    {{-- 4. Share Link Card & Quick Name Link Generator --}}
    <div class="bg-white p-5 sm:p-6 rounded-3xl border border-stone-200/80 shadow-xs space-y-4">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
            <div>
                <h2 class="text-sm sm:text-base font-bold text-stone-900 flex items-center gap-2">
                    <span>🔗</span> Bagikan Undangan ke Tamu
                </h2>
                <p class="text-xs text-stone-500 mt-0.5">
                    Gunakan link umum untuk broadcast ke media sosial, atau buat link personal khusus per nama tamu.
                </p>
            </div>
            <button type="button"
                    @click="$dispatch('open-custom-link-modal')"
                    class="px-4 py-2 bg-amber-500 hover:bg-amber-600 text-stone-950 font-bold text-xs rounded-xl transition-all flex items-center justify-center gap-1.5 shadow-xs shrink-0 cursor-pointer">
                <span>✨ Buat Link Khusus Nama Tamu</span>
            </button>
        </div>

        <div class="flex flex-col sm:flex-row gap-2">
            <input type="text" readonly
                   value="{{ $couple->invitation_url }}"
                   id="invitation-link"
                   class="flex-1 text-xs font-mono text-stone-600 bg-stone-50 border border-stone-200 rounded-xl px-3.5 py-2.5 focus:outline-none select-all">
            
            <div class="flex gap-2">
                <button type="button"
                        onclick="window.copyToClipboard('{{ $couple->invitation_url }}', this, '✓ Tersalin')"
                        class="px-4 py-2.5 bg-stone-900 text-white text-xs font-semibold rounded-xl hover:bg-stone-800 transition-colors shrink-0 text-center cursor-pointer">
                    Salin Link
                </button>
                @php
                    $waGeneral = "https://api.whatsapp.com/send?text=" . urlencode("Halo! Kami mengundang Anda ke pernikahan kami 💍\n{$couple->invitation_url}");
                @endphp
                <a href="{{ $waGeneral }}" target="_blank" rel="noopener"
                   class="px-4 py-2.5 bg-emerald-600 text-white text-xs font-semibold rounded-xl hover:bg-emerald-700 transition-colors flex items-center gap-1.5 shrink-0"
                   title="Bagikan via WhatsApp">
                    <span>Bagikan WA</span>
                </a>
            </div>
        </div>
    </div>

    {{-- 5. Categorized Feature Hubs --}}
    <div class="space-y-4">
        <div>
            <h2 class="text-base sm:text-lg font-bold text-stone-900">
                Pusat Pengaturan &amp; Fitur Pernikahan
            </h2>
            <p class="text-xs text-stone-500 mt-0.5">
                Akses semua alat dan fitur berdasarkan tahap persiapan pernikahan Anda.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 sm:gap-6">

            {{-- Hub 1: Desain & Konten Undangan --}}
            <div class="bg-white rounded-3xl border border-stone-200/80 p-5 sm:p-6 shadow-xs space-y-4 flex flex-col justify-between">
                <div class="space-y-3">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center text-xl shrink-0 border border-amber-100">
                            🎨
                        </div>
                        <div>
                            <span class="text-[10px] font-bold uppercase tracking-wider text-amber-700 bg-amber-50 px-2 py-0.5 rounded-md">Tahap 1</span>
                            <h3 class="text-sm sm:text-base font-bold text-stone-900 mt-0.5">Desain &amp; Konten Undangan</h3>
                        </div>
                    </div>
                    <p class="text-xs text-stone-500 leading-relaxed">
                        Atur tampilan visual, foto, jadwal acara, dan biodata kedua mempelai.
                    </p>

                    <div class="grid grid-cols-2 gap-2 pt-1">
                        <a href="{{ route('couple.builder.index', $couple) }}" class="col-span-2 p-2.5 rounded-xl border border-amber-500/50 bg-amber-50/40 hover:bg-amber-100/50 transition-all text-xs font-bold text-stone-900 flex items-center justify-between shadow-2xs">
                            <span class="flex items-center gap-2">
                                <span>🎨</span> <span>Visual Builder (Live Editor)</span>
                            </span>
                            <span class="text-[10px] text-amber-800 bg-amber-200/80 px-2 py-0.5 rounded-full font-semibold">Instan &rarr;</span>
                        </a>
                        <a href="{{ route('couple.theme.edit', $couple) }}" class="p-2.5 rounded-xl border border-stone-200/70 hover:border-amber-400 hover:bg-amber-50/30 transition-all text-xs font-medium text-stone-700 flex items-center gap-2">
                            <span>🎭</span> <span>Tema &amp; Desain</span>
                        </a>
                        <a href="{{ route('couple.invitation-settings.edit', $couple) }}" class="p-2.5 rounded-xl border border-stone-200/70 hover:border-amber-400 hover:bg-amber-50/30 transition-all text-xs font-medium text-stone-700 flex items-center gap-2">
                            <span>📝</span> <span>Konten &amp; Profil</span>
                        </a>
                        <a href="{{ route('couple.events.index', $couple) }}" class="p-2.5 rounded-xl border border-stone-200/70 hover:border-amber-400 hover:bg-amber-50/30 transition-all text-xs font-medium text-stone-700 flex items-center gap-2">
                            <span>📅</span> <span>Jadwal Acara</span>
                        </a>
                        <a href="{{ route('couple.gallery.index', $couple) }}" class="p-2.5 rounded-xl border border-stone-200/70 hover:border-amber-400 hover:bg-amber-50/30 transition-all text-xs font-medium text-stone-700 flex items-center gap-2">
                            <span>📸</span> <span>Galeri Foto</span>
                        </a>
                        <a href="{{ route('couple.love-story.index', $couple) }}" class="p-2.5 rounded-xl border border-stone-200/70 hover:border-amber-400 hover:bg-amber-50/30 transition-all text-xs font-medium text-stone-700 flex items-center gap-2">
                            <span>💕</span> <span>Kisah Cinta</span>
                        </a>
                        <a href="{{ route('couple.gift-accounts.index', $couple) }}" class="p-2.5 rounded-xl border border-stone-200/70 hover:border-amber-400 hover:bg-amber-50/30 transition-all text-xs font-medium text-stone-700 flex items-center gap-2">
                            <span>💳</span> <span>Rekening / Kado</span>
                        </a>
                    </div>
                </div>

                <div class="pt-2 border-t border-stone-100">
                    <a href="{{ route('couple.invitation-settings.edit', $couple) }}" class="text-xs font-bold text-stone-900 hover:text-amber-700 flex items-center justify-between">
                        <span>Kelola Pengaturan Undangan</span>
                        <span>&rarr;</span>
                    </a>
                </div>
            </div>

            {{-- Hub 2: Manajemen Tamu & Broadcast --}}
            <div class="bg-white rounded-3xl border border-stone-200/80 p-5 sm:p-6 shadow-xs space-y-4 flex flex-col justify-between">
                <div class="space-y-3">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-xl shrink-0 border border-emerald-100">
                            👥
                        </div>
                        <div>
                            <span class="text-[10px] font-bold uppercase tracking-wider text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded-md">Tahap 2</span>
                            <h3 class="text-sm sm:text-base font-bold text-stone-900 mt-0.5">Tamu &amp; Sebar Undangan</h3>
                        </div>
                    </div>
                    <p class="text-xs text-stone-500 leading-relaxed">
                        Input tamu, kirim pesan broadcast WhatsApp otomatis, dan pantau doa restu.
                    </p>

                    <div class="space-y-2 pt-1">
                        <a href="{{ route('couple.guests.index', $couple) }}" class="p-3 rounded-2xl border border-stone-200/70 hover:border-emerald-400 hover:bg-emerald-50/30 transition-all flex items-center justify-between">
                            <div class="flex items-center gap-2.5">
                                <span class="text-lg">📋</span>
                                <div>
                                    <h4 class="text-xs font-bold text-stone-900">Daftar Tamu &amp; RSVP</h4>
                                    <p class="text-[11px] text-stone-500">Impor Excel, atur kategori VIP, dan cek konfirmasi.</p>
                                </div>
                            </div>
                            <span class="text-xs text-stone-400">&rarr;</span>
                        </a>

                        <a href="{{ route('couple.whatsapp.edit', $couple) }}" class="p-3 rounded-2xl border border-stone-200/70 hover:border-emerald-400 hover:bg-emerald-50/30 transition-all flex items-center justify-between">
                            <div class="flex items-center gap-2.5">
                                <span class="text-lg">💬</span>
                                <div>
                                    <h4 class="text-xs font-bold text-stone-900">WhatsApp Blaster</h4>
                                    <p class="text-[11px] text-stone-500">Broadcast undangan otomatis ke ratusan kontak WA.</p>
                                </div>
                            </div>
                            <span class="text-xs text-stone-400">&rarr;</span>
                        </a>

                        <a href="{{ route('couple.guestbook.index', $couple) }}" class="p-3 rounded-2xl border border-stone-200/70 hover:border-emerald-400 hover:bg-emerald-50/30 transition-all flex items-center justify-between">
                            <div class="flex items-center gap-2.5">
                                <span class="text-lg">💌</span>
                                <div>
                                    <h4 class="text-xs font-bold text-stone-900">Doa &amp; Ucapan Restu</h4>
                                    <p class="text-[11px] text-stone-500">Pantau doa masuk dan hapus pesan tidak pantas.</p>
                                </div>
                            </div>
                            <span class="text-xs text-stone-400">&rarr;</span>
                        </a>
                    </div>
                </div>

                <div class="pt-2 border-t border-stone-100">
                    <a href="{{ route('couple.guests.index', $couple) }}" class="text-xs font-bold text-stone-900 hover:text-emerald-700 flex items-center justify-between">
                        <span>Buka Manajemen Tamu</span>
                        <span>&rarr;</span>
                    </a>
                </div>
            </div>

            {{-- Hub 3: Hari-H & Fitur Resepsi --}}
            <div class="bg-white rounded-3xl border border-stone-200/80 p-5 sm:p-6 shadow-xs space-y-4 flex flex-col justify-between">
                <div class="space-y-3">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-2xl bg-indigo-50 text-indigo-600 flex items-center justify-center text-xl shrink-0 border border-indigo-100">
                            🎟️
                        </div>
                        <div>
                            <span class="text-[10px] font-bold uppercase tracking-wider text-indigo-700 bg-indigo-50 px-2 py-0.5 rounded-md">Tahap 3</span>
                            <h3 class="text-sm sm:text-base font-bold text-stone-900 mt-0.5">Hari-H &amp; Resepsi</h3>
                        </div>
                    </div>
                    <p class="text-xs text-stone-500 leading-relaxed">
                        Fasilitasi penerima tamu, penataan meja duduk, dan photobooth interaktif di lokasi resepsi.
                    </p>

                    <div class="grid grid-cols-2 gap-2 pt-1">
                        <a href="{{ route('couple.reception.index', $couple) }}" class="p-2.5 rounded-xl border border-stone-200/70 hover:border-indigo-400 hover:bg-indigo-50/30 transition-all text-xs font-medium text-stone-700 flex items-center gap-2">
                            <span>🎟️</span> <span>Buku Tamu QR</span>
                        </a>
                        <a href="{{ route('couple.seating.index', $couple) }}" class="p-2.5 rounded-xl border border-stone-200/70 hover:border-indigo-400 hover:bg-indigo-50/30 transition-all text-xs font-medium text-stone-700 flex items-center gap-2">
                            <span>🪑</span> <span>Penataan Meja</span>
                        </a>
                        <a href="{{ route('couple.photobooth.index', $couple) }}" class="p-2.5 rounded-xl border border-stone-200/70 hover:border-indigo-400 hover:bg-indigo-50/30 transition-all text-xs font-medium text-stone-700 flex items-center gap-2">
                            <span>📷</span> <span>Photobooth Studio</span>
                        </a>
                        <a href="{{ route('couple.wishlist.index', $couple) }}" class="p-2.5 rounded-xl border border-stone-200/70 hover:border-indigo-400 hover:bg-indigo-50/30 transition-all text-xs font-medium text-stone-700 flex items-center gap-2">
                            <span>🎁</span> <span>Kado Impian</span>
                        </a>
                    </div>
                </div>

                <div class="pt-2 border-t border-stone-100">
                    <a href="{{ route('couple.reception.index', $couple) }}" class="text-xs font-bold text-stone-900 hover:text-indigo-700 flex items-center justify-between">
                        <span>Buka Portal Resepsi</span>
                        <span>&rarr;</span>
                    </a>
                </div>
            </div>

            {{-- Hub 4: Perencanaan & Akun --}}
            <div class="bg-white rounded-3xl border border-stone-200/80 p-5 sm:p-6 shadow-xs space-y-4 flex flex-col justify-between">
                <div class="space-y-3">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-2xl bg-purple-50 text-purple-600 flex items-center justify-center text-xl shrink-0 border border-purple-100">
                            💰
                        </div>
                        <div>
                            <span class="text-[10px] font-bold uppercase tracking-wider text-purple-700 bg-purple-50 px-2 py-0.5 rounded-md">Perencanaan</span>
                            <h3 class="text-sm sm:text-base font-bold text-stone-900 mt-0.5">Anggaran &amp; Paket Akun</h3>
                        </div>
                    </div>
                    <p class="text-xs text-stone-500 leading-relaxed">
                        Pantau pos pengeluaran vendor pernikahan dan kelola kuota serta paket langganan akun Anda.
                    </p>

                    <div class="grid grid-cols-2 gap-2 pt-1">
                        <a href="{{ route('couple.budget.index', $couple) }}" class="p-3 rounded-2xl border border-stone-200/70 hover:border-purple-400 hover:bg-purple-50/30 transition-all">
                            <div class="text-lg mb-1">📊</div>
                            <h4 class="text-xs font-bold text-stone-900">Anggaran Biaya</h4>
                            <p class="text-[11px] text-stone-500 mt-0.5">Rencanakan pengeluaran vendor.</p>
                        </a>

                        <a href="{{ route('couple.upgrade.show', $couple) }}" class="p-3 rounded-2xl border border-stone-200/70 hover:border-purple-400 hover:bg-purple-50/30 transition-all">
                            <div class="text-lg mb-1">⭐</div>
                            <h4 class="text-xs font-bold text-stone-900">Paket: {{ $couple->plan_label }}</h4>
                            <p class="text-[11px] text-stone-500 mt-0.5">Buka kuota tamu &amp; fitur VIP.</p>
                        </a>
                    </div>
                </div>

                <div class="pt-2 border-t border-stone-100">
                    <a href="{{ route('couple.upgrade.show', $couple) }}" class="text-xs font-bold text-stone-900 hover:text-purple-700 flex items-center justify-between">
                        <span>Lihat Paket &amp; Manfaat Upgrade</span>
                        <span>&rarr;</span>
                    </a>
                </div>
            </div>

        </div>
    </div>

</div>

{{-- Custom Link Generator Modal --}}
@include('couple.partials.custom-link-modal')

@endsection
