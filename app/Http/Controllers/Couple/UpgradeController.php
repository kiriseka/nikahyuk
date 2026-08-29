<?php

namespace App\Http\Controllers\Couple;

use App\Http\Controllers\Controller;
use App\Models\Couple;
use App\Models\Coupon;
use App\Models\Order;
use App\Models\PlanTier;
use App\Services\MayarService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class UpgradeController extends Controller
{
    /**
     * Display the 4-tier pricing matrix, promo coupons, and billing history.
     */
    public function show(Request $request, Couple $couple, MayarService $mayarService): View
    {
        // Auto-sync any pending orders in the background
        $pendingOrders = $couple->orders()
            ->where('status', Order::STATUS_PENDING)
            ->where('created_at', '>=', now()->subHours(24))
            ->get();

        foreach ($pendingOrders as $pendingOrder) {
            $mayarService->syncOrderStatus($pendingOrder);
        }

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

        $currentTier = $couple->fresh()->tierSetting();
        $orders = $couple->orders()->latest()->take(20)->get();
        $pendingOrder = $couple->orders()->where('status', Order::STATUS_PENDING)->latest()->first();

        $activeCoupons = Coupon::where('is_active', true)
            ->where(function ($q): void {
                $q->whereNull('expires_at')->orWhere('expires_at', '>', now());
            })
            ->where(function ($q): void {
                $q->whereNull('usage_limit')->orWhereRaw('used_count < usage_limit');
            })
            ->take(5)
            ->get();

        $ordersList = $orders->map(function ($o) use ($couple): array {
            return [
                'id' => $o->id,
                'order_number' => $o->order_number,
                'plan_tier_code' => $o->plan_tier_code,
                'plan_name' => $o->planTier()?->name ?? ucfirst($o->plan_tier_code),
                'amount' => $o->amount,
                'amount_formatted' => $o->amount_formatted,
                'original_amount' => $o->original_amount ?? $o->amount,
                'original_amount_formatted' => $o->original_amount_formatted,
                'discount_amount' => $o->discount_amount ?? 0,
                'discount_amount_formatted' => $o->discount_amount_formatted,
                'coupon_code' => $o->coupon_code,
                'payment_type' => $o->payment_type,
                'payment_type_label' => $o->payment_type_label,
                'status' => $o->status,
                'status_label' => $o->status_label,
                'status_badge_color' => $o->status_badge_color,
                'mayar_payment_link' => $o->mayar_payment_link,
                'created_at_formatted' => $o->created_at->translatedFormat('d M Y, H:i'),
                'invoice_url' => route('couple.upgrade.order', [$couple, $o]),
                'payment_payload' => $o->payment_payload,
            ];
        })->values()->toArray();

        $pendingOrderData = $pendingOrder ? [
            'id' => $pendingOrder->id,
            'order_number' => $pendingOrder->order_number,
            'plan_tier_code' => $pendingOrder->plan_tier_code,
            'plan_name' => $pendingOrder->planTier()?->name ?? ucfirst($pendingOrder->plan_tier_code),
            'amount' => $pendingOrder->amount,
            'amount_formatted' => $pendingOrder->amount_formatted,
            'original_amount' => $pendingOrder->original_amount ?? $pendingOrder->amount,
            'original_amount_formatted' => $pendingOrder->original_amount_formatted,
            'discount_amount' => $pendingOrder->discount_amount ?? 0,
            'discount_amount_formatted' => $pendingOrder->discount_amount_formatted,
            'coupon_code' => $pendingOrder->coupon_code,
            'payment_type' => $pendingOrder->payment_type,
            'payment_type_label' => $pendingOrder->payment_type_label,
            'status' => $pendingOrder->status,
            'status_label' => $pendingOrder->status_label,
            'status_badge_color' => $pendingOrder->status_badge_color,
            'mayar_payment_link' => $pendingOrder->mayar_payment_link,
            'created_at_formatted' => $pendingOrder->created_at->translatedFormat('d M Y, H:i'),
            'invoice_url' => route('couple.upgrade.order', [$couple, $pendingOrder]),
            'payment_payload' => $pendingOrder->payment_payload,
        ] : null;

        $mayarConfigured = $mayarService->isConfigured();
        $mayarIsProduction = $mayarService->isProduction();

        return view('couple.upgrade.index', compact(
            'couple',
            'tiers',
            'currentTier',
            'activeCoupons',
            'orders',
            'ordersList',
            'pendingOrder',
            'pendingOrderData',
            'mayarConfigured',
            'mayarIsProduction'
        ));
    }

    /**
     * Validate Coupon Code via AJAX.
     */
    public function validateCoupon(Request $request, Couple $couple): JsonResponse
    {
        $validated = $request->validate([
            'coupon_code' => ['required', 'string', 'max:50'],
            'plan' => ['required', 'string', 'in:free,bronze,silver,gold'],
        ]);

        $tier = PlanTier::getFor($validated['plan']);
        if (! $tier) {
            return response()->json([
                'valid' => false,
                'message' => 'Paket yang dipilih tidak valid.',
            ], 422);
        }

        $code = strtoupper(trim($validated['coupon_code']));
        $coupon = Coupon::where('code', $code)->first();

        if (! $coupon) {
            return response()->json([
                'valid' => false,
                'message' => "Kode kupon '{$code}' tidak ditemukan atau sudah tidak berlaku.",
            ], 404);
        }

        $result = $coupon->validateFor($tier, $request->user());

        return response()->json([
            'valid' => $result['valid'],
            'coupon_code' => $coupon->code,
            'coupon_name' => $coupon->name,
            'discount_type' => $coupon->discount_type,
            'discount_value' => $coupon->discount_value,
            'discount_amount' => $result['discount_amount'],
            'discount_amount_formatted' => 'Rp '.number_format($result['discount_amount'], 0, ',', '.'),
            'final_amount' => $result['final_amount'],
            'final_amount_formatted' => 'Rp '.number_format($result['final_amount'], 0, ',', '.'),
            'base_amount' => $tier->price,
            'base_amount_formatted' => $tier->price_formatted,
            'message' => $result['message'],
        ], $result['valid'] ? 200 : 422);
    }

    /**
     * Initiate Mayar Headless Checkout for Subscription Plan.
     */
    public function checkout(Request $request, Couple $couple, MayarService $mayarService): JsonResponse|RedirectResponse
    {
        $validated = $request->validate([
            'plan' => ['required', 'string', 'in:free,bronze,silver,gold'],
            'payment_method' => ['nullable', 'string', 'in:qris,bca_va,mandiri_va,bni_va,bri_va,permata_va,cimb_va,bsi_va,other_va,gopay,shopeepay,dana,ovo,linkaja,alfamart,mayar_hosted'],
            'coupon_code' => ['nullable', 'string', 'max:50'],
            'terms_accepted' => ['required', 'accepted'],
        ], [
            'terms_accepted.accepted' => 'Anda wajib menyetujui Syarat & Ketentuan serta Kebijakan Privasi untuk melanjutkan checkout.',
        ]);

        $tier = PlanTier::getFor($validated['plan']);

        if (! $tier) {
            if ($request->wantsJson() || $request->ajax()) {
                return response()->json(['status' => 'error', 'message' => 'Paket yang dipilih tidak valid.'], 422);
            }

            return back()->with('error', 'Paket yang dipilih tidak valid.');
        }

        // Rule 1 & 2: Highest tier cannot buy other plans, and couples can only upgrade to higher tiers
        if ($couple->isHighestTier()) {
            $currentName = $couple->tierSetting()->name;
            $msg = "Anda telah memiliki paket tertinggi ({$currentName}). Seluruh fitur eksklusif telah aktif.";
            if ($request->wantsJson() || $request->ajax()) {
                return response()->json(['status' => 'error', 'message' => $msg], 422);
            }

            return back()->with('error', $msg);
        }

        if (! $couple->canUpgradeTo($tier)) {
            $currentName = $couple->tierSetting()->name;
            $msg = "Anda saat ini berada pada paket '{$currentName}'. Anda hanya dapat melakukan upgrade ke paket yang lebih tinggi.";
            if ($request->wantsJson() || $request->ajax()) {
                return response()->json(['status' => 'error', 'message' => $msg], 422);
            }

            return back()->with('error', $msg);
        }

        $basePrice = (int) $tier->price;
        $discountAmount = 0;
        $coupon = null;

        // Process coupon if supplied
        if (! empty($validated['coupon_code'])) {
            $couponCode = strtoupper(trim($validated['coupon_code']));
            $coupon = Coupon::where('code', $couponCode)->first();

            if ($coupon) {
                $couponValidation = $coupon->validateFor($tier, $request->user());
                if ($couponValidation['valid']) {
                    $discountAmount = $couponValidation['discount_amount'];
                } else {
                    if ($request->wantsJson() || $request->ajax()) {
                        return response()->json(['status' => 'error', 'message' => $couponValidation['message']], 422);
                    }

                    return back()->with('error', $couponValidation['message']);
                }
            } else {
                if ($request->wantsJson() || $request->ajax()) {
                    return response()->json(['status' => 'error', 'message' => "Kupon '{$couponCode}' tidak valid."], 422);
                }

                return back()->with('error', "Kupon '{$couponCode}' tidak valid.");
            }
        }

        $finalPrice = max(0, $basePrice - $discountAmount);

        // If final price is 0 (Free tier or 100% coupon discount), activate directly
        if ($finalPrice <= 0) {
            $couple->update(['plan' => $tier->code]);

            if ($coupon) {
                $coupon->incrementUsage();
            }

            if ($request->wantsJson() || $request->ajax()) {
                return response()->json([
                    'status' => 'free_activated',
                    'message' => "Selamat! Akun Anda aktif pada paket '{$tier->name}'.",
                ]);
            }

            return redirect()->route('couple.upgrade.show', $couple)
                ->with('success', "Selamat! Akun Anda aktif pada paket '{$tier->name}'.");
        }

        $paymentMethod = $validated['payment_method'] ?? 'qris';

        // Check if the couple already has an active pending order for the same tier, amount, and payment method
        $existingOrder = Order::where('couple_id', $couple->id)
            ->where('plan_tier_code', $tier->code)
            ->where('amount', $finalPrice)
            ->where('payment_type', $paymentMethod)
            ->where('status', Order::STATUS_PENDING)
            ->whereNotNull('payment_payload')
            ->where('created_at', '>=', now()->subHours(24))
            ->latest()
            ->first();

        if ($existingOrder && ! empty($existingOrder->payment_payload)) {
            $order = $existingOrder;
            $chargeResult = $existingOrder->payment_payload;
        } else {
            // Write pending order in database FIRST
            $order = Order::create([
                'order_number' => Order::generateOrderNumber(),
                'couple_id' => $couple->id,
                'user_id' => $request->user()?->id,
                'plan_tier_code' => $tier->code,
                'amount' => $finalPrice,
                'original_amount' => $basePrice,
                'discount_amount' => $discountAmount,
                'coupon_id' => $coupon?->id,
                'coupon_code' => $coupon?->code,
                'status' => Order::STATUS_PENDING,
                'payment_type' => $paymentMethod,
            ]);

            // Process Mayar Headless Invoice Creation
            try {
                $chargeResult = $mayarService->createInvoice($order, $paymentMethod);
            } catch (\Throwable $e) {
                $order->update(['status' => Order::STATUS_FAILED]);

                if ($request->wantsJson() || $request->ajax()) {
                    return response()->json([
                        'status' => 'error',
                        'message' => 'Gagal menghubungkan ke Mayar Gateway: '.$e->getMessage(),
                    ], 422);
                }

                return redirect()->route('couple.upgrade.show', $couple)
                    ->with('error', 'Gagal memproses pembayaran via Mayar: '.$e->getMessage());
            }
        }

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'status' => 'success',
                'order_id' => $order->id,
                'order_number' => $order->order_number,
                'amount' => $order->amount,
                'amount_formatted' => $order->amount_formatted,
                'original_amount' => $order->original_amount,
                'original_amount_formatted' => $order->original_amount_formatted,
                'discount_amount' => $order->discount_amount,
                'discount_amount_formatted' => $order->discount_amount_formatted,
                'coupon_code' => $order->coupon_code,
                'plan_name' => $tier->name,
                'charge' => $chargeResult,
                'order' => [
                    'id' => $order->id,
                    'order_number' => $order->order_number,
                    'plan_tier_code' => $order->plan_tier_code,
                    'plan_name' => $tier->name,
                    'amount' => $order->amount,
                    'amount_formatted' => $order->amount_formatted,
                    'original_amount' => $order->original_amount,
                    'original_amount_formatted' => $order->original_amount_formatted,
                    'discount_amount' => $order->discount_amount,
                    'discount_amount_formatted' => $order->discount_amount_formatted,
                    'coupon_code' => $order->coupon_code,
                    'payment_type' => $paymentMethod,
                    'payment_type_label' => $order->payment_type_label,
                    'status' => $order->status,
                    'status_label' => $order->status_label,
                    'status_badge_color' => $order->status_badge_color,
                    'mayar_payment_link' => $order->mayar_payment_link,
                    'created_at_formatted' => $order->created_at->translatedFormat('d M Y, H:i'),
                    'invoice_url' => route('couple.upgrade.order', [$couple, $order]),
                    'payment_payload' => $chargeResult,
                ],
            ]);
        }

        return redirect()->route('couple.upgrade.order', [$couple, $order])
            ->with('success', "Order #{$order->order_number} berhasil dibuat. Silakan selesaikan pembayaran.");
    }

    /**
     * Change payment method for an active pending order.
     */
    public function changePaymentMethod(Request $request, Couple $couple, Order $order, MayarService $mayarService): JsonResponse|RedirectResponse
    {
        if ($order->couple_id !== $couple->id) {
            abort(403, 'Akses ditolak.');
        }

        if (! $order->isPending()) {
            if ($request->wantsJson() || $request->ajax()) {
                return response()->json(['status' => 'error', 'message' => 'Hanya pesanan berstatus pending yang dapat diubah metodenya.'], 422);
            }

            return back()->with('error', 'Hanya pesanan berstatus pending yang dapat diubah metodenya.');
        }

        $validated = $request->validate([
            'payment_method' => ['required', 'string', 'in:qris,bca_va,mandiri_va,bni_va,bri_va,permata_va,cimb_va,bsi_va,other_va,gopay,shopeepay,dana,ovo,linkaja,alfamart,mayar_hosted'],
        ]);

        $newMethod = $validated['payment_method'];

        try {
            $chargeResult = $mayarService->changePaymentMethod($order, $newMethod);
            $order->refresh();
        } catch (\Throwable $e) {
            if ($request->wantsJson() || $request->ajax()) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Gagal mengubah metode pembayaran: '.$e->getMessage(),
                ], 422);
            }

            return back()->with('error', 'Gagal mengubah metode pembayaran: '.$e->getMessage());
        }

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'status' => 'success',
                'order_id' => $order->id,
                'order_number' => $order->order_number,
                'amount' => $order->amount,
                'amount_formatted' => $order->amount_formatted,
                'original_amount' => $order->original_amount,
                'original_amount_formatted' => $order->original_amount_formatted,
                'discount_amount' => $order->discount_amount,
                'discount_amount_formatted' => $order->discount_amount_formatted,
                'coupon_code' => $order->coupon_code,
                'plan_name' => $order->planTier()?->name ?? ucfirst($order->plan_tier_code),
                'charge' => $chargeResult,
                'order' => [
                    'id' => $order->id,
                    'order_number' => $order->order_number,
                    'plan_tier_code' => $order->plan_tier_code,
                    'plan_name' => $order->planTier()?->name ?? ucfirst($order->plan_tier_code),
                    'amount' => $order->amount,
                    'amount_formatted' => $order->amount_formatted,
                    'original_amount' => $order->original_amount,
                    'original_amount_formatted' => $order->original_amount_formatted,
                    'discount_amount' => $order->discount_amount,
                    'discount_amount_formatted' => $order->discount_amount_formatted,
                    'coupon_code' => $order->coupon_code,
                    'payment_type' => $newMethod,
                    'payment_type_label' => $order->payment_type_label,
                    'status' => $order->status,
                    'status_label' => $order->status_label,
                    'status_badge_color' => $order->status_badge_color,
                    'mayar_payment_link' => $order->mayar_payment_link,
                    'created_at_formatted' => $order->created_at->translatedFormat('d M Y, H:i'),
                    'invoice_url' => route('couple.upgrade.order', [$couple, $order]),
                    'payment_payload' => $chargeResult,
                ],
                'message' => 'Metode pembayaran berhasil diubah ke '.$order->payment_type_label,
            ]);
        }

        return redirect()->route('couple.upgrade.order', [$couple, $order])
            ->with('success', 'Metode pembayaran berhasil diubah ke '.$order->payment_type_label);
    }

    /**
     * Cancel an active pending order.
     */
    public function cancelOrder(Request $request, Couple $couple, Order $order, MayarService $mayarService): RedirectResponse|JsonResponse
    {
        if ($order->couple_id !== $couple->id) {
            abort(403, 'Akses ditolak.');
        }

        if (! $order->isPending()) {
            if ($request->wantsJson() || $request->ajax()) {
                return response()->json(['status' => 'error', 'message' => 'Hanya pesanan pending yang dapat dibatalkan.'], 422);
            }

            return back()->with('error', 'Hanya pesanan pending yang dapat dibatalkan.');
        }

        $order->update(['status' => Order::STATUS_CANCELLED]);

        if (! empty($order->mayar_invoice_id)) {
            $mayarService->closeInvoice($order->mayar_invoice_id);
        }

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json(['status' => 'success', 'message' => 'Pesanan berhasil dibatalkan.']);
        }

        return redirect()->route('couple.upgrade.show', $couple)
            ->with('info', "Pesanan #{$order->order_number} telah dibatalkan.");
    }

    /**
     * Show digital order invoice details.
     */
    public function showOrder(Request $request, Couple $couple, Order $order, MayarService $mayarService): View|JsonResponse
    {
        if ($order->couple_id !== $couple->id) {
            abort(403, 'Akses ditolak.');
        }

        // Auto-sync status with Mayar if still pending
        if ($order->isPending()) {
            $mayarService->syncOrderStatus($order);
            $order->refresh();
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
     * Synchronize live order status directly from Mayar API.
     */
    public function syncOrder(Request $request, Couple $couple, Order $order, MayarService $mayarService): JsonResponse|RedirectResponse
    {
        if ($order->couple_id !== $couple->id) {
            abort(403, 'Akses ditolak.');
        }

        $isPaid = $mayarService->syncOrderStatus($order);
        $order->refresh();

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'status' => 'success',
                'is_paid' => $isPaid,
                'order_status' => $order->status,
                'status_label' => $order->status_label,
                'plan' => $couple->fresh()->plan,
                'order' => [
                    'id' => $order->id,
                    'order_number' => $order->order_number,
                    'plan_tier_code' => $order->plan_tier_code,
                    'plan_name' => $order->planTier()?->name ?? ucfirst($order->plan_tier_code),
                    'amount' => $order->amount,
                    'amount_formatted' => $order->amount_formatted,
                    'original_amount' => $order->original_amount,
                    'original_amount_formatted' => $order->original_amount_formatted,
                    'discount_amount' => $order->discount_amount,
                    'discount_amount_formatted' => $order->discount_amount_formatted,
                    'coupon_code' => $order->coupon_code,
                    'payment_type' => $order->payment_type,
                    'payment_type_label' => $order->payment_type_label,
                    'status' => $order->status,
                    'status_label' => $order->status_label,
                    'status_badge_color' => $order->status_badge_color,
                    'mayar_payment_link' => $order->mayar_payment_link,
                    'created_at_formatted' => $order->created_at->translatedFormat('d M Y, H:i'),
                    'invoice_url' => route('couple.upgrade.order', [$couple, $order]),
                    'payment_payload' => $order->payment_payload,
                ],
                'charge' => $order->payment_payload,
                'message' => $isPaid
                    ? 'Pembayaran berhasil diverifikasi! Paket akun Anda telah aktif.'
                    : "Status pembayaran saat ini: {$order->status_label}.",
            ]);
        }

        if ($isPaid) {
            return redirect()->route('couple.upgrade.order', [$couple, $order])
                ->with('success', 'Pembayaran berhasil diverifikasi! Paket akun Anda telah aktif.');
        }

        return redirect()->route('couple.upgrade.order', [$couple, $order])
            ->with('info', "Status pembayaran terkini: {$order->status_label}.");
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

        $updateData = [];

        // If attempting to change plan directly
        if ($validated['plan'] !== $couple->plan) {
            if ($couple->isHighestTier() || ! $couple->canUpgradeTo($newTier)) {
                return back()->with('error', 'Anda hanya dapat melakukan upgrade ke paket yang lebih tinggi.');
            }
            $updateData['plan'] = $validated['plan'];
        }

        if ($couple->canRemoveWatermark() && $request->has('show_watermark')) {
            $updateData['show_watermark'] = $request->boolean('show_watermark');
        }

        if (! empty($updateData)) {
            $couple->update($updateData);
        }

        return redirect()->route('couple.upgrade.show', $couple)
            ->with('success', 'Pengaturan paket berhasil diperbarui.');
    }
}
