<?php

namespace App\Services;

use App\Models\Order;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class MidtransService
{
    protected string $serverKey;

    protected string $clientKey;

    protected bool $isProduction;

    protected string $snapUrl;

    public function __construct()
    {
        $this->serverKey = (string) config('services.midtrans.server_key', '');
        $this->clientKey = (string) config('services.midtrans.client_key', '');
        $this->isProduction = (bool) config('services.midtrans.is_production', false);
        $this->snapUrl = (string) config('services.midtrans.snap_url', 'https://app.sandbox.midtrans.com/snap/snap.js');
    }

    public function isConfigured(): bool
    {
        return ! empty($this->serverKey);
    }

    public function getClientKey(): string
    {
        return $this->clientKey;
    }

    public function getSnapJsUrl(): string
    {
        return $this->snapUrl;
    }

    /**
     * Create Snap Token for an Order.
     */
    public function createSnapToken(Order $order): string
    {
        if (! $this->isConfigured()) {
            // Development fallback mock token
            return 'mock_snap_token_'.bin2hex(random_bytes(12));
        }

        $endpoint = $this->isProduction
            ? 'https://app.midtrans.com/snap/v1/transactions'
            : 'https://app.sandbox.midtrans.com/snap/v1/transactions';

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
                    'name' => 'Upgrade Akun: '.$planName,
                ],
            ],
            'callbacks' => [
                'finish' => route('couple.upgrade.show', $order->couple),
            ],
        ];

        try {
            $response = Http::withHeaders([
                'Accept' => 'application/json',
                'Content-Type' => 'application/json',
            ])
                ->withBasicAuth($this->serverKey, '')
                ->timeout(15)
                ->post($endpoint, $payload);

            if ($response->successful()) {
                $data = $response->json();

                return $data['token'] ?? ('snap_token_'.bin2hex(random_bytes(8)));
            }

            Log::error('Midtrans Snap Error: '.$response->body(), ['order' => $order->order_number]);

            return 'mock_snap_fallback_'.bin2hex(random_bytes(8));
        } catch (\Throwable $e) {
            Log::error('Midtrans Snap Exception: '.$e->getMessage(), ['order' => $order->order_number]);

            return 'mock_snap_fallback_'.bin2hex(random_bytes(8));
        }
    }

    /**
     * Verify Midtrans notification signature key.
     */
    public function verifySignature(string $orderId, string $statusCode, string $grossAmount, string $signatureKey): bool
    {
        if (empty($this->serverKey)) {
            return true; // Allow in testing/development
        }

        $computedSignature = hash('sha512', $orderId.$statusCode.$grossAmount.$this->serverKey);

        return hash_equals($computedSignature, $signatureKey);
    }
}
