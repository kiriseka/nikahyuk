@extends('couple.layouts.dashboard')
@section('title', 'Video Pernikahan')

@section('dashboard-content')

@php
    $canAccess = $couple->canUploadVideo();
    $canAdd = $couple->canAddVideo();
    $limit = $couple->video_limit;
    $count = $videos->count();
@endphp

<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-4">
    <div>
        <h1 class="text-2xl sm:text-3xl font-light text-stone-900" style="font-family: 'Cormorant Garamond', serif; font-weight: 600;">
            Video Pernikahan
        </h1>
        <p class="text-xs sm:text-sm text-stone-500 mt-0.5">
            Tambahkan video highlight pre-wedding atau highlight reel pernikahan dari YouTube / Vimeo ke halaman undangan Anda.
        </p>
    </div>

    @if($canAccess)
    <div class="flex items-center gap-2">
        <span class="px-3 py-1 bg-stone-100 border border-stone-200 rounded-full text-xs font-semibold text-stone-700">
            🎬 {{ $count }} / {{ $limit ? $limit . ' Video' : 'Unlimited' }}
        </span>
    </div>
    @endif
</div>

{{-- Quota Usage Status --}}
@if($canAccess)
<div class="mb-6 p-4 rounded-2xl border flex flex-col sm:flex-row sm:items-center justify-between gap-3 {{ !$canAdd ? 'bg-amber-50/70 border-amber-200 text-amber-900' : 'bg-stone-50 border-stone-200/80 text-stone-700' }}">
    <div class="flex items-center gap-2.5 text-xs">
        <span class="text-base">{{ !$canAdd ? '⚠️' : '📊' }}</span>
        <div>
            <span class="font-bold">Status Kuota Video:</span>
            <span>{{ $count }} dari {{ $limit ? $limit . ' Video' : 'Unlimited' }} (Paket {{ $couple->plan_label }})</span>
        </div>
    </div>
    @if(!$canAdd && $limit !== null)
    <a href="{{ route('couple.upgrade.show', $couple) }}"
       class="inline-flex items-center gap-1 text-xs font-bold text-amber-800 hover:text-amber-950 underline shrink-0">
        <span>Upgrade untuk lebih banyak video</span> &rarr;
    </a>
    @endif
</div>
@endif

{{-- Upsell block for locked tiers --}}
@if(!$canAccess)
<div class="bg-amber-50/80 border-2 border-dashed border-amber-300 rounded-2xl p-6 sm:p-8 mb-8 text-center shadow-xs">
    <div class="w-12 h-12 rounded-2xl bg-amber-100 text-amber-700 flex items-center justify-center mx-auto mb-3 text-2xl shadow-inner">
        🔒
    </div>
    <h3 class="text-base font-bold text-stone-900">Fitur Video Pernikahan</h3>
    <p class="text-xs text-stone-600 max-w-md mx-auto mt-1 mb-5">
        Tampilkan video highlight pre-wedding atau highlight reel dari YouTube / Vimeo langsung di undangan Anda.
        Fitur ini tersedia mulai <strong>Paket Silver</strong>.
    </p>
    <button type="button"
            @click="$dispatch('open-upsell', {
                title: '🎬 Fitur Video Pernikahan',
                message: 'Tambahkan video highlight pre-wedding atau momen spesial dari YouTube / Vimeo ke halaman undangan Anda.<br><br>Tersedia mulai <strong>Paket Silver (1 video)</strong> dan <strong>Gold VIP (3 video)</strong>.',
                icon: '🎬'
            })"
            class="px-6 py-2.5 bg-stone-900 text-white rounded-xl text-xs font-bold hover:bg-stone-800 transition-all shadow-xs cursor-pointer">
        Lihat Pilihan Upgrade ↗
    </button>
</div>
@endif

