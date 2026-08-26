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

        <p class="text-xs tracking-[0.4em] uppercase mb-2 opacity-50 text-gray-400">{{ $couple->greeting_badge_text }}</p>
        <p class="text-xs tracking-[0.3em] uppercase mb-6 opacity-70 font-semibold" style="color: #e94560;">{{ $couple->cover_title_text }}</p>

        {{-- Couple Photo Frame --}}
        @if($couple->couple_photo_url)
        <div class="relative mx-auto w-44 h-56 sm:w-52 sm:h-64 my-6">
            <div class="w-full h-full rounded-2xl overflow-hidden border-2 shadow-2xl"
                 style="border-color: #e94560; background-color: #16213e; box-shadow: 0 15px 35px rgba(233, 69, 96, 0.2);">
                <img src="{{ $couple->couple_photo_url }}"
                     alt="{{ $couple->bride_name }} & {{ $couple->groom_name }}"
                     class="w-full h-full object-cover">
            </div>
            <div class="absolute -inset-1.5 rounded-3xl border border-white/10 pointer-events-none"></div>
        </div>
        @endif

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
    </div>
</section>

{{-- COUNTDOWN --}}
@include('guest.templates.common._countdown', ['couple' => $couple])

{{-- COUPLE PROFILE --}}
<section class="py-20 px-6" style="background-color: #1a1a2e;">
    <div class="max-w-4xl mx-auto text-center">
        <p class="text-xs tracking-[0.3em] uppercase mb-3 opacity-40 text-gray-400">The Happy Couple</p>
        <h2 class="font-invitation text-4xl sm:text-5xl text-white mb-12">Pasangan Mempelai</h2>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 max-w-3xl mx-auto">
            {{-- Bride Card --}}
            <div class="p-8 rounded-2xl border flex flex-col items-center text-center transition-all hover:scale-[1.02]"
                 style="background: linear-gradient(180deg, #16213e 0%, #0f3460 100%); border-color: rgba(233, 69, 96, 0.4); box-shadow: 0 10px 30px rgba(0,0,0,0.3);">
                <div class="w-32 h-32 rounded-full overflow-hidden mb-5 border-2 shrink-0 shadow-lg"
                     style="border-color: #e94560;">
                    @if($couple->bride_photo_url)
                    <img src="{{ $couple->bride_photo_url }}" alt="{{ $couple->bride_name }}" class="w-full h-full object-cover">
                    @else
                    <div class="w-full h-full flex items-center justify-center font-invitation text-4xl text-white bg-white/10">
                        {{ substr($couple->bride_name, 0, 1) }}
                    </div>
                    @endif
                </div>

                <span class="text-[10px] uppercase tracking-[0.2em] font-semibold px-3 py-1 rounded-full text-white mb-2"
                      style="background-color: #e94560;">
                    Mempelai Wanita
                </span>

                <h3 class="font-invitation text-2xl sm:text-3xl text-white my-2">{{ $couple->bride_name }}</h3>

                @if($couple->bride_parents)
                <p class="text-xs text-gray-300 mt-2 leading-relaxed opacity-80">
                    Putri dari: <br>
                    <strong class="text-white font-medium">{{ $couple->bride_parents }}</strong>
                </p>
                @endif

                @if($couple->bride_instagram)
                <a href="https://instagram.com/{{ ltrim($couple->bride_instagram, '@') }}" target="_blank" rel="noopener"
                   class="inline-flex items-center gap-2 mt-5 px-4 py-1.5 rounded-full text-xs text-white border transition-colors hover:bg-white/10"
                   style="border-color: #e94560;">
                    <svg class="w-3.5 h-3.5 fill-current text-[#e94560]" viewBox="0 0 24 24">
                        <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/>
                    </svg>
                    <span>{{ '@' . ltrim($couple->bride_instagram, '@') }}</span>
                </a>
                @endif
            </div>

            {{-- Groom Card --}}
            <div class="p-8 rounded-2xl border flex flex-col items-center text-center transition-all hover:scale-[1.02]"
                 style="background: linear-gradient(180deg, #16213e 0%, #0f3460 100%); border-color: rgba(233, 69, 96, 0.4); box-shadow: 0 10px 30px rgba(0,0,0,0.3);">
                <div class="w-32 h-32 rounded-full overflow-hidden mb-5 border-2 shrink-0 shadow-lg"
                     style="border-color: #e94560;">
                    @if($couple->groom_photo_url)
                    <img src="{{ $couple->groom_photo_url }}" alt="{{ $couple->groom_name }}" class="w-full h-full object-cover">
                    @else
                    <div class="w-full h-full flex items-center justify-center font-invitation text-4xl text-white bg-white/10">
                        {{ substr($couple->groom_name, 0, 1) }}
                    </div>
                    @endif
                </div>

                <span class="text-[10px] uppercase tracking-[0.2em] font-semibold px-3 py-1 rounded-full text-white mb-2"
                      style="background-color: #e94560;">
                    Mempelai Pria
                </span>

                <h3 class="font-invitation text-2xl sm:text-3xl text-white my-2">{{ $couple->groom_name }}</h3>

                @if($couple->groom_parents)
                <p class="text-xs text-gray-300 mt-2 leading-relaxed opacity-80">
                    Putra dari: <br>
                    <strong class="text-white font-medium">{{ $couple->groom_parents }}</strong>
                </p>
                @endif

                @if($couple->groom_instagram)
                <a href="https://instagram.com/{{ ltrim($couple->groom_instagram, '@') }}" target="_blank" rel="noopener"
                   class="inline-flex items-center gap-2 mt-5 px-4 py-1.5 rounded-full text-xs text-white border transition-colors hover:bg-white/10"
                   style="border-color: #e94560;">
                    <svg class="w-3.5 h-3.5 fill-current text-[#e94560]" viewBox="0 0 24 24">
                        <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/>
                    </svg>
                    <span>{{ '@' . ltrim($couple->groom_instagram, '@') }}</span>
                </a>
                @endif
            </div>
        </div>
    </div>
