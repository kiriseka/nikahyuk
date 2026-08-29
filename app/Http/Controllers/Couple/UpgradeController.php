<?php

namespace App\Http\Controllers\Couple;

use App\Http\Controllers\Controller;
use App\Models\Couple;
use App\Models\Order;
use App\Models\PlanTier;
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
     * Initiate Duitku Checkout for Subscription Plan.
     */
    public function checkout(Request $request, Couple $couple, DuitkuService $duitkuService): JsonResponse|RedirectResponse
    {
        $validated = $request->validate([
            'plan' => ['required', 'string', 'in:free,bronze,silver,gold'],
            'payment_method' => ['nullable', 'string', 'max:10'],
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

        // Rule 1 & 2: Highest tier cannot buy other plans, and couples can only upgrade to higher tiers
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

        // If tier is Free (Rp 0), activate directly
        if ($tier->price <= 0) {
            $couple->update(['plan' => $tier->code]);

            if ($request->wantsJson() || $request->ajax()) {
                return response()->json([
                    'status' => 'free_activated',
                    'message' => "Selamat! Akun Anda aktif pada paket '{$tier->name}'.",
                ]);
            }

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
            'payment_type' => $validated['payment_method'] ?? null,
        ]);

        // Generate Duitku transaction inquiry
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
    public function syncOrder(Request $request, Couple $couple, Order $order, DuitkuService $duitkuService): JsonResponse|RedirectResponse
    {
        if ($order->couple_id !== $couple->id) {
            abort(403, 'Akses ditolak.');
        }

        $isPaid = $duitkuService->syncOrderStatus($order);
        $order->refresh();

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
