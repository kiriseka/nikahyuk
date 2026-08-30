<?php

namespace App\Http\Controllers\Couple;

use App\Http\Controllers\Controller;
use App\Models\Couple;
use App\Models\Order;
use App\Models\PlanTier;
use App\Services\CouponService;
use App\Services\DuitkuService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class UpgradeController extends Controller
{
    /**
     * Display the 4-tier pricing & plan comparison matrix, billing history, and active payment channels.
     */
    public function show(Request $request, Couple $couple, DuitkuService $duitkuService): View
    {
        // Auto-sync any recent pending orders in the background
        $pendingOrders = $couple->orders()
            ->where('status', Order::STATUS_PENDING)
            ->where('created_at', '>=', now()->subHours(24))
            ->get();

        foreach ($pendingOrders as $pendingOrder) {
            $duitkuService->syncOrderStatus($pendingOrder);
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
        $orders = $couple->orders()->latest()->take(10)->get();

        $activePaymentMethods = $duitkuService->getPaymentMethods();
        $duitkuPopUrl = $duitkuService->getPopJsUrl();
        $duitkuMerchantCode = $duitkuService->getMerchantCode();

        return view('couple.upgrade.index', compact(
            'couple',
            'tiers',
            'currentTier',
            'orders',
            'activePaymentMethods',
            'duitkuPopUrl',
            'duitkuMerchantCode'
        ));
    }

    /**
     * Get active payment methods for a specific transaction amount.
     */
    public function paymentMethods(Request $request, Couple $couple, DuitkuService $duitkuService): JsonResponse
    {
        $amount = (int) $request->input('amount', 10000);
        $methods = $duitkuService->getPaymentMethods($amount);

        return response()->json([
            'status' => 'success',
            'methods' => $methods,
            'all_catalog' => DuitkuService::allSupportedPaymentMethodsCatalog(),
        ]);
    }

    /**
     * Validate a coupon code in real-time before checkout.
     */
    public function validateCoupon(Request $request, Couple $couple, CouponService $couponService): JsonResponse
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:50'],
            'plan' => ['required', 'string', 'in:free,bronze,silver,gold'],
        ]);

        $tier = PlanTier::getFor($validated['plan']);
        if (! $tier) {
            return response()->json(['valid' => false, 'message' => 'Paket yang dipilih tidak valid.'], 422);
        }

        $result = $couponService->validateCoupon($validated['code'], $couple, $tier, $request->user());

        return response()->json($result, $result['valid'] ? 200 : 422);
    }

    /**
     * Initiate Duitku Checkout for Subscription Plan with optional Coupon Discount.
     */
    public function checkout(Request $request, Couple $couple, DuitkuService $duitkuService, CouponService $couponService): JsonResponse|RedirectResponse
    {
        $validated = $request->validate([
            'plan' => ['required', 'string', 'in:free,bronze,silver,gold'],
            'payment_method' => ['nullable', 'string', 'max:10'],
            'coupon_code' => ['nullable', 'string', 'max:50'],
            'terms_accepted' => ['required', 'accepted'],
        ], [
            'terms_accepted.accepted' => 'Anda wajib menyetujui Syarat & Ketentuan serta Kebijakan Privasi untuk melanjutkan pembayaran.',
        ]);

        $tier = PlanTier::getFor($validated['plan']);

        if (! $tier) {
            if ($request->wantsJson() || $request->ajax()) {
                return response()->json(['status' => 'error', 'message' => 'Paket yang dipilih tidak valid.'], 422);
            }

            return back()->with('error', 'Paket yang dipilih tidak valid.');
        }

        // Highest tier cannot buy other plans, and couples can only upgrade to higher tiers
        if ($couple->isHighestTier()) {
            $currentName = $couple->tierSetting()->name;
            if ($request->wantsJson() || $request->ajax()) {
                return response()->json([
                    'status' => 'error',
                    'message' => "Anda telah memiliki paket tertinggi ({$currentName}). Seluruh fitur eksklusif telah aktif dan Anda tidak dapat membeli paket lain.",
                ], 422);
            }

            return back()->with('error', "Anda telah memiliki paket tertinggi ({$currentName}).");
        }

        if (! $couple->canUpgradeTo($tier)) {
            $currentName = $couple->tierSetting()->name;
            if ($request->wantsJson() || $request->ajax()) {
                return response()->json([
                    'status' => 'error',
                    'message' => "Anda saat ini berada pada paket '{$currentName}'. Anda hanya dapat melakukan upgrade ke paket yang lebih tinggi.",
                ], 422);
            }

            return back()->with('error', "Anda saat ini berada pada paket '{$currentName}'. Anda hanya dapat melakukan upgrade ke paket yang lebih tinggi.");
        }

        // Validate Coupon if provided
        $coupon = null;
        $discountAmount = 0;
        $originalAmount = (int) $tier->price;
        $finalAmount = $originalAmount;

        if (! empty($validated['coupon_code'])) {
            $couponValidation = $couponService->validateCoupon($validated['coupon_code'], $couple, $tier, $request->user());

            if (! $couponValidation['valid']) {
                if ($request->wantsJson() || $request->ajax()) {
                    return response()->json([
                        'status' => 'error',
                        'message' => $couponValidation['message'],
                    ], 422);
                }

                return back()->with('error', $couponValidation['message']);
            }

            $coupon = $couponValidation['coupon'];
            $discountAmount = $couponValidation['discount_amount'];
            $finalAmount = $couponValidation['final_amount'];
        }

        // Case 1: 100% Free Discount or Free Tier (Rp 0) -> Instant Plan Activation!
        if ($finalAmount <= 0) {
            $order = Order::create([
                'order_number' => Order::generateOrderNumber(),
                'couple_id' => $couple->id,
                'user_id' => $request->user()?->id,
                'plan_tier_code' => $tier->code,
                'coupon_id' => $coupon?->id,
                'coupon_code' => $coupon?->code,
                'amount' => 0,
                'original_amount' => $originalAmount,
                'discount_amount' => $discountAmount,
                'status' => Order::STATUS_PAID,
                'paid_at' => now(),
                'payment_type' => $coupon ? 'coupon_100' : 'free',
            ]);

            // Elevate couple plan
            $couple->update(['plan' => $tier->code]);

            if ($coupon) {
                $couponService->recordUsage($coupon, $order, $couple, $request->user());
            }

            if ($request->wantsJson() || $request->ajax()) {
                return response()->json([
                    'status' => 'free_activated',
                    'message' => $coupon
                        ? "Kupon '{$coupon->code}' 100% aktif! Paket '{$tier->name}' berhasil diaktifkan secara instan."
                        : "Selamat! Akun Anda aktif pada paket '{$tier->name}'.",
                ]);
            }

            return redirect()->route('couple.upgrade.show', $couple)
                ->with('success', "Selamat! Akun Anda aktif pada paket '{$tier->name}'.");
        }

        // Case 2: Paid Transaction via Duitku Gateway with Discount
        $order = Order::create([
            'order_number' => Order::generateOrderNumber(),
            'couple_id' => $couple->id,
            'user_id' => $request->user()?->id,
            'plan_tier_code' => $tier->code,
            'coupon_id' => $coupon?->id,
            'coupon_code' => $coupon?->code,
            'amount' => $finalAmount,
            'original_amount' => $originalAmount,
            'discount_amount' => $discountAmount,
            'status' => Order::STATUS_PENDING,
            'payment_type' => $validated['payment_method'] ?? null,
        ]);

        // Generate Duitku transaction inquiry with discounted amount
        try {
            $transactionData = $duitkuService->createTransaction(
                $order,
                $validated['payment_method'] ?? null,
                route('couple.upgrade.show', $couple),
                route('payments.duitku.callback')
            );
        } catch (\Throwable $e) {
            $order->update(['status' => Order::STATUS_FAILED]);

            if ($request->wantsJson() || $request->ajax()) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Gagal menghubungkan ke Duitku: '.$e->getMessage(),
                ], 422);
            }

            return redirect()->route('couple.upgrade.show', $couple)
                ->with('error', 'Gagal memproses pembayaran via Duitku: '.$e->getMessage());
        }

        if ($request->wantsJson() || $request->ajax()) {
            $methodMeta = DuitkuService::allSupportedPaymentMethodsCatalog()[$transactionData['paymentMethod'] ?? ''] ?? null;

            return response()->json([
                'status' => 'success',
                'order_id' => $order->id,
                'order_number' => $order->order_number,
                'amount' => $transactionData['amount'],
                'amount_formatted' => 'Rp '.number_format($transactionData['amount'], 0, ',', '.'),
                'original_amount' => $originalAmount,
                'original_amount_formatted' => 'Rp '.number_format($originalAmount, 0, ',', '.'),
                'discount_amount' => $discountAmount,
                'discount_amount_formatted' => 'Rp '.number_format($discountAmount, 0, ',', '.'),
                'coupon_code' => $coupon?->code,
                'plan_name' => $tier->name,
                'reference' => $transactionData['reference'] ?? '',
                'va_number' => $transactionData['vaNumber'] ?? null,
                'qr_string' => $transactionData['qrString'] ?? null,
                'payment_url' => $transactionData['paymentUrl'] ?? '',
                'payment_method' => $transactionData['paymentMethod'] ?? '',
                'payment_name' => $methodMeta['name'] ?? ($transactionData['paymentMethod'] ?? 'Duitku Gateway'),
                'payment_image' => $methodMeta['icon'] ?? '',
                'expiry_formatted' => $transactionData['expiryFormatted'] ?? '',
                'expiry_timestamp' => $transactionData['expiryTimestamp'] ?? 0,
                'instructions' => $transactionData['instructions'] ?? [],
                'snap_token' => $transactionData['reference'] ?? '', // backward-compat
            ]);
        }

        return redirect()->route('couple.upgrade.show', $couple)
            ->with('success', "Order #{$order->order_number} berhasil dibuat. Silakan selesaikan pembayaran.")
            ->with('active_reference', $transactionData['reference'] ?? '')
            ->with('active_payment_url', $transactionData['paymentUrl'] ?? '');
    }

    /**
     * Show digital order invoice details.
     */
    public function showOrder(Request $request, Couple $couple, Order $order, DuitkuService $duitkuService): View|JsonResponse
    {
        if ($order->couple_id !== $couple->id) {
            abort(403, 'Akses ditolak.');
        }

        // Auto-sync status with Duitku if still pending
        if ($order->isPending()) {
            $duitkuService->syncOrderStatus($order);
            $order->refresh();
        }

        if ($request->wantsJson()) {
            return response()->json([
                'order' => $order,
                'status' => $order->status,
                'is_paid' => $order->isPaid(),
            ]);
        }

        $methodCode = (string) ($order->payment_type ?: 'I1');
        $catalog = DuitkuService::allSupportedPaymentMethodsCatalog();
        $methodMeta = $catalog[$methodCode] ?? null;
        $instructions = DuitkuService::getPaymentInstructions($methodCode, $order->va_number, (int) $order->amount);
        $expiryFormatted = $order->created_at->addDay()->translatedFormat('d F Y, H:i').' WIB';

        return view('couple.upgrade.invoice', compact('couple', 'order', 'methodMeta', 'instructions', 'expiryFormatted'));
    }

    /**
     * Synchronize live order status directly from Duitku API.
     */
    public function syncOrder(Request $request, Couple $couple, Order $order, DuitkuService $duitkuService, CouponService $couponService): JsonResponse|RedirectResponse
    {
        if ($order->couple_id !== $couple->id) {
            abort(403, 'Akses ditolak.');
        }

        $isPaid = $duitkuService->syncOrderStatus($order);
        $order->refresh();

        if ($isPaid && $order->coupon_id && $order->coupon) {
            // Ensure coupon usage record exists
            $alreadyRecorded = $order->coupon->usages()->where('order_id', $order->id)->exists();
            if (! $alreadyRecorded) {
                $couponService->recordUsage($order->coupon, $order, $couple, $order->user);
            }
        }

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'status' => 'success',
                'is_paid' => $isPaid,
                'order_status' => $order->status,
                'status_label' => $order->status_label,
                'plan' => $couple->fresh()->plan,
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
