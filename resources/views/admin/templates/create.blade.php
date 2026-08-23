@extends('admin.layouts.app')

@section('title', 'Tambah Template Baru')
@section('page-title', 'Tambah Template')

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
    </div>

    {{-- Form Card --}}
    <div class="bg-white border border-stone-200/80 rounded-2xl p-6 sm:p-8 shadow-xs">
        <div class="mb-6 pb-6 border-b border-stone-100">
            <h1 class="text-2xl font-light text-stone-900" style="font-family: 'Cormorant Garamond', serif;">
                Tambah Template Baru
            </h1>
            <p class="text-xs text-stone-500 mt-1">
                Daftarkan tema desain undangan baru ke dalam katalog NikahYuk.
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

        <form method="POST" action="{{ route('admin.templates.store') }}" enctype="multipart/form-data" class="space-y-5"
              x-data="{
                  name: '{{ old('name', '') }}',
                  slug: '{{ old('slug', '') }}',
                  autoSlug: true,
                  updateSlug() {
                      if (this.autoSlug && this.name) {
                          this.slug = this.name.toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/(^-|-$)+/g, '');
                      }
                  }
              }">
            @csrf

            <div>
                <label for="name" class="block text-xs font-medium text-stone-700 mb-1">Nama Template *</label>
                <input type="text"
                       id="name"
                       name="name"
                       x-model="name"
                       @input="updateSlug()"
                       placeholder="Contoh: Islamic Floral Gold"
                       required
                       class="w-full px-3.5 py-2 text-xs rounded-xl bg-stone-50 border border-stone-200 text-stone-800 focus:outline-none focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500">
            </div>

            <div>
                <label for="slug" class="block text-xs font-medium text-stone-700 mb-1">Slug Template (harus sesuai folder view di <code class="font-mono bg-stone-100 px-1 py-0.5 rounded">guest/templates/{slug}</code>) *</label>
                <input type="text"
                       id="slug"
                       name="slug"
                       x-model="slug"
                       @focus="autoSlug = false"
                       placeholder="islamic-floral"
                       required
                       class="w-full px-3.5 py-2 text-xs rounded-xl bg-stone-50 border border-stone-200 text-stone-800 font-mono focus:outline-none focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500">
            </div>

            <div>
                <label for="description" class="block text-xs font-medium text-stone-700 mb-1">Deskripsi Singkat Tema</label>
                <textarea id="description"
                          name="description"
                          rows="3"
                          placeholder="Jelaskan karakteristik nuansa tema, palet warna, dan kecocokan acaranya..."
                          class="w-full px-3.5 py-2 text-xs rounded-xl bg-stone-50 border border-stone-200 text-stone-800 focus:outline-none focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500">{{ old('description') }}</textarea>
            </div>

            <div>
                <label for="preview_image" class="block text-xs font-medium text-stone-700 mb-1">Thumbnail Gambar Preview (Opsional)</label>
                <input type="file"
                       id="preview_image"
                       name="preview_image"
                       accept="image/jpeg,image/png,image/webp"
                       class="w-full px-3.5 py-2 text-xs rounded-xl bg-stone-50 border border-stone-200 text-stone-800 focus:outline-none focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500">
                <p class="text-[11px] text-stone-400 mt-1">Format: JPG, PNG, atau WebP (maks. 2MB).</p>
            </div>

            <div class="pt-2">
                <label class="flex items-center gap-3 cursor-pointer">
                    <input type="checkbox"
                           name="is_active"
                           value="1"
                           {{ old('is_active', '1') ? 'checked' : '' }}
                           class="w-4 h-4 text-amber-600 rounded border-stone-300 focus:ring-amber-500">
                    <span class="text-xs font-medium text-stone-800">
                        Aktifkan template langsung di katalog pasangan
                    </span>
                </label>
            </div>

            <div class="pt-6 border-t border-stone-100 flex items-center justify-end gap-3">
                <a href="{{ route('admin.templates.index') }}" class="px-4 py-2 text-xs font-medium text-stone-600 hover:text-stone-900 bg-stone-100 hover:bg-stone-200 rounded-xl transition-colors">
                    Batal
                </a>
                <button type="submit" class="px-6 py-2 text-xs font-semibold text-white bg-amber-600 hover:bg-amber-700 rounded-xl shadow-sm hover:shadow transition-all">
                    Simpan Template
                </button>
            </div>
        </form>
    </div>

</div>
@endsection
