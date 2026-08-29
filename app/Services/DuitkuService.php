<?php

namespace App\Services;

use App\Models\Order;
use App\Models\PlanTier;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use RuntimeException;

class DuitkuService
{
    protected string $merchantCode;

    protected string $apiKey;

    protected bool $isProduction;

    protected ?int $expiryPeriod;

    protected string $baseUrl;

    protected string $popJsUrl;

    public function __construct()
    {
        $this->merchantCode = trim((string) config('services.duitku.merchant_code', ''));
        $this->apiKey = trim((string) config('services.duitku.api_key', ''));
        $this->isProduction = (bool) config('services.duitku.is_production', false);
        $this->expiryPeriod = config('services.duitku.expiry_period') !== null
            ? (int) config('services.duitku.expiry_period')
            : null;

        $this->baseUrl = $this->isProduction
            ? (string) config('services.duitku.passport_base_url', 'https://passport.duitku.com/webapi')
            : (string) config('services.duitku.sandbox_base_url', 'https://sandbox.duitku.com/webapi');

        $this->popJsUrl = $this->isProduction
            ? (string) config('services.duitku.passport_pop_url', 'https://app-prod.duitku.com/lib/js/duitku.js')
            : (string) config('services.duitku.sandbox_pop_url', 'https://app-sandbox.duitku.com/lib/js/duitku.js');
    }

    public function isConfigured(): bool
    {
        return ! empty($this->merchantCode) && ! empty($this->apiKey);
    }

    public function isProduction(): bool
    {
        return $this->isProduction;
    }

    public function getMerchantCode(): string
    {
        return $this->merchantCode;
    }

    public function getPopJsUrl(): string
    {
        return $this->popJsUrl;
    }

    public function getBaseUrl(): string
    {
        return $this->baseUrl;
    }