{{-- Quota full block --}}
@if($canAccess && !$canAdd)
<div class="bg-amber-50/80 border-2 border-dashed border-amber-300 rounded-2xl p-6 sm:p-8 mb-8 text-center shadow-xs">
    <div class="w-12 h-12 rounded-2xl bg-amber-100 text-amber-700 flex items-center justify-center mx-auto mb-3 text-2xl shadow-inner">
        🔒
    </div>
    <h3 class="text-base font-bold text-stone-900">Batas Kuota Video Tercapai</h3>
    <p class="text-xs text-stone-600 max-w-md mx-auto mt-1 mb-5">
        Paket <strong>{{ $couple->plan_label }}</strong> Anda memiliki batas maksimal <strong>{{ $limit }} video</strong>.
        Hapus video yang ada atau upgrade ke Gold VIP untuk menambahkan lebih banyak.
    </p>
    <a href="{{ route('couple.upgrade.show', $couple) }}"
       class="inline-flex items-center gap-2 px-6 py-2.5 bg-stone-900 text-white rounded-xl text-xs font-bold hover:bg-stone-800 transition-all shadow-xs">
        Upgrade ke Gold VIP ↗
    </a>
</div>
@endif

{{-- Add Video Form --}}
@if($canAccess && $canAdd)
<div class="bg-white border border-stone-200/80 rounded-2xl p-5 sm:p-6 shadow-xs mb-6"
     x-data="{ open: true }">
    <button type="button" @click="open = !open"
            class="w-full flex items-center justify-between gap-3 text-left">
        <div class="flex items-center gap-2.5">
            <div class="w-9 h-9 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center text-lg shrink-0">
                ➕
            </div>
            <div>
                <h2 class="text-sm font-bold text-stone-900">Tambah Video Baru</h2>
                <p class="text-xs text-stone-500">Tempel link YouTube atau Vimeo</p>
            </div>
        </div>
        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-stone-400 transition-transform duration-200 shrink-0" :class="open ? 'rotate-180' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
        </svg>
    </button>

    <div x-show="open" x-transition class="mt-5 border-t border-stone-100 pt-5">
        <form method="POST" action="{{ route('couple.videos.store', $couple) }}" class="space-y-4">
            @csrf

            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-stone-700 mb-1.5">
                    URL Video * <span class="font-normal normal-case text-stone-500">(YouTube, Vimeo)</span>
                </label>
                <input type="url" name="url" value="{{ old('url') }}" required
                       placeholder="https://www.youtube.com/watch?v=..."
                       class="w-full text-sm bg-stone-50 border border-stone-200 rounded-xl px-4 py-2.5 focus:bg-white focus:outline-none focus:border-amber-500 transition-colors">
                @error('url')
                    <p class="text-xs text-rose-500 mt-1">{{ $message }}</p>
                @enderror
                <p class="text-[11px] text-stone-400 mt-1">
                    Contoh: <code>https://youtu.be/dQw4w9WgXcQ</code> atau <code>https://vimeo.com/123456789</code>
                </p>
            </div>

            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-stone-700 mb-1.5">
                    Judul Video <span class="font-normal normal-case text-stone-500">(opsional)</span>
                </label>
                <input type="text" name="title" value="{{ old('title') }}"
                       placeholder="Contoh: Highlight Pre-Wedding Kami"
                       maxlength="100"
                       class="w-full text-sm bg-stone-50 border border-stone-200 rounded-xl px-4 py-2.5 focus:bg-white focus:outline-none focus:border-amber-500 transition-colors">
                @error('title')
                    <p class="text-xs text-rose-500 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex justify-end">
                <button type="submit"
                        class="px-6 py-2.5 bg-stone-900 hover:bg-stone-700 text-white text-xs font-bold rounded-xl transition-colors shadow-xs flex items-center gap-2">
                    <span>🎬</span> Tambah Video
                </button>
            </div>
        </form>
    </div>
</div>
@endif

