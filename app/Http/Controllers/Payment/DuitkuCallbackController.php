<?php

namespace App\Http\Controllers\Payment;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\PlanTier;
use App\Services\CouponService;
use App\Services\DuitkuService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class DuitkuCallbackController extends Controller
{
    /**
     * Handle incoming HTTP notification/callback from Duitku Payment Gateway.
     */
    public function handle(Request $request, DuitkuService $duitkuService): JsonResponse
    {
        $merchantCode = (string) $request->input('merchantCode', '');
        $amount = (string) $request->input('amount', '');
        $merchantOrderId = (string) $request->input('merchantOrderId', '');
        $signature = (string) $request->input('signature', '');
        $resultCode = (string) $request->input('resultCode', '');
        $paymentCode = (string) $request->input('paymentCode', 'duitku');
        $reference = (string) $request->input('reference', '');

        if (empty($merchantOrderId)) {
            return response()->json(['status' => 'error', 'message' => 'Missing merchantOrderId'], 400);
        }

        // Verify HMAC-SHA256 signature
        if ($signature && ! $duitkuService->verifyCallbackSignature($merchantCode, $amount, $merchantOrderId, $signature)) {
            Log::warning('Duitku Callback: Invalid Signature', [
                'merchantOrderId' => $merchantOrderId,
                'receivedSignature' => $signature,
            ]);

            return response()->json(['status' => 'error', 'message' => 'Invalid signature'], 403);
        }

        $order = Order::where('order_number', $merchantOrderId)->first();

        if (! $order) {
            Log::warning('Duitku Callback: Order not found', ['merchantOrderId' => $merchantOrderId]);

            return response()->json(['status' => 'error', 'message' => 'Order not found'], 404);
        }

        $isPaid = ($resultCode === '00');
        $newStatus = $isPaid ? Order::STATUS_PAID : Order::STATUS_FAILED;

        $order->update([
            'status' => $newStatus,
            'reference' => $reference ?: $order->reference,
            'payment_type' => $paymentCode ?: $order->payment_type,
            'payment_payload' => $request->all(),
            'paid_at' => $isPaid ? ($order->paid_at ?? now()) : $order->paid_at,
        ]);

        if ($isPaid) {
            $couple = $order->couple;
            $targetTier = PlanTier::getFor($order->plan_tier_code);

            if ($couple && $targetTier) {
                $updateData = [
                    'plan' => $targetTier->code,
                ];

                // If upgraded to gold, default watermark setting
                if ($targetTier->code === PlanTier::CODE_GOLD && ! isset($couple->show_watermark)) {
                    $updateData['show_watermark'] = false;
                }

                $couple->update($updateData);

                Log::info("Couple #{$couple->id} successfully upgraded to '{$targetTier->name}' via Duitku Order #{$order->order_number}");
            }

            // Record coupon usage if not yet recorded
            if ($order->coupon_id && $order->coupon) {
                $alreadyRecorded = $order->coupon->usages()->where('order_id', $order->id)->exists();
                if (! $alreadyRecorded) {
                    app(CouponService::class)->recordUsage($order->coupon, $order, $order->couple, $order->user);
                }
            }
        }

        return response()->json([
            'status' => 'success',
            'message' => "Order #{$merchantOrderId} callback processed with status '{$newStatus}'",
        ]);
    }
}
