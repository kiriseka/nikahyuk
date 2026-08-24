@extends('admin.layouts.app')

@section('title', 'Pustaka Musik (Music Library)')
@section('page-title', 'Pustaka Musik')

@section('content')
<div class="space-y-6">

    {{-- Page Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 bg-white p-6 rounded-2xl border border-stone-200/80 shadow-xs">
        <div>
            <h1 class="text-xl font-bold text-stone-900">Pustaka Musik (Music Library)</h1>
            <p class="text-xs text-stone-500 mt-1">
                Katalog lagu latar pilihan yang dapat dipilih oleh pasangan mempelai untuk undangan mereka.
            </p>
        </div>
        <a href="{{ route('admin.music-tracks.create') }}"
           class="inline-flex items-center gap-2 px-4 py-2.5 bg-amber-600 hover:bg-amber-700 text-white text-xs font-semibold rounded-xl shadow-sm transition-all self-start sm:self-auto cursor-pointer">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            <span>Tambah Lagu Baru</span>
        </a>
    </div>

    {{-- Filters & Search --}}
    <div class="bg-white p-4 rounded-2xl border border-stone-200/80 shadow-xs flex flex-col sm:flex-row gap-3">
        <form method="GET" action="{{ route('admin.music-tracks.index') }}" class="flex-1 flex flex-col sm:flex-row gap-3">
            <div class="relative flex-1">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 absolute left-3.5 top-3 text-stone-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
                <input type="text"
                       name="search"
                       value="{{ $search }}"
                       placeholder="Cari judul lagu, artis, atau kategori..."
                       class="w-full pl-9 pr-4 py-2 text-xs bg-stone-50 border border-stone-200 rounded-xl focus:bg-white focus:border-stone-900 focus:outline-none">
            </div>

            @if($categories->isNotEmpty())
            <select name="category" class="px-3 py-2 text-xs bg-stone-50 border border-stone-200 rounded-xl focus:bg-white focus:border-stone-900 focus:outline-none">
                <option value="">Semua Kategori</option>
                @foreach($categories as $cat)
                <option value="{{ $cat }}" {{ $category === $cat ? 'selected' : '' }}>{{ $cat }}</option>
                @endforeach
            </select>
            @endif

            <button type="submit" class="px-4 py-2 bg-stone-900 text-white text-xs font-semibold rounded-xl hover:bg-stone-800 transition-colors cursor-pointer">
                Filter
            </button>

            @if($search || $category)
            <a href="{{ route('admin.music-tracks.index') }}" class="px-4 py-2 bg-stone-100 text-stone-600 text-xs font-semibold rounded-xl hover:bg-stone-200 transition-colors flex items-center justify-center">
                Reset
            </a>
            @endif
        </form>
    </div>

    {{-- Tracks List Container (Mobile Cards + Desktop Table) --}}
    <div class="bg-white rounded-2xl border border-stone-200/80 shadow-xs overflow-hidden">
        @if($tracks->isEmpty())
        <div class="text-center py-16 px-4">
            <div class="w-16 h-16 rounded-full bg-amber-50 text-amber-500 flex items-center justify-center mx-auto mb-4 border border-amber-200">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 19V6l12-3v13M9 19c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zm12-3c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zM9 10l12-3"/>
                </svg>
            </div>
            <h3 class="text-sm font-bold text-stone-800">Belum Ada Lagu di Pustaka Musik</h3>
            <p class="text-xs text-stone-500 max-w-sm mx-auto mt-1 mb-5">
                Tambahkan lagu berformat MP3, WAV, atau M4A untuk pilihan musik latar undangan.
            </p>
            <a href="{{ route('admin.music-tracks.create') }}" class="inline-flex items-center gap-1.5 px-4 py-2 bg-amber-600 text-white text-xs font-semibold rounded-xl hover:bg-amber-700 transition-colors">
                + Tambah Lagu Pertama
            </a>
        </div>
        @else
        
        {{-- 1. Mobile Cards View (< md) --}}
        <div class="md:hidden divide-y divide-stone-100">
            @foreach($tracks as $track)
            <div class="p-4 space-y-3">
                <div class="flex items-start justify-between gap-3">
                    <div class="flex items-center gap-3 min-w-0">
                        <div class="w-10 h-10 rounded-xl bg-amber-50 border border-amber-200/70 flex items-center justify-center text-amber-600 shrink-0">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19V6l12-3v13M9 19c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zm12-3c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2z"/>
                            </svg>
                        </div>
                        <div class="min-w-0">
                            <h3 class="font-bold text-stone-900 text-sm truncate">{{ $track->title }}</h3>
                            <p class="text-xs text-stone-500 truncate">{{ $track->artist ?: 'Unknown Artist' }}</p>
                        </div>
                    </div>

                    <span class="inline-block px-2.5 py-0.5 rounded-full text-[10px] font-semibold bg-stone-100 text-stone-700 border border-stone-200 shrink-0">
                        {{ $track->category ?: 'Umum' }}
                    </span>
                </div>

                {{-- Audio Player --}}
                <div class="pt-1">
                    <audio controls preload="none" class="w-full h-8">
                        <source src="{{ $track->audio_url }}" type="audio/mpeg">
                        Browser tidak mendukung audio.
                    </audio>
                </div>

                {{-- Controls & Actions Bar --}}
                <div class="pt-2 border-t border-stone-100 flex items-center justify-between gap-2">
                    <form method="POST" action="{{ route('admin.music-tracks.toggle-active', $track) }}">
                        @csrf
                        <button type="submit" class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider transition-colors cursor-pointer {{ $track->is_active ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-rose-50 text-rose-700 border border-rose-200' }}">
                            <span class="w-1.5 h-1.5 rounded-full {{ $track->is_active ? 'bg-emerald-500' : 'bg-rose-500' }}"></span>
                            {{ $track->is_active ? 'Aktif' : 'Nonaktif' }}
                        </button>
                    </form>

                    <div class="flex items-center gap-2">
                        <a href="{{ route('admin.music-tracks.edit', $track) }}"
                           class="px-3 py-1.5 text-xs font-semibold rounded-lg bg-stone-100 hover:bg-stone-200 text-stone-700 transition-colors flex items-center gap-1">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                            </svg>
                            <span>Edit</span>
                        </a>

                        <form method="POST" action="{{ route('admin.music-tracks.destroy', $track) }}" onsubmit="return confirm('Apakah Anda yakin ingin menghapus lagu ini dari Pustaka Musik?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                    class="p-1.5 rounded-lg text-rose-500 hover:text-rose-700 hover:bg-rose-50 transition-colors cursor-pointer"
                                    title="Hapus Lagu">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                </svg>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        {{-- 2. Desktop Table View (>= md) --}}
        <div class="hidden md:block overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead>
                    <tr class="bg-stone-50/80 border-b border-stone-200/80 text-stone-500 uppercase tracking-wider font-semibold">
                        <th class="py-3.5 px-4">Judul Lagu &amp; Artis</th>
                        <th class="py-3.5 px-4">Kategori</th>
                        <th class="py-3.5 px-4">Pratinjau Audio</th>
                        <th class="py-3.5 px-4 text-center">Status</th>
                        <th class="py-3.5 px-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-100 font-medium">
                    @foreach($tracks as $track)
                    <tr class="hover:bg-stone-50/60 transition-colors">
                        <td class="py-3.5 px-4">
                            <div class="flex items-center gap-3">
                                <div class="w-9 h-9 rounded-xl bg-amber-50 border border-amber-200/70 flex items-center justify-center text-amber-600 shrink-0">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19V6l12-3v13M9 19c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zm12-3c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2z"/>
                                    </svg>
                                </div>
                                <div>
                                    <p class="font-semibold text-stone-900 text-sm">{{ $track->title }}</p>
                                    <p class="text-[11px] text-stone-500">{{ $track->artist ?: 'Unknown Artist' }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="py-3.5 px-4">
                            <span class="inline-block px-2.5 py-1 rounded-full text-[11px] font-semibold bg-stone-100 text-stone-700 border border-stone-200">
                                {{ $track->category ?: 'Umum' }}
                            </span>
                        </td>
                        <td class="py-3.5 px-4">
                            <audio controls preload="none" class="h-8 max-w-[220px]">
                                <source src="{{ $track->audio_url }}" type="audio/mpeg">
                                Browser Anda tidak mendukung pemutar audio.
                            </audio>
                        </td>
                        <td class="py-3.5 px-4 text-center">
                            <form method="POST" action="{{ route('admin.music-tracks.toggle-active', $track) }}">
                                @csrf
                                <button type="submit" class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider transition-colors cursor-pointer {{ $track->is_active ? 'bg-emerald-50 text-emerald-700 border border-emerald-200 hover:bg-emerald-100' : 'bg-rose-50 text-rose-700 border border-rose-200 hover:bg-rose-100' }}">
                                    <span class="w-1.5 h-1.5 rounded-full {{ $track->is_active ? 'bg-emerald-500' : 'bg-rose-500' }}"></span>
                                    {{ $track->is_active ? 'Aktif' : 'Nonaktif' }}
                                </button>
                            </form>
                        </td>
                        <td class="py-3.5 px-4 text-right">
                            <div class="flex items-center justify-end gap-2">
                                <a href="{{ route('admin.music-tracks.edit', $track) }}"
                                   class="p-1.5 rounded-lg text-stone-500 hover:text-stone-900 hover:bg-stone-100 transition-colors"
                                   title="Edit Lagu">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                    </svg>
                                </a>
                                <form method="POST" action="{{ route('admin.music-tracks.destroy', $track) }}" onsubmit="return confirm('Apakah Anda yakin ingin menghapus lagu ini dari Pustaka Musik?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="p-1.5 rounded-lg text-rose-500 hover:text-rose-700 hover:bg-rose-50 transition-colors cursor-pointer"
                                            title="Hapus Lagu">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                        </svg>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        @if($tracks->hasPages())
        <div class="p-4 border-t border-stone-200">
            {{ $tracks->links() }}
        </div>
        @endif
        @endif
    </div>

</div>
@endsection
