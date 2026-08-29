<?php

namespace App\Services;

use App\Models\Order;
use App\Models\PlanTier;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use RuntimeException;

class MayarService
{
    protected string $apiKey;

    protected string $apiUrl;

    protected bool $isProduction;

    public function __construct()
    {
        $this->apiKey = trim((string) config('services.mayar.api_key', ''));
        $this->apiUrl = rtrim((string) config('services.mayar.api_url', 'https://api.mayar.club/hl/v2'), '/');
        $this->isProduction = (bool) config('services.mayar.is_production', false);
    }

    public function isConfigured(): bool
    {
        return ! empty($this->apiKey);
    }

    public function isProduction(): bool
    {
        return $this->isProduction;
    }

    public function getApiUrl(): string
    {
        return $this->apiUrl;
    }

    /**
     * Map internal payment method code to Mayar payment channel syntax.
     */
    public function mapPaymentMethodToMayarChannel(string $method): ?string
    {
        return match (strtolower($method)) {
            'qris' => 'qris',
            'bca_va' => 'va/bca',
            'mandiri_va' => 'va/mandiri',
            'bni_va' => 'va/bni',
            'bri_va' => 'va/bri',
            'permata_va' => 'va/permata',
            'cimb_va' => 'va/cimb',
            'bsi_va' => 'va/bsi',
            'other_va' => 'va/other',
            'gopay' => 'ewallet/gopay',
            'shopeepay' => 'ewallet/shopeepay',
            'dana' => 'ewallet/dana',
            'ovo' => 'ewallet/ovo',
            'linkaja' => 'ewallet/linkaja',
            'alfamart' => 'outlet/alfamart',
            'mayar_hosted' => null,
            default => null,
        };
    }

