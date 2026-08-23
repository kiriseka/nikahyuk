<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MusicTrack;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class MusicTrackController extends Controller
{
    /**
     * Display a listing of the music library tracks.
     */
    public function index(Request $request): View
    {
        $search = $request->query('search');
        $category = $request->query('category');

        $tracks = MusicTrack::query()
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('title', 'like', "%{$search}%")
                        ->orWhere('artist', 'like', "%{$search}%")
                        ->orWhere('category', 'like', "%{$search}%");
                });
            })
            ->when($category, function ($query, $category) {
                $query->where('category', $category);
            })
            ->orderBy('sort_order')
            ->orderBy('title')
            ->paginate(15)
            ->withQueryString();

        $categories = MusicTrack::query()
            ->whereNotNull('category')
            ->distinct()
            ->pluck('category')
            ->filter();

        return view('admin.music-tracks.index', compact('tracks', 'search', 'category', 'categories'));
    }

    /**
     * Show the form for creating a new music track.
     */
    public function create(): View
    {
        $categories = MusicTrack::query()
            ->whereNotNull('category')
            ->distinct()
            ->pluck('category')
            ->filter();

        return view('admin.music-tracks.create', compact('categories'));
    }

    /**
     * Store a newly created music track in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'artist' => ['nullable', 'string', 'max:255'],
            'category' => ['nullable', 'string', 'max:100'],
            'music_file' => ['required', 'file', 'mimes:mp3,wav,ogg,m4a,aac', 'max:10240'], // 10MB cap for admin library
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $file = $request->file('music_file');
        $filename = 'track_'.Str::slug($validated['title']).'_'.now()->timestamp.'.'.$file->getClientOriginalExtension();
        $filePath = $file->storeAs('music-library', $filename, 'public');

        MusicTrack::create([
            'title' => $validated['title'],
            'artist' => $validated['artist'] ?? null,
            'category' => $validated['category'] ?: 'Umum / Pop',
            'file_path' => $filePath,
            'sort_order' => $validated['sort_order'] ?? 0,
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()
            ->route('admin.music-tracks.index')
            ->with('success', 'Lagu baru berhasil ditambahkan ke Pustaka Musik.');
    }

    /**
     * Show the form for editing the specified music track.
     */
    public function edit(MusicTrack $musicTrack): View
    {
        $categories = MusicTrack::query()
            ->whereNotNull('category')
            ->distinct()
            ->pluck('category')
            ->filter();

        return view('admin.music-tracks.edit', compact('musicTrack', 'categories'));
    }

    /**
     * Update the specified music track in storage.
     */
    public function update(Request $request, MusicTrack $musicTrack): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'artist' => ['nullable', 'string', 'max:255'],
            'category' => ['nullable', 'string', 'max:100'],
            'music_file' => ['nullable', 'file', 'mimes:mp3,wav,ogg,m4a,aac', 'max:10240'], // 10MB cap
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $filePath = $musicTrack->file_path;
        if ($request->hasFile('music_file')) {
            if ($musicTrack->file_path && Storage::disk('public')->exists($musicTrack->file_path)) {
                Storage::disk('public')->delete($musicTrack->file_path);
            }

            $file = $request->file('music_file');
            $filename = 'track_'.Str::slug($validated['title']).'_'.now()->timestamp.'.'.$file->getClientOriginalExtension();
            $filePath = $file->storeAs('music-library', $filename, 'public');
        }

        $musicTrack->update([
            'title' => $validated['title'],
            'artist' => $validated['artist'] ?? null,
            'category' => $validated['category'] ?: 'Umum / Pop',
            'file_path' => $filePath,
            'sort_order' => $validated['sort_order'] ?? 0,
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()
            ->route('admin.music-tracks.index')
            ->with('success', 'Lagu pustaka musik berhasil diperbarui.');
    }

    /**
     * Toggle the active status of the music track.
     */
    public function toggleActive(MusicTrack $musicTrack): RedirectResponse
    {
        $musicTrack->update(['is_active' => ! $musicTrack->is_active]);

        $status = $musicTrack->is_active ? 'diaktifkan' : 'dinonaktifkan';

        return back()->with('success', "Lagu \"{$musicTrack->title}\" berhasil {$status}.");
    }

    /**
     * Remove the specified music track from storage.
     */
    public function destroy(MusicTrack $musicTrack): RedirectResponse
    {
        if ($musicTrack->file_path && Storage::disk('public')->exists($musicTrack->file_path)) {
            Storage::disk('public')->delete($musicTrack->file_path);
        }

        $musicTrack->delete();

        return redirect()
            ->route('admin.music-tracks.index')
            ->with('success', 'Lagu pustaka musik berhasil dihapus.');
    }
}
