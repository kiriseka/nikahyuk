{{-- ─── CYBER NEON MAP SECTION ────────────────────────── --}}
<section id="location" class="relative text-center" data-aos="fade-up" data-builder-section="location" class="@if(!empty($isBuilder) && !$couple->hasSection('location')) builder-section-hidden @endif">
    <div class="mb-6">
        <p class="text-xs uppercase tracking-[0.3em] text-[#06b6d4] font-cyber font-bold mb-1">Koordinat &amp; Lokasi</p>
        <h2 class="font-syne text-2xl sm:text-3xl text-[#f8fafc] font-bold">
            {{ $couple->getSectionTitle('location', 'Lokasi Acara') }}
        </h2>
        <div class="w-16 h-0.5 bg-[#ec4899]/60 mx-auto mt-2"></div>
    </div>

    <div class="cn-card rounded-3xl p-6 sm:p-8 text-center relative overflow-hidden">
        @if($couple->venue_name)
            <h3 class="font-syne text-xl sm:text-2xl text-[#f8fafc] mb-2 font-bold"><span data-builder-field="venue_name">{{ $couple->venue_name }}</span></h3>
        @endif

        @if($couple->venue_address)
            <p class="text-xs sm:text-sm text-[#94a3b8] max-w-md mx-auto mb-6"><span data-builder-field="venue_address">{{ $couple->venue_address }}</span></p>
        @endif

        @if($couple->venue_lat && $couple->venue_lng)
        <div class="w-full h-64 sm:h-72 rounded-2xl overflow-hidden border border-[#06b6d4]/30 mb-6 shadow-inner" id="cn-leaflet-map"></div>
        @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const lat = {{ $couple->venue_lat }};
                const lng = {{ $couple->venue_lng }};
                const map = L.map('cn-leaflet-map', {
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
           class="inline-flex items-center gap-2 px-6 py-3 rounded-xl font-cyber font-bold text-xs sm:text-sm text-[#090d16] bg-gradient-to-r from-[#06b6d4] to-[#ec4899] hover:brightness-110 shadow-lg transition-all transform hover:scale-[1.02] border border-[#ec4899]/60">
            <svg class="w-4 h-4 text-[#090d16]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
            </svg>
            <span>Buka Navigasi (Google Maps)</span>
        </a>
        @endif
    </div>
</section>
