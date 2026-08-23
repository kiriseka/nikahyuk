{{-- ─── LOKASI & PETA / LOCATION MAP ───────────────────────── --}}
<section id="adressWrapper" class="relative py-20 px-6 overflow-hidden bg-[#637f94] text-white">
    <div class="relative z-10 max-w-xl mx-auto text-center">
        <p class="text-xs uppercase tracking-[0.25em] text-[#f2e8e8]/80 font-medium font-content mb-2">
            Peta Lokasi
        </p>
        <h2 class="font-title text-4xl sm:text-5xl text-[#f2e8e8] mb-8 drop-shadow-md">
            {{ $couple->getSectionTitle('location', 'Lokasi Acara') }}
        </h2>

        <div class="p-6 sm:p-8 rounded-3xl bg-[#f2e8e8] text-[#414e53] shadow-2xl border-2 border-[#414e53]/20">
            @if($couple->venue_name)
            <h3 class="font-title text-3xl text-[#414e53] font-bold mb-2">
                {{ $couple->venue_name }}
            </h3>
            @endif

            @if($couple->venue_address)
            <p class="font-content text-xs sm:text-sm text-[#45535e] leading-relaxed max-w-md mx-auto mb-6">
                {{ $couple->venue_address }}
            </p>
            @endif

            @if($couple->venue_lat && $couple->venue_lng)
            <div id="venue-map-sunda" class="w-full h-64 rounded-2xl overflow-hidden border-2 border-[#637f94]/40 shadow-inner mb-6 z-0"></div>

            <a href="https://www.google.com/maps/dir/?api=1&destination={{ $couple->venue_lat }},{{ $couple->venue_lng }}"
               target="_blank" rel="noopener"
               class="inline-flex items-center gap-2 px-6 py-3 rounded-xl bg-[#637f94] hover:bg-[#414e53] text-white text-xs font-content font-semibold transition-all transform hover:scale-105 shadow-md">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
                <span>Buka di Google Maps</span>
            </a>
            @else
            <a href="https://www.google.com/maps/search/?api=1&query={{ urlencode($couple->venue_name . ' ' . $couple->venue_address) }}"
               target="_blank" rel="noopener"
               class="inline-flex items-center gap-2 px-6 py-3 rounded-xl bg-[#637f94] hover:bg-[#414e53] text-white text-xs font-content font-semibold transition-all transform hover:scale-105 shadow-md">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
                <span>Buka di Google Maps</span>
            </a>
            @endif
        </div>
    </div>
</section>

@if($couple->venue_lat && $couple->venue_lng)
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    if (document.getElementById('venue-map-sunda')) {
        var map = L.map('venue-map-sunda', { scrollWheelZoom: false }).setView([{{ $couple->venue_lat }}, {{ $couple->venue_lng }}], 16);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { attribution: '© OpenStreetMap' }).addTo(map);
        L.marker([{{ $couple->venue_lat }}, {{ $couple->venue_lng }}]).addTo(map)
            .bindPopup('<b>{{ addslashes($couple->venue_name ?? "Lokasi Acara") }}</b>').openPopup();
    }
});
</script>
@endpush
@endif
