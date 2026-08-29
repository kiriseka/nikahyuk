{{-- ─── MODERN FLOATING AUDIO PLAYER ───────────────────────────── --}}
@if($couple->music_url)
<div x-data="{ isPlaying: false }"
     x-init="
        window.addEventListener('start-audio', () => {
            const audio = document.getElementById('ambient-audio');
            if (audio) {
                audio.play().then(() => isPlaying = true).catch(() => isPlaying = false);
            }
        });
     "
     class="fixed bottom-24 right-5 z-40">
    <audio id="ambient-audio" src="{{ $couple->music_url }}" loop preload="auto"></audio>
    <button type="button"
            @click="
                const audio = document.getElementById('ambient-audio');
                if (audio) {
                    if (isPlaying) {
                        audio.pause();
                        isPlaying = false;
                    } else {
                        audio.play().then(() => isPlaying = true);
                    }
                }
            "
            class="w-12 h-12 rounded-full bg-[#16213e]/90 backdrop-blur-md border border-[#e94560]/50 text-white shadow-xl flex items-center justify-center transition-all duration-300 hover:scale-110 active:scale-95 cursor-pointer hover:bg-[#e94560]"
            title="Putar / Jeda Musik">
        <span x-show="!isPlaying" class="text-lg">🎵</span>
        <span x-show="isPlaying" class="text-lg animate-spin" style="animation-duration: 4s;">💿</span>
    </button>
</div>
@endif
