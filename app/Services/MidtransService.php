<?php

namespace App\Services;

use App\Models\Order;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use RuntimeException;

class MidtransService
{
    protected string $serverKey;

    protected string $clientKey;

    protected bool $isProduction;

    public function __construct()
    {
        $this->serverKey = trim((string) config('services.midtrans.server_key', ''));
        $this->clientKey = trim((string) config('services.midtrans.client_key', ''));
        $this->isProduction = (bool) config('services.midtrans.is_production', false);
    }

    public function isConfigured(): bool
    {
        return ! empty($this->serverKey);
    }

    public function isProduction(): bool
    {
        return $this->isProduction;
    }

    public function getClientKey(): string
    {
        return $this->clientKey;
    }

    public function getSnapJsUrl(): string
    {
        return $this->isProduction
            ? 'https://app.midtrans.com/snap/snap.js'
            : 'https://app.sandbox.midtrans.com/snap/snap.js';
    }

    /**
     * Create Snap Token for an Order with automatic endpoint fallback resilience.
     *
     * @throws RuntimeException
     */
    public function createSnapToken(Order $order): string
    {
        if (app()->environment('testing') || ! $this->isConfigured()) {
            return 'mock_snap_token_'.bin2hex(random_bytes(12));
        }

        $primaryEndpoint = $this->isProduction
            ? 'https://app.midtrans.com/snap/v1/transactions'
            : 'https://app.sandbox.midtrans.com/snap/v1/transactions';

        $fallbackEndpoint = $this->isProduction
            ? 'https://app.sandbox.midtrans.com/snap/v1/transactions'
            : 'https://app.midtrans.com/snap/v1/transactions';

        $planTier = $order->planTier();
        $planName = $planTier ? $planTier->name : ucfirst($order->plan_tier_code);

        $payload = [
            'transaction_details' => [
                'order_id' => $order->order_number,
                'gross_amount' => (int) $order->amount,
            ],
            'customer_details' => [
                'first_name' => $order->couple->bride_name ?: 'Pengantin',
                'last_name' => $order->couple->groom_name ? '& '.$order->couple->groom_name : '',
                'email' => $order->user?->email ?: 'couple@temanhidup.id',
            ],
            'item_details' => [
                [
                    'id' => $order->plan_tier_code,
                    'price' => (int) $order->amount,
                    'quantity' => 1,
                    'name' => 'Upgrade: '.$planName,
                ],
            ],
            'callbacks' => [
                'finish' => route('couple.upgrade.show', $order->couple),
            ],
        ];

        try {
            // 1. Try Primary Endpoint
            $response = Http::withHeaders([
                'Accept' => 'application/json',
                'Content-Type' => 'application/json',
            ])
                ->withBasicAuth($this->serverKey, '')
                ->timeout(15)
                ->post($primaryEndpoint, $payload);

            if ($response->successful()) {
                $data = $response->json();
                if (! empty($data['token'])) {
                    return $data['token'];
                }
            }

            // 2. If 401 Unauthorized, automatically try alternative endpoint (Sandbox vs Production resilience)
            if ($response->status() === 401) {
                $fallbackResponse = Http::withHeaders([
                    'Accept' => 'application/json',
                    'Content-Type' => 'application/json',
                ])
                    ->withBasicAuth($this->serverKey, '')
                    ->timeout(15)
                    ->post($fallbackEndpoint, $payload);

                if ($fallbackResponse->successful()) {
                    $fallbackData = $fallbackResponse->json();
                    if (! empty($fallbackData['token'])) {
                        // Switch mode dynamically
                        $this->isProduction = ! $this->isProduction;

                        return $fallbackData['token'];
                    }
                }
            }

            $errorBody = $response->json();
            $errorMessage = isset($errorBody['error_messages']) && is_array($errorBody['error_messages'])
                ? implode(', ', $errorBody['error_messages'])
                : ($response->body() ?: 'Gagal menghubungi server Midtrans.');

            Log::error('Midtrans Snap Error: '.$errorMessage, [
                'order' => $order->order_number,
                'status' => $response->status(),
                'endpoint' => $primaryEndpoint,
            ]);

            throw new RuntimeException($errorMessage);
        } catch (\Throwable $e) {
            if ($e instanceof RuntimeException) {
                throw $e;
            }

            Log::error('Midtrans Snap Exception: '.$e->getMessage(), ['order' => $order->order_number]);
            throw new RuntimeException('Terjadi kendala koneksi ke Midtrans: '.$e->getMessage());
        }
    }

