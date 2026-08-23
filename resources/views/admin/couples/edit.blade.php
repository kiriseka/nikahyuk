@extends('admin.layouts.app')

@section('title', 'Edit Pasangan: ' . $couple->bride_name . ' & ' . $couple->groom_name)
@section('page-title', 'Edit Pasangan')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">

    {{-- Breadcrumb & Back --}}
    <div class="flex items-center justify-between">
        <a href="{{ route('admin.couples.index') }}" class="inline-flex items-center gap-1 text-xs text-stone-500 hover:text-stone-800 transition-colors">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            <span>Kembali ke Daftar Pasangan</span>
        </a>

        <div class="flex items-center gap-2">
            <a href="{{ route('invite.show', $couple) }}" target="_blank" class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-medium text-stone-700 bg-white border border-stone-200 rounded-lg hover:bg-stone-50 transition-colors">
                <span>Lihat Undangan</span>
                <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5 opacity-60" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                </svg>
            </a>

            <form method="POST" action="{{ route('admin.couples.impersonate', $couple) }}">
                @csrf
                <button type="submit" class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-semibold text-amber-900 bg-amber-100 hover:bg-amber-200/80 border border-amber-300/60 rounded-lg transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/>
                    </svg>
                    <span>Masuk sebagai Pasangan</span>
                </button>
            </form>
        </div>
    </div>

    {{-- Card Container --}}
    <div class="bg-white border border-stone-200/80 rounded-2xl p-6 sm:p-8 shadow-xs">
        <div class="mb-6 pb-6 border-b border-stone-100 flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-light text-stone-900" style="font-family: 'Cormorant Garamond', serif;">
                    Edit Data Pasangan
                </h1>
                <p class="text-xs text-stone-500 mt-1">
                    Ubah informasi akun login, status aktivasi, paket, dan masa berlaku langganan.
                </p>
            </div>
            <span class="px-3 py-1 text-xs font-semibold rounded-full uppercase tracking-wider {{ $couple->is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-rose-100 text-rose-800' }}">
                {{ $couple->is_active ? 'Status: Aktif' : 'Status: Nonaktif' }}
            </span>
        </div>

        @if ($errors->any())
        <div class="mb-6 bg-rose-50 border border-rose-200 text-rose-800 px-4 py-3 rounded-xl text-xs space-y-1">
            <p class="font-semibold">Mohon perbaiki kesalahan berikut:</p>
            <ul class="list-disc list-inside space-y-0.5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <form method="POST" action="{{ route('admin.couples.update', $couple) }}" class="space-y-6">
            @csrf
            @method('PUT')

            {{-- Section: Data Akun User --}}
            <div class="space-y-4">
                <h3 class="text-xs font-semibold uppercase tracking-wider text-amber-800/80 bg-amber-50/60 px-3 py-1.5 rounded-lg border border-amber-200/40">
                    1. Informasi Akun User
                </h3>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="name" class="block text-xs font-medium text-stone-700 mb-1">Nama Pemilik Akun *</label>
                        <input type="text"
                               id="name"
                               name="name"
                               value="{{ old('name', $couple->user?->name) }}"
                               required
                               class="w-full px-3.5 py-2 text-xs rounded-xl bg-stone-50 border border-stone-200 text-stone-800 focus:outline-none focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500">
                    </div>

                    <div>
                        <label for="email" class="block text-xs font-medium text-stone-700 mb-1">Alamat Email *</label>
                        <input type="email"
                               id="email"
                               name="email"
                               value="{{ old('email', $couple->user?->email) }}"
                               required
                               class="w-full px-3.5 py-2 text-xs rounded-xl bg-stone-50 border border-stone-200 text-stone-800 focus:outline-none focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500">
                    </div>

                    <div class="sm:col-span-2">
                        <label for="password" class="block text-xs font-medium text-stone-700 mb-1">Ubah Password (Kosongkan jika tidak diubah)</label>
                        <input type="password"
                               id="password"
                               name="password"
                               placeholder="Masukkan password baru..."
                               class="w-full px-3.5 py-2 text-xs rounded-xl bg-stone-50 border border-stone-200 text-stone-800 focus:outline-none focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500">
                    </div>
                </div>
            </div>

            {{-- Section: Data Biodata Mempelai & Undangan --}}
            <div class="space-y-4 pt-4 border-t border-stone-100">
                <h3 class="text-xs font-semibold uppercase tracking-wider text-amber-800/80 bg-amber-50/60 px-3 py-1.5 rounded-lg border border-amber-200/40">
                    2. Biodata & Tautan Undangan
                </h3>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="bride_name" class="block text-xs font-medium text-stone-700 mb-1">Nama Mempelai Wanita *</label>
                        <input type="text"
                               id="bride_name"
                               name="bride_name"
                               value="{{ old('bride_name', $couple->bride_name) }}"
                               required
                               class="w-full px-3.5 py-2 text-xs rounded-xl bg-stone-50 border border-stone-200 text-stone-800 focus:outline-none focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500">
                    </div>

                    <div>
                        <label for="groom_name" class="block text-xs font-medium text-stone-700 mb-1">Nama Mempelai Pria *</label>
                        <input type="text"
                               id="groom_name"
                               name="groom_name"
                               value="{{ old('groom_name', $couple->groom_name) }}"
                               required
                               class="w-full px-3.5 py-2 text-xs rounded-xl bg-stone-50 border border-stone-200 text-stone-800 focus:outline-none focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500">
                    </div>

                    <div>
                        <label for="bride_parents" class="block text-xs font-medium text-stone-700 mb-1">Orang Tua / Keluarga Mempelai Wanita</label>
                        <input type="text"
                               id="bride_parents"
                               name="bride_parents"
                               value="{{ old('bride_parents', $couple->bride_parents) }}"
                               placeholder="Putri dari Bpk. X & Ibu Y"
                               class="w-full px-3.5 py-2 text-xs rounded-xl bg-stone-50 border border-stone-200 text-stone-800 focus:outline-none focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500">
                    </div>

                    <div>
                        <label for="groom_parents" class="block text-xs font-medium text-stone-700 mb-1">Orang Tua / Keluarga Mempelai Pria</label>
                        <input type="text"
                               id="groom_parents"
                               name="groom_parents"
                               value="{{ old('groom_parents', $couple->groom_parents) }}"
                               placeholder="Putra dari Bpk. A & Ibu B"
                               class="w-full px-3.5 py-2 text-xs rounded-xl bg-stone-50 border border-stone-200 text-stone-800 focus:outline-none focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500">
                    </div>

                    <div>
                        <label for="bride_instagram" class="block text-xs font-medium text-stone-700 mb-1">Instagram Mempelai Wanita</label>
                        <input type="text"
                               id="bride_instagram"
                               name="bride_instagram"
                               value="{{ old('bride_instagram', $couple->bride_instagram) }}"
                               placeholder="@anirahayu"
                               class="w-full px-3.5 py-2 text-xs rounded-xl bg-stone-50 border border-stone-200 text-stone-800 focus:outline-none focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500">
                    </div>

                    <div>
                        <label for="groom_instagram" class="block text-xs font-medium text-stone-700 mb-1">Instagram Mempelai Pria</label>
                        <input type="text"
                               id="groom_instagram"
                               name="groom_instagram"
                               value="{{ old('groom_instagram', $couple->groom_instagram) }}"
                               placeholder="@budisantoso"
                               class="w-full px-3.5 py-2 text-xs rounded-xl bg-stone-50 border border-stone-200 text-stone-800 focus:outline-none focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500">
                    </div>

                    <div class="sm:col-span-2">
                        <label for="slug" class="block text-xs font-medium text-stone-700 mb-1">Tautan / URL Slug Undangan *</label>
                        <div class="flex items-center">
                            <span class="px-3 py-2 text-xs bg-stone-100 border border-r-0 border-stone-200 rounded-l-xl text-stone-500 font-mono">
                                {{ url('/') }}/
                            </span>
                            <input type="text"
                                   id="slug"
                                   name="slug"
                                   value="{{ old('slug', $couple->slug) }}"
                                   required
                                   class="w-full px-3.5 py-2 text-xs rounded-r-xl bg-stone-50 border border-stone-200 text-stone-800 font-mono focus:outline-none focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500">
                        </div>
                    </div>

                    <div>
                        <label for="wedding_date" class="block text-xs font-medium text-stone-700 mb-1">Tanggal Pernikahan</label>
                        <input type="date"
                               id="wedding_date"
                               name="wedding_date"
                               value="{{ old('wedding_date', $couple->wedding_date?->format('Y-m-d')) }}"
                               class="w-full px-3.5 py-2 text-xs rounded-xl bg-stone-50 border border-stone-200 text-stone-800 focus:outline-none focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500">
                    </div>

                    <div>
                        <label for="venue_name" class="block text-xs font-medium text-stone-700 mb-1">Nama Gedung / Tempat</label>
                        <input type="text"
                               id="venue_name"
                               name="venue_name"
                               value="{{ old('venue_name', $couple->venue_name) }}"
                               placeholder="Contoh: Gedung Sasana Kriya"
                               class="w-full px-3.5 py-2 text-xs rounded-xl bg-stone-50 border border-stone-200 text-stone-800 focus:outline-none focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500">
                    </div>
                </div>
            </div>

            {{-- Section: Paket & Status Langganan --}}
            <div class="space-y-4 pt-4 border-t border-stone-100">
                <h3 class="text-xs font-semibold uppercase tracking-wider text-amber-800/80 bg-amber-50/60 px-3 py-1.5 rounded-lg border border-amber-200/40">
                    3. Paket, Template, & Masa Berlaku
                </h3>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                    <div>
                        <label for="plan" class="block text-xs font-medium text-stone-700 mb-1">Paket Akun *</label>
                        <select id="plan"
                                name="plan"
                                class="w-full px-3.5 py-2 text-xs rounded-xl bg-stone-50 border border-stone-200 text-stone-800 focus:outline-none focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500">
                            <option value="free" {{ old('plan', $couple->plan) === 'free' ? 'selected' : '' }}>Free Plan</option>
                            <option value="premium" {{ old('plan', $couple->plan) === 'premium' ? 'selected' : '' }}>Premium Plan</option>
                        </select>
                    </div>

                    <div>
                        <label for="template_id" class="block text-xs font-medium text-stone-700 mb-1">Template Aktif *</label>
                        <select id="template_id"
                                name="template_id"
                                class="w-full px-3.5 py-2 text-xs rounded-xl bg-stone-50 border border-stone-200 text-stone-800 focus:outline-none focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500">
                            @foreach($templates as $tmpl)
                            <option value="{{ $tmpl->id }}" {{ old('template_id', $couple->template_id) == $tmpl->id ? 'selected' : '' }}>
                                {{ $tmpl->name }}
                            </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="music_track_id" class="block text-xs font-medium text-stone-700 mb-1">Musik Latar Pustaka</label>
                        <select id="music_track_id"
                                name="music_track_id"
                                class="w-full px-3.5 py-2 text-xs rounded-xl bg-stone-50 border border-stone-200 text-stone-800 focus:outline-none focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500">
                            <option value="">-- Tanpa Lagu / Pasangan Pilih Sendiri --</option>
                            @foreach($musicTracks as $track)
                            <option value="{{ $track->id }}" {{ old('music_track_id', $couple->music_track_id) == $track->id ? 'selected' : '' }}>
                                {{ $track->title }}
                            </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="subscription_expires_at" class="block text-xs font-medium text-stone-700 mb-1">Kedaluwarsa (Kosongkan jika Lifetime)</label>
                        <input type="date"
                               id="subscription_expires_at"
                               name="subscription_expires_at"
                               value="{{ old('subscription_expires_at', $couple->subscription_expires_at?->format('Y-m-d')) }}"
                               class="w-full px-3.5 py-2 text-xs rounded-xl bg-stone-50 border border-stone-200 text-stone-800 focus:outline-none focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500">
                    </div>
                </div>

                {{-- Status Toggle --}}
                <div class="pt-2">
                    <label class="flex items-center gap-3 cursor-pointer">
                        <input type="checkbox"
                               name="is_active"
                               value="1"
                               {{ old('is_active', $couple->is_active) ? 'checked' : '' }}
                               class="w-4 h-4 text-amber-600 rounded border-stone-300 focus:ring-amber-500">
                        <span class="text-xs font-medium text-stone-800">
                            Undangan Aktif (Dapat diakses publik & diisi RSVP oleh tamu)
                        </span>
                    </label>
                    <p class="text-[11px] text-stone-400 mt-1 pl-7">
                        Jika dinonaktifkan, halaman publik akan menampilkan "Acara telah selesai" dan tamu tidak dapat RSVP.
                    </p>
                </div>
            </div>

            {{-- Section: Izin Modul & Fitur (Admin Master Control) --}}
            <div class="space-y-4 pt-4 border-t border-stone-100">
                <div class="flex items-center justify-between">
                    <h3 class="text-xs font-semibold uppercase tracking-wider text-amber-800/80 bg-amber-50/60 px-3 py-1.5 rounded-lg border border-amber-200/40">
                        4. Izin Fitur &amp; Modul Template (Kontrol Admin)
                    </h3>
                    <span class="text-[11px] text-stone-400">Centang modul yang diizinkan untuk pasangan ini</span>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3 bg-stone-50/50 p-4 rounded-xl border border-stone-200/70">
                    @foreach($availableSections as $key => $sec)
                    @php
                        $isAllowed = $currentConfig[$key]['allowed'] ?? true;
                    @endphp
                    <label class="flex items-start gap-3 p-3 bg-white border border-stone-200/80 rounded-xl cursor-pointer hover:border-amber-400 transition-colors">
                        <input type="hidden" name="allowed_sections[{{ $key }}]" value="0">
                        <input type="checkbox"
                               name="allowed_sections[{{ $key }}]"
                               value="1"
                               {{ old('allowed_sections.'.$key, $isAllowed) ? 'checked' : '' }}
                               class="w-4 h-4 mt-0.5 text-amber-600 rounded border-stone-300 focus:ring-amber-500">
                        <div>
                            <span class="block text-xs font-semibold text-stone-800">{{ $sec['title'] }}</span>
                            <span class="block text-[10px] text-stone-400 font-mono">Modul: {{ $key }}</span>
                        </div>
                    </label>
                    @endforeach
                </div>
            </div>

            {{-- Submit Buttons --}}
            <div class="pt-6 border-t border-stone-100 flex items-center justify-end gap-3">
                <a href="{{ route('admin.couples.index') }}" class="px-4 py-2 text-xs font-medium text-stone-600 hover:text-stone-900 bg-stone-100 hover:bg-stone-200 rounded-xl transition-colors">
                    Batal
                </a>
                <button type="submit" class="px-6 py-2 text-xs font-semibold text-white bg-amber-600 hover:bg-amber-700 rounded-xl shadow-sm hover:shadow transition-all">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>

</div>
@endsection
