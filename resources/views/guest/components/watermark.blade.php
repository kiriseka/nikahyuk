@if($couple->shouldShowWatermark())
<div class="py-8 px-4 text-center bg-stone-900/90 text-stone-300 border-t border-stone-800/80 relative z-20 select-none">
    <div class="max-w-md mx-auto flex flex-col items-center gap-2">
        <a href="{{ config('app.url', 'https://temanhidup.my.id') }}" target="_blank" rel="noopener"
           class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-stone-800/90 hover:bg-stone-800 border border-stone-700/80 text-xs text-stone-300 hover:text-amber-300 transition-all shadow-xs group">
            <span class="w-2 h-2 rounded-full bg-amber-400 animate-pulse"></span>
            <span class="font-light tracking-wider" style="font-family: 'Cormorant Garamond', serif; font-size: 0.95rem;">
                Dibuat dengan <strong class="font-normal text-amber-400">TemanHidup</strong>
            </span>
            <span class="text-[10px] text-stone-500 group-hover:text-stone-300 font-mono tracking-normal">↗</span>
        </a>
        <p class="text-[11px] text-stone-500 font-light tracking-wide">
            Platform Undangan Pernikahan Digital Eksklusif & Modern
        </p>
    </div>
</div>
@endif