    /**
     * Create Invoice on Mayar via POST /hl/v2/invoices/create.
     *
     * @throws RuntimeException
     */
    public function createInvoice(Order $order, ?string $paymentMethod = null): array
    {
        $planTier = $order->planTier();
        $planName = $planTier ? $planTier->name : ucfirst($order->plan_tier_code);
        $method = $paymentMethod ?: ($order->payment_type ?: 'qris');

        if (app()->environment('testing') || ! $this->isConfigured()) {
            $mockData = $this->mockChargeResponse($order, $method, $planName);
            $order->update([
                'mayar_invoice_id' => $mockData['mayar_invoice_id'] ?? null,
                'mayar_transaction_id' => $mockData['mayar_transaction_id'] ?? null,
                'mayar_payment_link' => $mockData['payment_url'] ?? null,
                'payment_payload' => $mockData,
            ]);

            return $mockData;
        }

        $couple = $order->couple;
        $customerName = trim(($couple?->bride_name ?: 'Pengantin').' & '.($couple?->groom_name ?: 'Pasangan'));
        $customerEmail = $order->user?->email ?: 'couple@temanhidup.id';
        $customerMobile = '081234567890';
        $mayarChannel = $this->mapPaymentMethodToMayarChannel($method);

        $items = [
            [
                'description' => 'Upgrade Paket '.$planName.($order->discount_amount > 0 ? ' (Kupon: '.$order->coupon_code.')' : ''),
                'quantity' => 1,
                'rate' => (int) $order->amount,
            ],
        ];

        // All extraData values must be non-empty strings
        $extraData = [
            'orderId' => (string) $order->id,
            'order_number' => (string) $order->order_number,
            'couple_id' => (string) $order->couple_id,
            'plan_tier_code' => (string) $order->plan_tier_code,
        ];

        if (! empty($order->coupon_code)) {
            $extraData['coupon_code'] = (string) $order->coupon_code;
        }

        $extraData = array_filter($extraData, fn ($val): bool => is_string($val) && trim($val) !== '');

        $payload = [
            'name' => $customerName,
            'email' => $customerEmail,
            'mobile' => $customerMobile,
            'description' => 'Upgrade Paket TemanHidup: '.$planName.' (#'.$order->order_number.')',
            'amount' => (int) $order->amount,
            'expiredAt' => now()->addDay()->toISOString(),
            'items' => $items,
            'extraData' => $extraData,
        ];

        if ($mayarChannel) {
            $payload['paymentMethod'] = $mayarChannel;
        }

        $endpoint = "{$this->getBaseHost()}/hl/v2/invoices/create";

        try {
            $response = Http::withHeaders([
                'Authorization' => 'Bearer '.$this->apiKey,
                'Accept' => 'application/json',
                'Content-Type' => 'application/json',
            ])
                ->connectTimeout(5)
                ->timeout(15)
                ->post($endpoint, $payload);

            if ($response->successful()) {
                $body = $response->json();
                $data = $body['data'] ?? $body;
                $normalized = $this->normalizeChargeData($order, $method, $data);

                $order->update([
                    'mayar_invoice_id' => $normalized['mayar_invoice_id'] ?? null,
                    'mayar_transaction_id' => $normalized['mayar_transaction_id'] ?? null,
                    'mayar_payment_link' => $normalized['payment_url'] ?? null,
                    'payment_payload' => $normalized,
                ]);

                return $normalized;
            }

            $status = $response->status();
            $body = $response->json() ?: [];
            $rawMsg = $body['messages'] ?? $body['message'] ?? $response->body();

            // If specific payment channel is rejected (400), retry without channel constraint
            if ($status === 400 && isset($payload['paymentMethod'])) {
                unset($payload['paymentMethod']);
                $retryResponse = Http::withHeaders([
                    'Authorization' => 'Bearer '.$this->apiKey,
                    'Accept' => 'application/json',
                    'Content-Type' => 'application/json',
                ])
                    ->connectTimeout(5)
                    ->timeout(15)
                    ->post($endpoint, $payload);

                if ($retryResponse->successful()) {
                    $retryBody = $retryResponse->json();
                    $retryData = $retryBody['data'] ?? $retryBody;
                    $normalized = $this->normalizeChargeData($order, $method, $retryData);

                    $order->update([
                        'mayar_invoice_id' => $normalized['mayar_invoice_id'] ?? null,
                        'mayar_transaction_id' => $normalized['mayar_transaction_id'] ?? null,
                        'mayar_payment_link' => $normalized['payment_url'] ?? null,
                        'payment_payload' => $normalized,
                    ]);

                    return $normalized;
                }

                $body = $retryResponse->json() ?: [];
                $rawMsg = $retryBody['messages'] ?? $retryBody['message'] ?? $retryResponse->body();
                $status = $retryResponse->status();
            }

            // If Mayar returns 429 (Duplicate email+amount throttle), retry with order-scoped email alias
            if ($status === 429) {
                $emailParts = explode('@', $customerEmail);
                $scopedEmail = ($emailParts[0] ?? 'couple').'+'.strtolower(substr($order->order_number, -5)).'@'.($emailParts[1] ?? 'temanhidup.id');

                $scopedPayload = $payload;
                $scopedPayload['email'] = $scopedEmail;
                unset($scopedPayload['paymentMethod']); // Use general checkout so Mayar renders all merchant-enabled channels

                $retry429Response = Http::withHeaders([
                    'Authorization' => 'Bearer '.$this->apiKey,
                    'Accept' => 'application/json',
                    'Content-Type' => 'application/json',
                ])
                    ->connectTimeout(5)
                    ->timeout(15)
                    ->post($endpoint, $scopedPayload);

                if ($retry429Response->successful()) {
                    $retry429Body = $retry429Response->json();
                    $retry429Data = $retry429Body['data'] ?? $retry429Body;
                    $normalized = $this->normalizeChargeData($order, $method, $retry429Data);

                    $order->update([
                        'mayar_invoice_id' => $normalized['mayar_invoice_id'] ?? null,
                        'mayar_transaction_id' => $normalized['mayar_transaction_id'] ?? null,
                        'mayar_payment_link' => $normalized['payment_url'] ?? null,
                        'payment_payload' => $normalized,
                    ]);

                    return $normalized;
                }

                $body = $retry429Response->json() ?: [];
                $rawMsg = $body['messages'] ?? $body['message'] ?? $retry429Response->body();
                $status = $retry429Response->status();
            }

            Log::warning("Mayar API error at {$endpoint} (HTTP {$status}): ".$rawMsg);

            if ($this->isProduction) {
                throw new RuntimeException($rawMsg);
            }

            $fallback = $this->fallbackChargeData($order, $method, $body, 'Mayar API: '.$rawMsg);
            $order->update([
                'mayar_invoice_id' => $fallback['mayar_invoice_id'] ?? null,
                'mayar_transaction_id' => $fallback['mayar_transaction_id'] ?? null,
                'mayar_payment_link' => $fallback['payment_url'] ?? null,
                'payment_payload' => $fallback,
            ]);

            return $fallback;
        } catch (\Throwable $e) {
            $errMsg = $e instanceof RuntimeException ? $e->getMessage() : 'Gagal menghubungi server Mayar ('.$e->getMessage().').';
            Log::error('Mayar Create Invoice Exception: '.$errMsg, ['order' => $order->order_number]);

            if ($this->isProduction) {
                throw new RuntimeException($errMsg);
            }

            $fallback = $this->fallbackChargeData($order, $method, [], 'Mayar Connection: '.$errMsg);
            $order->update([
                'mayar_invoice_id' => $fallback['mayar_invoice_id'] ?? null,
                'mayar_transaction_id' => $fallback['mayar_transaction_id'] ?? null,
                'mayar_payment_link' => $fallback['payment_url'] ?? null,
                'payment_payload' => $fallback,
            ]);

            return $fallback;
        }
    }

    /**
     * Charge an Order using Mayar REST API.
     *
     * @throws RuntimeException
     */
    public function charge(Order $order, string $paymentMethod): array
    {
        return $this->createInvoice($order, $paymentMethod);
    }

    /**
     * Change payment method for an active pending order.
     */
    public function changePaymentMethod(Order $order, string $newMethod): array
    {
        if (! $order->isPending()) {
            throw new RuntimeException('Hanya pesanan berstatus pending yang dapat diubah metodenya.');
        }

        // Close prior Mayar remote invoice if present
        if (! empty($order->mayar_invoice_id)) {
            $this->closeInvoice($order->mayar_invoice_id);
        }

        $order->update([
            'order_number' => Order::generateOrderNumber(),
            'payment_type' => $newMethod,
        ]);

        return $this->createInvoice($order, $newMethod);
    }

