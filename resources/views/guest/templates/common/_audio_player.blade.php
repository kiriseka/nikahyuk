@if($couple->hasSection('music') && !empty($couple->music_url))
{{-- Floating Background Audio Player --}}
<div x-data="{
        playing: false,
        audio: null,
        init() {
            this.audio = document.getElementById('bg-music-audio');
            if (this.audio) {
                this.audio.volume = 0.6;
            }
        },
        togglePlay() {
            if (!this.audio) {
                this.audio = document.getElementById('bg-music-audio');
            }
            if (this.audio.paused) {
                this.audio.play().then(() => {
                    this.playing = true;
                }).catch(e => {
                    console.log('Audio autoplay prevented:', e);
                });
            } else {
                this.audio.pause();
                this.playing = false;
            }
        }
     }"
     class="fixed bottom-6 right-6 z-50">

    <audio id="bg-music-audio" loop preload="auto">
        <source src="{{ $couple->music_url }}" type="audio/mpeg">
        <source src="{{ $couple->music_url }}" type="audio/mp3">
    </audio>

    <button type="button"
            @click="togglePlay()"
            class="relative w-12 h-12 sm:w-14 sm:h-14 rounded-full shadow-2xl flex items-center justify-center transition-all duration-300 transform hover:scale-105 focus:outline-none"
            :class="playing ? 'bg-stone-900 text-amber-300 ring-4 ring-amber-400/30' : 'bg-stone-800 text-stone-300 opacity-90'"
            title="Putar / Jeda Musik Latar">

        {{-- Rotating Disc Icon when playing --}}
        <div :class="playing ? 'animate-spin' : ''" style="animation-duration: 4s;">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 sm:h-7 sm:w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M9 19V6l12-3v13M9 19c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zm12-3c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zM9 10l12-3"/>
            </svg>
        </div>

        {{-- Subtle pulse wave when active --}}
        <span x-show="playing"
              class="absolute -top-1 -right-1 flex h-3.5 w-3.5">
            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-amber-400 opacity-75"></span>
            <span class="relative inline-flex rounded-full h-3.5 w-3.5 bg-amber-500"></span>
        </span>
    </button>
</div>
@endif
