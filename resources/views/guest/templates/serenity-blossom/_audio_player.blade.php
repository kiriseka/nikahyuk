{{-- ─── AMBIENT AUDIO PLAYER ────────────────────────────────── --}}
@if($couple->hasSection('music') && !empty($couple->music_url))
<div x-show="opened"
     x-transition:enter="transition ease-out duration-500 delay-300"
     x-transition:enter-start="opacity-0 scale-50"
     x-transition:enter-end="opacity-100 scale-100"
     class="fixed top-5 right-5 z-40">

    <button type="button"
            @click="toggleAudio()"
            class="group relative w-11 h-11 sm:w-12 sm:h-12 rounded-full bg-white/85 backdrop-blur-md border border-pink-200/90 shadow-xl shadow-pink-900/10 flex items-center justify-center text-stone-800 transition-transform hover:scale-110 cursor-pointer overflow-hidden">
        
        {{-- Spinning Blossom Vinyl Disc --}}
        <div class="absolute inset-0 flex items-center justify-center"
             :class="isPlaying ? 'animate-spin-slow' : ''">
            <span class="text-xl sm:text-2xl select-none">🌸</span>
        </div>

        {{-- Center Music Note Badge --}}
        <div class="relative z-10 w-5 h-5 rounded-full bg-gradient-to-tr from-[#d87a88] to-[#537a99] text-white flex items-center justify-center shadow-2xs">
            <template x-if="isPlaying">
                <svg class="w-2.5 h-2.5 fill-current animate-pulse" viewBox="0 0 24 24">
                    <path d="M12 3v10.55c-.59-.34-1.27-.55-2-.55-2.21 0-4 1.79-4 4s1.79 4 4 4 4-1.79 4-4V7h4V3h-6z"/>
                </svg>
            </template>
            <template x-if="!isPlaying">
                <svg class="w-2.5 h-2.5 fill-current" viewBox="0 0 24 24">
                    <path d="M4.27 3L3 4.27l9 9v.28c-.59-.34-1.27-.55-2-.55-2.21 0-4 1.79-4 4s1.79 4 4 4 4-1.79 4-4v-1.73l4.27 4.27L19.54 21 20.81 19.73 4.27 3zM14 7h4V3h-6v5.18l2 2V7z"/>
                </svg>
            </template>
        </div>
    </button>

    {{-- Native HTML5 Audio Tag --}}
    <audio id="ambient-audio" preload="auto" loop>
        <source src="{{ $couple->music_url }}" type="audio/mpeg">
    </audio>
</div>
@endif
