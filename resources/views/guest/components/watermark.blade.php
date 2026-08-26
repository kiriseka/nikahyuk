@if($couple->shouldShowWatermark())
<div class="py-8 px-4 text-center bg-stone-900/90 text-stone-300 border-t border-stone-800/80 relative z-20 select-none">
    <div class="max-w-md mx-auto flex flex-col items-center gap-2">
        <a href="{{ config('app.url', 'https://temanhidup.my.id') }}" target="_blank" rel="noopener"
           class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-stone-800/90 hover:bg-stone-800 border border-stone-700/80 text-xs text-stone-300 hover:text-amber-300 transition-all shadow-xs group">
            <span class="text-[11px] text-stone-400">Dibuat dengan</span>
            <img src="{{ asset('assets/brand/logo-white.png') }}" alt="TemanHidup" class="h-5 w-auto object-contain">
            <span class="text-[10px] text-stone-500 group-hover:text-stone-300 font-mono tracking-normal">↗</span>
        </a>
        <p class="text-[11px] text-stone-500 font-light tracking-wide">
            Platform Undangan Pernikahan Digital Eksklusif & Modern
        </p>
    </div>
</div>
@endif
