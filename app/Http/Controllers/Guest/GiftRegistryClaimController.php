<?php

namespace App\Http\Controllers\Guest;

use App\Http\Controllers\Controller;
use App\Models\Couple;
use App\Models\GiftRegistry;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class GiftRegistryClaimController extends Controller
{
    /**
     * Guest claims a wishlist item ("Saya ingin belikan ini").
     */
    public function claim(Request $request, Couple $couple, GiftRegistry $giftRegistry): JsonResponse|RedirectResponse
    {
        abort_if($giftRegistry->couple_id !== $couple->id, 404);

        if ($giftRegistry->is_claimed) {
            if ($request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Maaf, kado ini sudah diklaim oleh tamu lain.',
                ], 422);
            }

            return back()->with('error', 'Maaf, kado ini sudah diklaim oleh tamu lain.');
        }

        $validated = $request->validate([
            'guest_name' => ['required', 'string', 'max:150'],
            'guest_phone' => ['nullable', 'string', 'max:50'],
        ]);

        $giftRegistry->update([
            'is_claimed' => true,
            'claimed_by_guest_name' => $validated['guest_name'],
            'claimed_by_guest_phone' => $validated['guest_phone'] ?? null,
        ]);

        $msg = "Terima kasih banyak {$validated['guest_name']}! Kado '{$giftRegistry->title}' telah berhasil Anda klaim.";

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => $msg,
            ]);
        }

        return back()->with('success', $msg);
    }

    /**
     * Guest chips in cash amount for honeymoon / crowdfunding fund.
     */
    public function chipIn(Request $request, Couple $couple, GiftRegistry $giftRegistry): JsonResponse|RedirectResponse
    {
        abort_if($giftRegistry->couple_id !== $couple->id, 404);
        abort_if(! $giftRegistry->is_cashless_crowdfunding, 400);

        $validated = $request->validate([
            'guest_name' => ['required', 'string', 'max:150'],
            'amount' => ['required', 'integer', 'min:10000'],
        ]);

        $giftRegistry->increment('current_amount', $validated['amount']);

        $msg = 'Terima kasih atas partisipasi patungan kado pernikahan ini!';

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => $msg,
                'current_amount' => $giftRegistry->current_amount,
                'progress' => $giftRegistry->funding_progress_percent,
            ]);
        }

        return back()->with('success', $msg);
    }
}
