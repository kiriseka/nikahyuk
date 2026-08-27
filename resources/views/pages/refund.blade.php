@extends('pages.layout')

@section('title', 'Kebijakan Pengembalian Dana & Pembatalan')
@section('meta_description', 'Kebijakan Pengembalian Dana (Refund) dan Pembatalan Transaksi di ' . ($brandSetting->brand_name ?? 'TemanHidup') . '.')

@section('content')
<div class="space-y-8 text-stone-700 leading-relaxed text-xs sm:text-sm">

    {{-- Title Header --}}
    <div class="border-b border-stone-200 pb-6 space-y-2">
        <span class="px-3 py-1 bg-amber-100 text-amber-900 text-[10px] font-bold uppercase tracking-wider rounded-full">Refund &amp; Cancellation Policy</span>
        <h1 class="font-serif-luxury text-3xl sm:text-4xl text-stone-900 font-semibold">
            Kebijakan Pengembalian Dana &amp; Pembatalan (Refund Policy)
        </h1>
        <p class="text-xs text-stone-500">Terakhir diperbarui: 27 Agustus 2026</p>
    </div>

    {{-- Section 1 --}}
    <div class="space-y-3">
        <h2 class="text-base sm:text-lg font-bold text-stone-900">1. Sifat Produk Digital (Digital Goods Nature)</h2>
        <p>
            Layanan yang disediakan oleh <strong>{{ $brandSetting->brand_name ?? 'TemanHidup' }}</strong> merupakan produk dan lisensi digital berbasis perangkat lunak (<em>digital goods / SaaS</em>) yang diaktifkan secara instan dan otomatis seketika setelah pembayaran terverifikasi oleh payment gateway Midtrans.
        </p>
    </div>

    {{-- Section 2 --}}
    <div class="space-y-3">
        <h2 class="text-base sm:text-lg font-bold text-stone-900">2. Ketentuan Pengembalian Dana (Refund Eligibility)</h2>
        <p>
            Mengingat seluruh fitur (seperti pembukaan tema premium, kuota WhatsApp blaster, dan akses visual builder) langsung terbuka dan dapat digunakan segera setelah aktivasi, pada prinsipnya <strong>seluruh pembayaran bersifat final dan tidak dapat dibatalkan (non-refundable)</strong>, kecuali dalam kondisi-kondisi khusus berikut:
        </p>
        <ul class="list-disc list-inside space-y-2 ml-3 text-stone-600">
            <li>
                <strong>Pembayaran Ganda (Duplicate Payment)</strong>: Apabila terjadi pemotongan saldo atau transfer dobel untuk transaksi yang sama akibat gangguan koneksi, kelebihan dana akan dikembalikan 100%.
            </li>
            <li>
                <strong>Kegagalan Sistem Teknis Fatal</strong>: Apabila sistem {{ $brandSetting->brand_name ?? 'TemanHidup' }} mengalami kendala teknis internal yang menyebabkan link undangan digital tidak dapat diakses sama sekali oleh publik dan tidak dapat diperbaiki oleh tim teknis kami dalam waktu 1x24 jam sebelum hari pelaksanaan acara.
            </li>
            <li>
                <strong>Paket Tidak Teraktivasi</strong>: Pembayaran Anda telah terpotong melalui Midtrans namun sistem gagal menaikkan tier akun Anda dan tim teknis kami tidak dapat menyelesaikannya secara manual dalam 1x24 jam setelah konfirmasi bukti transfer.
            </li>
        </ul>
    </div>

    {{-- Section 3 --}}
    <div class="space-y-3">
        <h2 class="text-base sm:text-lg font-bold text-stone-900">3. Kondisi yang Tidak Memenuhi Syarat Refund</h2>
        <p>Pengembalian dana tidak dapat diajukan apabila:</p>
        <ul class="list-disc list-inside space-y-1 ml-3 text-stone-600">
            <li>Pengguna berubah pikiran setelah paket berhasil diaktifkan dan fitur telah digunakan.</li>
            <li>Pengguna melakukan kesalahan input data acara atau nama mempelai (data tersebut dapat diubah sendiri gratis tanpa batas di dashboard).</li>
            <li>Acara pernikahan ditunda atau dibatalkan oleh pihak Pengguna (akun {{ $brandSetting->brand_name ?? 'TemanHidup' }} tetap aktif selamanya dan tanggal acara dapat diubah kapan saja).</li>
            <li>Akun dinonaktifkan akibat pelanggaran terhadap Syarat &amp; Ketentuan (misal: mengunggah konten terlarang/pornografi).</li>
        </ul>
    </div>

    {{-- Section 4 --}}
    <div class="space-y-3">
        <h2 class="text-base sm:text-lg font-bold text-stone-900">4. Prosedur Pengajuan Refund</h2>
        <p>
            Untuk mengajukan klaim pengembalian dana yang memenuhi syarat di atas:
        </p>
        <ol class="list-decimal list-inside space-y-1.5 ml-3 text-stone-600">
            <li>Kirimkan email ke <strong>{{ $brandSetting->email ?? 'support@temanhidup.id' }}</strong> dengan subjek <code>[Pengajuan Refund] - Nomor Order #INV-TH-XXXX</code>.</li>
            <li>Lampirkan bukti pembayaran resmi dari Midtrans (email notifikasi atau struk transfer), nomor rekening tujuan pengembalian, dan penjelasan kendala yang dialami.</li>
            <li>Tim Finance &amp; Verifikasi kami akan memvalidasi permohonan Anda dalam 1–3 hari kerja.</li>
            <li>Setelah disetujui, dana akan ditransfer kembali ke rekening/e-wallet Anda dalam 3–7 hari kerja sesuai ketentuan bank terkait.</li>
        </ol>
    </div>

    {{-- Section 5 --}}
    <div class="space-y-3">
        <h2 class="text-base sm:text-lg font-bold text-stone-900">5. Kontak Layanan Pelanggan</h2>
        <div class="p-4 bg-stone-50 rounded-2xl border border-stone-200 text-xs space-y-1">
            <p><strong>Layanan Pelanggan {{ $brandSetting->brand_name ?? 'TemanHidup' }}</strong></p>
            <p>Email: <a href="mailto:{{ $brandSetting->email ?? 'support@temanhidup.id' }}" class="text-amber-700 underline">{{ $brandSetting->email ?? 'support@temanhidup.id' }}</a></p>
            <p>WhatsApp: {{ $brandSetting->phone ?? '+62 812-3456-7890' }}</p>
            <p>Jam Kerja: {{ $brandSetting->operating_hours ?? 'Senin – Sabtu, 08.00 – 21.00 WIB' }}</p>
        </div>
    </div>

</div>
@endsection