    /**
     * Master catalog of all payment methods supported by Duitku (Placeholders & Metadata).
     *
     * @return array<string, array{code: string, name: string, category: string, icon: string, description: string}>
     */
    public static function allSupportedPaymentMethodsCatalog(): array
    {
        return [
            // Virtual Account / Bank Transfer
            'BC' => [
                'code' => 'BC',
                'name' => 'BCA Virtual Account',
                'category' => 'Virtual Account',
                'icon' => 'https://images.duitku.com/hotlink-ok/BCA.PNG',
                'description' => 'Transfer otomatis melalui m-BCA, KlikBCA, atau ATM BCA',
            ],
            'M2' => [
                'code' => 'M2',
                'name' => 'Mandiri Virtual Account',
                'category' => 'Virtual Account',
                'icon' => 'https://images.duitku.com/hotlink-ok/MV.PNG',
                'description' => 'Transfer melalui Livin by Mandiri atau ATM Mandiri',
            ],
            'BR' => [
                'code' => 'BR',
                'name' => 'BRI Virtual Account (BRIVA)',
                'category' => 'Virtual Account',
                'icon' => 'https://images.duitku.com/hotlink-ok/BR.PNG',
                'description' => 'Transfer melalui BRImo atau ATM BRI',
            ],
            'I1' => [
                'code' => 'I1',
                'name' => 'BNI Virtual Account',
                'category' => 'Virtual Account',
                'icon' => 'https://images.duitku.com/hotlink-ok/I1.PNG',
                'description' => 'Transfer melalui BNI Mobile Banking atau ATM BNI',
            ],
            'BT' => [
                'code' => 'BT',
                'name' => 'Permata Bank VA',
                'category' => 'Virtual Account',
                'icon' => 'https://images.duitku.com/hotlink-ok/PERMATA.PNG',
                'description' => 'Transfer melalui PermataMobile X atau ATM Permata',
            ],
            'B1' => [
                'code' => 'B1',
                'name' => 'CIMB Niaga VA',
                'category' => 'Virtual Account',
                'icon' => 'https://images.duitku.com/hotlink-ok/B1.PNG',
                'description' => 'Transfer melalui OCTO Mobile atau ATM CIMB Niaga',
            ],
            'VA' => [
                'code' => 'VA',
                'name' => 'Maybank Virtual Account',
                'category' => 'Virtual Account',
                'icon' => 'https://images.duitku.com/hotlink-ok/VA.PNG',
                'description' => 'Transfer melalui M2U ID App atau ATM Maybank',
            ],
            'A1' => [
                'code' => 'A1',
                'name' => 'ATM Bersama / Prima VA',
                'category' => 'Virtual Account',
                'icon' => 'https://images.duitku.com/hotlink-ok/ATMB.PNG',
                'description' => 'Transfer dari seluruh jaringan ATM Bersama / Prima / Alto',
            ],
            'BV' => [
                'code' => 'BV',
                'name' => 'BSI Virtual Account',
                'category' => 'Virtual Account',
                'icon' => 'https://images.duitku.com/hotlink-ok/BSI.PNG',
                'description' => 'Transfer Syariah melalui BSI Mobile atau ATM BSI',
            ],
            'DM' => [
                'code' => 'DM',
                'name' => 'Danamon Virtual Account',
                'category' => 'Virtual Account',
                'icon' => 'https://images.duitku.com/hotlink-ok/DANAMON.PNG',
                'description' => 'Transfer melalui D-Bank PRO atau ATM Danamon',
            ],
            'NC' => [
                'code' => 'NC',
                'name' => 'Bank Neo Commerce (BNC)',
                'category' => 'Virtual Account',
                'icon' => 'https://images.duitku.com/hotlink-ok/BNC.PNG',
                'description' => 'Transfer melalui Neobank App',
            ],
            'AG' => [
                'code' => 'AG',
                'name' => 'Bank Artha Graha VA',
                'category' => 'Virtual Account',
                'icon' => 'https://images.duitku.com/hotlink-ok/AG.PNG',
                'description' => 'Transfer melalui AG Mobile Banking',
            ],
            'S1' => [
                'code' => 'S1',
                'name' => 'Bank Sahabat Sampoerna',
                'category' => 'Virtual Account',
                'icon' => 'https://images.duitku.com/hotlink-ok/S1.JPG',
                'description' => 'Transfer melalui Bank Sahabat Sampoerna',
            ],

            // QRIS & E-Wallet
            'SP' => [
                'code' => 'SP',
                'name' => 'QRIS (ShopeePay / All Pay)',
                'category' => 'QRIS & E-Wallet',
                'icon' => 'https://images.duitku.com/hotlink-ok/SP.PNG',
                'description' => 'Scan QRIS dengan GoPay, OVO, DANA, BCA, Livin, ShopeePay dll',
            ],
            'NQ' => [
                'code' => 'NQ',
                'name' => 'QRIS Nobu',
                'category' => 'QRIS & E-Wallet',
                'icon' => 'https://images.duitku.com/hotlink-ok/NQ.PNG',
                'description' => 'Scan QRIS dari aplikasi e-wallet / m-banking apa saja',
            ],
            'GQ' => [
                'code' => 'GQ',
                'name' => 'QRIS Gudang Voucher',
                'category' => 'QRIS & E-Wallet',
                'icon' => 'https://images.duitku.com/hotlink-ok/GQ.PNG',
                'description' => 'Scan QRIS instan',
            ],
            'OV' => [
                'code' => 'OV',
                'name' => 'OVO',
                'category' => 'QRIS & E-Wallet',
                'icon' => 'https://images.duitku.com/hotlink-ok/OV.PNG',
                'description' => 'Notifikasi & pembayaran instan langsung di aplikasi OVO',
            ],
            'DA' => [
                'code' => 'DA',
                'name' => 'DANA',
                'category' => 'QRIS & E-Wallet',
                'icon' => 'https://images.duitku.com/hotlink-ok/DA.PNG',
                'description' => 'Pembayaran instan langsung terhubung ke saldo DANA',
            ],
            'SA' => [
                'code' => 'SA',
                'name' => 'ShopeePay App',
                'category' => 'QRIS & E-Wallet',
                'icon' => 'https://images.duitku.com/hotlink-ok/SHOPEEPAY.PNG',
                'description' => 'Pembayaran langsung di aplikasi Shopee',
            ],
            'LA' => [
                'code' => 'LA',
                'name' => 'LinkAja',
                'category' => 'QRIS & E-Wallet',
                'icon' => 'https://images.duitku.com/hotlink-ok/LINKAJA.PNG',
                'description' => 'Pembayaran melalui aplikasi LinkAja',
            ],
            'LF' => [
                'code' => 'LF',
                'name' => 'LinkAja (Fixed)',
                'category' => 'QRIS & E-Wallet',
                'icon' => 'https://images.duitku.com/hotlink-ok/LINKAJA.PNG',
                'description' => 'Pembayaran melalui aplikasi LinkAja',
            ],

            // E-Banking & Others
            'JP' => [
                'code' => 'JP',
                'name' => 'Jenius Pay',
                'category' => 'E-Banking & Lainnya',
                'icon' => 'https://images.duitku.com/hotlink-ok/JP.PNG',
                'description' => 'Pembayaran langsung melalui $Cashtag Jenius',
            ],

            // Kartu Kredit / Debit
            'VC' => [
                'code' => 'VC',
                'name' => 'Kartu Kredit / Debit Online',
                'category' => 'Kartu Kredit',
                'icon' => 'https://images.duitku.com/hotlink-ok/VC.PNG',
                'description' => 'Visa, MasterCard, JCB dengan proteksi 3D Secure',
            ],

            // Retail & Gerai
            'IR' => [
                'code' => 'IR',
                'name' => 'Indomaret',
                'category' => 'Gerai Retail',
                'icon' => 'https://images.duitku.com/hotlink-ok/INDOMARET.PNG',
                'description' => 'Bayar tunai di kasir gerai Indomaret / Ceriamart',
            ],
            'FT' => [
                'code' => 'FT',
                'name' => 'Pegadaian / POS / Alfamart',
                'category' => 'Gerai Retail',
                'icon' => 'https://images.duitku.com/hotlink-ok/ALFAMART.PNG',
                'description' => 'Bayar tunai di gerai Pegadaian, POS Indonesia, atau Alfamart',
            ],

            // Paylater
            'DN' => [
                'code' => 'DN',
                'name' => 'Indodana Paylater',
                'category' => 'Paylater',
                'icon' => 'https://images.duitku.com/hotlink-ok/INDODANA.PNG',
                'description' => 'Beli sekarang, bayar nanti dengan cicilan Indodana',
            ],
            'AT' => [
                'code' => 'AT',
                'name' => 'ATOME Paylater',
                'category' => 'Paylater',
                'icon' => 'https://images.duitku.com/hotlink-ok/ATOME.PNG',
                'description' => 'Cicilan tanpa kartu kredit dengan ATOME',
            ],
        ];
    }

