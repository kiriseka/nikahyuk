<?php

namespace App\Http\Controllers\Guest;

use App\Http\Controllers\Controller;
use App\Models\Couple;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Intervention\Image\Laravel\Facades\Image;

class PhotoboothStudioController extends Controller
{
    /**
     * Display the mobile camera studio with twibbon overlays.
     */
    public function showStudio(Request $request, Couple $couple): View
    {
        if (! $couple->isSubscriptionActive()) {
            return view('guest.expired', compact('couple'));
        }

        $canUse = $couple->canUsePhotobooth();
        $frames = $couple->photoboothFrames()->where('is_active', true)->get();

        $guest = null;
        if ($request->filled('t')) {
            $guest = $couple->guests()->where('unique_token', $request->query('t'))->first();
        }

        if (! $guest && $request->filled('to')) {
            $guest = $couple->guests()->where('name', $request->query('to'))->first();
        }

        $guestName = $guest ? $guest->name : $request->query('to', '');

        return view('guest.photobooth.studio', compact('couple', 'canUse', 'frames', 'guest', 'guestName'));
    }

    /**
     * Submit captured photobooth image with guest name & message.
     */
    public function submitPhoto(Request $request, Couple $couple): JsonResponse
    {
        if (! $couple->canUsePhotobooth()) {
            return response()->json([
                'success' => false,
                'message' => 'Fitur Virtual Photobooth saat ini tidak aktif.',
            ], 403);
        }

        if (! $couple->canReceivePhotoboothPhoto(1)) {
            return response()->json([
                'success' => false,
                'message' => 'Kuota pengiriman foto kenangan photobooth untuk pernikahan ini telah penuh.',
            ], 422);
        }

        $validated = $request->validate([
            'guest_name' => ['required', 'string', 'max:150'],
            'caption' => ['nullable', 'string', 'max:1000'],
            'photo_data' => ['required', 'string'], // base64 data URI (data:image/jpeg;base64,... or png)
            'guest_token' => ['nullable', 'string'],
        ]);

        $photoData = $validated['photo_data'];
        if (! preg_match('/^data:image\/(\w+);base64,/', $photoData, $type)) {
            return response()->json([
                'success' => false,
                'message' => 'Format data foto tidak valid.',
            ], 422);
        }

        $data = substr($photoData, strpos($photoData, ',') + 1);
        $data = base64_decode($data);

        if ($data === false) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal memproses data gambar.',
            ], 422);
        }

        try {
            $compressed = Image::decode($data)
                ->scaleDown(width: 1920)
                ->encodeUsingFileExtension('webp', quality: 85);

            $fileName = 'photobooth_photos/pb_'.Str::random(24).'.webp';
            Storage::disk('public')->put($fileName, (string) $compressed);
        } catch (\Throwable) {
            $fileName = 'photobooth_photos/pb_'.Str::random(24).'.jpg';
            Storage::disk('public')->put($fileName, $data);
        }

        $guestId = null;
        if (! empty($validated['guest_token'])) {
            $guest = $couple->guests()->where('unique_token', $validated['guest_token'])->first();
            if ($guest) {
                $guestId = $guest->id;
            }
        }

        $photo = $couple->photoboothPhotos()->create([
            'guest_id' => $guestId,
            'guest_name' => $validated['guest_name'],
            'photo_path' => $fileName,
            'caption' => $validated['caption'] ?? null,
            'is_approved' => true,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Foto kenangan Anda berhasil dikirim ke mempelai. Terima kasih!',
            'photo_url' => $photo->photo_url,
        ]);
    }
}
