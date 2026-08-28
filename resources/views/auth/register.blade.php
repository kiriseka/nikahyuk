<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun Baru — TemanHidup</title>
    <link rel="icon" type="image/png" href="{{ asset('assets/brand/favicon.png') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;1,400&family=Instrument+Sans:wght@400;500;600&display=swap" rel="stylesheet">
</head>
<body class="min-h-full bg-stone-50 flex items-center justify-center px-4 py-12">

<div class="w-full max-w-lg">
    {{-- Logo --}}
    <div class="text-center mb-8 flex flex-col items-center">
        <a href="{{ route('home') }}" class="inline-block hover:opacity-90 transition-opacity">
            <img src="{{ asset('assets/brand/logo.png') }}" alt="TemanHidup" class="h-16 sm:h-20 w-auto object-contain mx-auto">
        </a>
        <p class="text-xs tracking-widest uppercase text-stone-400 mt-2">Buat Undangan Pernikahan Impian</p>
    </div>

    {{-- Card --}}
    <div class="bg-white rounded-xl shadow-sm border border-stone-200/70 px-8 py-10">
        <div class="flex items-center justify-between border-b border-stone-100 pb-5 mb-6">
            <div>
                <h2 class="text-base font-semibold text-stone-800 tracking-tight">Daftar Akun Mempelai</h2>
                <p class="text-xs text-stone-400 mt-0.5">Langkah 1 dari 2: Informasi Dasar &amp; Pasangan</p>
            </div>
            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-medium bg-amber-50 text-amber-800 border border-amber-200">
                Free Trial 30 Hari
            </span>
        </div>

        @if($errors->any())
        <div class="mb-6 p-4 bg-red-50/80 border border-red-200 rounded-lg">
            <div class="flex items-center gap-2 mb-1">
                <svg class="w-4 h-4 text-red-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <span class="text-xs font-semibold text-red-800">Mohon periksa kesalahan berikut:</span>
            </div>
            <ul class="list-disc list-inside space-y-0.5 pl-1">
                @foreach($errors->all() as $error)
                <li class="text-xs text-red-600">{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <form method="POST" action="{{ route('register.send-otp') }}" class="space-y-5" x-data="{
            bride: '{{ old('bride_name', '') }}',
            groom: '{{ old('groom_name', '') }}',
            slug: '{{ old('slug', '') }}',
            manualSlug: {{ old('slug') ? 'true' : 'false' }},
            updateSlug() {
                if (!this.manualSlug) {
                    let b = this.bride.trim().split(' ')[0] || '';
                    let g = this.groom.trim().split(' ')[0] || '';
                    if (b && g) {
                        this.slug = (b + '-' + g).toLowerCase().replace(/[^a-z0-9-]/g, '');
                    } else if (b || g) {
                        this.slug = (b || g).toLowerCase().replace(/[^a-z0-9-]/g, '');
                    }
                }
            }
        }">
            @csrf

            {{-- Akun --}}
            <div>
                <label for="name" class="block text-xs font-medium text-stone-600 uppercase tracking-wider mb-1.5">Nama Anda / Kontak Akun</label>
                <input type="text" name="name" id="name" value="{{ old('name') }}" required autofocus placeholder="Contoh: Amanda"
                       class="w-full px-3.5 py-2.5 rounded-lg border border-stone-300 text-sm text-stone-800 placeholder:text-stone-400 focus:outline-none focus:ring-2 focus:ring-amber-500/20 focus:border-amber-600 transition-colors">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="email" class="block text-xs font-medium text-stone-600 uppercase tracking-wider mb-1.5">Alamat Email</label>
                    <input type="email" name="email" id="email" value="{{ old('email') }}" required placeholder="email@domain.com"
                           class="w-full px-3.5 py-2.5 rounded-lg border border-stone-300 text-sm text-stone-800 placeholder:text-stone-400 focus:outline-none focus:ring-2 focus:ring-amber-500/20 focus:border-amber-600 transition-colors">
                    <p class="text-[11px] text-stone-400 mt-1">Kode OTP akan dikirim ke sini.</p>
                </div>
                <div>
                    <label for="password" class="block text-xs font-medium text-stone-600 uppercase tracking-wider mb-1.5">Password</label>
                    <input type="password" name="password" id="password" required minlength="6" placeholder="Min. 6 karakter"
                           class="w-full px-3.5 py-2.5 rounded-lg border border-stone-300 text-sm text-stone-800 placeholder:text-stone-400 focus:outline-none focus:ring-2 focus:ring-amber-500/20 focus:border-amber-600 transition-colors">
                </div>
            </div>

            <div class="pt-2 border-t border-stone-100">
                <p class="text-xs font-semibold uppercase tracking-wider text-amber-800 mb-3">Informasi Mempelai</p>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="bride_name" class="block text-xs font-medium text-stone-600 mb-1.5">Nama Mempelai Wanita</label>
                        <input type="text" name="bride_name" id="bride_name" x-model="bride" @input="updateSlug()" required placeholder="Contoh: Amanda Putri"
                               class="w-full px-3.5 py-2.5 rounded-lg border border-stone-300 text-sm text-stone-800 placeholder:text-stone-400 focus:outline-none focus:ring-2 focus:ring-amber-500/20 focus:border-amber-600 transition-colors">
                    </div>
                    <div>
                        <label for="groom_name" class="block text-xs font-medium text-stone-600 mb-1.5">Nama Mempelai Pria</label>
                        <input type="text" name="groom_name" id="groom_name" x-model="groom" @input="updateSlug()" required placeholder="Contoh: Rizky Pratama"
                               class="w-full px-3.5 py-2.5 rounded-lg border border-stone-300 text-sm text-stone-800 placeholder:text-stone-400 focus:outline-none focus:ring-2 focus:ring-amber-500/20 focus:border-amber-600 transition-colors">
                    </div>
                </div>
            </div>

            {{-- Slug --}}
            <div>
                <label for="slug" class="block text-xs font-medium text-stone-600 uppercase tracking-wider mb-1.5">Tautan Undangan (URL Slug)</label>
                <div class="flex rounded-lg shadow-sm">
                    <span class="inline-flex items-center px-3 rounded-l-lg border border-r-0 border-stone-300 bg-stone-50 text-stone-500 text-xs select-none">
                        temanhidup.my.id/
                    </span>
                    <input type="text" name="slug" id="slug" x-model="slug" @input="manualSlug = true" required placeholder="amanda-rizky"
                           class="flex-1 min-w-0 block w-full px-3 py-2.5 rounded-none rounded-r-lg border border-stone-300 text-sm text-stone-800 focus:outline-none focus:ring-2 focus:ring-amber-500/20 focus:border-amber-600 transition-colors">
                </div>
                <p class="text-[11px] text-stone-400 mt-1">Hanya huruf kecil, angka, dan strip (-). Bisa diubah nanti di dashboard.</p>
            </div>

            {{-- Wedding Date (Optional) --}}
            <div>
                <label for="wedding_date" class="block text-xs font-medium text-stone-600 uppercase tracking-wider mb-1.5">
                    Tanggal Pernikahan <span class="text-stone-400 font-normal lowercase">(opsional)</span>
                </label>
                <input type="date" name="wedding_date" id="wedding_date" value="{{ old('wedding_date') }}"
                       class="w-full px-3.5 py-2.5 rounded-lg border border-stone-300 text-sm text-stone-800 focus:outline-none focus:ring-2 focus:ring-amber-500/20 focus:border-amber-600 transition-colors">
            </div>

            <button type="submit" id="register-submit"
                    class="w-full mt-6 py-3.5 px-4 bg-stone-900 text-white text-xs font-semibold tracking-widest uppercase rounded-lg hover:bg-stone-800 active:bg-stone-950 transition-colors shadow-sm flex items-center justify-center gap-2">
                <span>Lanjutkan ke Verifikasi OTP</span>
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                </svg>
            </button>
        </form>

        <div class="mt-6 pt-6 border-t border-stone-100 text-center">
            <p class="text-xs text-stone-500">
                Sudah memiliki akun?
                <a href="{{ route('login') }}" class="font-semibold text-amber-800 hover:text-amber-900 transition-colors ml-1">
                    Masuk di sini
                </a>
            </p>
        </div>

        <p class="text-center text-[11px] text-stone-400 mt-5 leading-relaxed">
            Dengan mendaftar, Anda menyetujui <a href="{{ route('pages.terms') }}" target="_blank" class="text-stone-600 underline font-medium">Syarat &amp; Ketentuan</a> serta <a href="{{ route('pages.privacy') }}" target="_blank" class="text-stone-600 underline font-medium">Kebijakan Privasi</a> TemanHidup.
        </p>
    </div>

    <p class="text-center text-xs text-stone-400 mt-6">
        © {{ date('Y') }} TemanHidup · temanhidup.my.id
    </p>
</div>

</body>
</html>
