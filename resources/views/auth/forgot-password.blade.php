<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lupa Password — TemanHidup</title>
    <link rel="icon" type="image/png" href="{{ asset('assets/brand/favicon.png') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;1,400&family=Instrument+Sans:wght@400;500;600&display=swap" rel="stylesheet">
</head>
<body class="min-h-full bg-stone-50 flex items-center justify-center px-4 py-12">

<div class="w-full max-w-sm sm:max-w-md">
    {{-- Logo --}}
    <div class="text-center mb-8 flex flex-col items-center">
        <a href="{{ route('home') }}" class="inline-block hover:opacity-90 transition-opacity">
            <img src="{{ asset('assets/brand/logo.png') }}" alt="TemanHidup" class="h-16 sm:h-20 w-auto object-contain mx-auto">
        </a>
        <p class="text-xs tracking-widest uppercase text-stone-400 mt-2">Platform Undangan Pernikahan Digital</p>
    </div>

    {{-- Card --}}
    <div class="bg-white rounded-xl shadow-sm border border-stone-200/70 px-7 sm:px-8 py-9">
        <div class="mb-6">
            <div class="w-11 h-11 bg-amber-50 rounded-full flex items-center justify-center mb-3 text-amber-800 border border-amber-200">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z" />
                </svg>
            </div>
            <h2 class="text-base font-semibold text-stone-800 tracking-tight">Lupa Kata Sandi?</h2>
            <p class="text-xs text-stone-500 mt-1 leading-relaxed">
                Masukkan alamat email akun Anda. Kami akan mengirimkan tautan aman untuk langsung mengatur ulang kata sandi Anda.
            </p>
        </div>

        @if($errors->any())
        <div class="mb-5 p-3.5 bg-red-50/80 border border-red-200 rounded-lg">
            @foreach($errors->all() as $error)
            <p class="text-xs text-red-600">{{ $error }}</p>
            @endforeach
        </div>
        @endif

        @if(session('status'))
        <div class="mb-5 p-3.5 bg-emerald-50 border border-emerald-200 rounded-lg flex items-center gap-2 text-xs text-emerald-800">
            <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
            </svg>
            <span>{{ session('status') }}</span>
        </div>
        @endif

        <form method="POST" action="{{ route('password.email') }}" class="space-y-4">
            @csrf

            <div>
                <label for="email" class="block text-xs font-medium text-stone-600 uppercase tracking-wider mb-1.5">Alamat Email</label>
                <input type="email" name="email" id="email" value="{{ old('email') }}" required autofocus placeholder="nama@email.com"
                       class="w-full px-3.5 py-2.5 rounded-lg border border-stone-300 text-sm text-stone-800 placeholder:text-stone-400 focus:outline-none focus:ring-2 focus:ring-amber-500/20 focus:border-amber-600 transition-colors">
            </div>

            <button type="submit" id="forgot-submit"
                    class="w-full mt-5 py-3.5 px-4 bg-stone-900 text-white text-xs font-semibold tracking-widest uppercase rounded-lg hover:bg-stone-800 active:bg-stone-950 transition-colors shadow-sm flex items-center justify-center gap-2">
                <span>Kirim Tautan Atur Ulang</span>
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                </svg>
            </button>
        </form>

        <div class="mt-6 pt-5 border-t border-stone-100 text-center">
            <p class="text-xs text-stone-500">
                Sudah ingat kata sandi Anda?
                <a href="{{ route('login') }}" class="font-semibold text-amber-800 hover:text-amber-900 transition-colors ml-1">
                    Kembali ke Login
                </a>
            </p>
        </div>
    </div>

    <p class="text-center text-xs text-stone-400 mt-6">
        © {{ date('Y') }} TemanHidup · temanhidup.my.id
    </p>
</div>

</body>
</html>
