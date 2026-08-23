@extends('couple.layouts.dashboard')
@section('title', 'Jadwal Acara')

@section('dashboard-content')

<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
    <div>
        <h1 class="text-2xl sm:text-3xl font-light text-stone-900" style="font-family: 'Cormorant Garamond', serif; font-weight: 600;">
            Jadwal Rangkaian Acara
        </h1>
        <p class="text-xs sm:text-sm text-stone-500 mt-0.5">Atur jadwal seperti Akad Nikah, Resepsi, atau Pengajian yang akan ditampilkan di undangan tamu.</p>
    </div>
    <a href="{{ route('couple.events.create', $couple) }}"
       class="w-full sm:w-auto px-4 py-2.5 bg-stone-900 text-white rounded-xl text-xs font-semibold hover:bg-stone-800 transition-colors flex items-center justify-center gap-1.5 shadow-xs">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
        </svg>
        <span>+ Tambah Acara</span>
    </a>
</div>

@if($events->isNotEmpty())
<div class="space-y-3 sm:space-y-4">
    @foreach($events as $event)
    <div class="bg-white border border-stone-200/80 rounded-2xl p-5 sm:p-6 shadow-xs flex flex-col sm:flex-row sm:items-start justify-between gap-4">
        <div class="space-y-1.5 flex-1">
            <div class="flex items-center gap-2">
                <span class="p-1.5 rounded-lg bg-stone-100 text-stone-700">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                </span>
                <h2 class="font-semibold text-stone-900 text-base sm:text-lg">{{ $event->title }}</h2>
            </div>
            
            <p class="text-xs sm:text-sm font-medium text-stone-700">
                🗓 {{ $event->start_time->translatedFormat('d F Y') }} · ⏰ {{ $event->start_time->format('H:i') }}
                @if($event->end_time) – {{ $event->end_time->format('H:i') }} @endif WIB
            </p>

            @if($event->location)
            <p class="text-xs text-stone-500 flex items-center gap-1">
                📍 <span>{{ $event->location }}</span>
            </p>
            @endif

            @if($event->description)
            <p class="text-xs text-stone-600 bg-stone-50 p-2.5 rounded-xl border border-stone-100 mt-2">
                {{ $event->description }}
            </p>
            @endif
        </div>

        <div class="flex items-center gap-3 pt-3 sm:pt-0 border-t sm:border-t-0 border-stone-100 shrink-0">
            <a href="{{ route('couple.events.edit', [$couple, $event]) }}"
               class="px-3 py-1.5 text-xs font-medium text-stone-700 bg-stone-100 hover:bg-stone-200 rounded-lg transition-colors">
                Edit
            </a>
            <form method="POST" action="{{ route('couple.events.destroy', [$couple, $event]) }}"
                  onsubmit="return confirm('Hapus acara {{ addslashes($event->title) }}?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="px-3 py-1.5 text-xs font-medium text-red-600 hover:bg-red-50 rounded-lg transition-colors">
                    Hapus
                </button>
            </form>
        </div>
    </div>
    @endforeach
</div>
@else
<div class="bg-white rounded-2xl border border-stone-200/80 p-8 sm:p-12 text-center text-stone-500 shadow-xs">
    <div class="w-12 h-12 rounded-full bg-stone-100 text-stone-400 flex items-center justify-center mx-auto mb-3 text-xl">
        📅
    </div>
    <h3 class="text-base font-semibold text-stone-800">Belum Ada Acara Ditambahkan</h3>
    <p class="text-xs text-stone-400 max-w-sm mx-auto mt-1 mb-6">
        Tambahkan sesi acara seperti Akad Nikah, Pemberkatan, atau Resepsi agar para tamu mengetahui jadwal kedatangan.
    </p>
    <a href="{{ route('couple.events.create', $couple) }}"
       class="inline-block px-5 py-2.5 bg-stone-900 text-white rounded-xl text-xs font-semibold hover:bg-stone-800 transition-colors">
        + Tambah Acara Pertama
    </a>
</div>
@endif

@endsection
