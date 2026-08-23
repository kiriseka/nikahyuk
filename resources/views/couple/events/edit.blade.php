@extends('couple.layouts.dashboard')
@section('title', 'Edit Acara')

@section('dashboard-content')

<div class="mb-6">
    <a href="{{ route('couple.events.index', $couple) }}" class="text-xs text-stone-400 hover:text-stone-700 transition-colors">← Kembali ke Jadwal Acara</a>
    <h1 class="text-2xl sm:text-3xl font-light text-stone-900 mt-2" style="font-family: 'Cormorant Garamond', serif; font-weight: 600;">
        Edit Acara: {{ $event->title }}
    </h1>
</div>

<div class="bg-white border border-stone-200/80 rounded-2xl p-6 sm:p-8 max-w-xl shadow-xs">
    <form method="POST" action="{{ route('couple.events.update', [$couple, $event]) }}" class="space-y-6">
        @csrf
        @method('PUT')
        @include('couple.events._form', ['event' => $event])
        <button type="submit" id="update-event"
                class="w-full py-3 bg-stone-900 text-white rounded-xl text-xs font-semibold tracking-wider uppercase hover:bg-stone-800 transition-colors shadow-xs">
            Perbarui Acara
        </button>
    </form>
</div>

@endsection
