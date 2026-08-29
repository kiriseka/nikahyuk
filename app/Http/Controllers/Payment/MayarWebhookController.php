<?php

namespace App\Http\Controllers\Payment;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\MayarService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class MayarWebhookController extends Controller
{
    /**
     * Handle incoming HTTP notification webhook from Mayar.
     */
    public function handle(Request $request, MayarService $mayarService): JsonResponse
    {
        $payload = $request->all();
        $event = (string) ($payload['event'] ?? '');
        $data = is_array($payload['data'] ?? null) ? $payload['data'] : $payload;

        Log::info('Mayar Webhook Received: '.$event, ['payload' => $payload]);

        // Attempt to resolve order from extraData (orderId or order_number), description, or transaction ID
        $orderId = $data['extraData']['orderId'] ?? $data['extraData']['order_id'] ?? null;
        $orderNumber = $data['extraData']['order_number'] ?? null;

        if (empty($orderNumber) && ! empty($data['description'])) {
            if (preg_match('/#([A-Z0-9\-]+)/', (string) $data['description'], $matches)) {
                $orderNumber = $matches[1];
            }
        }

        $order = null;
        if (! empty($orderId)) {
            $order = Order::find($orderId);
        }
        if (! $order && ! empty($orderNumber)) {
            $order = Order::where('order_number', $orderNumber)->first();
        }

        // Fallback search by Mayar invoice ID or transaction ID in database
        if (! $order && ! empty($data['id'])) {
            $order = Order::where('mayar_invoice_id', $data['id'])
                ->orWhere('mayar_transaction_id', $data['id'])
                ->orWhereJsonContains('payment_payload->transaction_id', $data['id'])
                ->orWhereJsonContains('payment_payload->raw_payload->id', $data['id'])
                ->orWhereJsonContains('payment_payload->raw_payload->transactionId', $data['id'])
                ->first();
        }

        if (! $order) {
            Log::warning('Mayar Webhook: Order not found for event '.$event, ['data' => $data]);

            return response()->json([
                'status' => 'success',
                'message' => 'Webhook received, but matching order not found in database',
            ], 200);
        }

        // Idempotency: If order is already paid, acknowledge without re-processing
        if ($order->isPaid()) {
            return response()->json([
                'status' => 'success',
                'message' => "Order #{$order->order_number} is already settled (Idempotent).",
            ], 200);
        }

        // Check for success/paid events
        $isPaidEvent = in_array($event, ['payment.received', 'invoice.paid', 'payment.success'], true)
            || ($data['status'] ?? null) === true
            || ($data['status'] ?? null) === 'PAID'
            || ($data['status'] ?? null) === 'paid';

        if ($isPaidEvent) {
            // Confirm status directly via Mayar API if configured
            $verified = true;
            if ($mayarService->isConfigured() && ! app()->environment('testing')) {
                $transactionId = $data['transactionId'] ?? $data['id'] ?? $order->mayar_transaction_id;
                $invoiceId = $data['invoiceId'] ?? $data['id'] ?? $order->mayar_invoice_id;

                $apiData = null;
                if ($transactionId) {
                    $apiData = $mayarService->verifyTransaction($transactionId);
                }
                if (! $apiData && $invoiceId) {
                    $apiData = $mayarService->verifyInvoice($invoiceId);
                }

                if ($apiData) {
                    $apiStatus = strtolower((string) ($apiData['status'] ?? ''));
                    $verified = in_array($apiStatus, ['paid', 'settlement', 'success', 'true', '1'], true);
                }
            }

            if ($verified) {
                $mayarService->settleOrderPayment($order, 'webhook', $payload);

                return response()->json([
                    'status' => 'success',
                    'message' => "Order #{$order->order_number} successfully marked as PAID",
                ]);
            }
        }

        $newStatus = $order->status;
        if (in_array($event, ['payment.failed', 'invoice.failed'], true) || ($data['status'] ?? null) === 'FAILED') {
            $newStatus = Order::STATUS_FAILED;
        } elseif (in_array($event, ['payment.expired', 'invoice.expired'], true) || ($data['status'] ?? null) === 'EXPIRED') {
            $newStatus = Order::STATUS_EXPIRED;
        }

        $order->update([
            'status' => $newStatus,
            'payment_payload' => array_merge(
                is_array($order->payment_payload) ? $order->payment_payload : [],
                ['webhook' => $payload]
            ),
        ]);

        return response()->json([
            'status' => 'success',
            'message' => "Order #{$order->order_number} status updated to '{$newStatus}'",
        ]);
    }
}
