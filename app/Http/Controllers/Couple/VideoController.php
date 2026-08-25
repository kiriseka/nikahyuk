<?php

namespace App\Http\Controllers\Couple;

use App\Http\Controllers\Controller;
use App\Models\Couple;
use App\Models\CoupleVideo;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class VideoController extends Controller
{
    /**
     * Display the video management page.
     */
    public function index(Request $request, Couple $couple): View
    {
        $videos = $couple->coupleVideos()->get();

        return view('couple.videos.index', compact('couple', 'videos'));
    }

    /**
     * Store a new video embed URL.
     */
    public function store(Request $request, Couple $couple): RedirectResponse
    {
        if (! $couple->canAddVideo()) {
            $canAccess = $couple->canUploadVideo();

            return redirect()->route('couple.videos.index', $couple)
                ->with('error', $canAccess
                    ? "Kuota video untuk Paket {$couple->plan_label} telah mencapai batas maksimum ({$couple->video_limit} video). Silakan upgrade paket untuk menambahkan lebih banyak video."
                    : 'Fitur video tersedia mulai Paket Silver. Silakan upgrade paket Anda.'
                )
                ->with('show_upsell', [
                    'title' => '🎬 Fitur Video Pernikahan',
                    'message' => $canAccess
                        ? "Kuota video Paket {$couple->plan_label} penuh ({$couple->video_limit} video). Upgrade ke Gold VIP untuk menambahkan hingga 3 video."
                        : 'Tambahkan highlight reel, video pre-wedding, atau pesan video dari keluarga ke undangan Anda. Fitur ini tersedia mulai Paket Silver.',
                    'icon' => '🎬',
                ]);
        }

        $request->validate([
            'url' => ['required', 'url', 'max:500'],
            'title' => ['nullable', 'string', 'max:100'],
        ], [
            'url.required' => 'Masukkan URL video YouTube atau Vimeo.',
            'url.url' => 'Format URL video tidak valid. Contoh: https://www.youtube.com/watch?v=...',
            'url.max' => 'URL video maksimal 500 karakter.',
            'title.max' => 'Judul video maksimal 100 karakter.',
        ]);

        $url = $request->input('url');
        $platform = CoupleVideo::make(['url' => $url])->detectPlatform();

        $sortBase = $couple->coupleVideos()->max('sort_order') ?? 0;

        $couple->coupleVideos()->create([
            'url' => $url,
            'title' => $request->input('title'),
            'platform' => $platform,
            'sort_order' => $sortBase + 1,
        ]);

        return redirect()->route('couple.videos.index', $couple)
            ->with('success', 'Video berhasil ditambahkan ke halaman undangan.');
    }

    /**
     * Update an existing video's URL or title.
     */
    public function update(Request $request, Couple $couple, CoupleVideo $video): RedirectResponse
    {
        abort_unless($video->couple_id === $couple->id, 404);

        $request->validate([
            'url' => ['required', 'url', 'max:500'],
            'title' => ['nullable', 'string', 'max:100'],
        ], [
            'url.required' => 'Masukkan URL video YouTube atau Vimeo.',
            'url.url' => 'Format URL video tidak valid.',
        ]);

        $url = $request->input('url');
        $platform = CoupleVideo::make(['url' => $url])->detectPlatform();

        $video->update([
            'url' => $url,
            'title' => $request->input('title'),
            'platform' => $platform,
        ]);

        return redirect()->route('couple.videos.index', $couple)
            ->with('success', 'Video berhasil diperbarui.');
    }

    /**
     * Delete a video.
     */
    public function destroy(Request $request, Couple $couple, CoupleVideo $video): RedirectResponse
    {
        abort_unless($video->couple_id === $couple->id, 404);

        $video->delete();

        return redirect()->route('couple.videos.index', $couple)
            ->with('success', 'Video berhasil dihapus dari halaman undangan.');
    }

    /**
     * Reorder videos via drag-and-drop.
     */
    public function reorder(Request $request, Couple $couple): RedirectResponse
    {
        $request->validate([
            'order' => ['required', 'array'],
            'order.*' => ['integer'],
        ]);

        foreach ($request->input('order') as $sortOrder => $videoId) {
            $couple->coupleVideos()
                ->where('id', $videoId)
                ->update(['sort_order' => $sortOrder + 1]);
        }

        return redirect()->route('couple.videos.index', $couple)
            ->with('success', 'Urutan video berhasil disimpan.');
    }
}