{{-- Video List --}}
@if($videos->isNotEmpty())
<div class="space-y-4">
    <h2 class="text-sm font-bold text-stone-800 flex items-center gap-2">
        <span>🎬</span> Video di Halaman Undangan ({{ $count }})
    </h2>

    @foreach($videos as $video)
    <div class="bg-white border border-stone-200/80 rounded-2xl overflow-hidden shadow-xs"
         x-data="{ editing: false }">

        <div class="flex flex-col sm:flex-row">

            {{-- Embed Preview --}}
            <div class="sm:w-64 shrink-0 bg-stone-900 aspect-video sm:aspect-auto flex items-center justify-center relative overflow-hidden">
                @if($video->embed_url)
                    <iframe
                        src="{{ $video->embed_url }}"
                        class="w-full h-full min-h-[160px]"
                        frameborder="0"
                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                        allowfullscreen
                        loading="lazy">
                    </iframe>
                @else
                    <div class="flex flex-col items-center justify-center text-stone-400 p-6 text-center">
                        <span class="text-3xl mb-2">🎬</span>
                        <p class="text-xs">Pratinjau tidak tersedia</p>
                    </div>
                @endif
            </div>

            {{-- Info & Actions --}}
            <div class="flex-1 p-4 sm:p-5 flex flex-col justify-between gap-3">
                <div>
                    <div class="flex items-start justify-between gap-2">
                        <div>
                            <p class="text-sm font-semibold text-stone-900">
                                {{ $video->title ?: 'Video Tanpa Judul' }}
                            </p>
                            <p class="text-[11px] text-stone-400 mt-0.5 break-all">
                                {{ $video->url }}
                            </p>
                        </div>
                        <span class="shrink-0 px-2 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider
                            {{ $video->platform === 'youtube' ? 'bg-red-100 text-red-700' : ($video->platform === 'vimeo' ? 'bg-blue-100 text-blue-700' : 'bg-stone-100 text-stone-600') }}">
                            {{ $video->platform ?? 'other' }}
                        </span>
                    </div>
                </div>

                {{-- Actions --}}
                <div class="flex flex-wrap items-center gap-2 border-t border-stone-100 pt-3">
                    <button type="button" @click="editing = !editing"
                            class="px-3 py-1.5 bg-stone-100 hover:bg-stone-200 text-stone-700 text-xs font-semibold rounded-lg transition-colors flex items-center gap-1.5">
                        ✏️ Edit
                    </button>

                    <form method="POST" action="{{ route('couple.videos.destroy', [$couple, $video]) }}"
                          onsubmit="return confirm('Hapus video ini dari undangan?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                                class="px-3 py-1.5 bg-rose-50 hover:bg-rose-100 text-rose-600 text-xs font-semibold rounded-lg transition-colors flex items-center gap-1.5 border border-rose-200">
                            🗑️ Hapus
                        </button>
                    </form>
                </div>

                {{-- Edit Form --}}
                <div x-show="editing" x-transition class="border-t border-stone-100 pt-4">
                    <form method="POST" action="{{ route('couple.videos.update', [$couple, $video]) }}" class="space-y-3">
                        @csrf
                        @method('PUT')

                        <div>
                            <label class="block text-[11px] font-semibold uppercase tracking-wider text-stone-600 mb-1">URL Video *</label>
                            <input type="url" name="url" value="{{ $video->url }}" required
                                   class="w-full text-xs bg-stone-50 border border-stone-200 rounded-lg px-3 py-2 focus:bg-white focus:outline-none focus:border-amber-500 transition-colors">
                        </div>
                        <div>
                            <label class="block text-[11px] font-semibold uppercase tracking-wider text-stone-600 mb-1">Judul Video</label>
                            <input type="text" name="title" value="{{ $video->title }}" maxlength="100"
                                   class="w-full text-xs bg-stone-50 border border-stone-200 rounded-lg px-3 py-2 focus:bg-white focus:outline-none focus:border-amber-500 transition-colors">
                        </div>

                        <div class="flex gap-2 justify-end">
                            <button type="button" @click="editing = false"
                                    class="px-3 py-1.5 text-xs text-stone-600 hover:text-stone-900 rounded-lg transition-colors">
                                Batal
                            </button>
                            <button type="submit"
                                    class="px-4 py-1.5 bg-stone-900 text-white text-xs font-bold rounded-lg hover:bg-stone-700 transition-colors">
                                Simpan
                            </button>
                        </div>
                    </form>
                </div>

            </div>
        </div>
    </div>
    @endforeach
</div>

@elseif($canAccess)
{{-- Empty state --}}
<div class="bg-stone-50 border-2 border-dashed border-stone-200 rounded-2xl p-10 text-center">
    <span class="text-4xl block mb-3">🎬</span>
    <h3 class="text-sm font-semibold text-stone-700">Belum ada video</h3>
    <p class="text-xs text-stone-500 mt-1">Tempel link YouTube atau Vimeo di form di atas untuk menampilkan video di halaman undangan Anda.</p>
</div>
@endif

@endsection