</section>

@if($couple->hasSection('story') && ($couple->loveStories->isNotEmpty() || !empty($couple->story)))
<section id="story" class="py-20 px-6 text-center overflow-hidden" style="background-color: #16213e;">
    <p class="text-xs tracking-[0.3em] uppercase mb-4 opacity-40 text-gray-400">{{ $couple->getSectionTitle('story', 'Our Story') }}</p>
    <div class="h-px w-8 mx-auto mb-8 opacity-30 bg-white"></div>
    @include('guest.components.love-story-timeline', ['couple' => $couple])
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

@if($couple->hasSection('location') && ($couple->venue_name || $couple->venue_address || $couple->maps_url || ($couple->venue_lat && $couple->venue_lng)))
<section class="py-20 px-6" style="background-color: #16213e;">
    <div class="max-w-2xl mx-auto text-center">
        <p class="text-xs tracking-[0.3em] uppercase mb-8 opacity-40 text-gray-400">{{ $couple->getSectionTitle('location', 'Lokasi') }}</p>
        @if($couple->venue_name)
        <h3 class="font-invitation text-2xl text-white mb-2">{{ $couple->venue_name }}</h3>
        @endif
        @if($couple->venue_address)
        <p class="text-sm opacity-50 text-gray-400 mb-8">{{ $couple->venue_address }}</p>
        @endif

        @if($couple->venue_lat && $couple->venue_lng)
        <div id="venue-map" class="w-full h-64 rounded-lg overflow-hidden mb-6 opacity-90"></div>
        @endif

        @if($couple->maps_url)
        <a href="{{ $couple->maps_url }}"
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
<section class="py-20 px-6" style="background-color: #1a1a2e;"
         x-data="{
             lightboxOpen: false,
             currentIndex: 0,
             photos: [
                 @foreach($couple->galleryPhotos as $photo)
                 { url: '{{ $photo->url }}', caption: '{{ addslashes($photo->caption ?? '') }}' },
                 @endforeach
             ],
             openLightbox(index) {
                 this.currentIndex = index;
                 this.lightboxOpen = true;
             },
             closeLightbox() {
                 this.lightboxOpen = false;
             },
             next() {
                 this.currentIndex = (this.currentIndex + 1) % this.photos.length;
             },
             prev() {
                 this.currentIndex = (this.currentIndex - 1 + this.photos.length) % this.photos.length;
             }
         }">
    <div class="max-w-4xl mx-auto text-center">
        <p class="text-xs tracking-[0.3em] uppercase mb-12 opacity-40 text-gray-400">{{ $couple->getSectionTitle('gallery', 'Gallery') }}</p>
        <div class="grid grid-cols-2 md:grid-cols-3 gap-3">
            @foreach($couple->galleryPhotos as $index => $photo)
            <div @click="openLightbox({{ $index }})"
                 class="overflow-hidden rounded-lg group cursor-pointer aspect-square bg-[#16213e] border border-white/10">
                <img src="{{ $photo->url }}" alt="{{ $photo->caption ?? 'Photo' }}" loading="lazy"
                     class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110">
            </div>
            @endforeach
        </div>
    </div>

    {{-- Lightbox Modal --}}
    <div x-show="lightboxOpen"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         @keydown.escape.window="closeLightbox()"
         @click.self="closeLightbox()"
         class="fixed inset-0 z-50 flex items-center justify-center bg-black/90 p-4"
         style="display: none;">

        <button type="button"
                @click="closeLightbox()"
                class="absolute top-4 right-4 text-white/80 hover:text-white p-2.5 rounded-full bg-white/10 hover:bg-white/20 transition-colors z-50 cursor-pointer">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
            </svg>
        </button>

        <button type="button"
                @click.stop="prev()"
                x-show="photos.length > 1"
                class="absolute left-4 top-1/2 -translate-y-1/2 text-white/80 hover:text-white p-3 rounded-full bg-white/10 hover:bg-white/20 transition-colors z-50 cursor-pointer">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
            </svg>
        </button>

        <div class="relative max-w-4xl max-h-[85vh] flex flex-col items-center">
            <template x-if="photos.length > 0">
                <img :src="photos[currentIndex].url"
                     :alt="photos[currentIndex].caption || 'Photo'"
                     class="max-w-full max-h-[75vh] object-contain rounded-xl shadow-2xl border border-white/20">
            </template>
        </div>

        <button type="button"
                @click.stop="next()"
                x-show="photos.length > 1"
                class="absolute right-4 top-1/2 -translate-y-1/2 text-white/80 hover:text-white p-3 rounded-full bg-white/10 hover:bg-white/20 transition-colors z-50 cursor-pointer">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
            </svg>
        </button>
    </div>
