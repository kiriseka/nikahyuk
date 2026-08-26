<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Acara Telah Selesai — {{ $couple->bride_name }} & {{ $couple->groom_name }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,600;1,400&family=Instrument+Sans:wght@300;400;500&display=swap" rel="stylesheet">
</head>
<body class="h-full bg-stone-900 text-stone-100 flex items-center justify-center p-6 antialiased" style="font-family: 'Instrument Sans', sans-serif;">
    <div class="max-w-md w-full text-center space-y-6 bg-stone-800/80 backdrop-blur border border-stone-700/60 p-8 sm:p-10 rounded-2xl shadow-2xl relative overflow-hidden">
        <div class="absolute -top-24 -right-24 w-48 h-48 bg-amber-500/10 rounded-full blur-2xl"></div>
        <div class="absolute -bottom-24 -left-24 w-48 h-48 bg-amber-500/10 rounded-full blur-2xl"></div>

        <div class="w-16 h-16 mx-auto rounded-full bg-amber-500/10 border border-amber-500/20 flex items-center justify-center text-amber-300">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/>
            </svg>
        </div>

        <div>
            <p class="text-xs uppercase tracking-widest text-amber-400/80 mb-2">Pernikahan Bahagia</p>
            <h1 class="text-3xl sm:text-4xl font-light text-stone-100 mb-3" style="font-family: 'Cormorant Garamond', serif;">
                {{ $couple->bride_name }} & {{ $couple->groom_name }}
            </h1>
            <div class="w-12 h-px bg-amber-400/40 mx-auto my-4"></div>
            <h2 class="text-xl font-medium text-amber-200/90 mb-2">
                Acara telah selesai
            </h2>
            <p class="text-sm text-stone-400 leading-relaxed">
                Terima kasih atas segala doa restu, kehadiran, dan ucapan hangat yang telah diberikan kepada kedua mempelai dan keluarga besar.
            </p>
        </div>

        <div class="pt-4 border-t border-stone-700/60 flex items-center justify-center gap-2 text-xs text-stone-400">
            <span>Dibuat dengan cinta melalui</span>
            <a href="/" class="text-amber-400 hover:text-amber-300 font-medium transition-colors">TemanHidup</a>
        </div>
    </div>
</body>
</html>
