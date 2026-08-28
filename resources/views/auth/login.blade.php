<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — TemanHidup</title>
    <link rel="icon" type="image/png" href="{{ asset('assets/brand/favicon.png') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;1,400&family=Instrument+Sans:wght@400;500&display=swap" rel="stylesheet">
</head>
<body class="h-full bg-stone-50 flex items-center justify-center px-4">

<div class="w-full max-w-sm">
    {{-- Logo --}}
    <div class="text-center mb-8 flex flex-col items-center">
        <a href="{{ route('home') }}" class="inline-block hover:opacity-90 transition-opacity">
            <img src="{{ asset('assets/brand/logo.png') }}" alt="TemanHidup" class="h-16 sm:h-20 w-auto object-contain mx-auto">
        </a>
        <p class="text-xs tracking-widest uppercase text-stone-400 mt-2">Wedding Invitation Platform</p>
    </div>

    {{-- Card --}}
    <div class="bg-white rounded-sm shadow-sm border border-stone-100 px-8 py-10">
        <h2 class="text-sm font-medium text-stone-700 mb-6 tracking-wide">Masuk ke Akun Anda</h2>

        @if(session('success'))
        <div class="mb-5 p-3.5 bg-emerald-50 border border-emerald-200 rounded-sm text-xs text-emerald-800">
            {{ session('success') }}
        </div>
        @endif

        @if(session('status'))
        <div class="mb-5 p-3.5 bg-emerald-50 border border-emerald-200 rounded-sm text-xs text-emerald-800">
            {{ session('status') }}
        </div>
        @endif

        @if($errors->any())
        <div class="mb-5 p-3 bg-red-50 border border-red-200 rounded-sm">
            @foreach($errors->all() as $error)
            <p class="text-xs text-red-600">{{ $error }}</p>
            @endforeach
        </div>
        @endif

        <form method="POST" action="{{ route('login.attempt') }}" class="space-y-5">
            @csrf

            <div>
                <label for="email" class="block text-xs tracking-widest uppercase text-stone-400 mb-2">Email</label>
                <input type="email" name="email" id="email" value="{{ old('email') }}" required autofocus
                       class="w-full border-b border-stone-300 py-2 text-sm text-stone-700 bg-transparent focus:outline-none focus:border-stone-600 transition-colors">
            </div>

            <div>
                <div class="flex items-center justify-between mb-2">
                    <label for="password" class="block text-xs tracking-widest uppercase text-stone-400">Password</label>
                    <a href="{{ route('password.request') }}" class="text-xs text-amber-800 hover:text-amber-900 font-medium">Lupa Password?</a>
                </div>
                <input type="password" name="password" id="password" required
                       class="w-full border-b border-stone-300 py-2 text-sm text-stone-700 bg-transparent focus:outline-none focus:border-stone-600 transition-colors">
            </div>

            <div class="flex items-center gap-2 pt-1">
                <input type="checkbox" name="remember" id="remember" class="rounded-sm text-stone-600">
                <label for="remember" class="text-xs text-stone-400">Ingat saya</label>
            </div>

            <button type="submit" id="login-submit"
                    class="w-full mt-6 py-3 bg-stone-800 text-white text-xs tracking-widest uppercase hover:bg-stone-700 transition-colors">
                Masuk
            </button>
        </form>

        <div class="mt-6 pt-5 border-t border-stone-100 text-center">
            <p class="text-xs text-stone-500">
                Belum memiliki akun?
                <a href="{{ route('register') }}" class="font-semibold text-amber-800 hover:text-amber-900 transition-colors ml-1">
                    Daftar Gratis di sini
                </a>
            </p>
        </div>

        <p class="text-center text-[11px] text-stone-400 mt-6 leading-relaxed">
            Dengan masuk atau mendaftar, Anda menyetujui <a href="{{ route('pages.terms') }}" target="_blank" class="text-stone-700 underline font-medium">Syarat &amp; Ketentuan</a> serta <a href="{{ route('pages.privacy') }}" target="_blank" class="text-stone-700 underline font-medium">Kebijakan Privasi</a> TemanHidup.
        </p>
    </div>

    <p class="text-center text-xs text-stone-400 mt-6">
        © {{ date('Y') }} TemanHidup · temanhidup.my.id
    </p>
</div>

</body>
</html>
