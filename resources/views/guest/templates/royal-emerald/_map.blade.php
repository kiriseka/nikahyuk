{{-- ─── ROYAL EMERALD MAP & VENUE SECTION ────────────────────────── --}}
<section id="location" data-builder-section="location" class="re-manga-page w-full py-8 sm:py-12 flex flex-col justify-center items-center @if(!empty($isBuilder) && !$couple->hasSection('location')) builder-section-hidden @endif">

    <div class="w-full max-w-md mx-auto space-y-6">

        {{-- Section Header --}}
        <div class="text-center">
            <h2 class="font-garamond text-2xl sm:text-4xl text-[#f9f6f0] font-normal"
                data-builder-section="location" data-builder-part="title">
                {{ $couple->getSectionTitle('location', 'Lokasi Acara') }}
            </h2>
            <p class="text-xs uppercase tracking-[0.25em] text-[#d4af37] font-garamond mt-1"
               data-builder-section="location" data-builder-part="subtitle">
                {{ $couple->getSectionSubtitle('location', 'Wedding Venue') }}
            </p>
            <div class="flex items-center justify-center gap-2 mt-2">
                <span class="h-px w-8 bg-[#d4af37]/60"></span>
                <span class="text-[#d4af37] text-xs">✦</span>
                <span class="h-px w-8 bg-[#d4af37]/60"></span>
            </div>
        </div>

        {{-- Map Card --}}
        <div class="re-card rounded-[2.5rem] p-6 sm:p-7 relative overflow-hidden">

            {{-- Venue Name & Address --}}
            <div class="text-center mb-5">
                <div class="w-10 h-10 mx-auto rounded-full bg-[#021511] border border-[#d4af37]/40 flex items-center justify-center text-[#d4af37] mb-3 shadow-md">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                </div>
                <h3 class="font-garamond text-xl sm:text-2xl text-[#fef08a] font-normal"
                    data-builder-field="venue_name">
                    {{ $couple->venue_name ?: 'Gedung / Tempat Pernikahan' }}
                </h3>
                <p class="text-xs sm:text-sm text-[#8fa39e] font-garamond mt-1 leading-relaxed max-w-sm mx-auto"
                   data-builder-field="venue_address">
                    {{ $couple->venue_address ?: 'Alamat lengkap tempat pelaksanaan pernikahan' }}
                </p>
            </div>

            {{-- Interactive Leaflet Map / Preview Frame --}}
            @php
                $hasCoords = $couple->venue_lat && $couple->venue_lng;
                $lat = $hasCoords ? $couple->venue_lat : -6.2088;
                $lng = $hasCoords ? $couple->venue_lng : 106.8456;
            @endphp
            <div class="relative w-full h-56 sm:h-64 rounded-2xl overflow-hidden border border-[#d4af37]/30 shadow-inner bg-[#021511] mb-5">
                <div id="re-leaflet-map" class="w-full h-full z-10"></div>
                <script>
                    document.addEventListener('DOMContentLoaded', function() {
                        if (typeof L !== 'undefined' && document.getElementById('re-leaflet-map')) {
                            const lat = {{ $lat }};
                            const lng = {{ $lng }};
                            const map = L.map('re-leaflet-map', {
                                center: [lat, lng],
                                zoom: 15,
                                scrollWheelZoom: false
                            });

                            // Custom dark styled tiles
                            L.tileLayer('https://{s}.basemaps.cartocdn.com/rastertiles/voyager/{z}/{x}/{y}{r}.png', {
                                maxZoom: 19,
                                attribution: '&copy; OpenStreetMap'
                            }).addTo(map);

                            // Custom Gold Pin Marker
                            const goldIcon = L.divIcon({
                                className: 're-custom-pin',
                                html: `<div style="background:#062b22;border:2px solid #d4af37;width:30px;height:30px;border-radius:50%;display:flex;align-items:center;justify-content:center;color:#d4af37;box-shadow:0 0 10px rgba(212,175,55,0.6)">📍</div>`,
                                iconSize: [30, 30],
                                iconAnchor: [15, 15]
                            });

                            L.marker([lat, lng], { icon: goldIcon })
                                .addTo(map)
                                .bindPopup(`<b style="font-family:'EB Garamond',serif;color:#062b22;">{{ addslashes($couple->venue_name ?: 'Lokasi Acara') }}</b>`);
                        }
                    });
                </script>
            </div>

            {{-- Google Maps CTA Button --}}
            @php
                $mapsUrl = $couple->maps_url ?: "https://www.google.com/maps/search/?api=1&query=" . urlencode(($couple->venue_name ?? '') . ' ' . ($couple->venue_address ?? ''));
            @endphp
            <div class="text-center">
                <a href="{{ $mapsUrl }}" target="_blank" rel="noopener"
                   class="w-full py-3 px-6 rounded-full font-garamond font-bold text-xs sm:text-sm text-[#021511] bg-gradient-to-r from-[#d4af37] via-[#fef08a] to-[#d4af37] hover:brightness-110 shadow-lg transition-transform hover:scale-[1.02] flex items-center justify-center gap-2">
                    <svg class="w-4 h-4 text-[#021511]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                    <span class="tracking-widest uppercase">Buka Google Maps</span>
                </a>
            </div>

        </div>

    </div>

</section>
