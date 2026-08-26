<?php

namespace App\Http\Controllers\Couple;

use App\Http\Controllers\Controller;
use App\Models\Couple;
use App\Models\PhotoboothFrame;
use App\Models\PhotoboothPhoto;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use ZipArchive;

class PhotoboothController extends Controller
{
    /**
     * Display the couple's Virtual Photobooth gallery & twibbon management.
     */
    public function index(Couple $couple): View
    {
        $canUse = $couple->canUsePhotobooth();
        $frames = $couple->photoboothFrames()->get();
        $photos = $couple->photoboothPhotos()->paginate(24);

        $framesLimit = $couple->photobooth_frames_limit;
        $photosLimit = $couple->photobooth_photos_limit;
        $canAddFrame = $couple->canAddPhotoboothFrame();
        $photosCount = $couple->photoboothPhotos()->count();

        $studioUrl = route('photobooth.studio', $couple);

        return view('couple.photobooth.index', compact(
            'couple',
            'canUse',
            'frames',
            'photos',
            'framesLimit',
            'photosLimit',
            'canAddFrame',
            'photosCount',
            'studioUrl'
        ));
    }

    /**
     * Upload and store a new custom twibbon frame PNG overlay.
     */
    public function storeFrame(Request $request, Couple $couple): RedirectResponse
    {
        if (! $couple->canUsePhotobooth()) {
            return redirect()->route('couple.photobooth.index', $couple)
                ->with('error', 'Fitur Virtual Photobooth hanya tersedia untuk paket Silver dan Gold VIP.')
                ->with('show_upsell', true);
        }

        if (! $couple->canAddPhotoboothFrame(1)) {
            return redirect()->route('couple.photobooth.index', $couple)
                ->with('error', "Anda telah mencapai batas maksimal {$couple->photobooth_frames_limit} frame twibbon untuk paket {$couple->plan_label}. Tingkatkan ke paket Gold VIP untuk kuota frame tanpa batas.")
                ->with('show_upsell', true);
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'aspect_ratio' => ['required', 'string', 'in:1:1,4:5,9:16'],
            'frame' => ['required', 'image', 'mimes:png', 'max:5120'], // max 5MB PNG
        ]);

        $framePath = $request->file('frame')->store('photobooth_frames', 'public');
        $maxOrder = (int) $couple->photoboothFrames()->max('order');

        $couple->photoboothFrames()->create([
            'name' => $validated['name'],
            'aspect_ratio' => $validated['aspect_ratio'],
            'frame_path' => $framePath,
            'is_active' => true,
            'order' => $maxOrder + 1,
        ]);

        return redirect()->route('couple.photobooth.index', $couple)
            ->with('success', 'Frame twibbon baru berhasil diunggah dan aktif di studio photobooth tamu.');
    }

    /**
     * Delete a custom twibbon frame.
     */
    public function destroyFrame(Couple $couple, PhotoboothFrame $frame): RedirectResponse
    {
        abort_unless($frame->couple_id === $couple->id, 403);

        if ($frame->frame_path) {
            Storage::disk('public')->delete($frame->frame_path);
        }

        $frame->delete();

        return redirect()->route('couple.photobooth.index', $couple)
            ->with('success', 'Frame twibbon berhasil dihapus.');
    }

    /**
     * Toggle active status of a custom twibbon frame.
     */
    public function toggleFrame(Couple $couple, PhotoboothFrame $frame): RedirectResponse
    {
        abort_unless($frame->couple_id === $couple->id, 403);

        $frame->update(['is_active' => ! $frame->is_active]);

        $statusText = $frame->is_active ? 'diaktifkan' : 'dinonaktifkan';

        return redirect()->route('couple.photobooth.index', $couple)
            ->with('success', "Frame twibbon '{$frame->name}' berhasil {$statusText}.");
    }

    /**
     * Toggle approval moderation status of a guest photobooth photo.
     */
    public function toggleApproval(Couple $couple, PhotoboothPhoto $photo): RedirectResponse
    {
        abort_unless($photo->couple_id === $couple->id, 403);

        $photo->update(['is_approved' => ! $photo->is_approved]);

        $statusText = $photo->is_approved ? 'ditampilkan' : 'disembunyikan';

        return redirect()->route('couple.photobooth.index', $couple)
            ->with('success', "Foto dari {$photo->guest_name} berhasil {$statusText}.");
    }

    /**
     * Delete a guest photobooth photo submission.
     */
    public function destroyPhoto(Couple $couple, PhotoboothPhoto $photo): RedirectResponse
    {
        abort_unless($photo->couple_id === $couple->id, 403);

        if ($photo->photo_path) {
            Storage::disk('public')->delete($photo->photo_path);
        }

        $photo->delete();

        return redirect()->route('couple.photobooth.index', $couple)
            ->with('success', 'Foto kenangan tamu berhasil dihapus.');
    }

    /**
     * Export all photobooth guest photos into a zip archive.
     */
    public function downloadZip(Couple $couple): BinaryFileResponse|RedirectResponse
    {
        if (! $couple->canUsePhotobooth()) {
            return redirect()->route('couple.photobooth.index', $couple)
                ->with('error', 'Fitur unduh ZIP foto photobooth hanya tersedia untuk paket Silver & Gold VIP.')
                ->with('show_upsell', true);
        }

        $photos = $couple->photoboothPhotos()->where('is_approved', true)->get();

        if ($photos->isEmpty()) {
            return redirect()->route('couple.photobooth.index', $couple)
                ->with('error', 'Belum ada foto kenangan dari tamu untuk diunduh.');
        }

        $zipFileName = "Photobooth_{$couple->slug}_".now()->format('Ymd_His').'.zip';
        $tempDir = storage_path('app/temp');
        if (! file_exists($tempDir)) {
            mkdir($tempDir, 0755, true);
        }
        $zipFilePath = $tempDir.'/'.$zipFileName;

        $zip = new ZipArchive;
        if ($zip->open($zipFilePath, ZipArchive::CREATE | ZipArchive::OVERWRITE) === true) {
            foreach ($photos as $index => $photo) {
                if ($photo->photo_path && Storage::disk('public')->exists($photo->photo_path)) {
                    $fileContent = Storage::disk('public')->get($photo->photo_path);
                    $cleanName = preg_replace('/[^a-zA-Z0-9_-]/', '_', $photo->guest_name);
                    $internalName = sprintf('%03d_%s_%s.jpg', $index + 1, $cleanName, $photo->created_at->format('His'));
                    $zip->addFromString($internalName, $fileContent);
                }
            }
            $zip->close();
        }

        return response()->download($zipFilePath, $zipFileName)->deleteFileAfterSend(true);
    }
}
