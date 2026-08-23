@extends('guest.layouts.invitation')

@push('head')
<style>
    :root {
        --c-primary: #7c6043;
        --c-secondary: #faf6f0;
        --c-accent: #5c4a35;
        --font-invitation: 'IM Fell English', serif;
    }
    @import url('https://fonts.googleapis.com/css2?family=IM+Fell+English:ital@0;1&family=Lora:ital,wght@0,400;0,600;1,400&display=swap');
    body { font-family: 'Lora', serif; background-color: #faf6f0; color: #5c4a35; }
    .font-invitation { font-family: 'IM Fell English', serif; }
    .rustic-divider { background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 10'%3E%3Cpath d='M0 5 Q25 0 50 5 Q75 10 100 5' stroke='%237c6043' stroke-width='1' fill='none' opacity='0.4'/%3E%3C/svg%3E"); background-repeat: no-repeat; background-position: center; background-size: 120px 10px; height: 10px; }
</style>
@endpush

@section('content')

{{-- HERO --}}
<section class="relative min-h-screen flex flex-col items-center justify-center text-center overflow-hidden px-6"
         style="background-color: #faf6f0; background-image: url('data:image/svg+xml,%3Csvg width=\'60\' height=\'60\' viewBox=\'0 0 60 60\' xmlns=\'http://www.w3.org/2000/svg\'%3E%3Cg fill=\'none\' fill-rule=\'evenodd\'%3E%3Cg fill=\'%237c6043\' fill-opacity=\'0.04\'%3E%3Cpath d=\'M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z\'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E');">

    <div class="py-20 max-w-lg mx-auto">
        @if($guestName)
        <p class="text-xs tracking-[0.3em] uppercase mb-4 opacity-60" style="color: var(--c-accent);">Kepada</p>
        <p class="font-invitation text-2xl italic mb-8" style="color: var(--c-primary);">{{ $guestName }}</p>
        @endif

        <p class="text-xs tracking-[0.25em] uppercase mb-8 opacity-50" style="color: var(--c-accent);">
            ~ Bismillahirrahmanirrahim ~
        </p>

        <p class="text-sm mb-6 opacity-60" style="color: var(--c-accent);">Dengan segenap cinta, kami mengundang Anda di hari bahagia</p>

        <h1 class="font-invitation text-5xl md:text-7xl leading-tight mb-2" style="color: var(--c-primary);">
            {{ $couple->bride_name }}
        </h1>
        <div class="rustic-divider my-4"></div>
        <p class="font-invitation text-2xl italic mb-2" style="color: var(--c-accent);">dan</p>
        <div class="rustic-divider my-4"></div>
        <h1 class="font-invitation text-5xl md:text-7xl leading-tight mb-10" style="color: var(--c-primary);">
            {{ $couple->groom_name }}
        </h1>

        @if($couple->wedding_date)
        <p class="font-invitation text-xl italic mb-2" style="color: var(--c-accent);">
            {{ $couple->wedding_date->translatedFormat('l, d F Y') }}
        </p>
        @endif
        @if($couple->venue_name)
        <p class="text-sm opacity-60" style="color: var(--c-accent);">{{ $couple->venue_name }}</p>
        @endif

        <div class="mt-16 flex flex-col items-center gap-1 opacity-40 animate-bounce">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" style="color: var(--c-primary);" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 9l-7 7-7-7"/>
            </svg>
        </div>
    </div>
</section>

{{-- COUNTDOWN --}}
@include('guest.templates.common._countdown', ['couple' => $couple])

@if($couple->hasSection('story') && !empty($couple->story))
<section class="py-20 px-6 text-center" style="background-color: #f0e9dc;">
    <p class="text-xs tracking-widest uppercase mb-4 opacity-60" style="color: var(--c-accent);">{{ $couple->getSectionTitle('story', 'Kisah Cinta') }}</p>
    <div class="rustic-divider mx-auto w-32 mb-8"></div>
    <p class="font-invitation text-lg italic leading-relaxed max-w-xl mx-auto" style="color: var(--c-primary);">
        {!! nl2br(e($couple->story)) !!}
    </p>
</section>
@endif

@if($couple->hasSection('events') && $couple->events->isNotEmpty())
<section class="py-20 px-6" style="background-color: #faf6f0;">
    <div class="max-w-lg mx-auto text-center">
        <p class="text-xs tracking-widest uppercase mb-4 opacity-60" style="color: var(--c-accent);">{{ $couple->getSectionTitle('events', 'Rangkaian Acara') }}</p>
        <div class="rustic-divider mx-auto w-32 mb-10"></div>
        <div class="space-y-10">
            @foreach($couple->events as $event)
            <div class="border rounded-sm p-6" style="border-color: #7c6043; border-opacity: 0.3; border-style: dashed;">
                <h3 class="font-invitation text-2xl mb-2" style="color: var(--c-primary);">{{ $event->title }}</h3>
                <p class="text-sm" style="color: var(--c-accent);">
                    {{ $event->start_time->translatedFormat('d F Y') }} · {{ $event->start_time->format('H:i') }} WIB
                </p>
                @if($event->location)
                <p class="text-xs mt-1 opacity-60" style="color: var(--c-accent);">{{ $event->location }}</p>
                @endif
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif

@if($couple->hasSection('location') && ($couple->venue_name || $couple->venue_address || ($couple->venue_lat && $couple->venue_lng)))
<section class="py-20 px-6" style="background-color: #f0e9dc;">
    <div class="max-w-2xl mx-auto text-center">
        <p class="text-xs tracking-widest uppercase mb-4 opacity-60" style="color: var(--c-accent);">{{ $couple->getSectionTitle('location', 'Lokasi') }}</p>
        <div class="rustic-divider mx-auto w-32 mb-6"></div>
        <h3 class="font-invitation text-2xl mb-1" style="color: var(--c-primary);">{{ $couple->venue_name }}</h3>
        <p class="text-sm opacity-60 mb-8" style="color: var(--c-accent);">{{ $couple->venue_address }}</p>
        @if($couple->venue_lat && $couple->venue_lng)
        <div id="venue-map" class="w-full h-64 rounded-sm overflow-hidden mb-6"></div>
        <a href="https://www.google.com/maps/dir/?api=1&destination={{ $couple->venue_lat }},{{ $couple->venue_lng }}"
           target="_blank" rel="noopener"
           class="inline-flex items-center gap-2 text-sm px-6 py-3 rounded-sm text-white"
           style="background-color: var(--c-primary);">
            📍 Petunjuk Arah
        </a>
        @else
        <a href="https://www.google.com/maps/search/?api=1&query={{ urlencode($couple->venue_name . ' ' . $couple->venue_address) }}"
           target="_blank" rel="noopener"
           class="inline-flex items-center gap-2 text-sm px-6 py-3 rounded-sm text-white"
           style="background-color: var(--c-primary);">
            📍 Petunjuk Arah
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
<section class="py-20 px-6" style="background-color: #faf6f0;">
    <div class="max-w-4xl mx-auto text-center">
        <p class="text-xs tracking-widest uppercase mb-12 opacity-60" style="color: var(--c-accent);">{{ $couple->getSectionTitle('gallery', 'Galeri') }}</p>
        <div class="columns-2 md:columns-3 gap-3 space-y-3">
            @foreach($couple->galleryPhotos as $photo)
            <div class="break-inside-avoid overflow-hidden rounded-sm shadow-sm border" style="border-color: #7c6043; border-opacity: 0.2;">
                <img src="{{ $photo->url }}" alt="{{ $photo->caption ?? 'Photo' }}" loading="lazy"
                     class="w-full h-auto object-cover">
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif

@if($couple->hasSection('gift') && $couple->giftAccounts->isNotEmpty())
<section class="py-20 px-6" style="background-color: #f0e9dc;">
    <div class="max-w-md mx-auto text-center">
        <p class="text-xs tracking-widest uppercase mb-4 opacity-60" style="color: var(--c-accent);">{{ $couple->getSectionTitle('gift', 'Hadiah / Angpao') }}</p>
        <div class="rustic-divider mx-auto w-32 mb-8"></div>
        <p class="font-invitation text-base italic mb-8 opacity-70" style="color: var(--c-accent);">
            Hadiah terbesar bagi kami adalah doa dan kehadiran Anda.
        </p>
        <div class="space-y-4">
            @foreach($couple->giftAccounts as $account)
            <div class="border p-5 text-left rounded-sm" style="border-color: #7c6043; border-style: dashed;">
                <p class="text-xs uppercase opacity-60 mb-1" style="color: var(--c-accent);">{{ $account->bank_name }}</p>
                <p class="font-invitation text-xl" style="color: var(--c-primary);">{{ $account->account_number }}</p>
                <p class="text-sm opacity-70 mt-0.5" style="color: var(--c-accent);">a.n. {{ $account->account_name }}</p>
                <button onclick="navigator.clipboard.writeText('{{ $account->account_number }}').then(() => { this.textContent = '✓'; setTimeout(() => this.textContent = 'Salin', 2000); })"
                        class="mt-3 text-xs border px-4 py-1.5 rounded-full" style="border-color: var(--c-primary); color: var(--c-primary);">
                    Salin
                </button>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif

@if($couple->hasSection('rsvp'))
<section class="py-20 px-6" style="background-color: #faf6f0;" id="rsvp">
    <div class="max-w-md mx-auto text-center">
        <p class="text-xs tracking-widest uppercase mb-4 opacity-60" style="color: var(--c-accent);">{{ $couple->getSectionTitle('rsvp', 'Konfirmasi Kehadiran') }}</p>
        <div class="rustic-divider mx-auto w-32 mb-10"></div>
        @livewire('rsvp-form', ['couple' => $couple, 'prefillName' => $guestName])
    </div>
</section>
@endif

@if($couple->hasSection('guestbook'))
<section class="py-20 px-6" style="background-color: #f0e9dc;" id="guestbook">
    <div class="max-w-xl mx-auto text-center">
        <p class="text-xs tracking-widest uppercase mb-4 opacity-60" style="color: var(--c-accent);">{{ $couple->getSectionTitle('guestbook', 'Ucapan & Doa') }}</p>
        <div class="rustic-divider mx-auto w-32 mb-10"></div>
        @livewire('guestbook-wall', ['couple' => $couple, 'prefillName' => $guestName])
    </div>
</section>
@endif

{{-- BACKGROUND AUDIO PLAYER --}}
@include('guest.templates.common._audio_player', ['couple' => $couple])

<footer class="py-8 text-center text-xs opacity-40" style="background-color: #faf6f0; color: var(--c-accent);">
    ~ NikahYuk · nikahyuk.my.id ~
</footer>

@endsection
