<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Selamat Datang — Lengkapi Undangan Pernikahan Anda · TemanHidup</title>
    <link rel="icon" type="image/png" href="{{ asset('assets/brand/favicon.png') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;1,400&family=Instrument+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>
<body class="min-h-full bg-stone-50 text-stone-800 flex flex-col justify-between px-4 py-8 sm:py-12" x-data="onboardingWizard({
    initialBride: '{{ old('bride_name', $couple->bride_name !== 'Pasangan' ? $couple->bride_name : '') }}',
    initialGroom: '{{ old('groom_name', $couple->groom_name !== 'Pasangan' ? $couple->groom_name : '') }}',
    initialBrideNick: '{{ old('bride_nickname', $couple->bride_nickname ?? '') }}',
    initialGroomNick: '{{ old('groom_nickname', $couple->groom_nickname ?? '') }}',
    initialSlug: '{{ old('slug', $couple->slug) }}',
    initialTemplate: {{ old('template_id', $couple->template_id ?? ($templates->first()?->id ?? 1)) }}
})">

    {{-- Top Header / Brand --}}
    <header class="w-full max-w-2xl mx-auto flex items-center justify-between pb-6">
        <a href="{{ route('home') }}" class="inline-block hover:opacity-90 transition-opacity">
            <img src="{{ asset('assets/brand/logo.png') }}" alt="TemanHidup" class="h-10 sm:h-12 w-auto object-contain">
        </a>
        
        <form method="POST" action="{{ route('couple.onboarding.skip', $couple) }}" class="inline-block">
            @csrf
            <button type="submit" class="text-xs font-semibold text-stone-400 hover:text-stone-700 transition-colors py-1.5 px-3 rounded-lg hover:bg-stone-100">
                Lewati &amp; Atur Nanti &rarr;
            </button>
        </form>
    </header>

    {{-- Wizard Main Container --}}
    <main class="w-full max-w-2xl mx-auto flex-1 flex flex-col justify-center my-4">
        <div class="bg-white rounded-2xl shadow-sm border border-stone-200/80 p-6 sm:p-10">

            {{-- Progress Stepper --}}
            <div class="mb-8">
                <div class="flex items-center justify-between text-xs font-semibold text-stone-500 mb-3">
                    <span class="text-amber-800 uppercase tracking-wider font-mono text-[11px]" x-text="'Langkah ' + step + ' dari 3'"></span>
                    <span x-text="stepTitle"></span>
                </div>
                
                {{-- Progress Bar --}}
                <div class="w-full bg-stone-100 h-2 rounded-full overflow-hidden flex">
                    <div class="bg-amber-600 h-full transition-all duration-300 rounded-full"
                         :style="'width: ' + (step === 1 ? '33.33%' : (step === 2 ? '66.66%' : '100%'))"></div>
                </div>

                {{-- Step Icons / Breadcrumb --}}
                <div class="grid grid-cols-3 gap-2 mt-4 text-center">
                    <button type="button" @click="if(step > 1) step = 1" class="flex flex-col items-center gap-1 group transition-opacity" :class="{'opacity-100 font-semibold text-stone-900': step === 1, 'opacity-60 hover:opacity-100': step !== 1}">
                        <div class="w-7 h-7 rounded-full flex items-center justify-center text-xs transition-colors"
                             :class="step >= 1 ? 'bg-amber-100 text-amber-900 font-bold' : 'bg-stone-100 text-stone-400'">
                            1
                        </div>
                        <span class="text-[11px] truncate max-w-full">Profil Mempelai</span>
                    </button>

                    <button type="button" @click="if(step > 2) step = 2" class="flex flex-col items-center gap-1 group transition-opacity" :class="{'opacity-100 font-semibold text-stone-900': step === 2, 'opacity-60 hover:opacity-100': step !== 2}">
                        <div class="w-7 h-7 rounded-full flex items-center justify-center text-xs transition-colors"
                             :class="step >= 2 ? 'bg-amber-100 text-amber-900 font-bold' : 'bg-stone-100 text-stone-400'">
                            2
                        </div>
                        <span class="text-[11px] truncate max-w-full">Jadwal &amp; Link</span>
                    </button>

                    <button type="button" @click="if(step === 3) {}" class="flex flex-col items-center gap-1 group transition-opacity" :class="{'opacity-100 font-semibold text-stone-900': step === 3, 'opacity-60': step !== 3}">
                        <div class="w-7 h-7 rounded-full flex items-center justify-center text-xs transition-colors"
                             :class="step === 3 ? 'bg-amber-100 text-amber-900 font-bold' : 'bg-stone-100 text-stone-400'">
                            3
                        </div>
                        <span class="text-[11px] truncate max-w-full">Pilih Tema</span>
                    </button>
                </div>
            </div>

            @if($errors->any())
            <div class="mb-6 p-4 bg-red-50 border border-red-200 rounded-xl">
                <div class="flex items-center gap-2 mb-1">
                    <svg class="w-4 h-4 text-red-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span class="text-xs font-semibold text-red-800">Mohon lengkapi data berikut:</span>
                </div>
                <ul class="list-disc list-inside space-y-0.5 pl-1">
                    @foreach($errors->all() as $error)
                    <li class="text-xs text-red-600">{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            @endif

            <form method="POST" action="{{ route('couple.onboarding.save', $couple) }}" id="onboarding-form">
                @csrf

                {{-- STEP 1: PROFIL MEMPELAI --}}
                <div x-show="step === 1" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0" class="space-y-6">
                    <div>
                        <h3 class="text-lg font-bold text-stone-900 tracking-tight">Siapa Pasangan yang Berbahagia?</h3>
                        <p class="text-xs text-stone-500 mt-1">Masukkan nama mempelai wanita dan pria untuk ditampilkan di halaman undangan.</p>
                    </div>

                    {{-- Mempelai Wanita --}}
                    <div class="bg-rose-50/40 p-4 sm:p-5 rounded-xl border border-rose-100 space-y-4">
                        <div class="flex items-center gap-2 text-xs font-bold text-rose-800 uppercase tracking-wider">
                            <span>👰 Mempelai Wanita</span>
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                            <div class="sm:col-span-2">
                                <label class="block text-xs font-medium text-stone-600 mb-1">Nama Lengkap Wanita <span class="text-rose-500">*</span></label>
                                <input type="text" name="bride_name" x-model="bride" @input="updateSlug()" required placeholder="Contoh: Amanda Putri Lestari"
                                       class="w-full px-3.5 py-2.5 rounded-lg border border-stone-300 text-sm text-stone-800 focus:ring-2 focus:ring-amber-500/20 focus:border-amber-600 transition-colors">
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-stone-600 mb-1">Nama Panggilan</label>
                                <input type="text" name="bride_nickname" x-model="brideNick" @input="updateSlug()" placeholder="Amanda"
                                       class="w-full px-3.5 py-2.5 rounded-lg border border-stone-300 text-sm text-stone-800 focus:ring-2 focus:ring-amber-500/20 focus:border-amber-600 transition-colors">
                            </div>
                        </div>
                    </div>

                    {{-- Mempelai Pria --}}
                    <div class="bg-blue-50/40 p-4 sm:p-5 rounded-xl border border-blue-100 space-y-4">
                        <div class="flex items-center gap-2 text-xs font-bold text-blue-800 uppercase tracking-wider">
                            <span>🤵 Mempelai Pria</span>
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                            <div class="sm:col-span-2">
                                <label class="block text-xs font-medium text-stone-600 mb-1">Nama Lengkap Pria <span class="text-rose-500">*</span></label>
                                <input type="text" name="groom_name" x-model="groom" @input="updateSlug()" required placeholder="Contoh: Rizky Pratama"
                                       class="w-full px-3.5 py-2.5 rounded-lg border border-stone-300 text-sm text-stone-800 focus:ring-2 focus:ring-amber-500/20 focus:border-amber-600 transition-colors">
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-stone-600 mb-1">Nama Panggilan</label>
                                <input type="text" name="groom_nickname" x-model="groomNick" @input="updateSlug()" placeholder="Rizky"
                                       class="w-full px-3.5 py-2.5 rounded-lg border border-stone-300 text-sm text-stone-800 focus:ring-2 focus:ring-amber-500/20 focus:border-amber-600 transition-colors">
                            </div>
                        </div>
                    </div>

                    <div class="pt-4 flex justify-end">
                        <button type="button" @click="goToStep(2)"
                                class="w-full sm:w-auto px-6 py-3 bg-stone-900 text-white text-xs font-bold uppercase tracking-wider rounded-xl hover:bg-stone-800 transition-all flex items-center justify-center gap-2 shadow-sm">
                            <span>Lanjut: Jadwal &amp; Link</span>
                            <span>&rarr;</span>
                        </button>
                    </div>
                </div>

                {{-- STEP 2: JADWAL & LINK UNDANGAN --}}
                <div x-show="step === 2" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0" class="space-y-6" style="display: none;">
                    <div>
                        <h3 class="text-lg font-bold text-stone-900 tracking-tight">Kapan Hari Bahagia Anda?</h3>
                        <p class="text-xs text-stone-500 mt-1">Tentukan tanggal pernikahan dan kustomisasi tautan link undangan online Anda.</p>
                    </div>

                    {{-- Tanggal & Waktu --}}
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-medium text-stone-600 mb-1">Tanggal Pernikahan <span class="text-stone-400 font-normal">(opsional)</span></label>
                            <input type="date" name="wedding_date" value="{{ old('wedding_date', $couple->wedding_date?->format('Y-m-d')) }}"
                                   class="w-full px-3.5 py-2.5 rounded-lg border border-stone-300 text-sm text-stone-800 focus:ring-2 focus:ring-amber-500/20 focus:border-amber-600 transition-colors">
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-stone-600 mb-1">Zona Waktu</label>
                            <select name="timezone" class="w-full px-3.5 py-2.5 rounded-lg border border-stone-300 text-sm text-stone-800 focus:ring-2 focus:ring-amber-500/20 focus:border-amber-600 transition-colors">
                                <option value="Asia/Jakarta" @selected(old('timezone', $couple->timezone ?? 'Asia/Jakarta') === 'Asia/Jakarta')>WIB (Waktu Indonesia Barat)</option>
                                <option value="Asia/Makassar" @selected(old('timezone', $couple->timezone) === 'Asia/Makassar')>WITA (Waktu Indonesia Tengah)</option>
                                <option value="Asia/Jayapura" @selected(old('timezone', $couple->timezone) === 'Asia/Jayapura')>WIT (Waktu Indonesia Timur)</option>
                            </select>
                        </div>
                    </div>

                    {{-- Custom Slug --}}
                    <div>
                        <label class="block text-xs font-medium text-stone-600 mb-1">Tautan Undangan Kustom (Slug) <span class="text-rose-500">*</span></label>
                        <div class="flex rounded-lg shadow-sm">
                            <span class="inline-flex items-center px-3 rounded-l-lg border border-r-0 border-stone-300 bg-stone-50 text-stone-500 text-xs select-none font-mono">
                                temanhidup.my.id/
                            </span>
                            <input type="text" name="slug" x-model="slug" @input="manualSlug = true" required placeholder="amanda-rizky"
                                   class="flex-1 min-w-0 block w-full px-3 py-2.5 rounded-none rounded-r-lg border border-stone-300 text-sm font-mono text-stone-900 font-semibold focus:ring-2 focus:ring-amber-500/20 focus:border-amber-600 transition-colors">
                        </div>
                        <p class="text-[11px] text-stone-400 mt-1">Tautan ini yang akan disebarkan kepada para tamu undangan.</p>
                    </div>

                    <div class="pt-4 flex items-center justify-between gap-3">
                        <button type="button" @click="step = 1"
                                class="px-5 py-2.5 border border-stone-300 text-stone-700 text-xs font-semibold rounded-xl hover:bg-stone-50 transition-colors">
                            &larr; Kembali
                        </button>
                        <button type="button" @click="goToStep(3)"
                                class="px-6 py-3 bg-stone-900 text-white text-xs font-bold uppercase tracking-wider rounded-xl hover:bg-stone-800 transition-all flex items-center gap-2 shadow-sm">
                            <span>Lanjut: Pilih Desain Tema</span>
                            <span>&rarr;</span>
                        </button>
                    </div>
                </div>

                {{-- STEP 3: PILIH TEMA AWAL --}}
                <div x-show="step === 3" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0" class="space-y-6" style="display: none;">
                    <div>
                        <h3 class="text-lg font-bold text-stone-900 tracking-tight">Pilih Desain Tema Awal</h3>
                        <p class="text-xs text-stone-500 mt-1">Pilih tampilan desain tema pembuka untuk undangan Anda. (Bisa diganti atau dikustomisasi kapan saja).</p>
                    </div>

                    <input type="hidden" name="template_id" :value="selectedTemplate">

                    {{-- Template Grid --}}
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 max-h-96 overflow-y-auto pr-1">
                        @foreach($templates as $tpl)
                        <div @click="selectedTemplate = {{ $tpl->id }}"
                             class="cursor-pointer border-2 rounded-xl p-3.5 transition-all relative flex flex-col justify-between"
                             :class="selectedTemplate === {{ $tpl->id }} ? 'border-amber-600 bg-amber-50/20 shadow-sm' : 'border-stone-200 hover:border-stone-300 bg-white'">
                            
                            <div class="flex items-start justify-between gap-2 mb-2">
                                <div>
                                    <h4 class="text-xs font-bold text-stone-900">{{ $tpl->name }}</h4>
                                    <span class="inline-block mt-0.5 px-2 py-0.5 text-[10px] font-semibold rounded-full {{ $tpl->tier === 'free' ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-900' }}">
                                        {{ $tpl->tier_label }}
                                    </span>
                                </div>
                                <div class="w-5 h-5 rounded-full border-2 flex items-center justify-center transition-colors"
                                     :class="selectedTemplate === {{ $tpl->id }} ? 'border-amber-600 bg-amber-600 text-white' : 'border-stone-300'">
                                    <svg x-show="selectedTemplate === {{ $tpl->id }}" class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7" />
                                    </svg>
                                </div>
                            </div>

                            @if($tpl->thumbnail)
                            <div class="w-full h-28 rounded-lg overflow-hidden bg-stone-100 mb-2 border border-stone-100">
                                <img src="{{ $tpl->thumbnail }}" alt="{{ $tpl->name }}" class="w-full h-full object-cover">
                            </div>
                            @endif

                            <p class="text-[11px] text-stone-500 line-clamp-2">{{ $tpl->description ?? 'Desain elegan dan responsif mobile.' }}</p>
                        </div>
                        @endforeach
                    </div>

                    <div class="pt-4 flex items-center justify-between gap-3 border-t border-stone-100">
                        <button type="button" @click="step = 2"
                                class="px-5 py-2.5 border border-stone-300 text-stone-700 text-xs font-semibold rounded-xl hover:bg-stone-50 transition-colors">
                            &larr; Kembali
                        </button>
                        <button type="submit" id="onboarding-submit"
                                class="px-7 py-3.5 bg-amber-600 hover:bg-amber-500 active:bg-amber-700 text-white text-xs font-bold uppercase tracking-wider rounded-xl transition-all shadow-md hover:shadow-lg flex items-center gap-2">
                            <span>Selesai &amp; Masuk Dashboard</span>
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                            </svg>
                        </button>
                    </div>
                </div>

            </form>
        </div>
    </main>

    {{-- Footer --}}
    <footer class="w-full max-w-2xl mx-auto text-center pt-6 text-xs text-stone-400">
        © {{ date('Y') }} TemanHidup · temanhidup.my.id
    </footer>

    <script>
        function onboardingWizard(config) {
            return {
                step: 1,
                bride: config.initialBride,
                groom: config.initialGroom,
                brideNick: config.initialBrideNick,
                groomNick: config.initialGroomNick,
                slug: config.initialSlug,
                manualSlug: false,
                selectedTemplate: config.initialTemplate,
                get stepTitle() {
                    if (this.step === 1) return 'Informasi Mempelai';
                    if (this.step === 2) return 'Jadwal & Link';
                    return 'Pilihan Tema';
                },
                updateSlug() {
                    if (!this.manualSlug) {
                        let b = (this.brideNick || this.bride || '').trim().split(' ')[0] || '';
                        let g = (this.groomNick || this.groom || '').trim().split(' ')[0] || '';
                        if (b && g) {
                            this.slug = (b + '-' + g).toLowerCase().replace(/[^a-z0-9-]/g, '');
                        } else if (b || g) {
                            this.slug = (b || g).toLowerCase().replace(/[^a-z0-9-]/g, '');
                        }
                    }
                },
                goToStep(targetStep) {
                    if (targetStep === 2) {
                        if (!this.bride.trim() || !this.groom.trim()) {
                            alert('Mohon isi nama lengkap mempelai wanita dan pria terlebih dahulu.');
                            return;
                        }
                    }
                    if (targetStep === 3) {
                        if (!this.slug.trim()) {
                            alert('Mohon isi tautan/slug undangan Anda.');
                            return;
                        }
                    }
                    this.step = targetStep;
                    window.scrollTo({ top: 0, behavior: 'smooth' });
                }
            };
        }
    </script>
</body>
</html>