    /**
     * Verify Transaction status via GET /hl/v2/transactions/{id}.
     */
    public function verifyTransaction(string $transactionId): ?array
    {
        if (empty($transactionId) || ! $this->isConfigured()) {
            return null;
        }

        $baseHost = $this->getBaseHost();
        $urls = [
            "{$baseHost}/hl/v2/transactions/{$transactionId}",
            "https://api.mayar.id/hl/v2/transactions/{$transactionId}",
            "https://api.mayar.io/hl/v2/transactions/{$transactionId}",
        ];

        foreach ($urls as $url) {
            try {
                $response = Http::withHeaders([
                    'Authorization' => 'Bearer '.$this->apiKey,
                    'Accept' => 'application/json',
                ])->timeout(10)->get($url);

                if ($response->successful()) {
                    $body = $response->json();

                    return $body['data'] ?? $body;
                }
            } catch (\Throwable $e) {
                Log::warning("Mayar verifyTransaction error at {$url}: ".$e->getMessage());
            }
        }

        return null;
    }

    /**
     * Verify Invoice status via GET /hl/v2/invoices/{id}.
     */
    public function verifyInvoice(string $invoiceId): ?array
    {
        if (empty($invoiceId) || ! $this->isConfigured()) {
            return null;
        }

        $baseHost = $this->getBaseHost();
        $urls = [
            "{$baseHost}/hl/v2/invoices/{$invoiceId}",
            "https://api.mayar.id/hl/v2/invoices/{$invoiceId}",
            "https://api.mayar.io/hl/v2/invoices/{$invoiceId}",
        ];

        foreach ($urls as $url) {
            try {
                $response = Http::withHeaders([
                    'Authorization' => 'Bearer '.$this->apiKey,
                    'Accept' => 'application/json',
                ])->timeout(10)->get($url);

                if ($response->successful()) {
                    $body = $response->json();

                    return $body['data'] ?? $body;
                }
            } catch (\Throwable $e) {
                Log::warning("Mayar verifyInvoice error at {$url}: ".$e->getMessage());
            }
        }

        return null;
    }

    /**
     * Close an unpaid/open invoice on Mayar via GET /hl/v1/invoice/close/{id}.
     */
    public function closeInvoice(string $invoiceId): bool
    {
        if (empty($invoiceId) || ! $this->isConfigured()) {
            return false;
        }

        $baseHost = $this->getBaseHost();
        $urls = [
            "{$baseHost}/hl/v1/invoice/close/{$invoiceId}",
            "https://api.mayar.id/hl/v1/invoice/close/{$invoiceId}",
            "https://api.mayar.io/hl/v1/invoice/close/{$invoiceId}",
        ];

        foreach ($urls as $url) {
            try {
                $response = Http::withHeaders([
                    'Authorization' => 'Bearer '.$this->apiKey,
                    'Accept' => 'application/json',
                ])->timeout(10)->get($url);

                if ($response->successful()) {
                    return true;
                }
            } catch (\Throwable $e) {
                Log::warning("Mayar closeInvoice error at {$url}: ".$e->getMessage());
            }
        }

        return false;
    }

    /**
     * Centralized Idempotent Fulfillment / Settlement for Orders.
     */
    public function settleOrderPayment(Order $order, string $source = 'unknown', ?array $payload = null): bool
    {
        if ($order->isPaid()) {
            return true;
        }

        $couple = $order->couple;
        $targetTier = PlanTier::getFor($order->plan_tier_code);

        $order->update([
            'status' => Order::STATUS_PAID,
            'paid_at' => $order->paid_at ?? now(),
            'payment_payload' => array_merge(
                is_array($order->payment_payload) ? $order->payment_payload : [],
                ['settlement' => ['source' => $source, 'settled_at' => now()->toISOString()]],
                $payload ? ['settlement_payload' => $payload] : []
            ),
        ]);

        // Increment coupon usage if used
        if ($order->coupon_id && $order->coupon) {
            $order->coupon->incrementUsage();
        }

        if ($couple && $targetTier) {
            $updateData = [
                'plan' => $targetTier->code,
            ];

            if ($targetTier->code === PlanTier::CODE_GOLD && ! isset($couple->show_watermark)) {
                $updateData['show_watermark'] = false;
            }

            $couple->update($updateData);

            Log::info("Couple #{$couple->id} successfully upgraded to '{$targetTier->name}' via Mayar Order #{$order->order_number} (Source: {$source})");
        }

        return true;
    }