    /**
     * Retrieve active payment channels configured for the merchant project from Duitku API in realtime.
     *
     * @return array<int, array{paymentMethod: string, paymentName: string, paymentImage: string, category: string, description: string, totalFee: string, feeFormatted: string}>
     */
    public function getPaymentMethods(int $amount = 10000): array
    {
        if (app()->environment('testing') || ! $this->isConfigured()) {
            return $this->defaultFallbackPaymentMethods();
        }

        $datetime = now()->format('Y-m-d H:i:s');
        $signature = hash('sha256', $this->merchantCode.$amount.$datetime.$this->apiKey);

        $endpoint = rtrim($this->baseUrl, '/').'/api/merchant/paymentmethod/getpaymentmethod';

        try {
            $response = Http::withHeaders([
                'Accept' => 'application/json',
                'Content-Type' => 'application/json',
            ])
                ->timeout(10)
                ->post($endpoint, [
                    'merchantcode' => $this->merchantCode,
                    'amount' => (int) $amount,
                    'datetime' => $datetime,
                    'signature' => $signature,
                ]);

            if ($response->successful()) {
                $data = $response->json();
                if (! empty($data['paymentFee']) && is_array($data['paymentFee'])) {
                    return $this->enrichPaymentMethods($data['paymentFee']);
                }
            }

            Log::warning('Duitku getPaymentMethods API returned unexpected response', [
                'status' => $response->status(),
                'body' => $response->json() ?? $response->body(),
            ]);

            return [];
        } catch (\Throwable $e) {
            Log::warning('Duitku getPaymentMethods Exception: '.$e->getMessage());

            return [];
        }
    }

    /**
     * Enrich raw Duitku payment fee items with master catalog names, categories, icons, and descriptions.
     *
     * @param  array<int, array<string, mixed>>  $rawMethods
     * @return array<int, array{paymentMethod: string, paymentName: string, paymentImage: string, category: string, description: string, totalFee: string, feeFormatted: string}>
     */
    protected function enrichPaymentMethods(array $rawMethods): array
    {
        $catalog = self::allSupportedPaymentMethodsCatalog();
        $enriched = [];

        foreach ($rawMethods as $item) {
            $code = (string) ($item['paymentMethod'] ?? '');
            if (empty($code)) {
                continue;
            }

            $meta = $catalog[$code] ?? null;
            $name = $meta['name'] ?? ($item['paymentName'] ?? $code);
            $image = ! empty($item['paymentImage']) ? (string) $item['paymentImage'] : ($meta['icon'] ?? '');
            $category = $meta['category'] ?? 'Virtual Account';
            $description = $meta['description'] ?? 'Pembayaran terverifikasi otomatis via Duitku Gateway';
            $totalFee = (string) ($item['totalFee'] ?? '0');
            $feeFormatted = ((int) $totalFee > 0) ? '+Rp '.number_format((int) $totalFee, 0, ',', '.') : 'Bebas Biaya';

            $enriched[] = [
                'paymentMethod' => $code,
                'paymentName' => $name,
                'paymentImage' => $image,
                'category' => $category,
                'description' => $description,
                'totalFee' => $totalFee,
                'feeFormatted' => $feeFormatted,
            ];
        }

        return $enriched;
    }

