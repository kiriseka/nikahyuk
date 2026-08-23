<?php

namespace App\Http\Controllers\Couple;

use App\Http\Controllers\Controller;
use App\Models\Couple;
use App\Models\GiftAccount;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class GiftAccountController extends Controller
{
    /**
     * Show all gift/bank accounts for the couple.
     */
    public function index(Request $request, Couple $couple): View
    {
        $accounts = $couple->giftAccounts()->get();

        return view('couple.gift-accounts.index', compact('couple', 'accounts'));
    }

    /**
     * Show the creation form.
     */
    public function create(Request $request, Couple $couple): View
    {
        return view('couple.gift-accounts.form', compact('couple'));
    }

    /**
     * Store a new gift account.
     */
    public function store(Request $request, Couple $couple): RedirectResponse
    {
        $validated = $request->validate([
            'bank_name' => ['required', 'string', 'max:100'],
            'account_number' => ['required', 'string', 'max:50'],
            'account_name' => ['required', 'string', 'max:255'],
            'qr_code' => ['nullable', 'image', 'mimes:jpeg,png,webp', 'max:2048'],
        ]);

        $qrPath = null;

        if ($request->hasFile('qr_code')) {
            $qrPath = $request->file('qr_code')->store("qr/{$couple->id}", 'public');
        }

        $couple->giftAccounts()->create([
            'bank_name' => $validated['bank_name'],
            'account_number' => $validated['account_number'],
            'account_name' => $validated['account_name'],
            'qr_code_path' => $qrPath,
            'sort_order' => $couple->giftAccounts()->max('sort_order') + 1,
        ]);

        return redirect()->route('couple.gift-accounts.index', $couple)
            ->with('success', 'Rekening berhasil ditambahkan.');
    }

    /**
     * Show the edit form.
     */
    public function edit(Request $request, Couple $couple, GiftAccount $giftAccount): View
    {
        abort_unless($giftAccount->couple_id === $couple->id, 404);

        return view('couple.gift-accounts.form', compact('couple', 'giftAccount'));
    }

    /**
     * Update a gift account.
     */
    public function update(Request $request, Couple $couple, GiftAccount $giftAccount): RedirectResponse
    {
        abort_unless($giftAccount->couple_id === $couple->id, 404);

        $validated = $request->validate([
            'bank_name' => ['required', 'string', 'max:100'],
            'account_number' => ['required', 'string', 'max:50'],
            'account_name' => ['required', 'string', 'max:255'],
            'qr_code' => ['nullable', 'image', 'mimes:jpeg,png,webp', 'max:2048'],
        ]);

        if ($request->hasFile('qr_code')) {
            if ($giftAccount->qr_code_path) {
                Storage::disk('public')->delete($giftAccount->qr_code_path);
            }
            $validated['qr_code_path'] = $request->file('qr_code')->store("qr/{$couple->id}", 'public');
        }

        $giftAccount->update($validated);

        return redirect()->route('couple.gift-accounts.index', $couple)
            ->with('success', 'Rekening berhasil diperbarui.');
    }

    /**
     * Delete a gift account.
     */
    public function destroy(Request $request, Couple $couple, GiftAccount $giftAccount): RedirectResponse
    {
        abort_unless($giftAccount->couple_id === $couple->id, 404);

        if ($giftAccount->qr_code_path) {
            Storage::disk('public')->delete($giftAccount->qr_code_path);
        }

        $giftAccount->delete();

        return redirect()->route('couple.gift-accounts.index', $couple)
            ->with('success', 'Rekening berhasil dihapus.');
    }
}
