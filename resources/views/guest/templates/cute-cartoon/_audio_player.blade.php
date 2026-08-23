{{-- ─── CUTE CARTOON AUDIO PLAYER ────────────────────────── --}}
@if($couple->hasSection('music') && !empty($couple->music_url))
<div class="fixed top-5 right-5 z-40">
    <audio id="ambient-audio" src="{{ $couple->music_url }}" loop preload="auto"></audio>
    <button type="button"
            @click="toggleAudio()"
            class="w-11 h-11 rounded-full bg-white/90 border-2 border-[#f472b6] text-[#f472b6] flex items-center justify-center shadow-lg backdrop-blur-md hover:scale-110 active:scale-95 transition-all">
        <template x-if="isPlaying">
            <span class="text-lg animate-spin" style="animation-duration: 3s;">🎵</span>
        </template>
        <template x-if="!isPlaying">
            <span class="text-base opacity-70">🔇</span>
        </template>
    </button>
</div>
@endif
