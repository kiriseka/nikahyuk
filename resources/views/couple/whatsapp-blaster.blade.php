@extends('couple.layouts.dashboard')
@section('title', 'WhatsApp Broadcast Blaster')

@section('dashboard-content')

@php
    $canBlast = $couple->canUseWhatsappBlaster();
    $batchLimit = $stats['batch_limit'];
    $isCapped = $stats['is_capped'];
    $currentQueueCount = $stats['queue_count'];
    $totalMatching = $stats['total_matching'];
@endphp

{{-- Header & Sub-Navigation Tabs --}}
<div class="mb-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-4">
        <div>
            <h1 class="text-2xl sm:text-3xl font-light text-stone-900" style="font-family: 'Cormorant Garamond', serif; font-weight: 600;">
                WhatsApp Broadcast Blaster
            </h1>
            <p class="text-xs sm:text-sm text-stone-500 mt-0.5">
                Kirim undangan pernikahan via WhatsApp secara otomatis atau manual, teratur, dan terpersonalisasi untuk setiap tamu.
            </p>
        </div>

        <div class="flex items-center gap-2">
            <a href="{{ route('couple.guests.index', $couple) }}"
               class="px-3 py-2 bg-white border border-stone-200 text-stone-700 rounded-xl text-xs font-medium hover:bg-stone-50 transition-colors flex items-center gap-1.5 shadow-xs">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-stone-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                </svg>
                <span>Daftar Tamu</span>
            </a>
            <a href="{{ route('couple.whatsapp.edit', $couple) }}"
               class="px-3 py-2 bg-white border border-stone-200 text-stone-700 rounded-xl text-xs font-medium hover:bg-stone-50 transition-colors flex items-center gap-1.5 shadow-xs">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                </svg>
                <span>Edit Template Pesan</span>
            </a>
        </div>
    </div>

    {{-- Tabs Navigation --}}
    <div class="flex items-center gap-2 border-b border-stone-200">
        <a href="{{ route('couple.whatsapp-blaster.index', $couple) }}"
           class="px-4 py-2.5 text-xs font-bold border-b-2 border-emerald-600 text-emerald-800 flex items-center gap-1.5">
            <span>🚀 Antrean Broadcast (Blaster)</span>
        </a>
        <a href="{{ route('couple.whatsapp.edit', $couple) }}"
           class="px-4 py-2.5 text-xs font-medium text-stone-500 hover:text-stone-900 transition-colors flex items-center gap-1.5">
            <span>✍️ Template Pesan WhatsApp</span>
        </a>
    </div>
</div>

{{-- Quota & Stats Overview Cards --}}
<div class="grid grid-cols-2 sm:grid-cols-4 gap-3 mb-6">
    <div class="bg-white p-4 rounded-2xl border border-stone-200/80 shadow-xs">
        <span class="text-[11px] font-semibold text-stone-400 uppercase tracking-wider block">Total Undangan</span>
        <div class="flex items-baseline gap-1 mt-1">
            <span class="text-xl sm:text-2xl font-bold text-stone-900">{{ $stats['total_all'] }}</span>
            <span class="text-xs text-stone-500">tamu</span>
        </div>
    </div>

    <div class="bg-emerald-50/60 p-4 rounded-2xl border border-emerald-200/80 shadow-xs">
        <span class="text-[11px] font-semibold text-emerald-700 uppercase tracking-wider block">Sudah Dikirim WA</span>
        <div class="flex items-baseline gap-1 mt-1">
            <span class="text-xl sm:text-2xl font-bold text-emerald-800" id="stat-total-sent">{{ $stats['total_sent'] }}</span>
            <span class="text-xs text-emerald-600">tamu</span>
        </div>
    </div>

    <div class="bg-amber-50/60 p-4 rounded-2xl border border-amber-200/80 shadow-xs">
        <span class="text-[11px] font-semibold text-amber-700 uppercase tracking-wider block">Belum Dikirim WA</span>
        <div class="flex items-baseline gap-1 mt-1">
            <span class="text-xl sm:text-2xl font-bold text-amber-800" id="stat-total-unsent">{{ $stats['total_unsent'] }}</span>
            <span class="text-xs text-amber-600">tamu</span>
        </div>
    </div>

    <div class="bg-stone-900 text-white p-4 rounded-2xl border border-stone-800 shadow-xs">
        <span class="text-[11px] font-semibold text-stone-400 uppercase tracking-wider block">Antrean Siap Kirim</span>
        <div class="flex items-baseline gap-1 mt-1">
            <span class="text-xl sm:text-2xl font-bold text-white" id="stat-queue-count">{{ $currentQueueCount }}</span>
            <span class="text-xs text-stone-400">
                @if($batchLimit)
                    / maks {{ $batchLimit }}
                @else
                    (Unlimited)
                @endif
            </span>
        </div>
    </div>
</div>

@if($isCapped)
<div class="mb-5 p-3.5 bg-amber-50 border border-amber-200 rounded-xl text-amber-900 text-xs flex items-start gap-2.5">
    <span class="text-base leading-none">⚡</span>
    <div class="flex-1">
        <p class="font-semibold">Batas Kuota Sesi Blast Terpasang (Paket {{ $couple->plan_label }}):</p>
        <p class="mt-0.5 text-amber-800">
            Ditemukan {{ $totalMatching }} tamu yang sesuai, namun antrean dibatasi <strong>{{ $batchLimit }} tamu per sesi blast</strong>. Setelah menyelesaikan sesi ini, Anda dapat menjalankan sesi blast berikutnya untuk tamu yang tersisa.
        </p>
    </div>
    @if(!$couple->isGold())
    <a href="{{ route('couple.upgrade.show', $couple) }}" class="shrink-0 px-2.5 py-1 bg-amber-600 text-white font-semibold rounded-lg hover:bg-amber-700 transition-colors">
        Upgrade ke Gold (Unlimited)
    </a>
    @endif
</div>
@endif

