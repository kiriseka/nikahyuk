@extends('couple.layouts.dashboard')
@section('title', 'Konten & Fitur Undangan')

@section('dashboard-content')

<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6 sm:mb-8">
    <div>
        <h1 class="text-2xl sm:text-3xl font-light text-stone-900" style="font-family: 'Cormorant Garamond', serif; font-weight: 600;">
            Konten &amp; Fitur Undangan
        </h1>
        <p class="text-xs sm:text-sm text-stone-500 mt-0.5">
            Sesuaikan cerita cinta, musik latar, serta aktifkan atau nonaktifkan bagian undangan sesuai kebutuhan Anda.
        </p>
    </div>

    <div class="flex items-center gap-2">
        <a href="{{ route('invite.show', $couple) }}" target="_blank"
           class="px-4 py-2.5 bg-white border border-stone-200 text-stone-700 rounded-xl text-xs font-semibold hover:bg-stone-50 transition-colors flex items-center gap-1.5 shadow-xs">
            <span>Lihat Hasil Undangan</span>
            <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5 opacity-60" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
            </svg>
        </a>
    </div>
</div>

{{-- 1. Assigned Template Notice (Admin Managed) --}}
<div class="bg-gradient-to-r from-stone-900 to-stone-800 text-white rounded-2xl p-5 sm:p-6 mb-6 shadow-sm flex flex-col sm:flex-row sm:items-center justify-between gap-4">
    <div class="flex items-start gap-4">
        <div class="p-3 bg-white/10 rounded-xl shrink-0 text-amber-300">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343M11 7.343l1.657-1.657a2 2 0 012.828 0l2.829 2.829a2 2 0 010 2.828l-8.486 8.485M7 17h.01"/>
            </svg>
        </div>
        <div>
            <div class="flex items-center gap-2">
                <span class="text-xs uppercase font-bold tracking-wider text-amber-300">Tema Desain Aktif</span>
                <span class="px-2 py-0.5 text-[10px] font-semibold bg-white/15 rounded-full text-stone-200">Dikelola Admin</span>
            </div>
            <h2 class="text-xl font-light text-white mt-1" style="font-family: 'Cormorant Garamond', serif; font-weight: 600;">
                {{ $couple->template?->name ?? 'Default Elegant' }}
            </h2>
            <p class="text-xs text-stone-300 mt-1 max-w-xl">
                {{ $couple->template?->description ?? 'Tema undangan visual terpilih untuk pernikahan Anda.' }}
            </p>
        </div>
    </div>
    <div class="text-xs text-stone-400 sm:text-right bg-white/5 sm:bg-transparent p-3 sm:p-0 rounded-xl">
        <p class="text-[11px] text-stone-300">Ingin mengganti gaya desain tema?</p>
        <p class="text-[11px] text-amber-200/80 mt-0.5">Silakan hubungi Admin NikahYuk.</p>
    </div>
</div>

