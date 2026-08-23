@extends('couple.layouts.dashboard')
@section('title', 'Pilihan Tema Undangan')

@section('dashboard-content')

<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
    <div>
        <h1 class="text-2xl sm:text-3xl font-light text-stone-900" style="font-family: 'Cormorant Garamond', serif; font-weight: 600;">
            Pilihan Tema & Desain Undangan
        </h1>
        <p class="text-xs sm:text-sm text-stone-500 mt-0.5">Pilih tema visual yang paling sesuai dengan gaya dan konsep pernikahan Anda.</p>
    </div>
</div>

<form method="POST" action="{{ route('couple.theme.update', $couple) }}" class="space-y-6">
    @csrf
    @method('PUT')

    {{-- Template Picker Grid --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
        @foreach($templates as $template)
        @php
            $isSelected = $couple->template_id === $template->id;
            $canUse = $couple->canUseTemplate($template);
            $gradient = match ($template->slug) {
                'modern' => 'linear-gradient(135deg, #1a1a2e 0%, #16213e 50%, #e94560 100%)',
                'rustic' => 'linear-gradient(135deg, #faf6f0 0%, #f0e9dc 50%, #7c6043 100%)',
                'sunda-blue' => 'linear-gradient(135deg, #0f172a 0%, #1e3a8a 50%, #38bdf8 100%)',
                'serenity-blossom' => 'linear-gradient(135deg, #fdf2f8 0%, #fce7f3 50%, #f472b6 100%)',
                'javanese-keraton' => 'linear-gradient(135deg, #292524 0%, #44403c 50%, #d97706 100%)',
                'minang-padang' => 'linear-gradient(135deg, #450a0a 0%, #7f1d1d 50%, #eab308 100%)',
                'japanese-zen' => 'linear-gradient(135deg, #18181b 0%, #27272a 50%, #ef4444 100%)',
                'celestial-starlight' => 'linear-gradient(135deg, #09090b 0%, #1e1b4b 50%, #6366f1 100%)',
                'emerald-botanical' => 'linear-gradient(135deg, #064e3b 0%, #047857 50%, #10b981 100%)',
                'boho-terracotta' => 'linear-gradient(135deg, #7c2d12 0%, #c2410c 50%, #fb923c 100%)',
                'cyber-neon' => 'linear-gradient(135deg, #030712 0%, #3b0764 50%, #d946ef 100%)',
                'cute-cartoon' => 'linear-gradient(135deg, #fff1f2 0%, #fdf4ff 50%, #f43f5e 100%)',
                'editorial-vogue' => 'linear-gradient(135deg, #18181b 0%, #000000 50%, #dc2626 100%)',
                'oceanic-glamour' => 'linear-gradient(135deg, #082f49 0%, #0284c7 50%, #38bdf8 100%)',
                default => 'linear-gradient(135deg, #fbf8f3 0%, #f5f0ea 50%, #c9a87c 100%)',
            };
            $isDarkBg = in_array($template->slug, ['modern', 'sunda-blue', 'javanese-keraton', 'minang-padang', 'japanese-zen', 'celestial-starlight', 'emerald-botanical', 'boho-terracotta', 'cyber-neon', 'editorial-vogue', 'oceanic-glamour'], true);
            $textColor = $isDarkBg ? '#ffffff' : '#292524';
            $badgeColor = $isDarkBg ? 'bg-white/20 text-white border border-white/30' : 'bg-stone-900/10 text-stone-800 border border-stone-300';
        @endphp
        <div class="relative group block">
            @if($canUse)
            <label class="cursor-pointer block h-full">
                <input type="radio" name="template_id" value="{{ $template->id }}"
                       class="peer sr-only" {{ $isSelected ? 'checked' : '' }}>

                <div class="h-full bg-white border-2 rounded-2xl p-5 transition-all peer-checked:border-stone-900 peer-checked:ring-2 peer-checked:ring-stone-900/10 peer-checked:shadow-md border-stone-200/80 hover:border-stone-400 flex flex-col justify-between">
                    <div>
                        {{-- Preview Canvas Swatch --}}
                        <div class="relative h-44 rounded-xl overflow-hidden mb-4 p-5 flex flex-col justify-between shadow-xs"
                             style="background: {{ $gradient }};">
                            
                            <div class="flex items-center justify-between">
                                <span class="text-[10px] font-bold uppercase tracking-wider px-2.5 py-1 rounded-full backdrop-blur-md {{ $badgeColor }}">
                                    {{ $template->name }}
                                </span>

                                <span class="text-[10px] font-bold uppercase px-2 py-0.5 rounded-full border {{ $template->tier_badge_class }}">
                                    {{ $template->tier_label }}
                                </span>
                            </div>

                            <div class="text-center" style="color: {{ $textColor }};">
                                <p class="text-xs uppercase tracking-widest opacity-70">Undangan Pernikahan</p>
                                <p class="text-2xl font-light italic mt-0.5" style="font-family: 'Cormorant Garamond', serif;">
                                    {{ $couple->bride_name }} & {{ $couple->groom_name }}
                                </p>
                            </div>

                            <div class="flex items-center justify-between text-[10px] opacity-75 uppercase tracking-widest" style="color: {{ $textColor }};">
                                <span>Mobile Responsive</span>
                                <div class="w-5 h-5 rounded-full border-2 border-white bg-white/40 flex items-center justify-center peer-checked:bg-stone-900 transition-colors">
                                    <svg class="w-3 h-3 text-stone-900" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/>
                                    </svg>
                                </div>
                            </div>
                        </div>

                        <div class="flex items-center justify-between gap-2">
                            <h2 class="text-base font-semibold text-stone-900">{{ $template->name }}</h2>
                            <span class="text-[10px] font-semibold px-2 py-0.5 rounded-md border {{ $template->tier_badge_class }}">
                                {{ $template->tier_label }}
                            </span>
                        </div>
                        <p class="text-xs text-stone-500 mt-1 leading-relaxed">{{ $template->description }}</p>
                    </div>

                    <div class="mt-4 pt-3 border-t border-stone-100 flex items-center justify-between">
                        <span class="text-xs font-semibold text-stone-400 group-hover:text-stone-700 transition-colors">
                            Pilih Tema Ini
                        </span>
                        <span class="text-xs font-bold text-stone-900 peer-checked:inline hidden">
                            ✓ Aktif Digunakan
                        </span>
                    </div>
                </div>
            </label>
            @else
            {{-- Locked Template Card for Higher Tier --}}
            <div @click="$dispatch('open-upsell', {
                    title: '🎨 Buka Tema {{ addslashes($template->name) }}',
                    message: 'Tema <strong>{{ addslashes($template->name) }}</strong> merupakan tema eksklusif kategori <strong>{{ $template->tier_label }}</strong>.<br><br>Tingkatkan paket akun Anda untuk menggunakan desain mewah, transisi 3D, dan ornamen adat Nusantara!',
                    icon: '🎨'
                 })"
                 class="h-full bg-stone-50 border-2 border-dashed border-stone-300/80 rounded-2xl p-5 flex flex-col justify-between opacity-85 hover:opacity-100 hover:border-amber-400 hover:bg-amber-50/20 transition-all cursor-pointer group shadow-2xs">
                <div>
                    {{-- Preview Canvas Swatch Locked --}}
                    <div class="relative h-44 rounded-xl overflow-hidden mb-4 p-5 flex flex-col justify-between shadow-xs filter grayscale-[30%] group-hover:grayscale-0 transition-all"
                         style="background: {{ $gradient }};">
                        
                        <div class="flex items-center justify-between">
                            <span class="text-[10px] font-bold uppercase tracking-wider px-2.5 py-1 rounded-full backdrop-blur-md {{ $badgeColor }}">
                                {{ $template->name }}
                            </span>

                            <span class="text-[10px] font-bold uppercase px-2 py-0.5 rounded-full border {{ $template->tier_badge_class }}">
                                {{ $template->tier_label }}
                            </span>
                        </div>

                        <div class="text-center py-2 bg-stone-950/60 backdrop-blur-xs rounded-xl text-white">
                            <span class="text-xs font-bold uppercase tracking-wider block">🔒 Tema Terkunci</span>
                            <span class="text-[10px] text-stone-300">Khusus {{ $template->tier_label }}</span>
                        </div>

                        <div class="text-center text-[10px] opacity-75 uppercase tracking-widest text-white">
                            Klik untuk Buka Tema ↗
                        </div>
                    </div>

                    <div class="flex items-center justify-between gap-2">
                        <h2 class="text-base font-semibold text-stone-700">{{ $template->name }}</h2>
                        <span class="text-[10px] font-semibold px-2 py-0.5 rounded-md border {{ $template->tier_badge_class }}">
                            {{ $template->tier_label }}
                        </span>
                    </div>
                    <p class="text-xs text-stone-400 mt-1 leading-relaxed">{{ $template->description }}</p>
                </div>

                <div class="mt-4 pt-3 border-t border-stone-200 flex items-center justify-between">
                    <span class="text-[11px] text-stone-500 font-medium">
                        Terkunci di Paket {{ $couple->plan_label }}
                    </span>
                    <span class="text-xs font-bold text-amber-700 group-hover:text-amber-800 underline">
                        Buka Tema ↗
                    </span>
                </div>
            </div>
            @endif
        </div>
        @endforeach
    </div>

    <div class="pt-4 flex flex-col sm:flex-row items-center justify-between gap-4">
        <a href="{{ route('invite.show', $couple) }}" target="_blank"
           class="text-xs text-stone-600 hover:text-stone-900 underline font-medium order-2 sm:order-1">
            Lihat hasil tampilan undangan saat ini ↗
        </a>

        <button type="submit" id="save-theme"
                class="w-full sm:w-auto px-8 py-3 bg-stone-900 text-white text-xs font-semibold uppercase tracking-wider rounded-xl hover:bg-stone-800 transition-colors shadow-xs order-1 sm:order-2">
            Simpan Perubahan Tema
        </button>
    </div>
</form>

@endsection
