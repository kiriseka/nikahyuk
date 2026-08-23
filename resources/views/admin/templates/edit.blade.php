@extends('admin.layouts.app')

@section('title', 'Edit Template: ' . $template->name)
@section('page-title', 'Edit Template')

@section('content')
<div class="max-w-2xl mx-auto space-y-6">

    {{-- Breadcrumb & Back --}}
    <div class="flex items-center justify-between">
        <a href="{{ route('admin.templates.index') }}" class="inline-flex items-center gap-1 text-xs text-stone-500 hover:text-stone-800 transition-colors">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            <span>Kembali ke Katalog Template</span>
        </a>

        <a href="{{ route('admin.templates.preview', $template) }}" target="_blank" class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-semibold text-amber-900 bg-amber-100 hover:bg-amber-200/80 border border-amber-300/60 rounded-lg transition-colors">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
            </svg>
            <span>Live Preview</span>
        </a>
    </div>

    {{-- Form Card --}}
    <div class="bg-white border border-stone-200/80 rounded-2xl p-6 sm:p-8 shadow-xs">
        <div class="mb-6 pb-6 border-b border-stone-100">
            <h1 class="text-2xl font-light text-stone-900" style="font-family: 'Cormorant Garamond', serif;">
                Edit Template
            </h1>
            <p class="text-xs text-stone-500 mt-1">
                Ubah informasi template dan ganti thumbnail preview.
            </p>
        </div>

        @if ($errors->any())
        <div class="mb-6 bg-rose-50 border border-rose-200 text-rose-800 px-4 py-3 rounded-xl text-xs space-y-1">
            <p class="font-semibold">Mohon perbaiki kesalahan berikut:</p>
            <ul class="list-disc list-inside space-y-0.5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <form method="POST" action="{{ route('admin.templates.update', $template) }}" enctype="multipart/form-data" class="space-y-5">
            @csrf
            @method('PUT')

            <div>
                <label for="name" class="block text-xs font-medium text-stone-700 mb-1">Nama Template *</label>
                <input type="text"
                       id="name"
                       name="name"
                       value="{{ old('name', $template->name) }}"
                       required
                       class="w-full px-3.5 py-2 text-xs rounded-xl bg-stone-50 border border-stone-200 text-stone-800 focus:outline-none focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500">
            </div>

            <div>
                <label for="slug" class="block text-xs font-medium text-stone-700 mb-1">Slug Template *</label>
                <input type="text"
                       id="slug"
                       name="slug"
                       value="{{ old('slug', $template->slug) }}"
                       required
                       class="w-full px-3.5 py-2 text-xs rounded-xl bg-stone-50 border border-stone-200 text-stone-800 font-mono focus:outline-none focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500">
            </div>

            <div>
                <label for="description" class="block text-xs font-medium text-stone-700 mb-1">Deskripsi Singkat Tema</label>
                <textarea id="description"
                          name="description"
                          rows="3"
                          class="w-full px-3.5 py-2 text-xs rounded-xl bg-stone-50 border border-stone-200 text-stone-800 focus:outline-none focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500">{{ old('description', $template->description) }}</textarea>
            </div>

            <div>
                <label for="preview_image" class="block text-xs font-medium text-stone-700 mb-1">Ganti Thumbnail Preview (Opsional)</label>
                @if($template->preview_image_path)
                <div class="mb-2 w-32 h-20 rounded-lg overflow-hidden border border-stone-200">
                    <img src="{{ asset('storage/' . $template->preview_image_path) }}" alt="{{ $template->name }}" class="w-full h-full object-cover">
                </div>
                @endif
                <input type="file"
                       id="preview_image"
                       name="preview_image"
                       accept="image/jpeg,image/png,image/webp"
                       class="w-full px-3.5 py-2 text-xs rounded-xl bg-stone-50 border border-stone-200 text-stone-800 focus:outline-none focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500">
            </div>

            <div class="pt-2">
                <label class="flex items-center gap-3 cursor-pointer">
                    <input type="checkbox"
                           name="is_active"
                           value="1"
                           {{ old('is_active', $template->is_active) ? 'checked' : '' }}
                           class="w-4 h-4 text-amber-600 rounded border-stone-300 focus:ring-amber-500">
                    <span class="text-xs font-medium text-stone-800">
                        Template Aktif di katalog
                    </span>
                </label>
            </div>

            <div class="pt-6 border-t border-stone-100 flex items-center justify-end gap-3">
                <a href="{{ route('admin.templates.index') }}" class="px-4 py-2 text-xs font-medium text-stone-600 hover:text-stone-900 bg-stone-100 hover:bg-stone-200 rounded-xl transition-colors">
                    Batal
                </a>
                <button type="submit" class="px-6 py-2 text-xs font-semibold text-white bg-amber-600 hover:bg-amber-700 rounded-xl shadow-sm hover:shadow transition-all">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>

</div>
@endsection
