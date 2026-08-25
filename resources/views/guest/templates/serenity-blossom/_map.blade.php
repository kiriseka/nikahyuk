{{-- ─── LOCATION & MAP SECTION ──────────────────────────────── --}}
<section id="location" data-builder-section="location" class="relative py-20 px-6 overflow-hidden @if(!empty($isBuilder) && !$couple->hasSection('location')) builder-section-hidden @endif">
    <div class="max-w-2xl mx-auto text-center relative z-10">
        
        {{-- Section Subtitle & Title --}}
        <div data-aos="fade-down" data-aos-duration="1000">
            <p data-builder-section="location" data-builder-part="subtitle" class="text-xs uppercase tracking-[0.3em] text-[#d87a88] font-semibold mb-2">
                {{ $couple->getSectionSubtitle('location', 'Peta & Denah') }}
            </p>
            <h2 data-builder-section="location" data-builder-part="title" class="font-script text-4xl sm:text-5xl text-[#223547] mb-8">
                {{ $couple->getSectionTitle('location', 'Lokasi Acara') }}
            </h2>
        </div>

        {{-- Map Card Container --}}
        <div data-aos="zoom-in" data-aos-duration="1200"
             class="bg-white/85 backdrop-blur-xl border border-pink-100 rounded-[36px] p-7 sm:p-9 shadow-2xl shadow-pink-900/5 relative">
            
            <h3 class="font-serif text-xl sm:text-2xl font-bold text-[#223547] mb-2">
                <span data-builder-field="venue_name">{{ $couple->venue_name ?? 'Nama Gedung / Tempat Acara' }}</span>
            </h3>

            <p data-builder-field="venue_address" class="text-xs sm:text-sm text-[#537a99] leading-relaxed max-w-md mx-auto mb-6">
                {{ $couple->venue_address ?? 'Alamat Lengkap Lokasi Gedung' }}
            </p>

            {{-- Interactive Leaflet Map (if coordinates present) --}}
            @if($couple->venue_lat && $couple->venue_lng)
            <div id="venue-map-blossom" class="w-full h-64 sm:h-72 rounded-2xl overflow-hidden border border-pink-200/80 shadow-inner mb-6 z-0"></div>
            @endif

            {{-- Google Maps Action Button --}}
            @if($couple->maps_url)
            <a href="{{ $couple->maps_url }}" target="_blank" rel="noopener"
               class="inline-flex items-center gap-2 px-7 py-3.5 rounded-2xl bg-gradient-to-r from-[#d87a88] to-[#537a99] text-white text-xs font-semibold uppercase tracking-wider shadow-lg shadow-pink-900/15 hover:shadow-xl hover:scale-105 active:scale-95 transition-all duration-300">
                <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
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
    if (document.getElementById('venue-map-blossom')) {
        var map = L.map('venue-map-blossom', { scrollWheelZoom: false }).setView([{{ $couple->venue_lat }}, {{ $couple->venue_lng }}], 16);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { attribution: '© OpenStreetMap' }).addTo(map);
        L.marker([{{ $couple->venue_lat }}, {{ $couple->venue_lng }}]).addTo(map)
            .bindPopup('<b>{{ addslashes($couple->venue_name ?? "Lokasi Acara") }}</b>').openPopup();
    }
});
</script>
@endpush
@endif
