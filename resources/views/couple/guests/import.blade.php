@extends('couple.layouts.dashboard')
@section('title', 'Impor Masal Tamu')

@section('dashboard-content')

<div class="mb-8 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
    <div>
        <a href="{{ route('couple.guests.index', $couple) }}" class="text-xs text-stone-400 hover:text-stone-700 transition-colors">← Kembali ke Daftar Tamu</a>
        <h2 class="text-2xl font-light text-stone-800 mt-3" style="font-family: 'Cormorant Garamond', serif;">
            Impor Masal Daftar Tamu
        </h2>
        <p class="text-sm text-stone-400 mt-1">Tambahkan puluhan atau ratusan tamu sekaligus via file Excel Spreadsheet (.xlsx) atau teks cepat.</p>
    </div>
    <div>
        <a href="{{ route('couple.guests.template', $couple) }}"
           class="inline-flex items-center gap-2 px-4 py-2.5 bg-emerald-50 text-emerald-800 border border-emerald-300 rounded-sm text-xs font-medium hover:bg-emerald-100 transition-colors">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
            </svg>
            Download Template Excel (.xlsx)
        </a>
    </div>
</div>

<div class="grid grid-cols-1 md:grid-cols-3 gap-8">
    {{-- Main Form --}}
    <div class="md:col-span-2 space-y-6">
        <form method="POST" action="{{ route('couple.guests.import.process', $couple) }}" enctype="multipart/form-data" class="space-y-6">
            @csrf

            {{-- Method 1: Excel Upload --}}
            <div class="bg-white border border-stone-100 rounded-sm p-6">
                <div class="flex items-center justify-between mb-3">
                    <h3 class="text-sm font-medium text-stone-800">Cara 1: Upload File Excel (.xlsx / .xls)</h3>
                    <a href="{{ route('couple.guests.template', $couple) }}" class="text-xs text-emerald-700 underline font-medium hover:text-emerald-800">
                        Unduh format template
                    </a>
                </div>
                <p class="text-xs text-stone-400 mb-4">
                    Gunakan template resmi kami untuk hasil terbaik. Format kolom: <strong>Nama Tamu</strong>, <strong>No WhatsApp</strong>, <strong>Jumlah Pax</strong>, <strong>Catatan Makanan</strong>, <strong>Kategori</strong>, <strong>Nomor Meja</strong>.
                </p>

                <input type="file" name="excel_file" accept=".xlsx,.xls,.csv,application/vnd.openxmlformats-officedocument.spreadsheetml.sheet,application/vnd.ms-excel"
                       class="w-full text-xs text-stone-500 file:mr-4 file:py-2.5 file:px-4 file:border-0 file:text-xs file:bg-stone-800 file:text-white file:rounded-sm hover:file:bg-stone-700 cursor-pointer">
                @error('excel_file') <p class="mt-2 text-xs text-red-500">{{ $message }}</p> @enderror
            </div>

            <div class="text-center text-xs text-stone-400 font-medium">--- ATAU ---</div>

            {{-- Method 2: Paste Text --}}
            <div class="bg-white border border-stone-100 rounded-sm p-6">
                <h3 class="text-sm font-medium text-stone-800 mb-2">Cara 2: Tempelkan Teks (Quick Paste)</h3>
                <p class="text-xs text-stone-400 mb-4">
                    Ketik atau tempel 1 nama tamu per baris. Format: <br>
                    <code class="bg-stone-50 text-stone-600 px-1 py-0.5 rounded text-[11px]">Nama Tamu</code> atau <br>
                    <code class="bg-stone-50 text-stone-600 px-1 py-0.5 rounded text-[11px]">Nama Tamu, Nomor HP, Jumlah Pax, Catatan, Kategori, Nomor Meja</code>
                </p>

                <textarea name="raw_text" rows="7"
                          placeholder="Budi Santoso, 628123456789, 2, Halal, Keluarga, Meja A-1&#10;Bpk. Ir. H. Bambang, 628987654321, 2, Vegetarian, VIP, VIP 01&#10;Siti Nurhaliza, 628111222333, 2, , Sahabat, Meja B-3&#10;Ahmad Fauzi"
                          class="w-full text-xs font-mono bg-stone-50 border border-stone-200 rounded-sm p-3 focus:outline-none focus:border-stone-400">{{ old('raw_text') }}</textarea>
                @error('raw_text') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
            </div>

            <button type="submit" id="submit-import"
                    class="w-full py-3 bg-stone-800 text-white text-xs tracking-widest uppercase hover:bg-stone-700 transition-colors">
                Mulai Impor Tamu
            </button>
        </form>
    </div>

    {{-- Guide Box --}}
    <div class="space-y-4">
        <div class="bg-stone-100/70 border border-stone-200/60 rounded-sm p-6 text-xs text-stone-600">
            <h4 class="font-semibold text-stone-800 text-sm mb-3">💡 Panduan Impor Excel</h4>
            <div class="space-y-3">
                <p class="text-stone-500 leading-relaxed">
                    1. Klik tombol <strong>Download Template Excel</strong> di atas.<br>
                    2. Isi daftar tamu pada file spreadsheet yang didownload.<br>
                    3. Simpan dan unggah kembali di halaman ini.
                </p>
                <div class="pt-2 border-t border-stone-200">
                    <p class="font-medium text-stone-700 mb-1">Kolom Template:</p>
                    <ul class="list-disc list-inside space-y-1 text-stone-500">
                        <li><strong>Kolom A:</strong> Nama Tamu (Wajib)</li>
                        <li><strong>Kolom B:</strong> No WhatsApp (Opsional, format: 628...)</li>
                        <li><strong>Kolom C:</strong> Jumlah Pax (Default 1)</li>
                        <li><strong>Kolom D:</strong> Catatan Makanan (Opsional)</li>
                        <li><strong>Kolom E:</strong> Kategori (VIP, Keluarga, Sahabat, Reguler)</li>
                        <li><strong>Kolom F:</strong> Nomor / Nama Meja (Opsional)</li>
                    </ul>
                </div>
                <div class="pt-2 border-t border-stone-200">
                    <p class="text-stone-500 text-[11px]">Setiap tamu yang diimpor akan otomatis dibuatkan link undangan unik yang dapat dibagikan langsung via WhatsApp.</p>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