    /**
     * Fetch live transaction status from Midtrans API.
     */
    public function fetchTransactionStatus(string $orderNumber): ?array
    {
        if (empty($this->serverKey)) {
            return null;
        }

        $primaryUrl = $this->isProduction
            ? "https://api.midtrans.com/v2/{$orderNumber}/status"
            : "https://api.sandbox.midtrans.com/v2/{$orderNumber}/status";

        $fallbackUrl = $this->isProduction
            ? "https://api.sandbox.midtrans.com/v2/{$orderNumber}/status"
            : "https://api.midtrans.com/v2/{$orderNumber}/status";

        try {
            $response = Http::withHeaders(['Accept' => 'application/json'])
                ->withBasicAuth($this->serverKey, '')
                ->timeout(10)
                ->get($primaryUrl);

            if ($response->successful()) {
                return $response->json();
            }

            if ($response->status() === 401 || $response->status() === 404) {
                $fallbackResponse = Http::withHeaders(['Accept' => 'application/json'])
                    ->withBasicAuth($this->serverKey, '')
                    ->timeout(10)
                    ->get($fallbackUrl);

                if ($fallbackResponse->successful()) {
                    return $fallbackResponse->json();
                }
            }

            return null;
        } catch (\Throwable $e) {
            Log::warning("Midtrans fetchTransactionStatus failed for {$orderNumber}: ".$e->getMessage());

            return null;
        }
    }

    /**
     * Synchronize live order payment status from Midtrans and upgrade couple if settled.
     */
    public function syncOrderStatus(Order $order): bool
    {
        // Don't resync already paid orders unless needed
        if ($order->isPaid()) {
            return true;
        }

        $data = $this->fetchTransactionStatus($order->order_number);

        if (! $data) {
            return false;
        }

        $transactionStatus = $data['transaction_status'] ?? '';
        $fraudStatus = $data['fraud_status'] ?? 'accept';
        $paymentType = $data['payment_type'] ?? $order->payment_type;

        $isPaid = in_array($transactionStatus, ['settlement', 'capture']) && $fraudStatus === 'accept';

        if ($isPaid) {
            $order->update([
                'status' => Order::STATUS_PAID,
                'payment_type' => $paymentType,
                'paid_at' => now(),
                'payment_response' => $data,
            ]);

            // Automatically upgrade couple plan tier
            $order->couple->update([
                'plan' => $order->plan_tier_code,
            ]);

            $planTier = $order->planTier();
            $planName = $planTier ? $planTier->name : ucfirst($order->plan_tier_code);
            Log::info("Couple #{$order->couple_id} successfully upgraded to '{$planName}' via live status sync for Order #{$order->order_number}");

            return true;
        }

        if (in_array($transactionStatus, ['deny', 'cancel', 'expire'])) {
            $order->update([
                'status' => Order::STATUS_FAILED,
                'payment_response' => $data,
            ]);
        }

        return false;
    }

    /**
     * Verify Midtrans notification signature key.
     */
    public function verifySignature(string $orderId, string $statusCode, string $grossAmount, string $signatureKey): bool
    {
        if (empty($this->serverKey)) {
            return true;
        }

        $computedSignature = hash('sha512', $orderId.$statusCode.$grossAmount.$this->serverKey);

        return hash_equals($computedSignature, $signatureKey);
    }
}