{{-- Main Blaster Container with Alpine.js --}}
<div x-data="whatsappBlasterApp()" class="space-y-6">

    {{-- Mode Selector Tabs --}}
    <div class="bg-white p-1.5 rounded-2xl border border-stone-200/80 shadow-xs flex flex-col sm:flex-row items-center gap-1.5">
        <button type="button"
                @click="blasterMode = 'auto'"
                class="w-full sm:w-1/2 py-2.5 px-4 rounded-xl text-xs font-bold transition-all flex items-center justify-center gap-2 cursor-pointer"
                :class="blasterMode === 'auto' ? 'bg-emerald-600 text-white shadow-xs' : 'text-stone-600 hover:bg-stone-50'">
            <span class="text-base">🤖</span>
            <span>Mode 1: Kirim Otomatis (Scan QR WhatsApp)</span>
            <span class="px-1.5 py-0.5 rounded text-[10px] uppercase font-mono tracking-wider"
                  :class="blasterMode === 'auto' ? 'bg-emerald-700 text-emerald-100' : 'bg-emerald-100 text-emerald-800'">
                Direkomendasikan
            </span>
        </button>

        <button type="button"
                @click="blasterMode = 'manual'"
                class="w-full sm:w-1/2 py-2.5 px-4 rounded-xl text-xs font-semibold transition-all flex items-center justify-center gap-2 cursor-pointer"
                :class="blasterMode === 'manual' ? 'bg-stone-900 text-white shadow-xs' : 'text-stone-600 hover:bg-stone-50'">
            <span class="text-base">📱</span>
            <span>Mode 2: Semi-Otomatis (Browser / wa.me)</span>
        </button>
    </div>

    {{-- SECTION A: WAHA AUTOMATED SERVER-SIDE DISPATCHER --}}
    <div x-show="blasterMode === 'auto'" x-transition class="space-y-6">
        
        {{-- Privacy Guarantee & Safety / Anti-Banned Notice Card --}}
        <div class="bg-gradient-to-br from-stone-50 via-white to-amber-50/40 rounded-2xl border border-stone-200/80 p-5 sm:p-6 shadow-xs space-y-4">
            <div class="flex items-start gap-3.5">
                <div class="w-10 h-10 rounded-xl bg-amber-100 text-amber-800 flex items-center justify-center text-xl shrink-0 shadow-2xs">
                    🛡️
                </div>
                <div class="flex-1 space-y-1">
                    <h3 class="text-sm font-bold text-stone-900 flex items-center gap-2 flex-wrap">
                        <span>Jaminan Privasi Akun & Panduan Keamanan WhatsApp</span>
                        <span class="px-2 py-0.5 rounded-full text-[10px] font-semibold bg-emerald-100 text-emerald-800 border border-emerald-200">
                            🔒 100% Rahasia & Aman
                        </span>
                    </h3>
                    <p class="text-xs text-stone-600 leading-relaxed">
                        Harap baca panduan privasi dan tips keamanan berikut sebelum menautkan akun WhatsApp Anda.
                    </p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-3.5 pt-1 text-xs">
                {{-- Column 1: Privacy Guarantee --}}
                <div class="p-3.5 bg-white rounded-xl border border-stone-200/80 shadow-2xs space-y-1.5">
                    <div class="flex items-center gap-1.5 font-bold text-emerald-800">
                        <span>🔒</span>
                        <h4>Kerahasiaan WhatsApp Terjamin</h4>
                    </div>
                    <p class="text-[11px] text-stone-600 leading-relaxed">
                        TemanHidup <strong>TIDAK PERNAH</strong> membaca, merekam, atau memiliki akses ke riwayat chat pribadi, kontak HP, panggilan, maupun media Anda. Gateway hanya bertindak sebagai pengantar pesan broadcast undangan kepada daftar tamu yang Anda tentukan. Sesi dapat Anda putuskan (logout) kapan saja.
                    </p>
                </div>

                {{-- Column 2: Disclaimer of Liability --}}
                <div class="p-3.5 bg-white rounded-xl border border-amber-200/80 bg-amber-50/30 shadow-2xs space-y-1.5">
                    <div class="flex items-center gap-1.5 font-bold text-amber-900">
                        <span>⚠️</span>
                        <h4>Penafian Tanggung Jawab (Disclaimer)</h4>
                    </div>
                    <p class="text-[11px] text-stone-600 leading-relaxed">
                        Penggunaan fitur kirim otomatis ini dilakukan secara sadar oleh pengguna. Segala bentuk sanksi, pembatasan sementara, atau pemblokiran akun oleh pihak WhatsApp akibat pengiriman masal yang agresif atau laporan dari penerima <strong>bukan merupakan tanggung jawab pihak TemanHidup</strong>.
                    </p>
                </div>
            </div>

            {{-- Collapsible Anti-Banned Tips Accordion --}}
            <div class="pt-1 border-t border-stone-200/60">
                <button type="button"
                        @click="showSafetyTips = !showSafetyTips"
                        class="w-full py-2 px-3 rounded-xl bg-stone-100/70 hover:bg-stone-100 text-stone-700 font-semibold text-xs transition-colors flex items-center justify-between cursor-pointer">
                    <div class="flex items-center gap-2">
                        <span>💡</span>
                        <span>5 Tips & Trik Pencegahan Blokir Akun WhatsApp (Panduan Resmi WAHA)</span>
                    </div>
                    <span class="text-stone-400 text-xs font-mono" x-text="showSafetyTips ? '▲ Sembunyikan' : '▼ Lihat Tips'"></span>
                </button>

                <div x-show="showSafetyTips" x-transition class="mt-3 p-4 bg-white rounded-xl border border-stone-200 text-xs text-stone-700 space-y-3 shadow-2xs">
                    <ol class="list-decimal list-inside space-y-2 text-[11px] text-stone-600 leading-relaxed">
                        <li>
                            <strong class="text-stone-900">Gunakan Nomor Lama & Aktif:</strong> Jangan gunakan nomor baru atau nomor SIM yang baru dibeli. Gunakan nomor WhatsApp yang sudah memiliki riwayat chat bertukar pesan secara rutin sehari-hari.
                        </li>
                        <li>
                            <strong class="text-stone-900">Pertahankan Jeda Pengiriman (Delay):</strong> Selalu gunakan jeda pengiriman minimal <strong>3 hingga 5 detik per pesan</strong>. Hindari mengirim terlalu cepat agar tidak memicu deteksi bot spam otomatis dari sistem keamanan WhatsApp.
                        </li>
                        <li>
                            <strong class="text-stone-900">Pesan Terpersonalisasi:</strong> Template undangan TemanHidup secara otomatis menyertakan nama unik tamu di setiap pesan (`Halo Bapak/Ibu [Nama Tamu]...`) sehingga setiap pesan berbeda dan tidak dianggap sebagai pesan massal identik.
                        </li>
                        <li>
                            <strong class="text-stone-900">Kirim Bertahap (Batching):</strong> Jika Anda memiliki ratusan tamu (misal 300+ tamu), kirim per sesi (misal 50–100 tamu per sesi), lalu beri jeda istirahat 1–2 jam sebelum memulai sesi berikutnya.
                        </li>
                        <li>
                            <strong class="text-stone-900">Pastikan Penerima Mengenal Anda:</strong> Hanya kirimkan undangan ke nomor keluarga, sahabat, dan kerabat yang mengenal Anda agar mereka tidak menekan tombol <em>"Laporkan Spam (Report)"</em> pada WhatsApp mereka.
                        </li>
                    </ol>

                    <div class="pt-2 border-t border-stone-100 flex items-center justify-between flex-wrap gap-2 text-[11px]">
                        <span class="text-stone-500">Sumber referensi resmi WAHA Anti-Blocking Guide:</span>
                        <a href="https://waha.devlike.pro/docs/overview/how-to-avoid-blocking/" target="_blank" rel="noopener noreferrer"
                           class="text-emerald-700 hover:text-emerald-900 font-semibold underline flex items-center gap-1">
                            <span>Baca Panduan Lengkap di WAHA Docs</span>
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                            </svg>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        {{-- WAHA Device Connection Box --}}
        <div class="bg-white rounded-2xl border border-stone-200/80 p-5 sm:p-6 shadow-xs">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 pb-5 border-b border-stone-100">
                <div class="flex items-start gap-3.5">
                    <div class="w-12 h-12 rounded-2xl flex items-center justify-center text-2xl shrink-0"
                         :class="wahaStatus === 'WORKING' ? 'bg-emerald-100 text-emerald-700' : 'bg-stone-100 text-stone-600'">
                        <span x-text="wahaStatus === 'WORKING' ? '🟢' : '📱'"></span>
                    </div>
                    <div>
                        <div class="flex items-center gap-2 flex-wrap">
                            <h2 class="text-base font-bold text-stone-900">Perangkat WhatsApp Pengirim</h2>
                            <template x-if="wahaStatus === 'WORKING'">
                                <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-emerald-100 text-emerald-800 border border-emerald-300 flex items-center gap-1">
                                    <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                                    <span>Terhubung Aktif</span>
                                </span>
                            </template>
                            <template x-if="wahaStatus !== 'WORKING' && !wahaChecking">
                                <span class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-stone-100 text-stone-600 border border-stone-200">
                                    Belum Terhubung
                                </span>
                            </template>
                            <template x-if="wahaChecking">
                                <span class="px-2.5 py-0.5 rounded-full text-[11px] font-medium bg-amber-50 text-amber-700 border border-amber-200 animate-pulse">
                                    Memeriksa status koneksi...
                                </span>
                            </template>
                        </div>
                        <p class="text-xs text-stone-500 mt-1">
                            <template x-if="wahaStatus === 'WORKING'">
                                <span>Nomor WhatsApp: <strong class="font-mono text-emerald-800" x-text="wahaMeInfo?.id ? '+' + wahaMeInfo.id.split('@')[0] : 'Aktif'"></strong> <span x-text="wahaMeInfo?.pushName ? '(' + wahaMeInfo.pushName + ')' : ''"></span>. Pesan broadcast akan dikirim dari nomor ini.</span>
                            </template>
                            <template x-if="wahaStatus !== 'WORKING'">
                                <span>Hubungkan nomor WhatsApp Anda dengan scan QR Code sekali saja untuk mulai broadcast otomatis.</span>
                            </template>
                        </p>
                    </div>
                </div>

                {{-- Connection Actions --}}
                <div class="flex items-center gap-2 shrink-0">
                    <template x-if="wahaStatus === 'WORKING'">
                        <button type="button"
                                @click="logoutWaha()"
                                :disabled="wahaLoading"
                                class="px-3.5 py-2 bg-red-50 hover:bg-red-100 text-red-700 border border-red-200 rounded-xl text-xs font-semibold transition-colors flex items-center gap-1.5 cursor-pointer disabled:opacity-50">
                            <span>🔴 Putuskan Koneksi (Logout)</span>
                        </button>
                    </template>
                    <template x-if="wahaStatus !== 'WORKING'">
                        <button type="button"
                                @click="startWahaSession()"
                                :disabled="wahaLoading"
                                class="px-4 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-xs font-bold transition-all shadow-xs flex items-center gap-2 cursor-pointer disabled:opacity-50">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z" />
                            </svg>
                            <span>Hubungkan WhatsApp (Scan QR)</span>
                        </button>
                    </template>
                </div>
            </div>

            {{-- QR Code Scanning Modal / Card (Shown when pairing) --}}
            <div x-show="wahaStatus !== 'WORKING' && showQrBox" x-transition class="pt-5 mt-2 bg-stone-50 -mx-5 -mb-5 sm:-mx-6 sm:-mb-6 p-5 sm:p-6 border-t border-stone-200/80 rounded-b-2xl">
                <div class="max-w-xl mx-auto flex flex-col sm:flex-row items-center gap-6">
                    <div class="bg-white p-3 rounded-2xl border border-stone-200 shadow-sm shrink-0 flex items-center justify-center min-w-[210px] min-h-[210px]">
                        <template x-if="wahaQr">
                            <img :src="wahaQr" alt="Scan WhatsApp QR Code" class="w-48 h-48 rounded-lg object-contain">
                        </template>
                        <template x-if="!wahaQr && wahaLoading">
                            <div class="text-center p-4">
                                <div class="w-8 h-8 border-3 border-emerald-600 border-t-transparent rounded-full animate-spin mx-auto mb-2"></div>
                                <span class="text-[11px] text-stone-500 block">Menghasilkan QR Code...</span>
                            </div>
                        </template>
                        <template x-if="!wahaQr && !wahaLoading">
                            <div class="text-center p-4 text-xs text-stone-400">
                                Klik tombol di atas untuk memuat QR Code
                            </div>
                        </template>
                    </div>

                    <div class="space-y-2.5 text-xs text-stone-700">
                        <h4 class="font-bold text-stone-900 text-sm">Cara Menghubungkan WhatsApp:</h4>
                        <ol class="list-decimal list-inside space-y-1.5 text-stone-600 leading-relaxed text-[11px]">
                            <li>Buka aplikasi <strong>WhatsApp</strong> di HP Anda.</li>
                            <li>Ketuk <strong>Menu (titik tiga)</strong> di Android atau <strong>Pengaturan</strong> di iPhone.</li>
                            <li>Pilih <strong>Perangkat Tertaut (Linked Devices)</strong>.</li>
                            <li>Ketuk <strong>Tautkan Perangkat</strong> dan arahkan kamera HP Anda ke QR Code di samping.</li>
                        </ol>
                        <div class="pt-1 flex items-center gap-2">
                            <button type="button"
                                    @click="startWahaSession()"
                                    class="text-[11px] font-semibold text-emerald-700 hover:text-emerald-900 underline cursor-pointer">
                                🔄 Refresh QR Code
                            </button>
                            <span class="text-stone-300">·</span>
                            <button type="button"
                                    @click="showQrBox = false"
                                    class="text-[11px] text-stone-500 hover:text-stone-800 cursor-pointer">
                                Tutup
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Auto Dispatcher Panel & Live Logs --}}
        <div class="bg-white rounded-2xl border border-stone-200/80 p-5 sm:p-6 shadow-xs space-y-5">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <h3 class="text-base font-bold text-stone-900">Panel Pengiriman Otomatis (Background Dispatcher)</h3>
                    <p class="text-xs text-stone-500 mt-0.5">
                        Server akan mengirimkan pesan personal satu per satu ke seluruh tamu dalam antrean dengan jeda aman anti-spam.
                    </p>
                </div>

                {{-- Delay Selector --}}
                <div class="flex items-center gap-2 text-xs">
                    <span class="text-stone-500 font-medium shrink-0">Jeda Antar Pesan:</span>
                    <select x-model="sendDelaySeconds"
                            :disabled="isAutoRunning"
                            class="bg-stone-50 border border-stone-200 rounded-lg px-2.5 py-1.5 text-xs font-semibold text-stone-800 focus:outline-none">
                        <option value="2">2 Detik (Cepat)</option>
                        <option value="3">3 Detik (Rekomendasi)</option>
                        <option value="5">5 Detik (Aman)</option>
                    </select>
                </div>
            </div>

            {{-- Big Action Controls --}}
            <div class="p-4 bg-stone-50 rounded-xl border border-stone-200/80 flex flex-col sm:flex-row items-center justify-between gap-4">
                <div class="text-xs flex items-center gap-2">
                    <span class="font-bold text-stone-900">Target Antrean Saat Ini:</span>
                    <template x-if="autoQueue.length > 0">
                        <span class="px-2.5 py-0.5 rounded-full bg-emerald-100 text-emerald-800 font-bold" x-text="autoQueue.length + ' Tamu Siap Dikirim'"></span>
                    </template>
                    <template x-if="autoQueue.length === 0">
                        <span class="px-2.5 py-0.5 rounded-full bg-stone-200 text-stone-700 font-semibold">0 Tamu (Semua Terkirim)</span>
                    </template>
                </div>

                <div class="flex items-center gap-2.5 w-full sm:w-auto">
                    <template x-if="!isAutoRunning && !isAutoPaused">
                        <button type="button"
                                @click="openDispatchModal()"
                                :disabled="wahaStatus !== 'WORKING' || autoQueue.length === 0"
                                class="w-full sm:w-auto px-6 py-3 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-xs sm:text-sm font-bold transition-all shadow-xs flex items-center justify-center gap-2 cursor-pointer disabled:opacity-40 disabled:cursor-not-allowed">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                            </svg>
                            <span>🚀 Mulai Kirim Otomatis (<span x-text="autoQueue.length"></span> Tamu)</span>
                        </button>
                    </template>

                    <template x-if="isAutoRunning">
                        <div class="flex items-center gap-2 w-full sm:w-auto">
                            <button type="button"
                                    @click="pauseAutoDispatch()"
                                    class="flex-1 sm:flex-none px-4 py-2.5 bg-amber-500 hover:bg-amber-600 text-white rounded-xl text-xs font-bold transition-colors cursor-pointer">
                                ⏸ Jeda Sementara
                            </button>
                            <button type="button"
                                    @click="stopAutoDispatch()"
                                    class="flex-1 sm:flex-none px-4 py-2.5 bg-red-600 hover:bg-red-700 text-white rounded-xl text-xs font-bold transition-colors cursor-pointer">
                                ⏹ Hentikan
                            </button>
                        </div>
                    </template>

                    <template x-if="isAutoPaused">
                        <div class="flex items-center gap-2 w-full sm:w-auto">
                            <button type="button"
                                    @click="resumeAutoDispatch()"
                                    class="flex-1 sm:flex-none px-5 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-xs font-bold transition-colors cursor-pointer">
                                ▶ Lanjutkan Pengiriman
                            </button>
                            <button type="button"
                                    @click="stopAutoDispatch()"
                                    class="flex-1 sm:flex-none px-4 py-2.5 bg-stone-700 hover:bg-stone-800 text-white rounded-xl text-xs font-semibold transition-colors cursor-pointer">
                                Batal
                            </button>
                        </div>
                    </template>
                </div>
            </div>

            {{-- Progress Status Bar --}}
            <div x-show="autoTotalTarget > 0" class="space-y-2.5 pt-1">
                <div class="flex items-center justify-between text-xs font-semibold text-stone-700">
                    <div class="flex items-center gap-1.5">
                        <span class="text-stone-500">Progress:</span>
                        <span class="text-stone-900 font-bold font-mono text-sm" x-text="autoProcessedCount + ' / ' + autoTotalTarget"></span>
                        <span class="text-emerald-700 font-bold" x-text="'(' + autoPercent + '%)'"></span>
                    </div>
                    <div class="flex items-center gap-3">
                        <span class="text-emerald-700">✓ Berhasil: <strong class="font-mono text-sm" x-text="autoSentCount"></strong></span>
                        <span class="text-red-600">✕ Gagal: <strong class="font-mono text-sm" x-text="autoFailedCount"></strong></span>
                    </div>
                </div>

                {{-- Prominent Styled Progress Bar --}}
                <div class="w-full bg-stone-200 rounded-full h-4 p-0.5 border border-stone-300 shadow-inner overflow-hidden">
                    <div class="bg-emerald-600 h-full rounded-full transition-all duration-500 shadow-xs flex items-center justify-end pr-1.5"
                         :style="'width: ' + autoPercent + '%; min-width: ' + (autoPercent > 0 ? '8px' : '0px') + ';'">
                        <span x-show="autoPercent >= 15" class="text-[9px] font-extrabold text-white leading-none font-mono" x-text="autoPercent + '%'"></span>
                    </div>
                </div>
            </div>

            {{-- Live Terminal Log Stream --}}
            <div class="space-y-2 pt-2">
                <div class="flex items-center justify-between text-xs">
                    <span class="font-bold text-stone-700 uppercase tracking-wider text-[11px]">Live Activity Log:</span>
                    <button type="button"
                            @click="logs = []"
                            x-show="logs.length > 0"
                            class="text-[11px] text-stone-400 hover:text-stone-700 underline cursor-pointer">
                        Bersihkan Log
                    </button>
                </div>

                <div class="bg-stone-950 text-stone-200 rounded-xl p-4 font-mono text-[11px] max-h-56 overflow-y-auto space-y-1 scrollbar-thin shadow-inner border border-stone-800">
                    <template x-if="logs.length === 0">
                        <p class="text-stone-500 italic">Belum ada aktivitas pengiriman. Klik tombol "Mulai Kirim Otomatis" untuk memulai.</p>
                    </template>
                    <template x-for="(log, idx) in logs" :key="idx">
                        <div class="flex items-start gap-2 leading-relaxed">
                            <span class="text-stone-500 shrink-0" x-text="log.time"></span>
                            <span :class="log.type === 'success' ? 'text-emerald-400 font-semibold' : (log.type === 'error' ? 'text-red-400 font-semibold' : (log.type === 'warning' ? 'text-amber-300' : 'text-stone-300'))"
                                  x-text="log.text"></span>
                        </div>
                    </template>
                </div>
            </div>

        </div>

    </div>

    {{-- SECTION B: SEMI-AUTOMATIC BROWSER DISPATCHER (wa.me) --}}
    <div x-show="blasterMode === 'manual'" x-transition class="space-y-6">

        {{-- Filter Control Bar --}}
        <div class="bg-white p-4 rounded-2xl border border-stone-200/80 shadow-xs">
            <form method="GET" action="{{ route('couple.whatsapp-blaster.index', $couple) }}" class="space-y-3">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <div class="flex items-center gap-2 flex-wrap">
                        <span class="text-xs font-semibold text-stone-500 mr-1">Filter Antrean:</span>

                        {{-- WhatsApp Status Filter --}}
                        <div class="inline-flex rounded-lg border border-stone-200 p-0.5 bg-stone-50 text-xs">
                            <a href="{{ route('couple.whatsapp-blaster.index', ['couple' => $couple, 'wa_status' => 'unsent', 'category' => request('category'), 'rsvp' => request('rsvp'), 'search' => request('search')]) }}"
                               class="px-2.5 py-1 rounded-md font-medium transition-all {{ $waStatus === 'unsent' ? 'bg-white text-stone-900 shadow-xs font-semibold' : 'text-stone-600 hover:text-stone-900' }}">
                                ⏳ Belum Dikirim
                            </a>
                            <a href="{{ route('couple.whatsapp-blaster.index', ['couple' => $couple, 'wa_status' => 'all', 'category' => request('category'), 'rsvp' => request('rsvp'), 'search' => request('search')]) }}"
                               class="px-2.5 py-1 rounded-md font-medium transition-all {{ $waStatus === 'all' ? 'bg-white text-stone-900 shadow-xs font-semibold' : 'text-stone-600 hover:text-stone-900' }}">
                                Semua Status WA
                            </a>
                            <a href="{{ route('couple.whatsapp-blaster.index', ['couple' => $couple, 'wa_status' => 'sent', 'category' => request('category'), 'rsvp' => request('rsvp'), 'search' => request('search')]) }}"
                               class="px-2.5 py-1 rounded-md font-medium transition-all {{ $waStatus === 'sent' ? 'bg-white text-stone-900 shadow-xs font-semibold' : 'text-stone-600 hover:text-stone-900' }}">
                                ✓ Sudah Dikirim
                            </a>
                        </div>
                    </div>

                    {{-- Search Input --}}
                    <div class="relative w-full sm:w-64">
                        <input type="hidden" name="wa_status" value="{{ $waStatus }}">
                        @if(request('category')) <input type="hidden" name="category" value="{{ request('category') }}"> @endif
                        @if(request('rsvp')) <input type="hidden" name="rsvp" value="{{ request('rsvp') }}"> @endif
                        <input type="text" name="search" value="{{ request('search') }}"
                               placeholder="Cari nama atau nomor HP..."
                               class="w-full text-xs bg-stone-50 border border-stone-200 rounded-lg pl-8 pr-3 py-1.5 focus:outline-none focus:border-stone-400">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5 absolute left-2.5 top-1/2 -translate-y-1/2 text-stone-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                    </div>
                </div>

                {{-- Category Pills --}}
                <div class="flex items-center gap-2 overflow-x-auto pb-1 text-xs border-t border-stone-100 pt-2.5">
                    <span class="text-[11px] font-semibold text-stone-400 uppercase tracking-wider mr-1 shrink-0">Kategori:</span>
                    <a href="{{ route('couple.whatsapp-blaster.index', ['couple' => $couple, 'wa_status' => $waStatus, 'rsvp' => request('rsvp'), 'search' => request('search')]) }}"
                       class="px-2.5 py-0.5 rounded-full whitespace-nowrap {{ !request('category') ? 'bg-stone-800 text-white font-medium' : 'bg-stone-100 text-stone-600 hover:bg-stone-200' }}">
                        Semua
                    </a>
                    <a href="{{ route('couple.whatsapp-blaster.index', ['couple' => $couple, 'category' => 'vip', 'wa_status' => $waStatus, 'rsvp' => request('rsvp'), 'search' => request('search')]) }}"
                       class="px-2.5 py-0.5 rounded-full whitespace-nowrap {{ request('category') === 'vip' ? 'bg-amber-600 text-white font-medium' : 'bg-amber-50 text-amber-800 border border-amber-200 hover:bg-amber-100' }}">
                        ⭐ VIP
                    </a>
                    <a href="{{ route('couple.whatsapp-blaster.index', ['couple' => $couple, 'category' => 'family', 'wa_status' => $waStatus, 'rsvp' => request('rsvp'), 'search' => request('search')]) }}"
                       class="px-2.5 py-0.5 rounded-full whitespace-nowrap {{ request('category') === 'family' ? 'bg-emerald-600 text-white font-medium' : 'bg-emerald-50 text-emerald-800 border border-emerald-200 hover:bg-emerald-100' }}">
                        🏡 Keluarga
                    </a>
                    <a href="{{ route('couple.whatsapp-blaster.index', ['couple' => $couple, 'category' => 'close_friends', 'wa_status' => $waStatus, 'rsvp' => request('rsvp'), 'search' => request('search')]) }}"
                       class="px-2.5 py-0.5 rounded-full whitespace-nowrap {{ request('category') === 'close_friends' ? 'bg-sky-600 text-white font-medium' : 'bg-sky-50 text-sky-800 border border-sky-200 hover:bg-sky-100' }}">
                        ✨ Sahabat
                    </a>
                    <a href="{{ route('couple.whatsapp-blaster.index', ['couple' => $couple, 'category' => 'regular', 'wa_status' => $waStatus, 'rsvp' => request('rsvp'), 'search' => request('search')]) }}"
                       class="px-2.5 py-0.5 rounded-full whitespace-nowrap {{ request('category') === 'regular' ? 'bg-stone-700 text-white font-medium' : 'bg-stone-100 text-stone-600 hover:bg-stone-200' }}">
                        Reguler
                    </a>

                    @if(request('category') || request('rsvp') || request('search') || request('selected'))
                    <a href="{{ route('couple.whatsapp-blaster.index', ['couple' => $couple, 'wa_status' => $waStatus]) }}"
                       class="ml-auto text-[11px] text-stone-400 hover:text-stone-700 underline shrink-0">
                        Reset Filter
                    </a>
                    @endif
                </div>
            </form>
        </div>

        @if($guests->isEmpty())
        {{-- Empty Queue State --}}
        <div class="bg-white rounded-2xl border border-stone-200/80 p-8 sm:p-12 text-center text-stone-500 shadow-xs">
            <div class="w-14 h-14 rounded-full bg-emerald-50 text-emerald-600 flex items-center justify-center mx-auto mb-4 text-2xl">
                🎉
            </div>
            <h3 class="text-base font-semibold text-stone-800">Tidak Ada Tamu dalam Antrean</h3>
            <p class="text-xs text-stone-400 max-w-md mx-auto mt-1 mb-6">
                @if($waStatus === 'unsent')
                    Semua tamu pada filter ini sudah terkirim atau belum ada tamu baru yang ditambahkan.
                @else
                    Tidak ada data tamu yang cocok dengan filter yang dipilih saat ini.
                @endif
            </p>
            <div class="flex flex-wrap items-center justify-center gap-3">
                <a href="{{ route('couple.whatsapp-blaster.index', ['couple' => $couple, 'wa_status' => 'all']) }}"
                   class="px-4 py-2 bg-stone-900 text-white rounded-xl text-xs font-semibold hover:bg-stone-800 transition-colors">
                    Tampilkan Semua Tamu
                </a>
                <a href="{{ route('couple.guests.index', $couple) }}"
                   class="px-4 py-2 bg-white border border-stone-200 text-stone-700 rounded-xl text-xs font-medium hover:bg-stone-50 transition-colors">
                    Kelola Daftar Tamu
                </a>
            </div>
        </div>
        @else

        {{-- Active Blaster Runner Grid --}}
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">

            {{-- Left / Center: Interactive Step-by-Step Card Runner --}}
            <div class="lg:col-span-8 space-y-4">

                {{-- Runner Progress Header --}}
                <div class="bg-white rounded-2xl border border-stone-200/80 p-4 sm:p-5 shadow-xs">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-3">
                        <div class="flex items-center gap-2">
                            <span class="inline-flex items-center justify-center w-7 h-7 rounded-lg bg-emerald-100 text-emerald-800 text-xs font-bold">
                                <span x-text="currentIndex + 1"></span>
                            </span>
                            <div>
                                <span class="text-xs font-bold text-stone-900">
                                    Tamu ke <span x-text="currentIndex + 1"></span> dari <span x-text="queue.length"></span>
                                </span>
                                <span class="text-[11px] text-stone-400 block" x-text="'Progress antrean ' + Math.round(((currentIndex) / queue.length) * 100) + '%'"></span>
                            </div>
                        </div>

                        {{-- Mini Stats Pill --}}
                        <div class="flex items-center gap-2 text-xs font-medium">
                            <span class="px-2.5 py-1 rounded-lg bg-emerald-50 text-emerald-700 border border-emerald-200">
                                ✓ Terkirim Sesi Ini: <strong x-text="sessionSentCount">0</strong>
                            </span>
                            <span class="px-2.5 py-1 rounded-lg bg-stone-100 text-stone-600">
                                Sisa: <strong x-text="queue.length - currentIndex"></strong>
                            </span>
                        </div>
                    </div>

                    {{-- Progress Bar --}}
                    <div class="w-full bg-stone-200 rounded-full h-3 p-0.5 border border-stone-300 shadow-inner overflow-hidden">
                        <div class="bg-emerald-600 h-full rounded-full transition-all duration-300"
                             :style="'width: ' + ((currentIndex / queue.length) * 100) + '%'"></div>
                    </div>
                </div>

                {{-- Recipient Card & Message Preview --}}
                <template x-if="currentGuest">
                    <div class="bg-white rounded-2xl border border-stone-200/80 overflow-hidden shadow-xs">
                        
                        {{-- Recipient Identity Header --}}
                        <div class="p-5 bg-gradient-to-r from-stone-50 to-white border-b border-stone-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                            <div class="flex items-center gap-3">
                                <div class="w-11 h-11 rounded-xl bg-stone-900 text-white font-bold flex items-center justify-center text-sm shadow-xs"
                                     x-text="getInitials(currentGuest.name)">
                                </div>
                                <div>
                                    <div class="flex items-center gap-2 flex-wrap">
                                        <h2 class="text-base font-bold text-stone-900" x-text="currentGuest.name"></h2>
                                        <span class="px-2 py-0.5 rounded-full text-[10px] font-semibold border"
                                              :class="currentGuest.category_badge_class"
                                              x-text="currentGuest.category_label"></span>
                                        <template x-if="currentGuest.table_number && currentGuest.table_number !== '-'">
                                            <span class="text-[10px] bg-stone-100 text-stone-700 px-1.5 py-0.5 rounded-md border border-stone-200 font-medium"
                                                  x-text="'🪑 ' + currentGuest.table_number"></span>
                                        </template>
                                    </div>
                                    <div class="flex items-center gap-2 mt-0.5 text-xs text-stone-500">
                                        <span class="font-mono" x-text="currentGuest.phone || 'Tanpa nomor HP (Hanya link broadcast)'"></span>
                                        <span>·</span>
                                        <span x-text="currentGuest.party_size + ' Pax'"></span>
                                    </div>
                                </div>
                            </div>

                            {{-- Current Guest Status Badge --}}
                            <div>
                                <template x-if="currentGuest.is_sent">
                                    <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-800 border border-emerald-200">
                                        <span>✓ Sudah Terkirim</span>
                                    </span>
                                </template>
                                <template x-if="!currentGuest.is_sent">
                                    <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-semibold bg-amber-50 text-amber-800 border border-amber-200">
                                        <span>⏳ Belum Terkirim</span>
                                    </span>
                                </template>
                            </div>
                        </div>

                        {{-- WhatsApp Bubble Preview --}}
                        <div class="p-5 sm:p-6 bg-[#efeae2] relative">
                            <div class="max-w-xl mx-auto bg-white rounded-2xl rounded-tl-none p-4 shadow-sm border border-stone-200 text-xs sm:text-sm text-stone-800 leading-relaxed space-y-2 whitespace-pre-line select-text"
                                 x-text="currentGuest.whatsapp_message">
                            </div>
                            <div class="max-w-xl mx-auto flex items-center justify-end mt-1 px-1 text-[10px] text-stone-500">
                                <span>Pratinjau Pesan Personal</span>
                            </div>
                        </div>

                        {{-- Action Control Toolbar --}}
                        <div class="p-5 bg-white border-t border-stone-100 space-y-3">
                            
                            {{-- Primary Big Button --}}
                            <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3">
                                <button type="button"
                                        @click="sendAndNext()"
                                        :disabled="isProcessing"
                                        class="flex-1 px-6 py-3.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl font-bold text-xs sm:text-sm transition-all flex items-center justify-center gap-2 shadow-sm cursor-pointer disabled:opacity-50">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8" />
                                    </svg>
                                    <span>🚀 Kirim WhatsApp & Lanjut</span>
                                </button>

                                <button type="button"
                                        @click="markSentAndNext()"
                                        :disabled="isProcessing"
                                        class="px-4 py-3.5 bg-stone-100 hover:bg-stone-200 text-stone-800 rounded-xl font-semibold text-xs transition-colors flex items-center justify-center gap-1.5 cursor-pointer disabled:opacity-50"
                                        title="Tandai sudah dikirim tanpa membuka WhatsApp Web">
                                    <span>✓ Tandai Terkirim Saja</span>
                                </button>

                                <button type="button"
                                        @click="skipNext()"
                                        class="px-4 py-3.5 bg-stone-50 hover:bg-stone-100 text-stone-600 rounded-xl font-semibold text-xs transition-colors flex items-center justify-center gap-1.5 cursor-pointer"
                                        title="Lewati tamu ini ke tamu berikutnya">
                                    <span>⏭️ Lewati (Skip)</span>
                                </button>
                            </div>

                            {{-- Secondary Utility Toolbar --}}
                            <div class="flex items-center justify-between text-xs pt-2 border-t border-stone-100">
                                <div class="flex items-center gap-2">
                                    <button type="button"
                                            @click="copyCurrentMessage()"
                                            class="px-3 py-1.5 rounded-lg bg-stone-50 hover:bg-stone-100 text-stone-700 font-medium transition-colors flex items-center gap-1">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5 text-stone-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z" />
                                        </svg>
                                        <span x-text="copyButtonText">Salin Teks Pesan</span>
                                    </button>

                                    <a :href="currentGuest.whatsapp_link" target="_blank" rel="noopener"
                                       class="px-3 py-1.5 rounded-lg border border-stone-200 hover:bg-stone-50 text-stone-700 font-medium transition-colors">
                                        Buka Chat Saja ↗
                                    </a>
                                </div>

                                {{-- Navigation Buttons --}}
                                <div class="flex items-center gap-1">
                                    <button type="button"
                                            @click="prevGuest()"
                                            :disabled="currentIndex === 0"
                                            class="p-2 rounded-lg border border-stone-200 text-stone-600 hover:bg-stone-50 disabled:opacity-30 disabled:cursor-not-allowed">
                                        &larr; Prev
                                    </button>
                                    <button type="button"
                                            @click="nextGuest()"
                                            :disabled="currentIndex >= queue.length - 1"
                                            class="p-2 rounded-lg border border-stone-200 text-stone-600 hover:bg-stone-50 disabled:opacity-30 disabled:cursor-not-allowed">
                                        Next &rarr;
                                    </button>
                                </div>
                            </div>

                        </div>
                    </div>
                </template>

                {{-- Completion Card (Shown when queue finished) --}}
                <div x-show="isFinished" class="bg-white rounded-2xl border border-emerald-200 p-8 text-center shadow-xs space-y-4">
                    <div class="w-16 h-16 rounded-full bg-emerald-100 text-emerald-700 flex items-center justify-center mx-auto text-3xl">
                        🎉
                    </div>
                    <h3 class="text-xl font-bold text-stone-900">Seluruh Antrean Telah Selesai Diproses!</h3>
                    <p class="text-xs sm:text-sm text-stone-500 max-w-md mx-auto">
                        Anda telah memproses seluruh <strong x-text="queue.length"></strong> tamu dalam antrean broadcast ini.
                    </p>
                    <div class="flex flex-wrap items-center justify-center gap-3 pt-2">
                        <button type="button"
                                @click="resetQueue()"
                                class="px-5 py-2.5 bg-emerald-600 text-white rounded-xl text-xs font-semibold hover:bg-emerald-700 transition-colors">
                            🔄 Ulangi Dari Awal Antrean
                        </button>
                        <a href="{{ route('couple.guests.index', $couple) }}"
                           class="px-5 py-2.5 bg-stone-900 text-white rounded-xl text-xs font-semibold hover:bg-stone-800 transition-colors">
                            Kembali ke Daftar Tamu
                        </a>
                    </div>
                </div>

            </div>

            {{-- Right Column: Queue Sidebar List --}}
            <div class="lg:col-span-4 space-y-4">
                <div class="bg-white rounded-2xl border border-stone-200/80 p-4 shadow-xs">
                    <div class="flex items-center justify-between mb-3">
                        <h3 class="text-xs font-bold uppercase tracking-wider text-stone-800">
                            Daftar Antrean (<span x-text="queue.length"></span>)
                        </h3>
                        <span class="text-[11px] text-stone-400">Klik tamu untuk lompat</span>
                    </div>

                    <div class="max-h-[460px] overflow-y-auto space-y-1.5 pr-1 divide-y divide-stone-50">
                        <template x-for="(item, idx) in queue" :key="item.id">
                            <button type="button"
                                    @click="jumpTo(idx)"
                                    class="w-full text-left p-2.5 rounded-xl transition-all flex items-center justify-between gap-2 text-xs"
                                    :class="idx === currentIndex ? 'bg-emerald-50 border border-emerald-200 font-semibold text-emerald-950' : 'hover:bg-stone-50 text-stone-700'">
                                <div class="flex items-center gap-2 truncate">
                                    <span class="w-5 h-5 rounded-full flex items-center justify-center text-[10px] font-mono shrink-0"
                                          :class="item.is_sent ? 'bg-emerald-100 text-emerald-700' : 'bg-stone-100 text-stone-600'"
                                          x-text="idx + 1"></span>
                                    <div class="truncate">
                                        <p class="truncate font-medium" x-text="item.name"></p>
                                        <p class="text-[10px] text-stone-400 truncate" x-text="item.phone || 'Tanpa no HP'"></p>
                                    </div>
                                </div>

                                <div class="shrink-0">
                                    <template x-if="item.is_sent">
                                        <span class="text-emerald-600 text-xs font-bold">✓</span>
                                    </template>
                                    <template x-if="!item.is_sent">
                                        <span class="text-stone-300 text-xs">⏳</span>
                                    </template>
                                </div>
                            </button>
                        </template>
                    </div>
                </div>
            </div>

        </div>
        @endif

    </div>

    {{-- Pre-Dispatch Confirmation & Terms Agreement Modal --}}
    <div x-show="showConfirmModal"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="fixed inset-0 z-50 overflow-y-auto flex items-center justify-center p-4 bg-stone-900/60 backdrop-blur-xs"
         style="display: none;">
        <div class="bg-white rounded-3xl max-w-lg w-full p-6 sm:p-7 shadow-2xl border border-stone-200 text-left relative overflow-hidden"
             @click.outside="showConfirmModal = false">
            
            {{-- Top Header --}}
            <div class="flex items-start gap-3.5 pb-4 border-b border-stone-100">
                <div class="w-12 h-12 rounded-2xl bg-emerald-100 text-emerald-700 flex items-center justify-center text-2xl shrink-0 shadow-2xs">
                    🚀
                </div>
                <div>
                    <h3 class="text-base font-bold text-stone-900">Konfirmasi Pengiriman Broadcast Otomatis</h3>
                    <p class="text-xs text-stone-500 mt-0.5">
                        Harap tinjau ringkasan antrean dan persetujuan keamanan sebelum memulai broadcast.
                    </p>
                </div>
            </div>

            {{-- Summary Cards --}}
            <div class="my-4 p-3.5 bg-stone-50 rounded-2xl border border-stone-200/80 space-y-2 text-xs">
                <div class="flex items-center justify-between">
                    <span class="text-stone-500">Target Penerima:</span>
                    <span class="font-bold text-stone-900 font-mono" x-text="autoQueue.length + ' Tamu Siap Dikirim'"></span>
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-stone-500">Nomor Pengirim (WhatsApp Anda):</span>
                    <span class="font-bold text-emerald-800 font-mono" x-text="wahaMeInfo?.id ? '+' + wahaMeInfo.id.split('@')[0] : 'Aktif'"></span>
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-stone-500">Jeda Antar Pesan (Anti-Spam):</span>
                    <span class="font-bold text-stone-900" x-text="sendDelaySeconds + ' Detik per Pesan'"></span>
                </div>
            </div>

            {{-- Terms & Agreement Checkbox Box --}}
            <div class="p-3.5 bg-amber-50/60 rounded-2xl border border-amber-200/80 text-xs text-amber-950 space-y-2.5">
                <div class="flex items-center gap-1.5 font-bold text-amber-900">
                    <span>🛡️</span>
                    <span>Persetujuan & Penafian Tanggung Jawab:</span>
                </div>
                <p class="text-[11px] text-amber-900/90 leading-relaxed">
                    Pesan akan dikirim langsung dari akun WhatsApp pribadi Anda. Untuk menjaga keamanan akun dari pembatasan/blokir oleh WhatsApp, pastikan Anda telah membaca <strong>Tips Anti-Banned</strong> dan tidak melakukan spam agresif.
                </p>
                <label class="flex items-start gap-2.5 pt-1.5 cursor-pointer select-none border-t border-amber-200/60">
                    <input type="checkbox"
                           x-model="agreedToTerms"
                           class="mt-0.5 h-4 w-4 rounded text-emerald-600 focus:ring-emerald-500 border-stone-300 cursor-pointer shrink-0">
                    <span class="text-[11px] text-stone-800 font-medium leading-normal">
                        Saya memahami jaminan privasi dan menyetujui bahwa pengiriman broadcast ini dilakukan atas kesadaran saya pribadi, serta risiko penangguhan/blokir akun oleh WhatsApp berada di luar tanggung jawab TemanHidup.
                    </span>
                </label>
            </div>

            {{-- Actions --}}
            <div class="flex flex-col sm:flex-row items-center gap-2.5 pt-5 mt-4 border-t border-stone-100">
                <button type="button"
                        @click="confirmAndStartDispatch()"
                        :disabled="!agreedToTerms"
                        class="w-full sm:flex-1 py-3 px-4 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-xs font-bold transition-all shadow-xs flex items-center justify-center gap-2 cursor-pointer disabled:opacity-40 disabled:cursor-not-allowed">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                    </svg>
                    <span>Ya, Mulai Pengiriman Sekarang</span>
                </button>
                <button type="button"
                        @click="showConfirmModal = false"
                        class="w-full sm:w-auto py-3 px-5 bg-stone-100 hover:bg-stone-200 text-stone-700 rounded-xl text-xs font-semibold transition-colors cursor-pointer">
                    Batal
                </button>
            </div>

        </div>
    </div>

    {{-- Broadcast Completion Modal Popup --}}
    <div x-show="showCompletionModal"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="fixed inset-0 z-50 overflow-y-auto flex items-center justify-center p-4 bg-stone-900/60 backdrop-blur-xs"
         style="display: none;">
        <div class="bg-white rounded-3xl max-w-md w-full p-6 sm:p-8 text-center shadow-2xl border border-stone-200 relative overflow-hidden"
             @click.outside="showCompletionModal = false">
            
            {{-- Top Decorative Glow --}}
            <div class="absolute -top-10 inset-x-0 h-24 bg-gradient-to-b from-emerald-100/70 to-transparent pointer-events-none"></div>

            <div class="w-16 h-16 rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center mx-auto mb-3.5 text-3xl shadow-inner animate-bounce">
                🎉
            </div>

            <h3 class="text-xl font-bold text-stone-900">Broadcast WhatsApp Selesai!</h3>
            <p class="text-xs text-stone-500 mt-1 max-w-xs mx-auto">
                Seluruh pesan undangan personal dalam sesi ini telah selesai diproses oleh server.
            </p>

            {{-- Summary Stats Pills --}}
            <div class="grid grid-cols-3 gap-2 my-5 p-3 bg-stone-50 rounded-2xl border border-stone-200/80 text-xs">
                <div class="p-2.5 bg-white rounded-xl border border-stone-200/80 shadow-2xs">
                    <span class="text-[10px] text-stone-400 font-semibold block uppercase">Target</span>
                    <strong class="text-stone-900 text-base font-bold font-mono" x-text="autoTotalTarget">0</strong>
                </div>
                <div class="p-2.5 bg-emerald-50 rounded-xl border border-emerald-200/80 shadow-2xs">
                    <span class="text-[10px] text-emerald-700 font-semibold block uppercase">✓ Berhasil</span>
                    <strong class="text-emerald-800 text-base font-bold font-mono" x-text="autoSentCount">0</strong>
                </div>
                <div class="p-2.5 bg-red-50 rounded-xl border border-red-200/80 shadow-2xs">
                    <span class="text-[10px] text-red-600 font-semibold block uppercase">✕ Gagal</span>
                    <strong class="text-red-700 text-base font-bold font-mono" x-text="autoFailedCount">0</strong>
                </div>
            </div>

            <div class="flex flex-col sm:flex-row items-center gap-2.5">
                <a href="{{ route('couple.guests.index', $couple) }}"
                   class="w-full py-3 px-4 bg-stone-900 hover:bg-stone-800 text-white rounded-xl text-xs font-semibold transition-colors shadow-xs">
                    👥 Lihat Daftar Tamu
                </a>
                <button type="button"
                        @click="showCompletionModal = false"
                        class="w-full py-3 px-4 bg-stone-100 hover:bg-stone-200 text-stone-700 rounded-xl text-xs font-medium transition-colors cursor-pointer">
                    Tutup
                </button>
            </div>
        </div>
    </div>

    {{-- Floating Sticky Toast Notification --}}
    <div x-show="toast.show"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0 -translate-y-4"
         x-transition:enter-end="opacity-100 translate-y-0"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100 translate-y-0"
         x-transition:leave-end="opacity-0 -translate-y-4"
         class="fixed top-6 right-6 z-50 max-w-sm bg-stone-900 text-white p-4 rounded-2xl shadow-2xl border border-stone-700 flex items-center gap-3 pointer-events-auto"
         style="display: none;">
        <span class="text-2xl" x-text="toast.icon || '🎉'"></span>
        <div class="flex-1 text-xs">
            <p class="font-bold text-white" x-text="toast.title"></p>
            <p class="text-stone-400 mt-0.5" x-text="toast.message"></p>
        </div>
        <button type="button" @click="toast.show = false" class="text-stone-400 hover:text-white p-1">✕</button>
    </div>

