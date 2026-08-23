<section class="py-20 px-6">
    <div class="max-w-2xl mx-auto text-center">
        <p class="font-sans text-xs tracking-[0.3em] uppercase mb-4 opacity-60" style="color: var(--c-accent);">{{ $couple->getSectionTitle('location', 'Lokasi Acara') }}</p>
        <div class="h-px w-12 mx-auto mb-6" style="background-color: var(--c-primary);"></div>

        @if($couple->venue_name)
        <h3 class="font-invitation text-2xl mb-1" style="color: var(--c-charcoal, #333);">
            {{ $couple->venue_name }}
        </h3>
        @endif

        @if($couple->venue_address)
        <p class="font-sans text-sm opacity-60 mb-8" style="color: var(--c-accent);">{{ $couple->venue_address }}</p>
        @endif

        {{-- Leaflet map (if coordinates exist) --}}
        @if($couple->venue_lat && $couple->venue_lng)
        <div id="venue-map" class="w-full h-72 rounded-sm overflow-hidden shadow-md mb-6"></div>
        @endif

        {{-- Navigation button --}}
        @if($couple->maps_url)
        <a href="{{ $couple->maps_url }}"
           target="_blank" rel="noopener"
           class="inline-flex items-center gap-2 font-sans text-sm px-6 py-3 rounded-full transition-opacity hover:opacity-80"
           style="background-color: var(--c-primary); color: white;">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
            </svg>
            Buka di Google Maps
        </a>
        @endif
    </div>
</section>

@if($couple->venue_lat && $couple->venue_lng)
@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        var lat = {{ $couple->venue_lat }};
        var lng = {{ $couple->venue_lng }};
        var map = L.map('venue-map', { zoomControl: true, scrollWheelZoom: false }).setView([lat, lng], 16);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '© <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>',
            maxZoom: 19,
        }).addTo(map);

        var icon = L.divIcon({
            html: `<div style="background:var(--c-primary);width:16px;height:16px;border-radius:50%;border:3px solid white;box-shadow:0 2px 8px rgba(0,0,0,0.3);"></div>`,
            className: '',
            iconSize: [16, 16],
            iconAnchor: [8, 8],
        });

        L.marker([lat, lng], { icon: icon })
            .addTo(map)
            .bindPopup('<b>{{ addslashes($couple->venue_name ?? "Lokasi Acara") }}</b><br>{{ addslashes($couple->venue_address ?? "") }}')
            .openPopup();
    });
</script>
@endpush
@endif