    /**
     * Create Transaction Inquiry via Duitku v2 API.
     *
     * @return array{
     *     merchantCode: string,
     *     reference: string,
     *     paymentUrl: string,
     *     vaNumber: ?string,
     *     qrString: ?string,
     *     amount: int,
     *     paymentMethod: string,
     *     expiryFormatted: string,
     *     expiryTimestamp: int,
     *     instructions: array<int, array{title: string, steps: array<int, string>}>,
     *     statusCode: string,
     *     statusMessage: string
     * }
     *
     * @throws RuntimeException
     */
    public function createTransaction(Order $order, ?string $paymentMethod = null, ?string $returnUrl = null, ?string $callbackUrl = null): array
    {
        // Calculate expiry period (default: 1440m for VA, 30m for QRIS/E-Wallet)
        $expiryMinutes = $this->expiryPeriod ?: (in_array($paymentMethod, ['SP', 'NQ', 'GQ', 'OV', 'DA', 'SA', 'LA', 'LF', 'JP']) ? 30 : 1440);
        $expiryAt = now()->addMinutes($expiryMinutes);
        $expiryFormatted = $expiryAt->translatedFormat('d F Y, H:i').' WIB';
        $expiryTimestamp = (int) ($expiryAt->timestamp * 1000);

        if (app()->environment('testing') || ! $this->isConfigured()) {
            $mockRef = 'DUITKU-'.bin2hex(random_bytes(10));
            $mockUrl = 'https://sandbox.duitku.com/topup/topupdirectv2.aspx?ref='.$mockRef;
            $selectedMethod = $paymentMethod ?: 'I1';
            $mockVa = '8869'.substr(preg_replace('/\D/', '', (string) $order->order_number), -12);

            $order->update([
                'reference' => $mockRef,
                'payment_url' => $mockUrl,
                'va_number' => $mockVa,
                'snap_token' => $mockRef,
                'payment_type' => $selectedMethod,
            ]);

            return [
                'merchantCode' => $this->merchantCode ?: 'MOCK',
                'reference' => $mockRef,
                'paymentUrl' => $mockUrl,
                'vaNumber' => $mockVa,
                'qrString' => null,
                'amount' => (int) $order->amount,
                'paymentMethod' => $selectedMethod,
                'expiryFormatted' => $expiryFormatted,
                'expiryTimestamp' => $expiryTimestamp,
                'instructions' => self::getPaymentInstructions($selectedMethod, $mockVa, (int) $order->amount),
                'statusCode' => '00',
                'statusMessage' => 'SUCCESS',
            ];
        }

        // Ensure a valid payment method code is provided (Duitku v2 requires paymentMethod)
        if (empty($paymentMethod)) {
            $available = $this->getPaymentMethods((int) $order->amount);
            $paymentMethod = ! empty($available[0]['paymentMethod']) ? $available[0]['paymentMethod'] : 'I1';
        }

        $planTier = $order->planTier();
        $planName = $planTier ? $planTier->name : ucfirst($order->plan_tier_code);

        $brideName = $order->couple->bride_name ?: 'Pengantin';
        $groomName = $order->couple->groom_name ?: '';
        $customerName = trim($brideName.($groomName ? ' & '.$groomName : ''));
        $email = $order->user?->email ?: 'couple@temanhidup.my.id';
        $phone = $order->user?->phone ?: '08123456789';

        $resolvedCallbackUrl = $callbackUrl ?: route('payments.duitku.callback');
        $resolvedReturnUrl = $returnUrl ?: route('couple.upgrade.show', $order->couple);

        // Duitku v2 MD5 signature formula: md5(merchantCode + merchantOrderId + paymentAmount + apiKey)
        $stringToSign = $this->merchantCode.(string) $order->order_number.((int) $order->amount).$this->apiKey;
        $signature = md5($stringToSign);

        $payload = [
            'merchantCode' => $this->merchantCode,
            'paymentAmount' => (int) $order->amount,
            'paymentMethod' => $paymentMethod,
            'merchantOrderId' => (string) $order->order_number,
            'productDetails' => 'Upgrade Paket: '.$planName.' - TemanHidup',
            'email' => $email,
            'phoneNumber' => $phone,
            'customerVaName' => substr($customerName, 0, 20),
            'callbackUrl' => $resolvedCallbackUrl,
            'returnUrl' => $resolvedReturnUrl,
            'signature' => $signature,
            'itemDetails' => [
                [
                    'name' => 'Upgrade: '.$planName,
                    'price' => (int) $order->amount,
                    'quantity' => 1,
                ],
            ],
            'customerDetail' => [
                'firstName' => substr($brideName, 0, 20),
                'lastName' => substr($groomName ?: $brideName, 0, 20),
                'email' => $email,
                'phoneNumber' => $phone,
            ],
        ];

        // Only send expiryPeriod if explicitly set, otherwise Duitku uses default period
        if ($this->expiryPeriod !== null) {
            $payload['expiryPeriod'] = (int) $this->expiryPeriod;
        }

        $endpoint = rtrim($this->baseUrl, '/').'/api/merchant/v2/inquiry';

        try {
            $response = Http::withHeaders([
                'Accept' => 'application/json',
                'Content-Type' => 'application/json',
            ])
                ->timeout(15)
                ->post($endpoint, $payload);

            $data = $response->json();

            if ($response->successful() && isset($data['statusCode']) && $data['statusCode'] === '00') {
                $reference = (string) ($data['reference'] ?? '');
                $paymentUrl = (string) ($data['paymentUrl'] ?? '');
                $vaNumber = isset($data['vaNumber']) ? (string) $data['vaNumber'] : null;
                $qrString = isset($data['qrString']) ? (string) $data['qrString'] : null;
                $finalAmount = (int) ($data['amount'] ?? $order->amount);

                $order->update([
                    'reference' => $reference,
                    'payment_url' => $paymentUrl,
                    'va_number' => $vaNumber,
                    'qr_string' => $qrString,
                    'snap_token' => $reference, // backward-compat alias
                    'payment_type' => $paymentMethod,
                    'payment_payload' => $data,
                ]);

                return [
                    'merchantCode' => (string) ($data['merchantCode'] ?? $this->merchantCode),
                    'reference' => $reference,
                    'paymentUrl' => $paymentUrl,
                    'vaNumber' => $vaNumber,
                    'qrString' => $qrString,
                    'amount' => $finalAmount,
                    'paymentMethod' => $paymentMethod,
                    'expiryFormatted' => $expiryFormatted,
                    'expiryTimestamp' => $expiryTimestamp,
                    'instructions' => self::getPaymentInstructions($paymentMethod, $vaNumber, $finalAmount),
                    'statusCode' => '00',
                    'statusMessage' => (string) ($data['statusMessage'] ?? 'SUCCESS'),
                ];
            }

            $errorMessage = $data['statusMessage'] ?? $data['message'] ?? 'Respons Duitku tidak berhasil (Status: '.$response->status().')';
            Log::error('Duitku createTransaction Error: '.$errorMessage, [
                'response' => $data,
                'payload' => $payload,
            ]);

            throw new RuntimeException($errorMessage);
        } catch (\Throwable $e) {
            Log::error('Duitku createTransaction Exception: '.$e->getMessage(), [
                'order' => $order->order_number,
            ]);

            throw new RuntimeException($e->getMessage(), (int) $e->getCode(), $e);
        }
    }

