{{-- ─── CELESTIAL STARLIGHT AUDIO PLAYER ────────────────────────── --}}
@if($couple->hasSection('music') && !empty($couple->music_url))
<div class="fixed top-5 right-5 z-40">
    <audio id="ambient-audio" src="{{ $couple->music_url }}" loop preload="auto"></audio>
    <button type="button"
            @click="toggleAudio()"
            class="w-11 h-11 rounded-full bg-[#11162b]/90 border border-[#fde047]/50 text-[#fde047] flex items-center justify-center shadow-2xl backdrop-blur-md hover:scale-105 active:scale-95 transition-all">
        <template x-if="isPlaying">
            <svg class="w-5 h-5 animate-spin" style="animation-duration: 4s;" fill="currentColor" viewBox="0 0 24 24">
                <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 14.5c-2.49 0-4.5-2.01-4.5-4.5S9.51 7.5 12 7.5s4.5 2.01 4.5 4.5-2.01 4.5-4.5 4.5zm0-5.5c-.55 0-1 .45-1 1s.45 1 1 1 1-.45 1-1-.45-1-1-1z"/>
            </svg>
        </template>
        <template x-if="!isPlaying">
            <svg class="w-5 h-5 opacity-70" fill="currentColor" viewBox="0 0 24 24">
                <path d="M4.27 3L3 4.27l9 9v.28c-.59-.34-1.27-.55-2-.55-2.21 0-4 1.79-4 4s1.79 4 4 4 4-1.79 4-4v-1.73L19.73 21 21 19.73 4.27 3zM14 7h4V3h-6v5.18l2 2z"/>
            </svg>
        </template>
    </button>
</div>
@endif
