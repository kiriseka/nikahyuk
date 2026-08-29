<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;

class CheckMidtransChannelsCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'midtrans:check';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Check whether Midtrans Core API direct charge channels are active or pending';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $serverKey = config('services.midtrans.server_key');
        $isProduction = config('services.midtrans.is_production');
        $merchantId = config('services.midtrans.merchant_id', 'M702059993');

        $endpoint = $isProduction
            ? 'https://api.midtrans.com/v2/charge'
            : 'https://api.sandbox.midtrans.com/v2/charge';

        $this->info('==================================================');
        $this->info('  Midtrans Direct Core API Activation Checker');
        $this->info('==================================================');
        $this->line("Merchant ID  : <comment>{$merchantId}</comment>");
        $this->line('Environment  : <comment>'.($isProduction ? 'Production' : 'Sandbox').'</comment>');
        $this->line('Server Key   : <comment>'.substr($serverKey, 0, 12).'...</comment>');
        $this->line("Endpoint     : <comment>{$endpoint}</comment>");
        $this->newLine();

        if (empty($serverKey)) {
            $this->error('MIDTRANS_SERVER_KEY is not configured in .env');

            return Command::FAILURE;
        }

        $channels = [
            'BCA Virtual Account' => [
                'payment_type' => 'bank_transfer',
                'bank_transfer' => ['bank' => 'bca'],
            ],
            'BNI Virtual Account' => [
                'payment_type' => 'bank_transfer',
                'bank_transfer' => ['bank' => 'bni'],
            ],
            'BRI Virtual Account (BRIVA)' => [
                'payment_type' => 'bank_transfer',
                'bank_transfer' => ['bank' => 'bri'],
            ],
            'Permata Virtual Account' => [
                'payment_type' => 'bank_transfer',
                'bank_transfer' => ['bank' => 'permata'],
            ],
            'CIMB Niaga Virtual Account' => [
                'payment_type' => 'bank_transfer',
                'bank_transfer' => ['bank' => 'cimb'],
            ],
            'Mandiri Bill (E-Channel)' => [
                'payment_type' => 'echannel',
                'echannel' => [
                    'bill_info1' => 'Test Probe:',
                    'bill_info2' => 'TemanHidup Check',
                ],
            ],
            'QRIS Instant (GoPay)' => [
                'payment_type' => 'qris',
                'qris' => ['acquirer' => 'gopay'],
            ],
            'GoPay' => [
                'payment_type' => 'gopay',
            ],
            'ShopeePay' => [
                'payment_type' => 'shopeepay',
                'shopeepay' => [
                    'callback_url' => 'https://temanhidup.my.id',
                ],
            ],
        ];

        $rows = [];
        $activatedCount = 0;

        foreach ($channels as $label => $payloadConfig) {
            $testOrderId = 'PROBE-'.date('YmdHis').'-'.strtoupper(substr(bin2hex(random_bytes(2)), 0, 4));

            $body = array_merge([
                'transaction_details' => [
                    'order_id' => $testOrderId,
                    'gross_amount' => 50000,
                ],
                'customer_details' => [
                    'first_name' => 'Probe',
                    'email' => 'probe@temanhidup.my.id',
                ],
            ], $payloadConfig);

            try {
                $response = Http::withHeaders([
                    'Accept' => 'application/json',
                    'Content-Type' => 'application/json',
                ])
                    ->withBasicAuth($serverKey, '')
                    ->timeout(10)
                    ->post($endpoint, $body);

                $data = $response->json();
                $statusCode = (string) ($data['status_code'] ?? $response->status());
                $statusMessage = $data['status_message'] ?? 'N/A';

                $isActivated = in_array($statusCode, ['200', '201', '202'], true);

                if ($isActivated) {
                    $activatedCount++;
                    $statusFormatted = "<fg=green>✓ ACTIVE ({$statusCode})</>";
                } else {
                    $statusFormatted = "<fg=yellow>✗ NOT ACTIVE ({$statusCode})</>";
                }

                $rows[] = [
                    $label,
                    $statusFormatted,
                    $statusMessage,
                ];
            } catch (\Throwable $e) {
                $rows[] = [
                    $label,
                    '<fg=red>ERROR</>',
                    $e->getMessage(),
                ];
            }
        }

        $this->table(['Payment Channel', 'Direct Core API Status', 'Midtrans Response Message'], $rows);

        $this->newLine();
        if ($activatedCount === count($channels)) {
            $this->info('🎉 All Core API channels are ACTIVE and accepted!');
        } elseif ($activatedCount > 0) {
            $this->warn("⚠️ {$activatedCount} of ".count($channels).' channels are active.');
        } else {
            $this->comment('ℹ️ Direct Core API is not yet activated on this Merchant ID.');
            $this->line('   Once Midtrans Support approves your ticket, running this command will show all channels as ACTIVE.');
        }

        return Command::SUCCESS;
    }
}