    /**
     * Synchronize live order status with Mayar API.
     */
    public function syncOrderStatus(Order $order): bool
    {
        if ($order->isPaid()) {
            return true;
        }

        if (! $this->isConfigured() || app()->environment('testing')) {
            return false;
        }

        $transactionId = $order->mayar_transaction_id;
        $invoiceId = $order->mayar_invoice_id;

        $payload = is_array($order->payment_payload) ? $order->payment_payload : [];
        if (! $transactionId) {
            $transactionId = $payload['transaction_id'] ?? $payload['raw_payload']['transactionId'] ?? null;
        }
        if (! $invoiceId) {
            $invoiceId = $payload['raw_payload']['id'] ?? null;
        }

        $data = null;
        if ($transactionId) {
            $data = $this->verifyTransaction($transactionId);
        }
        if (! $data && $invoiceId) {
            $data = $this->verifyInvoice($invoiceId);
        }

        if (! empty($data)) {
            $status = strtolower((string) ($data['status'] ?? ''));

            if (in_array($status, ['paid', 'settlement', 'success', 'true', '1'], true)) {
                return $this->settleOrderPayment($order, 'sync', $data);
            }

            if (in_array($status, ['failed', 'cancel', 'cancelled', 'deny'], true)) {
                $order->update(['status' => Order::STATUS_FAILED]);
            } elseif (in_array($status, ['expired', 'expire'], true)) {
                $order->update(['status' => Order::STATUS_EXPIRED]);
            }

            return false;
        }

        return false;
    }

    /**
     * Get base host URL from configured API URL.
     */
    protected function getBaseHost(): string
    {
        $parsed = parse_url($this->apiUrl);
        $scheme = $parsed['scheme'] ?? 'https';
        $host = $parsed['host'] ?? ($this->isProduction ? 'api.mayar.id' : 'api.mayar.io');
        $port = isset($parsed['port']) ? ':'.$parsed['port'] : '';

        return "{$scheme}://{$host}{$port}";
    }

    /**
     * Normalize Mayar API response into standard in-app structure.
     */
    protected function normalizeChargeData(Order $order, string $paymentMethod, array $data): array
    {
        $paymentUrl = $data['link'] ?? $data['paymentUrl'] ?? $data['url'] ?? null;
        $invoiceId = $data['id'] ?? null;
        $transactionId = $data['transactionId'] ?? $data['id'] ?? null;
        $qrUrl = $data['qrUrl'] ?? $data['qr_url'] ?? null;
        $qrString = $data['qrString'] ?? $data['qr_string'] ?? null;
        $vaNumber = $data['vaNumber'] ?? $data['va_number'] ?? null;
        $bankName = $data['bank'] ?? null;

        // Generate dynamic QR if not explicitly provided but QRIS method selected
        if (in_array($paymentMethod, ['qris', 'gopay', 'shopeepay'], true) && empty($qrUrl)) {
            $qrDataString = $qrString ?: ($paymentUrl ?: 'TEMANHIDUP-MAYAR-'.$order->order_number);
            $qrUrl = 'https://api.qrserver.com/v1/create-qr-code/?size=300x300&data='.urlencode($qrDataString);
        }

        // Assign bank name if VA
        if (str_contains($paymentMethod, '_va') && empty($bankName)) {
            $bankName = strtoupper(str_replace('_va', '', $paymentMethod));
        }

        return [
            'mode' => 'in_app',
            'gateway' => 'mayar',
            'order_id' => $order->id,
            'order_number' => $order->order_number,
            'payment_method' => $paymentMethod,
            'payment_type' => $paymentMethod,
            'mayar_invoice_id' => $invoiceId,
            'mayar_transaction_id' => $transactionId,
            'transaction_id' => $transactionId,
            'transaction_status' => 'pending',
            'amount' => $order->amount,
            'amount_formatted' => $order->amount_formatted,
            'original_amount' => $order->original_amount ?? $order->amount,
            'discount_amount' => $order->discount_amount ?? 0,
            'coupon_code' => $order->coupon_code,
            'payment_url' => $paymentUrl,
            'qr_url' => $qrUrl,
            'qr_string' => $qrString,
            'deeplink_url' => $paymentUrl,
            'va_number' => $vaNumber,
            'bank_name' => $bankName,
            'expiry_time' => $data['expiredAt'] ?? now()->addDay()->format('Y-m-d H:i:s'),
            'instructions' => $this->getPaymentInstructions($paymentMethod, $vaNumber),
            'raw_payload' => $data,
        ];
    }

