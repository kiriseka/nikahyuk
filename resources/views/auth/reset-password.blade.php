<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Atur Ulang Kata Sandi — TemanHidup</title>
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
        <div class="text-center mb-6">
            <div class="w-11 h-11 bg-amber-50 rounded-full flex items-center justify-center mx-auto mb-3 text-amber-800 border border-amber-200">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                </svg>
            </div>
            <h2 class="text-base font-semibold text-stone-800 tracking-tight">Atur Kata Sandi Baru</h2>
            <p class="text-xs text-stone-500 mt-1">
                Silakan masukkan kata sandi baru untuk akun:
            </p>
            <p class="text-xs font-semibold text-stone-800 mt-0.5 font-mono">
                {{ $email }}
            </p>
        </div>

        @if($errors->any())
        <div class="mb-5 p-3.5 bg-red-50 border border-red-200 rounded-lg">
            @foreach($errors->all() as $error)
            <p class="text-xs text-red-600">{{ $error }}</p>
            @endforeach
        </div>
        @endif

        <form method="POST" action="{{ route('password.update') }}" class="space-y-4">
            @csrf
            <input type="hidden" name="token" value="{{ $token }}">
            <input type="hidden" name="email" value="{{ $email }}">

            {{-- Password Baru --}}
            <div>
                <label for="password" class="block text-xs font-medium text-stone-600 uppercase tracking-wider mb-1.5">Kata Sandi Baru</label>
                <input type="password" name="password" id="password" required autofocus minlength="6" placeholder="Minimal 6 karakter"
                       class="w-full px-3.5 py-2.5 rounded-lg border border-stone-300 text-sm text-stone-800 placeholder:text-stone-400 focus:outline-none focus:ring-2 focus:ring-amber-500/20 focus:border-amber-600 transition-colors">
            </div>

            {{-- Konfirmasi Password --}}
            <div>
                <label for="password_confirmation" class="block text-xs font-medium text-stone-600 uppercase tracking-wider mb-1.5">Ulangi Kata Sandi Baru</label>
                <input type="password" name="password_confirmation" id="password_confirmation" required minlength="6" placeholder="Ketik ulang kata sandi baru"
                       class="w-full px-3.5 py-2.5 rounded-lg border border-stone-300 text-sm text-stone-800 placeholder:text-stone-400 focus:outline-none focus:ring-2 focus:ring-amber-500/20 focus:border-amber-600 transition-colors">
            </div>

            <button type="submit" id="reset-submit"
                    class="w-full mt-5 py-3.5 px-4 bg-stone-900 text-white text-xs font-semibold tracking-widest uppercase rounded-lg hover:bg-stone-800 active:bg-stone-950 transition-colors shadow-sm flex items-center justify-center gap-2">
                <span>Simpan Kata Sandi Baru</span>
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                </svg>
            </button>
        </form>

        <div class="mt-6 pt-5 border-t border-stone-100 text-center">
            <a href="{{ route('login') }}" class="text-xs font-semibold text-stone-500 hover:text-stone-800 transition-colors">
                &larr; Batalkan dan kembali ke login
            </a>
        </div>
    </div>

    <p class="text-center text-xs text-stone-400 mt-6">
        © {{ date('Y') }} TemanHidup · temanhidup.my.id
    </p>
</div>

</body>
</html>