</section>
@endif

{{-- VIDEO --}}
@include('guest.templates.common._video', ['couple' => $couple])

@if($couple->hasSection('gift') && $couple->giftAccounts->isNotEmpty())
<section class="py-20 px-6" style="background-color: #16213e;">
    <div class="max-w-md mx-auto text-center">
        <p class="text-xs tracking-[0.3em] uppercase mb-12 opacity-40 text-gray-400">{{ $couple->getSectionTitle('gift', 'Gift / Angpao') }}</p>
        <div class="space-y-4">
            @foreach($couple->giftAccounts as $account)
            <div class="border rounded-lg p-5 text-left" style="border-color: #e94560; border-opacity: 0.3; background-color: rgba(22, 33, 62, 0.6);">
                @if($account->isQris())
                <div class="text-center space-y-3">
                    <p class="text-xs uppercase opacity-70 text-gray-300">📱 {{ $account->bank_name }}</p>
                    @if($account->account_name)
                    <p class="text-xs opacity-50 text-gray-400">a.n. {{ $account->account_name }}</p>
                    @endif
                    @if($account->qr_code_url)
                    <div class="flex justify-center my-2">
                        <img src="{{ $account->qr_code_url }}" alt="QRIS {{ $account->bank_name }}" class="w-40 h-40 object-contain rounded p-1 bg-white">
                    </div>
                    <a href="{{ $account->qr_code_url }}" download="QRIS-{{ Str::slug($account->bank_name) }}" target="_blank"
                       class="inline-block text-xs px-4 py-1.5 rounded-full border transition-colors cursor-pointer"
                       style="border-color: #e94560; color: #e94560;">Unduh QRIS ↗</a>
                    @endif
                </div>
                @elseif($account->isAddress())
                <div>
                    <p class="text-xs uppercase opacity-70 text-gray-300 mb-1">📦 {{ $account->bank_name }}</p>
                    <p class="font-invitation text-lg text-white font-semibold">{{ $account->account_name }}</p>
                    @if($account->phone_number)
                    <p class="text-xs opacity-50 text-gray-400 mt-0.5">📞 {{ $account->phone_number }}</p>
                    @endif
                    <p class="text-xs text-gray-300 mt-2 pt-2 border-t border-gray-700 leading-relaxed">📍 {{ $account->address }}</p>
                    <button onclick="navigator.clipboard.writeText('{{ addslashes($account->account_name . "\n" . ($account->phone_number ? $account->phone_number . "\n" : '') . $account->address) }}').then(() => { this.textContent = '✓ Copied'; setTimeout(() => this.textContent = 'Copy Alamat', 2000); })"
                            class="mt-3 text-xs px-4 py-1.5 rounded-full border transition-colors cursor-pointer"
                            style="border-color: #e94560; color: #e94560;">Copy Alamat</button>
                </div>
                @else
                <div>
                    <p class="text-xs uppercase opacity-50 text-gray-400 mb-1">💳 {{ $account->bank_name }}</p>
                    <p class="font-invitation text-xl text-white">{{ $account->account_number }}</p>
                    <p class="text-sm opacity-60 text-gray-400 mt-1">a.n. {{ $account->account_name }}</p>
                    <button onclick="navigator.clipboard.writeText('{{ $account->account_number }}').then(() => { this.textContent = '✓ Copied'; setTimeout(() => this.textContent = 'Copy', 2000); })"
                            class="mt-3 text-xs px-4 py-1.5 rounded-full border transition-colors cursor-pointer"
                            style="border-color: #e94560; color: #e94560;">Copy</button>
                </div>
                @endif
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
    Made with ❤️ using TemanHidup · temanhidup.my.id
</footer>

@endsection
