<?php

namespace App\Http\Controllers\Couple;

use App\Http\Controllers\Controller;
use App\Models\Couple;
use App\Models\Order;
use App\Models\PlanTier;
use App\Services\MidtransService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class UpgradeController extends Controller
{
    /**
     * Display the 4-tier pricing & plan comparison matrix and billing history.
     */
    public function show(Request $request, Couple $couple): View
    {
        $tiers = PlanTier::where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        if ($tiers->isEmpty()) {
            foreach (PlanTier::defaultDefinitions() as $tierData) {
                PlanTier::create($tierData);
            }
            $tiers = PlanTier::where('is_active', true)
                ->orderBy('sort_order')
                ->get();
        }

        $currentTier = $couple->tierSetting();
        $orders = $couple->orders()->latest()->take(10)->get();

        $midtransClientKey = config('services.midtrans.client_key');
        $midtransSnapUrl = config('services.midtrans.snap_url');

        return view('couple.upgrade.index', compact(
            'couple',
            'tiers',
            'currentTier',
            'orders',
            'midtransClientKey',
            'midtransSnapUrl'
        ));
    }

    /**
     * Initiate Midtrans Checkout for Subscription Plan.
     */
    public function checkout(Request $request, Couple $couple, MidtransService $midtransService): JsonResponse|RedirectResponse
    {
        $validated = $request->validate([
            'plan' => ['required', 'string', 'in:free,bronze,silver,gold'],
            'terms_accepted' => ['required', 'accepted'],
        ], [
            'terms_accepted.accepted' => 'Anda wajib menyetujui Syarat & Ketentuan serta Kebijakan Privasi untuk melanjutkan pembayaran.',
        ]);

        $tier = PlanTier::getFor($validated['plan']);

        if (! $tier) {
            return back()->with('error', 'Paket yang dipilih tidak valid.');
        }

        // If tier is Free (Rp 0), activate directly
        if ($tier->price <= 0) {
            $couple->update(['plan' => $tier->code]);

            return redirect()->route('couple.upgrade.show', $couple)
                ->with('success', "Selamat! Akun Anda aktif pada paket '{$tier->name}'.");
        }

        // Create Order transaction record
        $order = Order::create([
            'order_number' => Order::generateOrderNumber(),
            'couple_id' => $couple->id,
            'user_id' => $request->user()?->id,
            'plan_tier_code' => $tier->code,
            'amount' => $tier->price,
            'status' => Order::STATUS_PENDING,
        ]);

        // Generate Midtrans Snap token
        $snapToken = $midtransService->createSnapToken($order);
        $order->update(['snap_token' => $snapToken]);

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'status' => 'success',
                'order_number' => $order->order_number,
                'amount' => $order->amount,
                'amount_formatted' => $order->amount_formatted,
                'plan_name' => $tier->name,
                'snap_token' => $snapToken,
                'client_key' => $midtransService->getClientKey(),
            ]);
        }

        return redirect()->route('couple.upgrade.show', $couple)
            ->with('success', "Order #{$order->order_number} berhasil dibuat. Silakan selesaikan pembayaran.")
            ->with('active_snap_token', $snapToken);
    }

    /**
     * Show digital order invoice details.
     */
    public function showOrder(Request $request, Couple $couple, Order $order): View|JsonResponse
    {
        if ($order->couple_id !== $couple->id) {
            abort(403, 'Akses ditolak.');
        }

        if ($request->wantsJson()) {
            return response()->json([
                'order' => $order,
                'status' => $order->status,
                'is_paid' => $order->isPaid(),
            ]);
        }

        return view('couple.upgrade.invoice', compact('couple', 'order'));
    }

    /**
     * Process direct subscription plan upgrade (e.g. Free plan switch or watermark toggle).
     */
    public function upgrade(Request $request, Couple $couple): RedirectResponse
    {
        $validated = $request->validate([
            'plan' => ['required', 'string', 'in:free,bronze,silver,gold'],
            'show_watermark' => ['nullable', 'boolean'],
        ]);

        $newTier = PlanTier::getFor($validated['plan']);

        $updateData = [
            'plan' => $validated['plan'],
        ];

        if ($newTier->can_remove_watermark && $request->has('show_watermark')) {
            $updateData['show_watermark'] = $request->boolean('show_watermark');
        }

        $couple->update($updateData);

        return redirect()->route('couple.upgrade.show', $couple)
            ->with('success', "Pengaturan paket diperbarui ke '{$newTier->name}'.");
    }
}
