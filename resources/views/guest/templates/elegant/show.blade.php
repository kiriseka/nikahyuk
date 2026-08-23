@extends('guest.layouts.invitation')

@section('content')

{{-- ─── HERO ──────────────────────────────────────────────── --}}
@include('guest.templates.elegant._hero', ['couple' => $couple, 'guestName' => $guestName])

{{-- ─── STORY ─────────────────────────────────────────────── --}}
@if($couple->story)
@include('guest.templates.elegant._story', ['couple' => $couple])
@endif

{{-- ─── EVENTS / TIMELINE ─────────────────────────────────── --}}
@if($couple->events->isNotEmpty())
@include('guest.templates.elegant._timeline', ['events' => $couple->events])
@endif

{{-- ─── LOCATION MAP ──────────────────────────────────────── --}}
@if($couple->venue_lat && $couple->venue_lng)
@include('guest.templates.elegant._map', ['couple' => $couple])
@endif

{{-- ─── GALLERY ────────────────────────────────────────────── --}}
@if($couple->galleryPhotos->isNotEmpty())
@include('guest.templates.elegant._gallery', ['photos' => $couple->galleryPhotos])
@endif

{{-- ─── GIFT / ANGPAO ──────────────────────────────────────── --}}
@if($couple->giftAccounts->isNotEmpty())
@include('guest.templates.elegant._gift', ['accounts' => $couple->giftAccounts])
@endif

{{-- ─── RSVP ───────────────────────────────────────────────── --}}
@include('guest.templates.elegant._rsvp', ['couple' => $couple, 'guestName' => $guestName])

{{-- ─── GUESTBOOK ──────────────────────────────────────────── --}}
@include('guest.templates.elegant._guestbook', ['couple' => $couple, 'guestName' => $guestName])

{{-- ─── FOOTER ─────────────────────────────────────────────── --}}
<footer class="py-10 text-center text-sm" style="background-color: var(--c-secondary); color: var(--c-accent);">
    <p class="font-invitation text-base italic">Made with ❤️ using NikahYuk</p>
    <p class="mt-1 opacity-60 font-sans text-xs">nikahyuk.my.id</p>
</footer>

@endsection
