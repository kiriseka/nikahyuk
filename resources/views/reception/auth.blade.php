<!DOCTYPE html>
<html lang="id" class="h-full bg-stone-900">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Login Meja Resepsionis • {{ $couple->bride_name }} & {{ $couple->groom_name }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;0,600;1,400&family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .font-serif { font-family: 'Cormorant Garamond', serif; }
    </style>
</head>
<body class="h-full flex items-center justify-center p-4 bg-radial from-stone-900 via-stone-950 to-black text-white antialiased">

    <div class="w-full max-w-sm">
        {{-- App & Event Brand --}}
        <div class="text-center mb-6">
            <div class="inline-flex items-center justify-center w-14 h-14 rounded-2xl bg-gradient-to-br from-amber-400/20 to-amber-600/10 border border-amber-400/30 text-2xl shadow-inner mb-3">
                🎟️
            </div>
            <h1 class="text-2xl font-serif font-bold text-amber-200">
                Buku Tamu Digital
            </h1>
            <p class="text-xs text-stone-400 mt-1">
                Pernikahan {{ $couple->bride_name }} & {{ $couple->groom_name }}
            </p>
        </div>

        {{-- Auth Box --}}
        <div class="bg-stone-900/90 border border-stone-800 rounded-3xl p-6 sm:p-7 shadow-2xl backdrop-blur-md">
            <div class="mb-5">
                <h2 class="text-sm font-bold text-white flex items-center gap-2">
                    <span>🔐</span> Masuk Meja Resepsionis
                </h2>
                <p class="text-xs text-stone-400 mt-1">
                    Masukkan PIN Resepsionis yang diberikan oleh pengantin atau pihak Wedding Organizer.
                </p>
            </div>

            @if($errors->any())
                <div class="mb-4 p-3.5 rounded-xl bg-red-500/10 border border-red-500/30 text-red-300 text-xs">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('reception.verify-pin', $couple) }}" class="space-y-4">
                @csrf

                <div>
                    <label for="station_name" class="block text-[11px] font-bold uppercase tracking-wider text-stone-400 mb-1.5">
                        Nama Meja / Petugas (Opsional)
                    </label>
                    <input type="text"
                           name="station_name"
                           id="station_name"
                           value="{{ old('station_name', 'Meja Resepsionis A') }}"
                           placeholder="Contoh: Meja Resepsionis A / Pintu Barat"
                           class="w-full text-xs sm:text-sm bg-stone-950 border border-stone-800 rounded-xl px-3.5 py-3 text-white placeholder-stone-600 focus:outline-none focus:border-amber-400 transition-colors">
                </div>

                <div>
                    <label for="pin" class="block text-[11px] font-bold uppercase tracking-wider text-stone-400 mb-1.5">
                        PIN Akses Resepsionis *
                    </label>
                    <input type="password"
                           name="pin"
                           id="pin"
                           required
                           autofocus
                           placeholder="••••••"
                           class="w-full text-center tracking-[0.4em] font-mono text-lg bg-stone-950 border border-stone-800 rounded-xl px-3.5 py-3 text-amber-300 placeholder-stone-600 focus:outline-none focus:border-amber-400 transition-colors">
                </div>

                <button type="submit"
                        class="w-full py-3.5 px-4 bg-gradient-to-r from-amber-400 via-amber-500 to-yellow-500 hover:from-amber-500 hover:to-yellow-600 text-stone-950 rounded-xl font-bold text-xs uppercase tracking-wider shadow-lg transition-all transform active:scale-98 cursor-pointer mt-2">
                    Buka Scanner Kamera &rarr;
                </button>
            </form>

            <div class="mt-6 pt-4 border-t border-stone-800/80 text-center">
                <a href="{{ route('invite.show', $couple) }}" class="text-[11px] text-stone-500 hover:text-stone-300 transition-colors">
                    &larr; Lihat Undangan Digital
                </a>
            </div>
        </div>

        <p class="text-[10px] text-stone-600 text-center mt-6">
            Powered by TemanHidup Digital Reception System
        </p>
    </div>

</body>
</html>
