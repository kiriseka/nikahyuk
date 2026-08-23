{{-- ─── FLOATING AUDIO PLAYER (SUNDA BLUE) ──────────────────── --}}
@if($couple->hasSection('music') && !empty($couple->music_url))
<div x-data="{
         playing: false,
         audio: null,
         init() {
             this.audio = document.getElementById('bg-music-sunda');
             window.addEventListener('start-audio', () => {
                 if (this.audio) {
                     this.audio.play().then(() => {
                         this.playing = true;
                     }).catch(err => {
                         console.log('Audio autoplay prevented:', err);
                     });
                 }
             });
         },
         toggle() {
             if (!this.audio) return;
             if (this.playing) {
                 this.audio.pause();
                 this.playing = false;
             } else {
                 this.audio.play().then(() => {
                     this.playing = true;
                 }).catch(err => {
                     console.log('Audio playback error:', err);
                 });
             }
         }
     }"
     x-show="opened"
     x-transition:enter="transition ease-out duration-500 delay-500"
     x-transition:enter-start="opacity-0 scale-50"
     x-transition:enter-end="opacity-100 scale-100"
     class="fixed top-6 right-6 z-40">

    {{-- Native Hidden Audio Element --}}
    <audio id="bg-music-sunda" loop preload="auto">
        <source src="{{ $couple->music_url }}" type="audio/mpeg">
    </audio>

    {{-- Floating Player Button --}}
    <button type="button"
            @click="toggle()"
            :title="playing ? 'Jeda Musik' : 'Putar Musik'"
            class="relative w-12 h-12 rounded-full bg-gradient-to-br from-[#354a59] to-[#1a2832] text-[#f5e6a3] border-2 border-[#d4af37] shadow-2xl flex items-center justify-center transition-transform hover:scale-110 active:scale-95 cursor-pointer">
        
        {{-- Spinning Gold Vinyl Ring --}}
        <div class="absolute inset-0 rounded-full border border-dashed border-[#f5e6a3]/60"
             :class="{ 'animate-spin': playing }"
             style="animation-duration: 4s;"></div>

        {{-- Vinyl Disc Grooves --}}
        <div class="absolute w-8 h-8 rounded-full border border-[#f5e6a3]/40"
             :class="{ 'animate-spin': playing }"
             style="animation-duration: 4s;"></div>

        {{-- Center Music Note / Pause Icon --}}
        <template x-if="playing">
            <svg class="w-4 h-4 text-[#f5e6a3]" fill="currentColor" viewBox="0 0 24 24">
                <path d="M6 19h4V5H6v14zm8-14v14h4V5h-4z"/>
            </svg>
        </template>
        <template x-if="!playing">
            <svg class="w-4 h-4 text-[#f5e6a3] ml-0.5" fill="currentColor" viewBox="0 0 24 24">
                <path d="M8 5v14l11-7z"/>
            </svg>
        </template>
    </button>
</div>
@endif
