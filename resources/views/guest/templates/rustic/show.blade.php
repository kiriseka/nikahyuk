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

        <p class="text-xs tracking-[0.25em] uppercase mb-3 opacity-70 font-semibold" style="color: var(--c-primary);">
            ~ {{ $couple->greeting_badge_text }} ~
        </p>

        <p class="text-xs tracking-[0.3em] uppercase mb-4 opacity-60 font-semibold" style="color: var(--c-accent);">{{ $couple->cover_title_text }}</p>

        {{-- Couple Photo Frame --}}
        @if($couple->couple_photo_url)
        <div class="relative mx-auto w-44 h-60 sm:w-52 sm:h-68 my-6 p-2 rounded-sm border shadow-md rotate-[-1deg]"
             style="background-color: #fdfbf7; border-color: var(--c-primary); border-style: dashed;">
            <div class="w-full h-full rounded-t-full rounded-b-xs overflow-hidden border"
                 style="border-color: var(--c-primary); background-color: #f0e9dc;">
                <img src="{{ $couple->couple_photo_url }}"
                     alt="{{ $couple->bride_name }} & {{ $couple->groom_name }}"
                     class="w-full h-full object-cover">
            </div>
        </div>
        @endif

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
    </div>
</section>

{{-- COUNTDOWN --}}
@include('guest.templates.common._countdown', ['couple' => $couple])

{{-- COUPLE PROFILE --}}
<section class="py-20 px-6" style="background-color: #faf6f0;">
    <div class="max-w-4xl mx-auto text-center">
        <p class="text-xs tracking-widest uppercase mb-2 opacity-60" style="color: var(--c-accent);">Pasangan Mempelai</p>
        <div class="rustic-divider mx-auto w-32 mb-8"></div>
        <h2 class="font-invitation text-4xl sm:text-5xl italic mb-12" style="color: var(--c-primary);">Mempelai Bahagia</h2>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 max-w-3xl mx-auto">
            {{-- Bride Card --}}
            <div class="p-8 rounded-sm border flex flex-col items-center text-center shadow-xs"
                 style="background-color: #fdfbf7; border-color: #7c6043; border-style: dashed; border-opacity: 0.4;">
                <div class="w-32 h-44 rounded-t-full rounded-b-sm overflow-hidden mb-5 border-2 shrink-0 shadow-sm"
                     style="border-color: var(--c-primary); background-color: #f0e9dc;">
                    @if($couple->bride_photo_url)
                    <img src="{{ $couple->bride_photo_url }}" alt="{{ $couple->bride_name }}" class="w-full h-full object-cover">
                    @else
                    <div class="w-full h-full flex items-center justify-center font-invitation text-5xl italic" style="color: var(--c-primary);">
                        {{ substr($couple->bride_name, 0, 1) }}
                    </div>
                    @endif
                </div>

                <span class="text-[11px] uppercase tracking-widest font-semibold px-3 py-0.5 rounded-full mb-2"
                      style="background-color: #f0e9dc; color: var(--c-primary);">
                    Mempelai Wanita
                </span>

                <h3 class="font-invitation text-3xl leading-tight my-2" style="color: var(--c-primary);">{{ $couple->bride_name }}</h3>

                @if($couple->bride_parents)
                <p class="text-xs mt-2 leading-relaxed opacity-70" style="color: var(--c-accent);">
                    Putri tercinta dari: <br>
                    <strong class="font-medium text-stone-800">{{ $couple->bride_parents }}</strong>
                </p>
                @endif

                @if($couple->bride_instagram)
                <a href="https://instagram.com/{{ ltrim($couple->bride_instagram, '@') }}" target="_blank" rel="noopener"
                   class="inline-flex items-center gap-1.5 mt-5 px-4 py-1.5 rounded-full border text-xs transition-colors hover:opacity-80"
                   style="border-color: var(--c-primary); color: var(--c-primary); background-color: #faf6f0;">
                    <svg class="w-3.5 h-3.5 fill-current" viewBox="0 0 24 24">
                        <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/>
                    </svg>
                    <span>{{ '@' . ltrim($couple->bride_instagram, '@') }}</span>
                </a>
                @endif
            </div>

            {{-- Groom Card --}}
            <div class="p-8 rounded-sm border flex flex-col items-center text-center shadow-xs"
                 style="background-color: #fdfbf7; border-color: #7c6043; border-style: dashed; border-opacity: 0.4;">
                <div class="w-32 h-44 rounded-t-full rounded-b-sm overflow-hidden mb-5 border-2 shrink-0 shadow-sm"
                     style="border-color: var(--c-primary); background-color: #f0e9dc;">
                    @if($couple->groom_photo_url)
                    <img src="{{ $couple->groom_photo_url }}" alt="{{ $couple->groom_name }}" class="w-full h-full object-cover">
                    @else
                    <div class="w-full h-full flex items-center justify-center font-invitation text-5xl italic" style="color: var(--c-primary);">
                        {{ substr($couple->groom_name, 0, 1) }}
                    </div>
                    @endif
                </div>

                <span class="text-[11px] uppercase tracking-widest font-semibold px-3 py-0.5 rounded-full mb-2"
                      style="background-color: #f0e9dc; color: var(--c-primary);">
                    Mempelai Pria
                </span>

                <h3 class="font-invitation text-3xl leading-tight my-2" style="color: var(--c-primary);">{{ $couple->groom_name }}</h3>

                @if($couple->groom_parents)
                <p class="text-xs mt-2 leading-relaxed opacity-70" style="color: var(--c-accent);">
                    Putra tercinta dari: <br>
                    <strong class="font-medium text-stone-800">{{ $couple->groom_parents }}</strong>
                </p>
                @endif

                @if($couple->groom_instagram)
                <a href="https://instagram.com/{{ ltrim($couple->groom_instagram, '@') }}" target="_blank" rel="noopener"
                   class="inline-flex items-center gap-1.5 mt-5 px-4 py-1.5 rounded-full border text-xs transition-colors hover:opacity-80"
                   style="border-color: var(--c-primary); color: var(--c-primary); background-color: #faf6f0;">
                    <svg class="w-3.5 h-3.5 fill-current" viewBox="0 0 24 24">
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
<section id="story" class="py-20 px-6 text-center overflow-hidden" style="background-color: #f0e9dc;">
    <p class="text-xs tracking-widest uppercase mb-4 opacity-60" style="color: var(--c-accent);">{{ $couple->getSectionTitle('story', 'Kisah Cinta') }}</p>
    <div class="rustic-divider mx-auto w-32 mb-8"></div>
    @include('guest.components.love-story-timeline', ['couple' => $couple])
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

