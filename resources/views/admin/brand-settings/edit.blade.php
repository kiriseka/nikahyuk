@extends('admin.layouts.app')
@section('title', 'Pengaturan Brand & Kontak Usaha')

@section('content')
<div class="space-y-6 max-w-4xl">

    {{-- Header Banner --}}
    <div class="bg-white border border-stone-200/80 rounded-2xl p-6 shadow-xs">
        <div class="flex items-center justify-between flex-wrap gap-4">
            <div>
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider bg-amber-100 text-amber-900 border border-amber-300">
                    🏢 Informasi Legalitas &amp; Kontak
                </span>
                <h1 class="text-2xl font-bold text-stone-900 mt-2" style="font-family: 'Cormorant Garamond', serif; font-size: 1.75rem;">
                    Identitas Brand, Alamat &amp; Kontak Layanan
                </h1>
                <p class="text-xs text-stone-500 mt-1">
                    Kelola informasi resmi yang ditampilkan secara publik pada Landing Page, Halaman Syarat &amp; Ketentuan, Kebijakan Privasi, Halaman Kontak, dan Dashboard Mempelai.
                </p>
            </div>

            <div class="flex items-center gap-2">
                <a href="{{ route('pages.contact') }}" target="_blank"
                   class="px-4 py-2 bg-stone-100 hover:bg-stone-200 text-stone-700 rounded-xl text-xs font-semibold transition-colors flex items-center gap-1.5">
                    <span>Lihat Halaman Kontak</span>
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                    </svg>
                </a>
            </div>
        </div>
    </div>

    {{-- Form --}}
    <form method="POST" action="{{ route('admin.brand-settings.update') }}" class="space-y-6">
        @csrf
        @method('PUT')

        {{-- 1. Identitas Brand & Legalitas --}}
        <div class="bg-white border border-stone-200/80 rounded-2xl p-6 shadow-xs space-y-4">
            <h2 class="text-sm font-bold text-stone-900 flex items-center gap-2 border-b border-stone-100 pb-3">
                <span>🏷️</span>
                <span>Identitas Brand &amp; Badan Usaha</span>
            </h2>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                <div>
                    <label for="brand_name" class="block font-semibold text-stone-700 mb-1">Nama Brand Utama <span class="text-rose-500">*</span></label>
                    <input type="text" name="brand_name" id="brand_name" value="{{ old('brand_name', $setting->brand_name) }}" required
                           class="w-full rounded-xl border border-stone-300 px-3.5 py-2.5 text-xs text-stone-800 focus:ring-amber-500 focus:border-amber-500">
                </div>

                <div>
                    <label for="company_name" class="block font-semibold text-stone-700 mb-1">Nama Perusahaan / Badan Hukum (PT/CV) <span class="text-rose-500">*</span></label>
                    <input type="text" name="company_name" id="company_name" value="{{ old('company_name', $setting->company_name) }}" required
                           class="w-full rounded-xl border border-stone-300 px-3.5 py-2.5 text-xs text-stone-800 focus:ring-amber-500 focus:border-amber-500">
                </div>

                <div class="sm:col-span-2">
                    <label for="tagline" class="block font-semibold text-stone-700 mb-1">Tagline &amp; Deskripsi Singkat <span class="text-rose-500">*</span></label>
                    <input type="text" name="tagline" id="tagline" value="{{ old('tagline', $setting->tagline) }}" required
                           class="w-full rounded-xl border border-stone-300 px-3.5 py-2.5 text-xs text-stone-800 focus:ring-amber-500 focus:border-amber-500">
                </div>
            </div>
        </div>

        {{-- 2. Kontak Layanan Pelanggan --}}
        <div class="bg-white border border-stone-200/80 rounded-2xl p-6 shadow-xs space-y-4">
            <h2 class="text-sm font-bold text-stone-900 flex items-center gap-2 border-b border-stone-100 pb-3">
                <span>📞</span>
                <span>Kontak Layanan Pelanggan (Customer Care)</span>
            </h2>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 text-xs">
                <div>
                    <label for="email" class="block font-semibold text-stone-700 mb-1">Email Resmi Support <span class="text-rose-500">*</span></label>
                    <input type="email" name="email" id="email" value="{{ old('email', $setting->email) }}" required
                           class="w-full rounded-xl border border-stone-300 px-3.5 py-2.5 text-xs text-stone-800 focus:ring-amber-500 focus:border-amber-500">
                </div>

                <div>
                    <label for="phone" class="block font-semibold text-stone-700 mb-1">Nomor Telepon Kantor <span class="text-rose-500">*</span></label>
                    <input type="text" name="phone" id="phone" value="{{ old('phone', $setting->phone) }}" required
                           class="w-full rounded-xl border border-stone-300 px-3.5 py-2.5 text-xs text-stone-800 focus:ring-amber-500 focus:border-amber-500">
                </div>

                <div>
                    <label for="whatsapp_number" class="block font-semibold text-stone-700 mb-1">Nomor WhatsApp CS (Format: 628...) <span class="text-rose-500">*</span></label>
                    <input type="text" name="whatsapp_number" id="whatsapp_number" value="{{ old('whatsapp_number', $setting->whatsapp_number) }}" required
                           class="w-full rounded-xl border border-stone-300 px-3.5 py-2.5 text-xs text-stone-800 focus:ring-amber-500 focus:border-amber-500">
                </div>
            </div>
        </div>

        {{-- 3. Alamat Kantor & Jam Operasional --}}
        <div class="bg-white border border-stone-200/80 rounded-2xl p-6 shadow-xs space-y-4">
            <h2 class="text-sm font-bold text-stone-900 flex items-center gap-2 border-b border-stone-100 pb-3">
                <span>📍</span>
                <span>Alamat Kantor &amp; Jam Operasional</span>
            </h2>

            <div class="space-y-4 text-xs">
                <div>
                    <label for="operating_hours" class="block font-semibold text-stone-700 mb-1">Jam Operasional Layanan CS <span class="text-rose-500">*</span></label>
                    <input type="text" name="operating_hours" id="operating_hours" value="{{ old('operating_hours', $setting->operating_hours) }}" required
                           placeholder="Contoh: Senin – Sabtu: 08.00 – 21.00 WIB"
                           class="w-full rounded-xl border border-stone-300 px-3.5 py-2.5 text-xs text-stone-800 focus:ring-amber-500 focus:border-amber-500">
                </div>

                <div>
                    <label for="address" class="block font-semibold text-stone-700 mb-1">Alamat Lengkap Kantor Operasional <span class="text-rose-500">*</span></label>
                    <textarea name="address" id="address" rows="3" required
                              class="w-full rounded-xl border border-stone-300 px-3.5 py-2.5 text-xs text-stone-800 focus:ring-amber-500 focus:border-amber-500">{{ old('address', $setting->address) }}</textarea>
                </div>
            </div>
        </div>

        {{-- 4. Tautan Website & Media Sosial --}}
        <div class="bg-white border border-stone-200/80 rounded-2xl p-6 shadow-xs space-y-4">
            <h2 class="text-sm font-bold text-stone-900 flex items-center gap-2 border-b border-stone-100 pb-3">
                <span>🌐</span>
                <span>Tautan Website &amp; Media Sosial</span>
            </h2>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                <div>
                    <label for="website_url" class="block font-semibold text-stone-700 mb-1">URL Website Utama <span class="text-rose-500">*</span></label>
                    <input type="url" name="website_url" id="website_url" value="{{ old('website_url', $setting->website_url) }}" required
                           class="w-full rounded-xl border border-stone-300 px-3.5 py-2.5 text-xs text-stone-800 focus:ring-amber-500 focus:border-amber-500">
                </div>

                <div>
                    <label for="instagram_url" class="block font-semibold text-stone-700 mb-1">Instagram URL</label>
                    <input type="url" name="instagram_url" id="instagram_url" value="{{ old('instagram_url', $setting->instagram_url) }}"
                           placeholder="https://instagram.com/temanhidup.official"
                           class="w-full rounded-xl border border-stone-300 px-3.5 py-2.5 text-xs text-stone-800 focus:ring-amber-500 focus:border-amber-500">
                </div>

                <div>
                    <label for="facebook_url" class="block font-semibold text-stone-700 mb-1">Facebook URL</label>
                    <input type="url" name="facebook_url" id="facebook_url" value="{{ old('facebook_url', $setting->facebook_url) }}"
                           placeholder="https://facebook.com/temanhidup.official"
                           class="w-full rounded-xl border border-stone-300 px-3.5 py-2.5 text-xs text-stone-800 focus:ring-amber-500 focus:border-amber-500">
                </div>

                <div>
                    <label for="tiktok_url" class="block font-semibold text-stone-700 mb-1">TikTok URL</label>
                    <input type="url" name="tiktok_url" id="tiktok_url" value="{{ old('tiktok_url', $setting->tiktok_url) }}"
                           placeholder="https://tiktok.com/@temanhidup.official"
                           class="w-full rounded-xl border border-stone-300 px-3.5 py-2.5 text-xs text-stone-800 focus:ring-amber-500 focus:border-amber-500">
                </div>
            </div>
        </div>

        {{-- Submit Button --}}
        <div class="flex items-center justify-end gap-3 pt-2">
            <button type="submit"
                    class="px-6 py-3 bg-stone-900 hover:bg-stone-800 text-white text-xs font-bold rounded-xl shadow-md transition-all flex items-center gap-2">
                <span>Simpan Perubahan Informasi</span>
                <span>&rarr;</span>
            </button>
        </div>

    </form>

</div>
@endsection
