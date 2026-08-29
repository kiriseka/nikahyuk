{{-- ─── RUSTIC MAP SECTION ──────────────────────────────────────── --}}
<section id="location" data-builder-section="location" class="relative py-20 px-6 text-center @if(!empty($isBuilder) && !$couple->hasSection('location')) builder-section-hidden @endif" data-aos="fade-up">
    <div class="max-w-2xl mx-auto">
        <p data-builder-section="location" data-builder-part="subtitle" class="text-xs uppercase tracking-[0.3em] text-[#7c6043] font-semibold mb-2">
            {{ $couple->getSectionSubtitle('location', 'Denah & Lokasi') }}
        </p>
        <h2 data-builder-section="location" data-builder-part="title" class="font-serif text-3xl sm:text-4xl text-[#5c4a35] italic mb-3">
            {{ $couple->getSectionTitle('location', 'Lokasi Acara') }}
        </h2>
        <div class="w-16 h-0.5 bg-[#7c6043]/50 mx-auto mb-6"></div>
        <p data-builder-section="location" data-builder-part="content" data-multiline="true" class="text-xs sm:text-sm text-[#5c4a35] opacity-80 max-w-md mx-auto mb-8 leading-relaxed">
            {{ $couple->getSectionContent('location', 'Kehadiran dan doa restu Bapak/Ibu/Saudara/i sangat berarti bagi kami di lokasi berikut:') }}
        </p>

        <div class="bg-[#fdfbf7] rounded-3xl p-6 sm:p-8 border-2 border-dashed border-[#7c6043]/30 shadow-md text-center">
            @if($couple->venue_name)
                <h3 data-builder-field="venue_name" class="font-serif text-xl sm:text-2xl font-bold text-[#7c6043] mb-2">{{ $couple->venue_name }}</h3>
            @endif

            @if($couple->venue_address)
                <p data-builder-field="venue_address" class="text-xs sm:text-sm text-[#5c4a35] max-w-md mx-auto mb-6">{{ $couple->venue_address }}</p>
            @endif

            @if($couple->venue_lat && $couple->venue_lng)
            <div class="w-full h-64 sm:h-72 rounded-2xl overflow-hidden border border-[#7c6043]/30 mb-6 shadow-inner" id="rs-leaflet-map"></div>
            @push('scripts')
            <script>
                document.addEventListener('DOMContentLoaded', function() {
                    const lat = {{ $couple->venue_lat }};
                    const lng = {{ $couple->venue_lng }};
                    const map = L.map('rs-leaflet-map', { center: [lat, lng], zoom: 15, scrollWheelZoom: false });
                    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { attribution: '&copy; OpenStreetMap' }).addTo(map);
                    L.marker([lat, lng]).addTo(map).bindPopup("<b>{{ addslashes($couple->venue_name ?? 'Lokasi Acara') }}</b><br>{{ addslashes($couple->venue_address ?? '') }}").openPopup();
                });
            </script>
            @endpush
            @endif

            @if($couple->maps_url)
            <a href="{{ $couple->maps_url }}"
               target="_blank"
               rel="noopener noreferrer"
               class="inline-flex items-center gap-2 px-6 py-3 rounded-xl font-semibold text-xs sm:text-sm text-white bg-gradient-to-r from-[#7c6043] to-[#5c4a35] hover:brightness-105 shadow-md transition-all transform hover:scale-[1.02]">
                <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
                <span>Buka Petunjuk Arah (Google Maps)</span>
            </a>
            @endif
        </div>
    </div>
</section>