    /**
     * Provide comprehensive step-by-step payment instructions for any Duitku payment channel.
     *
     * @return array<int, array{title: string, steps: array<int, string>}>
     */
    public static function getPaymentInstructions(string $method, ?string $vaNumber = null, int $amount = 0): array
    {
        $amountFormatted = 'Rp '.number_format($amount, 0, ',', '.');
        $va = $vaNumber ?: '[Nomor Virtual Account]';

        return match (strtoupper($method)) {
            'B1' => [
                [
                    'title' => 'OCTO Mobile (CIMB Niaga)',
                    'steps' => [
                        'Buka aplikasi OCTO Mobile di smartphone Anda dan lakukan Login.',
                        'Pilih menu Transfer > Transfer ke Rekening CIMB Niaga Lainnya.',
                        "Pilih sumber dana dan masukkan Nomor Virtual Account: {$va}.",
                        'Rincian tagihan akan muncul secara otomatis. Periksa nama penerima dan nominal.',
                        'Masukkan 2 Digit PIN OCTO Mobile Anda untuk menyelesaikan pembayaran.',
                    ],
                ],
                [
                    'title' => 'ATM CIMB Niaga',
                    'steps' => [
                        'Masukkan Kartu ATM dan 6 digit PIN CIMB Niaga Anda.',
                        'Pilih menu Pembayaran > Lanjut > Virtual Account.',
                        "Masukkan Nomor Virtual Account: {$va} lalu tekan Proses.",
                        'Data transaksi akan ditampilkan pada layar ATM.',
                        'Tekan Ya untuk melakukan pembayaran dan simpan struk transaksi.',
                    ],
                ],
                [
                    'title' => 'OCTO Clicks (Internet Banking)',
                    'steps' => [
                        'Login ke OCTO Clicks (https://www.octoclicks.co.id).',
                        'Pilih menu Bayar Tagihan > Virtual Account.',
                        "Pilih rekening sumber dana dan masukkan Nomor Virtual Account: {$va}.",
                        'Masukkan One Time Password (OTP) yang dikirimkan ke ponsel Anda untuk konfirmasi.',
                    ],
                ],
                [
                    'title' => 'Transfer dari Bank Lain (ATM Bersama / Prima / Alto)',
                    'steps' => [
                        'Pilih menu Transfer > Transfer ke Bank Lain pada m-Banking atau ATM bank Anda.',
                        "Masukkan Kode Bank CIMB Niaga (022) diikuti Nomor Virtual Account: {$va}.",
                        "Masukkan nominal transfer tepat sebesar {$amountFormatted}.",
                        'Konfirmasi nama penerima tagihan dan selesaikan transaksi.',
                    ],
                ],
            ],

            'I1' => [
                [
                    'title' => 'BNI Mobile Banking',
                    'steps' => [
                        'Buka aplikasi BNI Mobile Banking dan Login.',
                        'Pilih menu Transfer > Virtual Account Billing.',
                        "Pilih tab Input Baru, lalu masukkan Nomor Virtual Account: {$va}.",
                        "Layar akan menampilkan rincian tagihan sebesar {$amountFormatted}.",
                        'Masukkan Password Transaksi Anda untuk menyelesaikan pembayaran.',
                    ],
                ],
                [
                    'title' => 'ATM BNI',
                    'steps' => [
                        'Masukkan Kartu ATM BNI & PIN Anda.',
                        'Pilih Menu Lain > Pembayaran > Menu Berikutnya > Virtual Account Billing.',
                        "Masukkan Nomor Virtual Account: {$va}.",
                        'Layar ATM akan menampilkan detail transaksi. Tekan Ya untuk membayar.',
                        'Ambil struk transaksi sebagai bukti pembayaran sah.',
                    ],
                ],
                [
                    'title' => 'BNI Internet Banking / SMS Banking',
                    'steps' => [
                        'Login ke BNI Internet Banking.',
                        'Pilih menu Transaksi > Pembayaran Tagihan > Virtual Account Billing.',
                        "Input Nomor VA: {$va} dan lakukan otentikasi token.",
                    ],
                ],
                [
                    'title' => 'Transfer dari Bank Lain',
                    'steps' => [
                        'Buka aplikasi Mobile Banking bank apa saja (BCA, Mandiri, BRI, dll).',
                        'Pilih Transfer ke Bank Lain & pilih Bank BNI (Kode: 009).',
                        "Masukkan Nomor Rekening Tujuan: {$va}.",
                        "Masukkan nominal transfer sebesar {$amountFormatted} dan selesaikan transfer.",
                    ],
                ],
            ],

            'M2' => [
                [
                    'title' => 'Livin\' by Mandiri (Kuning / Biru)',
                    'steps' => [
                        'Buka aplikasi Livin\' by Mandiri dan Login ke akun Anda.',
                        'Pilih menu Bayar > Buat Pembayaran Baru.',
                        'Ketik atau cari penyedia jasa: Duitku / 88608 (atau masukkan nomor VA).',
                        "Masukkan Nomor Virtual Account: {$va}.",
                        "Periksa rincian tagihan sebesar {$amountFormatted} lalu klik Lanjut Bayar.",
                        'Masukkan PIN Livin\' Mandiri Anda.',
                    ],
                ],
                [
                    'title' => 'ATM Mandiri',
                    'steps' => [
                        'Masukkan Kartu ATM Mandiri dan PIN Anda.',
                        'Pilih Bayar/Beli > Lainnya > Lainnya > Multi Payment.',
                        "Masukkan Kode Perusahaan Duitku / 88608 lalu masukkan Nomor Virtual Account: {$va}.",
                        'Tekan Benar untuk menyelesaikan pembayaran.',
                    ],
                ],
                [
                    'title' => 'Transfer Antar Bank',
                    'steps' => [
                        'Pilih Transfer ke Bank Lain > Pilih Bank Mandiri (Kode: 008).',
                        "Masukkan Nomor Rekening Tujuan: {$va} lalu konfirmasi nominal tagihan.",
                    ],
                ],
            ],

            'BR' => [
                [
                    'title' => 'BRImo (BRI Mobile)',
                    'steps' => [
                        'Buka aplikasi BRImo dan lakukan Login.',
                        'Pilih menu Tagihan / Pembayaran > BRIVA.',
                        "Pilih Tambah Pembayaran Baru dan masukkan Nomor BRIVA: {$va}.",
                        'Rincian nama dan tagihan akan ditampilkan.',
                        'Klik Bayar dan masukkan PIN BRImo Anda.',
                    ],
                ],
                [
                    'title' => 'ATM BRI',
                    'steps' => [
                        'Masukkan Kartu ATM BRI dan PIN.',
                        'Pilih Transaksi Lain > Pembayaran > Lainnya > BRIVA.',
                        "Masukkan Nomor BRIVA: {$va} dan tekan Benar.",
                        'Periksa informasi tagihan pada layar dan tekan Ya.',
                    ],
                ],
                [
                    'title' => 'Transfer dari Bank Lain',
                    'steps' => [
                        'Pilih Transfer ke Bank Lain > Pilih Bank BRI (Kode: 002).',
                        "Masukkan Nomor Tujuan: {$va} dan selesaikan transaksi.",
                    ],
                ],
            ],

            'BC' => [
                [
                    'title' => 'BCA mobile (m-BCA)',
                    'steps' => [
                        'Buka aplikasi BCA mobile dan pilih m-BCA.',
                        'Pilih menu m-Transfer > BCA Virtual Account.',
                        "Masukkan Nomor BCA Virtual Account: {$va} lalu klik Send.",
                        'Periksa rincian tagihan yang muncul pada layar konfirmasi.',
                        'Klik OK dan masukkan PIN m-BCA Anda.',
                    ],
                ],
                [
                    'title' => 'myBCA / KlikBCA',
                    'steps' => [
                        'Login ke myBCA atau KlikBCA Individual.',
                        'Pilih menu Transfer Dana > Transfer ke BCA Virtual Account.',
                        "Masukkan Nomor Virtual Account: {$va} lalu ikuti instruksi hingga selesai.",
                    ],
                ],
                [
                    'title' => 'ATM BCA',
                    'steps' => [
                        'Masukkan Kartu Paspor BCA dan PIN ATM.',
                        'Pilih menu Transaksi Lainnya > Transfer > Ke Rek BCA Virtual Account.',
                        "Masukkan Nomor BCA Virtual Account: {$va} lalu tekan Benar.",
                        'Pastikan detail pembayaran sesuai dan selesaikan transaksi.',
                    ],
                ],
            ],

            'BV' => [
                [
                    'title' => 'BSI Mobile',
                    'steps' => [
                        'Buka aplikasi BSI Mobile dan Login.',
                        'Pilih menu Bayar > Pembayaran Virtual Account.',
                        "Masukkan Nomor VA BSI: {$va}.",
                        'Masukkan PIN BSI Mobile Anda untuk konfirmasi pembayaran.',
                    ],
                ],
                [
                    'title' => 'ATM BSI / Transfer Antar Bank',
                    'steps' => [
                        'Pilih menu Pembayaran > Virtual Account (atau Transfer ke Bank BSI 451).',
                        "Masukkan Nomor Virtual Account: {$va} dan selesaikan pembayaran.",
                    ],
                ],
            ],

            'BT' => [
                [
                    'title' => 'PermataMobile X',
                    'steps' => [
                        'Buka aplikasi PermataMobile X dan Login.',
                        'Pilih menu Bayar Tagihan > Virtual Account.',
                        "Masukkan Nomor Virtual Account: {$va} dan konfirmasi PIN.",
                    ],
                ],
                [
                    'title' => 'ATM Permata / Bank Lain',
                    'steps' => [
                        'Pilih menu Pembayaran > Virtual Account (atau Transfer Bank Permata 013).',
                        "Masukkan Nomor VA: {$va} dan konfirmasi pembayaran.",
                    ],
                ],
            ],

            'VA' => [
                [
                    'title' => 'M2U ID App (Maybank)',
                    'steps' => [
                        'Buka aplikasi M2U ID dan Login.',
                        'Pilih menu Transfer > Virtual Account.',
                        "Masukkan Nomor Maybank VA: {$va} dan konfirmasi transfer.",
                    ],
                ],
                [
                    'title' => 'ATM Maybank / Bank Lain',
                    'steps' => [
                        'Pilih menu Pembayaran > Virtual Account (atau Transfer Bank Maybank 016).',
                        "Masukkan Nomor VA: {$va} dan selesaikan transaksi.",
                    ],
                ],
            ],

            'SP', 'NQ', 'GQ', 'SQ' => [
                [
                    'title' => 'Scan QRIS (Semua Bank & E-Wallet)',
                    'steps' => [
                        'Buka aplikasi Mobile Banking (BCA, BRImo, Livin, BNI, OCTO, dll) atau E-Wallet (GoPay, OVO, DANA, ShopeePay, LinkAja).',
                        'Pilih menu QRIS / Scan QR di aplikasi Anda.',
                        'Arahkan kamera ke gambar QR Code yang ditampilkan pada layar.',
                        "Periksa nama merchant: TemanHidup / Duitku dan nominal tagihan {$amountFormatted}.",
                        'Konfirmasi dan masukkan PIN keamanan akun Anda.',
                    ],
                ],
            ],

            'OV' => [
                [
                    'title' => 'Aplikasi OVO',
                    'steps' => [
                        'Buka aplikasi OVO pada smartphone Anda.',
                        'Periksa notifikasi pop-up tagihan pembayaran yang masuk dari TemanHidup / Duitku.',
                        "Pilih metode pembayaran (OVO Cash / Points) sebesar {$amountFormatted}.",
                        'Klik Bayar dan masukkan Security Code / PIN OVO Anda.',
                    ],
                ],
            ],

            'DA' => [
                [
                    'title' => 'Aplikasi DANA',
                    'steps' => [
                        'Buka aplikasi DANA atau ikuti tautan pembayaran otomatis.',
                        "Periksa rincian tagihan upgrade akun sebesar {$amountFormatted}.",
                        'Pilih Saldo DANA sebagai sumber dana.',
                        'Klik Bayar dan masukkan PIN DANA Anda.',
                    ],
                ],
            ],

            'SA' => [
                [
                    'title' => 'Aplikasi Shopee / ShopeePay',
                    'steps' => [
                        'Buka aplikasi Shopee dan masuk ke menu ShopeePay.',
                        'Konfirmasi notifikasi pembayaran pesanan TemanHidup.',
                        'Klik Bayar Sekarang dan masukkan PIN ShopeePay Anda.',
                    ],
                ],
            ],

            'LA', 'LF' => [
                [
                    'title' => 'Aplikasi LinkAja',
                    'steps' => [
                        'Buka aplikasi LinkAja pada smartphone Anda.',
                        'Periksa notifikasi pembayaran tagihan.',
                        'Klik Konfirmasi dan masukkan PIN LinkAja.',
                    ],
                ],
            ],

            'JP' => [
                [
                    'title' => 'Jenius Pay',
                    'steps' => [
                        'Buka aplikasi Jenius dan periksa permintaan pembayaran.',
                        'Periksa detail tagihan dan klik Bayar.',
                        'Masukkan password akun Jenius Anda.',
                    ],
                ],
            ],

            'IR' => [
                [
                    'title' => 'Gerai Indomaret / Ceriamart',
                    'steps' => [
                        'Kunjungi gerai Indomaret terdekat.',
                        'Sampaikan kepada kasir ingin membayar tagihan Duitku / TemanHidup.',
                        "Tunjukkan Kode Pembayaran: {$va}.",
                        "Bayar sesuai nominal tagihan {$amountFormatted} dan simpan struk pembayaran.",
                    ],
                ],
            ],

            'FT' => [
                [
                    'title' => 'Gerai Alfamart / Pegadaian / POS',
                    'steps' => [
                        'Kunjungi gerai Alfamart, Pegadaian, atau Kantor POS terdekat.',
                        'Sampaikan ke kasir ingin melakukan Pembayaran Duitku.',
                        "Tunjukkan Kode Pembayaran: {$va}.",
                        "Bayar sesuai nominal {$amountFormatted} dan simpan struk transaksi.",
                    ],
                ],
            ],

            default => [
                [
                    'title' => 'Instruksi Pembayaran Otomatis',
                    'steps' => [
                        "Lakukan pembayaran menggunakan kode/rekening tujuan: {$va}.",
                        "Pastikan nominal yang ditransfer tepat sebesar {$amountFormatted}.",
                        'Sistem akan memverifikasi pembayaran Anda secara otomatis dalam beberapa detik.',
                    ],
                ],
            ],
        };
    }

