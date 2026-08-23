@extends('guest.layouts.invitation')

@push('head')
<style>
    :root {
        --c-primary: #1a1a2e;
        --c-secondary: #16213e;
        --c-accent: #e94560;
        --font-invitation: 'Poppins', sans-serif;
    }
    @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&family=Playfair+Display:ital,wght@0,400;1,400&display=swap');
    body { font-family: 'Poppins', sans-serif; background-color: #1a1a2e; color: #f0f0f0; }
    .font-invitation { font-family: 'Playfair Display', serif; }
</style>
@endpush

@section('content')

{{-- HERO --}}
<section class="relative min-h-screen flex flex-col items-center justify-center text-center overflow-hidden px-6"
         style="background: linear-gradient(135deg, #1a1a2e 0%, #16213e 50%, #0f3460 100%);">

    {{-- Animated circles --}}
    <div class="absolute inset-0 overflow-hidden pointer-events-none" aria-hidden="true">
        <div class="absolute -top-20 -right-20 w-96 h-96 rounded-full opacity-10" style="background: radial-gradient(circle, #e94560, transparent);"></div>
        <div class="absolute -bottom-20 -left-20 w-96 h-96 rounded-full opacity-10" style="background: radial-gradient(circle, #0f3460, transparent);"></div>
    </div>

    <div class="relative z-10 py-20 max-w-lg mx-auto">
        @if($guestName)
        <p class="text-xs tracking-[0.4em] uppercase mb-6 opacity-60 text-gray-300">Dear</p>
        <p class="font-invitation text-2xl italic mb-8" style="color: #e94560;">{{ $guestName }}</p>
        @endif

        <p class="text-xs tracking-[0.4em] uppercase mb-10 opacity-50 text-gray-400">You are invited to celebrate</p>

        <h1 class="font-invitation text-6xl md:text-8xl leading-none mb-3 text-white">
            {{ $couple->bride_name }}
        </h1>
        <p class="text-3xl font-thin my-3" style="color: #e94560;">&amp;</p>
        <h1 class="font-invitation text-6xl md:text-8xl leading-none mb-12 text-white">
            {{ $couple->groom_name }}
        </h1>

        @if($couple->wedding_date)
        <div class="inline-flex items-center gap-4">
            <div class="h-px w-8 opacity-30 bg-white"></div>
            <span class="text-sm tracking-widest uppercase text-gray-300">
                {{ $couple->wedding_date->translatedFormat('d F Y') }}
            </span>
            <div class="h-px w-8 opacity-30 bg-white"></div>
        </div>
        @endif

        @if($couple->venue_name)
        <p class="mt-4 text-sm opacity-50 text-gray-400">{{ $couple->venue_name }}</p>
        @endif

        <div class="mt-16 flex flex-col items-center gap-2 opacity-40 animate-bounce">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 9l-7 7-7-7"/>
            </svg>
        </div>
    </div>
</section>

{{-- COUNTDOWN --}}
@include('guest.templates.common._countdown', ['couple' => $couple])

@if($couple->hasSection('story') && !empty($couple->story))
<section class="py-20 px-6 text-center" style="background-color: #16213e;">
    <p class="text-xs tracking-[0.3em] uppercase mb-4 opacity-40 text-gray-400">{{ $couple->getSectionTitle('story', 'Our Story') }}</p>
    <div class="h-px w-8 mx-auto mb-8 opacity-30 bg-white"></div>
    <p class="font-invitation text-lg italic leading-relaxed max-w-xl mx-auto text-gray-300">
        {!! nl2br(e($couple->story)) !!}
    </p>
</section>
@endif

@if($couple->hasSection('events') && $couple->events->isNotEmpty())
<section class="py-20 px-6" style="background-color: #1a1a2e;">
    <div class="max-w-lg mx-auto text-center">
        <p class="text-xs tracking-[0.3em] uppercase mb-12 opacity-40 text-gray-400">{{ $couple->getSectionTitle('events', 'Acara') }}</p>
        <div class="space-y-8">
            @foreach($couple->events as $event)
            <div class="border-l-2 pl-6 text-left" style="border-color: #e94560;">
                <h3 class="font-invitation text-2xl text-white">{{ $event->title }}</h3>
                <p class="text-sm mt-1" style="color: #e94560;">
                    {{ $event->start_time->translatedFormat('d F Y') }} · {{ $event->start_time->format('H:i') }} WIB
                </p>
                @if($event->location)
                <p class="text-xs mt-1 opacity-50 text-gray-400">{{ $event->location }}</p>
                @endif
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif

@if($couple->hasSection('location') && ($couple->venue_name || $couple->venue_address || ($couple->venue_lat && $couple->venue_lng)))
<section class="py-20 px-6" style="background-color: #16213e;">
    <div class="max-w-2xl mx-auto text-center">
        <p class="text-xs tracking-[0.3em] uppercase mb-8 opacity-40 text-gray-400">{{ $couple->getSectionTitle('location', 'Lokasi') }}</p>
        <h3 class="font-invitation text-2xl text-white mb-2">{{ $couple->venue_name }}</h3>
        <p class="text-sm opacity-50 text-gray-400 mb-8">{{ $couple->venue_address }}</p>
        @if($couple->venue_lat && $couple->venue_lng)
        <div id="venue-map" class="w-full h-64 rounded-lg overflow-hidden mb-6 opacity-90"></div>
        <a href="https://www.google.com/maps/dir/?api=1&destination={{ $couple->venue_lat }},{{ $couple->venue_lng }}"
           target="_blank" rel="noopener"
           class="inline-flex items-center gap-2 text-sm px-6 py-3 rounded-full text-white transition-opacity hover:opacity-80"
           style="background-color: #e94560;">
            📍 Buka di Google Maps
        </a>
        @else
        <a href="https://www.google.com/maps/search/?api=1&query={{ urlencode($couple->venue_name . ' ' . $couple->venue_address) }}"
           target="_blank" rel="noopener"
           class="inline-flex items-center gap-2 text-sm px-6 py-3 rounded-full text-white transition-opacity hover:opacity-80"
           style="background-color: #e94560;">
            📍 Buka di Google Maps
        </a>
        @endif
    </div>
</section>
@if($couple->venue_lat && $couple->venue_lng)
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    var map = L.map('venue-map', { scrollWheelZoom: false }).setView([{{ $couple->venue_lat }}, {{ $couple->venue_lng }}], 16);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { attribution: '© OpenStreetMap' }).addTo(map);
    L.marker([{{ $couple->venue_lat }}, {{ $couple->venue_lng }}]).addTo(map)
        .bindPopup('<b>{{ addslashes($couple->venue_name) }}</b>').openPopup();
});
</script>
@endpush
@endif
@endif

