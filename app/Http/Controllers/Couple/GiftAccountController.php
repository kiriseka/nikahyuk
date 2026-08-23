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
        $accounts = $couple->giftAccounts()->orderBy('sort_order')->get();

        return view('couple.gift-accounts.index', compact('couple', 'accounts'));
    }

    /**
     * Show the creation form.
     */
    public function create(Request $request, Couple $couple): View|RedirectResponse
    {
        if (! $couple->canAddGiftAccount()) {
            return redirect()->route('couple.gift-accounts.index', $couple)
                ->with('error', "Kuota rekening hadiah untuk Paket {$couple->plan_label} telah mencapai batas maksimum ({$couple->gift_accounts_limit} rekening). Silakan upgrade paket akun Anda untuk menambah rekening baru.")
                ->with('show_upsell', [
                    'title' => '👑 Kuota Rekening Hadiah Penuh',
                    'message' => "Kuota rekening hadiah untuk Paket {$couple->plan_label} telah mencapai batas maksimal ({$couple->gift_accounts_limit} rekening). Tingkatkan paket Anda untuk menambah rekening bank atau QRIS tanpa batas.",
                    'icon' => '🎁',
                ]);
        }

        return view('couple.gift-accounts.form', compact('couple'));
    }

    /**
     * Store a new gift account (Bank Transfer, QRIS, or Delivery Address).
     */
    public function store(Request $request, Couple $couple): RedirectResponse
    {
        if (! $couple->canAddGiftAccount()) {
            return redirect()->route('couple.gift-accounts.index', $couple)
                ->with('error', "Kuota rekening hadiah untuk Paket {$couple->plan_label} telah mencapai batas maksimum ({$couple->gift_accounts_limit} rekening). Silakan upgrade paket akun Anda untuk menambah rekening atau dompet digital.")
                ->with('show_upsell', [
                    'title' => '👑 Kuota Rekening Hadiah Penuh',
                    'message' => "Kuota rekening hadiah untuk Paket {$couple->plan_label} telah mencapai batas maksimal ({$couple->gift_accounts_limit} rekening). Tingkatkan paket Anda untuk menambah rekening bank atau QRIS tanpa batas.",
                    'icon' => '🎁',
                ]);
        }

        $type = $request->input('type', 'bank_transfer');

        $rules = [
            'type' => ['required', 'string', 'in:bank_transfer,qris,address'],
        ];

        if ($type === 'bank_transfer') {
            $rules['bank_name'] = ['required', 'string', 'max:100'];
            $rules['account_number'] = ['required', 'string', 'max:50'];
            $rules['account_name'] = ['required', 'string', 'max:255'];
            $rules['qr_code'] = ['nullable', 'image', 'mimes:jpeg,png,webp,jpg', 'max:3072'];
        } elseif ($type === 'qris') {
            $rules['bank_name'] = ['required', 'string', 'max:100'];
            $rules['account_name'] = ['nullable', 'string', 'max:255'];
            $rules['qr_code'] = ['required', 'image', 'mimes:jpeg,png,webp,jpg', 'max:3072'];
        } elseif ($type === 'address') {
            $rules['bank_name'] = ['required', 'string', 'max:100'];
            $rules['account_name'] = ['required', 'string', 'max:255'];
            $rules['phone_number'] = ['nullable', 'string', 'max:30'];
            $rules['address'] = ['required', 'string', 'max:1000'];
        }

        $messages = [
            'bank_name.required' => $type === 'address' ? 'Label/nama tujuan alamat wajib diisi.' : ($type === 'qris' ? 'Nama/label QRIS wajib diisi.' : 'Nama bank/e-wallet wajib diisi.'),
            'account_number.required' => 'Nomor rekening/e-wallet wajib diisi.',
            'account_name.required' => $type === 'address' ? 'Nama penerima kado wajib diisi.' : 'Nama pemilik rekening wajib diisi.',
            'address.required' => 'Alamat lengkap pengiriman wajib diisi.',
            'qr_code.required' => 'Gambar QRIS wajib diunggah.',
            'qr_code.image' => 'File QR harus berupa gambar.',
            'qr_code.max' => 'Ukuran gambar maksimal 3MB.',
        ];

        $validated = $request->validate($rules, $messages);

        $qrPath = null;
        if ($request->hasFile('qr_code')) {
            $qrPath = $request->file('qr_code')->store("qr/{$couple->id}", 'public');
        }

        $couple->giftAccounts()->create([
            'type' => $type,
            'bank_name' => $validated['bank_name'],
            'account_number' => $type === 'bank_transfer' ? ($validated['account_number'] ?? null) : null,
            'account_name' => $validated['account_name'] ?? null,
            'phone_number' => $type === 'address' ? ($validated['phone_number'] ?? null) : null,
            'address' => $type === 'address' ? ($validated['address'] ?? null) : null,
            'qr_code_path' => $qrPath,
            'sort_order' => ($couple->giftAccounts()->max('sort_order') ?? 0) + 1,
        ]);

        $label = match ($type) {
            'qris' => 'QRIS',
            'address' => 'Alamat kado fisik',
            default => 'Rekening bank',
        };

        return redirect()->route('couple.gift-accounts.index', $couple)
            ->with('success', "{$label} berhasil ditambahkan.");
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

        $type = $request->input('type', $giftAccount->type ?? 'bank_transfer');

        $rules = [
            'type' => ['required', 'string', 'in:bank_transfer,qris,address'],
        ];

        if ($type === 'bank_transfer') {
            $rules['bank_name'] = ['required', 'string', 'max:100'];
            $rules['account_number'] = ['required', 'string', 'max:50'];
            $rules['account_name'] = ['required', 'string', 'max:255'];
            $rules['qr_code'] = ['nullable', 'image', 'mimes:jpeg,png,webp,jpg', 'max:3072'];
        } elseif ($type === 'qris') {
            $rules['bank_name'] = ['required', 'string', 'max:100'];
            $rules['account_name'] = ['nullable', 'string', 'max:255'];
            $rules['qr_code'] = [$giftAccount->qr_code_path ? 'nullable' : 'required', 'image', 'mimes:jpeg,png,webp,jpg', 'max:3072'];
        } elseif ($type === 'address') {
            $rules['bank_name'] = ['required', 'string', 'max:100'];
            $rules['account_name'] = ['required', 'string', 'max:255'];
            $rules['phone_number'] = ['nullable', 'string', 'max:30'];
            $rules['address'] = ['required', 'string', 'max:1000'];
        }

        $messages = [
            'bank_name.required' => $type === 'address' ? 'Label/nama tujuan alamat wajib diisi.' : ($type === 'qris' ? 'Nama/label QRIS wajib diisi.' : 'Nama bank/e-wallet wajib diisi.'),
            'account_number.required' => 'Nomor rekening/e-wallet wajib diisi.',
            'account_name.required' => $type === 'address' ? 'Nama penerima kado wajib diisi.' : 'Nama pemilik rekening wajib diisi.',
            'address.required' => 'Alamat lengkap pengiriman wajib diisi.',
            'qr_code.required' => 'Gambar QRIS wajib diunggah.',
            'qr_code.image' => 'File QR harus berupa gambar.',
            'qr_code.max' => 'Ukuran gambar maksimal 3MB.',
        ];

        $validated = $request->validate($rules, $messages);

        $qrPath = $giftAccount->qr_code_path;

        if ($request->hasFile('qr_code')) {
            if ($giftAccount->qr_code_path) {
                Storage::disk('public')->delete($giftAccount->qr_code_path);
            }
            $qrPath = $request->file('qr_code')->store("qr/{$couple->id}", 'public');
        }

        $giftAccount->update([
            'type' => $type,
            'bank_name' => $validated['bank_name'],
            'account_number' => $type === 'bank_transfer' ? ($validated['account_number'] ?? null) : null,
            'account_name' => $validated['account_name'] ?? null,
            'phone_number' => $type === 'address' ? ($validated['phone_number'] ?? null) : null,
            'address' => $type === 'address' ? ($validated['address'] ?? null) : null,
            'qr_code_path' => $qrPath,
        ]);

        $label = match ($type) {
            'qris' => 'QRIS',
            'address' => 'Alamat kado fisik',
            default => 'Rekening bank',
        };

        return redirect()->route('couple.gift-accounts.index', $couple)
            ->with('success', "{$label} berhasil diperbarui.");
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
            ->with('success', 'Data tanda kasih berhasil dihapus.');
    }
}
