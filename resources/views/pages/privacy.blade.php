@extends('pages.layout')

@section('title', 'Kebijakan Privasi')
@section('meta_description', 'Kebijakan Privasi dan Perlindungan Data Pengguna Platform ' . ($brandSetting->brand_name ?? 'TemanHidup') . ' — Keamanan data calon pengantin dan tamu undangan.')

@section('content')
<div class="space-y-8 text-stone-700 leading-relaxed text-xs sm:text-sm">

    {{-- Title Header --}}
    <div class="border-b border-stone-200 pb-6 space-y-2">
        <span class="px-3 py-1 bg-amber-100 text-amber-900 text-[10px] font-bold uppercase tracking-wider rounded-full">Privacy &amp; Security</span>
        <h1 class="font-serif-luxury text-3xl sm:text-4xl text-stone-900 font-semibold">
            Kebijakan Privasi (Privacy Policy)
        </h1>
        <p class="text-xs text-stone-500">Terakhir diperbarui: 27 Agustus 2026</p>
    </div>

    {{-- Section 1 --}}
    <div class="space-y-3">
        <h2 class="text-base sm:text-lg font-bold text-stone-900">1. Pendahuluan dan Komitmen Kami</h2>
        <p>
            Privasi Anda adalah prioritas utama di <strong>{{ $brandSetting->brand_name ?? 'TemanHidup' }}</strong>. Kami berkomitmen penuh untuk melindungi data pribadi calon pengantin, keluarga, dan seluruh data tamu undangan yang Anda percayakan kepada kami, sesuai dengan <strong>Undang-Undang Republik Indonesia No. 27 Tahun 2022 tentang Perlindungan Data Pribadi (UU PDP)</strong>.
        </p>
    </div>

    {{-- Section 2 --}}
    <div class="space-y-3">
        <h2 class="text-base sm:text-lg font-bold text-stone-900">2. Data Pribadi yang Kami Kumpulkan</h2>
        <p>Kami mengumpulkan data yang Anda berikan secara sukarela saat mendaftar dan menggunakan layanan:</p>
        <ul class="list-disc list-inside space-y-1.5 ml-3 text-stone-600">
            <li><strong>Data Akun Mempelai</strong>: Nama lengkap kedua mempelai, nama panggilan, alamat email, nomor telepon/WhatsApp, dan kata sandi akun yang terenkripsi.</li>
            <li><strong>Data Konten Undangan</strong>: Tanggal acara, waktu akad &amp; resepsi, lokasi peta (Google Maps), nama orang tua, foto prewedding, video, serta nomor rekening/e-wallet untuk amplop digital.</li>
            <li><strong>Data Daftar Tamu &amp; RSVP</strong>: Nama tamu undangan, nomor WhatsApp tamu, kategori tamu (VIP/Keluarga/Teman), konfirmasi kehadiran, jumlah tamu yang hadir, serta ucapan doa di buku tamu digital.</li>
            <li><strong>Data Transaksi Pembayaran</strong>: Nomor order, nominal tagihan, jenis paket akun yang dibeli, dan metode pembayaran. <em>(Catatan: Kami tidak pernah menyimpan nomor kartu kredit atau PIN rekening Anda secara langsung; seluruh pembayaran diproses langsung oleh payment gateway Duitku).</em></li>
        </ul>
    </div>

    {{-- Section 3 --}}
    <div class="space-y-3">
        <h2 class="text-base sm:text-lg font-bold text-stone-900">3. Penggunaan Informasi</h2>
        <p>Data yang dikumpulkan hanya digunakan untuk tujuan:</p>
        <ul class="list-disc list-inside space-y-1.5 ml-3 text-stone-600">
            <li>Menghasilkan halaman web undangan pernikahan interaktif khusus milik Anda.</li>
            <li>Memfasilitasi pengiriman undangan personal melalui broadcast WhatsApp resmi.</li>
            <li>Mencatat rekapitulasi kehadiran tamu, pemberian souvenir, dan penataan meja saat hari resepsi via QR Scanner.</li>
            <li>Memproses verifikasi transaksi dan aktivasi paket akun melalui sistem Duitku.</li>
            <li>Memberikan dukungan teknis apabila Anda mengalami kendala saat mengedit undangan.</li>
        </ul>
    </div>

    {{-- Section 4 --}}
    <div class="space-y-3">
        <h2 class="text-base sm:text-lg font-bold text-stone-900">4. Pembagian Data dengan Pihak Ketiga</h2>
        <p>
            <strong>Kami TIDAK PERNAH menjual, menyewakan, atau memperjualbelikan data pribadi Anda maupun data tamu undangan kepada pihak ketiga untuk kepentingan pemasaran pihak lain.</strong>
        </p>
        <p>Data hanya diteruskan kepada penyedia layanan terpercaya kami sebatas yang diperlukan untuk operasional:</p>
        <ul class="list-disc list-inside space-y-1.5 ml-3 text-stone-600">
            <li><strong>Duitku (PT Duitku Cyber Global)</strong>: Sebagai gerbang pembayaran resmi untuk memproses transaksi finansial secara aman dan berlisensi Bank Indonesia.</li>
            <li><strong>Penyedia Cloud Hosting &amp; Storage</strong>: Untuk penyimpanan data gambar dan database terenkripsi berstandar industri.</li>
        </ul>
    </div>

    {{-- Section 5 --}}
    <div class="space-y-3">
        <h2 class="text-base sm:text-lg font-bold text-stone-900">5. Keamanan Data (Security)</h2>
        <p>
            Kami menerapkan standar keamanan teknis yang ketat:
        </p>
        <ul class="list-disc list-inside space-y-1 ml-3 text-stone-600">
            <li>Enkripsi data dalam transit menggunakan protokol <strong>HTTPS / TLS 1.3 (SSL 256-Bit)</strong>.</li>
            <li>Password akun disimpan dengan algoritma hashing aman (Bcrypt).</li>
            <li>Akses scanner meja resepsi dilindungi oleh PIN keamanan khusus 4-6 digit yang dapat Anda atur sendiri.</li>
        </ul>
    </div>

    {{-- Section 6 --}}
    <div class="space-y-3">
        <h2 class="text-base sm:text-lg font-bold text-stone-900">6. Hak Pengguna atas Data Pribadi</h2>
        <p>
            Sebagai pemilik data, Anda memiliki hak penuh untuk:
        </p>
        <ul class="list-disc list-inside space-y-1 ml-3 text-stone-600">
            <li>Mengubah, memperbarui, atau menghapus foto, lagu, dan informasi acara kapan saja melalui dashboard.</li>
            <li>Menghapus pesan ucapan buku tamu tertentu yang tidak diinginkan.</li>
            <li>Mengunduh rekap daftar hadir tamu dalam format CSV / Excel.</li>
            <li>Meminta penghapusan akun secara permanen dengan menghubungi tim dukungan kami.</li>
        </ul>
    </div>

    {{-- Section 7 --}}
    <div class="space-y-3">
        <h2 class="text-base sm:text-lg font-bold text-stone-900">7. Hubungi Petugas Perlindungan Data</h2>
        <p>
            Jika Anda memiliki pertanyaan, keluhan, atau permintaan terkait pengelolaan data pribadi Anda di {{ $brandSetting->brand_name ?? 'TemanHidup' }}, silakan hubungi tim kami melalui:
        </p>
        <div class="p-4 bg-stone-50 rounded-2xl border border-stone-200 text-xs space-y-1">
            <p><strong>Privacy &amp; Data Protection Officer — {{ $brandSetting->company_name ?? 'PT Teman Hidup Digital' }}</strong></p>
            <p>Email: <a href="mailto:{{ $brandSetting->email ?? 'support@temanhidup.id' }}" class="text-amber-700 underline">{{ $brandSetting->email ?? 'support@temanhidup.id' }}</a></p>
            <p>WhatsApp: {{ $brandSetting->phone ?? '+62 812-3456-7890' }}</p>
            <p>Alamat: {{ $brandSetting->address ?? 'Jl. Kemang Raya No. 18, Jakarta Selatan, Indonesia' }}</p>
        </div>
    </div>

</div>
@endsection