    /**
     * Verify signature from Duitku Callback Webhook.
     * Supports both MD5: md5(merchantCode + amount + merchantOrderId + apiKey)
     * and SHA256: hash('sha256', merchantCode + amount + merchantOrderId + apiKey) / hash_hmac
     */
    public function verifyCallbackSignature(string $merchantCode, int|string $amount, string $merchantOrderId, string $incomingSignature): bool
    {
        if (empty($this->apiKey)) {
            return false;
        }

        $rawString = $merchantCode.(string) $amount.$merchantOrderId.$this->apiKey;
        $expectedMd5 = md5($rawString);
        $expectedSha256 = hash('sha256', $rawString);
        $expectedHmac = hash_hmac('sha256', $merchantCode.(string) $amount.$merchantOrderId, $this->apiKey);

        return hash_equals($expectedMd5, strtolower($incomingSignature))
            || hash_equals($expectedSha256, strtolower($incomingSignature))
            || hash_equals($expectedHmac, strtolower($incomingSignature));
    }

    /**
     * Fetch Live Transaction Status from Duitku API.
     *
     * @return array<string, mixed>
     *
     * @throws RuntimeException
     */
    public function fetchTransactionStatus(string $orderNumber): array
    {
        if (app()->environment('testing') || ! $this->isConfigured()) {
            return [
                'merchantOrderId' => $orderNumber,
                'statusCode' => '00',
                'statusMessage' => 'SUCCESS',
            ];
        }

        $signature = md5($this->merchantCode.$orderNumber.$this->apiKey);
        $endpoint = rtrim($this->baseUrl, '/').'/api/merchant/transactionStatus';

        try {
            $response = Http::withHeaders([
                'Accept' => 'application/json',
                'Content-Type' => 'application/json',
            ])
                ->timeout(10)
                ->post($endpoint, [
                    'merchantCode' => $this->merchantCode,
                    'merchantOrderId' => $orderNumber,
                    'signature' => $signature,
                ]);

            if ($response->successful()) {
                return $response->json();
            }

            throw new RuntimeException('Gagal mengambil status transaksi dari Duitku. Status: '.$response->status());
        } catch (\Throwable $e) {
            Log::warning("Duitku fetchTransactionStatus Exception for Order #{$orderNumber}: ".$e->getMessage());

            throw new RuntimeException($e->getMessage(), (int) $e->getCode(), $e);
        }
    }

