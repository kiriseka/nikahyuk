<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard — NikahYuk</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;1,400&family=Instrument+Sans:wght@400;500;600&display=swap" rel="stylesheet">
</head>
<body class="h-full bg-stone-50" style="font-family: 'Instrument Sans', sans-serif;">

<div class="min-h-screen">
    <header class="bg-white border-b border-stone-100 px-8 py-4 flex items-center justify-between">
        <h1 class="text-xl font-light tracking-widest text-stone-800" style="font-family: 'Cormorant Garamond', serif;">
            NikahYuk Admin
        </h1>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="text-xs text-stone-400 hover:text-stone-700 transition-colors">Keluar</button>
        </form>
    </header>

    <main class="max-w-5xl mx-auto px-8 py-10">
        <h2 class="text-2xl font-light text-stone-800 mb-8" style="font-family: 'Cormorant Garamond', serif;">
            Platform Overview
        </h2>

        {{-- Stats --}}
        <div class="grid grid-cols-3 gap-6 mb-10">
            @foreach([
                ['Total Undangan', $stats['totalCouples']],
                ['Aktif', $stats['activeCouples']],
                ['Total Pengguna', $stats['totalUsers']],
            ] as [$label, $value])
            <div class="bg-white border border-stone-100 rounded-sm p-6 text-center">
                <p class="text-xs tracking-widest uppercase text-stone-400 mb-2">{{ $label }}</p>
                <p class="text-4xl font-light text-stone-800" style="font-family: 'Cormorant Garamond', serif;">{{ $value }}</p>
            </div>
            @endforeach
        </div>

        {{-- Recent couples --}}
        <div class="bg-white border border-stone-100 rounded-sm">
            <div class="px-6 py-4 border-b border-stone-100">
                <h3 class="text-sm font-medium text-stone-700">Undangan Terbaru</h3>
            </div>
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-stone-100">
                        <th class="px-6 py-3 text-left text-xs tracking-widest uppercase text-stone-400 font-normal">Pasangan</th>
                        <th class="px-6 py-3 text-left text-xs tracking-widest uppercase text-stone-400 font-normal">Slug</th>
                        <th class="px-6 py-3 text-left text-xs tracking-widest uppercase text-stone-400 font-normal">Plan</th>
                        <th class="px-6 py-3 text-left text-xs tracking-widest uppercase text-stone-400 font-normal">Status</th>
                        <th class="px-6 py-3 text-left text-xs tracking-widest uppercase text-stone-400 font-normal">Dibuat</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-50">
                    @foreach($recentCouples as $couple)
                    <tr class="hover:bg-stone-50 transition-colors">
                        <td class="px-6 py-4 text-stone-800">{{ $couple->bride_name }} & {{ $couple->groom_name }}</td>
                        <td class="px-6 py-4 text-stone-400 font-mono text-xs">{{ $couple->slug }}</td>
                        <td class="px-6 py-4">
                            <span class="text-xs px-2 py-1 rounded-full {{ $couple->plan === 'premium' ? 'bg-amber-100 text-amber-700' : 'bg-stone-100 text-stone-500' }}">
                                {{ $couple->plan }}
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            <span class="text-xs px-2 py-1 rounded-full {{ $couple->is_active ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-600' }}">
                                {{ $couple->is_active ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-stone-400 text-xs">{{ $couple->created_at->diffForHumans() }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </main>
</div>

</body>
</html>
