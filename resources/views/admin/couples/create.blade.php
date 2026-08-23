@extends('admin.layouts.app')

@section('title', 'Buat Akun Pasangan Baru')
@section('page-title', 'Buat Akun Baru')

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
    </div>

    {{-- Card Container --}}
    <div class="bg-white border border-stone-200/80 rounded-2xl p-6 sm:p-8 shadow-xs">
        <div class="mb-6 pb-6 border-b border-stone-100">
            <h1 class="text-2xl font-light text-stone-900" style="font-family: 'Cormorant Garamond', serif;">
                Registrasi Pasangan & Akun Baru
            </h1>
            <p class="text-xs text-stone-500 mt-1">
                Formulir untuk administrator membuatkan akun mempelai, mengatur tautan undangan, paket, dan durasi langganan.
            </p>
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

        <form method="POST" action="{{ route('admin.couples.store') }}" class="space-y-6"
              x-data="{
                  bride: '{{ old('bride_name', '') }}',
                  groom: '{{ old('groom_name', '') }}',
                  slug: '{{ old('slug', '') }}',
                  autoSlug: true,
                  updateSlug() {
                      if (this.autoSlug && this.bride && this.groom) {
                          let raw = (this.bride + '-dan-' + this.groom).toLowerCase();
                          this.slug = raw.replace(/[^a-z0-9]+/g, '-').replace(/(^-|-$)+/g, '');
                      }
                  }
              }">
            @csrf

            {{-- Section: Data Akun Login --}}
            <div class="space-y-4">
                <h3 class="text-xs font-semibold uppercase tracking-wider text-amber-800/80 bg-amber-50/60 px-3 py-1.5 rounded-lg border border-amber-200/40">
                    1. Informasi Akun Login Pasangan
                </h3>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="name" class="block text-xs font-medium text-stone-700 mb-1">Nama Pemilik Akun *</label>
                        <input type="text"
                               id="name"
                               name="name"
                               value="{{ old('name') }}"
                               placeholder="Contoh: Budi Santoso"
                               required
                               class="w-full px-3.5 py-2 text-xs rounded-xl bg-stone-50 border border-stone-200 text-stone-800 focus:outline-none focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500">
                    </div>

                    <div>
                        <label for="email" class="block text-xs font-medium text-stone-700 mb-1">Alamat Email *</label>
                        <input type="email"
                               id="email"
                               name="email"
                               value="{{ old('email') }}"
                               placeholder="email@domain.com"
                               required
                               class="w-full px-3.5 py-2 text-xs rounded-xl bg-stone-50 border border-stone-200 text-stone-800 focus:outline-none focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500">
                    </div>

                    <div class="sm:col-span-2">
                        <label for="password" class="block text-xs font-medium text-stone-700 mb-1">Password Sementara *</label>
                        <input type="password"
                               id="password"
                               name="password"
                               value="{{ old('password', 'password') }}"
                               required
                               class="w-full px-3.5 py-2 text-xs rounded-xl bg-stone-50 border border-stone-200 text-stone-800 focus:outline-none focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500">
                        <p class="text-[11px] text-stone-400 mt-1">Default: <code class="font-mono bg-stone-100 px-1 py-0.5 rounded text-stone-600">password</code>. Pasangan dapat mengubahnya nanti.</p>
                    </div>
                </div>
            </div>

            {{-- Section: Data Mempelai & Undangan --}}
            <div class="space-y-4 pt-4 border-t border-stone-100">
                <h3 class="text-xs font-semibold uppercase tracking-wider text-amber-800/80 bg-amber-50/60 px-3 py-1.5 rounded-lg border border-amber-200/40">
                    2. Biodata Pasangan Mempelai
                </h3>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="bride_name" class="block text-xs font-medium text-stone-700 mb-1">Nama Mempelai Wanita *</label>
                        <input type="text"
                               id="bride_name"
                               name="bride_name"
                               x-model="bride"
                               @input="updateSlug()"
                               placeholder="Contoh: Ani Rahayu"
                               required
                               class="w-full px-3.5 py-2 text-xs rounded-xl bg-stone-50 border border-stone-200 text-stone-800 focus:outline-none focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500">
                    </div>

                    <div>
                        <label for="groom_name" class="block text-xs font-medium text-stone-700 mb-1">Nama Mempelai Pria *</label>
                        <input type="text"
                               id="groom_name"
                               name="groom_name"
                               x-model="groom"
                               @input="updateSlug()"
                               placeholder="Contoh: Budi Santoso"
                               required
                               class="w-full px-3.5 py-2 text-xs rounded-xl bg-stone-50 border border-stone-200 text-stone-800 focus:outline-none focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500">
                    </div>

                    <div>
                        <label for="bride_parents" class="block text-xs font-medium text-stone-700 mb-1">Orang Tua / Keluarga Mempelai Wanita</label>
                        <input type="text"
                               id="bride_parents"
                               name="bride_parents"
                               value="{{ old('bride_parents') }}"
                               placeholder="Putri dari Bpk. X & Ibu Y"
                               class="w-full px-3.5 py-2 text-xs rounded-xl bg-stone-50 border border-stone-200 text-stone-800 focus:outline-none focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500">
                    </div>

                    <div>
                        <label for="groom_parents" class="block text-xs font-medium text-stone-700 mb-1">Orang Tua / Keluarga Mempelai Pria</label>
                        <input type="text"
                               id="groom_parents"
                               name="groom_parents"
                               value="{{ old('groom_parents') }}"
                               placeholder="Putra dari Bpk. A & Ibu B"
                               class="w-full px-3.5 py-2 text-xs rounded-xl bg-stone-50 border border-stone-200 text-stone-800 focus:outline-none focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500">
                    </div>

                    <div>
                        <label for="bride_instagram" class="block text-xs font-medium text-stone-700 mb-1">Instagram Mempelai Wanita</label>
                        <input type="text"
                               id="bride_instagram"
                               name="bride_instagram"
                               value="{{ old('bride_instagram') }}"
                               placeholder="@anirahayu"
                               class="w-full px-3.5 py-2 text-xs rounded-xl bg-stone-50 border border-stone-200 text-stone-800 focus:outline-none focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500">
                    </div>

                    <div>
                        <label for="groom_instagram" class="block text-xs font-medium text-stone-700 mb-1">Instagram Mempelai Pria</label>
                        <input type="text"
                               id="groom_instagram"
                               name="groom_instagram"
                               value="{{ old('groom_instagram') }}"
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
                                   x-model="slug"
                                   @focus="autoSlug = false"
                                   placeholder="ani-dan-budi"
                                   required
                                   class="w-full px-3.5 py-2 text-xs rounded-r-xl bg-stone-50 border border-stone-200 text-stone-800 font-mono focus:outline-none focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500">
                        </div>
                    </div>

                    <div class="sm:col-span-2">
                        <label for="wedding_date" class="block text-xs font-medium text-stone-700 mb-1">Tanggal Acara Pernikahan (Opsional)</label>
                        <input type="date"
                               id="wedding_date"
                               name="wedding_date"
                               value="{{ old('wedding_date') }}"
                               class="w-full sm:w-1/2 px-3.5 py-2 text-xs rounded-xl bg-stone-50 border border-stone-200 text-stone-800 focus:outline-none focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500">
                    </div>
                </div>
            </div>

            {{-- Section: Paket, Template & Masa Aktif --}}
            <div class="space-y-4 pt-4 border-t border-stone-100">
                <h3 class="text-xs font-semibold uppercase tracking-wider text-amber-800/80 bg-amber-50/60 px-3 py-1.5 rounded-lg border border-amber-200/40">
                    3. Paket Langganan & Masa Berlaku
                </h3>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                    <div>
                        <label for="plan" class="block text-xs font-medium text-stone-700 mb-1">Paket Akun *</label>
                        <select id="plan"
                                name="plan"
                                class="w-full px-3.5 py-2 text-xs rounded-xl bg-stone-50 border border-stone-200 text-stone-800 focus:outline-none focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500">
                            <option value="free" {{ old('plan') === 'free' ? 'selected' : '' }}>Free Plan</option>
                            <option value="premium" {{ old('plan', 'premium') === 'premium' ? 'selected' : '' }}>Premium Plan (Rekomendasi)</option>
                        </select>
                    </div>

                    <div>
                        <label for="template_id" class="block text-xs font-medium text-stone-700 mb-1">Template Awal *</label>
                        <select id="template_id"
                                name="template_id"
                                class="w-full px-3.5 py-2 text-xs rounded-xl bg-stone-50 border border-stone-200 text-stone-800 focus:outline-none focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500">
                            @foreach($templates as $tmpl)
                            <option value="{{ $tmpl->id }}" {{ old('template_id') == $tmpl->id ? 'selected' : '' }}>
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
                            <option value="{{ $track->id }}" {{ old('music_track_id') == $track->id ? 'selected' : '' }}>
                                {{ $track->title }}
                            </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="subscription_duration" class="block text-xs font-medium text-stone-700 mb-1">Masa Berlaku *</label>
                        <select id="subscription_duration"
                                name="subscription_duration"
                                class="w-full px-3.5 py-2 text-xs rounded-xl bg-stone-50 border border-stone-200 text-stone-800 focus:outline-none focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500">
                            <option value="30_days" {{ old('subscription_duration') === '30_days' ? 'selected' : '' }}>30 Hari</option>
                            <option value="6_months" {{ old('subscription_duration') === '6_months' ? 'selected' : '' }}>6 Bulan</option>
                            <option value="1_year" {{ old('subscription_duration', '1_year') === '1_year' ? 'selected' : '' }}>1 Tahun</option>
                            <option value="lifetime" {{ old('subscription_duration') === 'lifetime' ? 'selected' : '' }}>Lifetime (Tanpa Batas)</option>
                        </select>
                    </div>
                </div>
            </div>

            {{-- Section: Izin Modul & Fitur (Admin Master Control) --}}
            <div class="space-y-4 pt-4 border-t border-stone-100">
                <div class="flex items-center justify-between">
                    <h3 class="text-xs font-semibold uppercase tracking-wider text-amber-800/80 bg-amber-50/60 px-3 py-1.5 rounded-lg border border-amber-200/40">
                        4. Izin Fitur &amp; Modul Template (Kontrol Admin)
                    </h3>
                    <span class="text-[11px] text-stone-400">Centang modul yang diizinkan untuk akun baru ini</span>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3 bg-stone-50/50 p-4 rounded-xl border border-stone-200/70">
                    @foreach($availableSections as $key => $sec)
                    <label class="flex items-start gap-3 p-3 bg-white border border-stone-200/80 rounded-xl cursor-pointer hover:border-amber-400 transition-colors">
                        <input type="hidden" name="allowed_sections[{{ $key }}]" value="0">
                        <input type="checkbox"
                               name="allowed_sections[{{ $key }}]"
                               value="1"
                               {{ old('allowed_sections.'.$key, '1') === '1' ? 'checked' : '' }}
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
                    Buat Akun Pasangan
                </button>
            </div>
        </form>
    </div>

</div>
@endsection
