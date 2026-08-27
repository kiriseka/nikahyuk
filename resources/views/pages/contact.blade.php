@extends('pages.layout')

@section('title', 'Hubungi Kami & Layanan Pelanggan')
@section('meta_description', 'Kontak dan Layanan Pelanggan ' . ($brandSetting->brand_name ?? 'TemanHidup') . ' — Bantuan teknis, informasi kemitraan, dan customer care.')

@section('content')
<div class="space-y-8 text-stone-700 leading-relaxed text-xs sm:text-sm">

    {{-- Title Header --}}
    <div class="border-b border-stone-200 pb-6 space-y-2">
        <span class="px-3 py-1 bg-amber-100 text-amber-900 text-[10px] font-bold uppercase tracking-wider rounded-full">Customer Support</span>
        <h1 class="font-serif-luxury text-3xl sm:text-4xl text-stone-900 font-semibold">
            Hubungi Kami &amp; Pusat Bantuan
        </h1>
        <p class="text-xs text-stone-500">Kami siap membantu mewujudkan momen pernikahan impian Anda bersama {{ $brandSetting->brand_name ?? 'TemanHidup' }}.</p>
    </div>

    {{-- Cards Grid --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 pt-2">
        
        {{-- Card 1: WhatsApp Support --}}
        <div class="p-6 bg-stone-50 rounded-2xl border border-stone-200/80 space-y-3">
            <div class="w-10 h-10 rounded-xl bg-emerald-100 text-emerald-800 flex items-center justify-center text-xl">
                💬
            </div>
            <h3 class="text-sm font-bold text-stone-900">WhatsApp Helpdesk (Respon Cepat)</h3>
            <p class="text-xs text-stone-500">Layanan konsultasi tema, panduan aktivasi paket, dan bantuan teknis hari-H resepsi.</p>
            <p class="text-sm font-bold text-emerald-700">{{ $brandSetting->phone ?? '+62 812-3456-7890' }}</p>
            <a href="{{ $brandSetting->whatsapp_url ?? 'https://wa.me/6281234567890' }}"
               target="_blank" rel="noopener"
               class="inline-flex items-center gap-1.5 px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-xs font-semibold transition-colors shadow-2xs">
                <span>Chat via WhatsApp</span> &rarr;
            </a>
        </div>

        {{-- Card 2: Email Support --}}
        <div class="p-6 bg-stone-50 rounded-2xl border border-stone-200/80 space-y-3">
            <div class="w-10 h-10 rounded-xl bg-amber-100 text-amber-800 flex items-center justify-center text-xl">
                ✉️
            </div>
            <h3 class="text-sm font-bold text-stone-900">Email Resmi Layanan</h3>
            <p class="text-xs text-stone-500">Kirimkan pertanyaan seputar kerjasama vendor WO, kendala pembayaran, atau permohonan refund.</p>
            <p class="text-sm font-bold text-amber-800">{{ $brandSetting->email ?? 'support@temanhidup.id' }}</p>
            <a href="mailto:{{ $brandSetting->email ?? 'support@temanhidup.id' }}"
               class="inline-flex items-center gap-1.5 px-4 py-2 bg-stone-900 hover:bg-stone-800 text-white rounded-xl text-xs font-semibold transition-colors shadow-2xs">
                <span>Kirim Email</span> &rarr;
            </a>
        </div>

    </div>

    {{-- Company Information & Office Details --}}
    <div class="p-6 bg-amber-50/50 rounded-2xl border border-amber-200/60 space-y-4">
        <h3 class="text-sm font-bold text-stone-900 flex items-center gap-2">
            <span>🏢</span>
            <span>Identitas Usaha &amp; Kantor Operasional</span>
        </h3>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
            <div>
                <p class="font-bold text-stone-800">Nama Layanan / Brand:</p>
                <p class="text-stone-600">{{ $brandSetting->brand_name ?? 'TemanHidup' }}</p>
            </div>
            <div>
                <p class="font-bold text-stone-800">Badan Hukum / Usaha:</p>
                <p class="text-stone-600">{{ $brandSetting->company_name ?? 'PT Teman Hidup Digital' }}</p>
            </div>
            <div>
                <p class="font-bold text-stone-800">Jam Operasional Layanan:</p>
                <p class="text-stone-600">{{ $brandSetting->operating_hours ?? 'Senin – Sabtu: 08.00 – 21.00 WIB' }}</p>
            </div>
            <div>
                <p class="font-bold text-stone-800">Website Resmi:</p>
                <p class="text-stone-600"><a href="{{ $brandSetting->website_url ?? 'https://temanhidup.my.id' }}" class="text-amber-800 underline" target="_blank">{{ $brandSetting->website_url ?? 'https://temanhidup.my.id' }}</a></p>
            </div>
            <div class="sm:col-span-2">
                <p class="font-bold text-stone-800">Alamat Kantor &amp; Korespondensi:</p>
                <p class="text-stone-600">{{ $brandSetting->address ?? 'Jl. Kemang Raya No. 18, Mampang Prapatan, Jakarta Selatan, DKI Jakarta 12730, Indonesia' }}</p>
            </div>
        </div>
    </div>

</div>
@endsection
