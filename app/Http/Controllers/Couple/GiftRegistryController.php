<?php

namespace App\Http\Controllers\Couple;

use App\Http\Controllers\Controller;
use App\Models\Couple;
use App\Models\GiftRegistry;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class GiftRegistryController extends Controller
{
    /**
     * Display the couple's wedding gift registry and wishlist items.
     */
    public function index(Couple $couple): View
    {
        $canUse = $couple->canUseGiftRegistry();
        $items = $couple->giftRegistries()->get();
        $totalItems = $items->count();
        $itemsLimit = $couple->gift_registries_limit;
        $canAddItem = $couple->canAddGiftRegistry();

        $totalClaimed = $items->where('is_claimed', true)->count();
        $totalAvailable = $totalItems - $totalClaimed;

        return view('couple.wishlist.index', compact(
            'couple',
            'canUse',
            'items',
            'totalItems',
            'itemsLimit',
            'canAddItem',
            'totalClaimed',
            'totalAvailable'
        ));
    }

    /**
     * Store a new gift registry item.
     */
    public function store(Request $request, Couple $couple): RedirectResponse
    {
        if (! $couple->canAddGiftRegistry()) {
            return redirect()->route('couple.wishlist.index', $couple)
                ->with('show_upsell', true)
                ->with('error', 'Batas maksimal item kado untuk paket Anda telah tercapai. Silakan upgrade ke paket Gold VIP untuk item tanpa batas.');
        }

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:1000'],
            'price_estimate' => ['nullable', 'integer', 'min:0'],
            'product_url' => ['nullable', 'url', 'max:500'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
            'is_cashless_crowdfunding' => ['nullable'],
            'target_amount' => ['nullable', 'integer', 'min:0'],
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store("couples/{$couple->id}/wishlist", 'public');
        }

        $maxOrder = (int) $couple->giftRegistries()->max('order');

        $couple->giftRegistries()->create([
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'price_estimate' => $validated['price_estimate'] ?? null,
            'product_url' => $validated['product_url'] ?? null,
            'image_path' => $imagePath,
            'is_cashless_crowdfunding' => $request->boolean('is_cashless_crowdfunding'),
            'target_amount' => $validated['target_amount'] ?? null,
            'order' => $maxOrder + 1,
        ]);

        return redirect()->route('couple.wishlist.index', $couple)
            ->with('success', "Item kado '{$validated['title']}' berhasil ditambahkan ke daftar wishlist.");
    }

    /**
     * Update an existing gift registry item.
     */
    public function update(Request $request, Couple $couple, GiftRegistry $giftRegistry): RedirectResponse
    {
        abort_if($giftRegistry->couple_id !== $couple->id, 403);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:1000'],
            'price_estimate' => ['nullable', 'integer', 'min:0'],
            'product_url' => ['nullable', 'url', 'max:500'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
            'is_cashless_crowdfunding' => ['nullable'],
            'target_amount' => ['nullable', 'integer', 'min:0'],
        ]);

        $imagePath = $giftRegistry->image_path;
        if ($request->hasFile('image')) {
            if ($imagePath && Storage::disk('public')->exists($imagePath)) {
                Storage::disk('public')->delete($imagePath);
            }
            $imagePath = $request->file('image')->store("couples/{$couple->id}/wishlist", 'public');
        }

        $giftRegistry->update([
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'price_estimate' => $validated['price_estimate'] ?? null,
            'product_url' => $validated['product_url'] ?? null,
            'image_path' => $imagePath,
            'is_cashless_crowdfunding' => $request->boolean('is_cashless_crowdfunding'),
            'target_amount' => $validated['target_amount'] ?? null,
        ]);

        return redirect()->route('couple.wishlist.index', $couple)
            ->with('success', "Item kado '{$giftRegistry->title}' berhasil diperbarui.");
    }

    /**
     * Toggle the claimed status manually by the couple.
     */
    public function toggleClaim(Couple $couple, GiftRegistry $giftRegistry): RedirectResponse
    {
        abort_if($giftRegistry->couple_id !== $couple->id, 403);

        $newClaimed = ! $giftRegistry->is_claimed;
        $giftRegistry->update([
            'is_claimed' => $newClaimed,
            'claimed_by_guest_name' => $newClaimed ? ($giftRegistry->claimed_by_guest_name ?: 'Dikonfirmasi Pasangan') : null,
        ]);

        $status = $newClaimed ? 'ditandai sudah ada yang beli' : 'dikembalikan ke status tersedia';

        return redirect()->route('couple.wishlist.index', $couple)
            ->with('success', "Status item '{$giftRegistry->title}' {$status}.");
    }

    /**
     * Delete a gift registry item.
     */
    public function destroy(Couple $couple, GiftRegistry $giftRegistry): RedirectResponse
    {
        abort_if($giftRegistry->couple_id !== $couple->id, 403);

        $title = $giftRegistry->title;

        if ($giftRegistry->image_path && Storage::disk('public')->exists($giftRegistry->image_path)) {
            Storage::disk('public')->delete($giftRegistry->image_path);
        }

        $giftRegistry->delete();

        return redirect()->route('couple.wishlist.index', $couple)
            ->with('success', "Item kado '{$title}' telah dihapus dari wishlist.");
    }
}