@if($couple->hasSection('location') && ($couple->venue_name || $couple->venue_address || $couple->maps_url || ($couple->venue_lat && $couple->venue_lng)))
<section class="py-20 px-6" style="background-color: #f0e9dc;">
    <div class="max-w-2xl mx-auto text-center">
        <p class="text-xs tracking-widest uppercase mb-4 opacity-60" style="color: var(--c-accent);">{{ $couple->getSectionTitle('location', 'Lokasi') }}</p>
        <div class="rustic-divider mx-auto w-32 mb-6"></div>
        @if($couple->venue_name)
        <h3 class="font-invitation text-2xl mb-1" style="color: var(--c-primary);">{{ $couple->venue_name }}</h3>
        @endif
        @if($couple->venue_address)
        <p class="text-sm opacity-60 mb-8" style="color: var(--c-accent);">{{ $couple->venue_address }}</p>
        @endif

        @if($couple->venue_lat && $couple->venue_lng)
        <div id="venue-map" class="w-full h-64 rounded-sm overflow-hidden mb-6"></div>
        @endif

        @if($couple->maps_url)
        <a href="{{ $couple->maps_url }}"
           target="_blank" rel="noopener"
           class="inline-flex items-center gap-2 text-sm px-6 py-3 rounded-sm text-white transition-opacity hover:opacity-90"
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
<section class="py-20 px-6" style="background-color: #faf6f0;"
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
        <p class="text-xs tracking-widest uppercase mb-12 opacity-60" style="color: var(--c-accent);">{{ $couple->getSectionTitle('gallery', 'Galeri') }}</p>
        <div class="columns-2 md:columns-3 gap-3 space-y-3">
            @foreach($couple->galleryPhotos as $index => $photo)
            <div @click="openLightbox({{ $index }})"
                 class="break-inside-avoid overflow-hidden rounded-sm shadow-sm border cursor-pointer group" style="border-color: #7c6043; border-opacity: 0.2;">
                <img src="{{ $photo->url }}" alt="{{ $photo->caption ?? 'Photo' }}" loading="lazy"
                     class="w-full h-auto object-cover transition-transform duration-500 group-hover:scale-105">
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
                     class="max-w-full max-h-[75vh] object-contain rounded-sm shadow-2xl border border-white/20">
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
<section class="py-20 px-6" style="background-color: #f0e9dc;">
    <div class="max-w-md mx-auto text-center">
        <p class="text-xs tracking-widest uppercase mb-4 opacity-60" style="color: var(--c-accent);">{{ $couple->getSectionTitle('gift', 'Hadiah / Angpao') }}</p>
        <div class="rustic-divider mx-auto w-32 mb-8"></div>
        <p class="font-invitation text-base italic mb-8 opacity-70" style="color: var(--c-accent);">
            Hadiah terbesar bagi kami adalah doa dan kehadiran Anda. Jika ingin memberikan tanda kasih, dapat melalui pilihan berikut.
        </p>
        <div class="space-y-4">
            @foreach($couple->giftAccounts as $account)
            <div class="border p-5 text-left rounded-sm" style="border-color: #7c6043; border-style: dashed; background-color: rgba(255, 255, 255, 0.45);">
                @if($account->isQris())
                <div class="text-center space-y-3">
                    <p class="text-xs uppercase opacity-70 mb-1" style="color: var(--c-accent);">📱 {{ $account->bank_name }}</p>
                    @if($account->account_name)
                    <p class="text-xs opacity-60" style="color: var(--c-accent);">a.n. {{ $account->account_name }}</p>
                    @endif
                    @if($account->qr_code_url)
                    <div class="flex justify-center my-2">
                        <img src="{{ $account->qr_code_url }}" alt="QRIS {{ $account->bank_name }}" class="w-40 h-40 object-contain rounded border p-1 bg-white" style="border-color: #7c6043;">
                    </div>
                    <a href="{{ $account->qr_code_url }}" download="QRIS-{{ Str::slug($account->bank_name) }}" target="_blank"
                       class="inline-block text-xs border px-4 py-1.5 rounded-full transition-colors cursor-pointer"
                       style="border-color: var(--c-primary); color: var(--c-primary);">Unduh QRIS ↗</a>
                    @endif
                </div>
                @elseif($account->isAddress())
                <div>
                    <p class="text-xs uppercase opacity-70 mb-1" style="color: var(--c-accent);">📦 {{ $account->bank_name }}</p>
                    <p class="font-invitation text-lg font-semibold" style="color: var(--c-primary);">{{ $account->account_name }}</p>
                    @if($account->phone_number)
                    <p class="text-xs opacity-70 mt-0.5" style="color: var(--c-accent);">📞 {{ $account->phone_number }}</p>
                    @endif
                    <p class="text-xs opacity-80 mt-2 pt-2 border-t leading-relaxed" style="border-color: #7c6043; border-opacity: 0.2; color: #444;">📍 {{ $account->address }}</p>
                    <button onclick="navigator.clipboard.writeText('{{ addslashes($account->account_name . "\n" . ($account->phone_number ? $account->phone_number . "\n" : '') . $account->address) }}').then(() => { this.textContent = '✓ Disalin'; setTimeout(() => this.textContent = 'Salin Alamat', 2000); })"
                            class="mt-3 text-xs border px-4 py-1.5 rounded-full transition-colors cursor-pointer"
                            style="border-color: var(--c-primary); color: var(--c-primary);">Salin Alamat</button>
                </div>
                @else
                <div>
                    <p class="text-xs uppercase opacity-60 mb-1" style="color: var(--c-accent);">💳 {{ $account->bank_name }}</p>
                    <p class="font-invitation text-xl" style="color: var(--c-primary);">{{ $account->account_number }}</p>
                    <p class="text-sm opacity-70 mt-0.5" style="color: var(--c-accent);">a.n. {{ $account->account_name }}</p>
                    <button onclick="navigator.clipboard.writeText('{{ $account->account_number }}').then(() => { this.textContent = '✓'; setTimeout(() => this.textContent = 'Salin', 2000); })"
                            class="mt-3 text-xs border px-4 py-1.5 rounded-full transition-colors cursor-pointer"
                            style="border-color: var(--c-primary); color: var(--c-primary);">Salin</button>
                </div>
                @endif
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
    ~ TemanHidup · temanhidup.my.id ~
</footer>

@endsection
