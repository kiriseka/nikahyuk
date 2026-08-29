{{-- ─── CUTE CARTOON MAP SECTION ────────────────────────── --}}
<section id="location" class="relative text-center" data-aos="fade-up" data-builder-section="location" class="@if(!empty($isBuilder) && !$couple->hasSection('location')) builder-section-hidden @endif">
    <div class="mb-6">
        <p class="text-xs uppercase tracking-wider text-[#f472b6] font-fredoka font-bold mb-1">Peta Lokasi</p>
        <h2 class="font-pacifico text-2xl sm:text-3xl text-[#1e293b]">
            {{ $couple->getSectionTitle('location', 'Lokasi Acara') }}
        </h2>
        <div class="w-16 h-1 bg-[#f472b6]/40 rounded-full mx-auto mt-2"></div>
    </div>

    <div class="cc-card p-6 sm:p-8 text-center relative overflow-hidden">
        @if($couple->venue_name)
            <h3 class="font-pacifico text-xl sm:text-2xl text-[#1e293b] mb-2"><span data-builder-field="venue_name">{{ $couple->venue_name }}</span></h3>
        @endif

        @if($couple->venue_address)
            <p class="text-xs sm:text-sm text-[#64748b] max-w-md mx-auto mb-6 font-fredoka"><span data-builder-field="venue_address">{{ $couple->venue_address }}</span></p>
        @endif

        @if($couple->venue_lat && $couple->venue_lng)
        <div class="w-full h-64 sm:h-72 rounded-2xl overflow-hidden border-2 border-[#f472b6]/30 mb-6 shadow-inner" id="cc-leaflet-map"></div>
        @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const lat = {{ $couple->venue_lat }};
                const lng = {{ $couple->venue_lng }};
                const map = L.map('cc-leaflet-map', {
                    center: [lat, lng],
                    zoom: 15,
                    scrollWheelZoom: false
                });

                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    attribution: '&copy; OpenStreetMap'
                }).addTo(map);

                L.marker([lat, lng]).addTo(map)
                    .bindPopup("<b>{{ $couple->venue_name ?? 'Lokasi Acara' }}</b><br>{{ $couple->venue_address ?? '' }}")
                    .openPopup();
            });
        </script>
        @endpush
        @endif

        @if($couple->maps_url)
        <a href="{{ $couple->maps_url }}"
           target="_blank"
           rel="noopener noreferrer"
           class="inline-flex items-center gap-2 px-6 py-3 rounded-2xl font-fredoka font-bold text-xs sm:text-sm text-white bg-gradient-to-r from-[#f472b6] via-[#c084fc] to-[#7dd3fc] hover:brightness-105 shadow-md transition-all transform hover:scale-[1.03] border border-white">
            <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
            </svg>
            <span>Buka Petunjuk Arah (Google Maps)</span>
        </a>
        @endif
    </div>
</section>
