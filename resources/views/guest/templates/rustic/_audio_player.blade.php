{{-- ─── RUSTIC FLOATING AUDIO PLAYER ───────────────────────────── --}}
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
            class="w-12 h-12 rounded-full bg-[#fdfbf7] border-2 border-dashed border-[#7c6043] text-[#7c6043] shadow-md flex items-center justify-center transition-all duration-300 hover:scale-110 active:scale-95 cursor-pointer hover:bg-[#7c6043] hover:text-white"
            title="Putar / Jeda Musik">
        <span x-show="!isPlaying" class="text-lg">🎵</span>
        <span x-show="isPlaying" class="text-lg animate-spin" style="animation-duration: 4s;">💿</span>
    </button>
</div>
@endif
