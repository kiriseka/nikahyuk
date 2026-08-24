{{-- Virtual Photobooth Floating Button on Guest Invitation Page --}}
@if($couple->canUsePhotobooth())
@php
    $photoboothLink = route('photobooth.studio', [
        'couple' => $couple,
        't' => request()->query('t'),
        'to' => request()->query('to')
    ]);
@endphp

<div class="fixed top-32 right-5 z-40 sm:top-36 sm:right-6">
    <a href="{{ $photoboothLink }}"
       target="_blank"
       class="relative w-11 h-11 sm:w-12 sm:h-12 rounded-full bg-stone-900/95 text-white border border-amber-400/60 shadow-xl backdrop-blur-md flex items-center justify-center transition-all duration-300 transform hover:scale-105 active:scale-95 focus:outline-none cursor-pointer group"
       title="Buka Virtual Photobooth & Twibbon">
        
        <span class="text-lg sm:text-xl group-hover:scale-110 transition-transform">📸</span>

        {{-- Subtle Gold Accent Dot --}}
        <span class="absolute -top-0.5 -right-0.5 flex h-3 w-3">
            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-amber-400 opacity-75"></span>
            <span class="relative inline-flex rounded-full h-3 w-3 bg-amber-500"></span>
        </span>
    </a>
</div>
@endif
