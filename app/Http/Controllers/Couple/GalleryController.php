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
        $request->validate([
            'photos' => ['required', 'array', 'max:20'],
            'photos.*' => ['required', 'image', 'mimes:jpeg,png,webp', 'max:10240'],
        ]);

        $sortBase = $couple->galleryPhotos()->max('sort_order') ?? 0;

        foreach ($request->file('photos') as $index => $file) {
            $compressed = Image::decode($file)
                ->scaleDown(width: 1920)
                ->encodeUsingFileExtension('webp', quality: 80);

            $path = "gallery/{$couple->id}/".now()->timestamp."_{$index}.webp";
            Storage::disk('public')->put($path, (string) $compressed);

            $couple->galleryPhotos()->create([
                'disk' => 'public',
                'path' => $path,
                'sort_order' => $sortBase + $index + 1,
            ]);
        }

        return redirect()->route('couple.gallery.index', $couple)
            ->with('success', 'Foto berhasil diunggah.');
    }

    /**
     * Delete a gallery photo.
     */
    public function destroy(Request $request, Couple $couple, GalleryPhoto $galleryPhoto): RedirectResponse
    {
        abort_unless($galleryPhoto->couple_id === $couple->id, 404);

        Storage::disk($galleryPhoto->disk)->delete($galleryPhoto->path);
        $galleryPhoto->delete();

        return redirect()->route('couple.gallery.index', $couple)
            ->with('success', 'Foto berhasil dihapus.');
    }
}