    /**
     * Fallback in-app charge generator for sandbox / offline mode.
     */
    protected function fallbackChargeData(Order $order, string $paymentMethod, array $rawResponse = [], string $statusNote = ''): array
    {
        $bankCode = strtoupper(str_replace('_va', '', $paymentMethod));
        $seedNumber = substr(preg_replace('/[^0-9]/', '', md5($order->order_number)), 0, 8);

        $vaNumber = match ($paymentMethod) {
            'bca_va' => '8801'.$seedNumber,
            'bni_va' => '8808'.$seedNumber,
            'bri_va' => '8802'.$seedNumber,
            'permata_va' => '8778'.$seedNumber,
            'cimb_va' => '8809'.$seedNumber,
            'bsi_va' => '8807'.$seedNumber,
            'other_va' => '8808'.$seedNumber,
            default => str_contains($paymentMethod, '_va') ? ('8801'.$seedNumber) : null,
        };

        $qrString = '00020101021226590014ID.LINKAJA.WWW01189360091100223004070215'.substr(md5($order->order_number), 0, 16);
        $qrUrl = 'https://api.qrserver.com/v1/create-qr-code/?size=300x300&data='.urlencode($qrString);
        $mockInvoiceId = 'inv_'.strtolower(bin2hex(random_bytes(6)));
        $mockTrxId = 'trx_'.strtolower(bin2hex(random_bytes(6)));

        return [
            'mode' => 'in_app',
            'gateway' => 'mayar',
            'order_id' => $order->id,
            'order_number' => $order->order_number,
            'payment_method' => $paymentMethod,
            'payment_type' => $paymentMethod,
            'mayar_invoice_id' => $mockInvoiceId,
            'mayar_transaction_id' => $mockTrxId,
            'transaction_id' => $mockTrxId,
            'transaction_status' => 'pending',
            'amount' => $order->amount,
            'amount_formatted' => $order->amount_formatted,
            'original_amount' => $order->original_amount ?? $order->amount,
            'discount_amount' => $order->discount_amount ?? 0,
            'coupon_code' => $order->coupon_code,
            'payment_url' => 'https://sandbox.mayar.club/pay/'.$order->order_number,
            'qr_url' => in_array($paymentMethod, ['qris', 'gopay', 'shopeepay'], true) ? $qrUrl : null,
            'qr_string' => in_array($paymentMethod, ['qris', 'gopay', 'shopeepay'], true) ? $qrString : null,
            'deeplink_url' => 'https://sandbox.mayar.club/pay/'.$order->order_number,
            'va_number' => $vaNumber,
            'bank_name' => $bankCode,
            'expiry_time' => now()->addDay()->format('Y-m-d H:i:s'),
            'instructions' => $this->getPaymentInstructions($paymentMethod, $vaNumber),
            'raw_payload' => array_merge($rawResponse, ['fallback' => true, 'note' => $statusNote]),
        ];
    }

    /**
     * Generate mock data for automated tests and unconfigured dev environment.
     */
    protected function mockChargeResponse(Order $order, string $paymentMethod, string $planName): array
    {
        $mockVa = '8801'.rand(10000000, 99999999);
        $mockQrUrl = 'https://api.qrserver.com/v1/create-qr-code/?size=300x300&data='.urlencode('TEMANHIDUP-MOCK-'.$order->order_number);
        $mockInvoiceId = 'mock_inv_'.bin2hex(random_bytes(6));
        $mockTrxId = 'mock_trx_'.bin2hex(random_bytes(6));

        return [
            'mode' => 'in_app',
            'gateway' => 'mayar',
            'order_id' => $order->id,
            'order_number' => $order->order_number,
            'payment_method' => $paymentMethod,
            'payment_type' => $paymentMethod,
            'mayar_invoice_id' => $mockInvoiceId,
            'mayar_transaction_id' => $mockTrxId,
            'transaction_id' => $mockTrxId,
            'transaction_status' => 'pending',
            'amount' => $order->amount,
            'amount_formatted' => $order->amount_formatted,
            'original_amount' => $order->original_amount ?? $order->amount,
            'discount_amount' => $order->discount_amount ?? 0,
            'coupon_code' => $order->coupon_code,
            'payment_url' => 'https://sandbox.mayar.club/pay/'.$order->order_number,
            'qr_url' => in_array($paymentMethod, ['qris', 'gopay', 'shopeepay']) ? $mockQrUrl : null,
            'qr_string' => in_array($paymentMethod, ['qris', 'gopay', 'shopeepay']) ? '00020101021226590014ID.LINKAJA.WWW01189360091100223004070215' : null,
            'deeplink_url' => 'https://sandbox.mayar.club/pay/'.$order->order_number,
            'va_number' => str_contains($paymentMethod, '_va') ? $mockVa : null,
            'bank_name' => strtoupper(str_replace('_va', '', $paymentMethod)),
            'expiry_time' => now()->addDay()->format('Y-m-d H:i:s'),
            'instructions' => $this->getPaymentInstructions($paymentMethod, $mockVa),
            'raw_payload' => ['mock' => true],
        ];
    }

