<?php

namespace App\Http\Controllers\Couple;

use App\Http\Controllers\Controller;
use App\Models\Couple;
use App\Models\LoveStory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class LoveStoryController extends Controller
{
    /**
     * Display a listing of love story milestones.
     */
    public function index(Couple $couple): View
    {
        $stories = $couple->loveStories()->get();
        $limit = $couple->love_stories_limit;
        $canAdd = $couple->canAddLoveStory();
        $remaining = $couple->remainingLoveStories();

        return view('couple.love-story.index', compact('couple', 'stories', 'limit', 'canAdd', 'remaining'));
    }

    /**
     * Store a newly created love story milestone.
     */
    public function store(Request $request, Couple $couple): RedirectResponse
    {
        // Enforce Tier Limit Check with Upsell Modal
        if (! $couple->canAddLoveStory(1)) {
            return redirect()->route('couple.love-story.index', $couple)
                ->with('error', "Anda telah mencapai batas maksimal {$couple->love_stories_limit} babak cerita untuk paket {$couple->plan_label}. Tingkatkan paket Anda untuk menambah lebih banyak cerita cinta.")
                ->with('show_upsell', true);
        }

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'date_label' => ['nullable', 'string', 'max:100'],
            'story' => ['required', 'string', 'max:5000'],
            'photo' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:5120'], // max 5MB
        ]);

        $photoPath = null;
        if ($request->hasFile('photo')) {
            $photoPath = $request->file('photo')->store('love_stories', 'public');
        }

        $maxOrder = (int) $couple->loveStories()->max('order');

        $couple->loveStories()->create([
            'title' => $validated['title'],
            'date_label' => $validated['date_label'] ?? null,
            'story' => $validated['story'],
            'photo_path' => $photoPath,
            'order' => $maxOrder + 1,
        ]);

        return redirect()->route('couple.love-story.index', $couple)
            ->with('success', 'Babak cerita cinta berhasil ditambahkan ke timeline.');
    }

    /**
     * Update the specified love story milestone.
     */
    public function update(Request $request, Couple $couple, LoveStory $loveStory): RedirectResponse
    {
        abort_unless($loveStory->couple_id === $couple->id, 403);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'date_label' => ['nullable', 'string', 'max:100'],
            'story' => ['required', 'string', 'max:5000'],
            'photo' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:5120'],
            'remove_photo' => ['nullable', 'boolean'],
        ]);

        $photoPath = $loveStory->photo_path;

        if ($request->boolean('remove_photo') && $photoPath) {
            Storage::disk('public')->delete($photoPath);
            $photoPath = null;
        }

        if ($request->hasFile('photo')) {
            if ($photoPath) {
                Storage::disk('public')->delete($photoPath);
            }
            $photoPath = $request->file('photo')->store('love_stories', 'public');
        }

        $loveStory->update([
            'title' => $validated['title'],
            'date_label' => $validated['date_label'] ?? null,
            'story' => $validated['story'],
            'photo_path' => $photoPath,
        ]);

        return redirect()->route('couple.love-story.index', $couple)
            ->with('success', 'Babak cerita cinta berhasil diperbarui.');
    }

    /**
     * Remove the specified love story milestone.
     */
    public function destroy(Couple $couple, LoveStory $loveStory): RedirectResponse
    {
        abort_unless($loveStory->couple_id === $couple->id, 403);

        if ($loveStory->photo_path) {
            Storage::disk('public')->delete($loveStory->photo_path);
        }

        $loveStory->delete();

        return redirect()->route('couple.love-story.index', $couple)
            ->with('success', 'Babak cerita cinta berhasil dihapus.');
    }

    /**
     * Reorder love story milestones.
     */
    public function reorder(Request $request, Couple $couple): RedirectResponse
    {
        $validated = $request->validate([
            'story_ids' => ['required', 'array'],
            'story_ids.*' => ['integer'],
        ]);

        foreach ($validated['story_ids'] as $index => $id) {
            $couple->loveStories()->where('id', $id)->update(['order' => $index + 1]);
        }

        return redirect()->route('couple.love-story.index', $couple)
            ->with('success', 'Urutan cerita cinta berhasil diperbarui.');
    }

    /**
     * Update single paragraph narrative story.
     */
    public function updateNarrative(Request $request, Couple $couple): RedirectResponse
    {
        $validated = $request->validate([
            'story' => ['nullable', 'string', 'max:5000'],
        ]);

        $couple->update([
            'story' => $validated['story'] ?? null,
            'story_mode' => 'narrative',
        ]);

        return redirect()->route('couple.love-story.index', $couple)
            ->with('success', 'Cerita narasi singkat berhasil disimpan.');
    }

    /**
     * Switch love story display format mode (timeline vs narrative).
     */
    public function switchMode(Request $request, Couple $couple): RedirectResponse
    {
        $validated = $request->validate([
            'story_mode' => ['required', 'in:timeline,narrative'],
        ]);

        $couple->update([
            'story_mode' => $validated['story_mode'],
        ]);

        $modeLabel = $validated['story_mode'] === 'timeline' ? 'Linimasa Interaktif (Timeline Babak)' : 'Cerita Singkat (Narasi 1 Paragraf)';

        return redirect()->route('couple.love-story.index', $couple)
            ->with('success', "Format tampilan cerita cinta diubah ke {$modeLabel}.");
    }
}
