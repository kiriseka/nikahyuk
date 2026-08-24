@extends('admin.layouts.app')

@section('title', 'Katalog Tema & Template')
@section('page-title', 'Tema & Template')

@section('content')
<div class="space-y-6">

    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl sm:text-3xl font-light text-stone-900 tracking-wide" style="font-family: 'Cormorant Garamond', serif;">
                Katalog Tema & Desain Undangan
            </h1>
            <p class="text-xs text-stone-500 mt-1">
                Kelola template undangan digital, pratinjau desain, dan atur ketersediaan tema untuk pasangan.
            </p>
        </div>

        <a href="{{ route('admin.templates.create') }}"
           class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-amber-600 hover:bg-amber-700 text-white text-xs font-semibold shadow-sm hover:shadow transition-all">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            <span>Tambah Template Baru</span>
        </a>
    </div>

    {{-- Template Grid --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($templates as $template)
        <div class="bg-white border border-stone-200/80 rounded-2xl overflow-hidden shadow-xs hover:shadow-md transition-shadow flex flex-col">
            
            {{-- Image / Visual Header --}}
            <div class="h-48 bg-stone-900 relative flex items-center justify-center overflow-hidden group">
                @if($template->preview_image_path)
                    <img src="{{ asset('storage/' . $template->preview_image_path) }}"
                         alt="{{ $template->name }}"
                         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                @else
                    {{-- Styled Mockup Gradient --}}
                    <div class="w-full h-full bg-linear-to-br from-stone-900 via-stone-800 to-stone-950 p-6 flex flex-col items-center justify-center text-center">
                        <span class="text-xs uppercase tracking-widest text-amber-400 font-semibold mb-1">Theme Preview</span>
                        <h3 class="text-2xl font-light text-white" style="font-family: 'Cormorant Garamond', serif;">
                            {{ $template->name }}
                        </h3>
                        <span class="text-[11px] font-mono text-stone-400 mt-1">/{{ $template->slug }}</span>
                    </div>
                @endif

                {{-- Status Overlay Badge --}}
                <div class="absolute top-3 left-3">
                    <span class="px-2.5 py-1 text-[10px] font-semibold uppercase tracking-wider rounded-full shadow-xs {{ $template->is_active ? 'bg-emerald-500/90 text-white backdrop-blur-sm' : 'bg-rose-500/90 text-white backdrop-blur-sm' }}">
                        {{ $template->is_active ? 'Aktif' : 'Nonaktif' }}
                    </span>
                </div>

                {{-- Usage Badge --}}
                <div class="absolute top-3 right-3">
                    <span class="px-2.5 py-1 text-[10px] font-medium text-stone-200 bg-stone-900/80 backdrop-blur-sm rounded-full border border-stone-700/50">
                        {{ $template->couples_count }} Pengguna
                    </span>
                </div>

                {{-- Quick Preview Button Hover Overlay --}}
                <div class="absolute inset-0 bg-stone-900/60 backdrop-blur-xs opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center gap-2">
                    <a href="{{ route('admin.templates.preview', $template) }}"
                       target="_blank"
                       class="px-4 py-2 bg-white text-stone-900 hover:bg-amber-500 hover:text-stone-950 rounded-xl text-xs font-semibold shadow-lg transition-all flex items-center gap-1.5">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                        </svg>
                        <span>Live Preview</span>
                    </a>
                </div>
            </div>

            {{-- Content Details --}}
            <div class="p-5 flex-1 flex flex-col justify-between space-y-4">
                <div>
                    <div class="flex items-center justify-between">
                        <h3 class="text-lg font-semibold text-stone-900">
                            {{ $template->name }}
                        </h3>
                        <span class="text-[11px] font-mono bg-stone-100 text-stone-600 px-2 py-0.5 rounded">
                            {{ $template->slug }}
                        </span>
                    </div>

                    <p class="text-xs text-stone-500 mt-2 line-clamp-2 leading-relaxed">
                        {{ $template->description ?: 'Tidak ada deskripsi template.' }}
                    </p>
                </div>

                {{-- Action Bar --}}
                <div class="pt-4 border-t border-stone-100 flex items-center justify-between">
                    {{-- Toggle Active --}}
                    <form method="POST" action="{{ route('admin.templates.toggle-active', $template) }}">
                        @csrf
                        <button type="submit" class="text-xs font-medium {{ $template->is_active ? 'text-amber-600 hover:text-amber-700' : 'text-stone-500 hover:text-stone-800' }}">
                            {{ $template->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                        </button>
                    </form>

                    <div class="flex items-center gap-2">
                        <a href="{{ route('admin.templates.preview', $template) }}"
                           target="_blank"
                           title="Live Preview Tema"
                           class="p-2 text-stone-600 hover:text-amber-600 bg-stone-100 hover:bg-amber-50 rounded-lg transition-colors">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                            </svg>
                        </a>

                        <a href="{{ route('admin.templates.edit', $template) }}"
                           title="Edit Template"
                           class="p-2 text-stone-600 hover:text-stone-900 bg-stone-100 hover:bg-stone-200 rounded-lg transition-colors">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/>
                            </svg>
                        </a>

                        @if($template->couples_count === 0)
                        <form method="POST" action="{{ route('admin.templates.destroy', $template) }}" onsubmit="return confirm('Hapus template ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                    title="Hapus Template"
                                    class="p-2 text-stone-400 hover:text-rose-600 bg-stone-100 hover:bg-rose-50 rounded-lg transition-colors">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                </svg>
                            </button>
                        </form>
                        @endif
                    </div>
                </div>
            </div>

        </div>
        @endforeach
    </div>

</div>
@endsection
