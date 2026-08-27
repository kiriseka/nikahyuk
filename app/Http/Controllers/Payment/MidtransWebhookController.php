<?php

namespace App\Http\Controllers\Payment;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\PlanTier;
use App\Services\MidtransService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class MidtransWebhookController extends Controller
{
    /**
     * Handle incoming HTTP notification from Midtrans.
     */
    public function handle(Request $request, MidtransService $midtransService): JsonResponse
    {
        $payload = $request->all();

        $orderNumber = (string) ($payload['order_id'] ?? '');
        $statusCode = (string) ($payload['status_code'] ?? '');
        $grossAmount = (string) ($payload['gross_amount'] ?? '');
        $signatureKey = (string) ($payload['signature_key'] ?? '');
        $transactionStatus = (string) ($payload['transaction_status'] ?? '');
        $fraudStatus = (string) ($payload['fraud_status'] ?? '');
        $paymentType = (string) ($payload['payment_type'] ?? 'midtrans');

        if (empty($orderNumber)) {
            return response()->json(['status' => 'error', 'message' => 'Missing order_id'], 400);
        }

        // Verify signature
        if ($signatureKey && ! $midtransService->verifySignature($orderNumber, $statusCode, $grossAmount, $signatureKey)) {
            Log::warning('Midtrans Webhook: Invalid Signature', ['order_id' => $orderNumber]);

            return response()->json(['status' => 'error', 'message' => 'Invalid signature'], 403);
        }

        $order = Order::where('order_number', $orderNumber)->first();

        if (! $order) {
            Log::warning('Midtrans Webhook: Order not found', ['order_id' => $orderNumber]);

            return response()->json(['status' => 'error', 'message' => 'Order not found'], 404);
        }

        $newStatus = $order->status;
        $isPaid = false;

        if ($transactionStatus === 'capture') {
            if ($fraudStatus === 'challenge') {
                $newStatus = Order::STATUS_PENDING;
            } elseif ($fraudStatus === 'accept') {
                $newStatus = Order::STATUS_PAID;
                $isPaid = true;
            }
        } elseif ($transactionStatus === 'settlement') {
            $newStatus = Order::STATUS_PAID;
            $isPaid = true;
        } elseif ($transactionStatus === 'pending') {
            $newStatus = Order::STATUS_PENDING;
        } elseif (in_array($transactionStatus, ['deny', 'cancel'])) {
            $newStatus = Order::STATUS_FAILED;
        } elseif ($transactionStatus === 'expire') {
            $newStatus = Order::STATUS_EXPIRED;
        }

        $order->update([
            'status' => $newStatus,
            'payment_type' => $paymentType,
            'payment_payload' => $payload,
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

                Log::info("Couple #{$couple->id} successfully upgraded to '{$targetTier->name}' via Order #{$order->order_number}");
            }
        }

        return response()->json([
            'status' => 'success',
            'message' => "Order #{$orderNumber} status updated to '{$newStatus}'",
        ]);
    }
}
