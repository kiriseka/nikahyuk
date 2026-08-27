@extends('pages.layout')

@section('title', 'Syarat dan Ketentuan Layanan')
@section('meta_description', 'Syarat dan Ketentuan Penggunaan Platform ' . ($brandSetting->brand_name ?? 'TemanHidup') . ' — Layanan Undangan Pernikahan Digital & Manajemen Resepsi.')

@section('content')
<div class="space-y-8 text-stone-700 leading-relaxed text-xs sm:text-sm">

    {{-- Title Header --}}
    <div class="border-b border-stone-200 pb-6 space-y-2">
        <span class="px-3 py-1 bg-amber-100 text-amber-900 text-[10px] font-bold uppercase tracking-wider rounded-full">Legal Document</span>
        <h1 class="font-serif-luxury text-3xl sm:text-4xl text-stone-900 font-semibold">
            Syarat dan Ketentuan Layanan (Terms &amp; Conditions)
        </h1>
        <p class="text-xs text-stone-500">Terakhir diperbarui: 27 Agustus 2026</p>
    </div>

    {{-- Section 1 --}}
    <div class="space-y-3">
        <h2 class="text-base sm:text-lg font-bold text-stone-900">1. Ketentuan Penggunaan (Conditions of Use)</h2>
        <p>
            Selamat datang di <strong>{{ $brandSetting->brand_name ?? 'TemanHidup' }}</strong> (website: <em>{{ parse_url($brandSetting->website_url ?? 'https://temanhidup.my.id', PHP_URL_HOST) ?? 'temanhidup.my.id' }}</em>). Layanan ini disediakan bagi Anda ("Pengguna" / "Mempelai") dengan syarat Anda menerima seluruh syarat, ketentuan, dan pemberitahuan yang tercantum dalam dokumen ini tanpa pengecualian. Dengan mendaftar, mengakses, atau menggunakan platform {{ $brandSetting->brand_name ?? 'TemanHidup' }}, Anda menyatakan telah membaca, memahami, dan menyetujui untuk terikat dengan Syarat dan Ketentuan ini.
        </p>
    </div>

    {{-- Section 2 --}}
    <div class="space-y-3">
        <h2 class="text-base sm:text-lg font-bold text-stone-900">2. Gambaran Umum Layanan (Overview)</h2>
        <p>
            {{ $brandSetting->brand_name ?? 'TemanHidup' }} adalah platform SaaS (<em>Software as a Service</em>) penyedia undangan pernikahan digital berbasis web interaktif, sistem manajemen buku tamu digital, QR Code Scanner presensi hari-H, reservasi kehadiran (RSVP), galeri foto &amp; video, kisah cinta (love story), integrasi kado/rekening pernikahan, serta otomatisasi broadcast WhatsApp.
        </p>
    </div>

    {{-- Section 3 --}}
    <div class="space-y-3">
        <h2 class="text-base sm:text-lg font-bold text-stone-900">3. Perubahan Layanan dan Ketentuan (Modification of Site and Terms)</h2>
        <p>
            {{ $brandSetting->brand_name ?? 'TemanHidup' }} berhak untuk mengubah, memperbarui, memodifikasi, atau menghentikan sebagian maupun seluruh fitur, harga paket, atau syarat dan ketentuan ini sewaktu-waktu tanpa pemberitahuan sebelumnya. Perubahan akan berlaku seketika setelah diterbitkan di halaman ini. Keberlanjutan penggunaan layanan setelah perubahan tersebut dianggap sebagai persetujuan Anda terhadap modifikasi yang dilakukan.
        </p>
    </div>

    {{-- Section 4 --}}
    <div class="space-y-3">
        <h2 class="text-base sm:text-lg font-bold text-stone-900">4. Pemberian Lisensi Penggunaan (Grant of License)</h2>
        <p>
            {{ $brandSetting->brand_name ?? 'TemanHidup' }} memberikan Anda hak lisensi non-eksklusif, tidak dapat dipindahtangankan, dan terbatas untuk mengakses serta menggunakan platform perangkat lunak semata-mata untuk keperluan pembuatan dan publikasi undangan pernikahan digital pribadi Anda selama masa aktif paket yang dipilih. Anda dilarang untuk:
        </p>
        <ul class="list-disc list-inside space-y-1.5 ml-3 text-stone-600">
            <li>Memodifikasi, mengadaptasi, mendekompilasi, melakukan rekayasa balik (<em>reverse engineer</em>), atau membongkar komponen kode sumber platform {{ $brandSetting->brand_name ?? 'TemanHidup' }}.</li>
            <li>Membuat karya turunan berbasis platform perangkat lunak {{ $brandSetting->brand_name ?? 'TemanHidup' }}.</li>
            <li>Menjual kembali, menyewakan, atau memberikan hak sub-lisensi akses platform kepada pihak ketiga tanpa izin tertulis dari manajemen {{ $brandSetting->brand_name ?? 'TemanHidup' }}.</li>
        </ul>
    </div>

    {{-- Section 5 --}}
    <div class="space-y-3">
        <h2 class="text-base sm:text-lg font-bold text-stone-900">5. Hak Kekayaan Intelektual (Proprietary Rights)</h2>
        <p>
            Seluruh hak cipta, merek dagang, desain antarmuka, template visual, kode pemrograman, dan dokumentasi platform adalah milik sah <strong>{{ $brandSetting->company_name ?? 'PT Teman Hidup Digital' }}</strong> dan dilindungi oleh Undang-Undang Hak Cipta Republik Indonesia serta konvensi internasional.
        </p>
        <p>
            Konten berupa foto prewedding, teks kisah cinta, nama mempelai, dan data tamu yang diunggah oleh Pengguna tetap merupakan hak milik penuh Pengguna. Pengguna memberikan hak terbatas kepada {{ $brandSetting->brand_name ?? 'TemanHidup' }} untuk menyimpan dan menampilkan konten tersebut secara publik melalui URL undangan Pengguna.
        </p>
    </div>

    {{-- Section 6 --}}
    <div class="space-y-3">
        <h2 class="text-base sm:text-lg font-bold text-stone-900">6. Biaya dan Pembayaran (Fees &amp; Payment Gateway)</h2>
        <ul class="list-disc list-inside space-y-2 ml-3 text-stone-600">
            <li>Sebagai pertimbangan atas lisensi dan fitur yang diberikan, Pengguna wajib membayar biaya aktivasi paket (<em>License Fee</em>) sesuai daftar harga yang tertera pada halaman upgrade/harga.</li>
            <li>Seluruh transaksi pembayaran diproses secara aman dalam mata uang Rupiah (IDR) melalui payment gateway resmi berizin <strong>Midtrans</strong> (PT Midtrans / GoTo Financial) menggunakan metode Bank Transfer (Virtual Account), QRIS, E-Wallet (GoPay, ShopeePay), dan Kartu Kredit.</li>
            <li>Aktivasi fitur paket (kuota tamu, tema eksklusif, visual builder, dan musik kustom) akan langsung aktif secara otomatis setelah pembayaran terkonfirmasi berhasil oleh sistem Midtrans.</li>
        </ul>
    </div>

    {{-- Section 7 --}}
    <div class="space-y-3">
        <h2 class="text-base sm:text-lg font-bold text-stone-900">7. Layanan Dukungan Pelanggan (Customer Support)</h2>
        <p>
            Pengguna berhak mendapatkan bantuan teknis dan customer service dari tim {{ $brandSetting->brand_name ?? 'TemanHidup' }} melalui email resmi <strong>{{ $brandSetting->email ?? 'support@temanhidup.id' }}</strong> dan WhatsApp Layanan Pelanggan <strong>{{ $brandSetting->phone ?? '+62 812-3456-7890' }}</strong> pada jam operasional kerja ({{ $brandSetting->operating_hours ?? 'Senin – Sabtu, 08.00 – 21.00 WIB' }}).
        </p>
    </div>

    {{-- Section 8 --}}
    <div class="space-y-3">
        <h2 class="text-base sm:text-lg font-bold text-stone-900">8. Penghentian dan Penangguhan Akun (Termination)</h2>
        <p>
            {{ $brandSetting->brand_name ?? 'TemanHidup' }} berhak untuk menangguhkan, menonaktifkan, atau membatalkan akun dan link undangan Pengguna secara sepihak apabila:
        </p>
        <ul class="list-disc list-inside space-y-1 ml-3 text-stone-600">
            <li>Pengguna melakukan pelanggaran terhadap salah satu ketentuan dalam perjanjian ini.</li>
            <li>Pengguna mengunggah konten yang mengandung unsur pornografi, ujaran kebencian, pencemaran nama baik, penipuan, atau materi yang melanggar hukum di Indonesia.</li>
            <li>Ditemukan indikasi penyalahgunaan sistem yang membahayakan keamanan server atau pengguna lain.</li>
        </ul>
    </div>

    {{-- Section 9 --}}
    <div class="space-y-3">
        <h2 class="text-base sm:text-lg font-bold text-stone-900">9. Kewajiban dan Jaminan Pengguna (User Obligations)</h2>
        <p>Pengguna menjamin bahwa:</p>
        <ul class="list-disc list-inside space-y-1.5 ml-3 text-stone-600">
            <li>Pengguna memiliki hak legal penuh atas seluruh materi foto, lagu, dan teks yang diunggah ke platform.</li>
            <li>Konten tidak mengandung virus, worm, trojan, atau kode berbahaya lainnya.</li>
            <li>Nomor kontak tamu yang dimasukkan ke dalam fitur WhatsApp Blaster diperoleh secara sah untuk keperluan undangan acara pernikahan.</li>
        </ul>
    </div>

    {{-- Section 10 --}}
    <div class="space-y-3">
        <h2 class="text-base sm:text-lg font-bold text-stone-900">10. Keamanan Sistem &amp; Privasi Data (Security &amp; Privacy)</h2>
        <p>
            {{ $brandSetting->brand_name ?? 'TemanHidup' }} mengambil semua langkah teknis yang wajar untuk menjaga keamanan server, database, dan transmisi data pengguna dengan enkripsi SSL 256-Bit. Penggunaan data pribadi diatur secara terpisah dalam dokumen <a href="{{ route('pages.privacy') }}" class="text-amber-700 underline font-semibold">Kebijakan Privasi</a>.
        </p>
    </div>

    {{-- Section 11 --}}
    <div class="space-y-3">
        <h2 class="text-base sm:text-lg font-bold text-stone-900">11. Hukum yang Berlaku (Applicable Law)</h2>
        <p>
            Syarat dan Ketentuan ini diatur dan ditafsirkan sesuai dengan hukum yang berlaku di <strong>Republik Indonesia</strong>. Segala perselisihan yang timbul dari atau sehubungan dengan perjanjian ini akan diselesaikan secara musyawarah untuk mufakat, atau melalui yurisdiksi pengadilan di Indonesia.
        </p>
    </div>

    {{-- Section 12 --}}
    <div class="space-y-3">
        <h2 class="text-base sm:text-lg font-bold text-stone-900">12. Kontak dan Informasi Legal</h2>
        <div class="p-4 bg-stone-50 rounded-2xl border border-stone-200 text-xs space-y-1">
            <p><strong>{{ $brandSetting->company_name ?? 'PT Teman Hidup Digital' }} ({{ $brandSetting->brand_name ?? 'TemanHidup' }})</strong></p>
            <p>Email: <a href="mailto:{{ $brandSetting->email ?? 'support@temanhidup.id' }}" class="text-amber-700 underline">{{ $brandSetting->email ?? 'support@temanhidup.id' }}</a></p>
            <p>WhatsApp Helpdesk: {{ $brandSetting->phone ?? '+62 812-3456-7890' }}</p>
            <p>Alamat: {{ $brandSetting->address ?? 'Jl. Kemang Raya No. 18, Jakarta Selatan, Indonesia' }}</p>
            <p>Website: <a href="{{ $brandSetting->website_url ?? 'https://temanhidup.my.id' }}" class="text-amber-700 underline">{{ $brandSetting->website_url ?? 'https://temanhidup.my.id' }}</a></p>
            <p>Operasional: {{ $brandSetting->operating_hours ?? 'Senin – Sabtu, 08.00 – 21.00 WIB' }}</p>
        </div>
    </div>

</div>
@endsection
