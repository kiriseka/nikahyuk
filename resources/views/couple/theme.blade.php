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
            $gradient = match ($template->slug) {
                'modern' => 'linear-gradient(135deg, #1a1a2e 0%, #16213e 50%, #e94560 100%)',
                'rustic' => 'linear-gradient(135deg, #faf6f0 0%, #f0e9dc 50%, #7c6043 100%)',
                default => 'linear-gradient(135deg, #fbf8f3 0%, #f5f0ea 50%, #c9a87c 100%)',
            };
            $textColor = $template->slug === 'modern' ? '#ffffff' : '#292524';
            $badgeColor = $template->slug === 'modern' ? 'bg-red-500/20 text-red-300' : ($template->slug === 'rustic' ? 'bg-amber-800/10 text-amber-900' : 'bg-stone-800/10 text-stone-800');
        @endphp
        <label class="relative cursor-pointer group block">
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

                            <div class="w-6 h-6 rounded-full border-2 border-white bg-white/40 flex items-center justify-center peer-checked:bg-stone-900 transition-colors">
                                <svg class="w-3.5 h-3.5 text-stone-900" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/>
                                </svg>
                            </div>
                        </div>

                        <div class="text-center" style="color: {{ $textColor }};">
                            <p class="text-xs uppercase tracking-widest opacity-70">Undangan Pernikahan</p>
                            <p class="text-2xl font-light italic mt-0.5" style="font-family: 'Cormorant Garamond', serif;">
                                {{ $couple->bride_name }} & {{ $couple->groom_name }}
                            </p>
                        </div>

                        <div class="text-center text-[10px] opacity-60 uppercase tracking-widest" style="color: {{ $textColor }};">
                            Mobile Responsive
                        </div>
                    </div>

                    <h2 class="text-base font-semibold text-stone-900">{{ $template->name }}</h2>
                    <p class="text-xs text-stone-500 mt-1 leading-relaxed">{{ $template->description }}</p>
                </div>

                <div class="mt-4 pt-3 border-t border-stone-100 flex items-center justify-between">
                    <span class="text-xs font-semibold text-stone-400 group-hover:text-stone-700 transition-colors">
                        Pilih Tema Ini
                    </span>
                    <span class="text-xs font-bold text-stone-900 peer-checked:inline hidden">
                        ✓ Aktif
                    </span>
                </div>
            </div>
        </label>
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