</div>

@push('scripts')
<script>
function whatsappBlasterApp() {
    return {
        blasterMode: 'auto', // 'auto' (WAHA) or 'manual' (wa.me)
        queue: @js($queueData),
        currentIndex: 0,
        sessionSentCount: 0,
        isProcessing: false,
        isFinished: false,
        copyButtonText: 'Salin Teks Pesan',

        // WAHA State
        wahaStatus: 'STOPPED',
        wahaMeInfo: null,
        wahaQr: null,
        showQrBox: false,
        showSafetyTips: false,
        wahaLoading: false,
        wahaChecking: true,
        wahaPollInterval: null,

        // Auto Dispatcher State
        sendDelaySeconds: 3,
        isAutoRunning: false,
        isAutoPaused: false,
        autoQueue: [],
        autoTotalTarget: 0,
        autoProcessedCount: 0,
        autoSentCount: 0,
        autoFailedCount: 0,
        showConfirmModal: false,
        agreedToTerms: false,
        showCompletionModal: false,
        logs: [],

        // Toast State
        toast: {
            show: false,
            title: '',
            message: '',
            icon: '🎉'
        },

        init() {
            this.autoQueue = this.queue.filter(g => !g.is_sent && g.phone && g.phone.trim() !== '');
            this.autoTotalTarget = this.autoQueue.length;
            this.checkWahaStatus();
        },

        showToastNotification(title, message, icon = '🎉') {
            this.toast = { show: true, title, message, icon };
            setTimeout(() => {
                this.toast.show = false;
            }, 5000);
        },

        formatQrData(qrPayload) {
            if (!qrPayload) return null;
            if (typeof qrPayload === 'string') {
                if (qrPayload.startsWith('data:image/') || qrPayload.startsWith('http')) {
                    return qrPayload;
                }
                return 'data:image/png;base64,' + qrPayload;
            }
            return null;
        },

        get autoPercent() {
            if (this.autoTotalTarget === 0) return 0;
            return Math.min(100, Math.round((this.autoProcessedCount / this.autoTotalTarget) * 100));
        },

        get currentGuest() {
            if (this.queue.length === 0 || this.currentIndex >= this.queue.length) {
                return null;
            }
            return this.queue[this.currentIndex];
        },

        getInitials(name) {
            if (!name) return '??';
            return name.split(' ').map(n => n[0]).slice(0, 2).join('').toUpperCase();
        },

        addLog(text, type = 'info') {
            const time = new Date().toLocaleTimeString('id-ID', { hour12: false });
            this.logs.unshift({ time: `[${time}]`, text, type });
        },

        /* WAHA Gateway Methods */
        async checkWahaStatus() {
            this.wahaChecking = true;
            try {
                const res = await fetch(`{{ route('couple.whatsapp-blaster.waha.status', $couple) }}`, {
                    headers: { 'Accept': 'application/json' }
                });
                if (res.ok) {
                    const data = await res.json();
                    this.wahaStatus = data.status || 'STOPPED';
                    this.wahaMeInfo = data.me || null;
                    if (data.qr) {
                        this.wahaQr = this.formatQrData(data.qr);
                    }
                }
            } catch (err) {
                console.error('WAHA status error:', err);
            } finally {
                this.wahaChecking = false;
            }
        },

        async startWahaSession() {
            this.wahaLoading = true;
            this.showQrBox = true;
            try {
                const res = await fetch(`{{ route('couple.whatsapp-blaster.waha.start', $couple) }}`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    }
                });

                if (res.ok) {
                    const data = await res.json();
                    this.wahaStatus = data.status || 'SCAN_QR_CODE';
                    this.wahaMeInfo = data.me || null;
                    this.wahaQr = this.formatQrData(data.qr);

                    if (this.wahaStatus !== 'WORKING') {
                        this.startQrPolling();
                    } else {
                        this.showQrBox = false;
                    }
                }
            } catch (err) {
                console.error('Failed to start WAHA session:', err);
            } finally {
                this.wahaLoading = false;
            }
        },

        startQrPolling() {
            if (this.wahaPollInterval) clearInterval(this.wahaPollInterval);
            this.wahaPollInterval = setInterval(async () => {
                try {
                    const res = await fetch(`{{ route('couple.whatsapp-blaster.waha.status', $couple) }}`, {
                        headers: { 'Accept': 'application/json' }
                    });
                    if (res.ok) {
                        const data = await res.json();
                        this.wahaStatus = data.status;
                        this.wahaMeInfo = data.me;
                        if (data.qr) this.wahaQr = this.formatQrData(data.qr);

                        if (this.wahaStatus === 'WORKING') {
                            clearInterval(this.wahaPollInterval);
                            this.wahaPollInterval = null;
                            this.showQrBox = false;
                            this.addLog('WhatsApp berhasil terhubung! Siap melakukan pengiriman broadcast.', 'success');
                            this.showToastNotification('WhatsApp Terhubung!', 'Perangkat siap digunakan untuk broadcast otomatis.', '🟢');
                        }
                    }
                } catch (e) {
                    console.error('Poll error:', e);
                }
            }, 3000);
        },

        async logoutWaha() {
            if (!confirm('Putuskan koneksi nomor WhatsApp Anda dari server?')) return;
            this.wahaLoading = true;
            try {
                const res = await fetch(`{{ route('couple.whatsapp-blaster.waha.logout', $couple) }}`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    }
                });
                if (res.ok) {
                    this.wahaStatus = 'STOPPED';
                    this.wahaMeInfo = null;
                    this.wahaQr = null;
                    this.showQrBox = false;
                    if (this.wahaPollInterval) clearInterval(this.wahaPollInterval);
                    this.addLog('Sesi WhatsApp berhasil diputuskan.', 'info');
                }
            } catch (err) {
                console.error('Logout error:', err);
            } finally {
                this.wahaLoading = false;
            }
        },

        /* Pre-Dispatch Confirmation Modal Methods */
        openDispatchModal() {
            if (this.wahaStatus !== 'WORKING') {
                alert('Silakan hubungkan nomor WhatsApp Anda terlebih dahulu dengan scan QR Code.');
                return;
            }

            if (this.autoQueue.length === 0) {
                alert('Semua tamu pada antrean ini sudah terkirim.');
                return;
            }

            this.agreedToTerms = false;
            this.showConfirmModal = true;
        },

        confirmAndStartDispatch() {
            if (!this.agreedToTerms) return;
            this.showConfirmModal = false;
            this.startAutoDispatch();
        },

        /* Auto Dispatcher Queue Loop */
        async startAutoDispatch() {
            if (this.wahaStatus !== 'WORKING') {
                alert('Silakan hubungkan nomor WhatsApp Anda terlebih dahulu dengan scan QR Code.');
                return;
            }

            if (this.autoQueue.length === 0) {
                alert('Semua tamu pada antrean ini sudah terkirim.');
                return;
            }

            this.isAutoRunning = true;
            this.isAutoPaused = false;
            this.showCompletionModal = false;
            this.addLog(`Memulai pengiriman otomatis ke ${this.autoQueue.length} tamu (Jeda: ${this.sendDelaySeconds} detik)...`, 'info');

            while (this.isAutoRunning && this.autoQueue.length > 0) {
                if (this.isAutoPaused) {
                    break;
                }

                const guest = this.autoQueue[0];
                this.addLog(`Mengirim ke ${guest.name} (${guest.phone})...`, 'info');

                try {
                    const sendEndpoint = `{{ route('couple.whatsapp-blaster.waha.send', ['couple' => $couple, 'guest' => ':guest_id']) }}`.replace(':guest_id', guest.id);
                    const res = await fetch(sendEndpoint, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Accept': 'application/json'
                        }
                    });

                    if (res.ok) {
                        const data = await res.json();
                        if (data.success) {
                            guest.is_sent = true;
                            this.autoSentCount++;
                            this.addLog(`✓ Berhasil terkirim ke ${guest.name}!`, 'success');

                            // Find and update item in general queue
                            const queueItem = this.queue.find(q => q.id === guest.id);
                            if (queueItem) queueItem.is_sent = true;

                            // Update header counters
                            const sentEl = document.getElementById('stat-total-sent');
                            const unsentEl = document.getElementById('stat-total-unsent');
                            const queueCountEl = document.getElementById('stat-queue-count');
                            if (sentEl && data.total_sent !== undefined) sentEl.textContent = data.total_sent;
                            if (unsentEl && data.total_unsent !== undefined) unsentEl.textContent = data.total_unsent;
                            if (queueCountEl) queueCountEl.textContent = Math.max(0, parseInt(queueCountEl.textContent || '0') - 1);
                        } else {
                            this.autoFailedCount++;
                            this.addLog(`✕ Gagal mengirim ke ${guest.name}: ${data.message || data.error || 'Respons tidak valid'}`, 'error');
                        }
                    } else {
                        const errData = await res.json().catch(() => null);
                        this.autoFailedCount++;
                        this.addLog(`✕ Gagal mengirim ke ${guest.name}: ${errData?.message || errData?.error || 'Server Timeout / Error'}`, 'error');
                    }
                } catch (err) {
                    this.autoFailedCount++;
                    this.addLog(`✕ Gagal koneksi saat mengirim ke ${guest.name}: ${err.message || 'Network timeout'}`, 'error');
                }

                this.autoProcessedCount++;
                this.autoQueue.shift(); // Remove from queue

                // Delay between dispatches to avoid spamming
                if (this.autoQueue.length > 0 && this.isAutoRunning && !this.isAutoPaused) {
                    await new Promise(resolve => setTimeout(resolve, this.sendDelaySeconds * 1000));
                }
            }

            if (this.autoQueue.length === 0) {
                this.isAutoRunning = false;
                this.addLog(`🎉 Pengiriman broadcast selesai! Total terkirim: ${this.autoSentCount}, Gagal: ${this.autoFailedCount}`, 'success');
                
                // Show completion popup modal & toast
                this.showCompletionModal = true;
                this.showToastNotification('🎉 Broadcast WhatsApp Selesai!', `Total ${this.autoSentCount} pesan berhasil dikirim ke nomor tamu.`, '🎉');
            }
        },

        pauseAutoDispatch() {
            this.isAutoPaused = true;
            this.isAutoRunning = false;
            this.addLog('Pengiriman dijeda sementara oleh pengguna.', 'warning');
        },

        resumeAutoDispatch() {
            this.startAutoDispatch();
        },

        stopAutoDispatch() {
            this.isAutoRunning = false;
            this.isAutoPaused = false;
            this.addLog('Pengiriman dihentikan.', 'error');
        },

        /* Manual Browser Dispatcher Methods */
        jumpTo(index) {
            if (index >= 0 && index < this.queue.length) {
                this.currentIndex = index;
                this.isFinished = false;
            }
        },

        nextGuest() {
            if (this.currentIndex < this.queue.length - 1) {
                this.currentIndex++;
            } else {
                this.isFinished = true;
            }
        },

        prevGuest() {
            if (this.currentIndex > 0) {
                this.currentIndex--;
                this.isFinished = false;
            }
        },

        skipNext() {
            this.nextGuest();
        },

        resetQueue() {
            this.currentIndex = 0;
            this.isFinished = false;
        },

        async sendAndNext() {
            const guest = this.currentGuest;
            if (!guest) return;

            window.open(guest.whatsapp_link, '_blank');
            await this.markGuestAsSent(guest);
            this.nextGuest();
        },

        async markSentAndNext() {
            const guest = this.currentGuest;
            if (!guest) return;

            await this.markGuestAsSent(guest);
            this.nextGuest();
        },

        async markGuestAsSent(guest) {
            this.isProcessing = true;
            try {
                const response = await fetch(`{{ route('couple.whatsapp-blaster.mark-sent', ['couple' => $couple, 'guest' => ':guest_id']) }}`.replace(':guest_id', guest.id), {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    }
                });

                if (response.ok) {
                    const data = await response.json();
                    guest.is_sent = true;
                    this.sessionSentCount++;

                    const sentEl = document.getElementById('stat-total-sent');
                    const unsentEl = document.getElementById('stat-total-unsent');
                    if (sentEl && data.total_sent !== undefined) sentEl.textContent = data.total_sent;
                    if (unsentEl && data.total_unsent !== undefined) unsentEl.textContent = data.total_unsent;
                }
            } catch (err) {
                console.error('Failed to mark guest as sent:', err);
            } finally {
                this.isProcessing = false;
            }
        },

        copyCurrentMessage() {
            if (!this.currentGuest) return;
            navigator.clipboard.writeText(this.currentGuest.whatsapp_message).then(() => {
                this.copyButtonText = '✓ Pesan Disalin!';
                setTimeout(() => {
                    this.copyButtonText = 'Salin Teks Pesan';
                }, 2000);
            });
        }
    };
}
</script>
@endpush

@endsection
