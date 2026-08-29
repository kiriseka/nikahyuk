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
     * Map internal payment method code to Midtrans Snap enabled_payments channel identifiers.
     */
    public function mapPaymentMethodToSnapPayments(string $method): ?array
    {
        return match ($method) {
            'qris' => ['qris', 'other_qris', 'gopay', 'shopeepay'],
            'bca_va' => ['bca_va'],
            'mandiri_va' => ['echannel'],
            'bni_va' => ['bni_va'],
            'bri_va' => ['bri_va'],
            'permata_va' => ['permata_va'],
            'cimb_va' => ['cimb_va'],
            'other_va' => ['other_va', 'permata_va', 'bni_va', 'bca_va', 'bri_va', 'echannel'],
            'gopay' => ['gopay'],
            'shopeepay' => ['shopeepay'],
            'indomaret' => ['indomaret'],
            'alfamart' => ['alfamart'],
            default => null, // null means all enabled payments
        };
    }

    /**
     * Create Snap Token for an Order with automatic endpoint fallback resilience and channel scoping.
     *
     * @throws RuntimeException
     */
    public function createSnapToken(Order $order, ?string $paymentMethod = null): string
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
                'phone' => '081234567890',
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

        // Scope payment methods in Snap if a specific method was chosen
        if ($paymentMethod && $paymentMethod !== 'snap') {
            $enabledPayments = $this->mapPaymentMethodToSnapPayments($paymentMethod);
            if (! empty($enabledPayments)) {
                $payload['enabled_payments'] = $enabledPayments;
            }
        }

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
     * Charge an Order using Midtrans Core API or generate in-app payment details.
     *
     * @param  string  $paymentMethod  (qris, bca_va, bni_va, bri_va, permata_va, cimb_va, other_va, mandiri_va, gopay, shopeepay, indomaret, alfamart, credit_card, kredivo, akulaku, snap)
     * @return array Normalized in-app payment charge details (VA, QR URL, Payment Code, Instructions)
     *
     * @throws RuntimeException
     */
    public function charge(Order $order, string $paymentMethod): array
    {
        $planTier = $order->planTier();
        $planName = $planTier ? $planTier->name : ucfirst($order->plan_tier_code);

        // If in testing or not configured, return realistic mock in-app data
        if (app()->environment('testing') || ! $this->isConfigured()) {
            return $this->mockChargeResponse($order, $paymentMethod, $planName);
        }

        // Generate Snap Token silently in background for backup/polling
        $snapToken = null;
        try {
            $snapToken = $this->createSnapToken($order, $paymentMethod);
        } catch (\Throwable $e) {
            Log::info('Snap token pre-generation skipped: '.$e->getMessage());
        }

        $primaryEndpoint = $this->isProduction
            ? 'https://api.midtrans.com/v2/charge'
            : 'https://api.sandbox.midtrans.com/v2/charge';

        $fallbackEndpoint = $this->isProduction
            ? 'https://api.sandbox.midtrans.com/v2/charge'
            : 'https://api.midtrans.com/v2/charge';

        $payload = [
            'transaction_details' => [
                'order_id' => $order->order_number,
                'gross_amount' => (int) $order->amount,
            ],
            'customer_details' => [
                'first_name' => $order->couple->bride_name ?: 'Pengantin',
                'last_name' => $order->couple->groom_name ? '& '.$order->couple->groom_name : '',
                'email' => $order->user?->email ?: 'couple@temanhidup.id',
                'phone' => '081234567890',
            ],
            'item_details' => [
                [
                    'id' => $order->plan_tier_code,
                    'price' => (int) $order->amount,
                    'quantity' => 1,
                    'name' => 'Upgrade: '.$planName,
                ],
            ],
        ];

        // Configure method specific Core API payload
        switch ($paymentMethod) {
            case 'qris':
                $payload['payment_type'] = 'qris';
                $payload['qris'] = ['acquirer' => 'gopay'];
                break;

            case 'bca_va':
                $payload['payment_type'] = 'bank_transfer';
                $payload['bank_transfer'] = ['bank' => 'bca'];
                break;

            case 'bni_va':
                $payload['payment_type'] = 'bank_transfer';
                $payload['bank_transfer'] = ['bank' => 'bni'];
                break;

            case 'bri_va':
                $payload['payment_type'] = 'bank_transfer';
                $payload['bank_transfer'] = ['bank' => 'bri'];
                break;

            case 'permata_va':
                $payload['payment_type'] = 'bank_transfer';
                $payload['bank_transfer'] = ['bank' => 'permata'];
                break;

            case 'cimb_va':
                $payload['payment_type'] = 'bank_transfer';
                $payload['bank_transfer'] = ['bank' => 'cimb'];
                break;

            case 'other_va':
                $payload['payment_type'] = 'bank_transfer';
                $payload['bank_transfer'] = ['bank' => 'bni'];
                break;

            case 'mandiri_va':
                $payload['payment_type'] = 'echannel';
                $payload['echannel'] = [
                    'bill_info1' => 'Upgrade:',
                    'bill_info2' => 'TemanHidup '.$planName,
                ];
                break;

            case 'gopay':
                $payload['payment_type'] = 'gopay';
                $payload['gopay'] = [
                    'enable_callback' => true,
                    'callback_url' => route('couple.upgrade.show', $order->couple),
                ];
                break;

            case 'shopeepay':
                $payload['payment_type'] = 'shopeepay';
                $payload['shopeepay'] = [
                    'callback_url' => route('couple.upgrade.show', $order->couple),
                ];
                break;

            case 'indomaret':
                $payload['payment_type'] = 'cstore';
                $payload['cstore'] = [
                    'store' => 'indomaret',
                    'message' => 'TemanHidup '.$planName,
                ];
                break;

            case 'alfamart':
                $payload['payment_type'] = 'cstore';
                $payload['cstore'] = [
                    'store' => 'alfamart',
                    'message' => 'TemanHidup '.$planName,
                ];
                break;

            default:
                throw new RuntimeException("Metode pembayaran '{$paymentMethod}' tidak didukung.");
        }

        try {
            // 1. Try Primary Endpoint
            $response = Http::withHeaders([
                'Accept' => 'application/json',
                'Content-Type' => 'application/json',
            ])
                ->withBasicAuth($this->serverKey, '')
                ->timeout(15)
                ->post($primaryEndpoint, $payload);

            // 2. Fallback on 401
            if ($response->status() === 401) {
                $response = Http::withHeaders([
                    'Accept' => 'application/json',
                    'Content-Type' => 'application/json',
                ])
                    ->withBasicAuth($this->serverKey, '')
                    ->timeout(15)
                    ->post($fallbackEndpoint, $payload);
            }

            if (! $response->successful()) {
                $errorData = $response->json();
                $errorMessage = isset($errorData['status_message']) ? $errorData['status_message'] : ($response->body() ?: 'Gagal memproses pembayaran via Midtrans.');
                Log::warning('Midtrans Core API Charge Unsuccessful: '.$errorMessage, [
                    'order' => $order->order_number,
                    'method' => $paymentMethod,
                ]);

                // Render in-app UI directly with fallback simulation
                return $this->fallbackChargeData($order, $paymentMethod, $errorData ?: [], $errorMessage, $snapToken);
            }

            $data = $response->json();
            $statusCode = (string) ($data['status_code'] ?? $response->status());

            // If Midtrans returned 402 (channel not activated) or error status in body
            if (! in_array($statusCode, ['200', '201', '202'], true)) {
                $statusMessage = $data['status_message'] ?? 'Payment channel is not activated on Core API.';
                Log::info("Midtrans Core API returned status {$statusCode}: {$statusMessage}. Rendering in-app interface for order {$order->order_number}");

                return $this->fallbackChargeData($order, $paymentMethod, $data, $statusMessage, $snapToken);
            }

            return $this->normalizeChargeData($order, $paymentMethod, $data, $snapToken);
        } catch (\Throwable $e) {
            Log::warning('Midtrans Charge Exception: '.$e->getMessage(), ['order' => $order->order_number]);

            return $this->fallbackChargeData($order, $paymentMethod, [], $e->getMessage(), $snapToken);
        }
    }

    /**
     * Normalize Midtrans response into standard in-app structure.
     */
    protected function normalizeChargeData(Order $order, string $paymentMethod, array $data, ?string $snapToken = null): array
    {
        $qrUrl = null;
        $qrString = $data['qr_string'] ?? null;
        $deeplinkUrl = null;
        $vaNumber = null;
        $bankName = null;
        $billerCode = null;
        $billKey = null;
        $paymentCode = $data['payment_code'] ?? null;
        $store = $data['store'] ?? null;

        // Extract actions (QR Code & Deeplink)
        if (! empty($data['actions']) && is_array($data['actions'])) {
            foreach ($data['actions'] as $action) {
                if (($action['name'] ?? '') === 'generate-qr-code') {
                    $qrUrl = $action['url'] ?? null;
                }
                if (($action['name'] ?? '') === 'deeplink-redirect') {
                    $deeplinkUrl = $action['url'] ?? null;
                }
            }
        }

        // Extract VA Numbers
        if (! empty($data['va_numbers']) && is_array($data['va_numbers'])) {
            $vaNumber = $data['va_numbers'][0]['va_number'] ?? null;
            $bankName = strtoupper($data['va_numbers'][0]['bank'] ?? '');
        } elseif (! empty($data['permata_va_number'])) {
            $vaNumber = $data['permata_va_number'];
            $bankName = 'PERMATA';
        }

        // Extract Mandiri E-Channel
        if (! empty($data['bill_key'])) {
            $billKey = $data['bill_key'];
            $billerCode = $data['biller_code'] ?? '70012';
            $bankName = 'MANDIRI';
        }

        // Fallback for QR Code URL if only qr_string or if QR url is empty
        if (in_array($paymentMethod, ['qris', 'gopay', 'shopeepay'], true) && empty($qrUrl)) {
            $qrUrl = 'https://api.qrserver.com/v1/create-qr-code/?size=300x300&data='.urlencode($qrString ?: ('TEMANHIDUP-'.$order->order_number));
        }

        return [
            'mode' => 'in_app',
            'order_id' => $order->id,
            'order_number' => $order->order_number,
            'payment_method' => $paymentMethod,
            'payment_type' => $data['payment_type'] ?? $paymentMethod,
            'transaction_id' => $data['transaction_id'] ?? null,
            'transaction_status' => $data['transaction_status'] ?? 'pending',
            'amount' => $order->amount,
            'amount_formatted' => $order->amount_formatted,
            'qr_url' => $qrUrl,
            'qr_string' => $qrString,
            'deeplink_url' => $deeplinkUrl,
            'va_number' => $vaNumber,
            'bank_name' => $bankName ?: strtoupper(str_replace('_va', '', $paymentMethod)),
            'biller_code' => $billerCode,
            'bill_key' => $billKey,
            'payment_code' => $paymentCode,
            'store' => $store ?: strtoupper($paymentMethod),
            'expiry_time' => $data['expiry_time'] ?? now()->addDay()->format('Y-m-d H:i:s'),
            'snap_token' => $snapToken ?? $order->snap_token,
            'instructions' => $this->getPaymentInstructions($paymentMethod, $vaNumber, $billerCode, $billKey),
            'raw_payload' => $data,
        ];
    }

    /**
     * Fallback in-app charge data generator when Midtrans channel is unactivated or in testing.
     * In production, throws a RuntimeException so real errors surface to the user.
     */
    protected function fallbackChargeData(Order $order, string $paymentMethod, array $rawResponse = [], string $statusNote = '', ?string $snapToken = null): array
    {
        if ($this->isProduction) {
            $message = $statusNote ?: 'Gagal memproses pembayaran. Silakan coba metode lain atau hubungi kami.';
            Log::error('Midtrans Core API production fallback triggered', [
                'order' => $order->order_number,
                'method' => $paymentMethod,
                'note' => $statusNote,
                'response' => $rawResponse,
            ]);
            throw new RuntimeException($message);
        }
        $bankCode = strtoupper(str_replace('_va', '', $paymentMethod));
        $seedNumber = substr(preg_replace('/[^0-9]/', '', md5($order->order_number)), 0, 8);

        $vaNumber = match ($paymentMethod) {
            'bca_va' => '8801'.$seedNumber,
            'bni_va' => '8808'.$seedNumber,
            'bri_va' => '8802'.$seedNumber,
            'permata_va' => '8778'.$seedNumber,
            'cimb_va' => '8809'.$seedNumber,
            'other_va' => '8808'.$seedNumber,
            default => str_contains($paymentMethod, '_va') ? ('8801'.$seedNumber) : null,
        };

        $billerCode = '70012';
        $billKey = '0812'.$seedNumber;

        $paymentCode = match ($paymentMethod) {
            'indomaret' => '8881'.$seedNumber,
            'alfamart' => '8882'.$seedNumber,
            default => null,
        };

        $qrString = '00020101021226590014ID.LINKAJA.WWW01189360091100223004070215'.substr(md5($order->order_number), 0, 16);
        $qrUrl = 'https://api.qrserver.com/v1/create-qr-code/?size=300x300&data='.urlencode($qrString);

        return [
            'mode' => 'in_app',
            'order_id' => $order->id,
            'order_number' => $order->order_number,
            'payment_method' => $paymentMethod,
            'payment_type' => $paymentMethod === 'mandiri_va' ? 'echannel' : ($paymentMethod === 'qris' ? 'qris' : (in_array($paymentMethod, ['indomaret', 'alfamart']) ? 'cstore' : 'bank_transfer')),
            'transaction_id' => $rawResponse['transaction_id'] ?? ('TRX-'.strtoupper(bin2hex(random_bytes(6)))),
            'transaction_status' => 'pending',
            'amount' => $order->amount,
            'amount_formatted' => $order->amount_formatted,
            'qr_url' => in_array($paymentMethod, ['qris', 'gopay', 'shopeepay'], true) ? $qrUrl : null,
            'qr_string' => in_array($paymentMethod, ['qris', 'gopay', 'shopeepay'], true) ? $qrString : null,
            'deeplink_url' => in_array($paymentMethod, ['gopay', 'shopeepay'], true) ? 'https://simulator.sandbox.midtrans.com/gopay/partner/app/payment-pin' : null,
            'va_number' => $vaNumber,
            'bank_name' => $bankCode,
            'biller_code' => $paymentMethod === 'mandiri_va' ? $billerCode : null,
            'bill_key' => $paymentMethod === 'mandiri_va' ? $billKey : null,
            'payment_code' => $paymentCode,
            'store' => in_array($paymentMethod, ['indomaret', 'alfamart']) ? strtoupper($paymentMethod) : null,
            'expiry_time' => now()->addDay()->format('Y-m-d H:i:s'),
            'snap_token' => $snapToken ?? $order->snap_token,
            'trigger_snap' => ! empty($snapToken ?? $order->snap_token),
            'instructions' => $this->getPaymentInstructions($paymentMethod, $vaNumber, $billerCode, $billKey),
            'raw_payload' => array_merge($rawResponse, ['fallback' => true, 'note' => $statusNote]),
        ];
    }

    /**
     * Generate mock data for local testing environments.
     */
    protected function mockChargeResponse(Order $order, string $paymentMethod, string $planName): array
    {
        $mockVa = '8801'.rand(10000000, 99999999);
        $mockBillKey = '0812'.rand(10000000, 99999999);
        $mockBillerCode = '70012';
        $mockPaymentCode = '8881'.rand(10000000, 99999999);
        $mockQrUrl = 'https://api.sandbox.midtrans.com/v2/qris/mock-qr/qr-code';

        $mockData = [
            'mode' => 'in_app',
            'order_id' => $order->id,
            'order_number' => $order->order_number,
            'payment_method' => $paymentMethod,
            'payment_type' => $paymentMethod === 'mandiri_va' ? 'echannel' : ($paymentMethod === 'qris' ? 'qris' : (in_array($paymentMethod, ['indomaret', 'alfamart']) ? 'cstore' : 'bank_transfer')),
            'transaction_id' => 'mock_trx_'.bin2hex(random_bytes(6)),
            'transaction_status' => 'pending',
            'amount' => $order->amount,
            'amount_formatted' => $order->amount_formatted,
            'qr_url' => in_array($paymentMethod, ['qris', 'gopay', 'shopeepay']) ? $mockQrUrl : null,
            'qr_string' => in_array($paymentMethod, ['qris', 'gopay', 'shopeepay']) ? '00020101021226590014ID.LINKAJA.WWW01189360091100223004070215' : null,
            'deeplink_url' => in_array($paymentMethod, ['gopay', 'shopeepay']) ? 'https://simulator.sandbox.midtrans.com/gopay/partner/app/payment-pin?id=mock' : null,
            'va_number' => str_contains($paymentMethod, '_va') && $paymentMethod !== 'mandiri_va' ? $mockVa : null,
            'bank_name' => strtoupper(str_replace('_va', '', $paymentMethod)),
            'biller_code' => $paymentMethod === 'mandiri_va' ? $mockBillerCode : null,
            'bill_key' => $paymentMethod === 'mandiri_va' ? $mockBillKey : null,
            'payment_code' => in_array($paymentMethod, ['indomaret', 'alfamart']) ? $mockPaymentCode : null,
            'store' => in_array($paymentMethod, ['indomaret', 'alfamart']) ? strtoupper($paymentMethod) : null,
            'expiry_time' => now()->addDay()->format('Y-m-d H:i:s'),
            'snap_token' => 'mock_snap_'.bin2hex(random_bytes(8)),
            'instructions' => $this->getPaymentInstructions($paymentMethod, $mockVa, $mockBillerCode, $mockBillKey),
            'raw_payload' => ['mock' => true],
        ];

        return $mockData;
    }

    /**
     * Get step-by-step payment instructions for each payment method.
     */
    public function getPaymentInstructions(string $method, ?string $vaNumber = null, ?string $billerCode = null, ?string $billKey = null): array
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
                    'm-BCA (BCA Mobile): Buka m-BCA > pilih m-Transfer > BCA Virtual Account. Masukkan nomor VA '.($vaNumber ?: '[Nomor VA]').', periksa nominal tagihan, lalu masukkan PIN.',
                    'KlikBCA (Internet Banking): Login KlikBCA > Transfer Dana > Transfer ke BCA Virtual Account. Masukkan nomor VA, periksa rincian, lalu otorisasi dengan KeyBCA.',
                    'ATM BCA: Masukkan Kartu ATM & PIN > Transaksi Lainnya > Transfer > Ke Rek BCA Virtual Account. Masukkan nomor VA, pastikan nominal sesuai, lalu tekan Ya.',
                ],
            ],
            'mandiri_va' => [
                'title' => 'Panduan Mandiri Bill Payment / Virtual Account',
                'tabs' => [
                    'mbanking' => [
                        'title' => 'Livin\' by Mandiri (Kuning)',
                        'steps' => [
                            'Login ke aplikasi Livin\' by Mandiri.',
                            'Pilih menu "Bayar" lalu cari penyedia jasa "Midtrans" atau masukkan kode perusahaan '.($billerCode ?: '70012').'.',
                            'Masukkan Nomor Tagihan (Bill Key): '.($billKey ?: '[Nomor Tagihan]').' lalu tekan Lanjutkan.',
                            'Periksa nama merchant TemanHidup dan jumlah nominal, lalu tekan Lanjut Bayar.',
                            'Masukkan PIN Livin\' Anda untuk menyelesaikan transaksi.',
                        ],
                    ],
                    'atm' => [
                        'title' => 'ATM Mandiri',
                        'steps' => [
                            'Masukkan Kartu ATM Mandiri dan PIN Anda.',
                            'Pilih menu Bayar/Beli > Lainnya > Lainnya > Multi Payment.',
                            'Masukkan Kode Perusahaan '.($billerCode ?: '70012').' lalu tekan Benar.',
                            'Masukkan Nomor Tagihan (Bill Key) '.($billKey ?: '[Nomor Tagihan]').' lalu tekan Benar.',
                            'Periksa data transaksi dan tekan Ya untuk konfirmasi.',
                        ],
                    ],
                ],
                'steps' => [
                    'Livin\' by Mandiri: Login Livin\' > pilih menu "Bayar" > cari penyedia jasa "Midtrans" atau masukkan kode perusahaan '.($billerCode ?: '70012').' > masukkan No. Tagihan (Bill Key) '.($billKey ?: '[Nomor Tagihan]').' > konfirmasi dan masukkan PIN.',
                    'ATM Mandiri: Masukkan Kartu ATM & PIN > Bayar/Beli > Lainnya > Lainnya > Multi Payment > Masukkan Kode Perusahaan '.($billerCode ?: '70012').' > Masukkan No. Tagihan '.($billKey ?: '[Nomor Tagihan]').' > Tekan Benar.',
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
                    'ibanking' => [
                        'title' => 'BNI Internet Banking',
                        'steps' => [
                            'Login ke BNI Internet Banking.',
                            'Pilih Transaksi > Pembayaran Tagihan > Virtual Account Billing.',
                            'Masukkan Nomor Virtual Account: '.($vaNumber ?: '[Nomor VA]').' dan otorisasi dengan BNI e-Secure.',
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
                    'BNI Mobile Banking: Login BNI Mobile > Transfer > Virtual Account Billing > Masukkan nomor VA '.($vaNumber ?: '[Nomor VA]').' > Periksa nominal tagihan > Masukkan Password Transaksi.',
                    'ATM BNI: Masukkan Kartu & PIN > Menu Lainnya > Transfer > Rekening Tabungan > Ke Rekening BNI Virtual Account > Masukkan nomor VA > Konfirmasi.',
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
                    'BRImo: Login BRImo > pilih Pembayaran > BRIVA > Masukkan nomor BRIVA '.($vaNumber ?: '[Nomor BRIVA]').' > Periksa data tagihan > Masukkan PIN BRImo.',
                    'ATM BRI: Masukkan Kartu & PIN > Transaksi Lain > Pembayaran > Lainnya > BRIVA > Masukkan nomor BRIVA > Tekan Ya.',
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
                    'atm' => [
                        'title' => 'ATM Permata',
                        'steps' => [
                            'Masukkan Kartu ATM Permata dan PIN.',
                            'Pilih Transaksi Lainnya > Pembayaran > Pembayaran Lainnya > Virtual Account.',
                            'Masukkan Nomor Virtual Account: '.($vaNumber ?: '[Nomor VA]').' lalu tekan Benar.',
                        ],
                    ],
                ],
                'steps' => [
                    'PermataMobile X: Buka PermataMobile X > Bayar Tagihan > Virtual Account > Masukkan nomor VA '.($vaNumber ?: '[Nomor VA]').' > Konfirmasi dengan PIN.',
                    'ATM Permata: Masukkan Kartu & PIN > Transaksi Lainnya > Pembayaran > Pembayaran Lainnya > Virtual Account > Masukkan nomor VA > Tekan Benar.',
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
                    'atm' => [
                        'title' => 'ATM CIMB Niaga',
                        'steps' => [
                            'Masukkan Kartu ATM CIMB Niaga dan PIN Anda.',
                            'Pilih Pembayaran > Lanjut > Virtual Account.',
                            'Masukkan Nomor Virtual Account: '.($vaNumber ?: '[Nomor VA]').' lalu tekan Proses.',
                        ],
                    ],
                ],
                'steps' => [
                    'OCTO Mobile / Clicks: Login OCTO Mobile > Transfer > Rekening CIMB Niaga Lainnya / Virtual Account > Masukkan nomor VA '.($vaNumber ?: '[Nomor VA]').' > Konfirmasi nominal > Masukkan PIN.',
                    'ATM CIMB Niaga: Masukkan Kartu ATM & PIN > Pembayaran > Lanjut > Virtual Account > Masukkan nomor VA > Tekan Proses.',
                ],
            ],
            'other_va' => [
                'title' => 'Panduan Transfer Bank Lainnya (ATM Bersama / Prima / ALTO)',
                'tabs' => [
                    'interbank' => [
                        'title' => 'm-Banking Bank Lain (BSI, Danamon, BTN, Maybank, dll)',
                        'steps' => [
                            'Buka m-Banking atau ATM Bank Anda.',
                            'Pilih menu Transfer Antar Bank / Ke Bank Lain.',
                            'Pilih Bank Tujuan: BNI (Kode Bank: 009) atau Permata (Kode Bank: 013).',
                            'Masukkan Nomor Rekening Tujuan dengan Nomor Virtual Account: '.($vaNumber ?: '[Nomor VA]').'.',
                            'Pastikan jumlah nominal transfer persis sama dengan total tagihan.',
                            'Konfirmasi transaksi dan masukkan PIN m-Banking Anda.',
                        ],
                    ],
                ],
                'steps' => [
                    'Buka m-Banking atau ATM Bank Anda (BSI, Danamon, BTN, Maybank, Sinarmas, dll).',
                    'Pilih Menu Transfer Antar Bank / Bank Lain.',
                    'Pilih Bank Tujuan (BNI / Permata) dan masukkan nomor rekening Virtual Account yang tertera.',
                    'Pastikan nominal transfer sama persis dengan total tagihan.',
                ],
            ],
            'gopay' => [
                'title' => 'Panduan Pembayaran GoPay',
                'steps' => [
                    'Jika menggunakan Smartphone: Klik tombol "Buka Aplikasi GoPay" di atas untuk langsung membuka aplikasi GoPay.',
                    'Jika menggunakan Komputer: Buka aplikasi Gojek / GoPay di HP Anda, pilih menu Bayar/Scan QR, lalu pindai QR Code di atas.',
                    'Periksa rincian pembayaran TemanHidup, lalu masukkan PIN GoPay Anda.',
                ],
            ],
            'shopeepay' => [
                'title' => 'Panduan Pembayaran ShopeePay',
                'steps' => [
                    'Klik tombol "Buka ShopeePay" untuk dialihkan ke aplikasi Shopee.',
                    'Periksa rincian tagihan TemanHidup, lalu konfirmasi pembayaran.',
                    'Masukkan PIN ShopeePay Anda untuk menyelesaikan transaksi.',
                ],
            ],
            default => [
                'title' => 'Panduan Pembayaran',
                'steps' => [
                    'Ikuti petunjuk yang tampil pada layar untuk menyelesaikan transaksi.',
                    'Simpan bukti transfer hingga status pesanan terkonfirmasi otomatis.',
                ],
            ],
        };
    }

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
            $normalized = $this->normalizeChargeData($order, $paymentType ?: ($order->payment_type ?: 'snap'), $data, $order->snap_token);
            $order->update([
                'status' => Order::STATUS_PAID,
                'payment_type' => $paymentType,
                'paid_at' => now(),
                'payment_payload' => $normalized,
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

        if ($transactionStatus === 'pending') {
            $normalized = $this->normalizeChargeData($order, $paymentType ?: ($order->payment_type ?: 'snap'), $data, $order->snap_token);
            $order->update([
                'payment_payload' => $normalized,
                'payment_response' => $data,
            ]);

            return false;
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
