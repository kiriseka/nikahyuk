<?php

namespace App\Http\Controllers\Couple;

use App\Http\Controllers\Controller;
use App\Models\Couple;
use App\Models\GalleryPhoto;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Intervention\Image\Laravel\Facades\Image;

class GalleryController extends Controller
{
    /**
     * Display the gallery management page.
     */
    public function index(Request $request, Couple $couple): View
    {
        $photos = $couple->galleryPhotos()->get();

        return view('couple.gallery.index', compact('couple', 'photos'));
    }

    /**
     * Store uploaded photo(s) after compression.
     */
    public function store(Request $request, Couple $couple): RedirectResponse
    {
        if (! $couple->canAddGalleryPhoto()) {
            return redirect()->route('couple.gallery.index', $couple)
                ->with('error', "Kuota galeri untuk Paket {$couple->plan_label} telah mencapai batas maksimum ({$couple->gallery_limit} foto). Silakan upgrade paket akun Anda untuk mengunggah lebih banyak foto.")
                ->with('show_upsell', [
                    'title' => '📸 Kuota Galeri Foto Penuh',
                    'message' => "Kuota galeri untuk Paket {$couple->plan_label} telah mencapai batas maksimal ({$couple->gallery_limit} foto). Tingkatkan paket akun Anda untuk mengunggah lebih banyak foto kenangan.",
                    'icon' => '📸',
                ]);
        }

        $request->validate([
            'photos' => ['required', 'array', 'min:1', 'max:20'],
            'photos.*' => ['required', 'image', 'mimes:jpeg,jpg,png,webp,heic,heif', 'max:10240'],
        ], [
            'photos.required' => 'Pilih minimal satu foto untuk diunggah.',
            'photos.array' => 'Format data foto tidak valid.',
            'photos.max' => 'Maksimal 20 foto yang dapat diunggah dalam satu kali proses.',
            'photos.*.image' => 'File yang dipilih harus berupa gambar valid.',
            'photos.*.mimes' => 'Format file foto harus berupa JPEG, JPG, PNG, atau WebP.',
            'photos.*.max' => 'Ukuran setiap foto maksimal 10MB.',
        ]);

        $sortBase = $couple->galleryPhotos()->max('sort_order') ?? 0;
        $uploadedCount = 0;

        foreach ($request->file('photos') as $index => $file) {
            if (! $couple->canAddGalleryPhoto()) {
                break;
            }

            if (! $file->isValid()) {
                continue;
            }

            $compressed = Image::decode($file)
                ->scaleDown(width: 1920)
                ->encodeUsingFileExtension('webp', quality: 80);

            $filename = now()->timestamp.'_'.uniqid()."_{$index}.webp";
            $path = "gallery/{$couple->id}/{$filename}";
            Storage::disk('public')->put($path, (string) $compressed);

            $couple->galleryPhotos()->create([
                'disk' => 'public',
                'path' => $path,
                'sort_order' => $sortBase + $index + 1,
            ]);

            $uploadedCount++;
        }

        return redirect()->route('couple.gallery.index', $couple)
            ->with('success', "{$uploadedCount} foto pre-wedding berhasil diunggah dan disimpan.");
    }

    /**
     * Delete a gallery photo.
     */
    public function destroy(Request $request, Couple $couple, GalleryPhoto $galleryPhoto): RedirectResponse
    {
        abort_unless($galleryPhoto->couple_id === $couple->id, 404);

        if (Storage::disk($galleryPhoto->disk)->exists($galleryPhoto->path)) {
            Storage::disk($galleryPhoto->disk)->delete($galleryPhoto->path);
        }

        $galleryPhoto->delete();

        return redirect()->route('couple.gallery.index', $couple)
            ->with('success', 'Foto pre-wedding berhasil dihapus.');
    }
}
