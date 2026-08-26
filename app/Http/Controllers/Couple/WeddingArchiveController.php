<?php

namespace App\Http\Controllers\Couple;

use App\Http\Controllers\Controller;
use App\Models\Couple;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use ZipArchive;

class WeddingArchiveController extends Controller
{
    /**
     * Download guest virtual photobooth photos as a ZIP archive with tier quota enforcement.
     */
    public function downloadPhotoboothZip(Couple $couple): BinaryFileResponse|RedirectResponse
    {
        if (! $couple->canBulkDownloadAlbum()) {
            return redirect()->route('couple.photobooth.index', $couple)
                ->with('error', 'Fitur unduh massal album ZIP hanya tersedia untuk paket Silver dan Gold VIP.')
                ->with('show_upsell', [
                    'title' => '📦 Fitur Unduh Album ZIP Terkunci',
                    'message' => "Paket {$couple->plan_label} belum mendukung unduh massal album foto. Tingkatkan ke paket Silver atau Gold VIP untuk mengunduh semua foto kenangan tamu.",
                    'icon' => '📦',
                ]);
        }

        $query = $couple->photoboothPhotos()->where('is_approved', true)->latest();
        $limit = $couple->bulk_download_photos_limit;

        if ($limit !== null && $limit > 0) {
            $photos = $query->limit($limit)->get();
        } else {
            $photos = $query->get();
        }

        if ($photos->isEmpty()) {
            return redirect()->route('couple.photobooth.index', $couple)
                ->with('error', 'Belum ada foto photobooth tamu yang disetujui untuk diunduh.');
        }

        $zipFileName = 'photobooth-'.Str::slug($couple->slug ?: 'wedding').'-'.now()->format('YmdHis').'.zip';
        $tempDir = storage_path('app/temp');
        if (! is_dir($tempDir)) {
            mkdir($tempDir, 0755, true);
        }
        $zipPath = $tempDir.'/'.$zipFileName;

        $zip = new ZipArchive;
        if ($zip->open($zipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
            return redirect()->route('couple.photobooth.index', $couple)
                ->with('error', 'Gagal membuat file arsip ZIP foto photobooth.');
        }

        $manifestContent = "=== TEMANHIDUP VIRTUAL PHOTOBOOTH ARCHIVE ===\n";
        $manifestContent .= "Pernikahan: {$couple->bride_name} & {$couple->groom_name}\n";
        $manifestContent .= 'Tanggal Unduh: '.now()->translatedFormat('d F Y H:i')."\n";
        $manifestContent .= "Jumlah Foto: {$photos->count()}\n\n";

        foreach ($photos as $index => $photo) {
            if ($photo->photo_path && Storage::disk('public')->exists($photo->photo_path)) {
                $fullPath = Storage::disk('public')->path($photo->photo_path);
                $ext = pathinfo($fullPath, PATHINFO_EXTENSION) ?: 'webp';
                $safeGuestName = Str::slug($photo->guest_name ?: 'tamu', '_');
                $photoNum = str_pad((string) ($index + 1), 3, '0', STR_PAD_LEFT);
                $entryName = "{$photoNum}_{$safeGuestName}.{$ext}";

                $zip->addFile($fullPath, $entryName);

                $manifestContent .= "[{$photoNum}] Dari: {$photo->guest_name}\n";
                if ($photo->caption) {
                    $manifestContent .= "    Pesan: \"{$photo->caption}\"\n";
                }
                $manifestContent .= "    Waktu: {$photo->created_at?->translatedFormat('d M Y H:i')}\n\n";
            }
        }

        $zip->addFromString('daftar_ucapan_dan_pesan.txt', $manifestContent);
        $zip->close();

        return response()->download($zipPath, $zipFileName)->deleteFileAfterSend(true);
    }

    /**
     * Download pre-wedding gallery photos as a ZIP archive.
     */
    public function downloadGalleryZip(Couple $couple): BinaryFileResponse|RedirectResponse
    {
        if (! $couple->canBulkDownloadAlbum()) {
            return redirect()->route('couple.gallery.index', $couple)
                ->with('error', 'Fitur unduh massal galeri ZIP hanya tersedia untuk paket Silver dan Gold VIP.')
                ->with('show_upsell', [
                    'title' => '📸 Unduh Galeri ZIP Terkunci',
                    'message' => "Paket {$couple->plan_label} belum mendukung unduh massal file foto galeri. Tingkatkan ke paket Silver atau Gold VIP untuk mengunduh semua foto pre-wedding.",
                    'icon' => '📸',
                ]);
        }

        $query = $couple->galleryPhotos()->orderBy('sort_order');
        $limit = $couple->bulk_download_photos_limit;

        if ($limit !== null && $limit > 0) {
            $photos = $query->limit($limit)->get();
        } else {
            $photos = $query->get();
        }

        if ($photos->isEmpty()) {
            return redirect()->route('couple.gallery.index', $couple)
                ->with('error', 'Belum ada foto galeri pre-wedding untuk diunduh.');
        }

        $zipFileName = 'gallery-'.Str::slug($couple->slug ?: 'wedding').'-'.now()->format('YmdHis').'.zip';
        $tempDir = storage_path('app/temp');
        if (! is_dir($tempDir)) {
            mkdir($tempDir, 0755, true);
        }
        $zipPath = $tempDir.'/'.$zipFileName;

        $zip = new ZipArchive;
        if ($zip->open($zipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
            return redirect()->route('couple.gallery.index', $couple)
                ->with('error', 'Gagal membuat file arsip ZIP galeri.');
        }

        foreach ($photos as $index => $photo) {
            if ($photo->path && Storage::disk($photo->disk)->exists($photo->path)) {
                $fullPath = Storage::disk($photo->disk)->path($photo->path);
                $ext = pathinfo($fullPath, PATHINFO_EXTENSION) ?: 'webp';
                $photoNum = str_pad((string) ($index + 1), 3, '0', STR_PAD_LEFT);
                $entryName = "prewedding_foto_{$photoNum}.{$ext}";

                $zip->addFile($fullPath, $entryName);
            }
        }

        $zip->close();

        return response()->download($zipPath, $zipFileName)->deleteFileAfterSend(true);
    }

    /**
     * Download the complete Master Wedding Memory Vault (Gallery + Photobooth + Guestbook CSV).
     */
    public function downloadMasterVaultZip(Couple $couple): BinaryFileResponse|RedirectResponse
    {
        if (! $couple->canBulkDownloadAlbum()) {
            return redirect()->route('couple.dashboard', $couple)
                ->with('error', 'Fitur Master Wedding Vault hanya tersedia untuk paket Silver dan Gold VIP.')
                ->with('show_upsell', true);
        }

        $limit = $couple->bulk_download_photos_limit;

        $photoboothPhotos = $couple->photoboothPhotos()->where('is_approved', true)->latest();
        if ($limit !== null && $limit > 0) {
            $photoboothPhotos = $photoboothPhotos->limit($limit)->get();
        } else {
            $photoboothPhotos = $photoboothPhotos->get();
        }

        $galleryPhotos = $couple->galleryPhotos()->orderBy('sort_order');
        if ($limit !== null && $limit > 0) {
            $galleryPhotos = $galleryPhotos->limit($limit)->get();
        } else {
            $galleryPhotos = $galleryPhotos->get();
        }

        $guestbookMessages = $couple->guestbookMessages()->latest()->get();

        $zipFileName = 'wedding-vault-'.Str::slug($couple->slug ?: 'wedding').'-'.now()->format('YmdHis').'.zip';
        $tempDir = storage_path('app/temp');
        if (! is_dir($tempDir)) {
            mkdir($tempDir, 0755, true);
        }
        $zipPath = $tempDir.'/'.$zipFileName;

        $zip = new ZipArchive;
        if ($zip->open($zipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
            return redirect()->route('couple.dashboard', $couple)
                ->with('error', 'Gagal membuat file arsip Master Wedding Vault.');
        }

        // 1. Add Pre-wedding gallery photos
        foreach ($galleryPhotos as $index => $photo) {
            if ($photo->path && Storage::disk($photo->disk)->exists($photo->path)) {
                $fullPath = Storage::disk($photo->disk)->path($photo->path);
                $ext = pathinfo($fullPath, PATHINFO_EXTENSION) ?: 'webp';
                $num = str_pad((string) ($index + 1), 3, '0', STR_PAD_LEFT);
                $zip->addFile($fullPath, "01_Foto_Prewedding/prewedding_{$num}.{$ext}");
            }
        }

        // 2. Add Guest Photobooth photos
        $pbManifest = "=== FOTO DAN PESAN PHOTOBOOTH TAMU ===\n\n";
        foreach ($photoboothPhotos as $index => $photo) {
            if ($photo->photo_path && Storage::disk('public')->exists($photo->photo_path)) {
                $fullPath = Storage::disk('public')->path($photo->photo_path);
                $ext = pathinfo($fullPath, PATHINFO_EXTENSION) ?: 'webp';
                $safeName = Str::slug($photo->guest_name ?: 'tamu', '_');
                $num = str_pad((string) ($index + 1), 3, '0', STR_PAD_LEFT);
                $entryName = "02_Foto_Photobooth_Tamu/{$num}_{$safeName}.{$ext}";

                $zip->addFile($fullPath, $entryName);

                $pbManifest .= "[{$num}] {$photo->guest_name}: \"{$photo->caption}\" ({$photo->created_at?->format('d/m/Y H:i')})\n";
            }
        }
        $zip->addFromString('02_Foto_Photobooth_Tamu/daftar_ucapan_tamu.txt', $pbManifest);

        // 3. Generate Guestbook CSV
        $csvHeader = "\xEF\xBB\xBFNama Tamu,Pesan & Doa Restu,Status Moderasi,Waktu Kirim\n";
        $csvBody = '';
        foreach ($guestbookMessages as $msg) {
            $name = '"'.str_replace('"', '""', $msg->guest_name ?? 'Tamu').'"';
            $message = '"'.str_replace('"', '""', $msg->message ?? '').'"';
            $status = '"'.($msg->is_approved ? 'Disetujui' : 'Disembunyikan').'"';
            $time = '"'.($msg->created_at?->translatedFormat('d F Y H:i') ?? '').'"';
            $csvBody .= "{$name},{$message},{$status},{$time}\n";
        }
        $zip->addFromString('03_Buku_Tamu_Dan_Doa_Restu.csv', $csvHeader.$csvBody);

        // 4. Summary Readme
        $readme = "====================================================\n";
        $readme .= "       TEMANHIDUP MASTER WEDDING MEMORY VAULT         \n";
        $readme .= "====================================================\n\n";
        $readme .= "Mempelai: {$couple->bride_name} & {$couple->groom_name}\n";
        $readme .= "Paket Akun: {$couple->plan_label}\n";
        $readme .= 'Tanggal Unduh: '.now()->translatedFormat('d F Y H:i:s')."\n\n";
        $readme .= "Isi Dokumen Arsip:\n";
        $readme .= "- 01_Foto_Prewedding/ ({$galleryPhotos->count()} foto)\n";
        $readme .= "- 02_Foto_Photobooth_Tamu/ ({$photoboothPhotos->count()} foto)\n";
        $readme .= "- 03_Buku_Tamu_Dan_Doa_Restu.csv ({$guestbookMessages->count()} ucapan doa)\n\n";
        $readme .= "Terima kasih telah mempercayakan momen bahagia Anda bersama TemanHidup!\n";

        $zip->addFromString('README_WEDDING_VAULT.txt', $readme);
        $zip->close();

        return response()->download($zipPath, $zipFileName)->deleteFileAfterSend(true);
    }
}