<form method="POST" action="{{ route('couple.invitation-settings.update', $couple) }}" class="space-y-6">
    @csrf
    @method('PUT')

    {{-- 2. Modular Sections Configuration --}}
    <div class="bg-white rounded-2xl p-5 sm:p-6 border border-stone-200/80 shadow-xs">
        <div class="mb-5 pb-4 border-b border-stone-100 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
            <div>
                <h2 class="text-base font-semibold text-stone-900">Bagian &amp; Fitur Undangan (Modul)</h2>
                <p class="text-xs text-stone-500 mt-0.5">
                    Aktifkan atau nonaktifkan bagian yang ingin ditampilkan pada halaman undangan tamu.
                </p>
            </div>
            <span class="text-xs font-medium text-emerald-700 bg-emerald-50 border border-emerald-200 px-3 py-1 rounded-full self-start sm:self-auto">
                ✓ Modul Fleksibel
            </span>
        </div>

        @php
            $sectionMeta = [
                'story' => [
                    'icon' => 'M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z',
                    'desc' => 'Tampilkan kisah cinta dan perjalanan menuju pernikahan.',
                ],
                'countdown' => [
                    'icon' => 'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z',
                    'desc' => 'Hitung mundur hari bahagia menuju waktu akad / resepsi.',
                ],
                'events' => [
                    'icon' => 'M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z',
                    'desc' => 'Jadwal akad nikah, resepsi, dan acara lainnya.',
                ],
                'location' => [
                    'icon' => 'M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z',
                    'desc' => 'Peta interaktif dan tombol penunjuk arah Google Maps.',
                ],
                'gallery' => [
                    'icon' => 'M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z',
                    'desc' => 'Koleksi foto prewedding atau momen kenangan.',
                ],
                'gift' => [
                    'icon' => 'M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z',
                    'desc' => 'Nomor rekening dan amplop digital untuk tanda kasih.',
                ],
                'rsvp' => [
                    'icon' => 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z',
                    'desc' => 'Formulir konfirmasi kehadiran tamu secara langsung.',
                ],
                'guestbook' => [
                    'icon' => 'M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z',
                    'desc' => 'Kolom ucapan selamat dan doa restu dari tamu undangan.',
                ],
                'music' => [
                    'icon' => 'M9 19V6l12-3v13M9 19c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zm12-3c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zM9 10l12-3',
                    'desc' => 'Pemutar lagu latar otomatis saat undangan dibuka.',
                ],
            ];
        @endphp

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            @foreach($availableSections as $key => $section)
            @php
                $isAllowed = $currentConfig[$key]['allowed'] ?? true;
                $isEnabled = $isAllowed && ($currentConfig[$key]['enabled'] ?? $section['enabled']);
                $title = $currentConfig[$key]['title'] ?? $section['title'];
                $meta = $sectionMeta[$key] ?? ['icon' => 'M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z', 'desc' => 'Bagian modul undangan.'];
            @endphp
            <div class="p-4 rounded-xl border {{ $isAllowed ? 'border-stone-200/80 bg-stone-50/50 hover:bg-white hover:border-stone-300' : 'border-stone-200/50 bg-stone-100/60 opacity-80' }} transition-all flex flex-col justify-between"
                 x-data="{ enabled: {{ $isEnabled ? 'true' : 'false' }} }">
                
                <div>
                    <div class="flex items-center justify-between gap-3 mb-2">
                        <div class="flex items-center gap-2.5">
                            <div class="p-2 rounded-lg {{ $isAllowed ? 'bg-stone-100 text-stone-700' : 'bg-stone-200 text-stone-400' }}">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="{{ $meta['icon'] }}"/>
                                </svg>
                            </div>
                            <div>
                                <span class="text-xs font-bold text-stone-800 uppercase tracking-wide block">{{ $section['title'] }}</span>
                                @if(!$isAllowed)
                                <span class="text-[9px] font-semibold text-rose-600 bg-rose-50 px-1.5 py-0.5 rounded">Terkunci (Admin)</span>
                                @endif
                            </div>
                        </div>

                        {{-- Toggle Switch --}}
                        @if($isAllowed)
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input type="hidden" name="sections[{{ $key }}]" value="0">
                            <input type="checkbox" name="sections[{{ $key }}]" value="1"
                                   x-model="enabled"
                                   class="sr-only peer">
                            <div class="w-9 h-5 bg-stone-300 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-stone-300 after:border after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-stone-900"></div>
                        </label>
                        @else
                        <span class="text-[10px] text-stone-400 font-medium">Nonaktif</span>
                        @endif
                    </div>

                    <p class="text-[11px] text-stone-500 leading-relaxed mb-3">
                        {{ $meta['desc'] }}
                    </p>
                </div>

                <div class="pt-2 border-t border-stone-200/60">
                    <label class="block text-[10px] uppercase font-semibold text-stone-400 mb-1">Judul Bagian:</label>
                    <input type="text" name="section_titles[{{ $key }}]"
                           value="{{ old('section_titles.'.$key, $title) }}"
                           placeholder="{{ $section['title'] }}"
                           {{ $isAllowed ? '' : 'disabled' }}
                           class="w-full text-xs bg-white border border-stone-200 rounded-lg px-2.5 py-1.5 focus:border-stone-900 focus:outline-none disabled:bg-stone-100 disabled:text-stone-400">
                </div>
            </div>
            @endforeach
        </div>
    </div>

    {{-- 3. Love Story Editor --}}
    @php
        $storyAllowed = $couple->isSectionAllowed('story');
    @endphp
    <div class="bg-white rounded-2xl p-5 sm:p-6 border border-stone-200/80 shadow-xs" id="story-section">
        <div class="mb-4 flex items-center justify-between">
            <div>
                <h2 class="text-base font-semibold text-stone-900">Cerita Cinta (Love Story)</h2>
                <p class="text-xs text-stone-500 mt-0.5">
                    Tuliskan kisah awal perjumpaan, momen berkesan, hingga keputusan untuk melangkah ke pelaminan.
                </p>
            </div>
            @if(!$storyAllowed)
            <span class="px-2.5 py-1 text-[11px] font-semibold bg-rose-50 border border-rose-200 text-rose-700 rounded-lg">
                🔒 Dinonaktifkan Admin
            </span>
            @endif
        </div>

        @if(!$storyAllowed)
        <div class="p-3 bg-stone-50 rounded-xl border border-stone-200/80 text-xs text-stone-500 mb-3">
            <p>Fitur <strong>Cerita Cinta</strong> saat ini dinonaktifkan oleh Administrator untuk paket akun Anda. Hubungi admin NikahYuk jika ingin mengaktifkan fitur ini.</p>
        </div>
        @endif

        <div x-data="{ count: {{ strlen($couple->story ?? '') }} }">
            <textarea name="story" rows="6"
                      {{ $storyAllowed ? '' : 'disabled' }}
                      x-on:input="count = $event.target.value.length"
                      placeholder="Contoh: Pertemuan pertama kami berawal di tahun 2020 saat menghadiri sebuah seminar... Seiring berjalannya waktu, kami menyadari bahwa kami saling melengkapi..."
                      class="w-full text-xs sm:text-sm text-stone-800 bg-stone-50/50 border border-stone-200 rounded-xl p-4 focus:bg-white focus:border-stone-900 focus:outline-none transition-colors leading-relaxed disabled:bg-stone-100 disabled:text-stone-400">{{ old('story', $couple->story) }}</textarea>

            <div class="flex items-center justify-between text-[11px] text-stone-400 mt-1.5 px-1">
                <span>💡 Bagian ini hanya muncul di undangan jika diizinkan oleh Admin dan Anda mengaktifkannya.</span>
                <span><span x-text="count"></span> / 5000 karakter</span>
            </div>
            @error('story')
                <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
            @enderror
        </div>
    </div>

    {{-- 4. Music & Venue Details --}}
    @php
        $musicAllowed = $couple->isSectionAllowed('music');
    @endphp
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        {{-- Background Music --}}
        <div class="bg-white rounded-2xl p-5 sm:p-6 border border-stone-200/80 shadow-xs">
            <div class="mb-4 flex items-center justify-between">
                <div>
                    <h2 class="text-base font-semibold text-stone-900">Musik Latar (Background Song)</h2>
                    <p class="text-xs text-stone-500 mt-0.5">
                        Masukkan URL file audio langsung (format MP3).
                    </p>
                </div>
                @if(!$musicAllowed)
                <span class="px-2 py-0.5 text-[10px] font-semibold bg-rose-50 text-rose-700 rounded">
                    🔒 Terkunci
                </span>
                @endif
            </div>

            <div class="space-y-3">
                <div>
                    <label class="block text-xs font-semibold text-stone-700 mb-1">URL Audio MP3</label>
                    <input type="url" name="music_url"
                           value="{{ old('music_url', $couple->music_url) }}"
                           {{ $musicAllowed ? '' : 'disabled' }}
                           placeholder="https://example.com/audio/wedding-song.mp3"
                           class="w-full text-xs bg-stone-50/50 border border-stone-200 rounded-xl px-3.5 py-2.5 focus:bg-white focus:border-stone-900 focus:outline-none font-mono disabled:bg-stone-100 disabled:text-stone-400">
                    @error('music_url')
                        <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                @if($couple->music_url && $musicAllowed)
                <div class="p-3 bg-stone-50 rounded-xl border border-stone-200/60">
                    <p class="text-[11px] font-semibold text-stone-600 mb-1.5">Pratinjau Audio Saat Ini:</p>
                    <audio controls class="w-full h-8">
                        <source src="{{ $couple->music_url }}" type="audio/mpeg">
                        Browser Anda tidak mendukung tag audio.
                    </audio>
                </div>
                @endif
            </div>
        </div>

        {{-- Venue & Maps Coordinates --}}
        <div class="bg-white rounded-2xl p-5 sm:p-6 border border-stone-200/80 shadow-xs">
            <div class="mb-4">
                <h2 class="text-base font-semibold text-stone-900">Lokasi Utama &amp; Koordinat Peta</h2>
                <p class="text-xs text-stone-500 mt-0.5">
                    Nama gedung dan koordinat GPS untuk integrasi peta lokasi.
                </p>
            </div>

            <div class="space-y-3">
                <div>
                    <label class="block text-xs font-semibold text-stone-700 mb-1">Nama Tempat / Gedung</label>
                    <input type="text" name="venue_name"
                           value="{{ old('venue_name', $couple->venue_name) }}"
                           placeholder="Contoh: Grand Ballroom Hotel Mulia"
                           class="w-full text-xs bg-stone-50/50 border border-stone-200 rounded-xl px-3.5 py-2.5 focus:bg-white focus:border-stone-900 focus:outline-none">
                    @error('venue_name')
                        <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-xs font-semibold text-stone-700 mb-1">Alamat Lengkap</label>
                    <input type="text" name="venue_address"
                           value="{{ old('venue_address', $couple->venue_address) }}"
                           placeholder="Jl. Asia Afrika Senayan, Gelora, Jakarta Pusat"
                           class="w-full text-xs bg-stone-50/50 border border-stone-200 rounded-xl px-3.5 py-2.5 focus:bg-white focus:border-stone-900 focus:outline-none">
                    @error('venue_address')
                        <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-[11px] font-semibold text-stone-600 mb-1">Latitude</label>
                        <input type="number" step="any" name="venue_lat"
                               value="{{ old('venue_lat', $couple->venue_lat) }}"
                               placeholder="-6.2195"
                               class="w-full text-xs bg-stone-50/50 border border-stone-200 rounded-xl px-3 py-2 focus:bg-white focus:border-stone-900 focus:outline-none font-mono">
                        @error('venue_lat')
                            <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label class="block text-[11px] font-semibold text-stone-600 mb-1">Longitude</label>
                        <input type="number" step="any" name="venue_lng"
                               value="{{ old('venue_lng', $couple->venue_lng) }}"
                               placeholder="106.8000"
                               class="w-full text-xs bg-stone-50/50 border border-stone-200 rounded-xl px-3 py-2 focus:bg-white focus:border-stone-900 focus:outline-none font-mono">
                        @error('venue_lng')
                            <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Submit Actions --}}
    <div class="pt-4 flex flex-col sm:flex-row items-center justify-between gap-4">
        <a href="{{ route('invite.show', $couple) }}" target="_blank"
           class="text-xs text-stone-600 hover:text-stone-900 underline font-medium order-2 sm:order-1">
            Lihat hasil tampilan undangan saat ini ↗
        </a>

        <button type="submit" id="save-settings"
                class="w-full sm:w-auto px-8 py-3 bg-stone-900 text-white text-xs font-semibold uppercase tracking-wider rounded-xl hover:bg-stone-800 transition-colors shadow-xs order-1 sm:order-2">
            Simpan Pengaturan Undangan
        </button>
    </div>
</form>

@endsection