    /**
     * Synchronize and update local Order and Couple status based on Duitku live status.
     */
    public function syncOrderStatus(Order $order): bool
    {
        try {
            $statusData = $this->fetchTransactionStatus($order->order_number);
            $statusCode = (string) ($statusData['statusCode'] ?? '');

            // Duitku statusCode '00' = SUCCESS / PAID
            if ($statusCode === '00') {
                $order->update([
                    'status' => Order::STATUS_PAID,
                    'payment_type' => $statusData['paymentCode'] ?? $order->payment_type ?? 'duitku',
                    'reference' => $statusData['reference'] ?? $order->reference,
                    'paid_at' => $order->paid_at ?: now(),
                    'payment_payload' => $statusData,
                ]);

                // Elevate couple's plan tier
                $order->couple->update([
                    'plan' => $order->plan_tier_code,
                ]);

                if ($order->plan_tier_code === PlanTier::CODE_GOLD && $order->couple->show_watermark === null) {
                    $order->couple->update(['show_watermark' => false]);
                }

                return true;
            }

            // Duitku statusCode '01' = PENDING
            if ($statusCode === '01') {
                $order->update([
                    'status' => Order::STATUS_PENDING,
                    'payment_payload' => $statusData,
                ]);

                return false;
            }

            // Duitku statusCode '02' = CANCELED / EXPIRED / FAILED
            if (in_array($statusCode, ['02', '03', '99'])) {
                $order->update([
                    'status' => Order::STATUS_FAILED,
                    'payment_payload' => $statusData,
                ]);

                return false;
            }

            return false;
        } catch (\Throwable $e) {
            Log::warning("Failed to sync Duitku Order #{$order->order_number}: ".$e->getMessage());

            return false;
        }
    }

    /**
     * Default fallback payment methods when running in testing environment.
     *
     * @return array<int, array{paymentMethod: string, paymentName: string, paymentImage: string, category: string, description: string, totalFee: string, feeFormatted: string}>
     */
    protected function defaultFallbackPaymentMethods(): array
    {
        return $this->enrichPaymentMethods([
            [
                'paymentMethod' => 'I1',
                'paymentName' => 'BNI Virtual Account',
                'paymentImage' => 'https://images.duitku.com/hotlink-ok/I1.PNG',
                'totalFee' => '0',
            ],
            [
                'paymentMethod' => 'B1',
                'paymentName' => 'CIMB Niaga VA',
                'paymentImage' => 'https://images.duitku.com/hotlink-ok/B1.PNG',
                'totalFee' => '0',
            ],
            [
                'paymentMethod' => 'OV',
                'paymentName' => 'OVO',
                'paymentImage' => 'https://images.duitku.com/hotlink-ok/OV.PNG',
                'totalFee' => '0',
            ],
            [
                'paymentMethod' => 'DA',
                'paymentName' => 'DANA',
                'paymentImage' => 'https://images.duitku.com/hotlink-ok/DA.PNG',
                'totalFee' => '0',
            ],
        ]);
    }
}
