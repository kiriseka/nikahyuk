{{-- ─── ROYAL EMERALD FLOATING AUDIO PLAYER ────────────────────────── --}}
@php
    $musicSrc = $couple->music_url ?: ($couple->musicTrack?->file_url ? Storage::url($couple->musicTrack->file_url) : '');
@endphp

@if($musicSrc)
<div x-show="opened"
     x-transition:enter="transition ease-out duration-500"
     x-transition:enter-start="opacity-0 scale-75"
     x-transition:enter-end="opacity-100 scale-100"
     class="fixed top-4 right-4 z-40">

    <audio id="bg-music" loop preload="auto">
        <source src="{{ $musicSrc }}" type="audio/mpeg">
        Your browser does not support the audio element.
    </audio>

    <button type="button"
            @click="toggleAudio()"
            class="relative w-11 h-11 sm:w-12 sm:h-12 rounded-full border-2 border-[#d4af37] bg-[#062b22]/90 shadow-2xl backdrop-blur-md flex items-center justify-center text-[#d4af37] hover:scale-110 active:scale-95 transition-transform cursor-pointer"
            aria-label="Toggle Audio Background Music">
        
        {{-- Rotating Disc Animation --}}
        <div class="absolute inset-0 rounded-full border border-[#d4af37]/30"
             :class="audioPlaying ? 'animate-spin' : ''"
             style="animation-duration: 4s;"></div>

        {{-- Play / Pause Icon --}}
        <template x-if="audioPlaying">
            <svg class="w-5 h-5 text-[#fef08a]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.536 8.464a5 5 0 010 7.072m2.828-9.9a9 9 0 010 12.728M5.586 15H4a1 1 0 01-1-1v-4a1 1 0 011-1h1.586l4.707-4.707C10.923 3.663 12 4.109 12 5v14c0 .891-1.077 1.337-1.707.707L5.586 15z"/>
            </svg>
        </template>
        <template x-if="!audioPlaying">
            <svg class="w-5 h-5 text-[#8fa39e]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5.586 15H4a1 1 0 01-1-1v-4a1 1 0 011-1h1.586l4.707-4.707C10.923 3.663 12 4.109 12 5v14c0 .891-1.077 1.337-1.707.707L5.586 15z"/>
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2"/>
            </svg>
        </template>

    </button>
</div>
@endif