@if($couple->hasSection('gallery') && $couple->galleryPhotos->isNotEmpty())
<section class="py-20 px-6" style="background-color: #1a1a2e;">
    <div class="max-w-4xl mx-auto text-center">
        <p class="text-xs tracking-[0.3em] uppercase mb-12 opacity-40 text-gray-400">{{ $couple->getSectionTitle('gallery', 'Gallery') }}</p>
        <div class="grid grid-cols-2 md:grid-cols-3 gap-3">
            @foreach($couple->galleryPhotos as $photo)
            <div class="overflow-hidden rounded-lg group">
                <img src="{{ $photo->url }}" alt="{{ $photo->caption ?? 'Photo' }}" loading="lazy"
                     class="w-full h-48 object-cover transition-transform duration-500 group-hover:scale-110">
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif

@if($couple->hasSection('gift') && $couple->giftAccounts->isNotEmpty())
<section class="py-20 px-6" style="background-color: #16213e;">
    <div class="max-w-md mx-auto text-center">
        <p class="text-xs tracking-[0.3em] uppercase mb-12 opacity-40 text-gray-400">{{ $couple->getSectionTitle('gift', 'Gift / Angpao') }}</p>
        <div class="space-y-4">
            @foreach($couple->giftAccounts as $account)
            <div class="border rounded-lg p-5 text-left" style="border-color: #e94560; border-opacity: 0.3;">
                <p class="text-xs uppercase opacity-50 text-gray-400 mb-1">{{ $account->bank_name }}</p>
                <p class="font-invitation text-xl text-white">{{ $account->account_number }}</p>
                <p class="text-sm opacity-60 text-gray-400 mt-1">a.n. {{ $account->account_name }}</p>
                <button onclick="navigator.clipboard.writeText('{{ $account->account_number }}').then(() => { this.textContent = '✓ Copied'; setTimeout(() => this.textContent = 'Copy', 2000); })"
                        class="mt-3 text-xs px-4 py-1.5 rounded-full border transition-colors"
                        style="border-color: #e94560; color: #e94560;">Copy</button>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif

@if($couple->hasSection('rsvp'))
<section class="py-20 px-6" style="background-color: #1a1a2e;" id="rsvp">
    <div class="max-w-md mx-auto text-center">
        <p class="text-xs tracking-[0.3em] uppercase mb-12 opacity-40 text-gray-400">{{ $couple->getSectionTitle('rsvp', 'RSVP') }}</p>
        @livewire('rsvp-form', ['couple' => $couple, 'prefillName' => $guestName])
    </div>
</section>
@endif

@if($couple->hasSection('guestbook'))
<section class="py-20 px-6" style="background-color: #16213e;" id="guestbook">
    <div class="max-w-xl mx-auto text-center">
        <p class="text-xs tracking-[0.3em] uppercase mb-12 opacity-40 text-gray-400">{{ $couple->getSectionTitle('guestbook', 'Ucapan & Doa') }}</p>
        @livewire('guestbook-wall', ['couple' => $couple, 'prefillName' => $guestName])
    </div>
</section>
@endif

{{-- BACKGROUND AUDIO PLAYER --}}
@include('guest.templates.common._audio_player', ['couple' => $couple])

<footer class="py-8 text-center text-xs opacity-30 text-gray-400" style="background-color: #1a1a2e;">
    Made with ❤️ using NikahYuk · nikahyuk.my.id
</footer>

@endsection
