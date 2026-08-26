@extends('guest.layouts.invitation')

@section('content')

{{-- ─── HERO ──────────────────────────────────────────────── --}}
@include('guest.templates.elegant._hero', ['couple' => $couple, 'guestName' => $guestName])

{{-- ─── QUOTE ─────────────────────────────────────────────── --}}
@if($couple->hasSection('quote'))
@include('guest.templates.elegant._quote', ['couple' => $couple])
@endif

{{-- ─── COUNTDOWN ─────────────────────────────────────────── --}}
@include('guest.templates.common._countdown', ['couple' => $couple])

{{-- ─── COUPLE PROFILE ────────────────────────────────────── --}}
@include('guest.templates.elegant._profile', ['couple' => $couple])

{{-- ─── STORY ─────────────────────────────────────────────── --}}
@if($couple->hasSection('story') && ($couple->loveStories->isNotEmpty() || !empty($couple->story)))
@include('guest.templates.elegant._story', ['couple' => $couple])
@endif

{{-- ─── EVENTS / TIMELINE ─────────────────────────────────── --}}
@if($couple->hasSection('events') && $couple->events->isNotEmpty())
@include('guest.templates.elegant._timeline', ['events' => $couple->events])
@endif

{{-- ─── LOCATION MAP ──────────────────────────────────────── --}}
@if($couple->hasSection('location') && ($couple->venue_name || $couple->venue_address || $couple->maps_url || ($couple->venue_lat && $couple->venue_lng)))
@include('guest.templates.elegant._map', ['couple' => $couple])
@endif

{{-- ─── GALLERY ────────────────────────────────────────────── --}}
@if($couple->hasSection('gallery') && $couple->galleryPhotos->isNotEmpty())
@include('guest.templates.elegant._gallery', ['photos' => $couple->galleryPhotos])
@endif

{{-- ─── VIDEO ──────────────────────────────────────────────── --}}
@include('guest.templates.common._video', ['couple' => $couple])

{{-- ─── GIFT / ANGPAO ──────────────────────────────────────── --}}
@if($couple->hasSection('gift') && $couple->giftAccounts->isNotEmpty())
@include('guest.templates.elegant._gift', ['accounts' => $couple->giftAccounts])
@endif

{{-- ─── RSVP ───────────────────────────────────────────────── --}}
@if($couple->hasSection('rsvp'))
@include('guest.templates.elegant._rsvp', ['couple' => $couple, 'guestName' => $guestName])
@endif

{{-- ─── GUESTBOOK ──────────────────────────────────────────── --}}
@if($couple->hasSection('guestbook'))
@include('guest.templates.elegant._guestbook', ['couple' => $couple, 'guestName' => $guestName])
@endif

{{-- ─── BACKGROUND AUDIO PLAYER ────────────────────────────── --}}
@include('guest.templates.common._audio_player', ['couple' => $couple])

{{-- ─── FOOTER ─────────────────────────────────────────────── --}}
<footer class="py-10 text-center text-sm" style="background-color: var(--c-secondary); color: var(--c-accent);">
    <p class="font-invitation text-base italic">Made with ❤️ using TemanHidup</p>
    <p class="mt-1 opacity-60 font-sans text-xs">temanhidup.my.id</p>
</footer>

@endsection