    /**
     * Get step-by-step payment instructions for each payment method.
     */
    public function getPaymentInstructions(string $method, ?string $vaNumber = null): array
    {
        return match ($method) {
            'qris' => [
                'title' => 'Panduan Pembayaran QRIS Instant',
                'tabs' => [
                    'qris_app' => [
                        'title' => 'Semua Aplikasi (m-Banking & E-Wallet)',
                        'steps' => [
                            'Buka aplikasi mobile banking (BCA Mobile, Livin\' Mandiri, BRImo, BNI Mobile, OCTO Mobile, dll) atau e-wallet (GoPay, OVO, DANA, ShopeePay, LinkAja).',
                            'Pilih menu "Scan" / "Bayar dengan QRIS".',
                            'Arahkan kamera ke QR Code di atas atau unggah tangkapan layar (screenshot) QR Code.',
                            'Periksa nama merchant: TEMANHIDUP dan pastikan nominal tagihan sesuai.',
                            'Masukkan PIN transaksi Anda untuk menyelesaikan pembayaran.',
                            'Status pembayaran akan terverifikasi secara otomatis dalam beberapa detik.',
                        ],
                    ],
                ],
                'steps' => [
                    'Buka aplikasi mobile banking atau e-wallet pilihan Anda (BCA, Mandiri, BRI, BNI, GoPay, OVO, DANA, dll).',
                    'Pilih menu "Scan" atau "Bayar dengan QRIS".',
                    'Arahkan kamera ke QR Code di atas atau unggah tangkapan layar (screenshot) QR Code.',
                    'Periksa nama merchant: TEMANHIDUP dan pastikan nominal tagihan sesuai.',
                    'Masukkan PIN transaksi Anda untuk menyelesaikan pembayaran.',
                    'Status pembayaran akan terverifikasi secara otomatis tanpa konfirmasi manual.',
                ],
            ],
            'bca_va' => [
                'title' => 'Panduan Transfer BCA Virtual Account',
                'tabs' => [
                    'mbanking' => [
                        'title' => 'BCA Mobile (m-BCA)',
                        'steps' => [
                            'Buka aplikasi BCA Mobile, pilih menu m-BCA dan masukkan Kode Akses Anda.',
                            'Pilih menu m-Transfer > BCA Virtual Account.',
                            'Masukkan Nomor Virtual Account: '.($vaNumber ?: '[Nomor VA]').' lalu tekan Send.',
                            'Periksa rincian pembayaran (Merchant: TemanHidup, Nominal: Sesuai), lalu tekan OK.',
                            'Masukkan PIN m-BCA Anda untuk menyelesaikan pembayaran.',
                        ],
                    ],
                    'ibanking' => [
                        'title' => 'KlikBCA (Internet Banking)',
                        'steps' => [
                            'Login ke KlikBCA Individual (klikbca.com).',
                            'Pilih menu Transfer Dana > Transfer ke BCA Virtual Account.',
                            'Masukkan Nomor Virtual Account: '.($vaNumber ?: '[Nomor VA]').' lalu tekan Lanjutkan.',
                            'Periksa detail tagihan, masukkan respon KeyBCA APPLI 1, lalu tekan Kirim.',
                        ],
                    ],
                    'atm' => [
                        'title' => 'ATM BCA',
                        'steps' => [
                            'Masukkan Kartu ATM BCA dan PIN Anda.',
                            'Pilih Transaksi Lainnya > Transfer > Ke Rekening BCA Virtual Account.',
                            'Masukkan Nomor Virtual Account: '.($vaNumber ?: '[Nomor VA]').' lalu tekan Benar.',
                            'Pastikan detail transaksi sesuai, pilih Ya untuk membayar.',
                        ],
                    ],
                ],
                'steps' => [
                    'm-BCA: Buka m-BCA > m-Transfer > BCA Virtual Account > Masukkan nomor VA '.($vaNumber ?: '[Nomor VA]').' > Masukkan PIN.',
                    'KlikBCA: Login KlikBCA > Transfer Dana > BCA Virtual Account > Masukkan nomor VA > Otorisasi KeyBCA.',
                    'ATM BCA: Masukkan Kartu & PIN > Transaksi Lainnya > Transfer > BCA Virtual Account > Masukkan nomor VA > Bayar.',
                ],
            ],
            'mandiri_va' => [
                'title' => 'Panduan Transfer Mandiri Virtual Account',
                'tabs' => [
                    'mbanking' => [
                        'title' => 'Livin\' by Mandiri (Kuning)',
                        'steps' => [
                            'Login ke aplikasi Livin\' by Mandiri.',
                            'Pilih menu "Transfer" / "Bayar" > Virtual Account.',
                            'Masukkan Nomor Virtual Account: '.($vaNumber ?: '[Nomor VA]').' lalu tekan Lanjutkan.',
                            'Periksa nama merchant TemanHidup dan jumlah nominal, lalu tekan Lanjut Bayar.',
                            'Masukkan PIN Livin\' Anda untuk menyelesaikan transaksi.',
                        ],
                    ],
                    'atm' => [
                        'title' => 'ATM Mandiri',
                        'steps' => [
                            'Masukkan Kartu ATM Mandiri dan PIN Anda.',
                            'Pilih menu Bayar/Beli > Virtual Account.',
                            'Masukkan Nomor Virtual Account: '.($vaNumber ?: '[Nomor VA]').' lalu tekan Benar.',
                            'Periksa data transaksi dan tekan Ya untuk konfirmasi.',
                        ],
                    ],
                ],
                'steps' => [
                    'Livin\' by Mandiri: Login Livin\' > Bayar/Transfer > Virtual Account > Masukkan Nomor VA '.($vaNumber ?: '[Nomor VA]').' > Masukkan PIN.',
                    'ATM Mandiri: Masukkan Kartu ATM & PIN > Bayar/Beli > Virtual Account > Masukkan Nomor VA > Tekan Benar.',
                ],
            ],
            'bni_va' => [
                'title' => 'Panduan Transfer BNI Virtual Account',
                'tabs' => [
                    'mbanking' => [
                        'title' => 'BNI Mobile Banking',
                        'steps' => [
                            'Login ke BNI Mobile Banking.',
                            'Pilih menu Transfer > Virtual Account Billing.',
                            'Pilih tab "Input Baru", lalu masukkan Nomor Virtual Account: '.($vaNumber ?: '[Nomor VA]').'.',
                            'Periksa detail tagihan TemanHidup, masukkan Password Transaksi, lalu tekan Lanjut.',
                        ],
                    ],
                    'atm' => [
                        'title' => 'ATM BNI',
                        'steps' => [
                            'Masukkan Kartu ATM BNI dan PIN Anda.',
                            'Pilih Menu Lainnya > Transfer > Rekening Tabungan > Ke Rekening BNI Virtual Account.',
                            'Masukkan Nomor Virtual Account: '.($vaNumber ?: '[Nomor VA]').' lalu konfirmasi pembayaran.',
                        ],
                    ],
                ],
                'steps' => [
                    'BNI Mobile: Login > Transfer > Virtual Account Billing > Masukkan nomor VA '.($vaNumber ?: '[Nomor VA]').' > Masukkan Password Transaksi.',
                    'ATM BNI: Masukkan Kartu & PIN > Menu Lainnya > Transfer > Ke Rekening BNI Virtual Account > Masukkan nomor VA.',
                ],
            ],
            'bri_va' => [
                'title' => 'Panduan Transfer BRIVA (BRI Virtual Account)',
                'tabs' => [
                    'mbanking' => [
                        'title' => 'BRImo (BRI Mobile)',
                        'steps' => [
                            'Login ke aplikasi BRImo.',
                            'Pilih menu "Tagihan" atau "Pembayaran" > BRIVA.',
                            'Pilih "Tambah Transaksi Baru", lalu masukkan Nomor BRIVA: '.($vaNumber ?: '[Nomor BRIVA]').'.',
                            'Periksa nama merchant TemanHidup dan total tagihan, lalu tekan Bayar.',
                            'Masukkan PIN BRImo Anda untuk memproses transaksi.',
                        ],
                    ],
                    'atm' => [
                        'title' => 'ATM BRI',
                        'steps' => [
                            'Masukkan Kartu ATM BRI dan PIN Anda.',
                            'Pilih Transaksi Lain > Pembayaran > Lainnya > BRIVA.',
                            'Masukkan Nomor BRIVA: '.($vaNumber ?: '[Nomor BRIVA]').' lalu tekan Ya.',
                            'Periksa konfirmasi pembayaran dan selesaikan transaksi.',
                        ],
                    ],
                ],
                'steps' => [
                    'BRImo: Login BRImo > Pembayaran > BRIVA > Masukkan nomor BRIVA '.($vaNumber ?: '[Nomor BRIVA]').' > Masukkan PIN.',
                    'ATM BRI: Masukkan Kartu & PIN > Transaksi Lain > Pembayaran > BRIVA > Masukkan nomor BRIVA > Tekan Ya.',
                ],
            ],
            'permata_va' => [
                'title' => 'Panduan Transfer Permata Virtual Account',
                'tabs' => [
                    'mbanking' => [
                        'title' => 'PermataMobile X',
                        'steps' => [
                            'Buka aplikasi PermataMobile X dan login.',
                            'Pilih menu Bayar Tagihan > Virtual Account.',
                            'Masukkan Nomor Virtual Account: '.($vaNumber ?: '[Nomor VA]').'.',
                            'Periksa nominal dan konfirmasi pembayaran dengan PIN / Mobile Token.',
                        ],
                    ],
                ],
                'steps' => [
                    'PermataMobile X: Buka PermataMobile X > Bayar Tagihan > Virtual Account > Masukkan nomor VA '.($vaNumber ?: '[Nomor VA]').' > Konfirmasi dengan PIN.',
                ],
            ],
            'cimb_va' => [
                'title' => 'Panduan Transfer CIMB Niaga Virtual Account',
                'tabs' => [
                    'mbanking' => [
                        'title' => 'OCTO Mobile by CIMB Niaga',
                        'steps' => [
                            'Login ke aplikasi OCTO Mobile.',
                            'Pilih Transfer > Rekening CIMB Niaga Lainnya / Virtual Account.',
                            'Masukkan Nomor Virtual Account: '.($vaNumber ?: '[Nomor VA]').' lalu tekan Lanjut.',
                            'Periksa detail tagihan TemanHidup dan konfirmasi dengan PIN OCTO Mobile.',
                        ],
                    ],
                ],
                'steps' => [
                    'OCTO Mobile: Login OCTO Mobile > Transfer > Rekening CIMB Niaga Lainnya / Virtual Account > Masukkan nomor VA '.($vaNumber ?: '[Nomor VA]').' > Masukkan PIN.',
                ],
            ],
            'bsi_va' => [
                'title' => 'Panduan Transfer BSI Virtual Account',
                'tabs' => [
                    'mbanking' => [
                        'title' => 'BSI Mobile',
                        'steps' => [
                            'Buka aplikasi BSI Mobile dan login.',
                            'Pilih menu "Bayar" > "Virtual Account / Institusi".',
                            'Masukkan Nomor Virtual Account BSI: '.($vaNumber ?: '[Nomor VA]').'.',
                            'Periksa nama tagihan TemanHidup dan total pembayaran, lalu tekan Lanjut.',
                            'Masukkan PIN BSI Mobile Anda untuk menyelesaikan pembayaran.',
                        ],
                    ],
                    'atm' => [
                        'title' => 'ATM BSI',
                        'steps' => [
                            'Masukkan Kartu ATM BSI dan PIN Anda.',
                            'Pilih Menu Utama > Pembayaran / Transfer > Virtual Account.',
                            'Masukkan Nomor Virtual Account: '.($vaNumber ?: '[Nomor VA]').'.',
                            'Periksa data konfirmasi pembayaran dan pilih Ya.',
                        ],
                    ],
                ],
                'steps' => [
                    'BSI Mobile: Login BSI Mobile > Bayar > Virtual Account > Masukkan nomor VA '.($vaNumber ?: '[Nomor VA]').' > Masukkan PIN.',
                    'ATM BSI: Masukkan Kartu ATM & PIN > Pembayaran > Virtual Account > Masukkan nomor VA > Konfirmasi.',
                ],
            ],
            'other_va' => [
                'title' => 'Panduan Transfer Bank Lainnya (ATM Bersama / Prima / ALTO)',
                'tabs' => [
                    'interbank' => [
                        'title' => 'm-Banking Bank Lain (Danamon, BTN, Maybank, dll)',
                        'steps' => [
                            'Buka m-Banking atau ATM Bank Anda.',
                            'Pilih menu Transfer Antar Bank / Ke Bank Lain.',
                            'Pilih Bank Tujuan (BNI / Permata / Mandiri sesuai instruksi).',
                            'Masukkan Nomor Rekening Tujuan dengan Nomor Virtual Account: '.($vaNumber ?: '[Nomor VA]').'.',
                            'Pastikan jumlah nominal transfer persis sama dengan total tagihan.',
                            'Konfirmasi transaksi dan masukkan PIN m-Banking Anda.',
                        ],
                    ],
                ],
                'steps' => [
                    'Buka m-Banking atau ATM Bank Anda (Danamon, BTN, Maybank, Sinarmas, dll).',
                    'Pilih Menu Transfer Antar Bank / Bank Lain.',
                    'Pilih Bank Tujuan dan masukkan nomor rekening Virtual Account yang tertera.',
                    'Pastikan nominal transfer sama persis dengan total tagihan.',
                ],
            ],
            'gopay' => [
                'title' => 'Panduan Pembayaran GoPay',
                'steps' => [
                    'Jika menggunakan Smartphone: Klik tombol "Bayar di Portal Mayar" / buka aplikasi GoPay.',
                    'Jika menggunakan Komputer: Pindai (scan) QR Code di atas menggunakan aplikasi GoPay / Gojek di HP Anda.',
                    'Periksa rincian pembayaran TemanHidup, lalu masukkan PIN GoPay Anda.',
                ],
            ],
            'shopeepay' => [
                'title' => 'Panduan Pembayaran ShopeePay',
                'steps' => [
                    'Klik tombol "Bayar di Portal Mayar" untuk membuka checkout Shopee.',
                    'Periksa rincian tagihan TemanHidup, lalu konfirmasi pembayaran.',
                    'Masukkan PIN ShopeePay Anda untuk menyelesaikan transaksi.',
                ],
            ],
            'dana' => [
                'title' => 'Panduan Pembayaran DANA',
                'steps' => [
                    'Klik tombol "Buka Portal Pembayaran Mayar" untuk membuka halaman pembayaran DANA.',
                    'Masukkan nomor ponsel akun DANA Anda.',
                    'Periksa rincian tagihan TemanHidup dan masukkan PIN DANA Anda.',
                ],
            ],
            'ovo' => [
                'title' => 'Panduan Pembayaran OVO',
                'steps' => [
                    'Klik tombol "Buka Portal Pembayaran Mayar" untuk membuka halaman pembayaran OVO.',
                    'Masukkan nomor ponsel akun OVO Anda.',
                    'Buka notifikasi di aplikasi OVO HP Anda dan selesaikan pembayaran.',
                ],
            ],
            'alfamart' => [
                'title' => 'Panduan Pembayaran di Gerai Alfamart / AlfaMidi',
                'steps' => [
                    'Kunjungi gerai Alfamart, AlfaMidi, Dan+Dan, atau Lawson terdekat.',
                    'Sampaikan ke kasir bahwa Anda ingin melakukan pembayaran merchant Mayar / TemanHidup.',
                    'Tunjukkan Nomor Kode Pembayaran: '.($vaNumber ?: '[Kode Pembayaran]').' ke kasir.',
                    'Kasir akan memverifikasi nama merchant TemanHidup dan nominal tagihan.',
                    'Bayar sejumlah tagihan ke kasir dan simpan struk bukti pembayaran.',
                ],
            ],
            default => [
                'title' => 'Panduan Pembayaran',
                'steps' => [
                    'Selesaikan pembayaran sesuai metode yang dipilih.',
                    'Setelah berhasil, status paket undangan akan langsung aktif otomatis.',
                ],
            ],
        };
    }
}
